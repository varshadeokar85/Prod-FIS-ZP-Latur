<?php
include('include/conn.php');

if (!empty($_POST['taluka']) && !empty($_POST['health_center_name'])) {

    $taluka = $_POST['taluka'];
    $facility_name = $_POST['health_center_name'];

    echo $sql = "SELECT subcenter 
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka' 
             AND Facility_Type = 'Subcenter' 
            ORDER BY subcenter ASC";

    $res = mysqli_query($conn, $sql);

    echo '<option value="">उपकेंद्र निवडा</option>';

    while ($row = mysqli_fetch_assoc($res)) {
        echo '<option value="' . $row['subcenter'] . '">' . $row['subcenter'] . '</option>';
    }
}

mysqli_close($conn);
?>
