<?php
include 'config/koneksi.php';

$totalUser   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$totalProduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$totalOrder  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];

$totalPendapatan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(total_harga) as total 
    FROM orders 
    WHERE status_order = 'selesai'
"))['total'] ?? 0;

/* DONUT USER ROLE */
$userStats = mysqli_query($conn, "SELECT role, COUNT(*) as total FROM users GROUP BY role");
$labels = [];
$dataUser = [];
while ($row = mysqli_fetch_assoc($userStats)) {
    $labels[]   = $row['role'];
    $dataUser[] = $row['total'];
}

/* ORDER PER BULAN */
$orderStats = mysqli_query($conn, "
    SELECT MONTH(tanggal_order) as bulan, COUNT(*) as total 
    FROM orders 
    GROUP BY bulan 
    ORDER BY bulan
");
$bulan = [];
$dataOrder = [];
while ($row = mysqli_fetch_assoc($orderStats)) {
    $bulan[]     = $row['bulan'];
    $dataOrder[] = $row['total'];
}

/* PENDAPATAN PER BULAN */
$pendapatanStats = mysqli_query($conn, "
    SELECT 
        MONTH(tanggal_order) as bulan,
        SUM(total_harga) as pendapatan
    FROM orders
    WHERE status_order = 'selesai'
    GROUP BY bulan
    ORDER BY bulan
");
$bulanPendapatan = [];
$dataPendapatan = [];
$namaBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
while ($row = mysqli_fetch_assoc($pendapatanStats)) {
    $bulanPendapatan[] = $namaBulan[$row['bulan']];
    $dataPendapatan[]  = (float) $row['pendapatan'];
}
?>

<div class="d-flex" style="min-height: 100vh; background-color: #f1f4f9;">

    <!-- SIDEBAR -->
    <div class="bg-white border-end d-flex flex-column p-3"
        style="width: 240px; min-height: 100vh; position: sticky; top: 0; height: 100vh; overflow-y: auto;">

        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                style="width:38px; height:38px; background: linear-gradient(135deg,#6c63ff,#a78bfa); font-size:1rem;">
                ✨
            </div>
            <span class="fw-bold fs-6">All Day Shooping</span>
        </div>

        <nav class="d-flex flex-column gap-1 flex-grow-1">
            <a href="index.php?page=admin-dashboard"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none fw-semibold"
                style="background:#ede9fe; color:#6c63ff;">
                📊 Dashboard
            </a>
            <a href="index.php?page=admin-users"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
                👥 Manage Users
            </a>
            <a href="#"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
                📦 Produk
            </a>
            <a href="#"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
                🛒 Order
            </a>
            <hr class="my-2">
            <a href="auth/logout.php"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-danger fw-medium">
                🚪 Logout
            </a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1 p-4">

        <!-- TOPBAR -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Dashboard Admin</h3>
            <span class="text-secondary fw-medium">Admin 👤</span>
        </div>

        <!-- STAT CARDS -->
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border rounded-4 shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:52px; height:52px; background:#ede9fe; font-size:1.4rem;">👥</div>
                        <div>
                            <div class="text-uppercase text-muted fw-semibold" style="font-size:0.75rem; letter-spacing:0.05em;">Users</div>
                            <div class="fw-bold" style="font-size:2rem; line-height:1.1;"><?= $totalUser ?></div>
                            <div class="text-muted small">total pengguna</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border rounded-4 shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:52px; height:52px; background:#dbeafe; font-size:1.4rem;">📦</div>
                        <div>
                            <div class="text-uppercase text-muted fw-semibold" style="font-size:0.75rem; letter-spacing:0.05em;">Produk</div>
                            <div class="fw-bold" style="font-size:2rem; line-height:1.1;"><?= $totalProduk ?></div>
                            <div class="text-muted small">total produk</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border rounded-4 shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:52px; height:52px; background:#d1fae5; font-size:1.4rem;">🛒</div>
                        <div>
                            <div class="text-uppercase text-muted fw-semibold" style="font-size:0.75rem; letter-spacing:0.05em;">Orders</div>
                            <div class="fw-bold" style="font-size:2rem; line-height:1.1;"><?= $totalOrder ?></div>
                            <div class="text-muted small">total transaksi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border rounded-4 shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:52px; height:52px; background:#fef9c3; font-size:1.4rem;">💰</div>
                        <div>
                            <div class="text-uppercase text-muted fw-semibold"
                                style="font-size:0.75rem; letter-spacing:0.05em;">Pendapatan</div>
                            <div class="fw-bold" style="font-size:2rem; line-height:1.1;">
                                Rp <?= number_format($totalPendapatan / 1000000, 0, ',', '.') ?>jt
                            </div>
                            <div class="text-muted small">transaksi selesai</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- CHARTS ROW 2 — 2 mini stat card kiri + donut besar kanan -->
        <div class="row g-3">

            <!-- Mini stat cards -->
            <div class="col-md-7 d-flex flex-column gap-3">
                <div class="card border rounded-4 shadow-sm p-4">
                    <h6 class="fw-bold mb-3">Order per Bulan</h6>
                    <canvas id="barChart" height="130"></canvas>
                </div>

                <div class="card border rounded-4 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-semibold">Total Pendapatan</div>
                            <div class="fw-bold" style="font-size:1.4rem; line-height:1.2;">
                                Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                            </div>
                        </div>
                        <span class="badge border text-dark fw-medium px-2 py-2 rounded-3"
                            style="background:#f9fafb; font-size:0.8rem;">
                            Tahun Ini ▾
                        </span>
                    </div>
                    <canvas id="pendapatanChart" height="130"></canvas>
                </div>

            </div>

            <!-- Donut chart -->
            <div class="col-md-5">
                <div class="card border rounded-4 shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">User Role</h6>
                    </div>
                    <br><br>
                    <div class="d-flex flex-column align-items-center justify-content-center gap-3">
                        <canvas id="donutChart" style="max-width:220px; max-height:220px;"></canvas>
                        <div class="d-flex flex-column gap-2 align-items-start">
                            <?php
                            $donutColors = ['#6c63ff', '#67e8f9', '#3b82f6', '#22c55e'];
                            foreach ($labels as $i => $label):
                            ?>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-block"
                                        style="width:14px; height:14px; background:<?= $donutColors[$i % count($donutColors)] ?>;"></span>
                                    <span class="fw-medium" style="font-size:0.95rem;"><?= ucfirst($label) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    /* ORDER PER BULAN */
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($bulan) ?>,
            datasets: [{
                label: 'Orders',
                data: <?= json_encode($dataOrder) ?>,
                backgroundColor: '#3b82f6',
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f3f4f6'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    /* PENDAPATAN PER BULAN */
    new Chart(document.getElementById('pendapatanChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($bulanPendapatan) ?>,
            datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($dataPendapatan) ?>,
                    backgroundColor: '#1a2e22',
                    borderRadius: 6,
                    borderSkipped: false,
                },
                {
                    label: 'Estimasi Pengeluaran',
                    data: <?= json_encode(array_map(fn($v) => $v * 0.6, $dataPendapatan)) ?>,
                    backgroundColor: '#bbf7d0',
                    borderRadius: 6,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.dataset.label + ': Rp ' +
                            Number(ctx.raw).toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f3f4f6'
                    },
                    ticks: {
                        callback: val => 'Rp ' + Number(val).toLocaleString('id-ID')
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    /* USER ROLE DONUT */
    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                data: <?= json_encode($dataUser) ?>,
                backgroundColor: ['#6c63ff', '#67e8f9', '#3b82f6', '#22c55e'],
                borderWidth: 3,
                borderColor: '#fff',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            cutout: '60%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>