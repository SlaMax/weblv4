<?php
include('db.php');
session_start();

// Provjera: jesi li prijavljen I jesi li admin?
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Pristup odbijen! Samo administratori mogu brisati filmove.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $con->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?poruka=Film obrisan");
    } else {
        echo "Greška pri brisanju.";
    }
}
?>