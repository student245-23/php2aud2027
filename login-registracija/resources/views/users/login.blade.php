@extends("layout")

@section("content")
    <div class="container py-4" style="max-width:450px">

        <h1 class="h3 mb-4">Prijava</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session()->has("error"))
            <div class="alert alert-danger">
                {{ session("error") }}
            </div>
        @endif

        <form action="{{ route("users.do-login") }}" method="POST" class="card card-body">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Lozinka</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>

            <button type="submit" class="btn btn-primary">Prijavi se</button>

            <p class="mt-3 mb-0">Nemate nalog? <a href="/register">Registrujte se</a></p>
        </form>

    </div>
@endsection
