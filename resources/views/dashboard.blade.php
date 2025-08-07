<!DOCTYPE html>
<html lang="en">
<head>
  <title>RUSSEL - Premium Hoodies</title>
  <link href="https://fonts.googleapis.com/css2?family=Russo+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}"> <!-- ✅ ini yang dipakai -->
</head>

<body>

<header>
      <div class="container">
  <div class="navbar">
    <a href="{{ url('/dashboard') }}" class="logo">RUSSEL</a>
    <nav>
      <a href="{{ url('/dashboard') }}">Home</a>
      <a href="{{ url('/service') }}">Service</a>
      <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/cek-resi') }}">Cek Resi & Status</a>

    </nav>
<!-- Ikon kanan: profil dan logout -->
    <div class="icons" style="display: flex; gap: 10px; align-items: center;">
      <!-- Profil -->
      <a href="{{ url('/profile') }}" title="Profil">
        <i class="fas fa-user"></i>
      </a>

      <!-- Logout -->
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="background: none; border: none; cursor: pointer;" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </button>
      </form>
    </div>
  </div>
</div>
</header>

<main>
          <div class="container">
  <h1>Welcome to Our RUSSEL COLECTION</h1>
  <p>Explore our collection of hoodies.</p>
  <img src="{{ asset('images/3.jpg') }}" alt="Hoodie Image" class="product-image" />
  <a href="{{ url('/produk') }}" class="small-shop-button">Shop Now</a>

  <section class="services-section">
    <h2>Our Services</h2>
    <div class="services-list">
      <div class="service-item">
        <i class="fas fa-layer-group service-icon"></i>
        <div class="service-title">Quality Material</div>
        <div class="service-desc">Bahan premium yang lembut dan tahan lama, nyaman dipakai seharian.</div>
      </div>
      <div class="service-item">
        <i class="fas fa-star service-icon"></i>
        <div class="service-title">Exclusive Design</div>
        <div class="service-desc">Desain keren dan unik yang bikin kamu standout di keramaian.</div>
      </div>
      <div class="service-item">
        <i class="fas fa-shipping-fast service-icon"></i>
        <div class="service-title">Fast Delivery</div>
        <div class="service-desc">Pengiriman cepat & terpercaya langsung ke depan pintu rumahmu.</div>
      </div>
      <div class="service-item">
        <i class="fas fa-sync-alt service-icon"></i>
        <div class="service-title">Easy Returns</div>
        <div class="service-desc">Retur gampang kalau barang gak sesuai, tanpa ribet.</div>
      </div>
    </div>
  </section>

  <section class="about-section">
    <h2>About Us</h2>
    <p>
      RUSSEL didirikan dengan semangat menciptakan hoodie berkualitas tinggi yang pas buat kamu yang mau tampil beda dan nyaman.  
      Kami fokus ke material premium, desain eksklusif, dan layanan pelanggan yang ramah dan cepat.
    </p>
  </section>

  <section class="testimonial-section">
    <h2>Customer Testimonials</h2>
    <div class="testimonial-cards">
      <div class="testimonial-card">
        <p>"Hoodienya mantap banget, bahan lembut dan awet! Gak nyesel beli di RUSSEL."</p>
        <div class="author">- Dimas P.</div>
      </div>
      <div class="testimonial-card">
        <p>"Pengiriman cepat, pelayanan ramah. Desainnya juga unik, jadi sering dapet pujian."</p>
        <div class="author">- Nisa R.</div>
      </div>
      <div class="testimonial-card">
        <p>"Retur barang gampang dan tanpa ribet, ini bikin nyaman banget buat beli online."</p>
        <div class="author">- Andi W.</div>
      </div>
    </div>
  </section>

  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>

    <div class="faq-item">
      <h3>Apakah bahan hoodie ini nyaman dipakai sehari-hari?</h3>
      <div class="faq-answer">
        <p>Ya, kami menggunakan bahan premium yang lembut dan tahan lama, cocok untuk penggunaan harian.</p>
      </div>
    </div>
    <div class="faq-item">
      <h3>Berapa lama waktu pengiriman?</h3>
      <div class="faq-answer">
        <p>Pengiriman biasanya memakan waktu 3-5 hari kerja tergantung lokasi.</p>
      </div>
    </div>
    <div class="faq-item">
      <h3>Apa kebijakan retur barang?</h3>
      <div class="faq-answer">
        <p>Kamu bisa retur barang dalam 7 hari jika ada cacat atau tidak sesuai pesanan, tanpa ribet.</p>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="social-icons">
    <i class="fab fa-instagram"></i>
    <a href="https://www.instagram.com/RUSSELSTORE" target="_blank">@RUSSELSTORE</a>
  </div>
</footer>

<a href="https://chat.whatsapp.com/KSuHemRm8ZaCm8nz50U6oU" class="chat-bubble" onclick="toggleChat()">
  <i class="fas fa-comment-alt"></i>
  Obrolan
</a>
</div>

<script>
  // Toggle chat popup
  function toggleChat() {
    const chatPopup = document.getElementById('chat-popup');
    chatPopup.style.display = (chatPopup.style.display === 'block') ? 'none' : 'block';
  }

  // FAQ toggle
  document.querySelectorAll('.faq-item h3').forEach(item => {
    item.addEventListener('click', () => {
      const parent = item.parentElement;
      parent.classList.toggle('active');
    });
  });
</script>

</body>
</html>
