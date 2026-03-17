@extends('admin.layouts.app')

@section('title', 'Enquiry Details')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h1 class="h3">Enquiry #{{ $enquiry->id }}</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6>Name</h6>
                            <p><strong>{{ $enquiry->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Company Name</h6>
                            <p><strong>{{ $enquiry->company_name ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Email</h6>
                            <p><strong>{{ $enquiry->email }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Phone</h6>
                            <p><strong>{{ $enquiry->phone ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Product</h6>
                            <p><strong>{{ $enquiry->product_name ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Quantity</h6>
                            <p><strong>{{ $enquiry->quantity ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>City</h6>
                            <p><strong>{{ $enquiry->city ?: '-' }}</strong></   p>
                        </div>
                        <div class="col-md-6">
                            <h6>Use Case</h6>
                            <p><strong>{{ $enquiry->use_case ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Urgency</h6>
                            <p><strong>{{ $enquiry->urgency ?: '-' }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Source</h6>
                            <p><strong>{{ ucfirst($enquiry->source) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Received On</h6>
                            <p><strong>{{ $enquiry->created_at->format('d M Y, h:i A') }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Last Contacted</h6>
                            <p><strong>{{ $enquiry->last_contacted_at ? $enquiry->last_contacted_at->format('d M Y, h:i A') : '-' }}</strong></p>
                        </div>
                        <div class="col-12">
                            <h6>Message</h6>
                            <div class="border rounded p-3 bg-light">
                                {!! nl2br(e($enquiry->message)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Manage Enquiry</h5>

                    <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="new" {{ $enquiry->status == 'new' ? 'selected' : '' }}>New</option>
                                <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                <option value="converted" {{ $enquiry->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                <option value="closed" {{ $enquiry->status == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-control">
                                <option value="high" {{ $enquiry->priority == 'high' ? 'selected' : '' }}>High</option>
                                <option value="medium" {{ $enquiry->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="low" {{ $enquiry->priority == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Follow-up Date</label>
                            <input
                                type="datetime-local"
                                name="follow_up_at"
                                class="form-control"
                                value="{{ $enquiry->follow_up_at ? $enquiry->follow_up_at->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Admin Notes</label>
                            <textarea name="admin_notes" rows="6" class="form-control">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="mark_contacted" class="form-check-input" id="mark_contacted">
                            <label class="form-check-label" for="mark_contacted">Mark as contacted now</label>
                        </div>

                        <button class="btn btn-primary w-100">Update Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection