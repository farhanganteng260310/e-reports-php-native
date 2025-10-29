<?php
session_start();
require 'configs/connect.php';

// Ambil data jumlah semua user di database
$count_users = $conn->query("SELECT COUNT(*) AS total_users FROM users")->fetch_assoc()['total_users'];
// Ambil data jumlah semua laporan di database
$count_reports = $conn->query("SELECT COUNT(*) AS total_reports FROM reports")->fetch_assoc()['total_reports'];
// Hitung data laporan dengan status 'sent' dan 'process'
$count_reports_process = $conn->query("SELECT COUNT(*) AS total_reports_process FROM reports WHERE status IN ('sent', 'process')")->fetch_assoc()['total_reports_process'];
// Hitung data laporan dengan status 'responded'
$count_reports_done = $conn->query("SELECT COUNT(*) AS total_reports_done FROM reports WHERE status IN ('responded')")->fetch_assoc()['total_reports_done'];

$isLoggedIn = isset($_SESSION['login']);
$user_id = $isLoggedIn ? $_SESSION['user_id'] : "NULL";
$nama_user = $isLoggedIn ? $_SESSION['username'] : "";



if (isset($_POST['submit'])) {
    // Memasukkan data ke form ke variable
    $nama = htmlspecialchars($_POST['nama'] ?: $nama_user);
    $judul = htmlspecialchars($_POST['judul']);
    $isi= htmlspecialchars($_POST['isi']);
    
    // Variable untuk upload foto
    $foto = $_FILES['foto']['name'];
    $temp = $_FILES['foto']['tmp_name'];

    // Validasi input
    if (empty($foto)) {
        echo "<script>
                alert('Foto harus diisi!');
                document.location.href = 'create.php';
            </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    if (!in_array(pathinfo($foto, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])) {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
                document.location.href = 'create.php';
            </script>";
        return false;
    }

    // Tambahkan nama unik ke foto
    $uniq_foto = uniqid() . '_' . $foto;

    // Pindahkan foto ke folder img
    move_uploaded_file($temp, 'uploads/' . $uniq_foto);

    // Memasukkan data ke table di database
    $query = "INSERT INTO reports VALUES ('', $user_id, '$nama', '$judul', '$uniq_foto', '$isi', 'sent')";

    mysqli_query($conn, $query);

    // cek apakah data berhasil ditambahkan
    if (mysqli_affected_rows($conn) >0) {
        echo "<script>
                alert('data berhasil ditambahkan');
                document.location.href = 'index.php';
            </script>";
    } else {
        echo "<script>
                alert('data gagal ditambahkan');
                document.location.href = 'index.php';
            </script>";
        echo "<br>";
        echo mysqli_error($conn);
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar-landing.php'; ?>
            <div class="content-wrapper container">
                
<div class="page-heading">
    <h3>Pengaduan Masyarakat</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-9">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldShow"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Jumlah users</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo $count_users; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Jumlah Laporan</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo $count_reports; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldAdd-User"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Laporan di Proses</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo $count_reports_process; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldBookmark"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Laporan Selesai</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo $count_reports_done; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pengaduan</h4>
                        </div>
                        <div class="card-body">
                            <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" action="" method="post" enctype="multipart/form-data">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group ">
                                                <label for="first-name-icon">Nama</label>
                                                <div class="position-relative">
                                                    <input type="text" class="form-control"
                                                        placeholder="Username" id="first-name-icon" name="nama" value="<?= htmlspecialchars($nama_user); ?>"  <?= $isLoggedIn ? 'readonly' : ''; ?>>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="email-id-icon">Foto</label>
                                                <div class="position-relative">
                                                    <input class="form-control" type="file" id="formFile" name="foto">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group ">
                                                <label for="mobile-id-icon">Judul</label>
                                                <div class="position-relative">
                                                    <input type="text" class="form-control" placeholder="Mobile"
                                                        id="mobile-id-icon" name="judul">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group ">
                                                <label for="password-id-icon">isi pengaduan</label>
                                                <div class="position-relative">
                                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="isi"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1" name="submit">Submit</button>
                                            <button type="reset"
                                                class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-xl-4">
                    
                </div>
                <div class="col-12 col-xl-8">
                    
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-5">
                    
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="./assets/mazer/compiled/jpg/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">John Duck</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                </div>
            </div>
           
            <div class="card">
                <div class="card-header">
                    <h4>Visitors Profile</h4>
                </div>
                <div class="card-body">
                    <div id="chart-visitors-profile"></div>
                </div>
            </div>
        </div>
    </section>
</div>

            </div>

            