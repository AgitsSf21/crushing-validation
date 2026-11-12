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
                    <table class="table table-bordered table-striped table-hover dataTables-example align-middle mb-0" style="font-size: 12.5px;">
                        <thead style="background-color: #f8fafc; color: #334155;">
                            <tr>
                                <th style="white-space: nowrap; width: 170px;">No. Tiket</th>
                                <th class="text-center" style="white-space: nowrap; width: 130px;">Line / Shift</th>
                                <th style="vertical-align: middle;">Alasan Eskalasi (Alert Pulling)</th>
                                <th style="white-space: nowrap; width: 150px;">Operator</th>
                                <th class="text-center" style="white-space: nowrap; width: 140px;">Waktu Eskalasi</th>
                                <th class="text-right" style="white-space: nowrap; width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $t)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;">
                                    <strong class="text-navy" style="font-size: 13.5px;">{{ $t->ticket_number }}</strong>
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    <span class="badge badge-default font-bold" style="font-size: 11px; padding: 3px 6px;">Line {{ $t->line }}</span>
                                    <span class="badge badge-primary font-bold" style="font-size: 11px; padding: 3px 6px;">Shift {{ $t->shift }}</span>
                                </td>
                                <td class="align-middle">
                                    @if($t->pulling_chat_alert)
                                        <div class="font-bold text-danger" style="font-size: 12.5px;">
                                            <i class="fa fa-exclamation-triangle"></i> {{ $t->pulling_chat_alert }}
                                        </div>
                                        @if($t->need_leader_reason && $t->need_leader_reason !== $t->pulling_chat_alert && $t->need_leader_reason !== 'Catatan eskalasi verifikasi pulling dari operator.')
                                            <div class="text-muted" style="font-size: 11px; margin-top: 2px;">
                                                {{ $t->need_leader_reason }}
                                            </div>
                                        @endif
                                    @elseif($t->need_leader_reason)
                                        <span class="text-danger font-bold" style="font-size: 12.5px;">
                                            <i class="fa fa-exclamation-triangle"></i> {{ $t->need_leader_reason }}
                                        </span>
                                    @else
                                        <span class="text-danger font-bold" style="font-size: 12.5px;">
                                            <i class="fa fa-exclamation-circle"></i> Butuh Approval Leader
                                        </span>
                                    @endif
                                </td>
                                <td class="align-middle" style="white-space: nowrap;">
                                    <i class="fa fa-user-circle text-muted mr-1"></i> {{ $t->operator_name ?? $t->operator_npk }}
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap; color: #475569; font-size: 12px;">
                                    {{ $t->updated_at->format('d M Y, H:i') }}
                                </td>
                                <td class="text-right align-middle" style="white-space: nowrap;">
                                    @if(auth()->user()->isAboveMember())
                                    <a href="{{ route('leader.review', $t->ticket_number) }}" class="btn btn-xs btn-danger font-bold" style="border-radius: 3px; padding: 3px 10px;">
                                        <i class="fa fa-gavel"></i> Review &amp; Koreksi
                                    </a>
                                    @else
                                    <a href="{{ route('leader.review', $t->ticket_number) }}" class="btn btn-xs btn-outline btn-primary font-bold" style="border-radius: 3px; padding: 3px 10px;">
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
