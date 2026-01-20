<?php
require('conf.php');
global $yhendus;
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <title>Laulude leht</title>
    <!--<link rel="stylesheet" href="haalStyle.css">-->
</head>
<body>

<h1>Konsultatsioonid</h1>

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
    $paring = $yhendus->prepare(
        "SELECT id, OpetajaNimi, Paev, Tund, Klassiruum, Periood, Kommentaar
     FROM konsultatsioonid
     "
    /*having count(OpetajaNimi) > 1"  Kuna iga opetajal peab olema 2 konsultatsiooni iga periood*/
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

        echo "<td>".nl2br(htmlspecialchars($Kommentaar))."</td>";
        echo "<td>
        <form action='?' method='post' id='kommentaarform'>
            <input type='hidden' name='uus_kommentaar_id' value='$id'>
            <input type='text' name='uus_kommentaar' id='uus_kommentaar'>
            <input type='submit' value='OK'>
        </form>
    </td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>Konsultatsioonideta Õpetajad</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Õpetaja</th>
        <th>Periood</th>
    </tr>
<?php
$paring = $yhendus->prepare(
    "SELECT id, OpetajaNimi, Periood
     FROM konsultatsioonid" /* Loodetavasti näitab kõik õpetajad kellel pole 2 konsultatsiooni*/
);
$paring->bind_result(
    $id, $OpetajaNimi, $Periood
);
$paring->execute();

while ($paring->fetch()) {
    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td>" . htmlspecialchars($OpetajaNimi) . "</td>";
    echo "<td>" . htmlspecialchars($Periood) . "</td>";

    echo "<td>".nl2br(htmlspecialchars($Kommentaar))."</td>";
    echo "<td>
        <form action='?' method='post' id='kommentaarform'>
            <input type='hidden' name='uus_kommentaar_id' value='$id'>
            <input type='text' name='uus_kommentaar' id='uus_kommentaar'>
            <input type='submit' value='OK'>
        </form>
    </td>";
    echo "</tr>";
}
?>
</table>
</body>
</html>
