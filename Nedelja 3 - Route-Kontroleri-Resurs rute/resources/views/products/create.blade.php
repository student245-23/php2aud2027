<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novi proizvod</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin.html">Prodavnica · Admin</a>
        <a class="btn btn-outline-light btn-sm" href="index.html">Pogledaj sajt</a>
    </div>
</nav>

<div class="container py-4" style="max-width:800px">

    <h1 class="h3 mb-4">Novi proizvod</h1>

    <div class="alert alert-danger">
        <strong>Podaci nisu ispravni.</strong>
        <ul class="mb-0">
            <li>Polje naziv je obavezno.</li>
            <li>Cena mora biti veća od 0.</li>
        </ul>
    </div>

    <form action="{{ route("products.store") }}" method="POST" enctype="multipart/form-data" class="card card-body">

        <div class="mb-3">
            <label for="naziv" class="form-label">Naziv *</label>
            <input type="text" class="form-control is-invalid" id="naziv" name="naziv" value="">
            <div class="invalid-feedback">Polje naziv je obavezno.</div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kategorija_id" class="form-label">Kategorija *</label>
                <select class="form-select" id="kategorija_id" name="kategorija_id">
                    <option value="">-- izaberi --</option>
                    <option value="1">Laptopovi</option>
                    <option value="2">Telefoni</option>
                    <option value="3" selected>Televizori</option>
                    <option value="4">Audio</option>
                    <option value="5">Gaming</option>
                    <option value="6">Bela tehnika</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="brend" class="form-label">Proizvođač *</label>
                <input type="text" class="form-control" id="brend" name="brend" value="Samsung">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="cena" class="form-label">Cena (RSD) *</label>
                <input type="number" class="form-control is-invalid" id="cena" name="cena" value="-5">
                <div class="invalid-feedback">Cena mora biti veća od 0.</div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="stara_cena" class="form-label">Stara cena (RSD)</label>
                <input type="number" class="form-control" id="stara_cena" name="stara_cena">
                <div class="form-text">Popuni samo ako je proizvod na akciji.</div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="kolicina" class="form-label">Količina na stanju *</label>
                <input type="number" class="form-control" id="kolicina" name="kolicina" value="10">
            </div>
        </div>

        <div class="mb-3">
            <label for="kratak_opis" class="form-label">Kratak opis (za karticu)</label>
            <input type="text" class="form-control" id="kratak_opis" name="kratak_opis" placeholder='43" · 4K UHD · Tizen · HDR10+'>
        </div>

        <div class="mb-3">
            <label for="opis" class="form-label">Opis</label>
            <textarea class="form-control" id="opis" name="opis" rows="5"></textarea>
        </div>

        <div class="mb-3">
            <label for="slika" class="form-label">Slika</label>
            <input type="file" class="form-control" id="slika" name="slika" accept="image/*">
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="aktivan" name="aktivan" value="1" checked>
            <label class="form-check-label" for="aktivan">Prikazan u katalogu</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Sačuvaj</button>
            <a href="admin.html" class="btn btn-outline-secondary">Odustani</a>
        </div>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
