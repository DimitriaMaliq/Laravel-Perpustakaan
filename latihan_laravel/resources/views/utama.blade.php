<!DOCTYPE html>
<html>
    <head>
        <title>Tutorial Laravel 11 : #7 Template Blade Laravel</title>
    </head>
    
    <body>


        <header>
            <h2>Blog Dimitria</h2>
            <nav>
                <a href="/blog">home</a>
                |
                <a href="/blog/tentang">tentang</a>
                |
                <a href="/blog/kontak">kontak</a>
            </nav>
        </header>
        <hr/>
        <br/>
        <br/>

        <!-- bagian judul halaman blog -->
        <h3> @yield('judul_halaman') </h3>

        <!-- bagian konten blog -->
        @yield('konten')

        <br/>
        <br/>
        <hr/>
        <footer>
            <p>&copy; <a href="https://www.instagram.com/dv.mit?igsh=NGFkd2s0NDV2Ym1r&utm_source=qr">Instagram Dimitria</a>. 2020</p>
        </footer>
    </body>
</html>