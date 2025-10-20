<!DOCTYPE html>
<html>
<head>
    <title>Artikel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Tambahan CSS untuk bagian bawah */
        .bottom-center {
            text-align: center;
            margin: 40px 0;
        }

        .bottom-center p {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .bottom-center a {
            text-decoration: none;
            color: #0066cc;
            font-weight: bold;
        }

        .bottom-center a:hover {
            text-decoration: underline;
            color: #003399;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <div id="container">
            <header><img src="assets/img/headat.jpg" alt="Header"></header>
            
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="artikel.php" class="active">Artikel</a></li>
                    <li><a href="#">Profil</a>
                        <ul class="submenu">
                            <li><a href="hubungikami.php">Hub Kami</a></li>
                            <li><a href="profil.php">Tentang Kami</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <content>
                <article>
                    <h2 style="text-align:center;">Profil Kami</h2>
                    <p style="text-align:center;">Berisi Profil dan Informasi Tentang Kami.</p>

                    <!-- Tambahan konten bisa di sini -->
                </article>

                <!-- Bagian teks di bawah halaman -->
                <div class="bottom-center">
                    <a href="index.php">← Kembali ke Beranda</a>
                </div>
            </content>

            <footer>
                <div id="column">
                    <h2>LAYANAN</h2>
                    E-Mail<br>
                    E-Learning <br>
                    E-Jurnal<br>
                    Digital Library<br>
                    Portal SIA<br>
                    SI-Selma<br>
                    SI-Dahlia
                </div>

                <div id="column">
                    <h2>Business Hour</h2>
                    Silahkan hubungi pesbangnis UINSU telp 064123123 pada
                    jam kerja atau email <a href="#">pusbangnis@uinsu.ac.id</a>
                </div>

                <div id="column">
                    <h2>Head Office</h2>
                    Jl. Willem Iskandar, Pasar V, Medan Estate<br>
                    Tel : +62-61-6615683<br>
                    Email : humas@uinsu.ac.id
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
