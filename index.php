<?php
require_once 'config.php';

// Ambil data layanan dari database
$services = [];
try {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika terjadi error, gunakan data default
    $services = [
        ['title' => 'Konsultasi Gratis', 'description' => 'Tim profesional siap membantu Anda memilih mobil yang tepat', 'icon' => '✅'],
        ['title' => 'Test Drive', 'description' => 'Pengalaman mengemudi langsung dengan mobil pilihan', 'icon' => '✅'],
        ['title' => 'After Sales', 'description' => 'Layanan purna jual terbaik untuk kenyamanan Anda', 'icon' => '✅']
    ];
}

// Ambil data penjualan untuk grafik
$salesData = [];
try {
    $stmt = $pdo->query("SELECT month, sales_actual, sales_target FROM sales_data ORDER BY id");
    $salesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika terjadi error, gunakan data default
    $salesData = [
        ['month' => 'Jan', 'sales_actual' => 50, 'sales_target' => 40],
        ['month' => 'Feb', 'sales_actual' => 52, 'sales_target' => 45],
        ['month' => 'Mar', 'sales_actual' => 48, 'sales_target' => 50],
        ['month' => 'Apr', 'sales_actual' => 60, 'sales_target' => 55],
        ['month' => 'Mei', 'sales_actual' => 75, 'sales_target' => 60],
        ['month' => 'Jun', 'sales_actual' => 85, 'sales_target' => 70],
        ['month' => 'Jul', 'sales_actual' => 92, 'sales_target' => 80],
        ['month' => 'Agu', 'sales_actual' => 88, 'sales_target' => 85],
        ['month' => 'Sep', 'sales_actual' => 78, 'sales_target' => 90],
        ['month' => 'Okt', 'sales_actual' => 95, 'sales_target' => 95],
        ['month' => 'Nov', 'sales_actual' => 110, 'sales_target' => 100],
        ['month' => 'Des', 'sales_actual' => 125, 'sales_target' => 110]
    ];
}

// Konversi data penjualan ke format JSON untuk JavaScript
$salesDataJson = json_encode($salesData);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UrbanTorque – Pameran & Penjualan Mobil Premium</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- AOS CSS untuk animasi scroll -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>

<!-- Di bagian sebelum </body> di index.php, tambahkan: -->
<script>
// Data untuk chart dari database PHP
const initialChartData = {
    products: <?php 
        $productData = [];
        try {
            $stmt = $pdo->query("SELECT name, sales_count FROM products ORDER BY sales_count DESC");
            $productData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($productData);
        } catch (Exception $e) {
            echo '[]';
        }
    ?>,
    brands: <?php 
        $brandData = [];
        try {
            $stmt = $pdo->query("SELECT brand, sales_count FROM brand_sales ORDER BY sales_count DESC");
            $brandData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($brandData);
        } catch (Exception $e) {
            echo '[]';
        }
    ?>
};

// Fungsi untuk inisialisasi chart dengan data dari database
function initChartsWithDatabaseData() {
    // 1. Update Product Sales Chart
    if (window.productChart && initialChartData.products.length > 0) {
        const productNames = initialChartData.products.map(p => p.name);
        const productSales = initialChartData.products.map(p => parseInt(p.sales_count) || 0);
        
        productChart.data.labels = productNames;
        productChart.data.datasets[0].data = productSales;
        productChart.update();
    }
    
    // 2. Update Brand Market Share Chart
    if (window.brandChart && initialChartData.brands.length > 0) {
        const brandNames = initialChartData.brands.map(b => b.brand);
        const brandSales = initialChartData.brands.map(b => parseInt(b.sales_count) || 0);
        
        brandChart.data.labels = brandNames;
        brandChart.data.datasets[0].data = brandSales;
        brandChart.update();
    }
}

// Panggil saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(initChartsWithDatabaseData, 500); // Tunggu chart selesai diinisialisasi
});
</script>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#home">
      <!-- Logo lingkaran dengan gambar -->
      <div class="logo-circle me-2">
        <img src="img/urbantorque2.jpg" alt="UrbanTorque Logo" class="logo-img">
      </div>
      <span class="fw-bold fs-3 text-dark">UrbanTorque</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="navbarNav" class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link fw-semibold active" href="#home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold" href="#products">Produk</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold" href="#promo">Promo</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold" href="#about">Tentang</a></li>
          <li class="nav-item"><a class="nav-link fw-semibold" href="#contact">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Carousel -->
  <section id="home" class="pt-5">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" class="d-block w-100" alt="Mobil Impian Menantimu">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="display-4 fw-bold text-white">Mobil Impian Menantimu</h1>
            <p class="lead text-white">Temukan koleksi terbaik dari merk premium</p>
            <a href="#products" class="btn btn-light btn-lg mt-3">Lihat Koleksi</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2025&q=80" class="d-block w-100" alt="Kenyamanan & Performa">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="display-4 fw-bold text-white">Kenyamanan & Performa</h1>
            <p class="lead text-white">Kendaraan yang sesuai gaya hidup modern</p>
            <a href="#promo" class="btn btn-light btn-lg mt-3">Promo Terbaru</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1964&q=80" class="d-block w-100" alt="Teknologi Terkini">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="display-4 fw-bold text-white">Teknologi Terkini</h1>
            <p class="lead text-white">Inovasi otomotif untuk masa depan</p>
            <a href="#about" class="btn btn-light btn-lg mt-3">Pelajari Lebih</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" class="d-block w-100" alt="Siap Melayani Anda">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="display-4 fw-bold text-white">Siap Melayani Anda</h1>
            <p class="lead text-white">Hubungi kami untuk konsultasi & pemesanan</p>
            <a href="#contact" class="btn btn-light btn-lg mt-3">Kontak Sekarang</a>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- Produk / Koleksi Section -->
  <section id="products" class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold mb-3">Koleksi Mobil Unggulan</h2>
        <p class="text-muted">Temukan mobil premium pilihan terbaik kami</p>
      </div>
      <div class="row g-4">
        <!-- Mobil 1 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/LC 300.jpg" class="card-img-top" alt="Land Cruiser 300">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold">Land Cruiser 300</h5>
              <p class="card-text text-muted">SUV tangguh untuk segala medan dengan performa luar biasa.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 2.1 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobil 2 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/s500 png.jpg" class="card-img-top" alt="Mercedes-Benz S 500">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold"> Mercedes-Benz S 500</h5>
              <p class="card-text text-muted">Elegan dan performa tinggi dengan desain ikonik.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 3.9 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobil 3 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/evogue.jpg" class="card-img-top" alt="Range Rover Evogue">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold">Range Rover Evogue</h5>
              <p class="card-text text-muted">Mewah dan bertenaga dengan teknologi canggih.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 2.3 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobil 4 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/lexus RX 350 sport.jpg" class="card-img-top" alt="LEXUS RX350">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold">LEXUS RX350</h5>
              <p class="card-text text-muted">SUV mewah dengan teknologi canggih dan kenyamanan maksimal.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 1.6 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobil 5 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/gr 86.jpg" class="card-img-top" alt="TOYOTA GR86">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold">TOYOTA GR86</h5>
              <p class="card-text text-muted">Mobil dengan desain futuristik dan performa sporty.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 1.2 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobil 6 -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="card-img-wrapper">
              <img src="img/urus.jpg" class="card-img-top" alt="Lamborgini Urus">
            </div>
            <div class="card-body text-center d-flex flex-column">
              <h5 class="card-title fw-bold">Lamborgini Urus</h5>
              <p class="card-text text-muted">SUV sport dengan performa luar biasa dan handling presisi.</p>
              <div class="mt-auto">
                <p class="fw-bold text-primary fs-4 mb-2">Rp 9 Miliar</p>
                <a href="#contact" class="btn btn-primary btn-lg">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Promo Section -->
  <section id="promo" class="py-5">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold mb-3">Promo Terbaru</h2>
        <p class="text-muted">Jangan lewatkan penawaran spesial dari kami</p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
          <div class="promo-card p-5 text-center">
            <h3 class="fw-bold mb-3">🎉 Diskon Spesial Akhir Tahun 2025! 🎉</h3>
            <p class="fs-5 mb-4">Dapatkan potongan harga hingga <span class="fw-bold text-primary">Rp 150 Juta</span> untuk pembelian semua mobil premium</p>
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="promo-feature">
                  <h5 class="fw-bold">DP Ringan</h5>
                  <p class="text-muted">Mulai dari 10%</p>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="promo-feature">
                  <h5 class="fw-bold">Bunga Special</h5>
                  <p class="text-muted">Fixed 4.5% per tahun</p>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="promo-feature">
                  <h5 class="fw-bold">Gratis Asuransi</h5>
                  <p class="text-muted">1 Tahun All Risk</p>
                </div>
              </div>
            </div>
            <div class="mt-4">
              <p class="text-muted mb-3">Promo berlaku hingga <span class="fw-bold">31 Desember 2025</span></p>
              <a href="#contact" class="btn btn-warning btn-lg fw-bold">Dapatkan Penawaran</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-5 bg-dark text-white">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h2 class="fw-bold mb-4">Tentang UrbanTorque</h2>
          <p class="mb-4">
            UrbanTorque adalah platform pameran mobil premium terkemuka di Indonesia yang menghadirkan berbagai merk terbaik dari seluruh dunia.
          </p>
          <p class="mb-4">
            Dengan pengalaman lebih dari 15 tahun di industri otomotif, kami berkomitmen untuk memberikan pelayanan terbaik dan pengalaman berbelanja mobil yang tak terlupakan.
          </p>
          <div class="row">
            <div class="col-6">
              <h4 class="fw-bold text-primary counter" data-target="15">0</h4>
              <p class="text-muted">Tahun Pengalaman</p>
            </div>
            <div class="col-6">
              <h4 class="fw-bold text-primary counter" data-target="5000">0</h4>
              <p class="text-muted">Pelanggan Puas</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
          <div class="about-features">
            <?php foreach ($services as $service): ?>
            <div class="feature-item mb-4">
              <h5 class="fw-bold"><?php echo $service['icon'] . ' ' . htmlspecialchars($service['title']); ?></h5>
              <p class="text-muted"><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      
      <!-- Chart Section -->
      <div class="row mt-5">
        <div class="col-12">
          <h3 class="fw-bold text-center mb-4">Statistik Penjualan & Analisis</h3>
          <div class="chart-container">
            <canvas id="salesChart"></canvas>
          </div>
          
          <div class="charts-grid">
            <div class="chart-wrapper">
              <div style="position: relative; height: 300px;">
                <canvas id="monthlyChart"></canvas>
              </div>
            </div>
            <div class="chart-wrapper">
              <div style="position: relative; height: 300px;">
                <canvas id="brandChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
  <div class="container">

    <!-- ALERT AJAX -->
    <div id="contact-alert" style="display:none;" class="alert"></div>

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold mb-3">Kontak & Pemesanan</h2>
      <p class="text-muted">Hubungi kami untuk informasi dan pemesanan</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="row">

          <!-- Contact Info -->
          <div class="col-md-6 mb-4" data-aos="fade-right" data-aos-delay="100">
            <div class="contact-info h-100 p-4 bg-white rounded shadow-sm">
              <h4 class="fw-bold mb-4">Info Kontak</h4>

              <div class="contact-item mb-3">
                <h6 class="fw-bold">📍 Alamat</h6>
                <p class="text-muted">Jl. Sudirman Kav. 25, Jakarta Selatan</p>
              </div>

              <div class="contact-item mb-3">
                <h6 class="fw-bold">📞 Telepon</h6>
                <p class="text-muted">(021) 1234-5678</p>
              </div>

              <div class="contact-item mb-3">
                <h6 class="fw-bold">✉️ Email</h6>
                <p class="text-muted">info@urbantorque.co.id</p>
              </div>

              <div class="contact-item">
                <h6 class="fw-bold">🕒 Jam Operasional</h6>
                <p class="text-muted">Senin - Minggu: 08.00 - 20.00 WIB</p>
              </div>
            </div>
          </div>

          <!-- Contact Form -->
          <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
            <form class="p-4 bg-white rounded shadow-sm h-100" id="contactForm">

              <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@domain.com" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="tel" name="phone" class="form-control" placeholder="08xx-xxxx-xxxx" required>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Mobil</label>
                <select name="car_model" class="form-select" required>
                  <option value="">-- Pilih Mobil --</option>

                  <!-- Dropdown otomatis dari database -->
                  <?php
                  $cars = $pdo->query("SELECT name FROM products WHERE is_active = 1 ORDER BY name ASC");
                  foreach ($cars as $car):
                  ?>
                    <option value="<?= htmlspecialchars($car['name'], ENT_QUOTES) ?>">
                      <?= htmlspecialchars($car['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Pesan / Catatan</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Tulis pesan atau pertanyaan Anda..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="contact-submit">
                Kirim Pesan
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-0">© 2025 UrbanTorque Indonesia – Semua Hak Dilindungi</p>
        </div>
        <div class="col-md-6 text-md-end">
          <div class="social-links">
            <a href="#" class="text-white me-3">Facebook</a>
            <a href="#" class="text-white me-3">Instagram</a>
            <a href="#" class="text-white">Twitter</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  
  <!-- Custom JavaScript Files -->
  <script src="script.js"></script>
<!-- Data untuk grafik dari PHP -->
<script>
  // Data penjualan dari database PHP
  const salesDataFromPHP = <?php echo $salesDataJson; ?>;
  
  // Fungsi untuk memperbarui grafik dengan data dari database
  function updateChartsWithDatabaseData() {
    if (salesDataFromPHP && salesDataFromPHP.length > 0) {
      const salesChart = Chart.getChart('salesChart');
      if (salesChart) {
        const months = salesDataFromPHP.map(item => item.month);
        const actual = salesDataFromPHP.map(item => item.sales_actual);
        const target = salesDataFromPHP.map(item => item.sales_target);
        
        salesChart.data.labels = months;
        salesChart.data.datasets[0].data = actual;
        salesChart.data.datasets[1].data = target;
        salesChart.update();
      }
    }
  }
  
  document.addEventListener('DOMContentLoaded', function() {
    updateChartsWithDatabaseData();
  });
</script>

  <script>
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("contactForm");
  const alertBox = document.getElementById("contact-alert");
  const submitBtn = document.getElementById("contact-submit");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    alertBox.style.display = "none";
    submitBtn.disabled = true;
    submitBtn.textContent = "Mengirim...";

    let formData = new FormData(form);

    fetch("submit_contact.php", {
      method: "POST",
      body: formData,
    })
    .then((res) => res.json())
    .then((data) => {
      submitBtn.disabled = false;
      submitBtn.textContent = "Kirim Pesan";

      if (data.success) {
        alertBox.style.display = "block";
        alertBox.className = "alert alert-success";
        alertBox.textContent = data.message;
        form.reset();
      } else {
        alertBox.style.display = "block";
        alertBox.className = "alert alert-danger";
        alertBox.textContent = data.message;
      }
    })
    .catch((err) => {
      submitBtn.disabled = false;
      submitBtn.textContent = "Kirim Pesan";
      alertBox.style.display = "block";
      alertBox.className = "alert alert-danger";
      alertBox.textContent = "Terjadi kesalahan jaringan.";
    });
  });

});
</script>
<!-- Tambahkan script ini di bagian bawah sebelum </body> -->

<script>
// Update chart initialization di index.php
function initSalesChart() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Ambil data awal dari PHP
    const salesDataFromPHP = <?php echo $salesDataJson; ?>;
    const months = salesDataFromPHP.map(item => item.month);
    const actual = salesDataFromPHP.map(item => item.sales_actual);
    const target = salesDataFromPHP.map(item => item.sales_target);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Penjualan Aktual',
                    data: actual,
                    backgroundColor: 'rgba(13, 110, 253, 0.2)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Target Penjualan',
                    data: target,
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    tension: 0.4,
                    fill: false
                }
            ]
        },
        options: getChartOptions('Trend Penjualan Tahunan 2025')
    });
}

// Function untuk update chart dengan data baru
function updateChartData() {
    fetch('get_sales_data.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const salesChart = Chart.getChart('salesChart');
                if (salesChart) {
                    salesChart.data.datasets[0].data = data.sales_actual;
                    salesChart.data.datasets[1].data = data.sales_target;
                    salesChart.update();
                }
                
                // Update product chart
                const productChart = Chart.getChart('monthlyChart');
                if (productChart && data.product_sales) {
                    productChart.data.labels = data.product_sales.map(p => p.name);
                    productChart.data.datasets[0].data = data.product_sales.map(p => p.sales_count);
                    productChart.update();
                }
                
                // Update brand chart
                const brandChart = Chart.getChart('brandChart');
                if (brandChart && data.brand_sales) {
                    brandChart.data.labels = data.brand_sales.map(b => b.brand);
                    brandChart.data.datasets[0].data = data.brand_sales.map(b => b.sales_count);
                    brandChart.update();
                }
            }
        });
}

// Panggil saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    // Set interval untuk auto-refresh chart (opsional)
    setInterval(updateChartData, 30000); // Refresh setiap 30 detik
});
</script>
</body>

</html>
