@extends('layouts.app-master')

@section('title', 'User Management')
@section('header_title', 'Manajemen Pengguna & Akun')
@section('breadcrumb')
    <li class="breadcrumb-item active"><strong>User Management</strong></li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Daftar Pengguna Sistem (Total: {{ $users->total() }})</h5>
                <div class="ibox-tools">
                    <button class="btn btn-xs btn-primary font-bold" data-toggle="modal" data-target="#addUserModal">
                        <i class="fa fa-user-plus"></i> Tambah Pengguna Baru
                    </button>
                </div>
            </div>
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="bg-light">
                                <th>NPK</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Login Terakhir</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $u)
                            <tr>
                                <td><strong>{{ $u->npk }}</strong></td>
                                <td>{{ $u->username }}</td>
                                <td>{{ $u->full_name }}</td>
                                <td><span class="badge badge-primary text-uppercase">{{ $u->role }}</span></td>
                                <td>
                                    <span class="badge badge-{{ $u->is_active ? 'success' : 'danger' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>{{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : '-' }}</td>
                                <td class="text-right">
                                    <form action="{{ route('members.toggle', $u->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-{{ $u->is_active ? 'warning' : 'success' }}">
                                            <i class="fa fa-power-off"></i> {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center m-t-md">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-bold">Tambah Akun Pengguna</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-bold">NPK</label>
                        <input type="text" name="npk" class="form-control" placeholder="Contoh: 12345" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: BUDI" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Role Akses</label>
                        <select name="role" class="form-control" required>
                            <option value="operator">Operator Produksi</option>
                            <option value="pulling">Pulling</option>
                            <option value="leader">Leader</option>
                            <option value="maris">Admin MARIS</option>
                            <option value="viewer">Viewer (Read-only)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password minimal 4 karakter" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-bold">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection