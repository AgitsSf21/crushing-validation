@extends('layouts.app-master')

@section('title', 'Leader Approval')
@section('header_title', 'Tiket Menunggu Approval Leader')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Leader</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Tiket Eskalasi Need Leader ({{ $tickets->count() }} Tiket)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-striped table-hover dataTables-example">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Line / Shift</th>
                                <th>Alasan Eskalasi</th>
                                <th>Operator</th>
                                <th>Waktu Eskalasi</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $t)
                            <tr>
                                <td><strong class="text-navy">{{ $t->ticket_number }}</strong></td>
                                <td>Line {{ $t->line }} / Shift {{ $t->shift }}</td>
                                <td><span class="text-danger font-bold"><i class="fa fa-exclamation-circle"></i> {{ $t->need_leader_reason }}</span></td>
                                <td>{{ $t->operator_name ?? $t->operator_npk }}</td>
                                <td>{{ $t->updated_at->format('d M Y, H:i') }}</td>
                                <td class="text-right">
                                    @if(auth()->user()->isAboveMember())
                                    <a href="{{ route('leader.review', $t->ticket_number) }}" class="btn btn-sm btn-danger font-bold">
                                        <i class="fa fa-gavel"></i> Review &amp; Koreksi
                                    </a>
                                    @else
                                    <a href="{{ route('leader.review', $t->ticket_number) }}" class="btn btn-sm btn-outline btn-primary font-bold">
                                        <i class="fa fa-search"></i> Lihat Detail
                                    </a>
                                    @endif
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