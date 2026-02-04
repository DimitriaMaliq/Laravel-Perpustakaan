<!DOCTYPE html>
<html>
    <head>
        <title>Tutorial CRUD Pada Laravel</title>
    </head>

    <body>
        <h3>Edit Siswa</h3>
        <a href="/siswa"> Kembali</a>
        <br/>
        <br/>
        
        @foreach($datasiswa as $s)
        <form action="/siswa/update" method="post">
            {{ csrf_field() }}
            <input type="hidden" name="id" value="{{ $s->id }}"> 
            <br/>
            NIS <input type="text" required="required" name="nis" value="{{ $s->nis }}"> 
            <br/>
            Nama <input type="text" required="required" name="nama" value="{{ $s->nama }}"> 
            <br/>
            Kelas <input type="text" required="required" name="kelas" value="{{ $s->kelas }}"> 
            <br/>
            Alamat <textarea required="required" name="alamat">{{ $s->alamat }}</textarea> 
            <br/>
            HP <input type="number" required="required" name="hp" value="{{ $s->hp }}"> <br/>
            <input type="submit" value="Simpan Data">

        </form>
        
        @endforeach
    </body>
</html>