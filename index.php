<?php
// Wenn Formular abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Zugangsdaten prüfen
    if ($username === 'D.Reutter' && $password === 'CFJ0249') {
        // Weiterleitung zur Eventfrog-Seite
        header('Location: https://eventfrog.de/de/p/partys/pop-rock/dirndlknacker-live-beim-rsv-wullenstetten-auf-dem-maifest-7443305034215896607.html');
        exit;
    } else {
        $error = 'Benutzername oder Passwort ist falsch.';
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Benutzername:
            <input type="text" name="username" required>
        </label>
        <br><br>
        <label>
            Passwort:
            <input type="password" name="password" required>
        </label>
        <br><br>
        <button type="submit">Anmelden</button>
    </form>
</body>
</html>
