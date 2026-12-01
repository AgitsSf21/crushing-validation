<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 12.5px;">
        <thead style="background-color: #f8fafc; color: #334155;">
            <tr>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 180px;">No. Tiket</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 140px;">Tanggal Buat</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 140px;">Line / Shift</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap;">Operator</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 150px;">Part Summary</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 140px;">Status</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 120px;">No. MARIS</th>
                <th class="text-center" style="vertical-align: middle; white-space: nowrap; width: 90px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $t)
            <tr>
                <td class="align-middle" style="white-space: nowrap;">
                    <strong class="text-navy" style="font-size: 13px;">{{ $t->ticket_number }}</strong>
                </td>
                <td class="text-center align-middle" style="white-space: nowrap; color: #475569;">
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
                    <strong>{{ $t->transactions->count() }} Part</strong> <span class="text-muted">({{ $t->total_quantity }} pcs)</span>
                </td>
                <td class="text-center align-middle" style="white-space: nowrap;">
                    @if($t->status == 'Pending Pulling')
                        @if($t->leader_notes)
                            <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px; background-color: #f59e0b; color: #ffffff;">
                                <i class="fa fa-reply"></i> Validasi Ulang
                            </span>
                            <small class="text-navy font-bold d-block mt-1" style="font-size: 10.5px;">Telah dikoreksi Leader</small>
                        @else
                            <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                <i class="fa fa-clock-o"></i> Menunggu Pulling
                            </span>
                            <small class="text-muted d-block mt-1" style="font-size: 10.5px;">Antrean cek fisik</small>
                        @endif
                    @elseif($t->status == 'Need Leader Approval')
                        <span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                            <i class="fa fa-exclamation-circle"></i> Review Leader
                        </span>
                        <small class="text-danger font-bold d-block mt-1" style="font-size: 10.5px;">Part ditolak petugas Pulling</small>
                    @elseif($t->status == 'Approved')
                        <span class="badge badge-primary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                            <i class="fa fa-check-circle"></i> Disetujui Pulling
                        </span>
                        <small class="text-success font-bold d-block mt-1" style="font-size: 10.5px;">Verifikasi fisik selesai</small>
                    @elseif($t->status == 'Cancelled' || $t->status == 'Dibatalkan')
                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px; background-color: #64748b; color: #ffffff;">
                            <i class="fa fa-ban"></i> Dibatalkan
                        </span>
                        <small class="text-muted d-block mt-1" style="font-size: 10.5px;">Dibatalkan oleh Leader</small>
                    @elseif($t->status == 'MARIS Completed')
                        <span class="badge badge-info font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                            <i class="fa fa-file-text"></i> MARIS Completed
                        </span>
                    @else
                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                            {{ $t->status }}
                        </span>
                    @endif
                </td>
                <td class="text-center align-middle" style="white-space: nowrap;">
                    @if($t->maris_transaction_number)
                        <code style="font-size: 11px; color: #0284c7; background: #e0f2fe; padding: 2px 6px; border-radius: 3px;">{{ $t->maris_transaction_number }}</code>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-center align-middle" style="white-space: nowrap;">
                    <a href="{{ route('monitoring.detail', $t->ticket_number) }}" class="btn btn-xs btn-primary font-bold" style="border-radius: 3px; padding: 3px 10px;" title="Lihat Detail Tiket">
                        <i class="fa fa-search"></i> Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    <i class="fa fa-search-minus fa-2x d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                    Tidak ada data tiket yang cocok dengan pencarian / filter ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center m-t-md flex-wrap" style="padding-top: 10px;">
    <div class="text-muted" style="font-size: 12.5px;">
        Menampilkan <strong>{{ $tickets->firstItem() ?? 0 }}</strong> sampai <strong>{{ $tickets->lastItem() ?? 0 }}</strong> dari <strong>{{ $tickets->total() }}</strong> total tiket
    </div>
    <div id="monitoring-pagination">
        {{ $tickets->withQueryString()->links() }}
    </div>
</div>
