<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-t">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduFun | Web Programming</title>

    <link href=" {{ asset('bootstrap5.2/css/bootstrap.min.css') }}" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>

      body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
      }
      .navbar {
        background-color: #ffffff;
        border-bottom: 1px solid #dee2e6;
      }
      .nav-link {
        font-weight: 500;
      }
      .footer {
        background-color: #0c1821;
        color: #f0f4f8;
        padding: 20px 0;
        text-align: center;
        margin-top: 40px;
      }

      .post-card {
        background-color: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;

        height: 250px;
      }
      .post-card-img-container {
        width: 40%;
        flex-shrink: 0;
      }
      .post-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .post-card-content {
        width: 60%;
        padding: 24px;
        display: flex;
        flex-direction: column;
      }
      .post-card-title {
        font-weight: 600;
        color: #192a56;
      }
      .post-card-meta {
        font-size: 0.85rem;
        color: #718096;
        margin-bottom: 12px;
      }
      .post-card-excerpt {
        font-size: 0.95rem;
        color: #4a5568;
        flex-grow: 1;
      }
      .post-card-read-more {
        background-color: #192a56;
        color: #ffffff;
        border: none;
        border-radius: 20px;
        padding: 8px 16px;
        text-decoration: none;
        font-weight: 500;
        align-self: flex-end;
      }
    </style>

  </head>
  <body>

    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand" href="/">
          <strong>EduFun</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav ms-auto">
            <a class="nav-link" href="/">Home</a>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Category
            </a>
            <ul class="dropdown-menu">

                @foreach ($categories as $category)
                <li>
                    <a class="dropdown-item" href="/category/{{ $category->slug }}">
                    {{ $category->name }}
                    </a>
                </li>
                @endforeach
            </ul>
            </li>

            <a class="nav-link" href="/writers">Writers</a>
            <a class="nav-link" href="/about-us">About Us</a>

            <a class="nav-link" href="/popular">Popular</a>
          </div>
        </div>
      </div>
    </nav>

    <div class="container mt-4">

      @yield('content')

    </div>

    <footer class="footer fixed-bottom">
      <div class="container">
        <span>EduFun 2024 | Web Programming | Ikhsan maulana putra | 2702373425</span>
      </div>
    </footer>
    <script src=" {{ asset('bootstrap5.2/js/bootstrap.bundle.min.js') }}"></script>
  </body>
</html>
