<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'npk',
        'username',
        'nickname',
        'full_name',
        'name',
        'email',
        'password',
        'role',
        'dept_id',
        'detail_dept_id',
        'position_id',
        'gender',
        'tgl_masuk',
        'tgl_lahir',
        'golongan',
        'is_active',
        'email_verified_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    protected $dates = ['deleted_at', 'tgl_masuk', 'tgl_lahir'];

    /**
     * Mutator password: jika belum di-hash, hash secara otomatis
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = \Illuminate\Support\Facades\Hash::needsRehash($value) ? bcrypt($value) : $value;
        }
    }

    /**
     * Accessor 'name' fallback ke full_name atau username
     */
    public function getNameAttribute($value)
    {
        return $value ?: ($this->attributes['full_name'] ?? $this->attributes['username'] ?? 'User');
    }

    /**
     * Accessor 'full_name' fallback ke name atau username
     */
    public function getFullNameAttribute($value)
    {
        return $value ?: ($this->attributes['name'] ?? $this->attributes['username'] ?? 'User');
    }

    /**
     * Accessor 'nickname' fallback ke kata pertama nama
     */
    public function getNicknameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        $displayName = $this->name ?: $this->full_name ?: $this->username ?: 'User';
        return explode(' ', trim($displayName))[0];
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class, 'user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id', 'id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }

    public function detail_department()
    {
        return $this->belongsTo(DetailDepartement::class, 'detail_dept_id', 'id');
    }

    /**
     * Get live user profile data directly from main portal aji_db.users table (Standar PFMEA)
     */
    public function getAjiProfileAttribute()
    {
        if (!array_key_exists('_aji_profile', $this->attributes)) {
            try {
                $profile = \Illuminate\Support\Facades\DB::connection('main_db')
                    ->table('users')
                    ->where('username', $this->username)
                    ->orWhere('npk', $this->npk)
                    ->first();
                $this->attributes['_aji_profile'] = $profile;
            } catch (\Throwable $e) {
                $this->attributes['_aji_profile'] = null;
            }
        }
        return $this->attributes['_aji_profile'];
    }

    /**
     * Get position name dynamically from main portal aji_db or local (Standar PFMEA)
     */
    public function getPositionNameAttribute(): ?string
    {
        $ajiProfile = $this->aji_profile;
        if ($ajiProfile && !empty($ajiProfile->position_id)) {
            try {
                $pos = Position::find($ajiProfile->position_id);
                if ($pos) return $pos->position ?? $pos->name;
            } catch (\Throwable $e) {}
        }
        return $this->position?->position ?? $this->position?->name ?? null;
    }

    /**
     * Get department name dynamically from main portal aji_db or local (Standar PFMEA)
     */
    public function getDepartmentNameAttribute(): ?string
    {
        $ajiProfile = $this->aji_profile;
        if ($ajiProfile && !empty($ajiProfile->dept_id)) {
            try {
                $dept = Department::find($ajiProfile->dept_id);
                if ($dept) return $dept->name;
            } catch (\Throwable $e) {}
        }
        return $this->department?->name ?? $this->detail_department?->name ?? null;
    }

    /**
     * Get formatted role and department string (e.g., "Foreman Produksi") (Standar PFMEA)
     */
    public function getFormattedRoleAttribute(): string
    {
        $pos = $this->position_name;
        $dept = $this->department_name;
        if ($pos && $dept) {
            return "{$pos} {$dept}";
        }
        return $pos ?: ($dept ?: strtoupper($this->role ?? ''));
    }

    /**
     * Helper cek role (kompatibel kolom role lokal dan Spatie role)
     */
    public function isRole($role)
    {
        if (strtolower($this->role ?? '') === strtolower($role)) {
            return true;
        }
        try {
            return $this->hasRole($role);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function hasAnyRole(array $roles)
    {
        $normalized = array_map('strtolower', $roles);
        if (in_array(strtolower($this->role ?? ''), $normalized, true)) {
            return true;
        }
        try {
            foreach ($roles as $r) {
                if ($this->hasRole($r)) {
                    return true;
                }
            }
        } catch (\Throwable $e) {}
        return false;
    }

    /**
     * Cek apakah pengguna berada di tingkat atas member (Leader, Foreman, SPV, Admin, MARIS)
     */
    public function isAboveMember(): bool
    {
        $aboveRoles = ['admin', 'leader', 'foreman', 'supervisor', 'spv', 'maris'];
        return $this->hasAnyRole($aboveRoles) 
            || in_array(strtolower($this->role ?? ''), $aboveRoles, true);
    }

    /**
     * Cek apakah pengguna adalah operator / member biasa
     */
    public function isMember(): bool
    {
        return !$this->isAboveMember();
    }
}
