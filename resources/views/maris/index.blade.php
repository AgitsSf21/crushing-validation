@extends('layouts.app-master')

@section('title', 'Admin MARIS & Closing')
@section('header_title', 'Modul Admin MARIS & Cut-off Periode')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>MARIS</strong></li>
@endsection

@section('content')
<div class="row">
    <!-- Tiket Approved (Perlu No MARIS) -->
    <div class="col-lg-6">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-check-circle text-navy"></i> Tiket Siap Input No. MARIS ({{ $approvedTickets->count() }})</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Line / Shift</th>
                                <th>Input No. MARIS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($approvedTickets as $at)
                            <tr>
                                <td>
                                    <strong>{{ $at->ticket_number }}</strong>
                                    <br><small class="text-muted">{{ $at->transactions->count() }} item (Rp {{ number_format($at->total_amount, 0, ',', '.') }})</small>
                                </td>
                                <td>Line {{ $at->line }} / Shift {{ $at->shift }}</td>
                                <td>
                                    <form action="{{ route('maris.input', $at->ticket_number) }}" method="POST">
                                        @csrf
                                        <div class="input-group">
                                            <input type="text" name="maris_transaction_number" class="form-control form-control-sm" placeholder="No. MARIS..." required>
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-sm btn-primary font-bold">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Tidak ada tiket Approved yang menunggu input MARIS.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Cut-off Penutupan Periode -->
    <div class="col-lg-6">
        <div class="ibox float-e-margins">
            <div class="ibox-title bg-navy text-white">
                <h5><i class="fa fa-lock"></i> Cut-off Penutupan Periode MARIS</h5>
            </div>
            <div class="ibox-content">
                <p>Tiket berstatus <strong>MARIS Completed</strong> yang belum masuk dalam penutupan batch:</p>
                <div class="alert alert-info">
                    <h3 class="no-margins font-bold">{{ $completedTickets->count() }} Tiket Siap Ditutup</h3>
                    <small>Total Amount: Rp {{ number_format($completedTickets->sum('total_amount'), 0, ',', '.') }}</small>
                </div>

                @if($completedTickets->isNotEmpty())
                <form action="{{ route('maris.close_period') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="font-bold">Catatan Penutupan Periode (Opsional):</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Penutupan Shift Malam Batch 1">
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg block full-width font-bold" onclick="return confirm('Tutup periode dan kunci transaksi tiket ini?')">
                        <i class="fa fa-lock"></i> Selesai Transaksi Crushing Ticket
                    </button>
                </form>
                @endif

                <h5 class="m-t-lg font-bold border-bottom pb-2">Riwayat Periode Penutupan Terakhir:</h5>
                <ul class="list-group">
                    @forelse($recentPeriods as $rp)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $rp->period_number }}</strong>
                            <br><small class="text-muted">{{ $rp->closed_at->format('d M Y, H:i') }} oleh {{ $rp->closed_by }}</small>
                        </div>
                        <span class="badge badge-primary badge-pill">{{ $rp->ticket_count }} Tiket (Rp {{ number_format($rp->total_amount, 0, ',', '.') }})</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted">Belum ada riwayat penutupan periode.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection