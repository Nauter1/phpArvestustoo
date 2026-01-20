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
        'sssss',
        $_REQUEST['OpetajaNimi'],
        $_REQUEST['Paev'],
        $_REQUEST['Tund'],
        $_REQUEST['Klassiruum'],
        $_REQUEST['Periood']
    );
    $paring->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Konsultatsiooni lisamine</title>
    <!--<link rel="stylesheet" href="haalStyle.css">-->
</head>
<body>

<h2>Lisa Konsultatsioon</h2>
<form>
    <label>Opetaja Nimi:</label><br>
    <input type="text" name="OpetajaNimi"><br><br>

    <label>Paev:</label><br>
    <input type="text" name="Paev"><br><br>

    <label>Tund:</label><br>
    <input type="text" name="Tund"><br><br>

    <label>Klassiruum:</label><br>
    <input type="text" name="Klassiruum"><br><br>

    <label>Periood:</label><br>
    <input type="text" name="Periood"><br><br>

    <input type="submit" value="Lisa Konsultatsioon">
</form>

</body>
</html>