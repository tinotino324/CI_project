<!DOCTYPE html>
<html>
<head>
    <title><?php 'My Website' ?></title>
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= base_url('assets/js/datatable.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<body>

<header>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm w-100 sticky">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">
            📚 E-commerce
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'product') ? 'active' : '' ?>" href="<?= base_url('product') ?>">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'product_list') ? 'active' : '' ?>" href="<?= base_url('product_list') ?>">My Products</a>
                </li>
               
                <!-- <li class="nav-item">
                    <a class="nav-link {{ Request::is('author*') ? 'active' : '' }}" href="{{ url('/author') }}">Authors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('books*') ? 'active' : '' }}" href="{{ url('/books') }}">Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('chatbot*') ? 'active' : '' }}" href="{{ url('/chatbot') }}">ChatBot</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('product*') ? 'active' : '' }}" href="{{ url('/home') }}">
                        <img src="{{ asset('img/site-logo.png') }}" alt="Site Logo" style="height:40px; width:120px;object-fit: contain;"> Site
                    </a>
                </li> -->
                
               
                <!-- You can add more menu items here -->
                <!-- {{-- Example: <li class="nav-item"><a class="nav-link" href="#">Settings</a></li> --}} -->
            </ul>
           <!-- Profile Initial & Dropdown -->
            <div class="ms-3 position-relative">
                <!-- <div id="profileBtn" class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center" style="width: 40px; height: 40px; cursor: pointer; overflow: hidden;">
                    <img src="{{ asset('storage/' . session('profile')) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                </div> -->
                <div id="profileBtn" class="rounded-circle bg-primary text-white text-uppercase d-flex justify-content-center align-items-center" style="width: 40px; height: 40px; cursor: pointer;">
                    <?= substr($this->session->userdata('name'), 0, 1) ?>
                </div>
                <div id="profileDropdown" class="dropdown-menu shadow p-3 mt-2" style="display: none; min-width: 200px; left: auto; right: 0; transform: translateX(-20px);">
                    <div class="mb-3 text-center">
                        <strong><?= ucfirst($this->session->userdata('name')) ?></strong>
                        <!-- <span class="badge bg-secondary ms-2">
                            {{ (session('usertype') == 1) ? 'Admin' : 'User' }}
                        </span> -->
                        <br>
                        <small class="text-muted d-block"><?= $this->session->userdata('email') ?></small>
                        <!-- <a href='{{"/profile_edit"}}' class="btn btn-sm btn-outline-primary mt-2">Edit Profile</a> -->
                    </div>
                    <hr>
                    <!-- <a href="#" class="dropdown-item">Manage Account</a> -->
                    <a href="#" class="dropdown-item text-danger" onclick="onLogoutClick()">Sign Out</a>
                </div>
            </div>
        </div>
    </div>
</nav>


</header>

<aside>

    <!-- <div class="sidebar h-auto overflow-auto"> -->
    <h4 class="text-white"> 
        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
    </h4>
    <a class="nav-link" href="<?= base_url('product') ?>">Product</a>
   
<!-- </div> -->
</aside>
<main>
    <?php
    // Load the page dynamically
    if(isset($subview)) $this->load->view($subview);
    ?>
</main>

<footer>
    <p>Footer &copy; <?php echo date('Y'); ?></p>
</footer>
</body>
<script>
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    profileBtn.addEventListener('click', function () {
        profileDropdown.style.display = profileDropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Optional: Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
        profileDropdown.style.display = 'none';
        }
    });

    function onLogoutClick()
    {
        $.ajax({
            type : "POST",
            url  : '<?= base_url('auth/logout') ?>',
            data :{},
            dataType: 'JSON',
            success: function(data)
            {
                if(data.status == true)
                {
                    window.location.href = '<?= base_url('login') ?>';
                }
            },
        })
    }
</script>
</html>

