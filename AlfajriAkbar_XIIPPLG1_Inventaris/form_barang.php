<?php
require_once 'config.php';

$conn = getConnection();

$categories = $conn->query("SELECT * FROM categories ORDER BY nama_kategori");

$edit_mode = false;
$item = null;
$errors = [];

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    $result = $conn->query("SELECT * FROM items WHERE id = $id");
    if ($result->num_rows > 0) {
        $item = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = clean_input($_POST['nama_barang']);
    $kategori_id = clean_input($_POST['kategori_id']);
    $stok = clean_input($_POST['stok']);
    $harga = clean_input($_POST['harga']);
    $tanggal_masuk = clean_input($_POST['tanggal_masuk']);
    
    if (empty($nama_barang)) {
        $errors[] = "Nama barang tidak boleh kosong";
    }
    if (empty($kategori_id)) {
        $errors[] = "Kategori harus dipilih";
    }
    if (!is_numeric($stok) || $stok < 0) {
        $errors[] = "Stok harus berupa angka dan tidak boleh negatif";
    }
    if (!is_numeric($harga) || $harga < 0) {
        $errors[] = "Harga harus berupa angka dan tidak boleh negatif";
    }
    if (empty($tanggal_masuk)) {
        $errors[] = "Tanggal masuk harus diisi";
    }
    
    if (empty($errors)) {
        $nama_barang = $conn->real_escape_string($nama_barang);
        $kategori_id = $conn->real_escape_string($kategori_id);
        $stok = $conn->real_escape_string($stok);
        $harga = $conn->real_escape_string($harga);
        $tanggal_masuk = $conn->real_escape_string($tanggal_masuk);
        
        if ($edit_mode && isset($_POST['id'])) {
            $id = clean_input($_POST['id']);
            $sql = "UPDATE items SET 
                    nama_barang = '$nama_barang',
                    kategori_id = $kategori_id,
                    stok = $stok,
                    harga = $harga,
                    tanggal_masuk = '$tanggal_masuk'
                    WHERE id = $id";
            
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Barang berhasil diperbarui";
                $_SESSION['message_type'] = "success";
                header("Location: index.php");
                exit();
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        } else {
            $sql = "INSERT INTO items (nama_barang, kategori_id, stok, harga, tanggal_masuk)
                    VALUES ('$nama_barang', $kategori_id, $stok, $harga, '$tanggal_masuk')";
            
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Barang berhasil ditambahkan";
                $_SESSION['message_type'] = "success";
                header("Location: index.php");
                exit();
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $edit_mode ? 'Edit' : 'Tambah' ?> Barang</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #08f800ff 0%, #0ca326ff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 0;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-body {
            padding: 30px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-secondary {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-box"></i> <?= $edit_mode ? 'Edit' : 'Tambah' ?> Barang</h2>
        </div>
        
        <div class="form-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Error:</strong>
                    <ul class="mb-0">
                        <?php foreach($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_barang" 
                            value="<?= $edit_mode ? htmlspecialchars($item['nama_barang']) : '' ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            <?php 
                            $categories->data_seek(0);
                            while($cat = $categories->fetch_assoc()): 
                            ?>
                                <option value="<?= $cat['id'] ?>" 
                                    <?= ($edit_mode && $item['kategori_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nama_kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="stok" min="0" 
                            value="<?= $edit_mode ? $item['stok'] : '' ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="harga" min="0" 
                            value="<?= $edit_mode ? $item['harga'] : '' ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="tanggal_masuk" 
                        value="<?= $edit_mode ? $item['tanggal_masuk'] : date('Y-m-d') ?>" required>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>