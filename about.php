<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Sekolah</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar navbar-light" style="background-color: #e3f2fd;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">SekolahKita</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="program.php">Program</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-about d-flex align-items-center text-center text-white">
    <div class="container">
      <h1 class="fw-bold">Tentang Sekolah Kami</h1>
      <p class="lead">Mencetak generasi unggul, berkarakter, dan siap menghadapi masa depan</p>
    </div>
  </section>

  <!-- Tentang Sekolah -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">Profil Sekolah</h2>
      <p class="text-center mx-auto" style="max-width: 800px;">
        SekolahKita adalah lembaga pendidikan yang berkomitmen untuk memberikan pembelajaran terbaik
        bagi siswa dengan mengutamakan pengetahuan, keterampilan, dan akhlak mulia.
        Kami percaya bahwa pendidikan adalah kunci untuk membentuk masa depan yang lebih baik.
      </p>
    </div>
  </section>

  <!-- Visi & Misi -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">Visi & Misi</h2>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card shadow h-100">
            <div class="card-body">
              <h4 class="fw-bold">Visi</h4>
              <p>Menjadi sekolah unggulan yang mencetak generasi cerdas, kreatif, dan berakhlak mulia.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow h-100">
            <div class="card-body">
              <h4 class="fw-bold">Misi</h4>
              <ul>
                <li>Meningkatkan kualitas pembelajaran yang inovatif.</li>
                <li>Membentuk karakter siswa yang disiplin dan tangguh.</li>
                <li>Menumbuhkan budaya literasi, teknologi, dan seni.</li>
                <li>Menjalin kerjasama dengan masyarakat dan dunia industri.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
  // Data Guru & Staff disimpan dalam array
  $guru = [
    [
      "nama" => "Bapak faisal",
      "mapel" => "Guru Matematika",
      "foto" => "gambar/guru1.jpg"
    ],
    [
      "nama" => "Ibu Sinta",
      "mapel" => "Guru Bahasa Indonesia",
      "foto" => "gambar/guru2.jpg"
    ],
    [
      "nama" => "Bapak Rudi",
      "mapel" => "Guru Informatika",
      "foto" => "gambar/guru3.jpg"
    ],

    [
      "nama" => "Bapak isal",
      "mapel" => "Guru Matematika",
      "foto" => "gambar/guru1.jpg"
    ],





  ];
  ?>

  <!-- Tim / Guru -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">Guru & Staff</h2>
      <div class="row g-4">

        <?php foreach ($guru as $g): ?>
          <div class="col-md-4 col-sm-6">
            <div class="card shadow h-100 text-center">
              <img src="<?= $g['foto'] ?>" class="card-img-top" alt="<?= $g['nama'] ?>">
              <div class="card-body">
                <h5 class="fw-bold"><?= $g['nama'] ?></h5>
                <p><?= $g['mapel'] ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>


  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 SekolahKita. All Rights Reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>