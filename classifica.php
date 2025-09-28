<?php
    // --- DATI SQUADRA 1 ---
    $squadra1 = $_GET['squadra1'];
    $vinte1 = $_GET['vinte1'];
    $pareggiate1 = $_GET['pareggiate1'];
    $perse1 = $_GET['perse1'];

    // --- DATI SQUADRA 2 ---
    $squadra2 = $_GET['squadra2'];
    $vinte2 = $_GET['vinte2'];
    $pareggiate2 = $_GET['pareggiate2'];
    $perse2 = $_GET['perse2'];

    // Calcolo punti (3 per vittoria, 1 per pareggio)
    $punti1 = ($vinte1 * 3) + ($pareggiate1 * 1);
    $punti2 = ($vinte2 * 3) + ($pareggiate2 * 1);

    // Partite giocate
    $partite1 = $vinte1 + $pareggiate1 + $perse1;
    $partite2 = $vinte2 + $pareggiate2 + $perse2;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classifica finale</title>
</head>
<body>
    <h2>Dati inseriti</h2>
    <table>
        <tr>
            <th>Squadra</th>
            <th>Vinte</th>
            <th>Pareggiate</th>
            <th>Perse</th>
        </tr>
        <tr>
            <td><?php echo $squadra1; ?></td>
            <td><?php echo $vinte1; ?></td>
            <td><?php echo $pareggiate1; ?></td>
            <td><?php echo $perse1; ?></td>
        </tr>
        <tr>
            <td><?php echo $squadra2; ?></td>
            <td><?php echo $vinte2; ?></td>
            <td><?php echo $pareggiate2; ?></td>
            <td><?php echo $perse2; ?></td>
        </tr>
    </table>

    <h2>Classifica</h2>
    <?php 
        if ($punti1 > $punti2) {
            echo "$squadra1 = $punti1 punti<br>";
            echo "$squadra2 = $punti2 punti<br>";
        } else if ($punti2 > $punti1) {
            echo "$squadra2 = $punti2 punti<br>";
            echo "$squadra1 = $punti1 punti<br>";
        } else {
            echo "$squadra1 = $punti1 punti<br>";
            echo "$squadra2 = $punti2 punti<br>";
            echo "Le due squadre hanno lo stesso punteggio.<br>";
        }

        if ($partite1 != $partite2) {
            echo "Attenzione: il numero di partite giocate non coincide!<br>";
        }
    ?>
</body>
</html>