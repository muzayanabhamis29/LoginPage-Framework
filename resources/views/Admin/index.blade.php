<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3>Dashboard Admin</h3>
<a href="/admin/create" class="btn btn-success mb-3">+ Tambah</a>
<a href="/logout" class="btn btn-danger mb-3">Logout</a>

<table class="table table-bordered">
<tr><th>Nama</th><th>NIM</th><th>Email</th><th>Aksi</th></tr>

@foreach($data as $i => $d)
<tr>
<td>{{ $d['nama'] }}</td>
<td>{{ $d['nim'] }}</td>
<td>{{ $d['email'] }}</td>
<td>
<a href="/admin/edit/{{$i}}" class="btn btn-warning btn-sm">Edit</a>
<a href="/admin/delete/{{$i}}" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
@endforeach
</table>
</div>