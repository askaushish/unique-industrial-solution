<h2>New Enquiry Received</h2>

<p><strong>Name:</strong> {{ $enquiry->name }}</p>
<p><strong>Company:</strong> {{ $enquiry->company_name ?: '-' }}</p>
<p><strong>Email:</strong> {{ $enquiry->email }}</p>
<p><strong>Phone:</strong> {{ $enquiry->phone ?: '-' }}</p>
<p><strong>Product:</strong> {{ $enquiry->product_name ?: '-' }}</p>
<p><strong>Quantity:</strong> {{ $enquiry->quantity ?: '-' }}</p>
<p><strong>City:</strong> {{ $enquiry->city ?: '-' }}</p>
<p><strong>Use Case:</strong> {{ $enquiry->use_case ?: '-' }}</p>
<p><strong>Urgency:</strong> {{ $enquiry->urgency ?: '-' }}</p>
<p><strong>Message:</strong></p>
<p>{!! nl2br(e($enquiry->message)) !!}</p>