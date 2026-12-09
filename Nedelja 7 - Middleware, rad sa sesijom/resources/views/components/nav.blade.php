<div class="bg-dark">
    <div class="container">
        <ul class="nav">
            <li class="nav-item"><a class="nav-link text-white" href="{{ route("products.index") }}">Pocetna</a></li>

            @if(session()->has("user") && session()->get("user")["isAdmin"])
                <li class="nav-item"><a class="nav-link text-white" href="{{ route("products.create") }}">Unos proizvoda</a></li>
            @endif

            @if(!session()->has("user"))
                <li class="nav-item"><a class="nav-link text-white" href="{{ route("users.register") }}">Registracija</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="{{ route("users.login") }}">Login</a></li>
            @else
                <li class="nav-item"><a class="nav-link text-white" href="{{ route("users.logout") }}">Logout</a></li>
            @endif
        </ul>
    </div>
</div>
