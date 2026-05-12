<?php
include('db.php');
session_start();

$error = ""; // Ovdje ćemo spremati poruku ako prijava ne uspije

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // DODANO: Dohvaćamo i stupac 'role' iz baze podataka
    $stmt = $con->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Provjera lozinke (mora biti hashirana u bazi pomoću password_hash)
        if (password_verify($password, $row['password'])) {
            // Spremamo podatke u sesiju
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            // DODANO: Spremanje uloge (admin ili user) u sesiju
            $_SESSION['role'] = $row['role']; 
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Pogrešna lozinka!";
        }
    } else {
        $error = "Korisnik ne postoji!";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Prijava - Svijet Filma</title>
    <link rel="stylesheet" href="public/style.css"> 
</head>
<body>
    <div class="login-container" style="max-width: 400px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: center;">
        <h2>Prijava u sustav</h2>
        
        <?php if($error != ""): ?>
            <p style="color: red; background: #fee; padding: 10px; border-radius: 5px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group" style="margin-bottom: 15px; text-align: left;">
                <label for="username">Korisničko ime:</label><br>
                <input type="text" id="username" name="username" style="width: 100%; padding: 8px;" required>
            </div>
            
            <div class="form-group" style="margin-bottom: 15px; text-align: left;">
                <label for="password">Lozinka:</label><br>
                <input type="password" id="password" name="password" style="width: 100%; padding: 8px;" required>
            </div>
            
            <button type="submit" style="width: 100%; padding: 10px; background-color: #333; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Prijavi se
            </button>
        </form>
        
        <p style="margin-top: 20px;">Nemate račun? <a href="registracija.php">Registrirajte se ovdje</a>.</p>
        <p><a href="index.php">Povratak na početnu</a></p>
    </div>
</body>
</html>