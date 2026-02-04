<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tutorial Laravel</h1>
    <a href ="https://www.agussuratna.net/category/laravel" target="_blank">
        ini webnya pa agus
    </a>

    
    <p> Nama: {{ $var_nama }} </p>
    <p> Koleksi Buku</p>
    <ul>
        @foreach ($var_buku as $b )
            <li>{{ $b }}</li>
        @endforeach
    </ul>
    
</body>
</html>