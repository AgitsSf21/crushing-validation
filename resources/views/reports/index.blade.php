@extends('layouts.app-master')

@section('title', 'Laporan SFG Crushing')
@section('header_title', 'Laporan SFG Crushing Validation')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>Laporan</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-file-excel-o text-navy"></i> Export Laporan Transaksi SFG</h5>
            </div>
            <div class="ibox-content">
                <form action="{{ route('reports.export_csv') }}" method="GET">
                    <div class="form-group">
                        <label class="font-bold">Dari Tanggal:</label>
                        <input type="date" name="date_from" value="{{ date('Y-m-01') }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Sampai Tanggal:</label>
                        <input type="date" name="date_to" value="{{ date('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Shift:</label>
                        <select name="shift" class="form-control">
                            <option value="">Semua Shift</option>
                            <option value="A">Shift A</option>
                            <option value="B">Shift B</option>
                            <option value="Non-Shift">Non-Shift</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg block full-width font-bold">
                        <i class="fa fa-download"></i> Unduh File Laporan (.CSV)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection