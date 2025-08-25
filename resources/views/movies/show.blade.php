<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Show Movie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
          <div class="card-header bg-primary text-white">
            🎬 Movie Details
          </div>
          <div class="card-body">
            <div class="mb-3">
              <div class="detail-label">Title</div>
              <div class="detail-value">{{ $movie->title }}</div>
            </div>

            <div class="mb-3">
              <div class="detail-label">Director</div>
              <div class="detail-value">{{ $movie->director }}</div>
            </div>

            <div class="mb-3">
              <div class="detail-label">Release Date</div>
              <div class="detail-value">{{ $movie->release_date }}</div>
            </div>

            <div class="mb-3">
              <div class="detail-label">Price</div>
              <div class="detail-value">${{ number_format($movie->price, 2) }}</div>
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('movies.index') }}" class="btn btn-secondary">⬅ Back</a>
              <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-warning text-white">✏️ Edit</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
          integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
          crossorigin="anonymous"></script>
</body>

</html>
