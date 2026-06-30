<?php
require_once '../config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // First, let's get the id_pelanggan to also delete the customer data if necessary, 
    // or just delete the order. In a real system, you might not delete the customer.
    // However, for this simple CRUD assignment, we can just delete the pemesanan.
    // ON DELETE CASCADE on FK will handle linked constraints if any, but pemesanan is the child table.
    
    $sql = "DELETE FROM pemesanan WHERE id_pesanan = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: orders_list.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: orders_list.php");
}
?>
