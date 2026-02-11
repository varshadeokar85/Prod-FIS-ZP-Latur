 <?php
include('include/conn.php');
if ($_SERVER["REQUEST_METHOD"] == "POST" &&  isset($_POST['taluka'])) {
    $taluka = $_POST['taluka'];
    $facilityType = $_POST['type'] ?? 'Subcenter';
    if($facilityType!='Subcenter') {
        $facCon = "AND Facility_Type = '$facilityType'";
    }else{
        $facCon = "AND Facility_Type != 'Subcenter'";
    }


    $sql = "SELECT DISTINCT Facility_Name
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka'  
              $facCon
            ORDER BY Facility_Name ASC";

    $result = $conn->query($sql);
echo "<option value=''>आरोग्य केंद्र निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['Facility_Name']) . "'>" 
            . htmlspecialchars($row['Facility_Name']) . "</option>";
    }
}

 $conn->close();

?> 

<?php


// include('include/conn.php');

// if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['taluka'])) {

//     $taluka = trim($_POST['taluka']);

//     $sql = "SELECT DISTINCT health_center_number, health_center_name
//             FROM health_department_info
//             WHERE taluka = ?
//               AND health_center_name IS NOT NULL
//               AND health_center_name != ''
//             ORDER BY health_center_name ASC";

//     if ($stmt = $conn->prepare($sql)) {
//         $stmt->bind_param("s", $taluka);
//         $stmt->execute();
//         $res = $stmt->get_result();

//         echo '<option value="">प्रा. आ. केंद्र निवडा</option>';

//         while ($row = $res->fetch_assoc()) {
//             echo '<option value="' . htmlspecialchars($row['health_center_name']) . '">'
//               . htmlspecialchars($row['health_center_name'])
//               . '</option>';
//         }

//         $stmt->close();
//     } else {
//         echo '<option value="">PHC लोड करण्यात त्रुटी</option>';
//     }
// }

// $conn->close();

?>
