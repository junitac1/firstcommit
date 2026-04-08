@extends('dashboard.index')

@section('title', 'Dashboard')

@section('content')

<!-- HEADER -->
<div class="mb-4">
    <h4 class="fw-bold">User Management</h4>
    <p class="text-muted mb-0">Manage and organize user accounts</p>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color:#6B5D54; color:#1a1a1a;">
            <i class="fa-solid fa-user-shield me-3 fa-lg"></i>
            <div>
                <small>Total Admins</small>
                <h5 class="mb-0">{{ $users->where('role', 'admin')->count() }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color:#6B5D54; color:#1a1a1a;">
            <i class="fa-solid fa-users me-3 fa-lg"></i>
            <div>
                <small>Total Users</small>
                <h5 class="mb-0">{{ $users->where('role', 'user')->count() }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color:#6B5D54; color:#1a1a1a;">
            <i class="fa-solid fa-user-group me-3 fa-lg"></i>
            <div>
                <small>All Users</small>
                <h5 class="mb-0">{{ $users->count() }}</h5>
            </div>
        </div>
    </div>

</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">

        <thead class="table-light">
            <tr>
                <th>User</th>
                <th>Contact</th>
                <th>Role</th>
                <th width="100">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
            <tr>

                <!-- USER -->
                <td>
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle me-2 d-flex justify-content-center align-items-center"
                             style="width:40px; height:40px; background:#6B5D54;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div>{{ $user->name }}</div>
                            <small class="text-muted">#{{ $user->id }}</small>
                        </div>
                    </div>
                </td>

                <!-- CONTACT -->
                <td>
                    <div>{{ $user->email }}</div>
                    <small class="text-muted">{{ $user->tlp }}</small>
                </td>

                <!-- ROLE -->
                <td>
                    <form action="/users/{{ $user->id }}/role" method="POST">
                        @csrf
                        @method('PUT')

                        <select name="role" class="form-select"
                                onchange="this.form.submit()"
                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </form>
                </td>

                <!-- ACTION -->
                <td class="text-center">
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                onclick="return confirm('Yakin hapus user ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>
</div>

@endsection