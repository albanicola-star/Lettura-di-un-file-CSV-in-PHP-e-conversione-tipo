<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Lettura File CSV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Log Data dal File CSV</h2>

    <?php
    $file = fopen('pokemon.csv', 'r');
    fgetcsv($file);

    $data = [];
    while (($row = fgetcsv($file, 0, ',')) !== false) {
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
            'Legendary'  => $row[12] === 'True'
        ];
    }
    fclose($file);
    // var_dump($data);

    echo "<table>";
    echo "<tr>
            <th>#</th>
            <th>Name</th>
            <th>Type 1</th>
            <th>Type 2</th>
            <th>Total</th>
            <th>HP</th>
            <th>Attack</th>
            <th>Defense</th>
            <th>Sp. Atk</th>
            <th>Sp. Def</th>
            <th>Speed</th>
            <th>Generation</th>
            <th>Legendary</th>
          </tr>";

    for ($i = 0; $i < count($data); $i++) {
        $leg = $data[$i]['Legendary'] ? 'True' : 'False';
        
        echo "<tr>
                <td>{$data[$i]['#']}</td>
                <td>{$data[$i]['Name']}</td>
                <td>{$data[$i]['Type 1']}</td>
                <td>{$data[$i]['Type 2']}</td>
                <td>{$data[$i]['Total']}</td>
                <td>{$data[$i]['HP']}</td>
                <td>{$data[$i]['Attack']}</td>
                <td>{$data[$i]['Defense']}</td>
                <td>{$data[$i]['Sp. Atk']}</td>
                <td>{$data[$i]['Sp. Def']}</td>
                <td>{$data[$i]['Speed']}</td>
                <td>{$data[$i]['Generation']}</td>
                <td>$leg</td>
              </tr>";
    }
    echo "</table>";
    ?>

</body>
</html>