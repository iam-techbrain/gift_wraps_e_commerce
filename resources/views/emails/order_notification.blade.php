<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isAdmin ? 'New Order Notification' : 'Order Confirmation' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f5f7; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #333333;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f5f7; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 640px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border: 1px solid #e5e7eb;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 32px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 700; letter-spacing: 0.5px;">
                                🎁 {{ config('app.name', 'Gifts & Wraps') }}
                            </h1>
                            <p style="margin: 8px 0 0; color: #94a3b8; font-size: 14px;">
                                {{ $isAdmin ? 'Admin Notification: New Customer Order Placed' : 'Thank you for your order!' }}
                            </p>
                        </td>
                    </tr>

                    <!-- Status Banner -->
                    <tr>
                        <td style="padding: 24px 30px 10px;">
                            <div style="background-color: {{ $isAdmin ? '#f0fdf4' : '#f8fafc' }}; border: 1px solid {{ $isAdmin ? '#bbf7d0' : '#e2e8f0' }}; border-radius: 8px; padding: 16px 20px; text-align: center;">
                                <span style="display: block; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: {{ $isAdmin ? '#15803d' : '#475569' }};">
                                    {{ $isAdmin ? '✨ New Order Received' : '📦 Order Placed Successfully' }}
                                </span>
                                <span style="display: block; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px;">
                                    #{{ $order->order_number }}
                                </span>
                                <span style="display: block; font-size: 13px; color: #64748b; margin-top: 4px;">
                                    Placed on {{ $order->created_at ? $order->created_at->format('M d, Y - h:i A') : now()->format('M d, Y - h:i A') }}
                                </span>
                            </div>
                        </td>
                    </tr>

                    <!-- Customer & Shipping Information -->
                    <tr>
                        <td style="padding: 15px 30px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border-radius: 8px; border: 1px solid #f3f4f6;">
                                <tr>
                                    <td style="padding: 16px 20px; vertical-align: top; width: 50%;">
                                        <h3 style="margin: 0 0 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">Customer Details</h3>
                                        <p style="margin: 0 0 4px; font-size: 14px; font-weight: 600; color: #111827;">{{ $order->customer_name }}</p>
                                        <p style="margin: 0 0 4px; font-size: 13px; color: #4b5563;">📧 {{ $order->customer_email }}</p>
                                        @if($order->customer_phone)
                                            <p style="margin: 0; font-size: 13px; color: #4b5563;">📞 {{ $order->customer_phone }}</p>
                                        @endif
                                    </td>
                                    <td style="padding: 16px 20px; vertical-align: top; width: 50%; border-left: 1px solid #e5e7eb;">
                                        <h3 style="margin: 0 0 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">Shipping & Payment</h3>
                                        <p style="margin: 0 0 6px; font-size: 13px; color: #374151; line-height: 1.4;">📍 {{ $order->shipping_address }}</p>
                                        <div style="margin-top: 8px;">
                                            <span style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase;">
                                                Payment: {{ ucfirst($order->payment_method ?? 'COD') }}
                                            </span>
                                            <span style="display: inline-block; background-color: {{ $order->payment_status === 'paid' ? '#dcfce7' : '#fef3c7' }}; color: {{ $order->payment_status === 'paid' ? '#15803d' : '#b45309' }}; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; margin-left: 4px;">
                                                {{ ucfirst($order->payment_status ?? 'pending') }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                @if(!empty($order->notes))
                                <tr>
                                    <td colspan="2" style="padding: 12px 20px; border-top: 1px solid #e5e7eb; background-color: #fffbeb;">
                                        <p style="margin: 0; font-size: 12px; color: #92400e;">
                                            <strong>📝 Customer Note:</strong> {{ $order->notes }}
                                        </p>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    <!-- Order Items Table -->
                    <tr>
                        <td style="padding: 10px 30px 20px;">
                            <h3 style="margin: 0 0 12px; font-size: 14px; font-weight: 700; text-transform: uppercase; color: #374151; letter-spacing: 0.5px;">Order Summary</h3>
                            
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e5e7eb; text-align: left;">
                                        <th style="padding: 10px 8px 10px 0; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Item</th>
                                        <th style="padding: 10px 8px; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: center;">Qty</th>
                                        <th style="padding: 10px 8px; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: right;">Unit Price</th>
                                        <th style="padding: 10px 0 10px 8px; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; text-align: right;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($items as $item)
                                    <tr style="border-bottom: 1px solid #f3f4f6;">
                                        <td style="padding: 12px 8px 12px 0; font-size: 14px; color: #111827;">
                                            <div style="font-weight: 600;">{{ $item->product_name ?? ($item->product->name ?? 'Custom Product') }}</div>
                                            @if(!empty($item->custom_note))
                                                <div style="font-size: 12px; color: #6b7280; font-style: italic; margin-top: 2px;">
                                                    Note: {{ $item->custom_note }}
                                                </div>
                                            @endif
                                        </td>
                                        <td style="padding: 12px 8px; font-size: 13px; color: #374151; text-align: center;">
                                            {{ $item->quantity }}
                                        </td>
                                        <td style="padding: 12px 8px; font-size: 13px; color: #374151; text-align: right;">
                                            ₹{{ number_format($item->unit_price, 2) }}
                                        </td>
                                        <td style="padding: 12px 0 12px 8px; font-size: 14px; font-weight: 600; color: #111827; text-align: right;">
                                            ₹{{ number_format($item->subtotal, 2) }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" style="padding: 12px 0; text-align: center; color: #9ca3af; font-size: 13px;">No items recorded</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <!-- Price Breakdown Table -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top: 16px; border-top: 1px solid #e5e7eb;">
                                <tr>
                                    <td style="width: 60%;"></td>
                                    <td style="width: 40%; padding-top: 12px;">
                                        <table border="0" cellpadding="4" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Subtotal:</td>
                                                <td style="font-size: 13px; color: #374151; text-align: right; font-weight: 500;">₹{{ number_format($order->subtotal, 2) }}</td>
                                            </tr>
                                            @if($order->discount_amount > 0)
                                            <tr>
                                                <td style="font-size: 13px; color: #16a34a;">Discount:</td>
                                                <td style="font-size: 13px; color: #16a34a; text-align: right; font-weight: 500;">-₹{{ number_format($order->discount_amount, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($order->gift_wrap_cost > 0)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Gift Wrap:</td>
                                                <td style="font-size: 13px; color: #374151; text-align: right; font-weight: 500;">₹{{ number_format($order->gift_wrap_cost, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($order->shipping_cost > 0)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Shipping:</td>
                                                <td style="font-size: 13px; color: #374151; text-align: right; font-weight: 500;">₹{{ number_format($order->shipping_cost, 2) }}</td>
                                            </tr>
                                            @else
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Shipping:</td>
                                                <td style="font-size: 13px; color: #16a34a; text-align: right; font-weight: 500;">FREE</td>
                                            </tr>
                                            @endif
                                            @if($order->tax > 0)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Estimated Tax:</td>
                                                <td style="font-size: 13px; color: #374151; text-align: right; font-weight: 500;">₹{{ number_format($order->tax, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($order->service_charge > 0)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Service Charge:</td>
                                                <td style="font-size: 13px; color: #374151; text-align: right; font-weight: 500;">₹{{ number_format($order->service_charge, 2) }}</td>
                                            </tr>
                                            @endif
                                            <tr style="border-top: 2px solid #111827;">
                                                <td style="font-size: 16px; font-weight: 700; color: #111827; padding-top: 8px;">Total Amount:</td>
                                                <td style="font-size: 18px; font-weight: 800; color: #0f172a; text-align: right; padding-top: 8px;">₹{{ number_format($order->total_amount, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Call To Action -->
                    <tr>
                        <td align="center" style="padding: 10px 30px 32px;">
                            @php
                                $viewUrl = $isAdmin 
                                    ? url('/admin/orders') 
                                    : route('orders.show', $order->id);
                            @endphp
                            <a href="{{ $viewUrl }}" target="_blank" style="display: inline-block; background-color: #0f172a; color: #ffffff; text-decoration: none; padding: 14px 28px; border-radius: 8px; font-weight: 600; font-size: 14px; letter-spacing: 0.3px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                {{ $isAdmin ? 'View in Admin Dashboard →' : 'Track Order Status →' }}
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                                This is an automated email sent from <strong>{{ config('app.name', 'Gifts & Wraps') }}</strong>.<br>
                                If you have any questions, please contact our support team.
                            </p>
                            <p style="margin: 8px 0 0; font-size: 11px; color: #cbd5e1;">
                                &copy; {{ date('Y') }} {{ config('app.name', 'Gifts & Wraps') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
