
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Konsultatsiooni lisamine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <ul>
        <li><a href="konsultatsiooniLisamine.php">Lisa Konsultatsioon</a></li>
        <li><a href="konsultatsiooniVaadeTava.php">Tavakasutaja</a></li>
        <li><a href="konsultatsiooniVaadeAdmin.php">Admin</a></li>
    </ul>
</nav>
<h2>Lisa Konsultatsioon</h2>
<form>
    <label for="opetajaNimi">Vali Õpetaja:</label><br>
    <select name="OpetajaNimi" id="OpetajaNimi">
        <option value="Kris">Kris</option>
        <option value="Mari">Mari</option>
        <option value="Jüri">Jüri</option>
        <option value="Anneli">Anneli</option>
    </select> <br><br>

    <label for="Paev">Vali nädalapäev:</label><br>
    <select name="Paev" id="Paev">
        <option value="Esmaspäev">Esmaspäev</option>
        <option value="Teisipäev">Teisipäev</option>
        <option value="Kolmapäev">Kolmapäev</option>
        <option value="Neljapäev">Neljapäev</option>
        <option value="Reede">Reede</option>
    </select> <br><br>

    <label for="Tund">Tund:</label><br>
    <input type="number" min="1" max="12" name="Tund" id="Tund" placeholder="1"><br><br>

    <label for="Klassiruum">Klassiruum:</label><br>
    <input type="text" name="Klassiruum" placeholder="A001" id="Klassiruum"><br><br>

    <label for="Periood">Periood:</label><br>
    <input type="number" min="1" max="4" name="Periood" id="Periood" placeholder="1"><br><br>

    <input type="submit" value="Lisa Konsultatsioon" id="Lisa">
</form>
<?php
require('conf.php');
global $yhendus;

/* Laulu lisamine */
if (
    isset($_REQUEST['OpetajaNimi'], $_REQUEST['Periood']) &&
    !empty($_REQUEST['OpetajaNimi']) &&
    !empty($_REQUEST['Periood'])
) {
    $paring = $yhendus->prepare(
        "INSERT INTO konsultatsioonid (OpetajaNimi, Paev, Tund, Klassiruum, Periood)
         VALUES (?, ?, ?, ?, ?)"
    );
    $paring->bind_param(
        'ssisi',
        $_REQUEST['OpetajaNimi'],
        $_REQUEST['Paev'],
        $_REQUEST['Tund'],
        $_REQUEST['Klassiruum'],
        $_REQUEST['Periood']
    );
    $paring->execute();
    echo "<h2>Konsultatsioon lisatud!</h2>";
    //header("Location: " . $_SERVER['PHP_SELF']);
    //exit;
}
?>
</body>
</html>