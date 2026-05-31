<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success text-center m-0">
        <?php
        if ($_GET['success'] == 'add') echo "User berhasil ditambahkan!";
        if ($_GET['success'] == 'update') echo "User berhasil diupdate!";
        if ($_GET['success'] == 'delete') echo "User berhasil dihapus!";
        ?>
    </div>
<?php endif; ?>

<?php
session_start();

$page = $_GET['page'] ?? 'home';

include 'layout/header.php';

switch ($page) {

    case 'login':
        include 'auth/login.php';
        break;

    case 'admin-dashboard':
        include 'admin/dashboard.php';
        break;

    case 'admin-users':
        include 'admin/users.php';
        break;

    case 'katalog':
        include 'user/katalog.php';
        break;

    default:
        echo "<div class='container mt-5'><h3>Welcome to Skincare Store</h3></div>";
}

include 'layout/footer.php';
