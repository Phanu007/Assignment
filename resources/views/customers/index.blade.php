<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    table th {
      text-align: center;
    }

    table td {
      vertical-align: middle;
      text-align: center;
    }

    .btn {
      border-radius: 8px;
    }

    .pagination {
      justify-content: center;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <div class="page-header">
      <h2 class="fw-bold text-primary">📋 Customer List</h2>
      <a href="{{ route('customers.create') }}" class="btn btn-success">
        ➕ Add New Customer
      </a>
    </div>

    <div class="card">
      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th scope="col">CID</th>
              <th scope="col">Name</th>
              <th scope="col">Phone</th>
              <th scope="col">Email</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($customers as $c)
              <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->phone }}</td>
                <td>{{ $c->email }}</td>
                <td>
                  <a href="{{ route('customers.show', $c->id) }}" class="btn btn-sm btn-info text-white">View</a>
                  <a href="{{ route('customers.edit', $c->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                  <form id="delete-form-{{ $c->id }}" method="POST"
                    action="{{ route('customers.destroy', $c->id) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-sm btn-danger"
                      onclick="confirmDelete({{ $c->id }})">
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div class="mt-3">
          {{ $customers->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function confirmDelete(itemId) {
      Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + itemId).submit();
        }
      });
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
