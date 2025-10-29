<?php
require '../configs/connect.php';
 
session_start();

// Fitur Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';

if (!empty($search)) {
    $safe_search = $conn->real_escape_string($search);
    $where = "WHERE nama LIKE '%$safe_search%' OR email LIKE '%$safe_search%'";
}

$result = $conn->query("SELECT * FROM users $where ORDER BY id DESC");
$users = $result->fetch_all(MYSQLI_ASSOC);


?>

<?php include('../includes/head-dashboard.php'); ?>
<?php include('../includes/sidebar.php'); ?>

    </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
<div class="page-heading">
    <h3>User</h3>
</div> 
<div class="page-content"> 
    <section class="row">
        <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Table with outer spacing</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <!-- Form Search -->
                            <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                            <input type="text" name="search" class="form-control me-2" placeholder="Cari nama, judul, atau isi..." value="<?= htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            </form>
                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>NAMA</th>
                                            <th>EMAIL</th>
                                            <th>ROLE</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tbody>
                                        <?php if (empty($users)) : ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">Data Tidak Di Temukan</td>
                                            </tr>
                                        <?php else : ?>
                                        <?php foreach($users as $sw) : ?>
                                        <tr>
                                            <td class="text-bold-500"><?= $sw['nama']; ?></td>
                                            <td><?= $sw['email']; ?></td>
                                            <td class="text-bold-500"><?= $sw['role']; ?></td>
                                            <td class="text-bold-500">
                                                <a href="user-delete.php?id=<?= $sw['id']; ?>" class="btn btn-danger">DELETE</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
</div>

<?php include('../includes/footer.php'); ?>