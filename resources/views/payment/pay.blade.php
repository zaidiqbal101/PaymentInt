<!DOCTYPE html>
<html>
<head>
    <title>Pay - {{ $product['name'] }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        body { font-family: Arial; background:#f5f5f5; padding:40px }
        .card { max-width:500px; margin:auto; background:#fff; padding:25px; border-radius:8px }
        button { padding:12px 20px; background:#16a34a; color:#fff; border:none; cursor:pointer }
    </style>
</head>
<body>

<div class="card">
    <h2>{{ $product['name'] }}</h2>
    <p>{{ $product['description'] }}</p>
    <h3>₹{{ $product['price'] }}</h3>

    <button id="payBtn">Pay Now</button>
</div>

<script>
document.getElementById('payBtn').onclick = function () {

    fetch('/create-order', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            amount: {{ $product['price'] }}
        })
    })
    .then(res => res.json())
    .then(data => {

        var options = {
            key: data.key,
            amount: data.amount,
            currency: "INR",
            name: "Demo App",
            description: "{{ $product['name'] }}",
            order_id: data.order_id,

            handler: function (response) {

                fetch('/verify-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(response)
                })
                .then(res => res.json())
                .then(res => {
                    alert(res.message);
                    if (res.status) {
                        window.location.href = "/";
                    }
                });
            }
        };

        new Razorpay(options).open();
    });
};
</script>

</body>
</html>
