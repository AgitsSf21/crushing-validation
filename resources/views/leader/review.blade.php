@extends('layouts.app-master')

@section('title', 'Review Tiket ' . $ticket->ticket_number)
@section('header_title', 'Leader Review & Koreksi Tiket')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leader.index') }}">Leader</a></li>
    <li class="breadcrumb-item active"><strong>{{ $ticket->ticket_number }}</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="alert alert-danger font-bold">
            <i class="fa fa-exclamation-triangle"></i> Alasan Eskalasi Pulling: "{{ $ticket->need_leader_reason }}"
        </div>

        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Part pada Tiket (Leader dapat mengubah Quantity atau menghapus item)</h5>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-light">
                                <th>Part Number</th>
                                <th>Nama Part</th>
                                <th style="width: 150px;">Quantity</th>
                                <th>Jenis NG</th>
                                <th>Status Validasi</th>
                                <th class="text-center">Aksi Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ticket->transactions as $item)
                            <tr>
                                <td><strong>{{ $item->part_number }}</strong></td>
                                <td>{{ $item->part_name }}</td>
                                <td>
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.qty', $item->id) }}" method="POST" class="form-inline">
                                        @csrf
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control form-control-sm" value="{{ $item->quantity }}" min="1" style="width: 70px;">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-save"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                    @else
                                    <strong class="font-bold text-navy" style="font-size: 14px;">{{ $item->quantity }} pcs</strong>
                                    @endif
                                </td>
                                <td><span class="badge badge-warning">{{ $item->jenis_ng ?? 'Standard' }}</span></td>
                                <td><span class="badge badge-secondary">{{ $item->validation_status }}</span></td>
                                <td class="text-center">
                                    @if(auth()->user()->isAboveMember())
                                    <form action="{{ route('leader.item.delete', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Hapus part ini dari tiket?')">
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
                <form action="{{ route('leader.approve', $ticket->ticket_number) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg block full-width font-bold" onclick="return confirm('Leader Approve tiket ini?')">
                        <i class="fa fa-check-circle"></i> Leader Approve &amp; Teruskan ke MARIS
                    </button>
                </form>
                @else
                <div class="alert alert-info font-bold text-center m-t-md" style="background: #e8f4f8; border-color: #bce8f1; color: #31708f;">
                    <i class="fa fa-eye m-r-xs"></i> <strong>Mode Pantau (Read-Only)</strong>: Tindakan koreksi dan approval tiket hanya dapat dieksekusi oleh Leader, Foreman, atau Admin.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection