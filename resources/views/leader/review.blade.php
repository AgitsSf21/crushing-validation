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
                                    <form action="{{ route('leader.item.qty', $item->id) }}" method="POST" class="form-inline">
                                        @csrf
                                        <div class="input-group">
                                            <input type="number" name="quantity" class="form-control form-control-sm" value="{{ $item->quantity }}" min="1" style="width: 70px;">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-save"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                <td><span class="badge badge-warning">{{ $item->jenis_ng ?? 'Standard' }}</span></td>
                                <td><span class="badge badge-secondary">{{ $item->validation_status }}</span></td>
                                <td class="text-center">
                                    <form action="{{ route('leader.item.delete', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Hapus part ini dari tiket?')">
                                            <i class="fa fa-trash"></i> Hapus Part
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <form action="{{ route('leader.approve', $ticket->ticket_number) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg block full-width font-bold" onclick="return confirm('Leader Approve tiket ini?')">
                        <i class="fa fa-check-circle"></i> Leader Approve & Teruskan ke MARIS
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection