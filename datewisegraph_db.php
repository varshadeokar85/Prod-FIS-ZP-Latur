<?php
header('Content-Type: application/json');
include('include/conn.php');

$month = isset($_GET['month']) ? $_GET['month'] : '';
$data = [
    "school" => ["total_visits" => 0, "completed_visits" => 0],
    "anganwadi" => ["total_visits" => 0, "completed_visits" => 0],
    "ArogyaKendra" => ["total_visits" => 0, "completed_visits" => 0],
    "HealthSubcenter" => ["total_visits" => 0, "completed_visits" => 0],
    "gp" => ["total_visits" => 0, "completed_visits" => 0],
    "veterinary" => ["total_visits" => 0, "completed_visits" => 0]
];


if (!empty($month)) {
    // Fetch School data for the selected month
    $query = "SELECT COUNT(sv.id) AS total_visits, 
                     SUM(CASE WHEN sv.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
              FROM school_visit sv 
              WHERE sv.inspection_date LIKE '%$month%'";
    $result = $conn->query($query);
    if ($row = $result->fetch_assoc()) {
        $data["school"]["total_visits"] = (int)$row['total_visits'];
        $data["school"]["completed_visits"] = (int)$row['completed_visits'];
    }

    // Fetch Anganwadi data for the selected month
    $query = "SELECT COUNT(ai.id) AS total_visits, 
                     SUM(CASE WHEN ai.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
              FROM anganwadi_inspection ai 
              WHERE ai.inspection_date LIKE '%$month%'";
    $result = $conn->query($query);
    if ($row = $result->fetch_assoc()) {
        $data["anganwadi"]["total_visits"] = (int)$row['total_visits'];
        $data["anganwadi"]["completed_visits"] = (int)$row['completed_visits'];
    }

     // Farogya_kendra data for the selected month
            $query = "SELECT COUNT(ak.id) AS total_visits, 
            SUM(CASE WHEN ak.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
        FROM arogya_kendra_visit ak 
        WHERE ak.inspection_date LIKE '%$month%'";
        $result = $conn->query($query);
        if ($row = $result->fetch_assoc()) {
        $data["ArogyaKendra"]["total_visits"] = (int)$row['total_visits'];
        $data["ArogyaKendra"]["completed_visits"] = (int)$row['completed_visits'];
        }

        // Fetch HealthSubcenter data for the selected month
        $query = "SELECT COUNT(hs.id) AS total_visits, 
        SUM(CASE WHEN hs.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
        FROM health_subcenter_inspection hs 
        WHERE hs.inspection_date LIKE '%$month%'";
        $result = $conn->query($query);
        if ($row = $result->fetch_assoc()) {
        $data["HealthSubcenter"]["total_visits"] = (int)$row['total_visits'];
        $data["HealthSubcenter"]["completed_visits"] = (int)$row['completed_visits'];
        }
        // Fetch Gram Panchayat data for the selected month
$query = "SELECT COUNT(gp.id) AS total_visits,
                 SUM(CASE WHEN gp.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM gp_visit gp
          WHERE gp.inspection_date LIKE '%$month%'";
$result = $conn->query($query);
if ($row = $result->fetch_assoc()) {
    $data["gp"]["total_visits"] = (int)$row['total_visits'];
    $data["gp"]["completed_visits"] = (int)$row['completed_visits'];
}

// Fetch Veterinary data for the selected month
$query = "SELECT COUNT(v.id) AS total_visits,
                 SUM(CASE WHEN v.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM veterinary_visit v
          WHERE v.inspection_date LIKE '%$month%'";
$result = $conn->query($query);
if ($row = $result->fetch_assoc()) {
    $data["veterinary"]["total_visits"] = (int)$row['total_visits'];
    $data["veterinary"]["completed_visits"] = (int)$row['completed_visits'];
}


} else {
    // Fetch all School data (without month filter)
    $query = "SELECT COUNT(sv.id) AS total_visits, 
                     SUM(CASE WHEN sv.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
              FROM school_visit sv";
    $result = $conn->query($query);
    if ($row = $result->fetch_assoc()) {
        $data["school"]["total_visits"] = (int)$row['total_visits'];
        $data["school"]["completed_visits"] = (int)$row['completed_visits'];
    }

    // Fetch all Anganwadi data (without month filter)
    $query = "SELECT COUNT(ai.id) AS total_visits, 
                     SUM(CASE WHEN ai.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
              FROM anganwadi_inspection ai";
    $result = $conn->query($query);
    if ($row = $result->fetch_assoc()) {
        $data["anganwadi"]["total_visits"] = (int)$row['total_visits'];
        $data["anganwadi"]["completed_visits"] = (int)$row['completed_visits'];
    }

    $query = "SELECT COUNT(ak.id) AS total_visits, 
            SUM(CASE WHEN ak.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
        FROM arogya_kendra_visit ak";
        $result = $conn->query($query);
        if ($row = $result->fetch_assoc()) {
        $data["ArogyaKendra"]["total_visits"] = (int)$row['total_visits'];
        $data["ArogyaKendra"]["completed_visits"] = (int)$row['completed_visits'];
        }

        // Fetch HealthSubcenter data for the selected month
        $query = "SELECT COUNT(hs.id) AS total_visits, 
        SUM(CASE WHEN hs.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
        FROM health_subcenter_inspection hs";
        $result = $conn->query($query);
        if ($row = $result->fetch_assoc()) {
        $data["HealthSubcenter"]["total_visits"] = (int)$row['total_visits'];
        $data["HealthSubcenter"]["completed_visits"] = (int)$row['completed_visits'];
        }
}



$conn->close();
echo json_encode($data);
?>