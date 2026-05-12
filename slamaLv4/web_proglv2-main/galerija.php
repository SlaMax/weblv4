<?php
include('db.php');
session_start();

// Učitavanje slika iz JSON datoteke
$json_data = file_get_contents('images.json');
$images = json_decode($json_data, true);

// Logika za spremanje ocjene
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $korisnik_id = $_SESSION['user_id'];
    $slika_id = $_POST['slika_id']; // To su p1, p2...
    $ocjena = $_POST['ocjena'];

    // Provjeri je li korisnik već ocijenio ovu sliku
    $check = $con->prepare("SELECT id FROM ocjene_slika WHERE korisnik_id = ? AND slika_id = ?");
    $check->bind_param("is", $korisnik_id, $slika_id); // "is" jer je slika_id string (p1)
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $stmt = $con->prepare("UPDATE ocjene_slika SET ocjena = ? WHERE korisnik_id = ? AND slika_id = ?");
        $stmt->bind_param("iis", $ocjena, $korisnik_id, $slika_id);
    } else {
        $stmt = $con->prepare("INSERT INTO ocjene_slika (korisnik_id, slika_id, ocjena) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $korisnik_id, $slika_id, $ocjena);
    }
    $stmt->execute();
    header("Location: galerija.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Galerija - Svijet Filma</title>
    <link rel="stylesheet" href="public/style.css">
    <style>
        .galerija-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; padding: 20px; }
        .kartica { border: 1px solid #ccc; padding: 15px; text-align: center; border-radius: 8px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .kartica img { max-width: 100%; height: 200px; object-fit: cover; border-radius: 4px; display: block; margin: 0 auto 10px; }
        .nav-links { display: flex; list-style: none; background: #333; padding: 10px; }
        .nav-links li { margin-right: 20px; }
        .nav-links a { color: white; text-decoration: none; }
    </style>
</head>
<body>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Početna</a></li>
            <li><a href="galerija.php">Galerija</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="moja_videoteka.php">Moja Videoteka</a></li>
                <li><a href="logout.php">Odjava</a></li>
            <?php else: ?>
                <li><a href="login.php">Prijava</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main>
        <h1 style="text-align:center; margin-top: 20px;">Galerija Slika</h1>
        <div class="galerija-grid">
            <?php foreach ($images as $img): 
                // 1. Priprema podataka iz JSON-a
                $slika_id_json = $img['id'];   // p1, p2...
                $slika_putanja = $img['url'];  // image/photo1.png
                $slika_opis = $img['opis'];    // Opis slike

                // 2. Dohvaćanje prosječne ocjene iz baze za tu sliku
                $stmt = $con->prepare("SELECT AVG(ocjena) as prosjek, COUNT(*) as broj FROM ocjene_slika WHERE slika_id = ?");
                $stmt->bind_param("s", $slika_id_json);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                $prosjek = ($res['prosjek']) ? round($res['prosjek'], 1) : "Nema ocjena";
            ?>
                <div class="kartica">
                    <img src="public/<?php echo $slika_putanja; ?>" alt="<?php echo htmlspecialchars($slika_opis); ?>">
                    
                    <h3><?php echo htmlspecialchars($slika_opis); ?></h3>
                    
                    <p>Prosječna ocjena: <strong><?php echo $prosjek; ?></strong> (<?php echo $res['broj']; ?>)</p>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="galerija.php" method="POST">
                            <input type="hidden" name="slika_id" value="<?php echo $slika_id_json; ?>">
                            <select name="ocjena" style="padding: 5px;">
                                <option value="1">1 ★</option>
                                <option value="2">2 ★</option>
                                <option value="3">3 ★</option>
                                <option value="4">4 ★</option>
                                <option value="5">5 ★</option>
                            </select>
                            <button type="submit" style="padding: 5px 10px; cursor: pointer;">Ocijeni</button>
                        </form>
                    <?php else: ?>
                        <p><small>Prijavite se za ocjenjivanje</small></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer style="text-align: center; padding: 20px; margin-top: 20px; background: #eee;">
        <p>&copy; 2026. Robert Slamnjaković | LV4 Galerija</p>
    </footer>

</body>
</html>