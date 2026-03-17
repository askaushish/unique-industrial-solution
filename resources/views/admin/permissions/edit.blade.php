@extends('admin.layouts.app')

@section('page_title', 'Edit Permission')

@section('page_content')
<form action="{{ route('admin.permissions.update', $permission) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="card">
        <div class="card-body">
            @include('admin.permissions.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Update Permission</button>
        </div>
    </div>
</form>
@stop