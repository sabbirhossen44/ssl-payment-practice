<!DOCTYPE html>
<html>
<head>
    <title>SSLCommerz Practice</title>
</head>
<body>

<h1>Demo Product</h1>

<h3>Price: 100 BDT</h3>

<form action="/pay" method="POST">
    @csrf
    <button type="submit">
        Pay Now
    </button>
</form>

</body>
</html>
