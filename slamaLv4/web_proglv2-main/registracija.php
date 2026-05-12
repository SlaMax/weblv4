<?php
include('db.php');
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Provjera jesu li lozinke iste
    if ($password !== $confirm_password) {
        $message = "Lozinke se ne podudaraju!";
    } else {
        // 2. Provjera postoji li već korisnik s tim imenom
        $check_stmt = $con->prepare("SELECT id FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $message = "Korisničko ime je zauzeto!";
        } else {
            // 3. Hashiranje lozinke (Sigurnosni zahtjev LV4)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Zadana uloga

            // 4. Unos u bazu
            $stmt = $con->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $message = "Registracija uspješna! Možete se <a href='login.php'>prijaviti</a>.";
            } else {
                $message = "Greška prilikom registracije.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija - Svijet Filma</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Registracija novog korisnika</h2>
        
        <?php if($message != ""): ?>
            <p style="padding: 10px; background: #f0f0f0; border: 1px solid #ccc;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="registracija.php" method="POST">
            <div class="form-group">
                <label>Korisničko ime:</label><br>
                <input type="text" name="username" required>
            </div>
            <br>
            <div class="form-group">
                <label>Lozinka:</label><br>
                <input type="password" name="password" required>
            </div>
            <br>
            <div class="form-group">
                <label>Ponovite lozinku:</label><br>
                <input type="password" name="confirm_password" required>
            </div>
            <br>
            <button type="submit">Registriraj se</button>
        </form>
        <p>Već imate račun? <a href="login.php">Prijavite se ovdje</a>.</p>
    </div>
</body>
</html>