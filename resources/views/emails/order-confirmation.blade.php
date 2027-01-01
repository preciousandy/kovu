<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KovuPet Order {{ $order['order_number'] }}</title>
</head>
<body style="margin:0; padding:24px; background:#F9FAFB; font-family:Arial, Helvetica, sans-serif; color:#111827;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:0 auto; background:#FFFFFF; border-radius:16px; overflow:hidden; border:1px solid #E5E7EB;">
        <tr>
            <td style="background:#1B2430; padding:26px 32px;">
                <div style="font-size:12px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#F59E0B; margin-bottom:6px;">
                    KOVUPET SHOP &middot; {{ $isAdminCopy ? 'NEW ORDER RECEIVED' : 'ORDER CONFIRMED' }}
                </div>
                <h1 style="margin:0; font-size:22px; color:#FFFFFF;">Order {{ $order['order_number'] }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:28px 32px;">
                <p style="margin:0 0 16px; font-size:15px; color:#374151; line-height:1.6;">
                    @if($isAdminCopy)
                        New KovuPet Shop order placed by <strong>{{ $order['customer']['first_name'] }} {{ $order['customer']['last_name'] }}</strong> ({{ $order['customer']['email'] }}).
                    @else
                        Hi {{ $order['customer']['first_name'] }}, thank you for ordering from <strong>KovuPet</strong>! We've received your order and our team is preparing your shipment.
                    @endif
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-bottom:20px;">
                    @foreach($order['items'] as $item)
                        <tr>
                            <td style="padding:10px 0; border-bottom:1px solid #F3F4F6; font-size:14px;">
                                <strong>{{ $item['name'] }}</strong><br>
                                <span style="color:#6B7280; font-size:12px;">{{ $item['variant'] }} &middot; {{ $item['color'] }} &times; {{ $item['quantity'] }}</span>
                            </td>
                            <td style="padding:10px 0; border-bottom:1px solid #F3F4F6; text-align:right; font-weight:700; font-size:14px;">
                                ${{ number_format($item['line_total'], 2) }}
                            </td>
                        </tr>
                    @endforeach
                </table>

                <p style="margin:0 0 6px; font-size:14px; color:#4B5563;">Subtotal: <strong>${{ number_format($order['subtotal'], 2) }}</strong></p>
                @if($order['discount'] > 0)
                    <p style="margin:0 0 6px; font-size:14px; color:#059669;">Promo ({{ $order['promo_code'] }}): <strong>-${{ number_format($order['discount'], 2) }}</strong></p>
                @endif
                <p style="margin:0 0 6px; font-size:14px; color:#4B5563;">Shipping: <strong>{{ $order['shipping'] > 0 ? '$' . number_format($order['shipping'], 2) : 'Free' }}</strong></p>
                <p style="margin:0 0 12px; font-size:14px; color:#4B5563;">Tax: <strong>${{ number_format($order['tax'], 2) }}</strong></p>
                <p style="margin:0; font-size:18px; font-weight:700; color:#F59E0B;">Total: ${{ number_format($order['total'], 2) }}</p>
            </td>
        </tr>
        <tr>
            <td style="background:#F9FAFB; padding:18px 32px; font-size:12px; color:#6B7280; border-top:1px solid #E5E7EB;">
                Questions about your order? Reply to <a href="mailto:info@kovupet.com" style="color:#E8722A; font-weight:700; text-decoration:none;">info@kovupet.com</a> or call +44 7301546119.<br>
                &copy; {{ date('Y') }} KovuPet (kovupet.com)
            </td>
        </tr>
    </table>
</body>
</html>

