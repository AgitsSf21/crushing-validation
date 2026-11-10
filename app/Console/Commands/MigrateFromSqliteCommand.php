<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDO;

class MigrateFromSqliteCommand extends Command
{
    protected $signature = 'crushing:migrate-sqlite {--path= : Path to Flask SQLite database.db}';
    protected $description = 'Migrate data from Flask SQLite database.db into Laravel';

    public function handle()
    {
        $relativeCandidate = base_path('../Crushing Validation/Crushing Validation/instance/database.db');
        $defaultPath = file_exists($relativeCandidate) 
            ? $relativeCandidate 
            : database_path('database.sqlite');
        $dbPath = $this->option('path') ?: $defaultPath;

        if (!file_exists($dbPath)) {
            $this->error("Database file not found at: {$dbPath}");
            return 1;
        }

        $this->info("Connecting to source SQLite: {$dbPath}");
        $pdo = new PDO("sqlite:{$dbPath}");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 1. Users
        $this->info("Migrating Users...");
        $users = $pdo->query("SELECT * FROM user")->fetchAll(PDO::FETCH_ASSOC);
        $userCount = 0;
        foreach ($users as $u) {
            $password = ($u['username'] === 'admin') ? Hash::make('admin123') : Hash::make($u['npk'] ?: '123456');

            DB::table('users')->updateOrInsert(
                ['npk' => $u['npk']],
                [
                    'id' => $u['id'],
                    'username' => $u['username'],
                    'nickname' => $u['nickname'] ?? $u['username'],
                    'full_name' => $u['full_name'],
                    'password' => $password,
                    'role' => strtolower($u['role'] ?? 'operator'),
                    'is_active' => (bool) ($u['is_active'] ?? 1),
                    'created_at' => $u['created_at'] ?? now(),
                    'last_login_at' => $u['last_login_at'] ?? null,
                ]
            );
            $userCount++;
        }
        $this->info("Migrated {$userCount} users.");

        // 2. NG Masters
        $this->info("Migrating NG Master data...");
        try {
            $ngClass = $pdo->query("SELECT * FROM ng_classification")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($ngClass as $c) {
                DB::table('ng_classifications')->updateOrInsert(['id' => $c['id']], ['name' => $c['name'], 'created_at' => $c['created_at'] ?? now()]);
            }
        } catch (\Exception $e) {}

        try {
            $ngTypes = $pdo->query("SELECT * FROM ng_type")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($ngTypes as $t) {
                DB::table('ng_types')->updateOrInsert(['id' => $t['id']], ['name' => $t['name'], 'created_at' => $t['created_at'] ?? now()]);
            }
        } catch (\Exception $e) {}

        // 3. Parts
        $this->info("Migrating Master Parts...");
        $parts = $pdo->query("SELECT * FROM part")->fetchAll(PDO::FETCH_ASSOC);
        $partCount = 0;
        foreach ($parts as $p) {
            DB::table('parts')->updateOrInsert(
                [
                    'line' => $p['line'],
                    'model' => $p['model'],
                    'part_number' => $p['part_number'],
                ],
                [
                    'id' => $p['id'],
                    'sku' => $p['sku'] ?? null,
                    'qty_child' => $p['qty_child'] ?? 1,
                    'part_name' => $p['part_name'],
                    'return_location' => $p['return_location'] ?? null,
                    'price' => $p['price'] ?? 0,
                    'photo' => $p['photo'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $partCount++;
        }
        $this->info("Migrated {$partCount} parts.");

        // 4. Crushing Tickets
        $this->info("Migrating Crushing Tickets...");
        $tickets = $pdo->query("SELECT * FROM crushing_ticket")->fetchAll(PDO::FETCH_ASSOC);
        $ticketCount = 0;
        foreach ($tickets as $tk) {
            DB::table('crushing_tickets')->updateOrInsert(
                ['ticket_number' => $tk['ticket_number']],
                [
                    'id' => $tk['id'],
                    'line' => $tk['line'],
                    'shift' => $tk['shift'],
                    'status' => $tk['status'] ?? 'Pending Pulling',
                    'need_leader_reason' => $tk['need_leader_reason'] ?? null,
                    'operator_npk' => $tk['operator_npk'] ?? null,
                    'operator_name' => $tk['operator_name'] ?? null,
                    'approved_at' => $tk['approved_at'] ?? null,
                    'approved_by' => $tk['approved_by'] ?? null,
                    'remarks' => $tk['remarks'] ?? null,
                    'maris_transaction_number' => $tk['maris_transaction_number'] ?? null,
                    'maris_input_at' => $tk['maris_input_at'] ?? null,
                    'maris_input_by' => $tk['maris_input_by'] ?? null,
                    'created_at' => $tk['created_at'] ?? now(),
                    'updated_at' => $tk['created_at'] ?? now(),
                ]
            );
            $ticketCount++;
        }
        $this->info("Migrated {$ticketCount} tickets.");

        // 5. Crushing Transactions
        $this->info("Migrating Crushing Transactions...");
        $transactions = $pdo->query("SELECT * FROM crushing_transaction")->fetchAll(PDO::FETCH_ASSOC);
        $trxCount = 0;
        foreach ($transactions as $tr) {
            DB::table('crushing_transactions')->updateOrInsert(
                ['id' => $tr['id']],
                [
                    'temp_ticket' => $tr['temp_ticket'] ?? null,
                    'ticket_id' => $tr['ticket_id'] ?? null,
                    'line' => $tr['line'],
                    'model' => $tr['model'],
                    'part_number' => $tr['part_number'],
                    'part_name' => $tr['part_name'],
                    'quantity' => $tr['quantity'],
                    'jenis_ng' => $tr['jenis_ng'] ?? null,
                    'source_type' => $tr['source_type'] ?? 'manual',
                    'price' => $tr['price'] ?? 0,
                    'shift' => $tr['shift'],
                    'validation_status' => $tr['validation_status'] ?? 'Waiting',
                    'validated_at' => $tr['validated_at'] ?? null,
                    'validated_by' => $tr['validated_by'] ?? null,
                    'created_at' => $tr['created_at'] ?? now(),
                    'updated_at' => $tr['created_at'] ?? now(),
                ]
            );
            $trxCount++;
        }
        $this->info("Migrated {$trxCount} transaction items.");

        // 6. Activity Logs
        $this->info("Migrating Activity Logs...");
        try {
            $logs = $pdo->query("SELECT * FROM activity_log")->fetchAll(PDO::FETCH_ASSOC);
            $logCount = 0;
            foreach ($logs as $l) {
                DB::table('activity_logs')->updateOrInsert(
                    ['id' => $l['id']],
                    [
                        'ticket_id' => $l['ticket_id'],
                        'actor' => $l['actor'],
                        'activity' => $l['activity'],
                        'created_at' => $l['created_at'] ?? now(),
                        'updated_at' => $l['created_at'] ?? now(),
                    ]
                );
                $logCount++;
            }
            $this->info("Migrated {$logCount} activity logs.");
        } catch (\Exception $e) {}

        // 7. Maris Closing
        try {
            $periods = $pdo->query("SELECT * FROM maris_closing_period")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($periods as $mp) {
                DB::table('maris_closing_periods')->updateOrInsert(
                    ['period_number' => $mp['period_number']],
                    [
                        'id' => $mp['id'],
                        'closed_at' => $mp['closed_at'],
                        'closed_by' => $mp['closed_by'],
                        'ticket_count' => $mp['ticket_count'],
                        'total_amount' => $mp['total_amount'],
                        'notes' => $mp['notes'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            $closeTickets = $pdo->query("SELECT * FROM maris_closing_ticket")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($closeTickets as $ct) {
                DB::table('maris_closing_tickets')->updateOrInsert(
                    ['ticket_id' => $ct['ticket_id']],
                    [
                        'id' => $ct['id'],
                        'period_id' => $ct['period_id'],
                        'ticket_number_snapshot' => $ct['ticket_number_snapshot'],
                        'maris_number_snapshot' => $ct['maris_number_snapshot'],
                        'amount_snapshot' => $ct['amount_snapshot'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        } catch (\Exception $e) {}

        $this->info("=== DATA MIGRATION COMPLETED SUCCESSFULLY ===");
        return 0;
    }
}