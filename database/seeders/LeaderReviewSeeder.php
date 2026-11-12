<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use App\Models\ActivityLog;
use App\Models\Part;
use Carbon\Carbon;

class LeaderReviewSeeder extends Seeder
{
    public function run()
    {
        $part = Part::first();
        $partNumber = $part ? $part->part_number : '37-AX02STM416';
        $partName = $part ? $part->part_name : 'BOLT HEX M4X16 ASSY PAMA FLOOD LAMP';
        $line = $part ? $part->line : 'AMK 1';
        $model = $part ? $part->model : 'PAMA';
        $price = $part ? $part->price : 25000;

        $ticketNumber = 'CT-' . date('Ymd-His') . '-REV';

        $ticket = CrushingTicket::create([
            'ticket_number' => $ticketNumber,
            'line' => $line,
            'shift' => 'Shift A',
            'status' => 'Need Leader Approval',
            'operator_npk' => '0022',
            'operator_name' => 'Umu Toharoh',
            'remarks' => 'Part scrap assembly line, ada selisih jumlah fisik saat penarikan barang.',
            'need_leader_reason' => 'Jumlah fisik berbeda (Fisik 2 pcs, Sistem 5 pcs). Butuh koreksi dan approval Leader.',
            'created_at' => Carbon::now()->subMinutes(20),
            'updated_at' => Carbon::now(),
        ]);

        CrushingTransaction::create([
            'ticket_id' => $ticket->id,
            'line' => $line,
            'model' => $model,
            'part_number' => $partNumber,
            'part_name' => $partName,
            'quantity' => 5,
            'jenis_ng' => 'Bocor / Baret',
            'source_type' => 'manual',
            'price' => $price,
            'shift' => 'Shift A',
            'validation_status' => 'Rejected',
            'created_at' => Carbon::now()->subMinutes(20),
            'updated_at' => Carbon::now(),
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => 'umu.t (0022)',
            'activity' => 'Tiket dibuat dengan 1 item part (Status: Pending Pulling)',
            'created_at' => Carbon::now()->subMinutes(20),
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => 'umu.t (0022)',
            'activity' => 'Eskalasi ke Leader: Jumlah fisik berbeda (Fisik 2 pcs, Sistem 5 pcs). Butuh koreksi dan approval Leader.',
            'created_at' => Carbon::now(),
        ]);

        $this->command->info("Seeded ticket {$ticketNumber} for Leader Review!");
        return $ticket;
    }
}

