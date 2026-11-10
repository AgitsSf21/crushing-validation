@extends('layouts.app-master')

@section('title', 'Monitoring Tiket')
@section('header_title', 'Monitoring Seluruh Tiket Crushing')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Monitoring</strong></li>
@endsection

@section('content')
<div class="row">
    <!-- Filter Card -->
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-filter text-navy"></i> Filter Pencarian Tiket</h5>
            </div>
            <div class="ibox-content">
                <form action="{{ route('monitoring.index') }}" method="GET" class="form-row">
                    <div class="col-md-2 form-group">
                        <label class="font-bold"><small>LINE</small></label>
                        <select name="line" class="form-control form-control-sm">
                            <option value="">Semua Line</option>
                            @foreach($lines as $l)
                                <option value="{{ $l }}" {{ request('line') == $l ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="font-bold"><small>SHIFT</small></label>
                        <select name="shift" class="form-control form-control-sm">
                            <option value="">Semua Shift</option>
                            <option value="A" {{ request('shift') == 'A' ? 'selected' : '' }}>Shift A</option>
                            <option value="B" {{ request('shift') == 'B' ? 'selected' : '' }}>Shift B</option>
                            <option value="Non-Shift" {{ request('shift') == 'Non-Shift' ? 'selected' : '' }}>Non-Shift</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="font-bold"><small>STATUS TIKET</small></label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="Pending Pulling" {{ request('status') == 'Pending Pulling' ? 'selected' : '' }}>Pending Pulling</option>
                            <option value="Need Leader Approval" {{ request('status') == 'Need Leader Approval' ? 'selected' : '' }}>Need Leader Approval</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="MARIS Completed" {{ request('status') == 'MARIS Completed' ? 'selected' : '' }}>MARIS Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="font-bold"><small>DARI TANGGAL</small></label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="font-bold"><small>SAMPAI TANGGAL</small></label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-1 form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-sm btn-primary block full-width font-bold"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Tiket -->
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Tiket (Total: {{ $tickets->total() }} Data)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Tanggal Buat</th>
                                <th>Line / Shift</th>
                                <th>Operator</th>
                                <th>Part Summary</th>
                                <th>Status</th>
                                <th>No. MARIS</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $t)
                            <tr>
                                <td><strong class="text-navy">{{ $t->ticket_number }}</strong></td>
                                <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                                <td>Line {{ $t->line }} / Shift {{ $t->shift }}</td>
                                <td>{{ $t->operator_name }}</td>
                                <td>{{ $t->transactions->count() }} Part ({{ $t->total_quantity }} pcs)</td>
                                <td>
                                    @if($t->status == 'Pending Pulling')
                                        <span class="badge badge-warning text-white">Pending Pulling</span>
                                    @elseif($t->status == 'Need Leader Approval')
                                        <span class="badge badge-danger">Need Leader</span>
                                    @elseif($t->status == 'Approved')
                                        <span class="badge badge-primary">Approved</span>
                                    @elseif($t->status == 'MARIS Completed')
                                        <span class="badge badge-info">MARIS Completed</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $t->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $t->maris_transaction_number ?? '-' }}</td>
                                <td class="text-right">
                                    <a href="{{ route('monitoring.detail', $t->ticket_number) }}" class="btn btn-xs btn-outline btn-primary">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada data tiket yang cocok dengan filter.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center m-t-md">
                    {{ $tickets->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection