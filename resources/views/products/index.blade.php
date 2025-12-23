<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .price {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }
        .buy-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: #16a34a;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Our Products</h1>
@foreach($products as $product)
    <div class="card">
        <h3>{{ $product['name'] }}</h3>
        <p>{{ $product['description'] }}</p>
        <strong>₹{{ $product['price'] }}</strong><br><br>

        <a href="/pay/{{ $product['id'] }}" class="buy-btn">
            Buy Now
        </a>
    </div>
@endforeach

</div>

</body>
</html>
