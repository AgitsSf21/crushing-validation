@extends('layouts.app-master')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Utama')

@section('content')
<style>
    /* Dynamic Inspinia Card Hover & Micro-interactions */
    .dashboard-stat-link {
        display: block;
        text-decoration: none !important;
        color: inherit !important;
        margin-bottom: 20px;
    }
    .dashboard-stat-card {
        background: #ffffff;
        border: 1px solid #e7eaec;
        border-radius: 8px;
        transition: transform 0.22s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.22s cubic-bezier(0.165, 0.84, 0.44, 1), border-color 0.22s ease;
        overflow: hidden;
        position: relative;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
        cursor: pointer;
    }
    .dashboard-stat-link:hover .dashboard-stat-card {
        transform: translateY(-5px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.08);
    }
    
    /* Top Accent Line */
    .dashboard-stat-card.card-accent-teal { border-top: 3.5px solid #1ab394; }
    .dashboard-stat-card.card-accent-warning { border-top: 3.5px solid #f8ac59; }
    .dashboard-stat-card.card-accent-danger { border-top: 3.5px solid #ed5565; }
    .dashboard-stat-card.card-accent-primary { border-top: 3.5px solid #2563eb; }

    /* Circular Icons */
    .icon-circle-bg {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease;
    }
    .dashboard-stat-link:hover .icon-circle-bg {
        transform: scale(1.12) rotate(4deg);
    }
    .icon-circle-teal {
        background: rgba(26, 179, 148, 0.12);
        color: #1ab394;
    }
    .icon-circle-warning {
        background: rgba(248, 172, 89, 0.14);
        color: #f8ac59;
    }
    .icon-circle-danger {
        background: rgba(237, 85, 101, 0.12);
        color: #ed5565;
    }
    .icon-circle-primary {
        background: rgba(37, 99, 235, 0.12);
        color: #2563eb;
    }

    /* Interactive Card Footer */
    .stat-card-footer {
        padding: 8px 18px;
        background: #fafbfc;
        border-top: 1px solid #f1f5f9;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s ease;
    }
    .stat-card-footer i.card-arrow {
        transition: transform 0.2s ease;
    }
    .dashboard-stat-link:hover .stat-card-footer {
        background: #f8fafc;
        color: #0f172a;
    }
    .dashboard-stat-link:hover .stat-card-footer i.card-arrow {
        transform: translateX(4px);
    }
    .dashboard-stat-link:hover .card-accent-teal .stat-card-footer { color: #1ab394; }
    .dashboard-stat-link:hover .card-accent-warning .stat-card-footer { color: #ea580c; }
    .dashboard-stat-link:hover .card-accent-danger .stat-card-footer { color: #dc2626; }
    .dashboard-stat-link:hover .card-accent-primary .stat-card-footer { color: #2563eb; }

    /* Header Table Action Buttons (Rapi, Proporsional & Presisi) */
    .dashboard-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 30px;
        padding: 0 13px;
        font-size: 11.5px;
        font-weight: 600;
        border-radius: 5px;
        text-decoration: none !important;
        transition: all 0.2s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        line-height: 1;
        white-space: nowrap;
    }
    .dashboard-action-btn i {
        font-size: 11.5px;
    }
    /* Tombol Orange: Buat E-Ticket Baru */
    .btn-action-orange {
        background: #f8ac59 !important;
        border: 1px solid #e09b4c !important;
        color: #ffffff !important;
    }
    .btn-action-orange i {
        color: #ffffff !important;
    }
    .btn-action-orange:hover {
        background: #e09b4c !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(248, 172, 89, 0.35);
        color: #ffffff !important;
    }
    /* Tombol Teal: Lihat Semua Tiket */
    .btn-action-teal {
        background: #1ab394 !important;
        border: 1px solid #16987e !important;
        color: #ffffff !important;
    }
    .btn-action-teal i {
        color: #ffffff !important;
    }
    .btn-action-teal:hover {
        background: #16987e !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(26, 179, 148, 0.35);
        color: #ffffff !important;
    }
</style>

<!-- 4 Kartu Metrik (Format Sesuai Monitoring Tiket, Dinamis & Interaktif) -->
<div class="row">
    <!-- Kartu 1: Tiket Hari Ini -->
    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('monitoring.index', ['date_from' => $todayDateFormatted ?? date('Y-m-d'), 'date_to' => $todayDateFormatted ?? date('Y-m-d')]) }}" class="dashboard-stat-link" title="Klik untuk filter tiket hari ini di Monitoring">
            <div class="dashboard-stat-card card-accent-teal">
                <div class="p-3" style="padding: 18px 20px 14px 20px;">
                    <div class="d-flex justify-content-between align-items-center m-b-xs">
                        <span style="font-size: 13px; font-weight: 700; color: #495057;">Tiket Hari Ini</span>
                        <span class="badge" style="background: #e6f7f4; color: #1ab394; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Hari Ini</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <div class="stat-number count-up" data-target="{{ $todayTicketsCount }}" style="font-size: 34px; font-weight: 700; color: #1ab394; line-height: 1.1;">
                                {{ $todayTicketsCount }}
                            </div>
                            <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                                Total tiket dibuat hari ini
                            </div>
                        </div>
                        <div class="icon-circle-bg icon-circle-teal">
                            <i class="fa fa-calendar-check-o fa-lg"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card-footer d-flex justify-content-between align-items-center">
                    <span>Lihat tiket hari ini</span>
                    <i class="fa fa-arrow-circle-right card-arrow"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 2: Menunggu Pulling -->
    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('monitoring.index', ['status' => 'Pending Pulling']) }}" class="dashboard-stat-link" title="Klik untuk filter tiket Menunggu Pulling di Monitoring">
            <div class="dashboard-stat-card card-accent-warning">
                <div class="p-3" style="padding: 18px 20px 14px 20px;">
                    <div class="d-flex justify-content-between align-items-center m-b-xs">
                        <span style="font-size: 13px; font-weight: 700; color: #495057;">Menunggu Pulling</span>
                        <span class="badge" style="background: #fef7ed; color: #ea580c; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Antrean Cek</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <div class="stat-number count-up" data-target="{{ $pendingPullingCount }}" style="font-size: 34px; font-weight: 700; color: #f8ac59; line-height: 1.1;">
                                {{ $pendingPullingCount }}
                            </div>
                            <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                                Menunggu validasi fisik pulling
                            </div>
                        </div>
                        <div class="icon-circle-bg icon-circle-warning">
                            <i class="fa fa-clock-o fa-lg"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card-footer d-flex justify-content-between align-items-center">
                    <span>Lihat antrean pulling</span>
                    <i class="fa fa-arrow-circle-right card-arrow"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 3: Review Leader -->
    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('monitoring.index', ['status' => 'Need Leader Approval']) }}" class="dashboard-stat-link" title="Klik untuk filter tiket Review Leader di Monitoring">
            <div class="dashboard-stat-card card-accent-danger">
                <div class="p-3" style="padding: 18px 20px 14px 20px;">
                    <div class="d-flex justify-content-between align-items-center m-b-xs">
                        <span style="font-size: 13px; font-weight: 700; color: #495057;">Review Leader</span>
                        <span class="badge" style="background: #fef2f2; color: #dc2626; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Part Ditolak</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <div class="stat-number count-up" data-target="{{ $needLeaderCount }}" style="font-size: 34px; font-weight: 700; color: #ed5565; line-height: 1.1;">
                                {{ $needLeaderCount }}
                            </div>
                            <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                                Part ditolak petugas pulling
                            </div>
                        </div>
                        <div class="icon-circle-bg icon-circle-danger">
                            <i class="fa fa-exclamation-circle fa-lg"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card-footer d-flex justify-content-between align-items-center">
                    <span>Lihat tiket review leader</span>
                    <i class="fa fa-arrow-circle-right card-arrow"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Kartu 4: Disetujui Pulling -->
    <div class="col-lg-3 col-sm-6">
        <a href="{{ route('monitoring.index', ['status' => 'Approved']) }}" class="dashboard-stat-link" title="Klik untuk filter tiket Disetujui Pulling di Monitoring">
            <div class="dashboard-stat-card card-accent-primary">
                <div class="p-3" style="padding: 18px 20px 14px 20px;">
                    <div class="d-flex justify-content-between align-items-center m-b-xs">
                        <span style="font-size: 13px; font-weight: 700; color: #495057;">Disetujui Pulling</span>
                        <span class="badge" style="background: #eff6ff; color: #2563eb; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Selesai</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <div class="stat-number count-up" data-target="{{ $approvedPullingCount }}" style="font-size: 34px; font-weight: 700; color: #2563eb; line-height: 1.1;">
                                {{ $approvedPullingCount }}
                            </div>
                            <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                                Verifikasi fisik telah disetujui
                            </div>
                        </div>
                        <div class="icon-circle-bg icon-circle-primary">
                            <i class="fa fa-check-circle fa-lg"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card-footer d-flex justify-content-between align-items-center">
                    <span>Lihat tiket disetujui</span>
                    <i class="fa fa-arrow-circle-right card-arrow"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Tabel 10 Tiket Terbaru (Format Asli Bersih & Rapi) -->
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins" style="border: 1px solid #e7eaec; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
            <div class="ibox-title d-flex justify-content-between align-items-center" style="border-radius: 8px 8px 0 0; padding: 14px 22px; border-bottom: 1px solid #edf2f7; background: #ffffff;">
                <h5 style="font-size: 15px; font-weight: 700; color: #2f4050; margin: 0; display: inline-flex; align-items: center;">
                    <i class="fa fa-history text-navy mr-2" style="font-size: 16px;"></i> 10 Tiket Terbaru
                </h5>
                <div style="display: inline-flex; align-items: center; gap: 8px;">
                    @if(auth()->user()->hasAnyRole(['operator', 'admin', 'leader']))
                    <a href="{{ route('production.index') }}" class="dashboard-action-btn btn-action-orange" title="Buat E-Ticket Baru">
                        <i class="fa fa-plus-circle"></i>
                        <span>Buat E-Ticket Baru</span>
                    </a>
                    @endif
                    <a href="{{ route('monitoring.index') }}" class="dashboard-action-btn btn-action-teal" title="Lihat Semua Tiket di Monitoring">
                        <i class="fa fa-list"></i>
                        <span>Lihat Semua Tiket</span>
                    </a>
                </div>
            </div>
            <div class="ibox-content" style="padding: 0; border-radius: 0 0 8px 8px;">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle" style="margin-bottom: 0;">
                        <thead>
                            <tr style="background: #fafbfc; border-bottom: 2px solid #e7eaec; color: #64748b; font-size: 12px;">
                                <th style="padding: 14px 22px; font-weight: 700;">No. Tiket</th>
                                <th style="padding: 14px 15px; font-weight: 700;">Waktu Buat</th>
                                <th style="padding: 14px 15px; font-weight: 700;">Line / Shift</th>
                                <th style="padding: 14px 15px; font-weight: 700;">Operator</th>
                                <th style="padding: 14px 15px; font-weight: 700;">Total Part</th>
                                <th style="padding: 14px 15px; font-weight: 700;">Status</th>
                                <th class="text-right" style="padding: 14px 22px; font-weight: 700;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTickets as $t)
                            <tr style="transition: background-color 0.15s ease;">
                                <td style="padding: 14px 22px;">
                                    <strong class="text-navy" style="font-size: 13px;">{{ $t->ticket_number }}</strong>
                                </td>
                                <td style="padding: 14px 15px; color: #64748b; font-size: 12.5px;">
                                    {{ $t->created_at->format('d M Y, H:i') }}
                                </td>
                                <td style="padding: 14px 15px; color: #334155; font-size: 12.5px;">
                                    Line {{ $t->line }} / Shift {{ $t->shift }}
                                </td>
                                <td style="padding: 14px 15px; font-size: 12.5px; color: #1e293b;">
                                    {{ $t->operator_name ?? $t->operator_npk }}
                                </td>
                                <td style="padding: 14px 15px; font-size: 12.5px;">
                                    <span class="font-bold text-dark">{{ $t->transactions->count() }} item</span>
                                    <span class="text-muted font-11">({{ $t->total_quantity }} pcs)</span>
                                </td>
                                <td style="padding: 14px 15px;">
                                    @if($t->status == 'Pending Pulling')
                                        @if($t->leader_notes)
                                            <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px; background-color: #f59e0b; color: #ffffff;">
                                                <i class="fa fa-reply"></i> Validasi Ulang
                                            </span>
                                            <small class="text-navy font-bold d-block mt-1" style="font-size: 10.5px;">Telah dikoreksi Leader</small>
                                        @else
                                            <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                                <i class="fa fa-clock-o"></i> Menunggu Pulling
                                            </span>
                                            <small class="text-muted d-block mt-1" style="font-size: 10.5px;">Antrean cek fisik</small>
                                        @endif
                                    @elseif($t->status == 'Need Leader Approval')
                                        <span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-exclamation-circle"></i> Review Leader
                                        </span>
                                        <small class="text-danger font-bold d-block mt-1" style="font-size: 10.5px;">Part ditolak petugas Pulling</small>
                                    @elseif($t->status == 'Approved')
                                        <span class="badge badge-primary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-check-circle"></i> Disetujui Pulling
                                        </span>
                                        <small class="text-success font-bold d-block mt-1" style="font-size: 10.5px;">Verifikasi fisik selesai</small>
                                    @elseif($t->status == 'Cancelled' || $t->status == 'Dibatalkan')
                                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px; background-color: #64748b; color: #ffffff;">
                                            <i class="fa fa-ban"></i> Dibatalkan
                                        </span>
                                        <small class="text-muted d-block mt-1" style="font-size: 10.5px;">Dibatalkan oleh Leader</small>
                                    @elseif($t->status == 'MARIS Completed')
                                        <span class="badge badge-info font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-file-text"></i> MARIS Completed
                                        </span>
                                    @else
                                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            {{ $t->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right" style="padding: 14px 22px;">
                                    <a href="{{ route('monitoring.detail', $t->ticket_number) }}" class="btn btn-xs btn-outline btn-primary font-bold" style="border: 1px solid #1ab394; color: #1ab394; padding: 3px 10px; border-radius: 4px;">
                                        <i class="fa fa-search"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5" style="padding: 40px 0;">
                                    <i class="fa fa-inbox fa-3x text-muted" style="opacity: 0.35; margin-bottom: 10px; display: block;"></i>
                                    Belum ada transaksi tiket crushing terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Dynamic count-up micro-animation on page load
    $('.count-up').each(function () {
        var $this = $(this);
        var target = parseInt($this.attr('data-target'), 10);
        if (isNaN(target) || target <= 0) return;

        $({ Counter: 0 }).animate({ Counter: target }, {
            duration: 650,
            easing: 'swing',
            step: function () {
                $this.text(Math.ceil(this.Counter));
            },
            complete: function() {
                $this.text(target);
            }
        });
    });
});
</script>
@endpush
