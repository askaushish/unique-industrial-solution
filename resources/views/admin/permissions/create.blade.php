@extends('admin.layouts.app')

@section('page_title', 'Create Permission')

@section('page_content')
<form action="{{ route('admin.permissions.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-body">
            @include('admin.permissions.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Save Permission</button>
        </div>
    </div>
</form>
@stop