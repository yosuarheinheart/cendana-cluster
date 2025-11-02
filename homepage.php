<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- Meta -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thames Cluster</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.0/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
    <link rel="icon" href="img/camera.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" />

    <!-- Script -->
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />


    <!-- CSS -->
    <style type="text/css">
      .dropdown:hover .dropdown-menu {
        display: block;
      }

      video {
      min-width: 100vw;
      min-height: 100vh;
      }

      .overlay {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: #000000;
      }
      .carousel inner-img {
        transition-timing-function:  5s;
      }

      body {
      min-width: 100vw;
      min-height: 100vh;
      }

      .overlay {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: #fff;
      }

      .map-responsive{
        overflow:hidden;
        padding-bottom:50%;
        position:relative;
        height:0;
      }

    .map-responsive iframe{
        left:0;
        top:0;
        height:100%;
        width:100%;
        position:absolute;
     }

     .floating{
          position:fixed;
          width:60px;
          height:60px;
          bottom:40px;
          right:40px;
          background-color:#25d366;
          color:#FFF;
          border-radius:50px;
          text-align:center;
          font-size:30px;
          box-shadow: 2px 2px 3px #999;
          z-index:100;
        }

        .float-button{
          margin-top:16px;
        }   

        .footer {
    background-color: #f8f9fa;
    padding: 20px 0;
    font-size: 16px;
}

.footer .footer-title {
    font-weight: bold;
    margin-bottom: 10px;
}

.footer address {
    font-style: normal;
    line-height: 1.6;
}

.footer ul {
    padding: 0;
    list-style: none;
}

.footer ul li {
    margin-bottom: 10px;
}

.social-icons a {
    color: #333;
    margin-right: 15px;
    font-size: 20px;
    text-decoration: none;
}

.social-icons a:hover {
    color: #007bff;
}

.text-center small {
    color: #777;
}

@media (max-width: 768px) {
    .footer .col-md-3, .footer .col-md-6 {
        text-align: center;
        margin-bottom: 20px;
    }
    .social-icons {
        justify-content: center;
    }
}
    </style>
  </head>
  <a href="https://api.whatsapp.com/send/?phone=6281342496884&text=HaloMins&type=phone_number&app_absent=0" class="floating" target="_blank"
  data-aos="zoom-in" data-aos-duration="1000">
    <i class="fa fa-whatsapp float-button"></i>
  </a>
    <nav class="navbar fixed-top navbar-expand-lg navbar-dark p-md-3">
      <div class="container">
          <div class="collapse" id="navbarToggleExternalContent">
            <div class="bg-dark p-4">
            </div>
          </div>
        <a class="navbar-brand" href="https://www.umn.ac.id/" target="_blank">
          <img src="img/logo.png" width="30" height="30" class="d-inline-block align-top" alt="Logo Thames CLuster" />
          Thames Cluster
        </a>
        <button class="navbar-toggler" type="button"data-bs-toggle="collapse" data-bs-target="#navbarNav"
         aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="ms-auto navbar-nav">
                <!-- Hanya tombol Register/Login -->
                <li class="nav-item">
                    <a class="btn btn-primary" href="user_login.php">Register/Login</a>
                </li>
            </ul>
</div>
</div>
  </nav> 
    <!-- End Navbar -->

    <!-- Awal banner -->
    <video src="../ProjectDWH/video/Intro.mp4" autoplay loop muted></video>
    <div class="overlay">
        <strong><h1 style="font-size: 100px;">WELCOME</h1></strong>
        <strong><h5 style="font-size:50px;">Cluster Thames Website</h5></strong>
        <p>Connecting Neighbors, Empowering Trade, Strengthening Community.</p>
        <br>

  </div>
    </div>
    <!-- Akhir banner -->

   <!-- Judul main content 1 -->
   <section class="p-5 text-center" id="features" style="background-color:#ffffff">
   <div class="container my-5 d-grid gap-4">
    <h3 style="text-align:center;" data-aos="fade-down" data-aos-duration="1700">What you're looking for?</h3>
  <!-- Akhir judul main content 1 -->

  <!-- Awal Card Artikel -->
  <div class="container marketing">
    <div class="row text-center">
      <div class="col-md-3">
        <img src="img/maid.jpg" class="bd-placeholder-img rounded" width="140" height="140" alt="Jasa" />
        <h2 class="fw-normal">Jasa</h2>
      </div>
      <div class="col-md-3">
        <img src="img/kuliner.jpg" class="bd-placeholder-img rounded" width="140" height="140" alt="Kuliner" />
        <h2 class="fw-normal">Kuliner</h2>
      </div>
      <div class="col-md-3">
        <img src="img/fashion.jpg" class="bd-placeholder-img rounded" width="140" height="140" alt="Fashion" />
        <h2 class="fw-normal">Fashion</h2>
      </div>
      <div class="col-md-3">
        <img src="img/car.jpg" class="bd-placeholder-img rounded" width="140" height="140" alt="Kendaraan" />
        <h2 class="fw-normal">Kendaraan</h2>
      </div>
    </div>
</div>
  
  <!-- Akhir Card Artikel -->

    <!-- Awal script scroll -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
      var nav = document.querySelector('nav');

      window.addEventListener('scroll', function () {
        if (window.pageYOffset > 100) {
          nav.classList.add('bg-dark', 'shadow');
        } else {
          nav.classList.remove('bg-dark', 'shadow');
        }
      });
    </script>
    <!-- Akhir Script Scroll -->


    
    <!-- Awal Testimoni -->
    <section id="learn" class="p-5  text-dark text-center text-sm-start">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-md p-5">
            <h2 style="font-family:'Gotham'; font-weight:400;" data-aos="fade-down" data-aos-duration="2000">Jansen Wiratama, S.Kom., M.Kom.</h2>
            <p data-aos="fade-down" data-aos-duration="1500">CEO of Thames Cluster</p>
            <p class="lead" data-aos="fade-up" data-aos-duration="1500">
              Thames is the best cluster in Gading Serpong. This can be seen from the combination of exterior and interior available. 
              The majority of residents are also very actively involved in the community. Not only that, the various results of interactions between residents 
              are also extraordinary and as director, I am proud of the positive transformation that continues continuously in this cluster.
            </p>
          </div>
          <div class="col-lg d-none d-lg-block" data-aos="fade-left" data-aos-duration="1500">
            <img src="img/pakjansen.jpeg" class="img-fluid" width="400" height="400"
              class="rounded mx-auto d-block" alt="Pak Jansen"/>
          </div>
        </div>
      </div>
    </section>
    <!-- Akhir Testimoni -->

    
    <!-- Awal Stay -->
    <section id="learn" class="p-5 text-dark text-center text-sm-start">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-md p-5">
            <h1 style="font-family:'sans-serif'; font-weight:500;" data-aos="fade-down" data-aos-duration="1000";>Lookup for our location  </h1>
            <p class="lead my-4" data-aos="fade-up" data-aos-duration="1000">
              <i class="bi bi-geo-alt"></i>
                <a data-aos="fade-up" data-aos-duration="1000">Jalan Scientia Boulevard Gading, 
                  Curug Sangereng, Serpong, Kabupaten 
                  Tangerang, Banten 15810</a>
                  <br>
                  <a data-aos="fade-up" data-aos-duration="1000"><i class="bi bi-telephone"></i>
                    (021) 54220808</a>
                    <br>
                  <a data aos="fade-up" data-aos-duration="1000"><i class="bi bi-envelope"></i>
                    cs@thamescluster.id</a>
                  
            </p>
          </div>
          <div class="col-lg d-none d-lg-block" data-aos="fade-left" data-aos-duration="1000">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15864.631449575278!2d106.5861167!3d-6.2429161!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fdc0cb120bc7%3A0xb02238b8fa2c0ca6!2sCendana%20Cove%20Karawaci!5e0!3m2!1sid!2sid!4v1733453450199!5m2!1sid!2sid"  width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                  </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Akhir Stay -->
    
      <!--Our video-->
<section id="learn" class="p-5  text-dark text-center text-sm-start" style="background-color:#f3f5f6">
  <div class="row align-items-center justify-content-between mx-2">
    <h1 style="font-family:'sans-serif'; font-weight:500;" data-aos="fade-down" data-aos-duration="1000">Cluster Tour</h1>
  <iframe width="560" height="700" src="https://www.youtube.com/embed/yV5RUNA2mNg?si=RzTLM6SSMsrY5ux5" title="Cluster Tour" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen data-aos="fade-up" data-aos-duration="1500"></iframe>
</section>


   <!-- Awal Footer -->
<footer class="footer bg-light py-4">
    <div class="container">
        <div class="row">
            <!-- Bagian Kiri - Nama Cluster -->
            <div class="col-md-3">
                <h4 class="footer-title">Thames Cluster</h4>
                <ul class="list-unstyled">
                    <li>About Us</li>
                    <li>Visit Us</li>
                    <li>Customer Help</li>
                </ul>
            </div>

            <!-- Bagian Tengah - Alamat -->
            <div class="col-md-6">
                <h5 class="footer-title">Alamat Kami</h5>
                <address>
                    Jalan Scientia Boulevard Gading,<br>
                    Curug Sangereng, Serpong,<br>
                    Kabupaten Tangerang, Banten 15810
                </address>
            </div>

            <!-- Bagian Kanan - Kontak dan Media Sosial -->
            <div class="col-md-3">
                <ul class="list-unstyled">
                    <li><i class="bi bi-phone"></i> (0411) 3652910</li>
                    <li><i class="bi bi-envelope"></i> cs@cluster.ac.id</li>
                    <li><i class="bi bi-whatsapp"></i> 081342496844</li>
                </ul>

                <!-- Ikon Sosial Media -->
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Bagian Bawah Footer - Copyright -->
        <div class="text-center mt-3">
            <small>©Copyright 2024 ║ @thamescluster</small>
        </div>
    </div>
</footer>
<!-- Akhir Footer -->

<!-- FontAwesome CDN untuk ikon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

          <!-- Akhir Footer -->

    <!-- Animation -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init({
      once: true,
    });
  </script>
  </body>
</html>

<!-- Online untuk menampilkan website dengan animasi :) -->
<!-- Made By Kelompok 2 - Kelas A -->