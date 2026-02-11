<?php
include("include/conn.php");

if (isset($_POST['taluka']) && !isset($_POST['village'])) {
    // गाव मिळवा
    $taluka = $_POST['taluka'];
    $stmt = $conn->prepare("SELECT DISTINCT village FROM VeterinaryDispensary WHERE taluka=? ORDER BY village ASC");
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>गाव निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['village']."'>".$row['village']."</option>";
    }
}

if (isset($_POST['taluka']) && isset($_POST['village'])) {
    // Dispensary मिळवा
    $taluka = $_POST['taluka'];
    $village = $_POST['village'];
    
    $stmt = $conn->prepare("SELECT DispensaryName FROM VeterinaryDispensary WHERE taluka=? AND village=? ORDER BY DispensaryName ASC");
    $stmt->bind_param("ss", $taluka, $village);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>पशु चिकित्सालय निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['DispensaryName']."'>".$row['DispensaryName']."</option>";
    }
}
?> 

