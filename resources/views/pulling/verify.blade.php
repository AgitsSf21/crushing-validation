@extends('layouts.app-master')

@section('title', 'Verifikasi Tiket ' . $ticket->ticket_number)
@section('header_title', 'Verifikasi Fisik Pulling')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pulling.index') }}">Pulling</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Tiket: <strong class="text-navy">{{ $ticket->ticket_number }}</strong> (Line {{ $ticket->line }} / Shift {{ $ticket->shift }})</h5>
                <div class="ibox-tools">
                    <span class="badge badge-warning text-white text-uppercase" style="font-size: 11px;">{{ $ticket->status }}</span>
                </div>
            </div>
            <div class="ibox-content">
                @if($ticket->remarks)
                <div class="alert alert-info alert-dismissible fade show" role="alert" style="background-color: #f0f7fd; border-left: 4px solid #1c84c6; color: #1c84c6; padding: 12px 18px; margin-bottom: 20px; border-radius: 4px;">
                    <div style="font-weight: 700; font-size: 13px; margin-bottom: 4px;">
                        <i class="fa fa-commenting"></i> Catatan Khusus dari Operator Line ({{ $ticket->operator_name ?? $ticket->operator_npk }}):
                    </div>
                    <div style="font-size: 14px; color: #333; font-style: italic;">
                        "{{ $ticket->remarks }}"
                    </div>
                </div>
                @endif

                @if($ticket->leader_notes)
                <div class="alert alert-warning" role="alert" style="background-color: #fffbf0; border: 1px solid #fed7aa; border-left: 4px solid #f97316; color: #9a3412; padding: 12px 18px; margin-bottom: 20px; border-radius: 4px;">
                    <div style="font-weight: 700; font-size: 13px; margin-bottom: 4px;">
                        <i class="fa fa-reply"></i> Catatan Koreksi dari Leader Review:
                    </div>
                    <div style="font-size: 14px; color: #1e293b; font-style: italic;">
                        "{{ $ticket->leader_notes }}"
                    </div>
                    <div style="font-size: 11px; color: #7c2d12; margin-top: 4px;">
                        * Data Quantity dan Jenis NG telah disesuaikan oleh Leader. Silakan periksa kembali fisik part di bawah.
                    </div>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center" style="vertical-align: middle;">Part Number</th>
                                <th class="text-center" style="vertical-align: middle;">Nama Part</th>
                                <th class="text-center" style="vertical-align: middle; width: 110px;">Qty Fisik</th>
                                <th class="text-center" style="vertical-align: middle; width: 120px;">Jenis NG</th>
                                <th class="text-center" style="vertical-align: middle; width: 130px;">Bukti Foto</th>
                                <th class="text-center" style="vertical-align: middle; min-width: 170px;">Uraian Kerusakan</th>
                                <th class="text-center" style="vertical-align: middle; width: 150px;">Status Validasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;"><strong class="text-navy">{{ $item->part_number }}</strong></td>
                                <td class="align-middle" style="font-size: 12px;">{{ $item->part_name }}</td>
                                <td class="text-center align-middle font-bold" style="white-space: nowrap; font-size: 13px;">{{ $item->quantity }}</td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">{{ $item->jenis_ng ?? 'Standard' }}</span>
                                </td>
                                
                                <!-- Kolom 1: Bukti Foto (Selaras Bentuk & Ukuran) -->
                                <td class="text-center align-middle" style="white-space: nowrap;" id="photo-cell-{{ $item->id }}">
                                    @if($item->photo_path)
                                        <button type="button" class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#photoModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Lihat/Ganti Foto">
                                            <i class="fa fa-camera"></i> Foto (1)
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#photoModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Unggah Foto Part">
                                            <i class="fa fa-camera text-muted"></i> + Foto
                                        </button>
                                    @endif
                                </td>

                                <!-- Kolom 2: Uraian Kerusakan (Selaras Bentuk & Ukuran) -->
                                <td class="text-center align-middle" style="white-space: nowrap;" id="desc-cell-{{ $item->id }}">
                                    @if($item->description)
                                        <button type="button" class="btn btn-xs btn-info font-bold text-truncate" data-toggle="modal" data-target="#descModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px; max-width: 170px; vertical-align: middle;" title="{{ $item->description }} (Klik untuk ubah)">
                                            <i class="fa fa-pencil"></i> {{ $item->description }}
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#descModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Tambah Catatan Kerusakan">
                                            <i class="fa fa-pencil text-muted"></i> + Uraian
                                        </button>
                                    @endif
                                </td>

                                <!-- Kolom 3: Status Validasi (Selaras Bentuk & Ukuran) -->
                                <td class="text-center align-middle" style="white-space: nowrap;" id="status-cell-{{ $item->id }}">
                                    @if($item->validation_status == 'Validated')
                                        <span class="badge badge-success font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-check"></i> Sesuai
                                        </span>
                                    @elseif($item->validation_status == 'Rejected')
                                        <span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">
                                            <i class="fa fa-times"></i> Ditolak
                                        </span>
                                    @else
                                        <div class="d-inline-flex align-items-center">
                                            <form action="{{ route('pulling.item.validate', $item->id) }}" method="POST" class="ajax-validate-form mr-1" data-item-id="{{ $item->id }}" style="display:inline; margin: 0;">
                                                @csrf
                                                <input type="hidden" name="status" value="Validated">
                                                <button type="submit" class="btn btn-xs btn-success font-bold mr-1" style="border-radius: 3px; padding: 4px 9px;" title="Validasi Sesuai">
                                                    <i class="fa fa-check"></i> Sesuai
                                                </button>
                                            </form>
                                            <form action="{{ route('pulling.item.validate', $item->id) }}" method="POST" class="ajax-validate-form" data-item-id="{{ $item->id }}" style="display:inline; margin: 0;">
                                                @csrf
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="submit" class="btn btn-xs btn-danger font-bold" style="border-radius: 3px; padding: 4px 9px;" title="Tolak Item">
                                                    <i class="fa fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="hr-line-dashed"></div>

                <!-- Bagian Bawah: Panel Aksi Tunggal Dinamis (Rata Kiri, Ukuran Normal) -->
                @php
                    $hasWaiting = $ticket->transactions->where('validation_status', 'Waiting')->count() > 0;
                    $hasRejected = $ticket->transactions->where('validation_status', 'Rejected')->count() > 0;
                    $hasAlert = !empty(old('pulling_chat_alert', $ticket->pulling_chat_alert));
                @endphp

                <div class="mt-3" id="bottom-action-container">
                    <div class="p-m" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                        <form id="pulling-main-form" action="{{ route('pulling.complete', $ticket->ticket_number) }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-bold text-navy" style="font-size: 13px;">
                                    <i class="fa fa-commenting"></i> Pesan / Chat Alert untuk Leader (Opsional):
                                </label>
                                <textarea name="pulling_chat_alert" id="pulling_chat_alert" class="form-control" rows="2" placeholder="Tuliskan catatan atau kronologi untuk Leader jika ada (opsional)...">{{ old('pulling_chat_alert', $ticket->pulling_chat_alert) }}</textarea>
                                <small class="text-muted" style="display: block; margin-top: 4px;">
                                    <i class="fa fa-info-circle text-info"></i> Jika ada part yang ditolak atau jika kolom pesan ini diisi, tiket otomatis dikirim ke <strong>Leader Review</strong>.
                                </small>
                            </div>

                            <div class="text-left" id="action-btn-wrapper">
                                @if($hasWaiting)
                                    <button type="button" id="btn-single-action" class="btn btn-secondary font-bold disabled" style="cursor: not-allowed;" title="Selesaikan validasi seluruh part di atas terlebih dahulu">
                                        <i class="fa fa-clock-o"></i> Selesaikan Validasi Seluruh Part di Atas Terlebih Dahulu
                                    </button>
                                @elseif($hasRejected || $hasAlert)
                                    <button type="submit" id="btn-single-action" class="btn btn-primary font-bold" onclick="return confirm('Kirim tiket ini ke Leader Review?')">
                                        Kirim ke Leader Review
                                    </button>
                                @else
                                    <button type="submit" id="btn-single-action" class="btn btn-primary font-bold" onclick="return confirm('Apakah seluruh part fisik telah selesai diperiksa dan sesuai?')">
                                        <i class="fa fa-check-circle"></i> Selesai Verifikasi Pulling &amp; Approve
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL-MODAL POPUP PER ITEM PART ================= -->
@foreach($ticket->transactions as $item)
    <!-- 1. Modal Foto Bukti Part -->
    <div class="modal fade" id="photoModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold">
                        <i class="fa fa-camera text-navy"></i> Bukti Foto Part: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="font-size: 13px; margin-bottom: 12px;">
                        <strong>Nama Part:</strong> {{ $item->part_name }} ({{ $item->quantity }} Pcs - {{ $item->jenis_ng ?? 'Standard' }})
                    </p>

                    <div id="photo-preview-box-{{ $item->id }}">
                        @if($item->photo_path)
                            <div class="text-center p-xs mb-3" style="background: #f8fafc; border-radius: 6px;">
                                <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 280px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                <div class="m-t-xs text-muted" style="font-size: 11px;">
                                    <i class="fa fa-check text-success"></i> Foto saat ini tersimpan
                                </div>
                            </div>
                        @else
                            <div class="text-center p-m mb-3" style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 6px;">
                                <i class="fa fa-image fa-3x text-muted mb-2"></i>
                                <div class="text-muted font-bold">Belum ada foto fisik yang diunggah</div>
                                <small class="text-muted">Silakan pilih foto atau gunakan kamera perangkat Anda</small>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('pulling.item.photo', $item->id) }}" method="POST" enctype="multipart/form-data" class="ajax-photo-form" data-item-id="{{ $item->id }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label class="font-bold" style="font-size: 12px;">{{ $item->photo_path ? 'Ganti dengan Foto Baru:' : 'Unggah Foto Baru:' }}</label>
                            <input type="file" name="photo" class="form-control" accept="image/*" capture="environment" required>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary btn-sm font-bold"><i class="fa fa-upload"></i> Simpan Foto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Modal Uraian Detail Kerusakan Part -->
    <div class="modal fade" id="descModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold">
                        <i class="fa fa-pencil text-navy"></i> Uraian Detail Part: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="font-size: 13px; margin-bottom: 12px;">
                        <strong>Nama Part:</strong> {{ $item->part_name }} ({{ $item->quantity }} Pcs - {{ $item->jenis_ng ?? 'Standard' }})
                    </p>

                    <form action="{{ route('pulling.item.description', $item->id) }}" method="POST" class="ajax-desc-form" data-item-id="{{ $item->id }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="font-bold" style="font-size: 12px;">Rincian Kondisi Kerusakan Fisik Part:</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Contoh: Baret 5cm di bagian sudut kiri, bocor di bagian seal pin, dll.">{{ $item->description }}</textarea>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm font-bold"><i class="fa fa-check"></i> Simpan Uraian</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. AJAX Simpan Uraian Kerusakan
    $('.ajax-desc-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var itemId = form.data('item-id');
        var desc = form.find('textarea[name="description"]').val().trim();
        var submitBtn = form.find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                submitBtn.prop('disabled', false).html('<i class="fa fa-check"></i> Simpan Uraian');
                $('#descModal-' + itemId).modal('hide');

                var cell = $('#desc-cell-' + itemId);
                if (desc) {
                    cell.html(`
                        <button type="button" class="btn btn-xs btn-info font-bold text-truncate" data-toggle="modal" data-target="#descModal-${itemId}" style="border-radius: 3px; padding: 3px 8px; max-width: 170px; vertical-align: middle;" title="${desc} (Klik untuk ubah)">
                            <i class="fa fa-pencil"></i> ${desc}
                        </button>
                    `);
                } else {
                    cell.html(`
                        <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#descModal-${itemId}" style="border-radius: 3px; padding: 3px 8px;" title="Tambah Catatan Kerusakan">
                            <i class="fa fa-pencil text-muted"></i> + Uraian
                        </button>
                    `);
                }

                if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'success', title: 'Uraian part berhasil disimpan!' });
                }
            },
            error: function() {
                submitBtn.prop('disabled', false).html('<i class="fa fa-check"></i> Simpan Uraian');
                form.unbind('submit').submit();
            }
        });
    });

    // 2. AJAX Validasi Sesuai / Tolak
    $(document).on('submit', '.ajax-validate-form', function(e) {
        e.preventDefault();
        var form = $(this);
        var itemId = form.data('item-id');
        var status = form.find('input[name="status"]').val();

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                var cell = $('#status-cell-' + itemId);
                if (status === 'Validated') {
                    cell.html('<span class="badge badge-success font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;"><i class="fa fa-check"></i> Sesuai</span>');
                } else if (status === 'Rejected') {
                    cell.html('<span class="badge badge-danger font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;"><i class="fa fa-times"></i> Ditolak</span>');
                }

                // Cek status tabel secara langsung untuk update tombol bawah
                updateBottomAction();

                if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'success', title: 'Status part berhasil diperbarui!' });
                }
            },
            error: function() {
                form.unbind('submit').submit();
            }
        });
    });

    // 3. AJAX Upload Foto Part
    $('.ajax-photo-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var itemId = form.data('item-id');
        var formData = new FormData(this);
        var submitBtn = form.find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Mengunggah...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                submitBtn.prop('disabled', false).html('<i class="fa fa-upload"></i> Simpan Foto');
                $('#photoModal-' + itemId).modal('hide');

                $('#photo-cell-' + itemId).html(`
                    <button type="button" class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#photoModal-${itemId}" title="Lihat/Ganti Foto">
                        <i class="fa fa-camera"></i> Foto (1)
                    </button>
                `);

                if (response.photo_url) {
                    $('#photo-preview-box-' + itemId).html(`
                        <div class="text-center p-xs mb-3" style="background: #f8fafc; border-radius: 6px;">
                            <img src="${response.photo_url}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 280px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                            <div class="m-t-xs text-muted" style="font-size: 11px;">
                                <i class="fa fa-check text-success"></i> Foto saat ini tersimpan
                            </div>
                        </div>
                    `);
                }

                if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'success', title: 'Foto bukti part berhasil diunggah!' });
                }
            },
            error: function() {
                submitBtn.prop('disabled', false).html('<i class="fa fa-upload"></i> Simpan Foto');
                form.unbind('submit').submit();
            }
        });
    });

    function updateBottomAction() {
        var hasRejected = $('[id^="status-cell-"] .badge-danger').length > 0;
        var hasWaiting = $('[id^="status-cell-"] .ajax-validate-form').length > 0;
        var chatAlert = $.trim($('#pulling_chat_alert').val());
        var btn = $('#btn-single-action');

        if (hasWaiting) {
            btn.prop('disabled', true)
               .removeClass('btn-primary')
               .addClass('btn-secondary disabled')
               .css('cursor', 'not-allowed')
               .attr('type', 'button')
               .removeAttr('onclick')
               .html('<i class="fa fa-clock-o"></i> Selesaikan Validasi Seluruh Part di Atas Terlebih Dahulu');
        } else if (hasRejected || chatAlert.length > 0) {
            btn.prop('disabled', false)
               .removeClass('btn-secondary disabled')
               .addClass('btn-primary font-bold')
               .css('cursor', 'pointer')
               .attr('type', 'submit')
               .attr('onclick', "return confirm('Kirim tiket ini ke Leader Review?')")
               .html('Kirim ke Leader Review');
        } else {
            btn.prop('disabled', false)
               .removeClass('btn-secondary disabled')
               .addClass('btn-primary font-bold')
               .css('cursor', 'pointer')
               .attr('type', 'submit')
               .attr('onclick', "return confirm('Apakah seluruh part fisik telah selesai diperiksa dan sesuai?')")
               .html('<i class="fa fa-check-circle"></i> Selesai Verifikasi Pulling &amp; Approve');
        }
    }

    // Listener interaktif saat operator mengetik di kolom pesan
    $('#pulling_chat_alert').on('input keyup change', function() {
        updateBottomAction();
    });
});
</script>
@endpush
