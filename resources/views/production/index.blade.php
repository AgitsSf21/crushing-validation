@extends('layouts.app-master')

@section('title', 'Production E-Ticket')
@section('header_title', 'Form Pembuatan Tiket Crushing')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Production</strong></li>
@endsection

@section('content')
@php
    $selectedLine = old('line', '');
    $selectedShift = old('shift', session('last_shift', $draftItems->first()->shift ?? 'A'));
    $selectedClass = old('process_class', '');
@endphp

<style>
    /* Clean Minimalist Styling - No Loud/Rainbow Colors */
    .clean-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 22px 26px;
        margin-bottom: 22px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
    }
    .clean-section-header {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #94a3b8;
        margin-bottom: 18px;
    }
    .clean-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;
    }
    .clean-label .req {
        color: #ef4444;
        margin-left: 2px;
    }
    .clean-input {
        height: 38px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 13px;
        color: #111827;
        background-color: #ffffff;
        box-shadow: none;
        width: 100%;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .clean-input:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 1px #64748b;
    }
    .clean-input[readonly] {
        background-color: #f8fafc;
        color: #475569;
        border-color: #e2e8f0;
        cursor: default;
        caret-color: transparent !important;
        pointer-events: none;
        user-select: none;
    }
    .clean-input[readonly]:focus {
        outline: none !important;
        box-shadow: none !important;
        border-color: #e2e8f0 !important;
    }
    .clean-textarea {
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 13px;
        color: #111827;
        background-color: #ffffff;
        box-shadow: none;
        width: 100%;
        resize: vertical;
    }
    .clean-textarea:focus {
        border-color: #64748b;
        outline: none;
        box-shadow: 0 0 0 1px #64748b;
    }
    /* Select2 Minimal Skin */
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 4px !important;
        padding: 5px 8px !important;
        background-color: #ffffff !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        font-size: 13px !important;
        color: #111827 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
    .select2-container--default.select2-container--disabled .select2-selection--single {
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #64748b !important;
    }
    /* Clean Selector Box for Modal Trigger */
    .clean-selector-box {
        height: 38px;
        border: 1.5px solid #cbd5e1;
        border-radius: 4px;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .clean-selector-box:hover {
        border-color: #0f766e;
        background: #f8fafc;
    }
    .clean-selector-box.has-selection {
        border-color: #0f766e;
        background: #f0fdfa;
    }
    /* Clean Buttons */
    .btn-clean-primary {
        background: #0f766e;
        color: #ffffff;
        border: 1px solid #0f766e;
        border-radius: 4px;
        height: 33px;
        padding: 0 14px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 1px 2px rgba(15, 118, 110, 0.15);
    }
    .btn-clean-primary:hover {
        background: #115e59;
        border-color: #115e59;
        color: #ffffff;
    }
    .btn-clean-submit {
        background: #0f766e;
        color: #ffffff;
        border: 1px solid #0f766e;
        border-radius: 4px;
        height: 40px;
        padding: 0 24px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-clean-submit:hover {
        background: #115e59;
        color: #ffffff;
    }
    /* Clean Table */
    .clean-table {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    .clean-table th {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        padding: 10px 12px;
        font-weight: 600;
        color: #475569;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .clean-table td {
        border-bottom: 1px solid #f1f5f9;
        border-right: 1px solid #f1f5f9;
        padding: 9px 12px;
        color: #1e293b;
        vertical-align: middle;
    }
    .clean-table tbody tr:hover {
        background-color: #f8fafc;
    }
    /* Modal part row styling */
    .part-item-row {
        cursor: pointer;
        transition: background-color 0.1s ease;
    }
    .part-item-row:hover {
        background-color: #f8fafc;
    }
    .part-item-row.is-selected {
        background-color: #f0fdfa !important;
    }
    /* Search Box in Modal - Clean & Rounded with Perfect Padding */
    .modal-search-wrapper {
        position: relative;
        width: 100%;
    }
    .modal-search-wrapper .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 13px;
        color: #94a3b8;
        pointer-events: none;
        z-index: 5;
    }
    .modal-search-wrapper input#modal-search-part {
        height: 36px;
        padding-left: 42px !important;
        padding-right: 34px !important;
        font-size: 12.5px;
        border-radius: 20px !important;
        border: 1.5px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #1e293b;
        box-shadow: none !important;
        transition: all 0.2s ease;
    }
    .modal-search-wrapper input#modal-search-part:focus {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15) !important;
        outline: none !important;
    }
    .modal-search-wrapper input#modal-search-part::placeholder {
        color: #94a3b8;
        opacity: 1;
    }
    .modal-search-wrapper .clear-search {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
        color: #94a3b8;
        cursor: pointer;
        display: none;
        z-index: 5;
    }
    .modal-search-wrapper .clear-search:hover {
        color: #475569;
    }
    /* Upload Photo in Modal Table Row */
    .btn-upload-photo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 28px;
        padding: 0 10px;
        font-size: 11.5px;
        font-weight: 600;
        border-radius: 4px;
        border: 1px dashed #94a3b8;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
        margin-bottom: 0;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-upload-photo:hover {
        background: #eff6ff;
        border-color: #2563eb;
        color: #2563eb;
    }
    .btn-upload-photo.disabled {
        opacity: 0.35;
        pointer-events: none;
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #94a3b8;
    }
    .photo-thumb-wrap {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        position: relative;
    }
    .photo-thumb-img {
        width: 32px;
        height: 32px;
        object-fit: cover;
        border-radius: 4px;
        border: 1.5px solid #10b981;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0,0,0,0.12);
        transition: transform 0.1s ease;
    }
    .photo-thumb-img:hover {
        transform: scale(1.1);
    }
    .btn-clear-photo {
        width: 18px;
        height: 18px;
        line-height: 16px;
        padding: 0;
        border-radius: 50%;
        background: #ef4444;
        color: #ffffff;
        border: none;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease;
    }
    .btn-clear-photo:hover {
        background: #dc2626;
    }
    /* Select Jenis NG in Modal Table */
    .select-part-ng {
        height: 30px;
        font-size: 11.5px;
        border-radius: 4px;
        padding: 2px 6px;
        border: 1.5px solid #cbd5e1;
        color: #1e293b;
        background: #ffffff;
        width: 100%;
        transition: all 0.15s ease;
    }
    .select-part-ng:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.15);
        outline: none;
    }
    .select-part-ng:disabled {
        background: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
        border-color: #e2e8f0;
    }
</style>

<!-- ========================================================================= -->
<!-- 1. INFORMASI E-TICKET (HEADER RINGKAS)                                    -->
<!-- ========================================================================= -->
<div class="clean-card">
    <div class="clean-section-header">INFORMASI E-TICKET</div>

    <div class="row">
        <!-- Nomor E-Ticket (Auto) -->
        <div class="col-md-4 col-sm-6 mb-3">
            <label class="clean-label">Nomor E-Ticket <span class="req">*</span></label>
            <input type="text" class="clean-input font-bold" value="{{ $currentTicketNumber }}" readonly tabindex="-1" onfocus="this.blur()" style="color: #0f172a; font-weight: 700; letter-spacing: 0.3px;">
        </div>

        <!-- Tanggal Pembuatan -->
        <div class="col-md-4 col-sm-6 mb-3">
            <label class="clean-label">Tanggal Pembuatan <span class="req">*</span></label>
            <div style="position: relative;">
                <input type="text" class="clean-input" value="{{ $todayDate }}" readonly tabindex="-1" onfocus="this.blur()" style="padding-right: 32px;">
                <i class="fa fa-calendar text-muted" style="position: absolute; right: 12px; top: 12px; font-size: 14px;"></i>
            </div>
        </div>

        <!-- Operator (PIC) -->
        <div class="col-md-4 col-sm-12 mb-3">
            <label class="clean-label">Operator (PIC) <span class="req">*</span></label>
            <input type="text" class="clean-input" value="{{ auth()->user() ? (auth()->user()->full_name ?? auth()->user()->username) : 'Operator' }} ({{ auth()->user()->npk ?? '-' }})" readonly tabindex="-1" onfocus="this.blur()">
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 2. INPUT KOMPONEN PART (Line, Shift, Class, Model & Multi-Select Part)    -->
<!-- ========================================================================= -->
<div class="clean-card">
    <div class="clean-section-header">INPUT KOMPONEN PART</div>

    <form action="{{ route('production.draft.add') }}" method="POST" id="form-add-part" enctype="multipart/form-data">
        @csrf
        <!-- Hidden input for batch selected parts (JSON) -->
        <input type="hidden" name="selected_parts_json" id="hidden-selected-parts-json" value="">

        <!-- Baris 1: Line Produksi | Shift | Class | Model / Type -->
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-3">
                <label class="clean-label">Line Produksi <span class="req">*</span></label>
                <select name="line" id="select-line" class="form-control select2" required>
                    <option value="" disabled {{ empty($selectedLine) ? 'selected' : '' }}>-- Pilih Line --</option>
                    @foreach($lines as $l)
                        <option value="{{ $l }}" {{ $selectedLine == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <label class="clean-label">Shift <span class="req">*</span></label>
                <select name="shift" id="select-shift" class="form-control select2" required>
                    <option value="A" {{ $selectedShift == 'A' ? 'selected' : '' }}>Shift A</option>
                    <option value="B" {{ $selectedShift == 'B' ? 'selected' : '' }}>Shift B</option>
                    <option value="Non-Shift" {{ $selectedShift == 'Non-Shift' ? 'selected' : '' }}>Non-Shift</option>
                </select>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <label class="clean-label">Class / Klasifikasi NG <span class="req">*</span></label>
                <select name="process_class" id="select-class" class="form-control select2" required>
                    <option value="" disabled {{ empty($selectedClass) ? 'selected' : '' }}>-- Pilih Klasifikasi NG --</option>
                    @foreach($processClasses as $cls)
                        <option value="{{ $cls }}" {{ $selectedClass == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <label class="clean-label">Model / Type <span class="req">*</span></label>
                <select name="model" id="select-model" class="form-control select2" required>
                    <option value="">-- Pilih Model --</option>
                </select>
            </div>
        </div>

        <!-- Baris 2: Komponen Pilih Part & Uraian Kerusakan (Berdampingan Proporsional) -->
        <div class="row">
            <div class="col-md-7 col-sm-12 mb-3">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label class="clean-label" style="margin-bottom: 0;">Pilih Komponen Part <span class="req">*</span></label>
                    <span id="selected-badge-indicator" class="text-muted" style="font-size: 11px;">0 dipilih</span>
                </div>
                <div class="clean-selector-box" id="btn-open-part-modal" role="button" tabindex="0">
                    <span id="selected-parts-summary" style="font-size: 13px; color: #64748b; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                        <i class="fa fa-cubes text-muted mr-1"></i> -- Klik untuk Pilih Part & Bukti Foto --
                    </span>
                    <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                        <span class="badge font-bold" id="selected-parts-count-badge" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 11px;">0 part</span>
                        <i class="fa fa-chevron-down text-muted" style="font-size: 11px;"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-sm-12 mb-3">
                <label class="clean-label">Uraian Kerusakan (Reject Fisik)</label>
                <textarea name="description" class="clean-textarea" rows="2" placeholder="Tuliskan uraian atau deskripsi fisik reject..." style="min-height: 38px; resize: vertical;">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- MODAL POPUP PILIH PART, JENIS NG & UPLOAD FOTO PER BARIS                  -->
        <!-- ========================================================================= -->
        <div class="modal fade" id="modalSelectParts" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 980px; width: 95%; margin: 1.75rem auto;">
                <div class="modal-content" style="border-radius: 8px; border: 1px solid #e5e7eb; box-shadow: 0 15px 35px rgba(0,0,0,0.18); overflow: hidden;">
                    <!-- Modal Header -->
                    <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h5 class="modal-title font-bold" style="font-size: 14px; margin: 0; color: #1e293b;">
                                <i class="fa fa-cubes text-navy mr-1"></i> Pilih Komponen Part &mdash; <span id="modal-model-title" class="text-navy font-bold">Model</span>
                            </h5>
                            <small class="text-muted" style="font-size: 11px;">Pilih part, tentukan Qty BOM, pilih Jenis NG, dan lampirkan bukti foto fisik per baris komponen part.</small>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 22px; font-weight: 300; opacity: 0.6; line-height: 1;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body" style="padding: 18px 20px; background: #ffffff;">
                        <!-- Toolbar Pencarian, Qty FG, Set NG, Foto Keseluruhan & Pilih Semua -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; margin-bottom: 14px;">
                            <div class="row align-items-center">
                                <!-- Input Cari -->
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <div class="modal-search-wrapper">
                                        <i class="fa fa-search search-icon"></i>
                                        <input type="text" id="modal-search-part" class="form-control" placeholder="Cari nama / part number..." autocomplete="off">
                                        <i class="fa fa-times-circle clear-search" id="modal-clear-search" title="Hapus pencarian"></i>
                                    </div>
                                </div>

                                <!-- Qty FG -->
                                <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <label style="margin: 0; font-size: 12px; font-weight: 700; color: #334155; white-space: nowrap;">Qty FG:</label>
                                        <input type="number" id="modal-qty-fg" class="form-control text-center font-bold" value="1" min="1" style="height: 36px; width: 65px; border-radius: 6px; border: 1.5px solid #cbd5e1; font-size: 13px; background: #ffffff;">
                                    </div>
                                </div>

                                <!-- Set Jenis NG Semua (Shortcut) -->
                                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                    <select id="modal-bulk-ng" class="form-control" style="height: 36px; border-radius: 6px; border: 1.5px solid #cbd5e1; font-size: 12px; background: #ffffff; color: #334155;">
                                        <option value="">-- Set NG (Semua Part) --</option>
                                        @foreach($ngTypes as $ngt)
                                            <option value="{{ $ngt->name }}">{{ $ngt->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Foto Keseluruhan & Tombol Pilih Semua / Batal -->
                                <div class="col-md-4 col-sm-12 text-right">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        <!-- Hidden input file for Foto Keseluruhan (1 model) -->
                                        <input type="file" id="input-global-photo" name="global_photo" accept="image/*" capture="environment" style="display: none;">

                                        <!-- Tombol Foto Keseluruhan -->
                                        <label for="input-global-photo" id="label-global-photo" class="btn btn-xs font-bold mb-0" style="height: 36px; padding: 0 10px; font-size: 11.5px; border-radius: 6px; border: 1.5px dashed #0f766e; color: #0f766e; background: #f0fdfa; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; white-space: nowrap;" title="Upload 1 foto bukti fisik bentuk model keseluruhan untuk semua part">
                                            <i class="fa fa-camera"></i> <span id="text-global-photo">Foto Keseluruhan</span>
                                        </label>

                                        <!-- Preview Thumbnail Foto Keseluruhan jika ada -->
                                        <div id="thumb-wrap-global" style="display: none; align-items: center; gap: 4px;">
                                            <img src="" id="thumb-img-global" class="photo-thumb-img btn-view-photo-direct" alt="Foto Keseluruhan" title="Klik untuk lihat foto keseluruhan">
                                            <button type="button" class="btn-clear-photo" id="btn-clear-global-photo" title="Hapus foto keseluruhan">&times;</button>
                                        </div>

                                        <button type="button" class="btn btn-xs btn-outline btn-primary font-bold" id="btn-modal-select-all" style="height: 36px; padding: 0 10px; font-size: 11.5px; border-radius: 6px; border-color: #3b82f6; color: #2563eb; background: #eff6ff; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fa fa-check"></i> Pilih Semua
                                        </button>
                                        <button type="button" class="btn btn-xs btn-default font-bold" id="btn-modal-deselect-all" style="height: 36px; padding: 0 10px; font-size: 11.5px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569;">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Komponen Part (Scrollable) -->
                        <div style="max-height: 360px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
                            <table class="table table-hover mb-0" id="table-modal-parts" style="font-size: 12.5px; margin-bottom: 0;">
                                <thead style="position: sticky; top: 0; background: #f8fafc; z-index: 2; border-bottom: 2px solid #e2e8f0;">
                                    <tr style="font-size: 11px; text-transform: uppercase; color: #475569; letter-spacing: 0.3px;">
                                        <th style="width: 40px;" class="text-center">Pilih</th>
                                        <th style="width: 130px;">Part Number</th>
                                        <th>Nama Part</th>
                                        <th class="text-center" style="width: 85px;">Rasio BOM</th>
                                        <th class="text-center" style="width: 75px;">Qty Part</th>
                                        <th style="width: 155px;">Jenis NG</th>
                                        <th class="text-center" style="width: 135px;">Bukti Foto</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-parts-tbody">
                                    <!-- Populated dynamically via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e5e7eb; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span id="modal-summary-text" class="font-bold text-navy" style="font-size: 12.5px;">
                                <i class="fa fa-info-circle text-info mr-1"></i> <span id="modal-selected-count">0</span> part dipilih (<span id="modal-selected-total-qty">0</span> Pcs)
                            </span>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" class="btn btn-default btn-sm font-bold" data-dismiss="modal" style="height: 34px; border-radius: 4px; font-size: 12px;">
                                Tutup
                            </button>
                            <button type="button" class="btn btn-primary btn-sm font-bold" id="btn-modal-apply" style="height: 34px; border-radius: 4px; font-size: 12px; background: #0f766e; border-color: #0f766e; padding: 0 16px;">
                                <i class="fa fa-check mr-1"></i> Terapkan Pilihan (<span id="modal-apply-btn-count">0</span>)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="btn-clean-primary" id="btn-add-draft">
                <i class="fa fa-plus"></i> Tambah Part Terpilih ke Draft
            </button>
        </div>
    </form>
</div>

<!-- ========================================================================= -->
<!-- 3. DRAFT KOMPONEN TIKET                                                   -->
<!-- ========================================================================= -->
<div class="clean-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div class="clean-section-header" style="margin-bottom: 0;">
            DRAFT KOMPONEN TIKET ({{ $draftItems->count() }} ITEM)
        </div>
        @if($draftItems->isNotEmpty())
            <form action="{{ route('production.draft.clear') }}" method="POST" id="form-clear-draft" style="margin: 0;">
                @csrf
                <button type="button" class="btn btn-xs btn-link text-danger font-bold" id="btn-clear-draft" style="font-size: 11.5px; text-decoration: none; padding: 0;">
                    <i class="fa fa-trash-o"></i> Kosongkan Draft
                </button>
            </form>
        @endif
    </div>

    <!-- Tabel Draft Komponen -->
    <div class="table-responsive">
        <table class="clean-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 45px;">No</th>
                    <th style="width: 100px;">Model</th>
                    <th style="width: 140px;">Part Number</th>
                    <th>Nama Part</th>
                    <th class="text-center" style="width: 65px;">Qty</th>
                    <th class="text-center" style="width: 60px;">UOM</th>
                    <th style="width: 130px;">Jenis NG</th>
                    <th>Uraian Kerusakan</th>
                    <th class="text-center" style="width: 75px;">Bukti Foto</th>
                    <th class="text-center" style="width: 60px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($draftItems as $index => $item)
                    <tr>
                        <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                        <td>{{ $item->model }}</td>
                        <td class="font-bold">{{ $item->part_number }}</td>
                        <td>{{ $item->part_name }}</td>
                        <td class="text-center font-bold">{{ $item->quantity }}</td>
                        <td class="text-center text-muted">{{ $item->uom ?? 'Pcs' }}</td>
                        <td>{{ $item->jenis_ng ?? '-' }}</td>
                        <td style="color: #475569;">{{ $item->description ?: '-' }}</td>
                        <td class="text-center" style="padding: 4px;">
                            @if($item->photo_path)
                                <a href="javascript:void(0)" class="btn-view-photo" data-photo="{{ asset('storage/' . $item->photo_path) }}" data-part="{{ $item->part_number }} &mdash; {{ $item->part_name }}" title="Klik untuk lihat foto">
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto" style="max-width: 48px; max-height: 36px; object-fit: cover; border-radius: 3px; border: 1px solid #d1d5db;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('production.draft.remove', $item->id) }}" method="POST" style="display:inline;" class="form-delete-draft">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-xs btn-link text-danger btn-delete-draft" data-part="{{ $item->part_number }}" title="Hapus part" style="padding: 0;">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            Draft tiket masih kosong. Pilih komponen pada bagian <strong>Input Komponen Part</strong> di atas lalu klik <em>Tambah Part Terpilih ke Draft</em>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($draftItems->isNotEmpty())
                <tfoot style="background: #f8fafc; font-weight: 600;">
                    <tr>
                        <td colspan="4" class="text-right" style="color: #475569; font-size: 12px;">Total:</td>
                        <td class="text-center font-bold" style="font-size: 13px;">{{ $draftItems->sum('quantity') }}</td>
                        <td class="text-center text-muted">Pcs</td>
                        <td colspan="4" class="text-muted" style="font-size: 12px; font-weight: normal;">
                            {{ $draftItems->count() }} komponen part siap disubmit.
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    @if($draftItems->isNotEmpty())
        <form action="{{ route('production.submit') }}" method="POST" class="mt-4" id="form-submit-ticket">
            @csrf
            <input type="hidden" name="process_class" value="{{ $selectedClass }}">
            <div class="mb-3">
                <label class="clean-label">Isi / Uraian Catatan (Remarks Operator Opsional)</label>
                <textarea name="remarks" class="clean-textarea" rows="2" placeholder="Tuliskan catatan tambahan untuk tim Pulling jika ada..."></textarea>
            </div>
            <div class="row align-items-center">
                <div class="col-md-7 col-sm-12 mb-2">
                    <small class="text-muted">
                        Tiket akan langsung dikirim ke proses <strong>Pulling Validation</strong>.
                    </small>
                </div>
                <div class="col-md-5 col-sm-12 text-right">
                    <button type="submit" class="btn-clean-submit" id="btn-submit-ticket">
                        <i class="fa fa-check"></i> Submit E-Ticket ke Pulling
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>



<!-- ========================================================================= -->
<!-- MODAL POPUP BUKTI FOTO                                                    -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalPhotoPreview" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px; margin: 1.75rem auto;">
        <div class="modal-content" style="border-radius: 6px; border: 1px solid #e5e7eb; box-shadow: 0 10px 25px rgba(0,0,0,0.15); overflow: hidden;">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e5e7eb; padding: 12px 18px; display: flex; align-items: center; justify-content: space-between;">
                <h5 class="modal-title font-bold text-navy" style="font-size: 13px; margin: 0; color: #1e293b;">
                    <i class="fa fa-image mr-1"></i> <span id="modalPhotoTitle">Bukti Foto Part</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 20px; font-weight: 300; opacity: 0.6; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center" style="background: #0f172a; padding: 15px;">
                <img id="modalPhotoImage" src="" alt="Bukti Foto" style="max-height: 330px; max-width: 100%; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.4); object-fit: contain;">
            </div>
            <div class="modal-footer" style="background: #ffffff; border-top: 1px solid #e5e7eb; padding: 10px 18px; display: flex; justify-content: flex-start;">
                <button type="button" class="btn btn-default btn-sm font-bold" data-dismiss="modal" style="height: 30px; border-radius: 4px; font-size: 11.5px;">
                    <i class="fa fa-arrow-left"></i> Kembali
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const masterParts = @json($parts);
    const masterNgTypes = @json($ngTypes);
    const $form = $('#form-add-part');
    const $selectLine = $('#select-line');
    const $selectShift = $('#select-shift');
    const $selectClass = $('#select-class');
    const $selectModel = $('#select-model');
    const $hiddenSelectedPartsJson = $('#hidden-selected-parts-json');
    const $btnOpenPartModal = $('#btn-open-part-modal');
    const $modalSelectParts = $('#modalSelectParts');
    const $modalPartsTbody = $('#modal-parts-tbody');
    const $modalQtyFg = $('#modal-qty-fg');
    const $modalSearchPart = $('#modal-search-part');
    const $selectedPartsSummary = $('#selected-parts-summary');
    const $selectedPartsCountBadge = $('#selected-parts-count-badge');
    const $selectedBadgeIndicator = $('#selected-badge-indicator');

    // State for selected parts: map of part_number => { part_id, part_number, part_name, quantity, bom_qty, jenis_ng }
    let selectedPartsMap = {};

    function bindSelect2($el, extraOpts) {
        if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
        }
        const opts = $.extend({
            width: '100%'
        }, extraOpts || {});
        $el.select2(opts);
    }

    bindSelect2($selectLine, { placeholder: '-- Pilih Line --' });
    bindSelect2($selectShift, { minimumResultsForSearch: Infinity });
    bindSelect2($selectClass, { placeholder: '-- Pilih Klasifikasi NG --', minimumResultsForSearch: Infinity });
    bindSelect2($selectModel, { placeholder: '-- Pilih Model --' });

    // Populate Models helper
    function populateModels(lineVal) {
        const curModel = $selectModel.val();
        $selectModel.empty().append(new Option('-- Pilih Model --', ''));

        const models = [];
        const seen = new Set();
        masterParts.forEach(function(p) {
            if (!lineVal || (p.line && p.line.toString().trim() === lineVal.toString().trim())) {
                if (p.model) {
                    const m = p.model.toString().trim();
                    if (!seen.has(m)) {
                        seen.add(m);
                        models.push(m);
                    }
                }
            }
        });
        models.sort();
        models.forEach(function(m) {
            $selectModel.append(new Option(m, m));
        });

        if (curModel && models.includes(curModel)) {
            $selectModel.val(curModel);
        }
        $selectModel.trigger('change.select2');
    }

    // Line Changed
    $selectLine.on('change', function() {
        const lineVal = $(this).val();
        populateModels(lineVal);
        // Reset parts selection if model changed
        resetSelectedParts();
    });

    // Model Changed
    $selectModel.on('change', function() {
        const modelVal = $(this).val();
        const lineVal = $selectLine.val();

        // If line is empty, auto-select line from this model
        if (!lineVal && modelVal) {
            const matchedPart = masterParts.find(p => p.model && p.model.toString().trim() === modelVal.toString().trim());
            if (matchedPart && matchedPart.line) {
                $selectLine.val(matchedPart.line).trigger('change');
            }
        }

        // Reset parts selection when model changes
        resetSelectedParts();
    });

    let currentRenderedModel = null;
    let currentRenderedLine = null;
    let hasGlobalPhoto = false;

    function resetSelectedParts() {
        selectedPartsMap = {};
        currentRenderedModel = null;
        currentRenderedLine = null;
        $('#input-global-photo').val('');
        hasGlobalPhoto = false;
        $('#thumb-img-global').attr('src', '');
        $('#thumb-wrap-global').hide();
        $('#label-global-photo').show();
        updateMainFormSelectionDisplay();
    }

    function updateMainFormSelectionDisplay() {
        const partsArray = Object.values(selectedPartsMap);
        const count = partsArray.length;
        const totalQty = partsArray.reduce((sum, item) => sum + parseInt(item.quantity || 0, 10), 0);
        let photoCount = 0;
        let ngCount = 0;
        partsArray.forEach(function(item) {
            const $file = $(`#part-photo-${item.part_id}`);
            if (($file.length && $file[0].files && $file[0].files.length) || hasGlobalPhoto) {
                photoCount++;
            }
            if (item.jenis_ng && item.jenis_ng.trim() !== '') {
                ngCount++;
            }
        });

        if (count === 0) {
            $selectedPartsSummary.html('<i class="fa fa-cubes text-muted mr-1"></i> -- Klik untuk Pilih Part & Bukti Foto --').css('color', '#64748b');
            $selectedPartsCountBadge.text('0 part').css({ 'background': '#f1f5f9', 'color': '#475569', 'border-color': '#cbd5e1' });
            $selectedBadgeIndicator.text('0 dipilih');
            $btnOpenPartModal.removeClass('has-selection');
            $hiddenSelectedPartsJson.val('');
        } else {
            let photoBadge = '';
            if (hasGlobalPhoto) {
                photoBadge = `<span class="badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px;"><i class="fa fa-check"></i> Foto Keseluruhan</span>`;
            } else {
                photoBadge = photoCount === count 
                    ? `<span class="badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px;"><i class="fa fa-check"></i> ${photoCount}/${count} Foto Lengkap</span>` 
                    : `<span class="badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 11px;"><i class="fa fa-camera"></i> ${photoCount}/${count} Foto</span>`;
            }

            const ngBadge = ngCount === count
                ? `<span class="badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px;"><i class="fa fa-check"></i> ${ngCount}/${count} NG Lengkap</span>`
                : `<span class="badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 11px;"><i class="fa fa-tags"></i> ${ngCount}/${count} NG</span>`;

            $selectedPartsSummary.html(`<b>✓ ${count} Part Terpilih</b> (${totalQty} Pcs) &bull; ${ngBadge} &bull; ${photoBadge}`).css('color', '#0f766e');
            $selectedPartsCountBadge.text(`${count} part`).css({ 'background': '#ccfbf1', 'color': '#0f766e', 'border-color': '#5eead4' });
            $selectedBadgeIndicator.text(`${count} dipilih (${totalQty} pcs)`);
            $btnOpenPartModal.addClass('has-selection');
            $hiddenSelectedPartsJson.val(JSON.stringify(partsArray));
        }
    }

    // Open Part Modal Handler
    $btnOpenPartModal.on('click', function(e) {
        e.preventDefault();
        const selectedModel = $selectModel.val();
        const selectedLine = $selectLine.val();

        if (!selectedModel) {
            Swal.fire({
                title: 'Pilih Model Terlebih Dahulu',
                text: 'Silakan pilih Model / Type pada form di atas sebelum memilih part komponen.',
                icon: 'info',
                confirmButtonColor: '#1e293b',
                confirmButtonText: 'Mengerti'
            }).then(() => {
                $selectModel.select2('open');
            });
            return;
        }

        // Setup modal title and load parts
        $('#modal-model-title').text(selectedModel + (selectedLine ? ' (' + selectedLine + ')' : ''));
        $modalSearchPart.val('');
        $('#modal-clear-search').hide();

        if (selectedModel !== currentRenderedModel || selectedLine !== currentRenderedLine) {
            currentRenderedModel = selectedModel;
            currentRenderedLine = selectedLine;
            renderModalPartsTable(selectedLine, selectedModel);
        }

        $modalSelectParts.modal('show');
    });

    // Render Parts in Modal (Tabel Part dengan Upload Foto per Baris)
    function renderModalPartsTable(lineVal, modelVal) {
        $modalPartsTbody.empty();
        const parts = masterParts.filter(function(p) {
            const matchLine = !lineVal || (p.line && p.line.toString().trim() === lineVal.toString().trim());
            const matchModel = p.model && p.model.toString().trim() === modelVal.toString().trim();
            return matchLine && matchModel;
        });

        if (parts.length === 0) {
            $modalPartsTbody.html('<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada part komponen terdaftar untuk model ini.</td></tr>');
            updateModalSummary();
            return;
        }

        const qtyFg = parseInt($modalQtyFg.val(), 10) || 1;
        const bulkNg = $('#modal-bulk-ng').val() || '';

        parts.forEach(function(p, idx) {
            const pId = p.id;
            const pNum = p.part_number;
            const pName = p.part_name || 'Part';
            const bomQty = parseFloat(p.qty_child) > 0 ? parseFloat(p.qty_child) : 1;
            const isChecked = !!selectedPartsMap[pNum];
            const currentQty = isChecked ? selectedPartsMap[pNum].quantity : Math.round(qtyFg * bomQty);
            const currentNg = isChecked ? (selectedPartsMap[pNum].jenis_ng || bulkNg) : bulkNg;

            const ngOptionsHtml = masterNgTypes.map(ngt => 
                `<option value="${ngt.name}" ${currentNg === ngt.name ? 'selected' : ''}>${ngt.name}</option>`
            ).join('');

            const row = `
                <tr class="part-item-row ${isChecked ? 'is-selected' : ''}" data-part-number="${pNum}" data-part-id="${pId}">
                    <td class="text-center align-middle" style="padding: 6px 10px;">
                        <input type="checkbox" class="cb-part-item" data-part-id="${pId}" data-part-number="${pNum}" data-part-name="${pName}" data-bom-qty="${bomQty}" ${isChecked ? 'checked' : ''} style="cursor: pointer; width: 16px; height: 16px;">
                    </td>
                    <td class="align-middle font-bold text-navy" style="font-size: 12px; padding: 6px 10px;">
                        ${pNum}
                    </td>
                    <td class="align-middle" style="font-size: 12px; padding: 6px 10px;">
                        ${pName}
                    </td>
                    <td class="text-center align-middle" style="padding: 6px 10px;">
                        <span class="badge" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 10.5px;">BOM: x${bomQty}</span>
                    </td>
                    <td class="text-center align-middle" style="padding: 6px 10px;">
                        <input type="number" class="form-control text-center font-bold input-part-item-qty" min="1" value="${currentQty}" data-bom-qty="${bomQty}" ${isChecked ? '' : 'disabled'} style="height: 30px; font-size: 12px; border-radius: 4px; padding: 2px 6px; border: 1px solid #cbd5e1; background: ${isChecked ? '#fff' : '#f8fafc'}; width: 65px; margin: 0 auto;">
                    </td>
                    <td class="align-middle" style="padding: 6px 10px;">
                        <select class="form-control select-part-ng" data-part-id="${pId}" data-part-number="${pNum}" ${isChecked ? '' : 'disabled'}>
                            <option value="" disabled ${!currentNg ? 'selected' : ''}>-- Pilih NG --</option>
                            ${ngOptionsHtml}
                        </select>
                    </td>
                    <td class="text-center align-middle" style="padding: 6px 10px;">
                        <input type="file" 
                               id="part-photo-${pId}" 
                               name="part_photos[${pId}]" 
                               accept="image/*" 
                               capture="environment" 
                               class="input-part-photo" 
                               data-part-id="${pId}" 
                               data-part-number="${pNum}" 
                               style="display: none;" 
                               ${isChecked ? '' : 'disabled'}>
                        <div class="part-photo-box" id="photo-box-${pId}">
                            <label for="part-photo-${pId}" class="btn-upload-photo ${isChecked ? '' : 'disabled'}" id="label-photo-${pId}" title="Upload bukti foto fisik reject untuk part ${pNum}">
                                <i class="fa fa-camera mr-1"></i> <span class="photo-btn-text">Pilih Foto</span>
                            </label>
                            <div class="photo-thumb-wrap" id="thumb-wrap-${pId}" style="display: none;">
                                <img src="" class="photo-thumb-img btn-view-photo-direct" id="thumb-img-${pId}" alt="Bukti Foto" title="Klik untuk lihat foto">
                                <button type="button" class="btn-clear-photo" data-part-id="${pId}" title="Hapus foto">&times;</button>
                            </div>
                        </div>
                    </td>
                </tr>
            `;
            $modalPartsTbody.append(row);
        });

        updateModalSummary();
        updateRowPhotoPlaceholders();
    }

    // Modal Qty FG changed -> recalculate BOM for all parts
    $modalQtyFg.on('input change', function() {
        const qtyFg = parseInt($(this).val(), 10) || 1;
        $('#table-modal-parts tbody tr').each(function() {
            const $tr = $(this);
            const $qtyInput = $tr.find('.input-part-item-qty');
            const bomQty = parseFloat($qtyInput.data('bom-qty')) || 1;
            const newQty = Math.max(1, Math.round(qtyFg * bomQty));
            $qtyInput.val(newQty);

            const $cb = $tr.find('.cb-part-item');
            if ($cb.is(':checked')) {
                const pNum = $cb.data('part-number');
                if (selectedPartsMap[pNum]) {
                    selectedPartsMap[pNum].quantity = newQty;
                }
            }
        });
        updateModalSummary();
    });

    // Bulk Jenis NG Selector changed in Modal Toolbar
    $('#modal-bulk-ng').on('change', function() {
        const bulkNg = $(this).val();
        if (!bulkNg) return;

        $('#table-modal-parts tbody tr').each(function() {
            const $tr = $(this);
            const $cb = $tr.find('.cb-part-item');
            const $ngSelect = $tr.find('.select-part-ng');
            const pNum = $cb.data('part-number');

            if ($cb.is(':checked')) {
                $ngSelect.val(bulkNg);
                if (selectedPartsMap[pNum]) {
                    selectedPartsMap[pNum].jenis_ng = bulkNg;
                }
            }
        });
        updateModalSummary();
    });

    // Checkbox toggled
    $(document).on('change', '.cb-part-item', function() {
        const $cb = $(this);
        const $tr = $cb.closest('tr');
        const $qtyInput = $tr.find('.input-part-item-qty');
        const $ngSelect = $tr.find('.select-part-ng');
        const $photoInput = $tr.find('.input-part-photo');
        const $photoLabel = $tr.find('.btn-upload-photo');
        const pNum = $cb.data('part-number');
        const pId = $cb.data('part-id');
        const pName = $cb.data('part-name');
        const bomQty = parseFloat($cb.data('bom-qty')) || 1;
        const qty = parseInt($qtyInput.val(), 10) || 1;

        if ($cb.is(':checked')) {
            $tr.addClass('is-selected');
            $qtyInput.prop('disabled', false).css('background', '#ffffff');
            $ngSelect.prop('disabled', false).css('background', '#ffffff');
            $photoInput.prop('disabled', false);
            $photoLabel.removeClass('disabled');

            // Auto-fill from bulk NG if currently empty
            const bulkNg = $('#modal-bulk-ng').val();
            if (bulkNg && !$ngSelect.val()) {
                $ngSelect.val(bulkNg);
            }

            selectedPartsMap[pNum] = {
                part_id: pId,
                part_number: pNum,
                part_name: pName,
                quantity: qty,
                bom_qty: bomQty,
                jenis_ng: $ngSelect.val() || ''
            };
        } else {
            $tr.removeClass('is-selected');
            $qtyInput.prop('disabled', true).css('background', '#f8fafc');
            $ngSelect.prop('disabled', true).css('background', '#f8fafc');
            $photoInput.prop('disabled', true);
            $photoLabel.addClass('disabled');
            delete selectedPartsMap[pNum];
        }
        updateModalSummary();
    });

    // Individual Jenis NG Changed
    $(document).on('change', '.select-part-ng', function() {
        const $sel = $(this);
        const pNum = $sel.data('part-number');
        const ngVal = $sel.val();

        if (selectedPartsMap[pNum]) {
            selectedPartsMap[pNum].jenis_ng = ngVal;
        }
        updateModalSummary();
    });

    // Quantity changed on individual part
    $(document).on('input change', '.input-part-item-qty', function() {
        const $qtyInput = $(this);
        const $tr = $qtyInput.closest('tr');
        const $cb = $tr.find('.cb-part-item');
        const pNum = $cb.data('part-number');
        const qty = parseInt($qtyInput.val(), 10) || 1;

        if ($cb.is(':checked') && selectedPartsMap[pNum]) {
            selectedPartsMap[pNum].quantity = qty;
        }
        updateModalSummary();
    });

    // Select All (Pilih Semua dengan aturan BOM, Jenis NG & Aktifkan Upload Foto)
    $('#btn-modal-select-all').on('click', function() {
        const qtyFg = parseInt($modalQtyFg.val(), 10) || 1;
        const bulkNg = $('#modal-bulk-ng').val() || '';

        $('#table-modal-parts tbody tr:visible').each(function() {
            const $tr = $(this);
            const $cb = $tr.find('.cb-part-item');
            const $qtyInput = $tr.find('.input-part-item-qty');
            const $ngSelect = $tr.find('.select-part-ng');
            const $photoInput = $tr.find('.input-part-photo');
            const $photoLabel = $tr.find('.btn-upload-photo');
            const pNum = $cb.data('part-number');
            const pId = $cb.data('part-id');
            const pName = $cb.data('part-name');
            const bomQty = parseFloat($cb.data('bom-qty')) || 1;
            const newQty = Math.max(1, Math.round(qtyFg * bomQty));

            $cb.prop('checked', true);
            $tr.addClass('is-selected');
            $qtyInput.val(newQty).prop('disabled', false).css('background', '#ffffff');
            $ngSelect.prop('disabled', false).css('background', '#ffffff');

            if (bulkNg && !$ngSelect.val()) {
                $ngSelect.val(bulkNg);
            }

            $photoInput.prop('disabled', false);
            $photoLabel.removeClass('disabled');

            selectedPartsMap[pNum] = {
                part_id: pId,
                part_number: pNum,
                part_name: pName,
                quantity: newQty,
                bom_qty: bomQty,
                jenis_ng: $ngSelect.val() || ''
            };
        });
        updateModalSummary();
    });

    // Deselect All (Batal Semua)
    $('#btn-modal-deselect-all').on('click', function() {
        $('#table-modal-parts tbody tr').each(function() {
            const $tr = $(this);
            const $cb = $tr.find('.cb-part-item');
            const $qtyInput = $tr.find('.input-part-item-qty');
            const $ngSelect = $tr.find('.select-part-ng');
            const $photoInput = $tr.find('.input-part-photo');
            const $photoLabel = $tr.find('.btn-upload-photo');
            const pNum = $cb.data('part-number');

            $cb.prop('checked', false);
            $tr.removeClass('is-selected');
            $qtyInput.prop('disabled', true).css('background', '#f8fafc');
            $ngSelect.prop('disabled', true).css('background', '#f8fafc');
            $photoInput.prop('disabled', true);
            $photoLabel.addClass('disabled');
            delete selectedPartsMap[pNum];
        });
        updateModalSummary();
    });

    // File selected in modal row
    $(document).on('change', '.input-part-photo', function() {
        const file = this.files[0];
        const pId = $(this).data('part-id');
        const pNum = $(this).data('part-number');
        const $label = $(`#label-photo-${pId}`);
        const $thumbWrap = $(`#thumb-wrap-${pId}`);
        const $thumbImg = $(`#thumb-img-${pId}`);

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $thumbImg.attr('src', e.target.result).data('full-img', e.target.result).data('part-info', pNum);
                $label.hide();
                $thumbWrap.css('display', 'inline-flex');
                updateModalSummary();
            };
            reader.readAsDataURL(file);
        } else {
            $thumbImg.attr('src', '');
            $thumbWrap.hide();
            $label.show().removeClass('has-file');
            updateModalSummary();
        }
    });

    // Clear photo in modal row
    $(document).on('click', '.btn-clear-photo', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const pId = $(this).data('part-id');
        const $fileInput = $(`#part-photo-${pId}`);
        $fileInput.val('');
        $(`#thumb-img-${pId}`).attr('src', '');
        $(`#thumb-wrap-${pId}`).hide();
        $(`#label-photo-${pId}`).show();
        updateModalSummary();
    });

    // Preview photo on clicking thumbnail
    $(document).on('click', '.btn-view-photo-direct', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const imgSrc = $(this).attr('src');
        const partInfo = $(this).data('part-info') || 'Part Komponen';
        $('#modalPhotoTitle').html('Bukti Foto Reject: ' + partInfo);
        $('#modalPhotoImage').attr('src', imgSrc);
        $('#modalPhotoPreview').modal('show');
    });

    // Search filter in modal with live feedback & clear button
    $modalSearchPart.on('input keyup', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
        const query = $(this).val().toLowerCase().trim();
        if (query.length > 0) {
            $('#modal-clear-search').show();
        } else {
            $('#modal-clear-search').hide();
        }

        let visibleCount = 0;
        $('#table-modal-parts tbody tr.part-item-row').each(function() {
            const partNum = $(this).data('part-number') ? $(this).data('part-number').toString().toLowerCase() : '';
            const text = $(this).text().toLowerCase();
            if (!query || text.includes(query) || partNum.includes(query)) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        // Toggle empty search message
        $('#modal-no-search-results').remove();
        if (visibleCount === 0 && $('#table-modal-parts tbody tr.part-item-row').length > 0) {
            $('#table-modal-parts tbody').append('<tr id="modal-no-search-results"><td colspan="7" class="text-center text-muted py-3" style="font-size: 12px;"><i class="fa fa-info-circle text-muted mr-1"></i> Tidak ada part yang cocok dengan pencarian "<b>' + $('<div>').text(query).html() + '</b>"</td></tr>');
        }
    });

    $('#modal-clear-search').on('click', function() {
        $modalSearchPart.val('').trigger('input').focus();
    });

    // Global photo (Foto Keseluruhan Model) handler
    $('#input-global-photo').on('change', function() {
        const file = this.files[0];
        if (file) {
            hasGlobalPhoto = true;
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#thumb-img-global').attr('src', e.target.result).data('part-info', 'Bentuk Model Keseluruhan');
                $('#label-global-photo').hide();
                $('#thumb-wrap-global').css('display', 'inline-flex');
                updateModalSummary();
                updateMainFormSelectionDisplay();
                updateRowPhotoPlaceholders();
            };
            reader.readAsDataURL(file);
        } else {
            hasGlobalPhoto = false;
            $('#thumb-img-global').attr('src', '');
            $('#thumb-wrap-global').hide();
            $('#label-global-photo').show();
            updateModalSummary();
            updateMainFormSelectionDisplay();
            updateRowPhotoPlaceholders();
        }
    });

    $('#btn-clear-global-photo').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#input-global-photo').val('');
        hasGlobalPhoto = false;
        $('#thumb-img-global').attr('src', '');
        $('#thumb-wrap-global').hide();
        $('#label-global-photo').show();
        updateModalSummary();
        updateMainFormSelectionDisplay();
        updateRowPhotoPlaceholders();
    });

    function updateRowPhotoPlaceholders() {
        $('#table-modal-parts tbody tr').each(function() {
            const $tr = $(this);
            const pId = $tr.data('part-id');
            const $file = $(`#part-photo-${pId}`);
            const hasIndividualPhoto = $file.length && $file[0].files && $file[0].files.length > 0;
            const $btnText = $tr.find('.photo-btn-text');
            const $btnUpload = $tr.find('.btn-upload-photo');

            if (!hasIndividualPhoto) {
                if (hasGlobalPhoto) {
                    $btnText.text('Foto Model');
                    $btnUpload.css({ 'border-color': '#0f766e', 'color': '#0f766e', 'background': '#f0fdfa' });
                } else {
                    $btnText.text('Pilih Foto');
                    $btnUpload.css({ 'border-color': '#94a3b8', 'color': '#475569', 'background': '#f8fafc' });
                }
            }
        });
    }

    // Update summary counters in modal
    function updateModalSummary() {
        const partsArray = Object.values(selectedPartsMap);
        const count = partsArray.length;
        const totalQty = partsArray.reduce((sum, item) => sum + parseInt(item.quantity || 0, 10), 0);
        let photoCount = 0;
        let ngCount = 0;
        partsArray.forEach(function(item) {
            const $file = $(`#part-photo-${item.part_id}`);
            if (($file.length && $file[0].files && $file[0].files.length) || hasGlobalPhoto) {
                photoCount++;
            }
            if (item.jenis_ng && item.jenis_ng.trim() !== '') {
                ngCount++;
            }
        });

        $('#modal-selected-count').text(count);
        $('#modal-selected-total-qty').text(totalQty);
        $('#modal-apply-btn-count').text(count);

        if (count > 0) {
            const ngStatus = ngCount === count
                ? `<span class="text-navy font-bold"><i class="fa fa-check-circle text-navy mr-1"></i>${ngCount}/${count} NG siap</span>`
                : `<span class="text-warning font-bold"><i class="fa fa-exclamation-circle mr-1"></i>${ngCount}/${count} NG</span>`;
            
            let photoStatus = '';
            if (hasGlobalPhoto) {
                photoStatus = `<span class="text-navy font-bold"><i class="fa fa-check-circle text-navy mr-1"></i>Foto Keseluruhan siap</span>`;
            } else {
                photoStatus = photoCount === count
                    ? `<span class="text-navy font-bold"><i class="fa fa-check-circle text-navy mr-1"></i>${photoCount}/${count} foto siap</span>`
                    : `<span class="text-warning font-bold"><i class="fa fa-camera mr-1"></i>${photoCount}/${count} foto</span>`;
            }

            $('#modal-summary-text').html(
                `<i class="fa fa-info-circle text-info mr-1"></i> <b>${count}</b> part dipilih (<b>${totalQty}</b> Pcs) &bull; ${ngStatus} &bull; ${photoStatus}`
            );
        } else {
            $('#modal-summary-text').html(
                `<i class="fa fa-info-circle text-info mr-1"></i> <span id="modal-selected-count">0</span> part dipilih (<span id="modal-selected-total-qty">0</span> Pcs)`
            );
        }
    }

    // Apply button clicked in modal
    $('#btn-modal-apply').on('click', function() {
        updateMainFormSelectionDisplay();
        $modalSelectParts.modal('hide');
    });

    // Validation before adding part to draft
    $form.on('submit', function(e) {
        const partsArray = Object.values(selectedPartsMap);
        if (partsArray.length === 0) {
            e.preventDefault();
            Swal.fire({
                title: 'Belum Ada Part Dipilih',
                text: 'Silakan klik "Pilih Komponen Part" terlebih dahulu dan pilih minimal 1 part komponen.',
                icon: 'warning',
                confirmButtonColor: '#1e293b',
                confirmButtonText: 'Pilih Part Sekarang'
            }).then(() => {
                $btnOpenPartModal.click();
            });
            return false;
        }

        // Validasi wajib pilih Jenis NG per part yang dipilih
        let missingNgParts = [];
        partsArray.forEach(function(item) {
            if (!item.jenis_ng || item.jenis_ng.trim() === '') {
                missingNgParts.push(item.part_number);
            }
        });

        if (missingNgParts.length > 0) {
            e.preventDefault();
            Swal.fire({
                title: 'Jenis NG Belum Dipilih',
                html: `Mohon tentukan <b>Jenis NG / Kerusakan</b> untuk setiap part terpilih:<br><br><span class="badge badge-warning text-dark px-3 py-2" style="font-size: 12px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">${missingNgParts.slice(0, 3).join(', ')}${missingNgParts.length > 3 ? ' dan part lainnya' : ''}</span>`,
                icon: 'warning',
                confirmButtonColor: '#1e293b',
                confirmButtonText: 'Buka & Pilih Jenis NG'
            }).then(() => {
                $btnOpenPartModal.click();
            });
            return false;
        }

        // Validasi wajib upload foto per part yang dipilih (hanya jika TIDAK ada Foto Keseluruhan)
        if (!hasGlobalPhoto) {
            let missingPhotoParts = [];
            partsArray.forEach(function(item) {
                const pId = item.part_id;
                const $fileInput = $(`#part-photo-${pId}`);
                if (!$fileInput.length || !$fileInput[0].files || !$fileInput[0].files.length) {
                    missingPhotoParts.push(item.part_number);
                }
            });

            if (missingPhotoParts.length > 0) {
                e.preventDefault();
                Swal.fire({
                    title: 'Bukti Foto Belum Lengkap',
                    html: `Mohon upload bukti foto fisik untuk setiap part yang dipilih, atau gunakan tombol <b>Foto Keseluruhan</b> di bagian atas:<br><br><span class="badge badge-warning text-dark px-3 py-2" style="font-size: 12px; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">${missingPhotoParts.slice(0, 3).join(', ')}${missingPhotoParts.length > 3 ? ' dan part lainnya' : ''}</span>`,
                    icon: 'warning',
                    confirmButtonColor: '#1e293b',
                    confirmButtonText: 'Buka & Upload Foto'
                }).then(() => {
                    $btnOpenPartModal.click();
                });
                return false;
            }
        }

        $hiddenSelectedPartsJson.val(JSON.stringify(partsArray));
    });

    // Initialize models based on selected line
    const initialLine = "{{ $selectedLine }}";
    populateModels(initialLine);

    // SweetAlert2 Confirmation for Submit E-Ticket
    $('#form-submit-ticket').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        const itemCount = {{ $draftItems->count() }};
        const totalQty = {{ $draftItems->sum('quantity') }};

        Swal.fire({
            title: 'Konfirmasi Submit E-Ticket',
            html: `Apakah Anda yakin ingin submit E-Ticket ini ke proses <b>Pulling Validation</b>?<br><br>` +
                  `<span class="badge badge-primary px-3 py-2 mr-2" style="font-size: 12px;"><i class="fa fa-cubes"></i> Total: <b>${itemCount} Komponen</b></span>` +
                  `<span class="badge badge-success px-3 py-2" style="font-size: 12px;"><i class="fa fa-calculator"></i> Total Qty: <b>${totalQty} Pcs</b></span>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0f766e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Submit ke Pulling',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                const $btn = $('#btn-submit-ticket');
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');

                Swal.fire({
                    title: 'Memproses E-Ticket...',
                    text: 'Mohon tunggu sebentar, tiket sedang dikirim ke Pulling.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                form.submit();
            }
        });
    });

    // Delete Item from Draft Confirmation (SweetAlert2)
    $(document).on('click', '.btn-delete-draft', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const partNumber = $btn.data('part') || 'item ini';
        const form = $btn.closest('form')[0];

        Swal.fire({
            title: 'Hapus Part dari Draft?',
            text: `Part ${partNumber} akan dihapus dari daftar draft komponen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $btn.prop('disabled', true);
                form.submit();
            }
        });
    });

    // Clear All Draft Confirmation (SweetAlert2)
    $('#btn-clear-draft').on('click', function(e) {
        e.preventDefault();
        const form = $('#form-clear-draft')[0];

        Swal.fire({
            title: 'Kosongkan Seluruh Draft?',
            text: 'Semua komponen yang ada di draft akan dihapus dan inputan dapat diedit kembali.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kosongkan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });



    // Modal Photo Preview Handler
    $(document).on('click', '.btn-view-photo', function(e) {
        e.preventDefault();
        const photoUrl = $(this).data('photo');
        const partInfo = $(this).data('part');
        $('#modalPhotoTitle').html('Bukti Foto: ' + partInfo);
        $('#modalPhotoImage').attr('src', photoUrl);
        $('#modalPhotoPreview').modal('show');
    });
});
</script>
@endpush
