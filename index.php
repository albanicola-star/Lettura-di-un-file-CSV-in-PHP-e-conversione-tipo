<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lettura File CSV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Log Data dal File CSV</h2>

    <?php
    $file = fopen('pokemon.csv', 'r');

    if (!$file) {
        die("Errore nell'apertura del file");
    }

    $headers = fgetcsv($file, 0, ',');

    $data = [];
    while (($row = fgetcsv($file, 0, ',')) !== false) {
        if (count($row) < 13) continue;

        $data[] = [
            '#'          => (int) $row[0],
            'Name'       => (string) $row[1],
            'Type 1'     => (string) $row[2],
            'Type 2'     => (string) $row[3],
            'Total'      => (int) $row[4],
            'HP'         => (int) $row[5],
            'Attack'     => (int) $row[6],
            'Defense'    => (int) $row[7],
            'Sp. Atk'    => (int) $row[8],
            'Sp. Def'    => (int) $row[9],
            'Speed'      => (int) $row[10],
            'Generation' => (int) $row[11],
            'Legendary'  => filter_var($row[12], FILTER_VALIDATE_BOOLEAN)
        ];
    }

    fclose($file);
    // var_dump($data);

    echo "<table>";

    echo "<tr>";
    foreach ($headers as $cell) {
        echo "<th>" . htmlspecialchars($cell) . "</th>";
    }
    echo "</tr>";

    foreach ($data as $pokemon) {
        echo "<tr>";
        foreach ($pokemon as $key => $cell) {
            if ($key === 'Legendary') {
                echo "<td>" . ($cell ? 'True' : 'False') . "</td>";
            } else {
                echo "<td>" . htmlspecialchars((string) $cell) . "</td>";
            }
        }
        echo "</tr>";
    }

    echo "</table>";
    ?>

</body>
</html>