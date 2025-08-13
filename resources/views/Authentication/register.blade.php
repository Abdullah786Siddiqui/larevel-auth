<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="max-width: 450px; width: 100%;">
      <div class="card-body p-4">
        <h3 class="card-title text-center mb-4 fw-bold">Register</h3>
        <form method="POST" action="{{route('register')}}">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name"  autofocus /> @error('name')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email"  />
             @error('email')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control"  name="password" id="password" placeholder="Enter password"  />
             @error('password')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
          <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <input type="password" class="form-control" name="password_confirmation"  id="password_confirmation" placeholder="Confirm password"  />
               @error('password_confirmation')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
          <p class="text-end">create Account <a href="{{route('showlogin')}}">Login</a></p>

          <button type="submit" class="btn btn-primary w-100 fw-semibold">Register</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
