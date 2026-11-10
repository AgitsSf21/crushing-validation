@extends('layouts.app-master')

@section('title', 'Master Part')
@section('header_title', 'Master Data Komponen (BOM)')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Master Part</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Data Komponen Part (Total: {{ $parts->total() }})</h5>
                <div class="ibox-tools">
                    @if(auth()->user()->isAboveMember())
                    <button class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#addPartModal">
                        <i class="fa fa-plus"></i> Tambah Part Baru
                    </button>
                    @else
                    <span class="badge badge-default font-bold" style="font-size: 11px; opacity: 0.8;"><i class="fa fa-eye"></i> Mode Lihat Saja</span>
                    @endif
                </div>
            </div>
            <div class="ibox-content">
                <form action="{{ route('master_parts.index') }}" method="GET" class="form-row mb-3">
                    <div class="col-md-3">
                        <select name="line" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">Semua Line</option>
                            @foreach($lines as $l)
                                <option value="{{ $l }}" {{ request('line') == $l ? 'selected' : '' }}>Line {{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari Part Number, Model, atau Nama Part...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary block full-width"><i class="fa fa-search"></i> Cari</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="bg-light">
                                <th>Line</th>
                                <th>Model</th>
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th class="text-center">Qty Child</th>
                                <th class="text-right">Harga Satuan (Rp)</th>
                                <th>Return Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parts as $p)
                            <tr>
                                <td>Line {{ $p->line }}</td>
                                <td><strong>{{ $p->model }}</strong></td>
                                <td><span class="badge badge-light font-bold text-navy" style="font-size: 13px;">{{ $p->part_number }}</span></td>
                                <td>{{ $p->part_name }}</td>
                                <td class="text-center">{{ (float)$p->qty_child }}</td>
                                <td class="text-right font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                                <td>{{ $p->return_location ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data part.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center m-t-md">
                    {{ $parts->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Part -->
<div class="modal fade" id="addPartModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('master_parts.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-bold">Tambah Part Master</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-bold">Line</label>
                        <input type="text" name="line" class="form-control" placeholder="Contoh: LINE 1" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Model</label>
                        <input type="text" name="model" class="form-control" placeholder="Contoh: D30D" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Part Number</label>
                        <input type="text" name="part_number" class="form-control" placeholder="Contoh: 11-0G33ESY" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Nama Part</label>
                        <input type="text" name="part_name" class="form-control" placeholder="Nama komponen" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-bold">Qty Child</label>
                            <input type="number" name="qty_child" class="form-control" step="0.001" value="1" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-bold">Harga Satuan (Rp)</label>
                            <input type="number" name="price" class="form-control" step="0.01" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-bold">Simpan Part</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection