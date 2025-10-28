<?php
include('baza.php');
session_start();

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $sifra = $_POST['sifra'];

    $sql = "SELECT * FROM korisnici WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // ako su šifre obične (ne hashirane) koristi ovo:
        if ($sifra == $user['sifra']) {
            $_SESSION['korisnik_id'] = $user['id'];
            $_SESSION['korisnik_ime'] = $user['ime'];
            header("Location: index.php");
            exit;
        } else {
            echo "Pogrešna šifra.";
        }
    } else {
        echo "Korisnik ne postoji.";
    }
}
?>

<form method="POST" action="">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Šifra:</label><br>
    <input type="password" name="sifra" required><br><br>

    <button type="submit" name="submit">Prijavi se</button>
</form>

