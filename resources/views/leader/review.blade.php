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
        padding: 7px 10px !important;
        vertical-align: middle !important;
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
                <h5>Daftar Part pada Tiket (Leader dapat memeriksa bukti fisik, mengubah Quantity, atau menghapus item)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center" style="vertical-align: middle; min-width: 130px;">Part Number</th>
                                <th class="text-center" style="vertical-align: middle; min-width: 140px;">Nama Part</th>
                                <th class="text-center" style="vertical-align: middle; width: 95px;">Quantity</th>
                                <th class="text-center" style="vertical-align: middle; width: 165px;">Jenis NG</th>
                                <th class="text-center" style="vertical-align: middle; width: 105px;">Bukti Foto</th>
                                <th class="text-center" style="vertical-align: middle; width: 125px;">Uraian Kerusakan</th>
                                <th class="text-center" style="vertical-align: middle; width: 115px;">Status Validasi</th>
                                <th class="text-center" style="vertical-align: middle; width: 105px;">Aksi Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td class="align-middle" style="white-space: nowrap;"><strong class="text-navy">{{ $item->part_number }}</strong></td>
                                <td class="align-middle" style="font-size: 12px;">{{ $item->part_name }}</td>
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.qty', $item->id) }}" method="POST" style="margin: 0; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle;">
                                        @csrf
                                        <div style="display: inline-flex; flex-direction: row; flex-wrap: nowrap; align-items: center; border: 1px solid #cbd5e1; border-radius: 4px; overflow: hidden; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); height: 26px;">
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="text-center font-bold" style="width: 44px; height: 26px; border: none; outline: none; font-size: 12px; color: #1e293b; padding: 0 4px; line-height: 26px;" required title="Ubah Quantity">
                                            <button type="submit" class="btn btn-xs btn-primary font-bold" style="height: 26px; width: 26px; border-radius: 0; padding: 0; border: none; background: #1ab394; display: inline-flex; align-items: center; justify-content: center;" title="Simpan Quantity">
                                                <i class="fa fa-save"></i>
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
                                        <div style="display: inline-flex; flex-direction: row; flex-wrap: nowrap; align-items: center; border: 1px solid #cbd5e1; border-radius: 4px; overflow: hidden; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); height: 26px;">
                                            <select name="jenis_ng" class="font-bold" style="height: 26px; border: none; outline: none; font-size: 11px; color: #1e293b; padding: 0 4px; width: 105px; background: #fff; cursor: pointer;" required title="Pilih Jenis NG">
                                                <option value="">-- Pilih NG --</option>
                                                @foreach($ngTypes as $ngt)
                                                    <option value="{{ $ngt->name }}" {{ ($item->jenis_ng == $ngt->name) ? 'selected' : '' }}>
                                                        {{ $ngt->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-xs btn-primary font-bold" style="height: 26px; width: 26px; border-radius: 0; padding: 0; border: none; background: #1ab394; display: inline-flex; align-items: center; justify-content: center;" title="Simpan Jenis NG">
                                                <i class="fa fa-save"></i>
                                            </button>
                                        </div>
                                    </form>
                                    @else
                                    <span class="badge badge-warning font-bold" style="font-size: 11px; padding: 4px 8px; border-radius: 3px;">{{ $item->jenis_ng ?? 'Standard' }}</span>
                                    @endif
                                </td>

                                <!-- Kolom 1: Bukti Foto -->
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->photo_path)
                                        <button type="button" class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#leaderPhotoModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Lihat Foto Bukti">
                                            <i class="fa fa-camera"></i> Foto (1)
                                        </button>
                                    @else
                                        <span class="badge badge-secondary" style="font-size: 11px; opacity: 0.7;" title="Belum ada foto">
                                            <i class="fa fa-camera-slash"></i> -
                                        </span>
                                    @endif
                                </td>

                                <!-- Kolom 2: Uraian Kerusakan (Hanya Tombol Saja Tanpa Subtitle Teks) -->
                                <td class="text-center align-middle" style="white-space: nowrap;">
                                    @if($item->description)
                                        <button type="button" class="btn btn-xs btn-info font-bold" data-toggle="modal" data-target="#leaderDescModal-{{ $item->id }}" style="border-radius: 3px; padding: 3px 8px;" title="Lihat Uraian Kerusakan">
                                            <i class="fa fa-file-text-o"></i> Detail Uraian
                                        </button>
                                    @else
                                        <span class="badge badge-secondary" style="font-size: 11px; opacity: 0.7;">-</span>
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
                                    <form action="{{ route('leader.item.delete', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger font-bold" style="border-radius: 3px; padding: 3px 8px;" onclick="return confirm('Hapus part ini dari tiket?')">
                                            <i class="fa fa-trash"></i> Hapus Part
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted" style="font-size: 11px;"><i class="fa fa-lock"></i> Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(auth()->user()->isAboveMember())
                <div class="hr-line-dashed"></div>
                <div class="p-m" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <form action="{{ route('leader.return.pulling', $ticket->ticket_number) }}" method="POST" class="text-left">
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
                            <button type="submit" class="btn btn-primary font-bold" onclick="return confirm('Koreksi selesai? Kembalikan tiket ini ke antrean Pulling untuk divalidasi ulang?')">
                                <i class="fa fa-reply"></i> Kembalikan ke Pulling untuk Validasi Ulang
                            </button>
                        </div>
                    </form>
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
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-bold">
                        <i class="fa fa-camera text-navy"></i> Foto Bukti Fisik: {{ $item->part_number }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <p class="text-muted text-left" style="font-size: 13px; margin-bottom: 12px;">
                        <strong>Part:</strong> {{ $item->part_name }} | <strong>Qty:</strong> {{ $item->quantity }} Pcs | <strong>NG:</strong> {{ $item->jenis_ng ?? 'Standard' }}
                    </p>
                    <div class="p-xs" style="background: #f8fafc; border-radius: 6px;">
                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Bukti Foto" class="img-fluid rounded" style="max-height: 420px; box-shadow: 0 2px 10px rgba(0,0,0,0.15);">
                    </div>
                    @if($item->description)
                    <div class="alert alert-secondary text-left mt-3 mb-0" style="font-size: 12px; background: #f8f9fa;">
                        <strong>Catatan/Uraian:</strong> {{ $item->description }}
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ asset('storage/' . $item->photo_path) }}" target="_blank" class="btn btn-outline btn-primary btn-sm"><i class="fa fa-external-link"></i> Buka Ukuran Penuh</a>
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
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
