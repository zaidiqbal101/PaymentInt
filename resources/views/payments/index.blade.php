<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <style>
        table { width: 100%; border-collapse: collapse }
        th, td { padding: 10px; border: 1px solid #ccc }
        .success { color: green; font-weight: bold }
        .failed { color: red; font-weight: bold }
    </style>
</head>
<body>

<h2>Payment History</h2>

<table>
<tr>
    <th>Payment ID</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Date</th>
</tr>

@foreach($payments as $payment)
<tr>
    <td>{{ $payment->razorpay_payment_id }}</td>
    <td>₹{{ $payment->amount }}</td>
    <td class="{{ $payment->status }}">
        {{ strtoupper($payment->status) }}
    </td>
    <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
</tr>
@endforeach
</table>

</body>
</html>
