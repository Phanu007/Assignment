<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Movie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-lg rounded-4">
      <div class="card-header bg-primary text-white text-center rounded-top-4">
        <h2 class="mb-0">Edit Movie</h2>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('movies.update', $movie->id) }}" method="post">
          @csrf
          @method('patch')

          <div class="mb-3">
            <label for="title" class="form-label fw-bold">Title</label>
            <input type="text" name="title" class="form-control" id="title" 
                   value="{{ $movie->title }}" placeholder="Enter movie title">
          </div>

          <div class="mb-3">
            <label for="director" class="form-label fw-bold">Director</label>
            <input type="text" name="director" class="form-control" id="director" 
                   value="{{ $movie->director }}" placeholder="Enter director name">
          </div>

          <div class="mb-3">
            <label for="release_date" class="form-label fw-bold">Release Date</label>
            <input type="date" name="release_date" class="form-control" id="release_date" 
                   value="{{ $movie->release_date }}">
          </div>

          <div class="mb-3">
            <label for="price" class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control" id="price" 
                   value="{{ $movie->price }}" step="0.01" placeholder="Enter price">
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg rounded-pill">
              Update Movie
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
