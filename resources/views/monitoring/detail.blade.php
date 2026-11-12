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
                        <p class="m-b-xs">Status: <strong><span class="badge badge-primary text-uppercase">{{ $ticket->status }}</span></strong></p>
                        <p class="m-b-xs">Line / Shift: <strong>Line {{ $ticket->line }} / Shift {{ $ticket->shift }}</strong></p>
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
                                <th class="text-center" style="width: 110px; white-space: nowrap;">Bukti Foto</th>
                                <th class="text-center" style="width: 130px; white-space: nowrap;">Uraian Kerusakan</th>
                                <th class="text-right" style="width: 120px; white-space: nowrap;">Harga Satuan</th>
                                <th class="text-right" style="width: 120px; white-space: nowrap;">Subtotal</th>
                                <th class="text-center" style="width: 110px; white-space: nowrap;">Status Cek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;"><strong class="text-navy">{{ $item->part_number }}</strong></td>
                                <td class="align-middle">{{ $item->part_name }}</td>
                                <td class="text-center align-middle font-bold">{{ $item->quantity }}</td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->photo_path)
                                        <button type="button" class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#monPhotoModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Lihat Foto Bukti">
                                            <i class="fa fa-camera"></i> Foto (1)
                                        </button>
                                    @else
                                        <span class="text-muted" style="font-size: 11px;">-</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->description)
                                        <button type="button" class="btn btn-xs btn-info font-bold" data-toggle="modal" data-target="#monDescModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Lihat Uraian Kerusakan">
                                            <i class="fa fa-file-text-o"></i> Detail Uraian
                                        </button>
                                    @else
                                        <span class="text-muted" style="font-size: 11px;">-</span>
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
                            @endforeach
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
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold"><i class="fa fa-camera text-navy"></i> Bukti Fisik: {{ $item->part_number }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto Part" class="img-fluid rounded" style="max-height: 400px;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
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
