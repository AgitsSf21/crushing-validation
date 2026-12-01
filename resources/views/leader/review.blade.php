@extends('layouts.app-master')

@section('title', 'Review Tiket ' . $ticket->ticket_number)
@section('header_title', 'Leader Review & Koreksi Tiket')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leader.index') }}">Leader</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<style>
    .table td, .table th {
        padding: 8px 10px !important;
        vertical-align: middle !important;
    }
    /* Hilangkan spinner bawaan browser yang berantakan */
    input.qty-input::-webkit-outer-spin-button,
    input.qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }
    input.qty-input {
        -moz-appearance: textfield !important;
    }
    /* Tombol Stepper Tambah & Kurang */
    .stepper-btn {
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .stepper-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .stepper-btn:active {
        background-color: #cbd5e1 !important;
    }
    /* Tombol Simpan (Save) */
    .stepper-save-btn {
        transition: background-color 0.15s ease;
    }
    .stepper-save-btn:hover {
        background-color: #16987e !important;
    }
    .stepper-save-btn:active {
        background-color: #138f76 !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <!-- Alasan Eskalasi & Pesan Pulling -->
        @if($ticket->need_leader_reason || $ticket->pulling_chat_alert)
        <div class="alert alert-danger" style="padding: 12px 18px; margin-bottom: 15px; border-radius: 4px;">
            <div class="font-bold">
                <i class="fa fa-exclamation-triangle"></i> Alasan Eskalasi:
            </div>
            <div style="margin-top: 2px;">
                {{ ($ticket->need_leader_reason && $ticket->need_leader_reason !== $ticket->pulling_chat_alert) 
                    ? $ticket->need_leader_reason 
                    : 'Catatan eskalasi verifikasi pulling dari operator' }}
            </div>
            @if($ticket->pulling_chat_alert)
            <div style="margin-top: 2px;">
                ' {{ $ticket->pulling_chat_alert }} '
            </div>
            @endif
        </div>
        @endif

        <!-- Catatan Awal Operator Line -->
        @if($ticket->remarks)
        <div class="alert alert-info" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7; color: #0369a1; padding: 10px 16px; margin-bottom: 15px; border-radius: 6px; font-size: 13px;">
            <i class="fa fa-comment-o mr-1"></i> <strong>Catatan Awal Operator Line ({{ $ticket->operator_name ?? $ticket->operator_npk }}):</strong> 
            <span style="font-style: italic; color: #334155;">"{{ $ticket->remarks }}"</span>
        </div>
        @endif

        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Tiket: <strong class="text-navy">{{ $ticket->ticket_number }}</strong> (Line {{ $ticket->line }} / Shift {{ $ticket->shift }} &bull; Class: <span class="badge badge-primary">{{ $ticket->process_class ?? 'ASSY' }}</span>)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center" style="vertical-align: middle; min-width: 130px;">Part Number</th>
                                <th class="text-center" style="vertical-align: middle; min-width: 140px;">Nama Part</th>
                                <th class="text-center" style="vertical-align: middle; width: 140px; min-width: 135px;">Quantity</th>
                                <th class="text-center" style="vertical-align: middle; width: 180px; min-width: 170px;">Jenis NG</th>
                                <th class="text-center" style="vertical-align: middle; width: 145px; min-width: 140px;">Bukti Foto</th>
                                <th class="text-center" style="vertical-align: middle; min-width: 140px; max-width: 240px;">Uraian Kerusakan</th>
                                <th class="text-center" style="vertical-align: middle; width: 115px;">Status Validasi</th>
                                <th class="text-center" style="vertical-align: middle; width: 105px;">Aksi Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ticket->transactions as $item)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;"><strong class="text-navy">{{ $item->part_number }}</strong></td>
                                <td class="align-middle" style="font-size: 12px;">{{ $item->part_name }}</td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.qty', $item->id) }}" method="POST" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle;">
                                        @csrf
                                        <div class="qty-stepper-box" style="display: inline-flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 5px; overflow: hidden; background: #ffffff; height: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                                            <button type="button" class="btn-qty-minus stepper-btn" style="width: 26px; height: 32px; border: none; background: #f8fafc; color: #475569; padding: 0; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Kurangi 1">
                                                <i class="fa fa-minus" style="font-size: 9px;"></i>
                                            </button>
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="qty-input font-bold text-center" style="width: 42px; height: 32px; border: none; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; outline: none; font-size: 13px; color: #1e293b; padding: 0; background: #ffffff;" required title="Ubah Quantity">
                                            <button type="button" class="btn-qty-plus stepper-btn" style="width: 26px; height: 32px; border: none; background: #f8fafc; color: #475569; padding: 0; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Tambah 1">
                                                <i class="fa fa-plus" style="font-size: 9px;"></i>
                                            </button>
                                            <button type="submit" class="stepper-save-btn" style="width: 32px; height: 32px; border: none; border-left: 1px solid #138f76; background: #1ab394; color: #ffffff; padding: 0; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Simpan Quantity">
                                                <i class="fa fa-save" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                    </form>
                                    @else
                                    <strong class="font-bold text-navy" style="font-size: 13px;">{{ $item->quantity }} pcs</strong>
                                    @endif
                                </td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.ng', $item->id) }}" method="POST" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle;">
                                        @csrf
                                        <div style="display: inline-flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 5px; overflow: hidden; background: #ffffff; height: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                                            <select name="jenis_ng" class="font-bold" style="height: 32px; border: none; outline: none; font-size: 11.5px; color: #1e293b; padding: 0 8px; width: 130px; background: #ffffff; cursor: pointer;" required title="Pilih Jenis NG">
                                                <option value="">-- Pilih NG --</option>
                                                @foreach($ngTypes as $ngt)
                                                    <option value="{{ $ngt->name }}" {{ ($item->jenis_ng == $ngt->name) ? 'selected' : '' }}>
                                                        {{ $ngt->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="stepper-save-btn" style="width: 32px; height: 32px; border: none; border-left: 1px solid #138f76; background: #1ab394; color: #ffffff; padding: 0; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" title="Simpan Jenis NG">
                                                <i class="fa fa-save" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                    </form>
                                    @else
                                    <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">{{ $item->jenis_ng ?? 'Standard' }}</span>
                                    @endif
                                </td>

                                <!-- Kolom 1: Bukti Foto (Langsung Tampil Penuh di Tabel) -->
                                <td class="text-center align-middle" style="padding: 8px;">
                                    @if($item->photo_path)
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#leaderPhotoModal-{{ $item->id }}" title="Klik untuk lihat ukuran besar" style="display: inline-block;">
                                            <img src="{{ asset('storage/' . $item->photo_path) }}" 
                                                 alt="Bukti Foto Kerusakan" 
                                                 class="img-fluid rounded" 
                                                 style="max-width: 130px; max-height: 95px; width: auto; height: auto; object-fit: cover; border-radius: 6px; border: 1.5px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.12); cursor: pointer; transition: transform 0.2s ease;">
                                        </a>
                                    @else
                                        <div class="p-2 text-center" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; max-width: 120px; margin: 0 auto;">
                                            <i class="fa fa-camera-slash text-muted d-block" style="font-size: 16px; opacity: 0.6;"></i>
                                            <small class="text-muted font-bold" style="font-size: 10px;">Belum Ada Foto</small>
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 2: Uraian Kerusakan (Langsung Tampil di Tabel) -->
                                <td class="align-middle" style="min-width: 140px; max-width: 240px; padding: 8px;">
                                    @if($item->description)
                                        <div style="font-size: 12px; color: #334155; line-height: 1.4; word-break: break-word; text-align: left;" title="{{ $item->description }}">
                                            {{ $item->description }}
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <span class="text-muted" style="font-size: 11px; font-style: italic;">- Tidak ada catatan -</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 3: Status Validasi (Di Tengah) -->
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->validation_status == 'Validated')
                                        <span class="badge badge-success font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-check"></i> Sesuai
                                        </span>
                                    @elseif($item->validation_status == 'Rejected')
                                        <span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-times"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="badge badge-secondary font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-clock-o"></i> Menunggu
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.delete', $item->id) }}" method="POST" style="display:inline;" class="form-leader-delete-part">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-xs btn-danger font-bold btn-leader-delete-part" data-part="{{ $item->part_number }}" style="border-radius: 3px; padding: 3px 8px;">
                                            <i class="fa fa-trash"></i> Hapus Part
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted" style="font-size: 11px;"><i class="fa fa-lock"></i> Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fa fa-ban text-danger fa-2x mb-2 d-block"></i>
                                    <strong>Tidak ada komponen part pada tiket ini.</strong><br>
                                    <small>Seluruh part telah dihapus. Tiket ini telah dibatalkan (Cancelled).</small>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(auth()->user()->isAboveMember() && $ticket->status != 'Cancelled' && $ticket->transactions->isNotEmpty())
                <div class="hr-line-dashed"></div>
                <div class="p-m" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <form action="{{ route('leader.return.pulling', $ticket->ticket_number) }}" method="POST" class="text-left" id="form-leader-return">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="font-bold text-navy" style="font-size: 13px;">
                                <i class="fa fa-commenting"></i> Catatan Koreksi Leader untuk Petugas Pulling (Opsional):
                            </label>
                            <textarea name="leader_notes" class="form-control" rows="2" placeholder="Contoh: Quantity dan Jenis NG telah disesuaikan dengan kondisi fisik part, silakan hitung dan validasi ulang...">{{ old('leader_notes', $ticket->leader_notes) }}</textarea>
                            <small class="text-muted" style="display: block; margin-top: 4px;">
                                <i class="fa fa-info-circle text-info"></i> Tiket akan dikembalikan ke antrean <strong>Pulling Validation</strong> dan seluruh part akan di-reset untuk divalidasi ulang secara fisik.
                            </small>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary font-bold" id="btn-leader-return">
                                <i class="fa fa-reply"></i> Kembalikan ke Pulling untuk Validasi Ulang
                            </button>
                        </div>
                    </form>
                </div>
                @elseif($ticket->status == 'Cancelled' || $ticket->transactions->isEmpty())
                <div class="alert alert-danger font-bold text-center m-t-md" style="background: #fef2f2; border-color: #fecaca; color: #991b1b; padding: 14px 20px; border-radius: 6px;">
                    <i class="fa fa-ban m-r-xs fa-lg"></i> <strong>Tiket Dibatalkan (Cancelled)</strong>: Seluruh part telah dihapus sehingga tiket ini tidak lagi aktif dan tidak dapat dikembalikan ke Pulling.
                </div>
                @else
                <div class="alert alert-info font-bold text-center m-t-md" style="background: #e8f4f8; border-color: #bce8f1; color: #31708f;">
                    <i class="fa fa-eye m-r-xs"></i> <strong>Mode Pantau (Read-Only)</strong>: Tindakan koreksi dan approval tiket hanya dapat dieksekusi oleh Leader, Foreman, atau Admin.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL-MODAL POPUP REVIEW FOTO & URAIAN PER ITEM ================= -->
@foreach($ticket->transactions as $item)
    <!-- Modal Preview Foto Bukti Part untuk Leader -->
    @if($item->photo_path)
    <div class="modal fade" id="leaderPhotoModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header d-flex justify-content-between align-items-center" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 18px;">
                    <h5 class="modal-title font-bold" style="color: #1e293b; margin: 0; font-size: 15px;">
                        <i class="fa fa-camera text-navy mr-1"></i> Foto Bukti Fisik: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 22px; color: #64748b; opacity: 0.7; margin-top: -2px;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center" style="padding: 14px 18px;">
                    <p class="text-muted text-left" style="font-size: 12.5px; margin-bottom: 8px;">
                        <strong>Part:</strong> {{ $item->part_name }} &nbsp;|&nbsp; <strong>Qty:</strong> {{ $item->quantity }} Pcs &nbsp;|&nbsp; <strong>NG:</strong> {{ $item->jenis_ng ?? 'Standard' }}
                    </p>
                    <div style="background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; padding: 8px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 330px; width: auto; max-width: 100%; object-fit: contain; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    </div>
                    @if($item->description)
                    <div class="alert alert-secondary text-left mt-2 mb-0" style="font-size: 12px; background: #f8f9fa; border: 1px solid #e2e8f0; padding: 8px 12px;">
                        <strong>Catatan/Uraian Kerusakan:</strong> {{ $item->description }}
                    </div>
                    @endif
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center" style="background: #fafbfc; border-top: 1px solid #e2e8f0; padding: 10px 18px;">
                    <button type="button" class="btn btn-default font-bold" data-dismiss="modal" style="border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 16px;">
                        <i class="fa fa-arrow-left text-muted mr-1"></i> Kembali
                    </button>
                    <a href="{{ asset('storage/' . $item->photo_path) }}" download class="btn btn-outline btn-primary font-bold btn-sm" style="border-radius: 4px; padding: 6px 14px;">
                        <i class="fa fa-download mr-1"></i> Unduh Foto Asli
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Uraian Detail Kerusakan Part untuk Leader -->
    @if($item->description)
    <div class="modal fade" id="leaderDescModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold">
                        <i class="fa fa-file-text-o text-navy"></i> Uraian Kerusakan: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="font-size: 13px; margin-bottom: 12px;">
                        <strong>Part:</strong> {{ $item->part_name }} ({{ $item->quantity }} Pcs - {{ $item->jenis_ng ?? 'Standard' }})
                    </p>
                    <div class="p-m" style="background: #f0f7fd; border-left: 4px solid #1c84c6; border-radius: 4px;">
                        <label class="font-bold text-navy" style="font-size: 12px; margin-bottom: 4px;">Rincian dari Petugas Pulling:</label>
                        <p class="mb-0" style="font-size: 14px; color: #2c3e50; line-height: 1.6; white-space: pre-wrap;">{{ $item->description }}</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Stepper minus button (-)
    $(document).on('click', '.btn-qty-minus', function() {
        var input = $(this).closest('.qty-stepper-box').find('input[name="quantity"]');
        var val = parseInt(input.val(), 10) || 1;
        if (val > 1) {
            input.val(val - 1);
        }
    });

    // Stepper plus button (+)
    $(document).on('click', '.btn-qty-plus', function() {
        var input = $(this).closest('.qty-stepper-box').find('input[name="quantity"]');
        var val = parseInt(input.val(), 10) || 1;
        input.val(val + 1);
    });
    // SweetAlert2 Confirmation for Returning Ticket to Pulling
    $('#form-leader-return').on('submit', function(e) {
        e.preventDefault();
        var form = this;

        Swal.fire({
            title: 'Kembalikan ke Pulling?',
            html: 'Tiket <b>{{ $ticket->ticket_number }}</b> akan dikembalikan ke antrean <b>Pulling Validation</b> untuk divalidasi ulang secara fisik.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1ab394',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-reply"></i> Ya, Kembalikan ke Pulling',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                confirmButton: 'btn btn-primary px-4 py-2 font-bold',
                cancelButton: 'btn btn-default px-4 py-2 font-bold ml-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $('#btn-leader-return').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Mengembalikan ke Pulling...');
                Swal.fire({
                    title: 'Memproses Pengembalian...',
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

    // SweetAlert2 Confirmation for Deleting Part from Ticket
    $(document).on('click', '.btn-leader-delete-part', function(e) {
        e.preventDefault();
        var btn = $(this);
        var partNumber = btn.data('part') || 'item ini';
        var form = btn.closest('form')[0];
        var totalParts = $('.form-leader-delete-part').length;
        var isLastPart = totalParts <= 1;

        if (isLastPart) {
            Swal.fire({
                title: 'Hapus Part Terakhir & Batalkan Tiket?',
                html: `Part <b>${partNumber}</b> adalah <b>part terakhir</b> pada tiket ini.<br><br><span class="badge badge-danger px-3 py-2" style="font-size: 13px;"><i class="fa fa-ban"></i> Menghapus part ini akan otomatis <b>Membatalkan (Cancelled)</b> seluruh Tiket <b>{{ $ticket->ticket_number }}</b></span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ed5565',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus & Batalkan Tiket',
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
                    btn.prop('disabled', true);
                    Swal.fire({
                        title: 'Membatalkan Tiket...',
                        text: 'Part terakhir dihapus, tiket sedang dibatalkan.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                    form.submit();
                }
            });
        } else {
            Swal.fire({
                title: 'Hapus Part dari Tiket?',
                html: `Part <b>${partNumber}</b> akan dihapus secara permanen dari tiket ini.<br><small class="text-muted">(Sisa ${totalParts - 1} part lain pada tiket ini)</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ed5565',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus Part',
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
                    btn.prop('disabled', true);
                    form.submit();
                }
            });
        }
    });
});
</script>
@endpush
