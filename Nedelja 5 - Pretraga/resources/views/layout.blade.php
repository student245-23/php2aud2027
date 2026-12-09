<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proizvodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield("additionalCss")
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">Prodavnica</a>
        <form class="d-flex flex-grow-1 mx-lg-4" action="/proizvodi" method="GET">
            <input class="form-control me-2" type="search" name="pretraga" placeholder="Pretraži proizvode...">
            <button class="btn btn-warning" type="submit">Traži</button>
        </form>
        <a class="btn btn-outline-secondary me-2" href="#">Prijava</a>
        <a class="btn btn-outline-secondary" href="#">Korpa (0)</a>
    </div>
</nav>

<div class="bg-dark">
    <div class="container">
        <ul class="nav">
            <li class="nav-item"><a class="nav-link text-white" href="{{ route("products.index") }}">Pocetna</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="{{ route("products.create") }}">Unos proizvoda</a></li>
                    </ul>
    </div>
</div>

<div>
    @yield("content")
</div>

<footer class="bg-dark text-white-50 py-4 mt-4">
    <div class="container d-flex justify-content-between">
        <span>&copy; 2026 Prodavnica</span>
        <span>Kontakt: info@prodavnica.rs</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
