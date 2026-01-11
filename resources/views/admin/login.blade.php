<!DOCTYPE html>
<html>
<head>
    <title>Login Admin | Crackxuit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Login Admin Crackxuit</h2>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="/admin/login">
@csrf

<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button class="btn btn-dark">Login</button>
</form>

</body>
</html>
