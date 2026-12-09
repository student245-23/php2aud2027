@extends("layout")

@section("content")
    <div class="container py-4" style="max-width:600px">

        <h1 class="h3 mb-4">Registracija</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route("users.do-register") }}" method="POST" class="card card-body">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label">Ime</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label">Prezime</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Korisničko ime</label>
                <input type="text" class="form-control" id="username" name="username">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Lozinka</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">Potvrda lozinke</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Registruj se</button>

            <p class="mt-3 mb-0">Već imate nalog? <a href="/login">Prijavite se</a></p>
        </form>
    </div>

@endsection
