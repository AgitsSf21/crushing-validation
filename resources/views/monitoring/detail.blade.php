@extends('layouts.app-master')

@section('title', 'Detail Tiket ' . $ticket->ticket_number)
@section('header_title', 'Audit & Detail Tiket')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('monitoring.index') }}">Monitoring</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Banner Tiket Dibatalkan jika Cancelled -->
        @if($ticket->status == 'Cancelled')
        <div class="alert alert-danger" role="alert" style="background-color: #fef2f2; border-left: 5px solid #ef4444; color: #991b1b; padding: 14px 20px; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="d-flex align-items-center mb-1">
                <i class="fa fa-ban fa-lg text-danger mr-2"></i>
                <strong style="font-size: 14px;" class="text-danger">Tiket Dibatalkan (Cancelled):</strong>
            </div>
            <div style="font-size: 13px; color: #7f1d1d; margin-top: 4px;">
                Tiket ini telah dibatalkan oleh Leader karena seluruh komponen part telah dihapus.
            </div>
        </div>
        @endif

        <!-- Balon Chat Alert Pulling jika pernah ada eskalasi -->
        @if($ticket->pulling_chat_alert)
        <div class="alert alert-info" role="alert" style="background-color: #ebf5fb; border-left: 5px solid #1c84c6; color: #1a5276; padding: 14px 20px; margin-bottom: 15px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="d-flex align-items-center mb-1">
                <i class="fa fa-comments fa-lg text-navy mr-2"></i>
                <strong style="font-size: 14px;" class="text-navy">Chat Alert dari Petugas Pulling:</strong>
            </div>
            <div style="font-size: 14px; color: #2c3e50; font-style: italic; background: #ffffff; padding: 10px 14px; border-radius: 4px; border: 1px solid #d4e6f1; margin-top: 6px;">
                "{{ $ticket->pulling_chat_alert }}"
            </div>
        </div>
        @endif

        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Informasi Tiket: <strong class="text-navy">{{ $ticket->ticket_number }}</strong></h5>
                <div class="ibox-tools">
                    <button class="btn btn-xs btn-outline btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak</button>
                </div>
            </div>
            <div class="ibox-content">
                <div class="row m-b-md">
                    <div class="col-md-6">
                        <p class="m-b-xs">Status: 
                            @if($ticket->status == 'Approved')
                                <strong><span class="badge badge-primary text-uppercase"><i class="fa fa-check-circle"></i> Disetujui Pulling</span></strong>
                            @elseif($ticket->status == 'Need Leader Approval')
                                <strong><span class="badge badge-danger text-uppercase"><i class="fa fa-exclamation-circle"></i> Review Leader (Part Ditolak Pulling)</span></strong>
                            @elseif($ticket->status == 'Pending Pulling' && $ticket->leader_notes)
                                <strong><span class="badge badge-warning text-uppercase" style="background-color: #f59e0b; color: #fff;"><i class="fa fa-reply"></i> Validasi Ulang (Koreksi Leader)</span></strong>
                            @elseif($ticket->status == 'Pending Pulling')
                                <strong><span class="badge badge-warning text-uppercase"><i class="fa fa-clock-o"></i> Menunggu Pulling</span></strong>
                            @elseif($ticket->status == 'Cancelled' || $ticket->status == 'Dibatalkan')
                                <strong><span class="badge badge-secondary text-uppercase" style="background-color: #64748b; color: #ffffff;"><i class="fa fa-ban"></i> Dibatalkan</span></strong>
                            @else
                                <strong><span class="badge badge-info text-uppercase">{{ $ticket->status }}</span></strong>
                            @endif
                        </p>
                        <p class="m-b-xs">Line / Shift / Class: <strong>Line {{ $ticket->line }} / Shift {{ $ticket->shift }} &bull; <span class="badge badge-primary">{{ $ticket->process_class ?? 'ASSY' }}</span></strong></p>
                        <p class="m-b-xs">Dibuat: <strong>{{ $ticket->created_at->format('d M Y, H:i') }}</strong> oleh <strong>{{ $ticket->operator_name }}</strong></p>
                    </div>
                    <div class="col-md-6 text-md-right">
                        @if($ticket->approved_by)
                            <p class="m-b-xs">Disetujui: <strong>{{ $ticket->approved_by }}</strong> ({{ $ticket->approved_at ? $ticket->approved_at->format('d/m/Y H:i') : '-' }})</p>
                        @endif
                        @if($ticket->maris_transaction_number)
                            <p class="m-b-xs">No. MARIS: <span class="badge badge-info">{{ $ticket->maris_transaction_number }}</span></p>
                        @endif
                        @if($ticket->closingTicket)
                            <p class="m-b-xs">Periode Closing: <span class="badge badge-success">{{ $ticket->closingTicket->period->period_number }}</span></p>
                        @endif
                    </div>
                </div>

                @if($ticket->remarks)
                    <div class="alert alert-info" style="background-color: #f0f7fd; border-left: 4px solid #1c84c6; color: #1c84c6; padding: 10px 15px; margin-bottom: 20px; border-radius: 4px;">
                        <i class="fa fa-commenting"></i> <strong>Catatan Operator Line ({{ $ticket->operator_name ?? $ticket->operator_npk }}):</strong> "{{ $ticket->remarks }}"
                    </div>
                @endif

                <h4 class="font-bold border-bottom pb-2">Komponen Part</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 12.5px;">
                        <thead style="background-color: #f8fafc; color: #334155;">
                            <tr>
                                <th style="white-space: nowrap;">Part Number</th>
                                <th style="white-space: nowrap;">Nama Part</th>
                                <th class="text-center" style="width: 70px; white-space: nowrap;">Qty</th>
                                <th class="text-center" style="width: 145px; min-width: 140px; white-space: nowrap;">Bukti Foto</th>
                                <th class="text-center" style="min-width: 140px; max-width: 240px; white-space: nowrap;">Uraian Kerusakan</th>
                                <th class="text-right" style="width: 120px; white-space: nowrap;">Harga Satuan</th>
                                <th class="text-right" style="width: 120px; white-space: nowrap;">Subtotal</th>
                                <th class="text-center" style="width: 110px; white-space: nowrap;">Status Cek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ticket->transactions as $item)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;"><strong class="text-navy">{{ $item->part_number }}</strong></td>
                                <td class="align-middle">{{ $item->part_name }}</td>
                                <td class="text-center align-middle font-bold">{{ $item->quantity }}</td>
                                <td class="text-center align-middle" style="padding: 8px;">
                                    @if($item->photo_path)
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#monPhotoModal-{{ $item->id }}" title="Klik untuk lihat ukuran besar" style="display: inline-block;">
                                            <img src="{{ asset('storage/' . $item->photo_path) }}" 
                                                 alt="Bukti Foto Kerusakan" 
                                                 class="img-fluid rounded" 
                                                 style="max-width: 130px; max-height: 95px; width: auto; height: auto; object-fit: cover; border-radius: 6px; border: 1.5px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.12); cursor: pointer; transition: transform 0.2s ease;">
                                        </a>
                                    @else
                                        <span class="text-muted" style="font-size: 11px;">-</span>
                                    @endif
                                </td>
                                <td class="align-middle" style="min-width: 140px; max-width: 240px; padding: 8px;">
                                    @if($item->description)
                                        <div style="font-size: 12px; color: #334155; line-height: 1.4; word-break: break-word; text-align: left;" title="{{ $item->description }}">
                                            {{ $item->description }}
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <span class="text-muted" style="font-size: 11px; font-style: italic;">- Tidak ada catatan -</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-right align-middle" style="white-space: nowrap;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-right align-middle font-bold text-navy" style="white-space: nowrap;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->validation_status == 'Validated')
                                        <span class="badge badge-success font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-check"></i> Sesuai
                                        </span>
                                    @elseif($item->validation_status == 'Rejected')
                                        <span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-times"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-clock-o"></i> Menunggu
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fa fa-ban text-danger fa-2x mb-2 d-block"></i>
                                    <strong>Tidak ada komponen part pada tiket ini.</strong><br>
                                    <small>Seluruh part telah dihapus oleh Leader sehingga tiket ini berstatus dibatalkan (Cancelled).</small>
                                </td>
                            </tr>
                            @endforelse
                            <tr class="bg-light font-bold">
                                <td colspan="2" class="text-right align-middle">TOTAL:</td>
                                <td class="text-center align-middle font-bold text-navy">{{ $ticket->total_quantity }} pcs</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-right align-middle font-bold text-navy">Rp {{ number_format($ticket->total_amount, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-history text-navy"></i> Riwayat Audit Aktivitas</h5>
            </div>
            <div class="ibox-content">
                @forelse($ticket->activities as $act)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between text-muted">
                        <small><strong>{{ $act->actor }}</strong></small>
                        <small>{{ $act->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <p class="m-b-none" style="font-size: 13px;">{{ $act->activity }}</p>
                </div>
                @empty
                <p class="text-muted text-center py-3">Belum ada riwayat aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL FOTO & URAIAN AUDIT ================= -->
@foreach($ticket->transactions as $item)
    @if($item->photo_path)
    <div class="modal fade" id="monPhotoModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header d-flex justify-content-between align-items-center" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 18px;">
                    <h5 class="modal-title font-bold" style="color: #1e293b; margin: 0; font-size: 15px;">
                        <i class="fa fa-camera text-navy mr-1"></i> Bukti Fisik: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 22px; color: #64748b; opacity: 0.7; margin-top: -2px;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center" style="padding: 14px 18px;">
                    <p class="text-muted text-left" style="font-size: 12.5px; margin-bottom: 8px;">
                        <strong>Nama Part:</strong> {{ $item->part_name }} ({{ $item->quantity }} Pcs)
                    </p>
                    <div style="background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; padding: 8px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto Part" class="img-fluid rounded" style="max-height: 330px; width: auto; max-width: 100%; object-fit: contain; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center" style="background: #fafbfc; border-top: 1px solid #e2e8f0; padding: 10px 18px;">
                    <button type="button" class="btn btn-default font-bold" data-dismiss="modal" style="border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 16px;">
                        <i class="fa fa-arrow-left text-muted mr-1"></i> Kembali
                    </button>
                    <a href="{{ asset('storage/' . $item->photo_path) }}" download class="btn btn-outline btn-primary font-bold btn-sm" style="border-radius: 4px; padding: 6px 14px;">
                        <i class="fa fa-download mr-1"></i> Unduh Foto Asli
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($item->description)
    <div class="modal fade" id="monDescModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold"><i class="fa fa-file-text-o text-navy"></i> Uraian Kerusakan: {{ $item->part_number }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p style="font-size: 14px; white-space: pre-wrap;">{{ $item->description }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

@endsection
