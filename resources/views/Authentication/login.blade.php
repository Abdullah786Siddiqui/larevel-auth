<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="max-width: 400px; width: 100%;">
      <div class="card-body p-4">
        <h3 class="card-title text-center mb-4 fw-bold">Login</h3>
        <form action="{{route('login')}}" method="POST" >
        
        @csrf
          <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email"  autofocus />
            @error('email')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password"  />
            @error('password')
   <p class="text-danger fw-smibold">{{$message}}</p>
   @enderror
          </div>
         
          <p class="text-end">create Account <a href="{{route('showregister')}}">Register</a></p>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Login</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
