<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-GLhlTQ8iRABdZLlO3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD"
    crossorigin="anonymous"
  >
  <title>anonyblog — Novo Post</title>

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

    /* Form container */
    h3 {
      color: #0f0;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 25px;
      font-size: 1.4rem;
    }

    .form-control {
      background-color: #1a1a1a;
      border: 1px solid #333;
      color: #e8e8e8;
    }
    .form-control:focus {
      background-color: #1a1a1a;
      border-color: #0f0;
      box-shadow: 0 0 10px rgba(0,255,0,0.2);
      color: #fff;
    }

    label {
      margin-top: 10px;
      color: #bfbfbf;
      font-weight: 500;
    }

    /* Submit Button */
    .btn-submit {
      background-color: #0f0;
      border: none;
      color: #000;
      font-weight: 600;
      padding: 8px 18px;
      margin-top: 15px;
      width: 100%;
    }
    .btn-submit:hover {
      background-color: #0c0;
    }

    /* Center Card */
    .form-wrapper {
      background: #151515;
      padding: 30px;
      border-radius: 12px;
      border: 1px solid #222;
      box-shadow: 0 0 20px rgba(0,255,0,0.05);
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand h1" href="{{ route('posts.index') }}">anonyblog</a>
      <div class="d-flex">
        <a class="btn btn-sm btn-success" href="{{ route('posts.index') }}">Voltar</a>
      </div>
    </div>
  </nav>

  <!-- FORM PAGE -->
  <div class="container h-100 mt-5">
    <div class="row justify-content-center">
      <div class="col-10 col-md-8 col-lg-6">

        <div class="form-wrapper">

          <h3>Novo Post Anônimo</h3>

          <form action="{{ route('posts.store') }}" method="post">
            @csrf

            <label for="title">Título</label>
            <input type="text" class="form-control" id="title" name="title" required>

            <label for="body">Conteúdo</label>
            <textarea class="form-control" id="body" name="body" rows="5" required></textarea>

            <button type="submit" class="btn btn-submit">Publicar</button>
          </form>

        </div>

      </div>
    </div>
  </div>

</body>
</html>
