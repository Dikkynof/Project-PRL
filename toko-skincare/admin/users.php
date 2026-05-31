<?php
include 'config/koneksi.php';

$search = $_GET['search'] ?? '';
$role   = $_GET['role']   ?? '';

$query = "SELECT * FROM users WHERE 1";
if ($search != '') $query .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%')";
if ($role   != '') $query .= " AND role='$role'";

$data = mysqli_query($conn, $query);
?>

<div class="d-flex" style="min-height: 100vh; background-color: #f1f4f9;">

    <!-- SIDEBAR -->
    <div class="bg-white border-end d-flex flex-column p-3" style="width: 240px; min-height: 100vh; position: sticky; top: 0; height: 100vh; overflow-y: auto;">

        <!-- Brand -->
        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white fw-bold"
                style="width:38px; height:38px; background: linear-gradient(135deg,#6c63ff,#a78bfa); font-size:1rem;">
                ✨
            </div>
            <span class="fw-bold fs-6">All Day Shooping</span>
        </div>

        <!-- Nav -->
        <nav class="d-flex flex-column gap-1 flex-grow-1">
            <a href="index.php?page=admin-dashboard"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
                📊 Dashboard
            </a>
            <a href="index.php?page=admin-users"
                class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none fw-semibold"
                style="background:#ede9fe; color:#6c63ff;">
                👥 Manage Users
            </a>
            <a href="#" class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
                📦 Produk
            </a>
            <a href="#" class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none text-secondary fw-medium">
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
            <div>
                <h3 class="fw-bold mb-0">Manajemen Pengguna</h3>
                <small class="text-muted">Kelola akun pengguna</small>
            </div>
            <span class="text-secondary fw-medium">Admin 👤</span>
        </div>

        <!-- FILTER -->
        <form method="GET" class="mb-4">
            <input type="hidden" name="page" value="admin-users">
            <div class="d-flex align-items-center gap-2 flex-wrap">

                <div class="position-relative">
                    <span class="position-absolute top-50 translate-middle-y ms-3 text-muted" style="pointer-events:none;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                        class="form-control ps-5 rounded-3"
                        placeholder="Cari nama atau email..."
                        style="min-width: 260px;">
                </div>

                <select name="role" class="form-select rounded-3" style="width: auto; min-width: 150px;">
                    <option value="">Semua Role</option>
                    <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="user" <?= $role == 'user'  ? 'selected' : '' ?>>User</option>
                </select>

                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2 rounded-3">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>

                <?php if (!empty($search) || !empty($role)): ?>
                    <a href="index.php?page=admin-users"
                        class="btn btn-secondary d-flex align-items-center gap-2 rounded-3">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                <?php endif; ?>

            </div>
        </form>

        <!-- TABLE -->
        <div class="card border rounded-4 shadow-sm overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #eef2ff;">
                    <tr>
                        <th class="px-4 py-3 text-primary fw-semibold">
                            <i class="bi bi-person-fill me-1"></i> Nama
                        </th>
                        <th class="py-3 text-primary fw-semibold">
                            <i class="bi bi-envelope-fill me-1"></i> Email
                        </th>
                        <th class="py-3 text-primary fw-semibold">
                            <i class="bi bi-people-fill me-1"></i> Role
                        </th>
                        <th class="py-3 text-primary fw-semibold">
                            <i class="bi bi-bar-chart-fill me-1"></i> Status
                        </th>
                        <th class="py-3 text-primary fw-semibold">
                            <i class="bi bi-gear-fill me-1"></i> Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                <?= htmlspecialchars($row['nama']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <span class="d-flex align-items-center gap-1">
                                    <i class="bi bi-people-fill text-secondary"></i>
                                    <?= ucfirst($row['role']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2"
                                    style="background-color:#d1fae5; color:#065f46; font-size:0.8rem;">
                                    <i class="bi bi-check-circle-fill"></i> Aktif
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm rounded-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit<?= $row['id_user'] ?>">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <a href="process/delete_user.php?id=<?= $row['id_user'] ?>"
                                    class="btn btn-danger btn-sm rounded-3"
                                    onclick="return confirm('Hapus user ini?')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- EDIT MODAL -->
                        <div class="modal fade" id="edit<?= $row['id_user'] ?>">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <form method="POST" action="process/update_user.php">
                                        <input type="hidden" name="id" value="<?= $row['id_user'] ?>">

                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="fw-bold">✏️ Edit User</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body pt-2">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small text-muted">Nama</label>
                                                <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>"
                                                    class="form-control rounded-3">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small text-muted">Email</label>
                                                <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>"
                                                    class="form-control rounded-3">
                                            </div>
                                            <div class="mb-1">
                                                <label class="form-label fw-semibold small text-muted">Role</label>
                                                <select name="role" class="form-select rounded-3">
                                                    <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                    <option value="user" <?= $row['role'] == 'user'  ? 'selected' : '' ?>>User</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary rounded-3">
                                                <i class="bi bi-check-lg me-1"></i> Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>