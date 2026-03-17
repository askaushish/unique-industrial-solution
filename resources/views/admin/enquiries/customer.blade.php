<h2>Thank you for your enquiry</h2>

<p>Dear {{ $enquiry->name }},</p>

<p>Thank you for contacting Unique Industrial Solution.</p>

<p>We have received your enquiry{{ $enquiry->product_name ? ' for ' . $enquiry->product_name : '' }} and our team will get back to you shortly.</p>

<p>Regards,<br>Unique Industrial Solution</p>