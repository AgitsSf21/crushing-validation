@extends('layouts.app-master')

@section('title', 'Detail Tiket ' . $ticket->ticket_number)
@section('header_title', 'Detail E-Ticket Crushing')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('production.index') }}">Production</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-ticket text-navy"></i> Informasi Tiket: {{ $ticket->ticket_number }}</h5>
                <div class="ibox-tools">
                    <button class="btn btn-xs btn-outline btn-primary" onclick="window.print()">
                        <i class="fa fa-print"></i> Cetak Tiket
                    </button>
                </div>
            </div>
            <div class="ibox-content">
                <div class="row m-b-md">
                    <div class="col-md-6">
                        <p class="m-b-xs">Nomor Tiket: <strong class="text-navy font-bold" style="font-size: 16px;">{{ $ticket->ticket_number }}</strong></p>
                        <p class="m-b-xs">Line / Shift / Class: <strong>Line {{ $ticket->line }} / Shift {{ $ticket->shift }} &bull; <span class="badge badge-primary">{{ $ticket->process_class ?? 'ASSY' }}</span></strong></p>
                        <p class="m-b-xs">Waktu Dibuat: <strong>{{ $ticket->created_at->format('d M Y, H:i') }}</strong></p>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <p class="m-b-xs">Status: 
                            <span class="badge badge-status badge-primary font-bold text-uppercase">{{ $ticket->status }}</span>
                        </p>
                        <p class="m-b-xs">Operator: <strong>{{ $ticket->operator_name }} (NPK: {{ $ticket->operator_npk }})</strong></p>
                        @if($ticket->maris_transaction_number)
                            <p class="m-b-xs">No. MARIS: <span class="badge badge-info">{{ $ticket->maris_transaction_number }}</span></p>
                        @endif
                    </div>
                </div>

                <h4 class="font-bold border-bottom pb-2">Daftar Komponen Part ({{ $ticket->transactions->count() }} Item)</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-light">
                                <th>No</th>
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th class="text-center">Qty</th>
                                <th>Jenis NG</th>
                                <th>Status Validasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong>{{ $item->part_number }}</strong></td>
                                <td>{{ $item->part_name }}</td>
                                <td class="text-center font-bold">{{ $item->quantity }}</td>
                                <td><span class="badge badge-warning">{{ $item->jenis_ng ?? 'Standard' }}</span></td>
                                <td>
                                    @if($item->validation_status == 'Validated')
                                        <span class="badge badge-success"><i class="fa fa-check"></i> Validated</span>
                                    @elseif($item->validation_status == 'Rejected')
                                        <span class="badge badge-danger"><i class="fa fa-times"></i> Rejected</span>
                                    @else
                                        <span class="badge badge-secondary"><i class="fa fa-clock-o"></i> Waiting</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($ticket->remarks)
                <div class="alert alert-light mt-3">
                    <strong>Catatan:</strong> {{ $ticket->remarks }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Audit Timeline -->
    <div class="col-lg-4">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-history text-navy"></i> Activity Log (Audit Trail)</h5>
            </div>
            <div class="ibox-content inspinia-timeline">
                <div class="timeline-item">
                    @forelse($ticket->activities as $act)
                    <div class="row m-b-sm border-bottom pb-2">
                        <div class="col-4 date text-muted">
                            <i class="fa fa-clock-o"></i> <small>{{ $act->created_at->format('H:i') }}</small>
                            <br><small>{{ $act->created_at->format('d/m/Y') }}</small>
                        </div>
                        <div class="col-8 content">
                            <p class="m-b-xs"><strong>{{ $act->actor }}</strong></p>
                            <p class="text-muted"><small>{{ $act->activity }}</small></p>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">Belum ada riwayat aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection