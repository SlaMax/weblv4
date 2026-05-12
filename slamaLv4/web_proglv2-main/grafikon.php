<?php
include('db.php');
session_start();

// 1. Dohvat podataka za grafikon (Broj filmova po žanru)
$sql = "SELECT zanr, COUNT(*) as broj_filmova FROM movies GROUP BY zanr";
$result = mysqli_query($con, $sql);

$labels = [];
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['zanr'];
    $data[] = $row['broj_filmova'];
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Statistika Filmova - Grafikon</title>
    <link rel="stylesheet" href="public/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Početna</a></li>
            <li><a href="galerija.php">Galerija</a></li>
            <li><a href="grafikon.php">Grafikon</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="moja_videoteka.php">Moja Videoteka</a></li>
                <li><a href="logout.php">Odjava</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main style="padding: 40px; max-width: 800px; margin: 0 auto;">
        <h2 style="text-align: center;">Broj filmova po žanrovima</h2>
        
        <canvas id="movieChart"></canvas>
    </main>

    <script>
        // Prosljeđivanje PHP podataka u JavaScript
        const labels = <?php echo json_encode($labels); ?>;
        const data = <?php echo json_encode($data); ?>;

        const ctx = document.getElementById('movieChart').getContext('2d');
        const movieChart = new Chart(ctx, {
            type: 'bar', // Možeš promijeniti u 'pie' ili 'doughnut'
            data: {
                labels: labels,
                datasets: [{
                    label: 'Broj filmova',
                    data: data,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ],
                    borderColor: 'rgba(0, 0, 0, 0.1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

    <footer style="text-align: center; margin-top: 50px;">
        <p>&copy; 2026 Robert Slamnjaković | LV4 Statistika</p>
    </footer>
</body>
</html>