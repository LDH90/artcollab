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

@if($clientRequest->order_details)
    <h2>📦 Order Details</h2>
    
    @php
        $orderDetails = $clientRequest->order_details;
    @endphp
    
    <table style="width: 100%; margin: 15px 0; border-collapse: collapse;">
        @if(!empty($orderDetails['product']))
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb; width: 35%;"><strong>Product:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $orderDetails['product'] }}</td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['color']) && $orderDetails['color'] !== 'Not selected')
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Color:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">
                    <span style="display: inline-block; padding: 4px 10px; background-color: #f0f9ff; border-left: 4px solid {{ $orderDetails['color'] === 'Not selected' ? '#d1d5db' : $orderDetails['color'] }}; border-radius: 4px;">
                        {{ $orderDetails['color'] }}
                    </span>
                </td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['size']) && $orderDetails['size'] !== 'Not selected')
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Size:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">
                    <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border-radius: 4px; font-weight: 500;">
                        {{ $orderDetails['size'] }}
                    </span>
                </td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['quantity']))
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Quantity:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $orderDetails['quantity'] }} unit(s)</td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['subtotal']))
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Subtotal:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">€{{ number_format((float)$orderDetails['subtotal'], 2) }}</td>
            </tr>
        @endif
        
        @if(isset($orderDetails['discount']) && $orderDetails['discount'] > 0)
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Volume Discount:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb; color: #16a34a; font-weight: 500;">-€{{ number_format((float)$orderDetails['discount'], 2) }}</td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['total']))
            <tr style="background-color: #f0fdf4;">
                <td style="padding: 12px; border-bottom: 2px solid #16a34a;"><strong style="font-size: 15px;">💰 Total Amount:</strong></td>
                <td style="padding: 12px; border-bottom: 2px solid #16a34a;"><strong style="color: #16a34a; font-size: 18px;">€{{ number_format((float)$orderDetails['total'], 2) }}</strong></td>
            </tr>
        @endif
        
        @if(!empty($orderDetails['designs']) && count($orderDetails['designs']) > 0)
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;"><strong>Custom Designs:</strong></td>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ count($orderDetails['designs']) }} design(s) included</td>
            </tr>
        @endif
    </table>
@endif

<h2>Client Message</h2>

<div style="background-color: #f3f4f6; padding: 15px; border-left: 4px solid #0284c7; border-radius: 4px; margin: 15px 0;">
    <p style="margin: 0; color: #374151; font-style: italic;">{{ $clientRequest->message }}</p>
</div>

<h2>Action Items</h2>

<ul style="margin: 15px 0 15px 25px;">
    <li>Review the order details above</li>
    <li>Follow up with the client promptly</li>
    <li>Confirm product specifications (color, size, quantity)</li>
    <li>Discuss design requirements and timeline</li>
    <li>Update the status as needed</li>
    <li>Mark as completed once handled</li>
</ul>



<p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 13px;">
    This is an automated notification from Seawear Studio Admin System.
</p>
</x-mail.message>
