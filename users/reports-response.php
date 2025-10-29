<?php
sesion_star();
require('../configs/connect.php');

$id = $_GET['reports_id'];

$query = "SELECT r.id, r.description, r.image, r.status, res.response FROM reports r LEFT JOIN response res ON r.id = res.reports_id WHERE r,id = $id AND r.users_id = {$_SESSION['user_id']}";
$result = $conn->query($query);
$report = $result->fetch_assoc();

?>

<?php include('../includes/head-dashboard.php'); ?>
<?php include('../includes/sidebar.php'); ?>
</div>
</div>
<div class="" id="main">
    <header class="mb-3"></header>
    <div class="page-heading">
        <h3>Response Pengaduan</h3>
    </div>
    <div class="page-heading">
        <section class="row">
            <div class="card">
                <div class="card-header">
                    <h4><?= htmlspecialchars($sw['title']); ?></h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h4>Foto</h4>
                        <img src="../uploads/<?= htmlspecialchars($sw['image']); ?>" alt="" width="200">
                    </div>
                    <div class="mb-3">
                        <h4>Isi Pengaduan</h4>
                        <p><?= htmlspecialchars($sw['description']) ;?></p>
                    </div>
                    <hr>
                    <h3>Respon Admin</h3>
                    <div class="alert alert-succes">
                        <p><?= htmlspecialchars($sw['response']); ?></p>
                    </div>
                    <a href="reports.php" class="btn btn-secondary mt-3">Kembali ke Pengaduan</a>
                </div>
            </div>
        </section>
    </div>
</div>



<?php include('../includes/footer.php'); ?>