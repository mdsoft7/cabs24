@extends('layouts.app')

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">User Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-0 mt-3">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">User List</h5>
                        <div class="flex-shrink-0">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-success add-btn">
                                <i class="ri-add-line align-bottom me-1"></i> Add User
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="userTable">
                            <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Roles</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                @foreach($users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-soft-primary text-primary rounded-circle">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-2 name">{{ $user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="email">{{ $user->email }}</td>
                                    <td class="roles">
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-soft-info text-info">{{ $role->name }}</span>
                                        @endforeach
                                    </td>
                                    <td class="status">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                                data-id="{{ $user->id }}" {{ $user->status ? 'checked' : '' }}
                                                {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                                            <label class="form-check-label">{{ $user->status ? 'Active' : 'Inactive' }}</label>
                                        </div>
                                    </td>
                                    <td>
                                        <ul class="list-inline hstack gap-2 mb-0">
                                            <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Edit">
                                                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-primary d-inline-block">
                                                    <i class="ri-pencil-fill fs-16"></i>
                                                </a>
                                            </li>
                                            <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Remove">
                                                @if(auth()->id() !== $user->id)
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger d-inline-block border-0 bg-transparent p-0">
                                                        <i class="ri-delete-bin-5-fill fs-16"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const userId = this.dataset.id;
                const statusLabel = this.nextElementSibling;
                
                fetch(`/admin/users/${userId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        statusLabel.textContent = data.status ? 'Active' : 'Inactive';
                        // Show success alert (optional)
                    } else {
                        // Revert toggle if error
                        this.checked = !this.checked;
                        alert(data.message || 'Error updating status');
                    }
                })
                .catch(error => {
                    this.checked = !this.checked;
                    console.error('Error:', error);
                });
            });
        });
    </script>
    @endpush
@endsection