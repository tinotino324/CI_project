<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/brand-elements/favicon.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
</head>

<body>
<header>
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/frontendstyle.css') ?>">

        <nav id="navbar" class="navbar">
            
            <!-- <a class="navbar-brand fw-bold" href="<//?= base_url('dashboard') ?>">
                📚 E-commerce
            </a> -->

            <ul class="nav-links" id="navLinks">
                <li class="dropdown">
                    <a href="javascript:void(0)">Products <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <?php if (!empty($products)) {
                            foreach ($products as $product_one) { ?>
                                <li><a href="<?= base_url('product_list_view?file=' . $product_one->product_name) ?>"><?= $product_one->product_name ?></a></li>
                        <?php }
                        } ?>
                    </ul>
                </li>

                <?php if (!$this->session->userdata('user_id')): ?>
                    <li><a href="<?= base_url('login') ?>">Login</a></li>
                <?php else: ?>
                    <li><a href="<?= base_url('product') ?>">Add Product</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Banner -->
    <section class="contact-banner h-b">
        <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-center">
            <h1 class="banner-text"><?= $product->product_name ?></h1>
            <nav class="breadcrumb-nav">
                <a href="<?= base_url('home') ?>">Home</a> <span>&raquo;</span>
                <span>Our Products</span> <span>&raquo;</span>
                <span><?= $product->product_name ?></span>
            </nav>
        </div>
    </section>

    <!-- Product Details -->
    <section class="product-details container my-5">
        <div class="row">
            <h1 class="fw-bold"><?= $product->product_name ?></h1>
            <div class="col-12 detail-img">
                <img src="<?= base_url('uploads/products/' . $product->product_image) ?>" class="img-fluid rounded" alt="<?= $product->product_name ?>">
            </div>
        </div>

        <div class="row my-4">
            <div class="col-lg-8">
                <p class="text-muted"><?= $product->product_code ?></p>
                <p class="text-muted">
                    Whether you prefer bold, eye-catching patterns or subtle, sophisticated textures, our collection offers designs
                    that cater to every taste and interior style. Durable, easy to maintain, and effortlessly stylish, our wallpapers
                    provide a timeless solution for creating visually stunning spaces that reflect your unique personality.
                </p>
            </div>

            <div class="col-lg-4">
                <div class="features-box p-4 rounded shadow-sm">
                    <h5 class="fw-bold mb-3 text-brown">Product Highlights</h5>
                    <ul class="list-unstyled mb-0">
                        <li><i class="fa fa-check-circle me-2"></i> Product Code: <?= $product->product_code ?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Category: <?= $product->category ?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Sub-Category: <?= $product->sub_category ?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Origin: <?= $product->origin ?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Manufacture Date: <?= date('D M Y', strtotime($product->manufacture_date)) ?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Expiry Date: <?= date('D M Y', strtotime($product->expiry_date))?></li>
                        <li><i class="fa fa-check-circle me-2"></i> Price: ₹<?= number_format($product->price, 2) ?></li>
                    </ul>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Gallery Images -->
        <!-- <div class="row g-3">
            </?php $gallery = json_decode($product->images); ?>
            </?php if(!empty($gallery)) { foreach($gallery as $img) { ?>
                <div class="col-6 col-md-3 four-img">
                    <a href="<//?= base_url('uploads/' . $img->image) ?>" data-lightbox="product-gallery">
                        <img src="<//?= base_url('uploads/' . $img->image) ?>" class="img-fluid rounded" alt="">
                    </a>
                </div>
            <//?php } } ?>
        </div> -->
    </section>

    <!-- CTA Section -->
    <section class="cta-section d-flex align-items-center my-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white p-5">
                    <h2 class="fw-bold">Create Spaces That Reflect Your Style</h2>
                    <p class="text-white">Transform your home with our premium décor collection — elegance made simple.</p>
                    <a href="<?= base_url('contact') ?>" class="btn btn-light btn-lg mt-3">Enquiry Now</a>
                </div>
                <div class="col-lg-6 position-relative">
                    <img src="<?= base_url('assets/img/product/curtains/9.webp') ?>" class="img-fluid cta-img" alt="">
                    <div class="gradient-overlay"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>
</html>
