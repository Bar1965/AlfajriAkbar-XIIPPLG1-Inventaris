<?php
require_once 'config.php';

$conn = getConnection();

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    $check = $conn->query("SELECT COUNT(*) as count FROM items WHERE kategori_id = $id");
    $result = $check->fetch_assoc();
    
    if ($result['count'] > 0) {
        $_SESSION['message'] = "Kategori tidak dapat dihapus karena masih digunakan oleh " . $result['count'] . " barang";
        $_SESSION['message_type'] = "danger";
    } else {
        $sql = "DELETE FROM categories WHERE id = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Kategori berhasil dihapus";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal menghapus kategori: " . $conn->error;
            $_SESSION['message_type'] = "danger";
        }
    }
}

$conn->close();
header("Location: index.php#kategori");
exit();
?>