<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Dohvaćamo samo filmove koje je ovaj korisnik dodao
$sql = "SELECT movies.* FROM movies 
        JOIN zeljeni_filmovi ON movies.id = zeljeni_filmovi.movie_id 
        WHERE zeljeni_filmovi.user_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Moja Videoteka</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <header>
        <h1>Moja Osobna Videoteka</h1>
        <p>Korisnik: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        <a href="index.php">Natrag na popis svih filmova</a>
    </header>

    <main style="padding: 20px;">
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Naslov</th>
                    <th>Godina</th>
                    <th>Ocjena</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['naslov']); ?></td>
                            <td><?php echo $row['godina']; ?></td>
                            <td><?php echo $row['ocjena']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">Još niste dodali niti jedan film.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>