<?php
require_once 'config.php';

$conn = getConnection();

$edit_mode = false;
$kategori = null;
$errors = [];

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    $result = $conn->query("SELECT * FROM categories WHERE id = $id");
    if ($result->num_rows > 0) {
        $kategori = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = clean_input($_POST['nama_kategori']);
    
    if (empty($nama_kategori)) {
        $errors[] = "Nama kategori tidak boleh kosong";
    }
    
    if (empty($errors)) {
        $nama_kategori = $conn->real_escape_string($nama_kategori);
        
        if ($edit_mode && isset($_POST['id'])) {
            $id = clean_input($_POST['id']);
            $sql = "UPDATE categories SET nama_kategori = '$nama_kategori' WHERE id = $id";
            
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Kategori berhasil diperbarui";
                $_SESSION['message_type'] = "success";
                header("Location: index.php#kategori");
                exit();
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        } else {
            $sql = "INSERT INTO categories (nama_kategori) VALUES ('$nama_kategori')";
            
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Kategori berhasil ditambahkan";
                $_SESSION['message_type'] = "success";
                header("Location: index.php#kategori");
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
    <title><?= $edit_mode ? 'Edit' : 'Tambah' ?> Kategori</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 0;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            margin: 0 auto;
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-body {
            padding: 30px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
            <h2><i class="fas fa-tags"></i> <?= $edit_mode ? 'Edit' : 'Tambah' ?> Kategori</h2>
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
                    <input type="hidden" name="id" value="<?= $kategori['id'] ?>">
                <?php endif; ?>
                
                <div class="mb-4">
                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama_kategori" 
                        value="<?= $edit_mode ? htmlspecialchars($kategori['nama_kategori']) : '' ?>" 
                        required autofocus>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="index.php#kategori" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>