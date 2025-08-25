<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f2f6fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 15px;
    }
    .card-header {
      background: linear-gradient(90deg, #4e54c8, #8f94fb);
      color: #ffffff;
      font-size: 1.5rem;
      font-weight: bold;
      text-align: center;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      padding: 1rem 0;
    }
    .form-label {
      font-weight: 600;
    }
    .btn-primary {
      background: #4e54c8;
      border: none;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background: #8f94fb;
    }
    select.form-control, input.form-control {
      border-radius: 10px;
    }
    .icon {
      margin-right: 5px;
    }
  </style>
</head>
<body>
  <div class="container my-5">
    <div class="card shadow-lg p-3">
      <div class="card-header">🎬 Create Order</div>
      <div class="card-body">
        <form action="{{ route('orders.store') }}" method="post">
          @csrf
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="customer_id" class="form-label"><i class="bi bi-person-fill icon"></i>Customer</label>
              <select name="customer_id" id="customer_id" class="form-control" required>
                <option value="" disabled selected>Select a customer</option>
                @foreach ($customers as $customer)
                  <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="movie_id" class="form-label"><i class="bi bi-film icon"></i>Movie</label>
              <select name="movie_id" id="movie_id" class="form-control" required>
                <option value="" disabled selected>Select a movie</option>
                @foreach ($movies as $movie)
                  <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label for="quantity" class="form-label"><i class="bi bi-123 icon"></i>Quantity</label>
              <input type="number" name="quantity" class="form-control" id="quantity" value="1" min="1" required>
            </div>
            <div class="col-md-4">
              <label for="order_date" class="form-label"><i class="bi bi-calendar-check icon"></i>Order Date</label>
              <input type="datetime-local" name="order_date" class="form-control" id="order_date" required>
            </div>
            <div class="col-md-4">
              <label for="show_date" class="form-label"><i class="bi bi-clock-fill icon"></i>Show Date</label>
              <input type="datetime-local" name="show_date" class="form-control" id="show_date" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label"><i class="bi bi-flag-fill icon"></i>Status</label>
            <select name="status" id="status" class="form-control" required>
              <option value="pending">Pending</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle icon"></i>Add Order</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
