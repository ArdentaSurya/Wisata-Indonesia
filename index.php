<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Wisata Indonesia</title>
        <link rel="icon" href="img/logo.webp">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        
        <style>
            
            .theme-btn{
                width: 38px;
                height: 38px;
                border: none;
                border-radius: 6px;
                font-size: 20px;
                cursor: pointer;
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .dark-btn {
                background-color: #1e1e1e;
            }

            .light-btn {
                background-color: #e63946;
            }

            .dark-mode {
                background-color: #111 !important;
                color: #fff !important;
            }

            .dark-mode a { color: #00eaff !important; }
            .dark-mode nav { background-color: #222 !important;}
            .dark-mode header { background-color: #222 !important;}
            .dark-mode .card { background-color: #333 !important; color: #fff !important;}
            .dark-mode .bg-success-subtle {
                background-color: #2f2f2f !important;
            }
        </style>
    </head>
    <body>
        <!-- nav begin -->
        <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">Wisata Indonesia</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#article">Article</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#schedule">Schedule</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#gallery">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#aboutme">About Me</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php" target="_blank">Login</a>
                        </li>
                        <li class="nav-item d-flex gap-2 ms-3">
                            <button id="darkBtn" class="theme-btn dark-btn">
                                <i class="moon ">🌙</i>
                            </button>
                            <button id="lightBtn" class="theme-btn light-btn">
                                <i class="sun">☀</i>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- nav end -->
        <!-- hero begin -->
        <section id="hero" class="text-center p-5 bg-success-subtle text-sm-start">
            <div class="container">
                <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                    <img src="img/balii.jpeg" class="img-fluid" width="300"/>
                    <div>
                        <h1 class="fw-bold display-4">
                            Nusa Penida, Provinsi Bali, Indonesia
                        </h1>
                        <h4 class="lead display-6">
                            Pulau sebelah tenggara Bali terkenal dengan keindahan alam yang dramatis
                        </h4>
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </div>
                </div>
            </div>
        </section>
        <!-- hero end -->
        <!-- article begin -->
        <section id="article" class="text-center p-5">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">Articles</h1>
                <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                    <?php
                        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                        $hasil = $conn->query($sql); 
                        // print_r($hasil);
                        while ($row = $hasil->fetch_assoc()){
                    ?>
                    <!-- Coll Begin -->
                    <article class="col">
                        <div class="card h-100">
                            <img src="img/<?=$row["gambar"] ?>" height="500" class="object-fit-cover d-block w-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= $row["judul"] ?></h5>
                                <p class="card-text"><?= $row["isi"] ?></p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary"><?= $row["tanggal"] ?></small>
                            </div>
                        </div>
                    </article>
                    <!-- Coll Begin End -->
                    <?php 
                        }
                    ?>
                </div>
            </div>
        </section>
        <section id="schedule" class="text-center p-5">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3 ">Schedule</h1>
                <div class="row-cols-lg-4 row row-cols-1 row-cols-md-2 g-5 justify-content-between">
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-book h2 p-2 text-drak"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Membaca</h5>
                                <p class="card-text">
                                    Menambah wawasan setiap pagi sebelum beraktivitas
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-laptop h2 p-2 text-drak"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Menulis</h5>
                                <p class="card-text">
                                    Mencatat setiap pengalaman harian dijurnal pribadi.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-people h2 p-2 text-drak"></i></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Diskusi</h5>
                                <p class="card-text">
                                    Bertukar ide dengan teman dalam kelompok belajar.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-bicycle h2 p-2 text-drak"></i></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Olahraga</h5>
                                <p class="card-text">
                                    Menjaga Kesehatan dengan bersepeda sore hari.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-film h2 p-2 text-drak"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Movie</h5>
                                <p class="card-text">
                                    Menonton film yang bagus di bioskop.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-40">
                            <div>
                                <a href=""></a> <i class="bi bi-bag h2 p-2 text-drak"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Belanja</h5>
                                <p class="card-text">
                                    Membeli kebutuhan bulanan disupermarket.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- hero end -->
        <!-- article begin -->
        <section id="gallery" class="text-center p-5 bg-success-subtle">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">Gallery</h1>
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        <?php
                        $sql = "SELECT * FROM gallery ORDER BY tanggal DESC";
                        $result = $conn->query($sql);
                        $active = "active";
                        while ($row = $result->fetch_assoc()) {
                        ?>
                            <div class="carousel-item <?= $active ?>">
                                <div class="row justify-content-center">
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="ratio ratio-4x3">
                                                <img 
                                                    src="img/<?= $row['gambar']; ?>"
                                                    class="img-fluid object-fit-cover"
                                                    alt="<?= $row['deskripsi']; ?>"
                                                >
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text"><?= $row['deskripsi']; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                            $active = "";
                        }
                        ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </section>

        <section id="aboutme" class="text-center p-5 bg-danger-subtle">
            <div class="accordion" id="accordionExample">
                <div class="accordio">
                    <h1 class="fw-bold display-4 pb-3 ">About Me</h1>
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Accordion Item #1
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the first item's accordion body.</strong> It is shown by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Accordion Item #2
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the second item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Accordion Item #3
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>This is the third item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- gallery end -->
        <!-- footer begin -->
        <footer class="text-center p-5">
            <div>
                <a href="https://www.instagram.com/wisata_indonesia"><i class="bi bi-instagram h2 p-2 text-drak"></i></a>
                <a href="https://twitter.com/wisataindonesia"><i class="bi bi-twitter h2 p-2 text-drak"></i></a>
                <a href="https://wa.me/+62812685577"><i class="bi bi-whatsapp h2 p-2 text-drak"></i></a>
            </div>
            <div>
                Ardenta Surya Mahendra &copy; 2025
            </div>
        </footer>
        <!-- footer end -->
        <!-- Tombol Back to Top -->
        <button
            id="backToTop"
            class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
        >
            <i class="bi bi-arrow-up" title="Back to Top"></i>
        </button>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script type="text/javascript">
            function tampilWaktu(){
                const waktu = new Date();
                const tanggal = waktu.getDate();
                const bulan = waktu.getMonth();
                const tahun = waktu.getFullYear();
                const jam = waktu.getHours();
                const menit = waktu.getMinutes();
                const detik = waktu.getSeconds();

                const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

                const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
                const jam_full = jam + ":" + menit + ":" + detik;

                document.getElementById("tanggal").innerHTML = tanggal_full;
                document.getElementById("jam").innerHTML = jam_full;
            }

            setInterval(tampilWaktu, 1000);
        </script>
        <script type="text/javascript"> 
            const backToTop = document.getElementById("backToTop");

            window.addEventListener("scroll", function () {
                if (window.scrollY > 300) {
                    backToTop.classList.remove("d-none");
                    backToTop.classList.add("d-block");
                } else {
                    backToTop.classList.remove("d-block");
                    backToTop.classList.add("d-none");
                }
            });

            backToTop.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
            });
        </script>

        <script>
            document.getElementById("darkBtn").onclick = function () {
                document.body.classList.add("dark-mode");
            };
            document.getElementById("lightBtn").onclick = function () {
                document.body.classList.remove("dark-mode");
            };
        </script>
    </body>
</html>