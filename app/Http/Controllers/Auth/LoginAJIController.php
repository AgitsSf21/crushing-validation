<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DetailDepartement;
use App\Models\Position;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class LoginAJIController extends Controller
{
    /**
     * Show login portal page - redirects to dashboard if logged in, or back to Portal Utama AJI
     */
    public function showLoginPortal(Request $request)
    {
        if ($request->has('token')) {
            return $this->loginPortalAJI($request);
        }

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return redirect()->away(config('services.portal_aji.base_url', env('API_BASE_URL', 'http://localhost:8000')));
    }

    /**
     * Handle SSO login from Portal Utama AJI (Standar PFMEA)
     */
    public function loginPortalAJI(Request $request)
    {
        $rawToken = $request->token ?? $request->input('token');
        $portalUrl = rtrim(config('services.portal_aji.base_url', env('API_BASE_URL', 'http://localhost:8000')), '/');

        // Jika tidak ada token yang dikirim
        if (empty($rawToken)) {
            if (Auth::check()) {
                return redirect()->route('dashboard');
            }
            return redirect()->away($portalUrl);
        }

        Log::info('SSO Login received raw token: ' . substr($rawToken ?? '', 0, 30) . '...');
        $client = new Client([
            'timeout' => 10.0,
            'connect_timeout' => 5.0,
        ]);

        // Daftar kemungkinan format token yang dikirim portal utama
        $candidateTokens = [];
        if (!empty($rawToken)) {
            // 1. Plain token asli
            $candidateTokens[] = $rawToken;

            // 2. Base64 decoded (jika portal utama mengirim base64 encode)
            $decoded = base64_decode($rawToken, true);
            if ($decoded !== false && $decoded !== $rawToken) {
                $candidateTokens[] = $decoded;
            }

            // 3. Laravel Decrypt (jika dienkripsi via Crypt::encrypt)
            try {
                $decrypted = \Illuminate\Support\Facades\Crypt::decryptString($rawToken);
                $candidateTokens[] = $decrypted;
            } catch (\Exception $e) {
                // Not encrypted with current app key
            }
        }

        $authenticatedUser = null;

        // 1. Coba verifikasi via API HTTP ke Portal Utama (/api/user)
        foreach ($candidateTokens as $token) {
            try {
                $response = $client->get($portalUrl . '/api/user', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept' => 'application/json',
                    ],
                ]);

                $data = json_decode($response->getBody()->getContents(), true);

                if (isset($data['status']) && $data['status'] === 'success') {
                    $authenticatedUser = $data['user'];
                    break;
                } elseif (isset($data['id']) || isset($data['username']) || isset($data['email'])) {
                    $authenticatedUser = $data;
                    break;
                }
            } catch (\Exception $e) {
                Log::debug('SSO Token candidate failed: ' . $e->getMessage());
            }
        }

        // 2. Fallback: Verifikasi langsung ke tabel personal_access_tokens di main_db jika HTTP terhambat
        if (!$authenticatedUser && !empty($candidateTokens)) {
            try {
                foreach ($candidateTokens as $cand) {
                    $parts = explode('|', $cand, 2);
                    $hashed = count($parts) === 2 ? hash('sha256', $parts[1]) : hash('sha256', $cand);
                    $tokenQuery = \Illuminate\Support\Facades\DB::connection('main_db')->table('personal_access_tokens');
                    if (count($parts) === 2 && is_numeric($parts[0])) {
                        $tokenQuery->where('id', $parts[0]);
                    }
                    $tokenRecord = $tokenQuery->where('token', $hashed)->first();
                    if ($tokenRecord) {
                        $portalUser = \Illuminate\Support\Facades\DB::connection('main_db')->table('users')->where('id', $tokenRecord->tokenable_id)->first();
                        if ($portalUser) {
                            $authenticatedUser = (array) $portalUser;
                            Log::info('SSO token verified via direct database fallback for user: ' . ($portalUser->username ?? $portalUser->npk));
                            break;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('SSO database fallback lookup failed: ' . $e->getMessage());
            }
        }

        if ($authenticatedUser) {
            $incomingUsername = $authenticatedUser['username'] ?? '';
            $incomingNpk = $authenticatedUser['npk'] ?? '';
            $cleanNpk = !empty($incomingNpk) ? ltrim($incomingNpk, '0') : '';
            $paddedNpk = !empty($cleanNpk) && is_numeric($cleanNpk) ? str_pad($cleanNpk, 4, '0', STR_PAD_LEFT) : $incomingNpk;
            $incomingEmail = $authenticatedUser['email'] ?? '';
            $incomingName = $authenticatedUser['name'] ?? '';

            // Cari user berdasarkan username, npk (dengan/tanpa leading zero), email, atau nama
            $user = User::where(function ($q) use ($incomingUsername, $incomingNpk, $cleanNpk, $paddedNpk, $incomingEmail, $incomingName) {
                if (!empty($incomingUsername)) {
                    $q->where('username', $incomingUsername);
                }
                if (!empty($incomingNpk)) {
                    $q->orWhere('npk', $incomingNpk);
                }
                if (!empty($cleanNpk)) {
                    $q->orWhere('npk', $cleanNpk);
                }
                if (!empty($paddedNpk)) {
                    $q->orWhere('npk', $paddedNpk);
                }
                if (!empty($incomingEmail)) {
                    $q->orWhere('email', $incomingEmail);
                }
                if (!empty($incomingName)) {
                    $q->orWhere('full_name', $incomingName)->orWhere('name', $incomingName);
                }
            })->first();

            if (!$user) {
                // Jika user belum ada di database lokal Crushing, otomatis buatkan akun
                $incomingRole = 'operator';
                if (!empty($authenticatedUser['role'])) {
                    $rawRole = is_array($authenticatedUser['role']) ? ($authenticatedUser['role'][0] ?? 'operator') : $authenticatedUser['role'];
                    $incomingRole = strtolower($rawRole);
                }

                $user = User::create([
                    'npk' => $authenticatedUser['npk'] ?? $authenticatedUser['username'] ?? 'NPK-' . time(),
                    'username' => $authenticatedUser['username'] ?? ($authenticatedUser['npk'] ?? 'user_' . time()),
                    'nickname' => $authenticatedUser['nickname'] ?? explode(' ', $authenticatedUser['name'] ?? 'User')[0],
                    'full_name' => $authenticatedUser['name'] ?? $authenticatedUser['username'] ?? 'User',
                    'name' => $authenticatedUser['name'] ?? $authenticatedUser['username'] ?? 'User',
                    'email' => $authenticatedUser['email'] ?? null,
                    'password' => Hash::make(Str::random(16)),
                    'role' => $incomingRole,
                    'dept_id' => $authenticatedUser['dept_id'] ?? null,
                    'detail_dept_id' => $authenticatedUser['detail_dept_id'] ?? null,
                    'position_id' => $authenticatedUser['position_id'] ?? null,
                    'gender' => $authenticatedUser['gender'] ?? null,
                    'is_active' => true,
                ]);
            } else {
                // Sinkronisasi data position & department dari payload SSO jika ada
                $syncFields = [];
                if (isset($authenticatedUser['name']) && empty($user->full_name)) {
                    $syncFields['full_name'] = $authenticatedUser['name'];
                    $syncFields['name'] = $authenticatedUser['name'];
                }
                if (isset($authenticatedUser['email']) && empty($user->email)) {
                    $syncFields['email'] = $authenticatedUser['email'];
                }
                if (isset($authenticatedUser['position_id']) && $authenticatedUser['position_id'] !== null) {
                    $syncFields['position_id'] = $authenticatedUser['position_id'];
                }
                if (isset($authenticatedUser['dept_id']) && $authenticatedUser['dept_id'] !== null) {
                    $syncFields['dept_id'] = $authenticatedUser['dept_id'];
                }
                if (isset($authenticatedUser['detail_dept_id']) && $authenticatedUser['detail_dept_id'] !== null) {
                    $syncFields['detail_dept_id'] = $authenticatedUser['detail_dept_id'];
                }
                if (!empty($syncFields)) {
                    $user->update($syncFields);
                }
            }

            // Sinkronisasi roles Spatie jika ada
            if (isset($authenticatedUser['role']) && !empty($authenticatedUser['role'])) {
                $incomingRoles = is_array($authenticatedUser['role']) ? $authenticatedUser['role'] : [$authenticatedUser['role']];
                try {
                    foreach ($incomingRoles as $rName) {
                        if (!empty($rName)) {
                            Role::firstOrCreate(['name' => $rName]);
                        }
                    }
                    $localRoles = $user->roles()->pluck('name')->toArray();
                    $mergedRoles = array_unique(array_merge($incomingRoles, $localRoles));
                    $user->syncRoles($mergedRoles);
                } catch (\Throwable $e) {
                    Log::warning('SSO role sync warning: ' . $e->getMessage());
                }
            }

            Auth::login($user, true);
            $user->update(['last_login_at' => \Carbon\Carbon::now()]);
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        // Fallback jika API token ditolak tapi request datang dari session portal aktif
        Log::warning('SSO Login: Semua kandidat token gagal diverifikasi ke ' . $portalUrl . '/api/user');
        return redirect()->away($portalUrl . '?error=Token SSO tidak valid atau kedaluwarsa');
    }

    /**
     * API Sinkronisasi data User, Department, Position dari Portal Utama AJI (Standar PFMEA)
     */
    public function updateDataAPI(Request $request)
    {
        // 1. Validasi Keamanan: Secret Token
        $configuredSecret = config('services.portal_aji.sync_secret', env('PORTAL_SYNC_SECRET'));
        if (!empty($configuredSecret)) {
            $providedSecret = $request->header('X-Portal-Token')
                ?? $request->header('X-Portal-Secret')
                ?? $request->bearerToken()
                ?? $request->input('secret');

            if (!$providedSecret || !hash_equals((string) $configuredSecret, (string) $providedSecret)) {
                Log::warning('updateDataAPI: Unauthorized attempt with invalid secret from IP: ' . $request->ip());
                return response()->json(['error' => 'Unauthorized: Invalid sync secret'], 401);
            }
        }

        // 2. Validasi Keamanan: IP Whitelist (opsional jika diset)
        $allowedIpsConfig = config('services.portal_aji.allowed_ips', env('PORTAL_ALLOWED_IPS'));
        if (!empty($allowedIpsConfig)) {
            $allowedIps = array_filter(array_map('trim', explode(',', $allowedIpsConfig)));
            if (!in_array($request->ip(), $allowedIps, true)) {
                Log::warning('updateDataAPI: Forbidden access attempt from unauthorized IP: ' . $request->ip());
                return response()->json(['error' => 'Forbidden: IP not authorized'], 403);
            }
        }

        try {
            // Validasi input data
            $request->validate([
                'users' => 'required|array',
                'departments' => 'required|array',
                'detail_departments' => 'required|array',
                'positions' => 'required|array',
            ]);

            // Mengupdate model Department
            foreach ($request->input('departments') as $deptData) {
                Department::updateOrCreate(
                    ['id' => $deptData['id']],
                    [
                        'code' => $deptData['code'],
                        'name' => $deptData['name'],
                        'email_depthead' => $deptData['email_depthead'] ?? null,
                        'email_spv' => $deptData['email_spv'] ?? null,
                        'email_members' => $deptData['email_members'] ?? null,
                        'deleted_at' => $deptData['deleted_at'] ?? null,
                    ]
                );
            }

            // Mengupdate model DetailDepartement
            foreach ($request->input('detail_departments') as $detailDeptData) {
                DetailDepartement::updateOrCreate(
                    ['id' => $detailDeptData['id']],
                    [
                        'departement_id' => $detailDeptData['departement_id'],
                        'name' => $detailDeptData['name'],
                        'code' => $detailDeptData['code'] ?? null,
                        'email_depthead' => $detailDeptData['email_depthead'] ?? null,
                        'email_director' => $detailDeptData['email_director'] ?? null,
                        'email_spv' => $detailDeptData['email_spv'] ?? null,
                        'email_members' => $detailDeptData['email_members'] ?? null,
                    ]
                );
            }

            // Mengupdate model Position
            foreach ($request->input('positions') as $positionData) {
                Position::updateOrCreate(
                    ['id' => $positionData['id']],
                    [
                        'position' => $positionData['position'],
                        'code' => $positionData['code'],
                    ]
                );
            }

            // Ambil data roles dan permissions dari request jika ada
            $allRole = $request->input('allRole', []);
            $allPermission = $request->input('allPermission', []);

            if (!empty($allPermission) && is_array($allPermission)) {
                foreach ($allPermission as $permissionData) {
                    if (!empty($permissionData['name'])) {
                        Permission::firstOrCreate(['name' => $permissionData['name']]);
                    }
                }
            }

            if (!empty($allRole) && is_array($allRole)) {
                foreach ($allRole as $roleData) {
                    if (empty($roleData['name'])) continue;
                    $newRole = Role::firstOrCreate(['name' => $roleData['name']]);
                    $permissions = [];
                    if (!empty($roleData['permissions']) && is_array($roleData['permissions'])) {
                        foreach ($roleData['permissions'] as $pData) {
                            if (!empty($pData['name'])) {
                                $np = Permission::firstOrCreate(['name' => $pData['name']]);
                                $permissions[] = $np->name;
                            }
                        }
                    }
                    $newRole->syncPermissions($permissions);
                }
            }

            // Mengupdate model User
            foreach ($request->input('users') as $userData) {
                if (!empty($userData['deleted_at'])) {
                    $deleteUser = User::where('npk', $userData['npk'])->first();
                    if ($deleteUser) {
                        $deleteUser->delete();
                    }
                } else {
                    $roleVal = 'operator';
                    if (!empty($userData['role'])) {
                        $roleVal = is_array($userData['role']) ? ($userData['role'][0] ?? 'operator') : $userData['role'];
                    }

                    $user = User::updateOrCreate(
                        ['npk' => $userData['npk']],
                        [
                            'name' => $userData['name'] ?? null,
                            'full_name' => $userData['name'] ?? $userData['username'] ?? 'User',
                            'email' => $userData['email'] ?? null,
                            'username' => $userData['username'] ?? ($userData['npk'] ?? null),
                            'gender' => $userData['gender'] ?? null,
                            'tgl_masuk' => $userData['tgl_masuk'] ?? null,
                            'tgl_lahir' => $userData['tgl_lahir'] ?? null,
                            'dept_id' => $userData['dept_id'] ?? null,
                            'position_id' => $userData['position_id'] ?? null,
                            'detail_dept_id' => $userData['detail_dept_id'] ?? null,
                            'golongan' => $userData['golongan'] ?? null,
                            'role' => strtolower($roleVal),
                            'email_verified_at' => $userData['email_verified_at'] ?? null,
                            'is_active' => true,
                        ]
                    );

                    if (isset($userData['role']) && !empty($userData['role'])) {
                        $incomingRoles = is_array($userData['role']) ? $userData['role'] : [$userData['role']];
                        $user->syncRoles($incomingRoles);
                    }
                }
            }

            return response()->json(['success' => 'Data updated successfully']);
        } catch (\Exception $e) {
            Log::error('Data update error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

