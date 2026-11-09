@extends('layouts.app-master')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Utama')

@section('content')
<style>
    /* Dynamic Inspinia Card Hover & Micro-interactions */
    .dashboard-stat-card {
        background: #ffffff;
        border: 1px solid #e7eaec;
        border-radius: 8px;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .dashboard-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
    }
    .dashboard-stat-card.card-accent-teal {
        border-top: 3px solid #1ab394;
    }
    .dashboard-stat-card.card-accent-warning {
        border-top: 3px solid #f8ac59;
    }
    .dashboard-stat-card.card-accent-danger {
        border-top: 3px solid #ed5565;
    }
    .dashboard-stat-card.card-accent-info {
        border-top: 3px solid #23c6c8;
    }

    .icon-circle-bg {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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
    .icon-circle-info {
        background: rgba(35, 198, 200, 0.14);
        color: #23c6c8;
    }
</style>

<!-- Welcome Banner (Format Asli Tanpa Emoji) -->
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins" style="margin-bottom: 20px;">
            <div class="ibox-content" style="background: linear-gradient(135deg, #1ab394 0%, #178a72 100%); color: #ffffff; border-radius: 8px; padding: 22px 28px; box-shadow: 0 4px 15px rgba(26, 179, 148, 0.2); position: relative; overflow: hidden;">
                <!-- Subtle Watermark Icon Background -->
                <i class="fa fa-cubes" style="position: absolute; right: 260px; bottom: -20px; font-size: 130px; opacity: 0.08; pointer-events: none;"></i>

                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-1">
                            <h2 class="font-bold m-b-none" style="letter-spacing: -0.2px; font-size: 24px; color: #ffffff;">
                                <i class="fa fa-user-circle m-r-xs" style="opacity: 0.9;"></i> Hallo, {{ auth()->user()->nickname ?? auth()->user()->full_name }}!
                            </h2>
                        </div>
                        <p class="m-b-none" style="opacity: 0.95; font-size: 13px; margin-top: 6px;">
                            <span class="m-r-md"><i class="fa fa-id-badge m-r-xs"></i> NPK: <strong style="color: #ffffff;">{{ auth()->user()->npk }}</strong></span>
                            <span class="m-r-md"><i class="fa fa-shield m-r-xs"></i> Role: <span class="badge badge-light text-uppercase font-bold" style="color: #178a72; background: #ffffff;">{{ auth()->user()->role }}</span></span>
                            <span><i class="fa fa-check-circle text-white m-r-xs"></i> Status Sistem: <span class="badge badge-success font-bold" style="background: rgba(255,255,255,0.25); border: 1px solid rgba(255,255,255,0.4); color: #ffffff;">Online &amp; Aktif</span></span>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        @if(auth()->user()->hasAnyRole(['operator', 'admin', 'leader']))
                        <a href="{{ route('production.index') }}" class="btn btn-warning font-bold shadow-sm" style="background: #f8ac59; border-color: #f8ac59; color: #ffffff; padding: 9px 20px; border-radius: 6px; font-size: 13px;">
                            <i class="fa fa-plus-circle m-r-xs"></i> Buat E-Ticket Baru
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4 Kartu Metrik (Format Sesuai Tampilan Asli, Desain Dinamis & Rapi) -->
<div class="row">
    <!-- Kartu 1: Tiket Hari Ini -->
    <div class="col-lg-3 col-sm-6">
        <div class="dashboard-stat-card card-accent-teal">
            <div class="p-3" style="padding: 18px 20px;">
                <div class="d-flex justify-content-between align-items-center m-b-xs">
                    <span style="font-size: 13px; font-weight: 700; color: #495057;">Tiket Hari Ini</span>
                    <span class="badge" style="background: #e6f7f4; color: #1ab394; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Hari Ini</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div>
                        <div style="font-size: 34px; font-weight: 700; color: #1ab394; line-height: 1.1;">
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
        </div>
    </div>

    <!-- Kartu 2: Pending Pulling -->
    <div class="col-lg-3 col-sm-6">
        <div class="dashboard-stat-card card-accent-warning">
            <div class="p-3" style="padding: 18px 20px;">
                <div class="d-flex justify-content-between align-items-center m-b-xs">
                    <span style="font-size: 13px; font-weight: 700; color: #495057;">Pending Pulling</span>
                    <span class="badge" style="background: #fef7ed; color: #ea580c; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Menunggu</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div>
                        <div style="font-size: 34px; font-weight: 700; color: #f8ac59; line-height: 1.1;">
                            {{ $pendingPullingCount }}
                        </div>
                        <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                            Menunggu validasi fisik pulling
                        </div>
                    </div>
                    <div class="icon-circle-bg icon-circle-warning">
                        <i class="fa fa-hourglass-half fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu 3: Need Leader -->
    <div class="col-lg-3 col-sm-6">
        <div class="dashboard-stat-card card-accent-danger">
            <div class="p-3" style="padding: 18px 20px;">
                <div class="d-flex justify-content-between align-items-center m-b-xs">
                    <span style="font-size: 13px; font-weight: 700; color: #495057;">Need Leader</span>
                    <span class="badge" style="background: #fef2f2; color: #dc2626; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Eskalasi</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div>
                        <div style="font-size: 34px; font-weight: 700; color: #ed5565; line-height: 1.1;">
                            {{ $needLeaderCount }}
                        </div>
                        <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                            Memerlukan approval leader
                        </div>
                    </div>
                    <div class="icon-circle-bg icon-circle-danger">
                        <i class="fa fa-exclamation-triangle fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu 4: MARIS Selesai -->
    <div class="col-lg-3 col-sm-6">
        <div class="dashboard-stat-card card-accent-info">
            <div class="p-3" style="padding: 18px 20px;">
                <div class="d-flex justify-content-between align-items-center m-b-xs">
                    <span style="font-size: 13px; font-weight: 700; color: #495057;">MARIS Selesai</span>
                    <span class="badge" style="background: #ecfeff; color: #0891b2; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 4px;">Selesai</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div>
                        <div style="font-size: 34px; font-weight: 700; color: #23c6c8; line-height: 1.1;">
                            {{ $marisCompletedCount }}
                        </div>
                        <div style="font-size: 11.5px; color: #888888; margin-top: 4px;">
                            Sudah diinput nomor MARIS
                        </div>
                    </div>
                    <div class="icon-circle-bg icon-circle-info">
                        <i class="fa fa-check-circle-o fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel 10 Tiket Terbaru (Format Asli Bersih & Rapi) -->
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins" style="border: 1px solid #e7eaec; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
            <div class="ibox-title" style="border-radius: 8px 8px 0 0; padding: 16px 22px; border-bottom: 1px solid #edf2f7; background: #ffffff;">
                <h5 style="font-size: 15px; font-weight: 700; color: #2f4050; margin: 0;">
                    10 Tiket Terbaru
                </h5>
                <div class="ibox-tools">
                    <a href="{{ route('monitoring.index') }}" class="btn btn-xs btn-primary font-bold" style="background: #1ab394; border-color: #1ab394; padding: 5px 14px; border-radius: 4px; font-size: 12px;">
                        <i class="fa fa-list m-r-xs"></i> Lihat Semua Tiket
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
                                        <span class="badge" style="background: #fef7ed; color: #ea580c; border: 1px solid #fed7aa; padding: 5px 9px; font-weight: 700; border-radius: 4px;">Pending Pulling</span>
                                    @elseif($t->status == 'Need Leader Approval')
                                        <span class="badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 9px; font-weight: 700; border-radius: 4px;">Need Leader</span>
                                    @elseif($t->status == 'Approved')
                                        <span class="badge" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 5px 9px; font-weight: 700; border-radius: 4px;">Approved</span>
                                    @elseif($t->status == 'MARIS Completed')
                                        <span class="badge" style="background: #ecfeff; color: #0891b2; border: 1px solid #a5f3fc; padding: 5px 9px; font-weight: 700; border-radius: 4px;">MARIS Completed</span>
                                    @else
                                        <span class="badge" style="background: #f1f5f9; color: #475569; padding: 5px 9px; border-radius: 4px;">{{ $t->status }}</span>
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
