<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Show Customer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .card-header {
      font-weight: bold;
    }

    .detail-label {
      font-weight: 600;
      color: #495057;
    }

    .detail-value {
      padding: 0.6rem;
      background-color: #f1f3f5;
      border-radius: 6px;
      margin-bottom: 1rem;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header bg-info text-white">
            👤 Customer Details
          </div>
          <div class="card-body">
            <div class="mb-3">
              <div class="detail-label">Full Name</div>
              <div class="detail-value">{{ $customer->name }}</div>
            </div>

            <div class="mb-3">
              <div class="detail-label">Phone Number</div>
              <div class="detail-value">{{ $customer->phone }}</div>
            </div>

            <div class="mb-3">
              <div class="detail-label">Email Address</div>
              <div class="detail-value">{{ $customer->email }}</div>
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('customers.index') }}" class="btn btn-secondary">⬅ Back</a>
              <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning text-white">✏️ Edit</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
