<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .form-container {
      max-width: 650px;
      margin: 50px auto;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .card-header {
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      color: white;
      font-size: 1.25rem;
      font-weight: bold;
      text-align: center;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
    .btn-primary {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>
  <div class="container form-container">
    <div class="card">
      <div class="card-header">
        ✏️ Edit Order
        </div>
            <div class="card-body">
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer</label>
                            <select name="customer_id" id="customer_id" class="form-select" required>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                                </option>
                            @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="movie_id" class="form-label">Movie</label>
                            <select name="movie_id" id="movie_id" class="form-select" required>
                            @foreach ($movies as $movie)
                                <option value="{{ $movie->id }}" {{ $order->movie_id == $movie->id ? 'selected' : '' }}>
                                {{ $movie->title }}
                                </option>
                            @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" id="quantity"
                                value="{{ $order->quantity }}" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="order_date" class="form-label">Order Date</label>
                            <input type="datetime-local" name="order_date" class="form-control" id="order_date"
                                value="{{ \Carbon\Carbon::parse($order->order_date)->format('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="show_date" class="form-label">Show Date</label>
                            <input type="time" name="show_date" class="form-control" id="show_date"
                                value="{{ $order->show_date }}">
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">💾 Update Order</button>
                    </form>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
