<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-commerce</title>
  <link rel="icon" type="image/png" href="assets/img/brand-elements/favicon.png">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Space+Grotesk:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: "Open Sans", sans-serif;
      background-color: #fff;
      color: #333;
    }

    /* Navbar */
    header {
      background: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar-brand {
      font-family: "Space Grotesk", sans-serif;
      font-size: 1.5rem;
      color: #ff6600 !important;
    }

    .navbar-nav .nav-link {
      font-weight: 600;
      color: #333 !important;
      margin-right: 15px;
    }

    .navbar-nav .nav-link:hover {
      color: #ff6600 !important;
    }

    /* Hero Slider */
    .carousel-item img {
      height: 90vh;
      object-fit: cover;
      filter: brightness(75%);
    }

    .carousel-caption {
      bottom: 25%;
    }

    .carousel-caption h1 {
      font-size: 3rem;
      font-weight: 700;
      color: #fff;
      text-shadow: 2px 2px 8px #000;
    }

    /* About Section */
    #about {
      padding: 80px 0;
    }

    #about img {
      border-radius: 12px;
    }

    /* Services Section */
    #services {
      background-color: #f9f9f9;
      padding: 80px 0;
    }

    .service-card {
      transition: 0.3s;
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    /* Posts Section */
    #posts {
      padding: 80px 0;
    }

    .post-card img {
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      height: 200px;
      object-fit: cover;
    }

    /* Footer */
    footer {
      background-color: #222;
      color: #ccc;
      padding: 50px 0;
    }

    footer a {
      color: #ff6600;
      text-decoration: none;
    }

    footer a:hover {
      color: #fff;
    }

    .social-icons a {
      margin: 0 10px;
      font-size: 1.5rem;
      color: #ccc;
    }

    .social-icons a:hover {
      color: #ff6600;
    }

    /* Dropdown */

.dropdown:hover .dropdown-menu {

  display: block;

}



.dropdown-menu {

  display: none;

  position: absolute;

  top: 36px;

  left: 0;

  background-color: white;

  border-radius: 15px !important;

  padding: 15px 30px;

  box-shadow: 0 8px 16px rgba(0,0,0,0.1);

  z-index: 1000;

  min-width: 400px;

  width: 240px;

}



.dropdown-menu li {

  margin-bottom: 10px;

}



.dropdown-menu li:last-child {

  margin-bottom: 0;

}



.dropdown-menu a {

  background: none;

  padding: 5px 20px;

  color: #9e7132;

  font-weight: 500;

  display: block;

}

  .dropdown-menu {

    position: static;

    padding: 10px 0;

    width: 300px;

    box-shadow: none;

  }



  .dropdown:hover .dropdown-menu {

    display: none;

  }



  .dropdown .dropdown-menu {

    display: none;

  }



  .dropdown.show .dropdown-menu {

    display: block;

  }



  .dropdown > a::after {

    content: '\f078';

    font-family: FontAwesome;

    margin-left: 5px;

    display: none;

  }



  .dropdown > a {

    cursor: pointer;

  }



  .dropdown > a:hover + .dropdown-menu,

  .dropdown > .dropdown-menu:hover {

    display: block;

  }
  </style>
</head>

<body>

  <!-- ===== HEADER ===== -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
      <div class="container">
        <a class="navbar-brand" href="#">E-commerce</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#posts">Projects</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                  data-bs-toggle="dropdown" aria-expanded="false">
                  Products
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                  <?php if (!empty($products)) : ?>
                    <?php foreach ($products as $product) : ?>
                      <li>
                        <a class="dropdown-item" href="<?= base_url('product_list_view?file=' . urlencode($product->product_name)) ?>">
                          <?= $product->product_name ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  <?php else : ?>
                    <li><a class="dropdown-item text-muted" href="#">No Products Available</a></li>
                  <?php endif; ?>
                </ul>
              </li>


            <?php if (!$this->session->userdata('user_id')) : ?>
              <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
            <?php else : ?>
              <li class="nav-item"><a class="nav-link" href="<?= base_url('product') ?>">Add Product</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- ===== HERO SLIDER ===== -->
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="assets/img/slider1.jpg" class="d-block w-100" alt="Event Decor">
        <div class="carousel-caption">
          <h1>Transform Your Events with Elegance</h1>
        </div>
      </div>
      <div class="carousel-item">
        <img src="assets/img/slider2.jpg" class="d-block w-100" alt="Wedding Decor">
        <div class="carousel-caption">
          <h1>Creative Wedding Decorations</h1>
        </div>
      </div>
      <div class="carousel-item">
        <img src="assets/img/slider3.jpg" class="d-block w-100" alt="Stage Decor">
        <div class="carousel-caption">
          <h1>Luxury Stage & Lighting Setup</h1>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- ===== ABOUT SECTION ===== -->
  <section id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6" data-aos="fade-right">
          <img src="assets/img/about.png" class="img-fluid" alt="About E-commerce">
        </div>
        <div class="col-md-6" data-aos="fade-left">
          <h2 class="fw-bold mb-3">About E-commerce</h2>
          <p>At E-commerce, we bring life to your celebrations with creativity, precision, and passion. Whether it’s a
            wedding, birthday, or corporate event — we turn your vision into a stunning reality.</p>
          <ul>
            <li>🎉 Customized Theme Decorations</li>
            <li>💐 Floral & Lighting Arrangements</li>
            <li>🎊 Stage & Venue Setup</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== SERVICES SECTION ===== -->
  <section id="services">
    <div class="container text-center">
      <h2 class="fw-bold mb-5">Our Services</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
          <div class="card p-4 service-card">
            <i class="fa-solid fa-champagne-glasses fa-3x mb-3 text-warning"></i>
            <h5 class="fw-bold">Wedding Decoration</h5>
            <p>From grand stages to intimate ceremonies, we handle it all beautifully.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="card p-4 service-card">
            <i class="fa-solid fa-cake-candles fa-3x mb-3 text-warning"></i>
            <h5 class="fw-bold">Birthday Parties</h5>
            <p>Fun themes, balloons, lights — we make birthdays unforgettable.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
          <div class="card p-4 service-card">
            <i class="fa-solid fa-building fa-3x mb-3 text-warning"></i>
            <h5 class="fw-bold">Corporate Events</h5>
            <p>Elegant setups for conferences, product launches, and office events.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== POSTS / PROJECTS ===== -->
  <section id="posts">
    <div class="container text-center">
      <h2 class="fw-bold mb-5">Recent Projects</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up">
          <div class="card post-card">
            <img src="assets/img/project1.jpg" class="card-img-top" alt="Project 1">
            <div class="card-body">
              <h5 class="card-title fw-bold">Royal Wedding Setup</h5>
              <p>Elegant gold and white theme for a grand wedding event.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card post-card">
            <img src="assets/img/project1.jpg" class="card-img-top" alt="Project 2">
            <div class="card-body">
              <h5 class="card-title fw-bold">Birthday Celebration</h5>
              <p>Colorful theme setup for a kids’ birthday bash.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
          <div class="card post-card">
            <img src="assets/img/project1.jpg" class="card-img-top" alt="Project 3">
            <div class="card-body">
              <h5 class="card-title fw-bold">Corporate Annual Meet</h5>
              <p>Professional and sleek decor for a company’s annual event.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer id="contact">
    <div class="container text-center">
      <h4 class="fw-bold text-white mb-3">Contact Us</h4>
      <p>Email: info@ecommerce.com | Phone: +91 98765 43210</p>
      <div class="social-icons mt-3">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
      </div>
      <hr class="my-4 text-secondary">
      <p class="mb-0">&copy; 2025 E-commerce. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    AOS.init();
  </script>

</body>
</html>
