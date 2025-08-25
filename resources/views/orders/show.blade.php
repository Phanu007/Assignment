<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Show Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .order-card {
      max-width: 600px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .order-card h1 {
      font-size: 28px;
      font-weight: 600;
      color: #343a40;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-label {
      font-weight: 500;
      color: #495057;
    }

    .form-control {
      border-radius: 10px;
      background-color: #f1f3f5;
    }

    .btn-back {
      margin-top: 20px;
      width: 100%;
      border-radius: 10px;
    }
  </style>
</head>

<body>
  <div class="order-card">
    <h1>📋 Order Details</h1>

    <div class="mb-3">
      <label for="customer_name" class="form-label">Customer Name</label>
      <input type="text" class="form-control" value="{{ $order->customer->name }}" readonly>
    </div>

    <div class="mb-3">
      <label for="movie_title" class="form-label">Movie Title</label>
      <input type="text" class="form-control" value="{{ $order->movie->title }}" readonly>
    </div>

    <div class="mb-3">
      <label for="quantity" class="form-label">Quantity</label>
      <input type="text" class="form-control" value="{{ $order->quantity }}" readonly>
    </div>

    <div class="mb-3">
      <label for="order_date" class="form-label">Order Date</label>
      <input type="text" class="form-control" value="{{ $order->order_date }}" readonly>
    </div>

    <div class="mb-3">
      <label for="show_date" class="form-label">Show Date</label>
      <input type="text" class="form-control" value="{{ $order->show_date }}" readonly>
    </div>

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <input type="text" class="form-control" value="{{ $order->status }}" readonly>
    </div>

    <a href="{{ route('orders.index') }}" class="btn btn-primary btn-back">⬅ Back to Orders</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
