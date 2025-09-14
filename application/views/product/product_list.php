<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>SK Decors</title>

  <link rel="icon" type="image/png" href="assets/img/brand-elements/favicon.png">


  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <link rel="stylesheet"

    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-slider/11.0.2/css/bootstrap-slider.min.css"

    integrity="sha512-3q8fi8M0VS+X/3n64Ndpp6Bit7oXSiyCnzmlx6IDBLGlY5euFySyJ46RUlqIVs0DPCGOypqP8IRk/EyPvU28mQ=="

    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"

    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="

    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link

    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Space+Grotesk:wght@300..700&display=swap"

    rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>



<body>

  <!-- header & banner -->

  <!-- header -->



  <header>
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/frontendstyle.css') ?>">

        <nav id="navbar" class="navbar">
            
            <!-- <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">
                📚 E-commerce
            </a> -->

            <ul class="nav-links" id="navLinks">
                <li class="dropdown">
                    <a href="javascript:void(0)">Products <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <?php if (!empty($products)) {
                            foreach ($products as $product) { ?>
                                <li><a href="<?= base_url('product_list_view?file=' . $product->product_name) ?>"><?= $product->product_name ?></a></li>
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




  <!-- script -->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-slider/11.0.2/bootstrap-slider.min.js"

    integrity="sha512-f0VlzJbcEB6KiW8ZVtL+5HWPDyW1+nJEjguZ5IVnSQkvZbwBt2RfCBY0CBO1PsMAqxxrG4Di6TfsCPP3ZRwKpA=="

    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script src="assets/js/script.js"></script>



</body>



</html>