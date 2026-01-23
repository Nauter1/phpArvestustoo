<?php
require('conf.php');
global $yhendus;
if (isset($_REQUEST['uus_kommentaar_id'])) {
    $paring = $yhendus->prepare(
        "UPDATE konsultatsioonid SET Kommentaar = CONCAT(Kommentaar,?) WHERE id = ?"
    );
    $komment2=$_REQUEST['uus_kommentaar']."\n";
    $paring->bind_param('si', $komment2,$_REQUEST['uus_kommentaar_id']);
    $paring->execute();
    //header("Location: " . $_SERVER['PHP_SELF']);
    //exit;
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Konsultatsioonide leht</title>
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
<h1>Konsultatsioonid</h1>
<form action="?" method="post">
    <label for="otsing">Periood:</label>
    <input type="number" min="1" max="4" name="otsing" id="otsing" placeholder="1">
    <input type="submit" value="Otsi">
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Õpetaja</th>
        <th>Päev</th>
        <th>Tund</th>
        <th>Klassiruum</th>
        <th>Periood</th>
        <th>Kommentaarid</th>

        <th>Kommentaari lisamine</th>
    </tr>

    <?php
    if(!empty($_POST["otsing"])) {
        $otsing = $_POST["otsing"]; //Et kontrollida perioodi järgi
     /*   $paring = $yhendus->prepare(
            "SELECT id, OpetajaNimi, Paev, Tund, Klassiruum, Periood, Kommentaar
     FROM konsultatsioonid WHERE Periood = $otsing Having (Count(OpetajaNimi) > 1)
     "
        );*/
        $paring = $yhendus->prepare("SELECT id, OpetajaNimi, Paev, Tund, Klassiruum, Periood, Kommentaar FROM konsultatsioonid 
                                    WHERE Periood = $otsing AND OpetajaNimi IN (SELECT OpetajaNimi FROM konsultatsioonid 
                                    WHERE Periood = $otsing Having count(OpetajaNimi) >= 2)"
        );
        $paring->bind_result(
            $id, $OpetajaNimi, $Paev, $Tund, $Klassiruum, $Periood, $Kommentaar
        );
        $paring->execute();


            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>" . htmlspecialchars($OpetajaNimi) . "</td>";
            echo "<td>" . htmlspecialchars($Paev) . "</td>";
            echo "<td>" . htmlspecialchars($Tund) . "</td>";
            echo "<td>" . htmlspecialchars($Klassiruum) . "</td>";
            echo "<td>" . htmlspecialchars($Periood) . "</td>";

            echo "<td>" . nl2br(htmlspecialchars($Kommentaar)) . "</td>";
            echo "<td>
        <form action='?' method='post' id='kommentaarform'>
            <input type='hidden' name='uus_kommentaar_id' value='$id'>
            <input type='text' name='uus_kommentaar' id='uus_kommentaar'>
            <input type='submit' value='OK'>
        </form>
    </td>";
            echo "</tr>";

    }
    else {
        $paring = $yhendus->prepare(
            "SELECT id, OpetajaNimi, Paev, Tund, Klassiruum, Periood, Kommentaar
     FROM konsultatsioonid 
     "
        );
        $paring->bind_result(
            $id, $OpetajaNimi, $Paev, $Tund, $Klassiruum, $Periood, $Kommentaar
        );
        $paring->execute();

        while ($paring->fetch()) {
            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>" . htmlspecialchars($OpetajaNimi) . "</td>";
            echo "<td>" . htmlspecialchars($Paev) . "</td>";
            echo "<td>" . htmlspecialchars($Tund) . "</td>";
            echo "<td>" . htmlspecialchars($Klassiruum) . "</td>";
            echo "<td>" . htmlspecialchars($Periood) . "</td>";

            echo "<td>" . nl2br(htmlspecialchars($Kommentaar)) . "</td>";
            echo "<td>
        <form action='?' method='post' id='kommentaarform'>
            <input type='hidden' name='uus_kommentaar_id' value='$id'>
            <input type='text' name='uus_kommentaar' id='uus_kommentaar'>
            <input type='submit' value='OK'>
        </form>
    </td>";
            echo "</tr>";
        }
    }
    ?>
</table>

<?php
if(!empty($_POST["otsing"])) {
    $otsing = $_POST["otsing"];
    $paring = $yhendus->prepare(
        "SELECT id, OpetajaNimi
     FROM konsultatsioonid where Periood = $otsing having Count(OpetajaNimi) < 2" /* Loodetavasti näitab kõik õpetajad kellel pole 2 konsultatsiooni*/
    );
    $paring->bind_result(
        $id, $OpetajaNimi
    );
    $paring->execute();

    echo "<h2>Vaba ajaga Õpetajad</h2>
<table>
    <tr>
        <th>Õpetaja</th>
    </tr>";

            if ($OpetajaNimi != "Kris") {
                echo "<tr><td>Kris</td></tr>";
            }
            if ($OpetajaNimi != "Mari") {
                echo "<tr><td>Mari</td></tr>";
            }
            if ($OpetajaNimi != "Jüri") {
                echo "<tr><td>Jüri</td></tr>";
            }
            if ($OpetajaNimi != "Anneli") {
                echo "<tr><td>Anneli</td></tr>";
            }

    }
?>
</table>
</body>
</html>
