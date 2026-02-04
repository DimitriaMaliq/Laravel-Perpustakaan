<!DOCTYPE html> 
<html> 
    <head> 
        <link rel ="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}">
        <title>Tutorial CRUD Pada Laravel</title> 
    </head> 
    
    <body> 
        <h2>
           
        </h2> 
        <h3>Data Siswa</h3> 
        <a href="/siswa"> Kembali</a> 
        <br/> 
        <br/> 
        
        <form action="/siswa/store" method="post" class="form-floating mb-3" > 
            
            {{ csrf_field() }} 
            NIS     <input type="text" name="nis" required="required" class="form-control"> 
            <br /> 
            Nama    <input type="text" name="nama" required="required" class="form-control"> 
            <br /> 
            Kelas   <input type="text" name="kelas" required="required" class="form-control"> 
            <br /> 
            Alamat  <textarea name="alamat" required="required" class="form-control"></textarea> 
            <br /> 
            HP      <input type="number" name="hp" required="required" class="form-control"> 
            <br /> 
            <input type="submit" value="Simpan Data" class="btn btn-primary"> 
        </form> 
    </body> 
</html>