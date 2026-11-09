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

                <h4 class="font-bold border-bottom pb-2">Komponen Part</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-light">
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal</th>
                                <th>Status Cek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td><strong>{{ $item->part_number }}</strong></td>
                                <td>{{ $item->part_name }}</td>
                                <td class="text-center font-bold">{{ $item->quantity }}</td>
                                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-right font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->validation_status == 'Validated' ? 'success' : 'secondary' }}">
                                        {{ $item->validation_status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                            <tr class="bg-light font-bold">
                                <td colspan="2" class="text-right">TOTAL:</td>
                                <td class="text-center font-bold text-navy">{{ $ticket->total_quantity }} pcs</td>
                                <td></td>
                                <td class="text-right font-bold text-navy">Rp {{ number_format($ticket->total_amount, 0, ',', '.') }}</td>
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
@endsection