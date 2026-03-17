@extends('admin.layouts.app')

@section('page_title', 'Permissions')

@section('page_content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Permissions</h3>
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">Add Permission</a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Guard</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $permission)
                <tr>
                    <td>{{ $permission->id }}</td>
                    <td>{{ $permission->name }}</td>
                    <td>{{ $permission->guard_name }}</td>
                    <td class="d-flex">
                        <a href="{{ route('admin.permissions.show', $permission) }}" class="btn btn-info btn-sm me-1">View</a>
                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                        <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this permission?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No permissions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $permissions->links() }}
    </div>
</div>
@stop