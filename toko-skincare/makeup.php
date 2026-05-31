<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Day Shoping</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .brand-name {
            color: #c9a84c;
            font-weight: 800;
        }

        .nav-link.active {
            border-bottom: 2px solid #111;
            font-weight: 700;
        }

        nav {
            position: relative;
            z-index: 1000;
            overflow: visible !important;
        }

        /* WRAPPER */
        .mega-wrapper {
            position: relative;
        }

        /* 🔥 HOVER BRIDGE (BIAR GA PUTUS) */
        .mega-wrapper::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            height: 25px;
        }

        /* MEGA MENU */
        .mega-menu {
            position: fixed;
            top: 100px;
            left: 0;
            width: 100%;
            background: #f5f5f5;
            padding: 30px 0;

            opacity: 0;
            transform: translateY(10px);
            transition: all 0.25s ease;

            pointer-events: none;
            z-index: 999;
        }

        /* 🔥 FIX HOVER TOTAL */
        .mega-wrapper:hover .mega-menu,
        .mega-menu:hover {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* CARD */
        .mega-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .mega-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .mega-card a {
            display: block;
            text-decoration: none;
            color: #444;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .mega-card a:hover {
            color: #c9a84c;
        }

        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    <div class="bg-dark py-2">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">

            <a href="#" class="brand-name text-decoration-none text-warning">
                ALL DAY SHOPING
            </a>

            <input type="text" class="form-control w-25" placeholder="cari kebutuhan">

            <div class="text-white">
                <i class="bi bi-cart3 me-3"></i>
                LOGIN
            </div>

        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="bg-white border-bottom">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center py-2">

            <div class="d-flex align-items-center">

                <a href="#" class="nav-link px-3">Shop</a>
                <a href="#" class="nav-link px-3">Brand</a>
                <a href="#" class="nav-link px-3">About us</a>
                <a href="#" class="nav-link px-3">Produk</a>

                <!-- MAKEUP -->
                <div class="mega-wrapper">
                    <a href="makeup.php" class="nav-link px-3 active">
                        Makeup
                    </a>

                    <!-- MEGA MENU -->
                    <div class="mega-menu">
                        <div class="container">
                            <div class="row g-4">

                                <!-- FACE -->
                                <div class="col-md-3">
                                    <div class="mega-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-box me-2" style="background:#fce7f3;">🧴</div>
                                            <b>Face</b>
                                        </div>

                                        <a href="#">Foundation</a>
                                        <a href="#">Concealer</a>
                                        <a href="#">Powder</a>
                                        <a href="#">Primer</a>
                                        <a href="#">Blush</a>
                                        <a href="#">Bronzer</a>
                                        <a href="#">Highlighter</a>
                                        <a href="#">Face Palettes</a>
                                        <a href="#">Setting Spray</a>
                                        <a href="#">BB & CC Cream</a>
                                    </div>
                                </div>

                                <!-- EYES -->
                                <div class="col-md-3">
                                    <div class="mega-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-box me-2" style="background:#ede9fe;">👁️</div>
                                            <b>Eyes</b>
                                        </div>

                                        <a href="#">Eyeshadow</a>
                                        <a href="#">Eyeliner</a>
                                        <a href="#">Mascara</a>
                                        <a href="#">Eyebrow Makeup</a>
                                        <a href="#">Lash Growth</a>
                                        <a href="#">False Lashes</a>
                                    </div>
                                </div>

                                <!-- LIPS -->
                                <div class="col-md-3">
                                    <div class="mega-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-box me-2" style="background:#fee2e2;">💋</div>
                                            <b>Lips</b>
                                        </div>

                                        <a href="#">Lipstick</a>
                                        <a href="#">Lip Tint</a>
                                        <a href="#">Lip Gloss</a>
                                        <a href="#">Lip Liner</a>
                                    </div>
                                </div>

                                <!-- ACCESSORIES -->
                                <div class="col-md-3">
                                    <div class="mega-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="icon-box me-2" style="background:#d1fae5;">🪄</div>
                                            <b>Makeup Accessories</b>
                                        </div>

                                        <a href="#">Makeup Tools</a>
                                        <a href="#">Brushes</a>
                                        <a href="#">Sponges</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div>
                <i class="bi bi-whatsapp text-success"></i> 087648255942
            </div>

        </div>
    </nav>

</body>

</html>