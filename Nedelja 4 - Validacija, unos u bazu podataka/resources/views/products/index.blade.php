<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proizvodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            <li class="nav-item"><a class="nav-link text-white" href="index.html?kategorija=1">Laptopovi</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.html?kategorija=2">Telefoni</a></li>
            <li class="nav-item"><a class="nav-link text-white fw-bold" href="index.html?kategorija=3">Televizori</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.html?kategorija=4">Audio</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.html?kategorija=5">Gaming</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.html?kategorija=6">Bela tehnika</a></li>
        </ul>
    </div>
</div>

<div class="container py-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Početna</a></li>
            <li class="breadcrumb-item active">{{ $page }}</li>
        </ol>
    </nav>

    <div class="row">

        <!-- FILTERI: GET forma, parametri idu u query (?kategorija=3&sort=cena&strana=2) -->
        <div class="col-lg-3 mb-4">
            <form class="card card-body" action="/proizvodi" method="GET">
                <h6>Kategorija</h6>
                <select class="form-select mb-3" name="kategorija">
                    <option value="">Sve kategorije</option>
                    <option value="1">Laptopovi</option>
                    <option value="2">Telefoni</option>
                    <option value="3" selected>Televizori</option>
                    <option value="4">Audio</option>
                    <option value="5">Gaming</option>
                    <option value="6">Bela tehnika</option>
                </select>

                <h6>Proizvođač</h6>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="brend[]" value="samsung" id="b1"><label class="form-check-label" for="b1">Samsung</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="brend[]" value="lg" id="b2"><label class="form-check-label" for="b2">LG</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="brend[]" value="sony" id="b3"><label class="form-check-label" for="b3">Sony</label></div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="brend[]" value="tcl" id="b4"><label class="form-check-label" for="b4">TCL</label></div>

                <h6>Cena (RSD)</h6>
                <div class="row g-2 mb-3">
                    <div class="col"><input class="form-control" type="number" name="cena_od" placeholder="od"></div>
                    <div class="col"><input class="form-control" type="number" name="cena_do" placeholder="do"></div>
                </div>

                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="na_stanju" value="1" id="ns"><label class="form-check-label" for="ns">Samo na stanju</label></div>

                <button class="btn btn-warning w-100" type="submit">Primeni filtere</button>
            </form>
        </div>

        <!-- LISTA -->
        <div class="col-lg-9">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Televizori <span class="text-muted fs-6">(57 proizvoda)</span></h1>
                <form action="/proizvodi" method="GET" class="d-flex align-items-center">
                    <input type="hidden" name="kategorija" value="3">
                    <label class="me-2 text-nowrap" for="sort">Sortiraj:</label>
                    <select class="form-select" name="sort" id="sort" onchange="this.form.submit()">
                        <option value="popularnost">Popularnost</option>
                        <option value="cena" selected>Cena rastuće</option>
                        <option value="-cena">Cena opadajuće</option>
                        <option value="naziv">Naziv</option>
                    </select>
                </form>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

                @foreach($products as $p)
                    <div class="col">
                        <div class="card h-100">
                            <span class="badge bg-danger position-absolute m-2">-15%</span>
                            <a href="show.html"><img src="https://placehold.co/300x300?text=TV+43" class="card-img-top p-3" alt="Samsung 43 TV"></a>
                            <div class="card-body d-flex flex-column">
                                <a href="show.html" class="card-title text-dark text-decoration-none fw-semibold">{{ $p["name"] }}</a>
                                <small class="text-muted mb-2">{{ $p["desc"] }}</small>

                                @if($p["available"])
                                    <small class="text-success mb-2">Na stanju</small>
                                @else
                                    <small class="text-danger mb-2">Nije na stanju</small>
                                @endif
                                <div class="mt-auto">
                                    <div class="text-muted text-decoration-line-through small">{{ $p["oldPrice"] }} RSD</div>
                                    <div class="fs-4 fw-bold mb-2">{{ $p["newPrice"] }} RSD</div>
                                    <button class="btn btn-warning w-100">Dodaj u korpu</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- STRANIČENJE: ?strana=N, ostali query parametri ostaju -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item"><a class="page-link" href="index.html?kategorija=3&sort=cena&strana=1">&laquo;</a></li>
                    <li class="page-item"><a class="page-link" href="index.html?kategorija=3&sort=cena&strana=1">1</a></li>
                    <li class="page-item active"><a class="page-link" href="index.html?kategorija=3&sort=cena&strana=2">2</a></li>
                    <li class="page-item"><a class="page-link" href="index.html?kategorija=3&sort=cena&strana=3">3</a></li>
                    <li class="page-item"><a class="page-link" href="index.html?kategorija=3&sort=cena&strana=3">&raquo;</a></li>
                </ul>
            </nav>

        </div>
    </div>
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
