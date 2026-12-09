@extends("layout")


@section("content")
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
                <form class="card card-body" action="{{ route("products.index") }}" method="GET">
                    <h6>Kategorija</h6>

                    <select class="form-select mb-3" name="kategorija">
                        <option value="">Sve kategorije</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request()->input("kategorija") == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <h6>Proizvođač</h6>
                    @foreach($brands as $b)
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="brend[]" value="{{$b->id}}" id="b1"><label class="form-check-label" for="b1">{{ $b->name }}</label></div>

                    @endforeach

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
                    <h1 class="h4 mb-0">Televizori <span class="text-muted fs-6">({{$productsCount}} proizvoda)</span></h1>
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
                                <a href="show.html"><img src="{{ asset("storage/" . $p->image) }}" class="card-img-top p-3" alt="Samsung 43 TV"></a>
                                <div class="card-body d-flex flex-column">
                                    <a href="show.html" class="card-title text-dark text-decoration-none fw-semibold">{{ $p->name }}</a>
                                    <small class="text-muted mb-2">{{ $p->description }}</small>

                                    @if($p->is_active)
                                        <small class="text-success mb-2">Na stanju</small>
                                    @else
                                        <small class="text-danger mb-2">Nije na stanju</small>
                                    @endif
                                    <div class="mt-auto">
                                        <div class="text-muted text-decoration-line-through small">{{ $p->old_price }} RSD</div>
                                        <div class="fs-4 fw-bold mb-2">{{ $p->price }} RSD</div>
                                        <button onclick="addToCart({{ $p->id }})" class="btn btn-warning w-100">Dodaj u korpu</button>
                                        @if(session()->has("user") && session()->get("user")["isAdmin"])
                                            <form method="POST" action="{{route("products.destroy", $p->id)}}">
                                                @method('DELETE')
                                                <input type="submit" value="Obrisi">
                                            </form>
                                        @endif

                                        @if(session()->has("user") && session()->get("user")["isAdmin"])
                                            <a href="{{ route("products.edit", $p->id) }}" class="btn btn-warning btn-sm">Izmena</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- STRANIČENJE: ?strana=N, ostali query parametri ostaju -->
                <nav class="mt-4">
                    {{ $products->links() }}
                </nav>

            </div>
        </div>
    </div>
@endsection

@section("additionalScripts")
    <script>
        function addToCart(id) {
            $.ajax({
                url : "/cart",
                data: { productId : id },
                dataType: "json",
                method: "POST",
                success: function() {
                    alert("Uspesno dodato u korpu.")

                    let currentCount = document.querySelector("#cart").innerHTML;

                    document.querySelector("#cart").innerHTML = Number(currentCount) + 1
                },
                error: function() {
                    alert("Greska prilikom dodavanja proizvoda u korpu.")
                }
            })
        }
    </script>
@endsection
