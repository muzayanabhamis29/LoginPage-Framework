<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center">Login HMI</h3>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="text" name="username" class="form-control mb-2" placeholder="Username">
        <input type="password" name="password" class="form-control mb-3" placeholder="Password">
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>