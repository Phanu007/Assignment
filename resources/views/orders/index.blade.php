<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      margin-top: 40px;
    }

    h1 {
      font-weight: 600;
      margin-bottom: 20px;
      color: #343a40;
    }

    .card {
      background: #fff;
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      padding: 20px;
    }

    .table {
      border-radius: 12px;
      overflow: hidden;
    }

    thead th {
      background: #0d6efd;
      color: white;
      text-align: center;
      font-weight: 600;
    }

    tbody td {
      vertical-align: middle;
      text-align: center;
    }

    tbody tr:hover {
      background-color: #f1f5ff;
      transition: background-color 0.2s ease-in-out;
    }

    .btn {
      border-radius: 8px;
      padding: 6px 12px;
    }

    .btn-primary {
      background-color: #0d6efd;
    }

    .btn-secondary {
      background-color: #6c757d;
    }

    .btn-danger {
      background-color: #dc3545;
    }

    .pagination {
      justify-content: center;
      margin-top: 20px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">📋 Orders List</h1>
        <a href="{{ route('orders.create') }}" class="btn btn-success">➕ Add New</a>
      </div>

      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>OID</th>
            <th>Customer Name</th>
            <th>Movie Title</th>
            <th>Quantity</th>
            <th>Order Date</th>
            <th>Show Date</th> <!-- Added Show Date column -->
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($orders as $order)
            <tr>
              <td>{{ $order->id }}</td>
              <td>{{ $order->customer->name }}</td>
              <td>{{ $order->movie->title }}</td>
              <td>{{ $order->quantity }}</td>
              <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y H:i') }}</td>
              <td>{{ \Carbon\Carbon::parse($order->show_date)->format('d-m-Y H:i') }}</td> <!-- Display Show Date -->
              <td>
                <span class="badge 
                  {{ $order->status == 'Completed' ? 'bg-success' : ($order->status == 'Pending' ? 'bg-warning' : 'bg-danger') }}">
                  {{ $order->status }}
                </span>
              </td>
              <td>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">View</a>
                <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                <form id="delete-form-{{ $order->id }}" method="POST" action="{{ route('orders.destroy', $order->id) }}"
                  style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $order->id }})">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      {{ $orders->links('pagination::bootstrap-5') }}
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function confirmDelete(itemId) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Confirm Delete'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + itemId).submit();
        }
      });
    }
  </script>
</body>
</html>
