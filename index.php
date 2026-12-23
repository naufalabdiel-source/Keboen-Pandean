<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Keboen Pandean</title>
    <link rel="icon" href="img/Keboenpandean-removebg-preview.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Keboen Pandean</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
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
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#aboutme">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
            <!-- Tombol Theme Switcher -->
            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <button id="darkBtn" class="btn btn-dark" title="Dark Mode">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button id="lightBtn" class="btn btn-danger" title="Light Mode">
                <i class="bi bi-sun-fill"></i>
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
        <div
          class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between text-center text-sm-start"
        >
          <img
            src="img/Keboenpandean-removebg-preview.png"
            class="img-fluid"
            width="300"
            alt="Logo Keboen Pandean"
          />
          <div>
            <h1 class="fw-bold">Mengenal Lebih Dekat Kegiatan di Keboen Pandean</h1>
            <h4>
              Edukasi pertanian terpadu, peternakan, dan catatan aktivitas harian kebun kami.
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
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          if ($hasil && $hasil->num_rows > 0) {
            while ($row = $hasil->fetch_assoc()) {
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img
                src="img/<?= htmlspecialchars($row['gambar']) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($row['judul']) ?>"
              />
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
                <p class="card-text">
                  <?= htmlspecialchars($row['isi']) ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"
                  ><?= htmlspecialchars($row['tanggal']) ?></small
                >
              </div>
            </div>
          </div>
          <!-- col end -->
          <?php
            }
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- Schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-4">schedule</h1>
        <div class="row g-3 justify-content-center">
          <!-- Senin -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Senin</h5>
                <p class="card-text text-secondary small">
                  Pemeriksaan rutin kondisi kesehatan bibit dan pemberian nutrisi cair hidroponik pagi hari.
                </p>
              </div>
            </div>
          </div>

          <!-- Selasa -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Selasa</h5>
                <p class="card-text text-secondary small">
                  Pembersihan dan sanitasi area kandang penghangat bibit ayam.
                </p>
              </div>
            </div>
          </div>

          <!-- Rabu -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Rabu</h5>
                <p class="card-text text-secondary small">
                  Perawatan pruning daun tanaman melon di greenhouse dan koordinasi edukasi wisata.
                </p>
              </div>
            </div>
          </div>

          <!-- Kamis-Jumat -->
          <div class="col-6 col-sm-8">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Kamis-Jumat</h5>
                <p class="card-text text-secondary small">
                  Monitoring kelembapan tanah lahan terbuka, persiapan media tanam baru, dan evaluasi logistik harian.
                </p>
              </div>
            </div>
          </div>

          <!-- Sabtu -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Sabtu</h5>
                <p class="card-text text-secondary small">
                  Penerimaan kunjungan edu-wisata, open farm, dan pemanenan buah siap konsumsi.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Schedule end -->

    <!-- About Me begin -->
    <section id="aboutme" class="p-5 bg-success-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 text-center pb-4">About Me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
          <div class="flex-shrink-0">
            <img
              src="img/gambar naufal.jpeg"
              alt="Profile Photo"
              class="rounded-circle img-fluid border border-3 border-white shadow"
              style="width: 200px; height: 200px; object-fit: cover;"
            />
          </div>
          <div class="text-center text-sm-start" style="max-width: 600px;">
            <p id="aboutText" class="fs-5 text-secondary mb-0">
              Halo! Saya pengembang dan pengelola digital di <strong>Keboen Pandean</strong>. Berfokus pada pengembangan sistem pertanian terpadu, edukasi wisata kebun, serta pengelolaan media komunikasi untuk membagikan catatan aktivitas harian dan pengalaman edukatif di kebun kami.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- About Me end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/nfllabdielss?mdxt=MTBiM2w0enJ1c2c3OQ%3D%3D&utm_source=qr">
          <i class="bi bi-instagram h2 p-2 text-dark"></i>
        </a>
        <a href="https://www.tiktok.com/@naufalabdiels?_r=1&_t=ZS-9Ap5m4PrGrs">
          <i class="bi bi-tiktok h2 p-2 text-dark"></i>
        </a>
        <a href="https://wa.me/+6282132099053">
          <i class="bi bi-whatsapp h2 p-2 text-dark"></i>
        </a>
      </div>
      <div>
        Naufal Abdiel Suryalaksono © 2026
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

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      function updateTime() {
        const waktu = new Date();
        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }
      setInterval(updateTime, 1000);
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

    <!-- Ubah Gaya Tema  -->
    <script type="text/javascript">
      const darkBtn = document.getElementById("darkBtn");
      const lightBtn = document.getElementById("lightBtn");

      const heroSection = document.getElementById("hero");
      const gallerySection = document.getElementById("gallery");
      const aboutSection = document.getElementById("aboutme");
      const aboutText = document.getElementById("aboutText");
      const cards = document.querySelectorAll(".card");
      const footerIcons = document.querySelectorAll("footer i");

      darkBtn.addEventListener("click", function () {
        document.body.classList.add("bg-dark", "text-white");
        document.body.classList.remove("bg-white", "text-dark");

        [heroSection, gallerySection, aboutSection].forEach((sec) => {
          if (sec) {
            sec.classList.remove("bg-success-subtle");
            sec.classList.add("bg-secondary", "text-white");
          }
        });

        aboutText?.classList.remove("text-secondary");
        aboutText?.classList.add("text-white");

        cards.forEach((card) => {
          card.classList.add("bg-dark", "text-white", "border-secondary");
        });

        footerIcons.forEach((icon) => {
          icon.classList.remove("text-dark");
          icon.classList.add("text-white");
        });
      });

      lightBtn.addEventListener("click", function () {
        document.body.classList.remove("bg-dark", "text-white");
        document.body.classList.add("bg-white", "text-dark");

        [heroSection, gallerySection, aboutSection].forEach((sec) => {
          if (sec) {
            sec.classList.remove("bg-secondary", "text-white");
            sec.classList.add("bg-success-subtle");
          }
        });

        aboutText?.classList.remove("text-white");
        aboutText?.classList.add("text-secondary");

        cards.forEach((card) => {
          card.classList.remove("bg-dark", "text-white", "border-secondary");
        });

        footerIcons.forEach((icon) => {
          icon.classList.remove("text-white");
          icon.classList.add("text-dark");
        });
      });
    </script>
  </body>
</html>