<?php
require('conf.php');
global $yhendus;

function deletekomment($id){
    global $yhendus;
    $paring = $yhendus->prepare(
        "UPDATE konsultatsioonid SET Kommentaar = '' WHERE id = ?"
    );
    $paring->bind_param('i', $id);
    $paring->execute();
}

function delete($id){
    global $yhendus;
    $paring = $yhendus->prepare(
        "DELETE FROM konsultatsioonid WHERE id = ?"
    );
    $paring->bind_param('i', $id);
    $paring->execute();
}

if(isset($_REQUEST['delete'])){
    delete($_REQUEST['delete']);
}

if(isset($_REQUEST['deletekomment'])){
    deletekomment($_REQUEST['deletekomment']);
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
<h1>Admin Paneel</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Õpetaja</th>
        <th>Päev</th>
        <th>Tund</th>
        <th>Klassiruum</th>
        <th>Periood</th>
        <th>Kommentaarid</th>
        <th>Tühjenda</th>
        <th>Kustuta</th>
    </tr>

    <?php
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
            echo "<td><a href='?deletekomment=$id'>Tühjenda</a></td>";
            echo "<td><a href='?delete=$id'>Kustuta</a></td>";
            echo "</tr>";
        }
    ?>
</table>
</table>
</body>
</html>