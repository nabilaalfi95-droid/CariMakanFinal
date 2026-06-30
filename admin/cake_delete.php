<?php
require_once '../config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM produk_cake WHERE id_cake = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: cakes_list.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: cakes_list.php");
}
?>
