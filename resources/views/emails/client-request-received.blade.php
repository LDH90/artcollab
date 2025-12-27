<x-mail.message>
<h1>Thank You for Your Request!</h1>

<p>Hello <strong>{{ $clientRequest->name }}</strong>,</p>

<p>Thank you for reaching out to Seawear Studio! We've received your request and appreciate your interest in our custom marine wear.</p>

<h2>Request Details</h2>

<table style="width: 100%; margin: 15px 0; border-collapse: collapse;">
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Name:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $clientRequest->name }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Email:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $clientRequest->email }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Phone:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $clientRequest->phone }}</td>
    </tr>
    <tr>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Request Type:</strong></td>
        <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ ucfirst(str_replace('-', ' ', $clientRequest->request_type ?? 'General Inquiry')) }}</td>
    </tr>
    <tr>
        <td style="padding: 10px;"><strong>Date:</strong></td>
        <td style="padding: 10px;">{{ $clientRequest->created_at->format('M d, Y') }}</td>
    </tr>
</table>

<h2>What's Next?</h2>

<p>Our team will review your request and get back to you within <strong>24 business hours</strong>. We'll contact you at the phone number or email you provided to discuss your project in detail.</p>

<p>If you need to provide additional information, feel free to reply to this email.</p>

<p>Thank you for choosing Seawear Studio. We look forward to creating something amazing with you!</p>

<p style="margin-top: 30px; color: #6b7280; font-size: 14px;">
    Warm regards,<br>
    <strong>The Seawear Studio Team</strong>
</p>
</x-mail.message>
