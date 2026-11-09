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
                    <table class="table table-striped table-hover dataTables-example">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Waktu Buat</th>
                                <th>Line / Shift</th>
                                <th>Operator</th>
                                <th>Total Part</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $t)
                            <tr>
                                <td><strong class="text-navy">{{ $t->ticket_number }}</strong></td>
                                <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                                <td>Line {{ $t->line }} / Shift {{ $t->shift }}</td>
                                <td>{{ $t->operator_name ?? $t->operator_npk }}</td>
                                <td>{{ $t->transactions->count() }} item ({{ $t->total_quantity }} pcs)</td>
                                <td><span class="badge badge-warning text-white">Pending Pulling</span></td>
                                <td class="text-right">
                                    <a href="{{ route('pulling.verify', $t->ticket_number) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-barcode"></i> Verifikasi Part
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