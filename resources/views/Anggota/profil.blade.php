<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<h3>Profil Anggota</h3>

<form method="POST" action="/profil/update">
@csrf
<input class="form-control mb-2" name="nama" value="{{ $data['nama'] }}">
<input class="form-control mb-2" name="nim" value="{{ $data['nim'] }}">
<button class="btn btn-primary">Update</button>
<a href="/logout" class="btn btn-danger">Logout</a>
</form>
</div>