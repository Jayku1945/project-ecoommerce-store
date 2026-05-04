<?php 
include 'koneksi.php'; 
$query = "SELECT * FROM produk";
$active_cat = '';
if(isset($_GET['kategori'])) {
    $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
    $query = "SELECT * FROM produk WHERE kategori = '$kategori'";
    $active_cat = $kategori;
}
$ambil_data = mysqli_query($conn, $query);
$total = mysqli_num_rows($ambil_data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>RynS | Digital Catalog</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <div class="logo"><span class="logo-r">R</span>YNS</div>
    <div class="logo-sub">Store</div>
    <div class="nav-label">Menu</div>
    <nav class="sidebar-nav">
        <ul>
            <li><a href="index.php" class="<?= $active_cat=='' ? 'active' : '' ?>"><span class="nav-dot"></span>All Items</a></li>
            <li><a href="index.php?kategori=Baju" class="<?= $active_cat=='Baju' ? 'active' : '' ?>"><span class="nav-dot"></span>Apparel</a></li>
            <li><a href="index.php?kategori=Sepatu" class="<?= $active_cat=='Sepatu' ? 'active' : '' ?>"><span class="nav-dot"></span>Footwear</a></li>
            <li><a href="index.php?kategori=Celana" class="<?= $active_cat=='Celana' ? 'active' : '' ?>"><span class="nav-dot"></span>Bottoms</a></li>
        </ul>
    </nav>
    <div class="sidebar-bottom">
        <div class="social-row">
            <a href="#" class="social-btn">ig</a>
            <a href="#" class="social-btn">tw</a>
            <a href="#" class="social-btn">tt</a>
        </div>
        <div class="copyright">© 2026 RYNS™</div>
    </div>
</div>

<div class="main-content">
    <header>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search aesthetics...">
        </div>
        <div class="header-right">
            <a href="cart.php" class="cart-badge">
                <i class="fas fa-shopping-bag" style="font-size:11px"></i>
                Bag (0)
            </a>
            <img src="assets/profile.jpg" class="profile-avatar" onerror="this.style.display='none'">
        </div>
    </header>


    <div class="page-content">
        <div class="page-header">
            <h1 class="page-title">
                <span class="page-title-R">R</span>YNS
                <span class="title-eyebrow">Store</span>
            </h1>
            <div class="item-count"><?= $total ?> ITEMS</div>
        </div>

            <!-- HERO BANNER -->
    <div class="hero-banner">
        <div class="banner-slider">
            <div class="banner-slide" style="background-image: url('assets/banner1.jpg')">
                <div class="banner-content">
                    <span class="banner-tag">Special Offer</span>
                    <h2>Diskon 30%<br>Semua Apparel</h2>
                    <p>Berlaku sampai 30 April 2026</p>
                </div>
            </div>
            <div class="banner-slide" style="background-image: url('assets/banner2.jpg')">
                <div class="banner-content">
                    <span class="banner-tag">New Arrival</span>
                    <h2>Summer Drop<br>2026</h2>
                    <p>Koleksi terbaru udah landing</p>
                </div>
            </div>
            <div class="banner-slide" style="background-image: url('assets/banner3.jpg')">
                <div class="banner-content">
                    <span class="banner-tag">Free Ongkir</span>
                    <h2>Gratis Ongkir<br>Seluruh Indonesia</h2>
                    <p>Min. pembelian Rp 150.000</p>
                </div>
            </div>
        </div>
        <div class="banner-dots">
            <span class="dot active" onclick="goSlide(0)"></span>
            <span class="dot" onclick="goSlide(1)"></span>
            <span class="dot" onclick="goSlide(2)"></span>
        </div>
    </div>

        <div class="filter-row">
            <a href="index.php" class="filter-pill <?= $active_cat=='' ? 'active' : '' ?>">All</a>
            <a href="index.php?kategori=Baju" class="filter-pill <?= $active_cat=='Baju' ? 'active' : '' ?>">Apparel</a>
            <a href="index.php?kategori=Sepatu" class="filter-pill <?= $active_cat=='Sepatu' ? 'active' : '' ?>">Footwear</a>
            <a href="index.php?kategori=Celana" class="filter-pill <?= $active_cat=='Celana' ? 'active' : '' ?>">Bottoms</a>
        </div>

        <div class="container">
            <?php while($row = mysqli_fetch_assoc($ambil_data)) : ?>
            <div class="card">
                <div class="card-img-wrap">
                    <img src="assets/<?= $row['foto'] ?>" alt="<?= $row['nama_barang'] ?>">
                    <div class="card-wishlist">♡</div>
                </div>
                <div class="card-content">
                    <div class="card-category"><?= $row['kategori'] ?></div>
                    <h3><?= $row['nama_barang'] ?></h3>
                    <div class="card-footer-row">
                        <div class="price">
                            <span class="price-currency">IDR</span>
                            <?= number_format($row['harga'], 0, ',', '.') ?>
                        </div>
                        <button class="btn-buy">Secure It</button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script>
    let current = 0;
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.banner-dots .dot');
    const slider = document.querySelector('.banner-slider');

    function goSlide(n) {
        current = n;
        slider.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    setInterval(() => {
        goSlide((current + 1) % slides.length);
    }, 4000);
</script>

</body>
</html>