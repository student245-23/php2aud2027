<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Korpa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Prodavnica</a>
        <form class="d-flex flex-grow-1 mx-lg-4" action="/products" method="GET">
            <input class="form-control me-2" type="search" name="pretraga" placeholder="Pretraži proizvode...">
            <button class="btn btn-warning" type="submit">Traži</button>
        </form>
        <a class="btn btn-outline-secondary me-2" href="/login">Prijava</a>
        <a class="btn btn-secondary" href="/cart">Korpa (3)</a>
    </div>
</nav>

<div class="bg-dark">
    <div class="container">
        <ul class="nav">
            <li class="nav-item"><a class="nav-link text-white" href="/products">Pocetna</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="/products/create">Unos proizvoda</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="/register">Registracija</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="/login">Login</a></li>
        </ul>
    </div>
</div>

<div class="container py-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/products">Početna</a></li>
            <li class="breadcrumb-item active">Korpa</li>
        </ol>
    </nav>

    <h1 class="h4 mb-3">Vaša korpa <span class="text-muted fs-6">(3 proizvoda)</span></h1>

    <div class="row">

        <!-- STAVKE KORPE -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">Proizvod</th>
                                <th class="text-end">Cena</th>
                                <th class="text-center" style="width: 140px;">Količina</th>
                                <th class="text-end">Ukupno</th>
                                <th class="pe-3"></th>
                            </tr>
                            </thead>
                            <tbody>

                            <!-- STAVKA 1 -->
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <img src="https://placehold.co/80x80?text=TV+43" class="rounded border me-3" width="64" height="64" alt="Samsung 43 TV">
                                        <div>
                                            <a href="#" class="text-dark text-decoration-none fw-semibold">Samsung 43" Smart TV</a>
                                            <div class="small text-muted">4K UHD, Crystal procesor</div>
                                            <small class="text-success">Na stanju</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">42.999 RSD</td>
                                <td class="text-center">
                                    <form action="/cart" method="POST" class="d-flex justify-content-center">
                                        <input type="hidden" name="product_id" value="1">
                                        <input class="form-control form-control-sm text-center me-1" type="number" name="kolicina" value="1" min="1" style="width: 64px;">
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">OK</button>
                                    </form>
                                </td>
                                <td class="text-end fw-bold text-nowrap">42.999 RSD</td>
                                <td class="pe-3 text-end">
                                    <form action="/cart" method="POST">
                                        <input type="hidden" name="product_id" value="1">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">&times;</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- STAVKA 2 -->
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <img src="https://placehold.co/80x80?text=Slusalice" class="rounded border me-3" width="64" height="64" alt="Sony slušalice">
                                        <div>
                                            <a href="#" class="text-dark text-decoration-none fw-semibold">Sony WH-1000XM5</a>
                                            <div class="small text-muted">Bežične slušalice sa ANC</div>
                                            <small class="text-success">Na stanju</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="small text-muted text-decoration-line-through">44.999 RSD</div>
                                    38.249 RSD
                                </td>
                                <td class="text-center">
                                    <form action="/cart" method="POST" class="d-flex justify-content-center">
                                        <input type="hidden" name="product_id" value="2">
                                        <input class="form-control form-control-sm text-center me-1" type="number" name="kolicina" value="1" min="1" style="width: 64px;">
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">OK</button>
                                    </form>
                                </td>
                                <td class="text-end fw-bold text-nowrap">38.249 RSD</td>
                                <td class="pe-3 text-end">
                                    <form action="/cart" method="POST">
                                        <input type="hidden" name="product_id" value="2">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">&times;</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- STAVKA 3 -->
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <img src="https://placehold.co/80x80?text=Mis" class="rounded border me-3" width="64" height="64" alt="Logitech miš">
                                        <div>
                                            <a href="#" class="text-dark text-decoration-none fw-semibold">Logitech MX Master 3S</a>
                                            <div class="small text-muted">Bežični miš</div>
                                            <small class="text-success">Na stanju</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">12.499 RSD</td>
                                <td class="text-center">
                                    <form action="/cart" method="POST" class="d-flex justify-content-center">
                                        <input type="hidden" name="product_id" value="3">
                                        <input class="form-control form-control-sm text-center me-1" type="number" name="kolicina" value="2" min="1" style="width: 64px;">
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">OK</button>
                                    </form>
                                </td>
                                <td class="text-end fw-bold text-nowrap">24.998 RSD</td>
                                <td class="pe-3 text-end">
                                    <form action="/cart" method="POST">
                                        <input type="hidden" name="product_id" value="3">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">&times;</button>
                                    </form>
                                </td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="/products" class="btn btn-outline-secondary">&larr; Nastavi kupovinu</a>
                <form action="/cart" method="POST">
                    <button class="btn btn-outline-danger" type="submit">Isprazni korpu</button>
                </form>
            </div>
        </div>

        <!-- REZIME PORUDŽBINE -->
        <div class="col-lg-4">
            <div class="card card-body">
                <h5 class="mb-3">Rezime porudžbine</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Proizvodi (4 kom)</span>
                    <span>112.996 RSD</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Popust</span>
                    <span class="text-danger">-6.750 RSD</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Dostava</span>
                    <span class="text-success">Besplatna</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-bold">Ukupno za plaćanje</span>
                    <span class="fs-4 fw-bold">106.246 RSD</span>
                </div>

                <form action="#" method="GET" class="mb-3">
                    <label class="form-label small text-muted" for="kupon">Kupon za popust</label>
                    <div class="input-group">
                        <input class="form-control" type="text" name="kupon" id="kupon" placeholder="Unesite kod">
                        <button class="btn btn-outline-secondary" type="submit">Primeni</button>
                    </div>
                </form>

                <a href="#" class="btn btn-warning w-100 btn-lg">Nastavi na plaćanje</a>
                <small class="text-muted text-center mt-2">Besplatna dostava za porudžbine preko 5.000 RSD</small>
            </div>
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
