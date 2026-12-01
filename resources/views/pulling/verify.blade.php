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
                <h5>Tiket: <strong class="text-navy">{{ $ticket->ticket_number }}</strong> (Line {{ $ticket->line }} / Shift {{ $ticket->shift }} &bull; Class: <span class="badge badge-primary">{{ $ticket->process_class ?? 'ASSY' }}</span>)</h5>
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
                                <th class="text-center" style="vertical-align: middle; width: 145px; min-width: 140px;">Bukti Foto</th>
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
                                
                                <!-- Kolom 1: Bukti Foto (Langsung Tampil Penuh di Tabel) -->
                                <td class="text-center align-middle" style="padding: 8px;" id="photo-cell-{{ $item->id }}">
                                    @if($item->photo_path)
                                        <div class="d-inline-flex flex-column align-items-center justify-content-center">
                                            <a href="javascript:void(0)" data-toggle="modal" data-target="#photoModal-{{ $item->id }}" title="Klik untuk lihat ukuran besar">
                                                <img src="{{ asset('storage/' . $item->photo_path) }}" 
                                                     alt="Bukti Foto" 
                                                     class="img-fluid rounded" 
                                                     style="max-width: 130px; max-height: 95px; width: auto; height: auto; object-fit: cover; border-radius: 6px; border: 1.5px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.12); cursor: pointer;">
                                            </a>
                                            <button type="button" class="btn btn-xs btn-default font-bold mt-1" data-toggle="modal" data-target="#photoModal-{{ $item->id }}" style="font-size: 10px; padding: 1px 7px; border: 1px solid #cbd5e1; border-radius: 3px;" title="Ganti Foto">
                                                <i class="fa fa-camera text-navy"></i> Ganti Foto
                                            </button>
                                        </div>
                                    @else
                                        <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#photoModal-{{ $item->id }}" style="border: 2px dashed #cbd5e1; border-radius: 6px; padding: 10px 14px; color: #64748b; font-size: 11px; display: inline-flex; flex-direction: column; align-items: center; gap: 4px;" title="Unggah Foto Part">
                                            <i class="fa fa-camera fa-lg text-muted"></i>
                                            <span>+ Unggah Foto</span>
                                        </button>
                                    @endif
                                </td>

                                <!-- Kolom 2: Uraian Kerusakan (Teks Langsung Tampil + Tombol Ubah) -->
                                <td class="align-middle" style="min-width: 150px; max-width: 240px; padding: 8px;" id="desc-cell-{{ $item->id }}">
                                    @if($item->description)
                                        <div class="d-flex align-items-center justify-content-between" style="gap: 8px; text-align: left;">
                                            <span data-toggle="modal" data-target="#descModal-{{ $item->id }}" style="font-size: 12px; font-weight: 500; color: #1e293b; cursor: pointer; line-height: 1.4; word-break: break-word;" title="{{ $item->description }} (Klik untuk ubah)">
                                                {{ $item->description }}
                                            </span>
                                            <button type="button" class="btn btn-xs btn-default font-bold flex-shrink-0" data-toggle="modal" data-target="#descModal-{{ $item->id }}" style="border: 1px solid #cbd5e1; border-radius: 3px; padding: 1px 5px; background: #ffffff; color: #1ab394; display: inline-flex; align-items: center; justify-content: center; height: 22px; width: 22px;" title="Ubah Uraian">
                                                <i class="fa fa-pencil text-navy"></i>
                                            </button>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#descModal-{{ $item->id }}" style="border: 1px dashed #cbd5e1; border-radius: 3px; padding: 2px 8px; color: #64748b; font-size: 11.5px;" title="Tambah Catatan Kerusakan">
                                                <i class="fa fa-pencil text-navy mr-1"></i> + Uraian
                                            </button>
                                        </div>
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
                            <input type="hidden" name="action_type" id="pulling-action-type" value="approve">

                            <div class="form-group mb-3">
                                <label class="font-bold text-navy" style="font-size: 13px;">
                                    <i class="fa fa-commenting"></i> Catatan Verifikasi / Pesan untuk Leader (Opsional):
                                </label>
                                <textarea name="pulling_chat_alert" id="pulling_chat_alert" class="form-control" rows="2" placeholder="Tuliskan catatan verifikasi atau kronologi jika ada (opsional)...">{{ old('pulling_chat_alert', $ticket->pulling_chat_alert) }}</textarea>
                                <small class="text-muted" style="display: block; margin-top: 4px;">
                                    <i class="fa fa-info-circle text-info"></i> Catatan ini akan tersimpan pada riwayat tiket dan dapat dibaca oleh Leader.
                                </small>
                            </div>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;" id="action-btn-wrapper">
                                <!-- Tombol 1: Approve (Hijau Teal) -->
                                <button type="button" id="btn-action-approve" class="btn btn-primary font-bold px-4 py-2 {{ ($hasWaiting || $hasRejected) ? 'disabled' : '' }}" {{ ($hasWaiting || $hasRejected) ? 'disabled' : '' }} style="border-radius: 5px; {{ ($hasWaiting || $hasRejected) ? 'cursor: not-allowed;' : '' }}">
                                    <i class="fa fa-check-circle mr-1"></i> Approve
                                </button>

                                <!-- Tombol 2: Kirim ke Leader (Kuning / Oranye) -->
                                <button type="button" id="btn-action-leader" class="btn btn-warning font-bold px-4 py-2 {{ $hasWaiting ? 'disabled' : '' }}" {{ $hasWaiting ? 'disabled' : '' }} style="background-color: #f8ac59; border-color: #f8ac59; color: #ffffff; border-radius: 5px; {{ $hasWaiting ? 'cursor: not-allowed;' : '' }}">
                                    <i class="fa fa-paper-plane mr-1"></i> Kirim ke Leader
                                </button>

                                <!-- Notifikasi kecil jika masih ada yang waiting -->
                                <span id="waiting-notice" class="text-muted ml-2 font-bold" style="font-size: 12px; {{ $hasWaiting ? '' : 'display: none;' }}">
                                    <i class="fa fa-clock-o text-warning mr-1"></i> Selesaikan validasi seluruh part di atas terlebih dahulu
                                </span>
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header d-flex justify-content-between align-items-center" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 18px;">
                    <h5 class="modal-title font-bold" style="color: #1e293b; margin: 0; font-size: 15px;">
                        <i class="fa fa-camera text-navy mr-1"></i> Bukti Foto Part: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 22px; color: #64748b; opacity: 0.7; margin-top: -2px;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 14px 18px;">
                    <p class="text-muted" style="font-size: 12.5px; margin-bottom: 8px;">
                        <strong>Nama Part:</strong> {{ $item->part_name }} ({{ $item->quantity }} Pcs - {{ $item->jenis_ng ?? 'Standard' }})
                    </p>

                    <div id="photo-preview-box-{{ $item->id }}">
                        @if($item->photo_path)
                            <div class="text-center p-2 mb-2" style="background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 250px; width: auto; max-width: 100%; object-fit: contain; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                <div class="m-t-xs text-muted" style="font-size: 11.5px; margin-top: 6px;">
                                    <i class="fa fa-check text-success"></i> Foto saat ini tersimpan
                                </div>
                            </div>
                        @else
                            <div class="text-center p-3 mb-2" style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 6px;">
                                <i class="fa fa-image fa-2x text-muted mb-1"></i>
                                <div class="text-muted font-bold" style="font-size: 12px;">Belum ada foto fisik yang diunggah</div>
                                <small class="text-muted">Silakan pilih foto atau gunakan kamera perangkat Anda</small>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('pulling.item.photo', $item->id) }}" method="POST" enctype="multipart/form-data" class="ajax-photo-form" data-item-id="{{ $item->id }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label class="font-bold" style="font-size: 11.5px; margin-bottom: 4px;">{{ $item->photo_path ? 'Ganti dengan Foto Baru:' : 'Unggah Foto Baru:' }}</label>
                            <input type="file" name="photo" class="form-control input-sm" accept="image/*" capture="environment" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <button type="button" class="btn btn-default font-bold" data-dismiss="modal" style="border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 16px;">
                                <i class="fa fa-arrow-left text-muted mr-1"></i> Kembali
                            </button>
                            <button type="submit" class="btn btn-primary font-bold" style="border-radius: 4px; padding: 6px 16px;"><i class="fa fa-upload mr-1"></i> Simpan Foto</button>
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
                        <div class="d-flex align-items-center justify-content-between" style="gap: 8px; text-align: left;">
                            <span data-toggle="modal" data-target="#descModal-${itemId}" style="font-size: 12px; font-weight: 500; color: #1e293b; cursor: pointer; line-height: 1.4; word-break: break-word;" title="${desc} (Klik untuk ubah)">
                                ${desc}
                            </span>
                            <button type="button" class="btn btn-xs btn-default font-bold flex-shrink-0" data-toggle="modal" data-target="#descModal-${itemId}" style="border: 1px solid #cbd5e1; border-radius: 3px; padding: 1px 5px; background: #ffffff; color: #1ab394; display: inline-flex; align-items: center; justify-content: center; height: 22px; width: 22px;" title="Ubah Uraian">
                                <i class="fa fa-pencil text-navy"></i>
                            </button>
                        </div>
                    `);
                } else {
                    cell.html(`
                        <div class="text-center">
                            <button type="button" class="btn btn-xs btn-outline btn-default" data-toggle="modal" data-target="#descModal-${itemId}" style="border: 1px dashed #cbd5e1; border-radius: 3px; padding: 2px 8px; color: #64748b; font-size: 11.5px;" title="Tambah Catatan Kerusakan">
                                <i class="fa fa-pencil text-navy mr-1"></i> + Uraian
                            </button>
                        </div>
                    `);
                }

                if (typeof Toast !== 'undefined') {
                    Toast.fire({
                        icon: 'success',
                        title: 'Uraian Disimpan!',
                        text: 'Catatan kerusakan part berhasil disimpan.'
                    });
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
                    Toast.fire({
                        icon: 'success',
                        title: 'Berhasil Divalidasi!',
                        text: 'Status part berhasil diperbarui.'
                    });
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

                if (response.photo_url) {
                    $('#photo-cell-' + itemId).html(`
                        <div class="d-inline-flex flex-column align-items-center justify-content-center">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#photoModal-${itemId}" title="Klik untuk lihat ukuran besar">
                                <img src="${response.photo_url}" alt="Bukti Foto" class="img-fluid rounded" style="max-width: 130px; max-height: 95px; width: auto; height: auto; object-fit: cover; border-radius: 6px; border: 1.5px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.12); cursor: pointer;">
                            </a>
                            <button type="button" class="btn btn-xs btn-default font-bold mt-1" data-toggle="modal" data-target="#photoModal-${itemId}" style="font-size: 10px; padding: 1px 7px; border: 1px solid #cbd5e1; border-radius: 3px;" title="Ganti Foto">
                                <i class="fa fa-camera text-navy"></i> Ganti Foto
                            </button>
                        </div>
                    `);

                    $('#photo-preview-box-' + itemId).html(`
                        <div class="text-center p-2 mb-2" style="background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <img src="${response.photo_url}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 250px; width: auto; max-width: 100%; object-fit: contain; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                            <div class="m-t-xs text-muted" style="font-size: 11.5px; margin-top: 6px;">
                                <i class="fa fa-check text-success"></i> Foto saat ini tersimpan
                            </div>
                        </div>
                    `);
                }

                if (typeof Toast !== 'undefined') {
                    Toast.fire({
                        icon: 'success',
                        title: 'Foto Berhasil Diunggah!',
                        text: 'Foto bukti fisik part telah tersimpan.'
                    });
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
        
        var btnApprove = $('#btn-action-approve');
        var btnLeader = $('#btn-action-leader');
        var waitingNotice = $('#waiting-notice');

        if (hasWaiting) {
            btnApprove.prop('disabled', true).addClass('disabled').css('cursor', 'not-allowed');
            btnLeader.prop('disabled', true).addClass('disabled').css('cursor', 'not-allowed');
            waitingNotice.show();
        } else {
            waitingNotice.hide();
            // Tombol Kirim ke Leader selalu dapat digunakan jika semua part telah diperiksa
            btnLeader.prop('disabled', false).removeClass('disabled').css('cursor', 'pointer');

            // Tombol Approve hanya aktif jika tidak ada part yang ditolak
            if (hasRejected) {
                btnApprove.prop('disabled', true).addClass('disabled').css('cursor', 'not-allowed')
                          .attr('title', 'Tidak dapat di-approve karena terdapat part yang ditolak');
            } else {
                btnApprove.prop('disabled', false).removeClass('disabled').css('cursor', 'pointer')
                          .removeAttr('title');
            }
        }
    }

    // Tombol 1: Approve
    $('#btn-action-approve').on('click', function(e) {
        e.preventDefault();
        var hasWaiting = $('[id^="status-cell-"] .ajax-validate-form').length > 0;
        var hasRejected = $('[id^="status-cell-"] .badge-danger').length > 0;

        if (hasWaiting) {
            Swal.fire({
                title: 'Validasi Belum Selesai',
                text: 'Mohon selesaikan validasi status seluruh item part di atas terlebih dahulu (Sesuai / Tolak).',
                icon: 'warning',
                confirmButtonColor: '#f8ac59',
                confirmButtonText: 'Mengerti',
                customClass: { confirmButton: 'btn btn-warning px-4 py-2 font-bold' },
                buttonsStyling: false
            });
            return;
        }

        if (hasRejected) {
            Swal.fire({
                title: 'Terdapat Part Ditolak',
                text: 'Tiket tidak dapat di-approve langsung karena ada part yang ditolak. Silakan gunakan tombol Kirim ke Leader.',
                icon: 'error',
                confirmButtonColor: '#ed5565',
                confirmButtonText: 'Mengerti',
                customClass: { confirmButton: 'btn btn-danger px-4 py-2 font-bold' },
                buttonsStyling: false
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Approve Tiket',
            html: `Apakah seluruh part fisik pada tiket <b>{{ $ticket->ticket_number }}</b> telah selesai diperiksa dan <b>sesuai</b>?<br><br><span class="badge badge-primary px-3 py-2" style="font-size: 13px;"><i class="fa fa-check-circle"></i> Status: Disetujui (Approved) &amp; Siap ke MARIS</span>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1ab394',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-check-circle"></i> Ya, Approve',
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
                $('#pulling-action-type').val('approve');
                $('#btn-action-approve').prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Memproses...');
                $('#btn-action-leader').prop('disabled', true);
                Swal.fire({
                    title: 'Menyimpan Approval...',
                    text: 'Mohon tunggu sebentar, tiket sedang disetujui.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                $('#pulling-main-form')[0].submit();
            }
        });
    });

    // Tombol 2: Kirim ke Leader
    $('#btn-action-leader').on('click', function(e) {
        e.preventDefault();
        var hasWaiting = $('[id^="status-cell-"] .ajax-validate-form').length > 0;
        var hasRejected = $('[id^="status-cell-"] .badge-danger').length > 0;
        var chatAlert = $.trim($('#pulling_chat_alert').val());

        if (hasWaiting) {
            Swal.fire({
                title: 'Validasi Belum Selesai',
                text: 'Mohon selesaikan validasi status seluruh item part di atas terlebih dahulu (Sesuai / Tolak).',
                icon: 'warning',
                confirmButtonColor: '#f8ac59',
                confirmButtonText: 'Mengerti',
                customClass: { confirmButton: 'btn btn-warning px-4 py-2 font-bold' },
                buttonsStyling: false
            });
            return;
        }

        var reason = hasRejected ? 'Terdapat part yang <b>ditolak</b>' : 'Eskalasi verifikasi ke Leader Review';
        if (chatAlert) {
            reason += `<br><small class="text-muted">Pesan: "${chatAlert}"</small>`;
        }

        Swal.fire({
            title: 'Kirim ke Leader Review?',
            html: `${reason}<br><br>Tiket <b>{{ $ticket->ticket_number }}</b> akan dikirimkan ke antrean <b>Leader Review</b>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f8ac59',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-paper-plane"></i> Ya, Kirim ke Leader',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            customClass: {
                confirmButton: 'btn btn-warning px-4 py-2 font-bold',
                cancelButton: 'btn btn-default px-4 py-2 font-bold ml-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                $('#pulling-action-type').val('leader');
                $('#btn-action-leader').prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Mengirim...');
                $('#btn-action-approve').prop('disabled', true);
                Swal.fire({
                    title: 'Mengirim Tiket...',
                    text: 'Mohon tunggu sebentar, tiket sedang dialihkan ke Leader Review.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                $('#pulling-main-form')[0].submit();
            }
        });
    });
});
</script>
@endpush
