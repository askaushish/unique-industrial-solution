@extends('admin.layouts.app')

@section('page_title', 'Create Category')

@section('page_content')
<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-body">
            @include('admin.categories.form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Save Category</button>
        </div>
    </div>
</form>
@stop
