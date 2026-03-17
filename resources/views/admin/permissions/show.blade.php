@extends('admin.layouts.app')

@section('page_title', 'Permission Details')

@section('page_content')
<div class="card">
    <div class="card-body">
        <p><strong>ID:</strong> {{ $permission->id }}</p>
        <p><strong>Name:</strong> {{ $permission->name }}</p>
        <p><strong>Guard:</strong> {{ $permission->guard_name }}</p>
        <p><strong>Created:</strong> {{ $permission->created_at }}</p>
    </div>
</div>
@stop