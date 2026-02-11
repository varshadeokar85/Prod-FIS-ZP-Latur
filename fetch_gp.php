<?php
include('include/conn.php');

if (!empty($_POST['taluka'])) {

    $taluka = $_POST['taluka'];

    $sql = "SELECT DISTINCT GP_Name
        FROM grampanchayatData
        WHERE Block = ?
          AND GP_Name IS NOT NULL
          AND GP_Name != ''
        ORDER BY GP_Name";


    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $res = $stmt->get_result();

    echo '<option value="">ग्रामपंचायत निवडा</option>';

    while ($row = $res->fetch_assoc()) {
        echo '<option value="' . htmlspecialchars($row['GP_Name']) . '">'
           . htmlspecialchars($row['GP_Name']) .
           '</option>';
    }

    $stmt->close();
}

$conn->close();
