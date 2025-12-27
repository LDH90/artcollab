<x-mail.message>
<h1>🎯 New Client Request Received</h1>

<p>A new request has been submitted through the Seawear Studio website.</p>

<h2>Client Information</h2>

<table style="width: 100%; margin: 15px 0; border-collapse: collapse;">
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Name:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $clientRequest->name }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Email:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><a href="mailto:{{ $clientRequest->email }}">{{ $clientRequest->email }}</a></td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Phone:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><a href="tel:{{ $clientRequest->phone }}">{{ $clientRequest->phone }}</a></td>
    </tr>
</table>

<h2>Request Details</h2>

<table style="width: 100%; margin: 15px 0; border-collapse: collapse;">
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Type:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><span style="display: inline-block; padding: 5px 12px; background-color: #06b6d4; color: white; border-radius: 12px; font-size: 12px; font-weight: 600;">{{ ucfirst(str_replace('-', ' ', $clientRequest->request_type ?? 'General Inquiry')) }}</span></td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Status:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><span style="display: inline-block; padding: 5px 12px; background-color: #f59e0b; color: white; border-radius: 12px; font-size: 12px; font-weight: 600;">{{ ucfirst($clientRequest->status) }}</span></td>
    </tr>
    <tr>
        <td style="padding: 10px;"><strong>Submitted:</strong></td>
        <td style="padding: 10px;">{{ $clientRequest->created_at->format('M d, Y \a\t H:i A') }}</td>
    </tr>
</table>

<h2>Client Message</h2>

<div style="background-color: #f3f4f6; padding: 15px; border-left: 4px solid #0284c7; border-radius: 4px; margin: 15px 0;">
    <p style="margin: 0; color: #374151; font-style: italic;">{{ $clientRequest->message }}</p>
</div>

<h2>Action Items</h2>

<ul style="margin: 15px 0 15px 25px;">
    <li>Review the request details</li>
    <li>Follow up with the client promptly</li>
    <li>Update the status as needed</li>
    <li>Mark as completed once handled</li>
</ul>



<p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 13px;">
    This is an automated notification from Seawear Studio Admin System.
</p>
</x-mail.message>
