@extends('layouts.app-master')

@section('title', 'Verifikasi Tiket ' . $ticket->ticket_number)
@section('header_title', 'Verifikasi Fisik Pulling')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pulling.index') }}">Pulling</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Tiket: <strong class="text-navy">{{ $ticket->ticket_number }}</strong> (Line {{ $ticket->line }} / Shift {{ $ticket->shift }})</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="bg-light">
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th class="text-center">Qty Fisik</th>
                                <th>Jenis NG</th>
                                <th>Status Validasi</th>
                                <th class="text-center">Aksi Cek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td><strong>{{ $item->part_number }}</strong></td>
                                <td>{{ $item->part_name }}</td>
                                <td class="text-center font-bold" style="font-size: 15px;">{{ $item->quantity }}</td>
                                <td><span class="badge badge-warning">{{ $item->jenis_ng ?? 'Standard' }}</span></td>
                                <td>
                                    @if($item->validation_status == 'Validated')
                                        <span class="badge badge-success"><i class="fa fa-check"></i> Sesuai</span>
                                    @elseif($item->validation_status == 'Rejected')
                                        <span class="badge badge-danger"><i class="fa fa-times"></i> Ditolak</span>
                                    @else
                                        <span class="badge badge-secondary"><i class="fa fa-clock-o"></i> Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('pulling.item.validate', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="status" value="Validated">
                                        <button type="submit" class="btn btn-xs btn-success" title="Validasi Sesuai"><i class="fa fa-check"></i></button>
                                    </form>
                                    <form action="{{ route('pulling.item.validate', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="btn btn-xs btn-danger" title="Tolak Item"><i class="fa fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Selesai Validasi -->
                <form action="{{ route('pulling.complete', $ticket->ticket_number) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg block full-width font-bold" onclick="return confirm('Apakah seluruh part fisik telah selesai diperiksa?')">
                        <i class="fa fa-check-circle"></i> Selesai Verifikasi Pulling & Approve
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Eskalasi ke Leader & Foto -->
    <div class="col-lg-4">
        <!-- Eskalasi Leader -->
        <div class="ibox float-e-margins">
            <div class="ibox-title bg-danger text-white">
                <h5><i class="fa fa-exclamation-triangle"></i> Butuh Persetujuan Leader?</h5>
            </div>
            <div class="ibox-content">
                <form action="{{ route('pulling.escalate', $ticket->ticket_number) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="font-bold">Alasan Eskalasi ke Leader:</label>
                        <textarea name="need_leader_reason" class="form-control" rows="3" placeholder="Contoh: Jumlah fisik part berbeda dengan sistem, part rusak parah, dsb." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger block full-width font-bold" onclick="return confirm('Eskalasikan tiket ini ke Leader?')">
                        <i class="fa fa-send"></i> Kirim ke Leader Review
                    </button>
                </form>
            </div>
        </div>

        <!-- Unggah Foto Part Fisik -->
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-camera text-navy"></i> Unggah Bukti Foto Fisik</h5>
            </div>
            <div class="ibox-content">
                <form action="{{ route('pulling.photo.upload', $ticket->ticket_number) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="font-bold">Pilih File Foto Part:</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-outline btn-primary block full-width">
                        <i class="fa fa-upload"></i> Upload Foto
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection