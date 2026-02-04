<!DOCTYPE html>
<html>
    <head>
        <link rel ="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}">
        <title>Tutorial Membuat CRUD Pada Laravel 11</title>
    </head>

    <body>
        <h3>Data Siswa</h3>

        <a href="/siswa/tambah">Tambah Siswa</a>

        <table border="1" class="table table-bordered">
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>HP</th>
                <th>Aksi</th>
            </tr>

            @foreach($datasiswa as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->alamat }}</td>
                <td>{{ $s->hp }}</td>
                <td>
                    <a href="/siswa/edit/{{ $s->id }}">Edit</a>
                    |
                    <a href="/siswa/hapus/{{ $s->id }}">Hapus</a>
                </td>
            </tr>
            @endforeach
        </table>
    </body>
</html>