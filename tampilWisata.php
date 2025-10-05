<?php
$send = file_get_contents("http://localhost/rekayasaweb/pertemuan2/getWisata.php");

$data = json_decode($send, true);

if (is_array($data) && count($data) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>
            <tr>
                <th>ID</th>
                <th>KOTA</th>
                <th>LANDMARK</th>
                <th>TARIF</th>
            </tr>";
    foreach ($data as $row) {
        echo "<tr>
                <td>{$row['id_wisata']}</td>
                <td>{$row['kota']}</td>
                <td>{$row['landmark']}</td>
                <td>{$row['tarif']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Data kosong atau JSON tidak valid!";
}
