<?php
include('db.php');
session_start();

// 1. Logika za dohvat filmova s pretraživanjem
$search_query = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $sql = "SELECT * FROM movies WHERE naslov LIKE ? OR zanr LIKE ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM movies";
    $result = mysqli_query($con, $sql);
}

// Provjera je li korisnik admin (pomoćna varijabla za lakši kôd niže)
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pregled baze filmova s detaljnim statistikama">
    <meta name="author" content="Robert Slamnjaković">
    
    <link rel="stylesheet" href="public/style.css">
    <title>Baza Filmova - Početna</title>
</head>
<body>

    <header>
        <h1>Svijet Filma</h1>
        <p>Dobrodošli, 
            <?php 
            echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : "goste"; 
            ?>!
            <?php if($is_admin) echo " <b style='color:yellow;'>(Administrator)</b>"; ?>
        </p>
    </header>

    <nav>
        <input type="checkbox" id="menu-toggle" class="menu-checkbox">
        <label for="menu-toggle" class="hamburger">
            <span></span><span></span><span></span>
        </label>

        <ul class="nav-links">
            <li><a href="index.php">Početna</a></li>
            <li><a href="galerija.php">Galerija</a></li>
            <li><a href="grafikon.php">Grafikon</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="moja_videoteka.php">Moja Videoteka</a></li>
                <li><a href="logout.php">Odjava</a></li>
            <?php else: ?>
                <li><a href="login.php">Prijava</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="grid-container">
        
        <section class="table-section">
            <h2>Popis Filmova</h2>

            <div style="margin-bottom: 20px;">
                <form method="GET" action="index.php">
                    <input type="text" name="search" placeholder="Pretraži po naslovu ili žanru..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit">Pretraži</button>
                    <a href="index.php" style="margin-left:10px; text-decoration:none; color:gray;">Očisti</a>
                </form>
            </div>

            <?php if (isset($_GET['poruka'])): ?>
                <p style="color: green; font-weight: bold;"><?php echo htmlspecialchars($_GET['poruka']); ?></p>
            <?php endif; ?>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Naslov</th>
                            <th>Godina</th>
                            <th>Žanr</th>
                            <th>Trajanje</th>
                            <th>Država</th>
                            <th>Ocjena</th>
                            <th>Akcija</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row["id"]; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row["naslov"]); ?></strong></td>
                                    <td><?php echo $row["godina"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["zanr"]); ?></td>
                                    <td><?php echo $row["trajanje"]; ?> min</td>
                                    <td><?php echo htmlspecialchars($row["drzava"]); ?></td>
                                    <td><b style="color: #f39c12;"><?php echo $row["ocjena"]; ?></b></td>
                                    <td>
                                        <?php if (isset($_SESSION['user_id'])): ?>
                                            <a href="dodaj_u_videoteku.php?id=<?php echo $row["id"]; ?>" class="btn-action">Dodaj</a>

                                            <?php if ($is_admin): ?>
                                                <a href="obrisi_film.php?id=<?php echo $row['id']; ?>" 
                                                   onclick="return confirm('Jeste li sigurni da želite obrisati ovaj film?')" 
                                                   style="color: #e74c3c; margin-left: 10px; font-weight: bold;">Obriši</a>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <small style="color: gray;">Prijavi se</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align:center;">Nema pronađenih filmova.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="sidebar">
            <h3>Izdvojeni Film</h3>
            <picture>
                <img src="public/image/poster.png" alt="Poster" class="featured-img" style="width:100%; border-radius:8px;">
            </picture>
            <p style="margin-top:10px;"><strong>Zanimljivost:</strong> Film <em>The Avengers</em> postavio je nove standarde za superherojske franšize.</p>
        </aside>

        <article class="news-article">
            <h2>Najnovije vijesti</h2>
            <p>Uskoro izlazi novi Spiderman: Brand New Day. Fanovi širom svijeta s nestrpljenjem očekuju prve trailere!</p>
        </article>

    </main>

    <footer style="text-align: center; padding: 20px; background: #333; color: white; margin-top: 20px;">
        <p>&copy; 2026. Robert Slamnjaković | Web Programiranje LV4</p>
    </footer>

</body>
</html>