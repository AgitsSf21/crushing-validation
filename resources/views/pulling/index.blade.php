@extends('layouts.app-master')

@section('title', 'Pulling Validation')
@section('header_title', 'Antrean Validasi Pulling')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Pulling</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Tiket Menunggu Verifikasi Fisik ({{ $tickets->count() }} Tiket)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTables-example align-middle mb-0" style="font-size: 12.5px;">
                        <thead style="background-color: #f8fafc; color: #334155;">
                            <tr>
                                <th style="white-space: nowrap; width: 180px;">No. Tiket</th>
                                <th class="text-center" style="white-space: nowrap; width: 140px;">Waktu Buat</th>
                                <th class="text-center" style="white-space: nowrap; width: 140px;">Line / Shift</th>
                                <th style="white-space: nowrap;">Operator</th>
                                <th class="text-center" style="white-space: nowrap; width: 150px;">Total Part</th>
                                <th class="text-center" style="white-space: nowrap; width: 140px;">Status</th>
                                <th class="text-right" style="white-space: nowrap; width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $t)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;">
                                    <strong class="text-navy" style="font-size: 13.5px;">{{ $t->ticket_number }}</strong>
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap; color: #475569; font-size: 12px;">
                                    {{ $t->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    <span class="badge badge-default font-bold" style="font-size: 11px; padding: 3px 6px;">Line {{ $t->line }}</span>
                                    <span class="badge badge-primary font-bold" style="font-size: 11px; padding: 3px 6px;">Shift {{ $t->shift }}</span>
                                </td>
                                <td class="align-middle" style="white-space: nowrap;">
                                    <i class="fa fa-user-circle text-muted mr-1"></i> {{ $t->operator_name ?? $t->operator_npk }}
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    <strong>{{ $t->transactions->count() }} item</strong> <span class="text-muted">({{ $t->total_quantity }} pcs)</span>
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                        <i class="fa fa-clock-o"></i> Pending Pulling
                                    </span>
                                </td>
                                <td class="text-right align-middle" style="white-space: nowrap;">
                                    <a href="{{ route('pulling.verify', $t->ticket_number) }}" class="btn btn-xs btn-primary font-bold" style="border-radius: 3px; padding: 4px 10px;" title="Verifikasi Fisik Tiket">
                                        <i class="fa fa-check-square-o"></i> Verifikasi Part
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
