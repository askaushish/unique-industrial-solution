@extends('adminlte::page')

@section('title', 'UIS Administration')

@section('content_header')
<h1>@yield('page_title', 'Dashboard')</h1>
@stop

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@yield('page_content')
@stop

@section('css')
<style>
    .dropzone-box {
        border: 2px dashed #adb5bd;
        border-radius: 12px;
        padding: 24px;
        background: #f8f9fa;
        text-align: center;
        cursor: pointer;
    }

    .dropzone-box.dragover {
        border-color: #0d6efd;
        background: #eef5ff;
    }

    .preview-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .preview-item {
        width: 110px;
        height: 110px;
        border: 1px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        background: white;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .content-wrapper .content {
        padding-top: 1rem;
    }

    .card {
        border-radius: 10px;
    }

    .card-body {
        padding: 1.5rem;
    }

    .input-group-text {
        min-width: 44px;
        justify-content: center;
    }

    .form-control {
        height: calc(2.5rem + 2px);
    }

    .btn {
        border-radius: 8px;
    }

    @media (min-width: 992px) {
        .content-wrapper .content .container-fluid {
            max-width: 1400px;
        }
    }
</style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadArea = document.querySelector('[data-dropzone]');
        if (!uploadArea) return;

        const input = document.querySelector('[data-dropzone-input]');
        const preview = document.querySelector('[data-dropzone-preview]');

        function renderFiles(files) {
            if (!preview) return;
            preview.innerHTML = '';
            [...files].forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const box = document.createElement('div');
                    box.className = 'preview-item';
                    box.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
                    preview.appendChild(box);
                };
                reader.readAsDataURL(file);
            });
        }

        uploadArea.addEventListener('click', () => input.click());
        uploadArea.addEventListener('dragover', e => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        uploadArea.addEventListener('drop', e => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            input.files = e.dataTransfer.files;
            renderFiles(input.files);
        });
        input.addEventListener('change', () => renderFiles(input.files));
    });
</script>
@stop