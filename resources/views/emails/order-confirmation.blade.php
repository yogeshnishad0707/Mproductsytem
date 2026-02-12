<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Order Confirmation - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #1a73e8;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }

        .order-details {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .order-details th,
        .order-details td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .order-details th {
            background: #f2f2f2;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #1a73e8;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Order Confirmation</h1>
        </div>

        <div class="content">
            <h3>Hello {{ $order->buyer->user->name }},</h3>

            <p>Thank you for your order! Your order has been received and is being processed.</p>

            <h4>Order Details:</h4>
            <table class="order-details">
                <tr>
                    <th>Order Number:</th>
                    <td>{{ $order->order_number }}</td>
                </tr>
                <tr>
                    <th>Order Date:</th>
                    <td>{{ $order->created_at->format('d M, Y h:i A') }}</td>
                </tr>
                <tr>
                    <th>Vendor:</th>
                    <td>{{ $order->vendor->business_name }}</td>
                </tr>
                <tr>
                    <th>Payment Method:</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>{{ ucfirst($order->order_status) }}</td>
                </tr>
            </table>

            <h4>Order Items:</h4>
            <table class="order-details">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ $item->unit_price }}</td>
                            <td>₹{{ $item->total_price }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="total">Total Amount:</td>
                        <td class="total">₹{{ $order->final_amount }}</td>
                    </tr>
                </tfoot>
            </table>

            <p>
                <a href="{{ url('/orders/' . $order->id) }}" class="btn">View Order Details</a>
            </p>

            <p>We'll notify you once your order is shipped.</p>

            <p>Best regards,<br>The {{ config('app.name') }} Team</p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This is an automated email, please do not reply.</p>
        </div>
    </div>
</body>

</html>
