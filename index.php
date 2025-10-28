<?php
session_start();
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Početna stranica</title>
</head>
<body>

<!-- Navigacija -->
<nav>
    <a href="index.php">Glavna</a> |
    <?php if(isset($_SESSION['korisnik_id'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>

<h2>Dobrodošli u naš mini web shop!</h2>

<?php
if (isset($_SESSION['korisnik_ime'])) {
    echo "<p>Prijavljeni ste kao <strong>" . $_SESSION['korisnik_ime'] . "</strong></p>";
} else {
    echo "<p>Niste prijavljeni.</p>";
}
?>

</body>
</html>

