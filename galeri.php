<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gallery</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="ll.css">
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
          <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="program.php">Program</a></li>
          <li class="nav-item"><a class="nav-link" href="galeri.php">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Gallery -->
  <div class="container py-5">
    <h2 class="text-center mb-5 fw-bold">Galeri Sekolah</h2>

    <div class="row g-4">
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri1.jpg" alt="Galeri 1" class="card-img-top">
            <div class="overlay">Kegiatan 1</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri2.jpg" alt="Galeri 2" class="card-img-top">
            <div class="overlay">Kegiatan 2</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri3.jpg" alt="Galeri 3" class="card-img-top">
            <div class="overlay">Kegiatan 3</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri4.jpg" alt="Galeri 4" class="card-img-top">
            <div class="overlay">Kegiatan 4</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri5.jpg" alt="Galeri 5" class="card-img-top">
            <div class="overlay">Kegiatan 5</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-6">
        <div class="card gallery-card h-100">
          <div class="gallery-img-wrapper">
            <img src="gambar/galeri6.jpg" alt="Galeri 6" class="card-img-top">
            <div class="overlay">Kegiatan 6</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>