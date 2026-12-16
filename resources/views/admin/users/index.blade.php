@extends('layouts.admin')

@section('title', 'Data User | SINGGAH')

@section('content')
<section class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: var(--primary);">
                Data User
            </h2>
            <p class="text-muted mb-0">
                Daftar akun pengguna yang terdaftar di SINGGAH.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.export-pdf') }}"
            class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Export PDF
            </a>

            <a href="{{ route('admin.users.create') }}" class="btn btn-add-menu">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah User
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Registrasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                                </td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->username }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="badge bg-success">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">User</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                        class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                Akun Aktif
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">
                                    Belum ada user terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</section>
@endsection
