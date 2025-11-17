<?php
require_once 'config.php';

$conn = getConnection();

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    
    $sql = "DELETE FROM items WHERE id = $id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Barang berhasil dihapus";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menghapus barang: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
}

$conn->close();
header("Location: index.php");
exit();
?>