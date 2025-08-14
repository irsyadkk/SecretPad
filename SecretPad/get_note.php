<?php
session_start();
include "connect.php";

if (!empty($_GET['judul']) && !empty($_SESSION['email'])) {
    $judul = mysqli_real_escape_string($connect, $_GET['judul']);
    $email = $_SESSION['email'];

    $query = mysqli_query($connect, "SELECT * FROM notes WHERE email='$email' AND judul='$judul'");
    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        echo json_encode([
            'judul' => $data['judul'],
            'note' => $data['note'] // Asumsi field note menyimpan isi pesan
        ]);
    } else {
        echo json_encode(['error' => 'Data not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
