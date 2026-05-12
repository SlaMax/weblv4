<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Morate biti prijavljeni.");
}

$user_id = $_SESSION['user_id'];
$movie_id = $_GET['id'];

// 1. Prvo provjeravamo postoji li taj film već u videoteci tog korisnika
$check = $con->prepare("SELECT id FROM zeljeni_filmovi WHERE user_id = ? AND movie_id = ?");
$check->bind_param("ii", $user_id, $movie_id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows > 0) {
    // Ako već postoji, nemoj dodavati nego ga vrati natrag uz poruku (opcionalno)
    echo "<script>alert('Ovaj film je već u vašoj videoteci!'); window.location.href='index.php';</script>";
    exit();
}

// 2. Dohvaćamo podatke o filmu za provjeru ocjene (Zadatak 1.a)
$stmt = $con->prepare("SELECT naslov, ocjena FROM movies WHERE id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

// 3. Provjera niske ocjene (Upozorenje)
if ($movie['ocjena'] < 5.0 && !isset($_GET['confirm'])) {
    echo "<div style='border: 2px solid red; padding: 20px; text-align: center; margin-top: 50px; font-family: sans-serif;'>";
    echo "<h2 style='color: red;'> Upozorenje!</h2>";
    echo "<p>Film <strong>" . htmlspecialchars($movie['naslov']) . "</strong> ima nisku ocjenu (" . $movie['ocjena'] . ").</p>";
    echo "<p>Želite li ga ipak dodati?</p>";
    echo "<a href='dodaj_u_videoteku.php?id=$movie_id&confirm=true' style='background: red; color: white; padding: 10px; text-decoration: none;'>Da, dodaj</a> ";
    echo "<a href='index.php' style='background: gray; color: white; padding: 10px; text-decoration: none;'>Odustani</a>";
    echo "</div>";
    exit();
}

// 4. Ako je sve u redu, dodaj film
$insert = $con->prepare("INSERT INTO zeljeni_filmovi (user_id, movie_id) VALUES (?, ?)");
$insert->bind_param("ii", $user_id, $movie_id);

if ($insert->execute()) {
    header("Location: moja_videoteka.php");
} else {
    echo "Greška prilikom dodavanja.";
}
?>