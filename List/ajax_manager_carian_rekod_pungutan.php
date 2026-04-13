<?php
// Include database connection
include 'db_connect.php';


// Get parameters from AJAX request
$rekod_pintu = isset($_GET['rekod_pintu']) ? $_GET['rekod_pintu'] : '';
$rekod_norujukan = isset($_GET['rekod_norujukan']) ? $_GET['rekod_norujukan'] : '';
$rekod_namafirma = isset($_GET['rekod_namafirma']) ? $_GET['rekod_namafirma'] : '';
$rekod_tarikhisih_awal = isset($_GET['rekod_tarikhisih_awal']) ? $_GET['rekod_tarikhisih_awal'] : '';
$rekod_tarikhisih_akhir = isset($_GET['rekod_tarikhisih_akhir']) ? $_GET['rekod_tarikhisih_akhir'] : '';
$rekod_emel = isset($_GET['rekod_emel']) ? $_GET['rekod_emel'] : '';

// Build SQL query
$sql = "SELECT * FROM Isihan_Pungutan_Aktiviti_List WHERE 1=1";

if (!empty($rekod_emel)) {
    $rekod_emel = $conn->real_escape_string($rekod_emel);
    $sql .= " AND Emel = '$rekod_emel'";
}

if (!empty($rekod_pintu)) {
    $rekod_pintu = $conn->real_escape_string($rekod_pintu);
    $sql .= " AND Pintu = '$rekod_pintu'";
}

if (!empty($rekod_norujukan)) {
    $rekod_norujukan = $conn->real_escape_string($rekod_norujukan);
    $sql .= " AND NoRujukan = '$rekod_norujukan'";
}

if (!empty($rekod_namafirma)) {
    $rekod_namafirma = $conn->real_escape_string($rekod_namafirma);
    $sql .= " AND NamaFirma LIKE '%$rekod_namafirma%'";
}

if (!empty($rekod_tarikhisih_awal) && !empty($rekod_tarikhisih_akhir)) {
    $rekod_tarikhisih_awal = $conn->real_escape_string($rekod_tarikhisih_awal);
    $rekod_tarikhisih_akhir = $conn->real_escape_string($rekod_tarikhisih_akhir);
    // HTML5 date input already provides yyyy-mm-dd format
    $sql .= " AND DATE(DatetimeEmel) BETWEEN '$rekod_tarikhisih_awal' AND '$rekod_tarikhisih_akhir'";
} elseif (!empty($rekod_tarikhisih_awal)) {
    $rekod_tarikhisih_awal = $conn->real_escape_string($rekod_tarikhisih_awal);
    // HTML5 date input already provides yyyy-mm-dd format
    $sql .= " AND DATE(DatetimeEmel) >= '$rekod_tarikhisih_awal'";
}

// Add sorting by date (ascending) then by pintu (ascending)
$sql .= " ORDER BY DatetimeEmel ASC, Pintu ASC";
echo $sql;
// Execute query
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Display results in table format
    echo "<table class='table table-striped' style='border: 2px solid black; border-collapse: collapse;'>";
    echo "<tr><th style='border: 1px solid black;'>Tarikh Isihan</th><th style='border: 1px solid black;'>No. Box (Pintu)</th><th style='border: 1px solid black;'>No. Rujukan</th><th style='border: 1px solid black;'>Nama Firma</th><th style='border: 1px solid black;'>Emel</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='border: 1px solid black;'>" . ($row['DatetimeEmel'] ? date('d/m/Y', strtotime($row['DatetimeEmel'])) : '-') . "</td>";
        echo "<td style='border: 1px solid black;'>" . $row['Pintu'] . "</td>";
        echo "<td style='border: 1px solid black;'>" . $row['NoRujukan'] . "<br>" . $row['NoRujukan'] . "</td>";
        echo "<td style='border: 1px solid black;'>" . $row['NamaFirma'] . "</td>";
        echo "<td style='border: 1px solid black;'>" . $row['Emel'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tiada rekod ditemui.</p>";
}

$conn->close();
?>