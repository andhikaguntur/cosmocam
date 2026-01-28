<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cosmocam | Capture The Universe With Lenses</title>
    <link rel="stylesheet" href="css/Landstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/cosmocam.png">
</head>

<body>

    <!-- Navbar Start -->
    <nav class="navbar">
        <div class="navbar-logo">
            <a href="#">
                <img src="img/cosmocam.png" alt="">
                <h1>Cosmocam</h1>
            </a>
        </div>

        <div class="navbar-nav">
            <a href="#">Home</a>
            <a href="#about">About</a>
            <a href="#product">Product</a>
            <div class="dropdown">
                <button onclick="myFunction()" class="dropbtn">Article</button>
                <div id="myDropdown" class="dropdown-content">
                    <a href="https://glints.com/id/lowongan/teknik-dasar-fotografi/" target="_blank">Teknik Fotografi</a>
                    <a href="https://www.isi.ac.id/tag/pameran-fotografi/" target="_blank">Pameran Foto</a>
                    <a href="https://www.freelancer.co.id/job-search/photography/" target="_blank">Freelance Fotografi</a>
                </div>
            </div>
            <a href="#contact">Contact</a>
            <a href="adminpanel/loginpage.php" class="navbar-login-btn">Login</a>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Hero Section Start -->
    <section class="hero" id="home">
        <main class="content">
            <h1>Abadikan Momen Semesta Melalui <span>Lensa</span> Kamera</h1>
            <p>Dengan teknologi inovatif dan desain futuristik, kami menghadirkan kamera dan lensa yang siap menemani
                perjalanan anda untuk mendapatkan momen dengan kualitas gambar terbaik.</p>
            <a href="#product" class="cta">Lihat Produk</a>
        </main>
    </section>
    <!-- Hero Section End -->

    <!-- About Section Start -->
    <section class="about" id="about">
        <h2>Tentang <span>Kami</span></h2>

        <div class="row">
            <div class="about-img">
                <img src="img/about.jpg" alt="About Cosmocam">
            </div>
            <div class="content">
                <h3>Siapa Cosmocam?</h3>
                <p>Cosmocam adalah perusahaan yang bergerak di bidang fotografi dan teknologi optik.
                    Kami menghadirkan berbagai produk kamera, lensa, dan aksesoris dengan kualitas tinggi untuk
                    mendukung kebutuhan fotografer profesional maupun pecinta fotografi. Lebih dari sekadar penyedia
                    perangkat, Cosmocam
                    juga menawarkan layanan purna jual terpercaya serta program edukasi melalui workshop dan seminar
                    fotografi.</p>
            </div>
        </div>
    </section>
    <!-- About Section End -->

    <!-- Vision & Mission Section Start -->
    <section class="about" id="mission">
        <h2>Visi <span>&</span> Misi</h2>

        <div class="row">
            <div class="content">
                <h3>Visi</h3>
                <p>Menjadi perusahaan kamera dan optik terdepan yang menghadirkan inovasi teknologi serta menginspirasi
                    dunia melalui setiap bidikan sebuah kamera.</p>
            </div>
            <div class="content">
                <h3>Misi</h3>
                <ul>
                    <li>Menghadirkan produk kamera, lensa, dan aksesoris dengan kualitas terbaik untuk semua kalangan.
                    </li>
                    <li>Memberikan layanan purna jual yang profesional, cepat, dan terpercaya.</li>
                    <li>Mengembangkan edukasi fotografi melalui workshop, seminar, dan komunitas kreatif.</li>
                    <li>Mendorong inovasi berkelanjutan dengan teknologi ramah lingkungan dan desain modern.</li>
                    <li>Menjadi mitra terpercaya bagi fotografer, kreator, dan pecinta visual di seluruh dunia.</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Vision & Mission Section End -->

    <!-- Profile Section Start -->
    <section id="profile" class="profile">
        <div class="container">
            <h2>Profil <span>Perusahaan</span></h2>

            <div class="row">
                <div>
                    <div class="profile-card">
                        <i class="bi bi-award"></i>
                        <h3 class="profile-card-title">Keunggulan Kami</h3>
                        <p>
                            Memiliki tenaga ahli tersertifikasi, teknologi optik mutakhir, desain ergonomis,
                            kualitas gambar profesional, serta jaringan distribusi global.
                        </p>
                    </div>
                </div>

                <div>
                    <div class="profile-card">
                        <i class="bi bi-briefcase-fill"></i>
                        <h3 class="profile-card-title">Pengalaman</h3>
                        <p>
                            Lebih dari 15 tahun menghadirkan kamera dan lensa, dipercaya fotografer,
                            videografer, dan instansi media di berbagai negara.
                        </p>
                    </div>
                </div>

                <div>
                    <div class="profile-card">
                        <i class="bi bi-trophy-fill"></i>
                        <h3 class="profile-card-title">Penghargaan</h3>
                        <p>
                            Best Camera Innovation 2023, Excellence in Optical Design 2022,
                            Official Partner World Photography Expo sejak 2020.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Profile Section End -->


    <!-- Product Section Start -->
    <section id="product" class="product">
        <h2>Produk <span>&</span> Layanan</h2>

        <div class="row">
            <div class="product-card">
                <img class="product-card-img" src="img/product/cam.jpg" alt="Camera">
                <h3 class="product-card-title"> Kamera dan Aksesoris </h3>
                <p>Cosmocam menghadirkan kamera digital, lensa, dan aksesoris fotografi yang dirancang untuk berbagai
                    kebutuhan, mulai dari kamera mirrorless ringan, lensa serbaguna, hingga aksesoris pendukung seperti
                    tripod dan tas.</p>

            </div>
            <div class="product-card">
                <img class="product-card-img" src="img/product/service.jpg" alt="Service Center">
                <h3 class="product-card-title"> Service Center </h3>
                <p>Melalui Cosmocare, kami menyediakan layanan purna jual yang andal, mulai dari garansi resmi, servis
                    kamera dan lensa, hingga program tukar tambah perangkat lama.</p>

            </div>
            <div class="product-card">
                <img class="product-card-img" src="img/product/edu.jpg" alt="Education">
                <h3 class="product-card-title"> Komunitas dan Edukasi </h3>
                <p>Cosmocam tidak hanya menjual kamera, tapi juga membangun komunitas. Lewat CosmoAcademy, kami
                    menghadirkan seminar, workshop fotografi, dan program edukasi digital.</p>

            </div>
        </div>
    </section>
    <!-- Product Section End -->

    <!-- Galery Section Start -->
    <section id="galery" class="galery">
        <h2>Galeri <span>Perusahaan</span></h2>

        <div class="row">
            <div class="galery-card">
                <img class="galery-card-img" src="img/galery/toko.jpg" alt="Camera">

            </div>
            <div class="galery-card">
                <img class="galery-card-img" src="img/galery/kantor.jpg" alt="Service Center">

            </div>
            <div class="galery-card">
                <img class="galery-card-img" src="img/galery/komunitas.jpg" alt="Education">

            </div>
        </div>
    </section>
    <!-- Galery Section End -->

    <!-- Client Section Start -->
    <section class="client" id="client">
        <h2>Klien <span>Kami</span></h2>

        <div class="row">
            <div class="content">
                <div class="client-img">
                    <img style="margin-top: 50px;" src="img/marvel.png" alt="Client">
                </div>
            </div>
            <div class="client-img">
                <img src="img/disney.png" alt="Client">
            </div>
        </div>
    </section>
    <!-- Client Section End -->

    <!-- Event Section Start -->
    <section id="event" class="event">
        <h2>Acara <span>Mendatang</span></h2>
        <div class="row">
            <?php
            include 'connect.php';
            $result = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal DESC");
            while ($row = mysqli_fetch_assoc($result)) :
            ?>
                <div class="event-card">
                    <img class="event-card-img" src="img/event/<?= $row['gambar']; ?>" alt="Event">
                    <h3 class="event-card-title"><?= $row['judul']; ?></h3>
                    <h4 class="event-card-sub-title">- <?= date('d F Y', strtotime($row['tanggal'])); ?> -</h4>
                    <p><?= $row['deskripsi']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    </div>
    </section>
    <!-- Event Section End -->

    <!-- Contact Section Start -->
    <section id="contact" class="contact">
        <h2>Contact <span>Us</span></h2>

        <div class="row">
            <div class="contact-card">
                <i class="fa-solid fa-phone"></i>
                <h3 class="contact-card-title">Telepon</h3>
                <p>+62 812-3456-7890</p>
            </div>
            <div class="contact-card">
                <i class="fa-regular fa-envelope"></i>
                <h3 class="contact-card-title">Email</h3>
                <p>cosmocam@support.com</p>
            </div>
            <div class="contact-card">
                <i class="fa-brands fa-whatsapp"></i>
                <h3 class="contact-card-title">WhatsApp</h3>
                <p><a href="https://wa.me/6281234567890" target="_blank">Chat via WA</a></p>
            </div>
        </div>
        <div class="contact-iframe">
            <iframe src="https://www.google.com/maps?q=Jakarta&output=embed" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>
    <!-- Contact Section End -->

    <!-- Footer Start -->
    <footer>
        <div class="socials">
            <a href="https://instagram.com/cosmocam" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://facebook.com/cosmocam" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://wa.me/6281234567890" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="mailto:cosmocam@support.com"><i class="fa-regular fa-envelope"></i></a>
        </div>
        <div class="address" style="margin: 10px 0; color: #888;">
            <i class="fa-solid fa-location-dot"></i> Jakarta, Indonesia
        </div>
        <div class="credit">
            <p>Created by <a href="#contact">Andhika Guntur Ramadan</a> | &copy; 2025 Cosmocam.</p>
        </div>
    </footer>
    <!-- Footer End -->

    <script>
        function myFunction() {
            document.getElementById("myDropdown").classList.toggle("show");
        }
        window.onclick = function(event) {
            if (!event.target.matches('.dropbtn')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                var i;
                for (i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>

</body>

</html>