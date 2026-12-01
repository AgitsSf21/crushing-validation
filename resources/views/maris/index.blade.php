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
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('maris.input', $at->ticket_number) }}" method="POST">
                                        @csrf
                                        <div class="input-group">
                                            <input type="text" name="maris_transaction_number" class="form-control form-control-sm" placeholder="No. MARIS..." required>
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-sm btn-primary font-bold">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                    @else
                                    <span class="badge badge-warning" style="padding: 6px 10px; font-size: 11px;">
                                        <i class="fa fa-clock-o"></i> Menunggu Admin MARIS
                                    </span>
                                    @endif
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
                    @if(auth()->user()->isAboveMember())
                    <form action="{{ route('maris.close_period') }}" method="POST" id="form-maris-close">
                        @csrf
                        <div class="form-group">
                            <label class="font-bold">Catatan Penutupan Periode (Opsional):</label>
                            <input type="text" name="notes" class="form-control" placeholder="Contoh: Penutupan Shift Malam Batch 1">
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg block full-width font-bold" id="btn-maris-close">
                            <i class="fa fa-lock"></i> Selesai Transaksi Crushing Ticket
                        </button>
                    </form>
                    @else
                    <div class="alert alert-secondary font-bold text-center m-t-sm" style="background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;">
                        <i class="fa fa-lock m-r-xs"></i> <strong>Mode Pantau (Read-Only)</strong>: Eksekusi cut-off penutupan periode MARIS dikelola oleh Admin MARIS.
                    </div>
                    @endif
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

@push('scripts')
<script>
$(document).ready(function() {
    $('#form-maris-close').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        var ticketCount = {{ $completedTickets->count() }};

        Swal.fire({
            title: 'Tutup Periode MARIS?',
            html: `Apakah Anda yakin ingin menutup periode ini?<br><br><span class="badge badge-danger px-3 py-2" style="font-size: 13px;"><i class="fa fa-lock"></i> <b>${ticketCount} Tiket</b> akan dikunci transaksinya.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ed5565',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-lock"></i> Ya, Kunci & Selesaikan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 font-bold',
                cancelButton: 'btn btn-default px-4 py-2 font-bold ml-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $('#btn-maris-close').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menutup Periode...');
                Swal.fire({
                    title: 'Memproses Penutupan...',
                    text: 'Mohon tunggu sebentar...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                form.submit();
            }
        });
    });
});
</script>
@endpush