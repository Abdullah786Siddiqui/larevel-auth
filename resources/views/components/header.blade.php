<header class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <!-- Brand -->
    <a href="/" class="navbar-brand fw-bold">
      <svg class="bi me-2" width="32" height="32" fill="currentColor" aria-label="Bootstrap">
        <use xlink:href="#bootstrap"></use>
      </svg>
      MyWebsite
    </a>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="#">FAQs</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
      </ul>

      <!-- Search -->
      {{-- <form class="d-flex me-3" role="search">
        <input class="form-control form-control-dark bg-transparent border-light text-white" 
               type="search" placeholder="Search..." aria-label="Search">
      </form> --}}

      <!-- Auth Buttons -->
      <div class="d-flex align-items-center">
        @auth
          <p class="text-white fw-semibold mt-2 px-3">Welcome, {{ Auth::user()->name }}!</p>
        <a href="{{route('logout')}}" class="btn btn-danger fw-semibold">Logout</a>     
        @else
        <a href="{{ route('showlogin') }}" class="btn btn-outline-light me-2">Login</a>
        <a href="{{ route('showregister') }}" class="btn btn-warning fw-semibold">Sign Up</a>
        @endauth
      </div>
    </div>
  </div>
</header>
