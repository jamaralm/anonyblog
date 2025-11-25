<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

  <title>anonyblog — Posts</title>

  <style>
    body {
      background-color: #111;
      color: #e8e8e8;
      font-family: "Inter", sans-serif;
    }

    /* Navbar */
    .navbar {
      background: #000 !important;
      border-bottom: 1px solid #222;
    }
    .navbar-brand {
      color: #0f0 !important;
      font-weight: bold;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    .navbar-brand:hover {
      color: #0f0 !important;
      opacity: .8;
    }

    /* Cards */
    .card {
      background: #1a1a1a;
      border: 1px solid #222;
      border-radius: 10px;
      transition: transform 0.2s, box-shadow 0.2s;
      height: 100%;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 15px rgba(0, 255, 0, 0.15);
    }
    .card-header {
      border-bottom: 1px solid #222;
      background: transparent;
    }
    .card-title {
      color: #0f0;
      margin-bottom: 0;
      font-size: 1.2rem;
    }
    .card-text {
      color: #cfcfcf;
      white-space: pre-wrap;
    }

    /* Add Post Button */
    .btn-add {
      background-color: #0f0;
      border: none;
      color: #000;
      font-weight: 600;
    }
    .btn-add:hover {
      background-color: #0c0;
      color: #000;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand h1" href="{{ route('posts.index') }}">anonyblog</a>

      <div class="d-flex">
        <a class="btn btn-sm btn-add" href="{{ route('posts.create') }}">Novo Post</a>
      </div>
    </div>
  </nav>

  <!-- POSTS -->
  <div class="container mt-5">
    <div class="row g-4">
      @foreach ($posts as $post)
        <div class="col-sm-12 col-md-6 col-lg-4">
          <div class="card p-0">
            <div class="card-header">
              <h5 class="card-title">{{ $post->title }}</h5>
              <h5>{{ $post->created_at }}</h5>
            </div>
            <div class="card-body">
              <p class="card-text">{{ $post->body }}</p>
              <span class="text-secondary" style="font-size: .8rem;">autor: anônimo</span>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

</body>
</html>
