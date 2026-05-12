<?php
session_start();
include('db.php');

$photo_id = $_GET['id']; // ID slike koju korisnik gleda

// Ako je korisnik poslao ocjenu
if (isset($_POST['rating']) && isset($_SESSION['user_id'])) {
    $rating = $_POST['rating'];
    $user_id = $_SESSION['user_id'];

    // Upit koji ažurira ocjenu ako već postoji ili umeće novu [cite: 70, 71]
    $stmt = $con->prepare("INSERT INTO ratings (id_korisnik, id_slika, ocjena) 
                           VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE ocjena = ?");
    $stmt->bind_param("iiii", $user_id, $photo_id, $rating, $rating);
    $stmt->execute();
}

// Izračun prosječne ocjene [cite: 72, 87]
$avg_res = $con->query("SELECT AVG(ocjena) as prosjek FROM ratings WHERE id_slika = $photo_id");
$avg_row = $avg_res->fetch_assoc();
$prosjek = round($avg_row['prosjek'], 1);
?>

<div class="photo-container">
    <img src="Slike/vasa_slika.jpg" alt="Foto">
    <p>Prosječna ocjena: <?php echo $prosjek ?: "Nema ocjena"; ?> ★</p>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post">
            <select name="rating">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <button type="submit">Ocijeni</button>
        </form>
    <?php endif; ?>
</div>