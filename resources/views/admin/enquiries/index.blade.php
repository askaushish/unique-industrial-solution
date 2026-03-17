@extends('admin.layouts.app')

@section('title', 'Enquiries')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Customer Enquiries</h1>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body"><strong>Total:</strong> {{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body"><strong>New:</strong> {{ $stats['new'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body"><strong>Contacted:</strong> {{ $stats['contacted'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body"><strong>Converted:</strong> {{ $stats['converted'] }}</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-control">
                        <option value="">All Priority</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="product" class="form-control" placeholder="Product name" value="{{ request('product') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Contact</th>
                        <th>Product</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Follow-up</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $enquiry)
                    <tr>
                        <td>{{ $enquiry->id }}</td>
                        <td>{{ $enquiry->name }}</td>
                        <td>{{ $enquiry->company_name ?: '-' }}</td>
                        <td>
                            <div>{{ $enquiry->email }}</div>
                            <small>{{ $enquiry->phone ?: '-' }}</small>
                        </td>
                        <td>{{ $enquiry->product_name ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $enquiry->priority == 'high' ? 'bg-danger' : ($enquiry->priority == 'medium' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ ucfirst($enquiry->priority) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ ucfirst($enquiry->status) }}</span>
                        </td>
                        <td>{{ $enquiry->follow_up_at ? $enquiry->follow_up_at->format('d M Y, h:i A') : '-' }}</td>
                        <td>{{ $enquiry->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-sm btn-dark">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center">No enquiries found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $enquiries->links() }}
            </div>
        </div>
    </div>
</div>
@endsection