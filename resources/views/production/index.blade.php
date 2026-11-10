@extends('layouts.app-master')

@section('title', 'Production E-Ticket')
@section('header_title', 'Form Pembuatan Tiket Crushing')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Production</strong></li>
@endsection

@section('content')
<div class="row">
    <!-- Form Input Part -->
    <div class="col-lg-5">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-pencil-square-o text-navy"></i> Input Komponen Part</h5>
            </div>
            <div class="ibox-content">
                <form action="{{ route('production.draft.add') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="font-bold">Line Produksi <span class="text-danger">*</span></label>
                        <select name="line" id="select-line" class="form-control select2" required>
                            <option value="">-- Pilih Line --</option>
                            @foreach($lines as $l)
                                <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-bold">Model <span class="text-danger">*</span></label>
                        <select name="model" id="select-model" class="form-control select2" required>
                            <option value="">-- Pilih Line Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-bold">Part Number / Part Name <span class="text-danger">*</span></label>
                        <select name="part_number" id="select-part" class="form-control select2" required>
                            <option value="">-- Pilih Model Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-bold">Shift <span class="text-danger">*</span></label>
                                <select name="shift" class="form-control" required>
                                    <option value="A" {{ old('shift') == 'A' ? 'selected' : '' }}>Shift A</option>
                                    <option value="B" {{ old('shift') == 'B' ? 'selected' : '' }}>Shift B</option>
                                    <option value="Non-Shift" {{ old('shift') == 'Non-Shift' ? 'selected' : '' }}>Non-Shift</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-bold">Quantity (Pcs) <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-bold">Jenis NG / Kerusakan</label>
                        <select name="jenis_ng" class="form-control select2">
                            <option value="">-- Pilih Jenis NG (Opsional) --</option>
                            @foreach($ngTypes as $ngt)
                                <option value="{{ $ngt->name }}">{{ $ngt->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary block full-width font-bold">
                        <i class="fa fa-plus"></i> Tambah Part ke Draft
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Draft Item Table -->
    <div class="col-lg-7">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-shopping-cart text-navy"></i> Draft Komponen Tiket ({{ $draftItems->count() }} Item)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-light">
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th class="text-center">Qty</th>
                                <th>Jenis NG</th>
                                <th>Shift</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($draftItems as $item)
                            <tr>
                                <td><strong>{{ $item->part_number }}</strong></td>
                                <td>{{ $item->part_name }}</td>
                                <td class="text-center font-bold text-navy">{{ $item->quantity }}</td>
                                <td><small class="badge badge-warning">{{ $item->jenis_ng ?? 'Standard' }}</small></td>
                                <td>Shift {{ $item->shift }}</td>
                                <td class="text-center">
                                    <form action="{{ route('production.draft.remove', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Draft tiket masih kosong. Silakan tambahkan part pada form di sebelah kiri.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($draftItems->isNotEmpty())
                <form action="{{ route('production.submit') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="form-group">
                        <label class="font-bold">Catatan / Remarks Operator (Opsional):</label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="Tuliskan catatan tambahan jika ada..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg block full-width font-bold" onclick="return confirm('Apakah Anda yakin ingin submit E-Ticket ini ke proses Pulling?')">
                        <i class="fa fa-check-circle"></i> Submit E-Ticket ke Pulling
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const masterParts = @json($parts);

    $('#select-line').on('change', function() {
        const line = $(this).val();
        const modelSelect = $('#select-model');
        modelSelect.empty().append('<option value="">-- Pilih Model --</option>');
        $('#select-part').empty().append('<option value="">-- Pilih Model Terlebih Dahulu --</option>');

        if (!line) return;

        const models = [...new Set(masterParts.filter(p => p.line === line).map(p => p.model))];
        models.forEach(m => {
            modelSelect.append(`<option value="${m}">${m}</option>`);
        });
        modelSelect.trigger('change');
    });

    $('#select-model').on('change', function() {
        const line = $('#select-line').val();
        const model = $(this).val();
        const partSelect = $('#select-part');
        partSelect.empty().append('<option value="">-- Pilih Part --</option>');

        if (!line || !model) return;

        const parts = masterParts.filter(p => p.line === line && p.model === model);
        parts.forEach(p => {
            partSelect.append(`<option value="${p.part_number}">${p.part_number} — ${p.part_name}</option>`);
        });
        partSelect.trigger('change');
    });
</script>
@endpush