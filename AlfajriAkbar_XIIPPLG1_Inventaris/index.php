<?php
require_once 'config.php';

$conn = getConnection();

$categories = $conn->query("SELECT * FROM categories ORDER BY nama_kategori");

$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$filter_kategori = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';

$where = "WHERE 1=1";
if (!empty($search)) {
    $search_param = $conn->real_escape_string($search);
    $where .= " AND i.nama_barang LIKE '%$search_param%'";
}
if (!empty($filter_kategori)) {
    $filter_param = $conn->real_escape_string($filter_kategori);
    $where .= " AND i.kategori_id = $filter_param";
}

$query_items = "SELECT i.*, c.nama_kategori 
                FROM items i 
                LEFT JOIN categories c ON i.kategori_id = c.id 
                $where 
                ORDER BY i.id DESC";
$items = $conn->query($query_items);

$stats = $conn->query("SELECT
    COUNT(*) as total_barang,
    COALESCE(SUM(stok), 0) as total_stok,
    COALESCE(SUM(stok * harga), 0) as total_nilai
    FROM items")->fetch_assoc();

$all_categories = $conn->query("SELECT c.*,
    (SELECT COUNT(*) FROM items WHERE kategori_id = c.id) as jumlah_barang 
    FROM categories c 
    ORDER BY c.id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            margin: 30px auto;
            max-width: 1400px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .nav-tabs {
            border-bottom: 3px solid #4CAF50;
        }
        .nav-tabs .nav-link {
            color: #4CAF50;
            font-weight: 600;
            border: none;
            padding: 15px 25px;
        }
        .nav-tabs .nav-link.active {
            background: #4CAF50;
            color: white;
            border-radius: 10px 10px 0 0;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        .table {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .table thead {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        .badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        .action-btn {
            padding: 5px 12px;
            border-radius: 8px;
            margin: 2px;
            font-size: 14px;
        }
        .search-box {
            position: relative;
        }
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        .search-box input {
            padding-left: 45px;
        }
        .stats-card {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        .modal-header {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <h1><i class="fas fa-boxes"></i>Inventaris Barang</h1>
        </div>

        <div class="container-fluid p-4">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?= $_SESSION['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                ?>
            <?php endif; ?>

            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#barang">
                        <i class="fas fa-box"></i> Data Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kategori">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div id="barang" class="tab-pane fade show active">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="stats-card">
                                <h5><i class="fas fa-box"></i> Total Barang</h5>
                                <h2><?= $stats['total_barang'] ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card">
                                <h5><i class="fas fa-cubes"></i> Total Stok</h5>
                                <h2><?= number_format($stats['total_stok'], 0, ',', '.') ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card">
                                <h5><i class="fas fa-money-bill-wave"></i> Total Nilai</h5>
                                <h2><?= formatRupiah($stats['total_nilai']) ?></h2>
                            </div>
                        </div>
                    </div>

                    <form method="GET" class="row mb-4">
                        <div class="col-md-6">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search" class="form-control" 
                                    placeholder="Cari nama barang..." value="<?= htmlspecialchars($search) ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="kategori" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                <?php 
                                $categories->data_seek(0);
                                while($cat = $categories->fetch_assoc()): 
                                ?>
                                    <option value="<?= $cat['id'] ?>" 
                                        <?= $filter_kategori == $cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nama_kategori']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <a href="form_barang.php" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Tambah Barang
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($items->num_rows > 0): ?>
                                    <?php while($item = $items->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $item['id'] ?></td>
                                            <td><strong><?= htmlspecialchars($item['nama_barang']) ?></strong></td>
                                            <td><span class="badge bg-info"><?= htmlspecialchars($item['nama_kategori']) ?></span></td>
                                            <td><span class="badge <?= $item['stok'] > 10 ? 'bg-success' : 'bg-warning' ?>">
                                                <?= $item['stok'] ?>
                                            </span></td>
                                            <td><?= formatRupiah($item['harga']) ?></td>
                                            <td><?= formatTanggal($item['tanggal_masuk']) ?></td>
                                            <td>
                                                <a href="form_barang.php?id=<?= $item['id'] ?>" 
                                                    class="btn btn-sm btn-warning action-btn">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="delete_barang.php?id=<?= $item['id'] ?>" 
                                                    class="btn btn-sm btn-danger action-btn"
                                                    onclick="return confirm('Yakin ga nih ngehapus <?= htmlspecialchars($item['nama_barang']) ?>? tar nyesel')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Lagi kosong nih</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="kategori" class="tab-pane fade">
                    <div class="row mb-4">
                        <div class="col-md-10">
                            <h4><i class="fas fa-tags"></i> Daftar Kategori</h4>
                        </div>
                        <div class="col-md-2">
                            <a href="form_kategori.php" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Tambah Kategori
                            </a>
                        </div>
                    </div>

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Barang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($all_categories->num_rows > 0): ?>
                                    <?php while($cat = $all_categories->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $cat['id'] ?></td>
                                            <td><strong><?= htmlspecialchars($cat['nama_kategori']) ?></strong></td>
                                            <td><span class="badge bg-primary"><?= $cat['jumlah_barang'] ?> barang</span></td>
                                            <td>
                                                <a href="form_kategori.php?id=<?= $cat['id'] ?>" 
                                                    class="btn btn-sm btn-warning action-btn">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="delete_kategori.php?id=<?= $cat['id'] ?>" 
                                                    class="btn btn-sm btn-danger action-btn"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kategori <?= htmlspecialchars($cat['nama_kategori']) ?>?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data kategori</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>