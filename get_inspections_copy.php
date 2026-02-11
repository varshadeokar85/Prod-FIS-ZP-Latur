<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('include/conn.php');

$from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-d', strtotime('-7 days'));
$to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');
// anganwaadi
$q = mysqli_query($conn, "SELECT * FROM anganwadi_inspection WHERE inspection_date BETWEEN '$from' AND '$to'");


// $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d', strtotime('-7 days'));
// // $to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');
// // anganwaadi
// $q = mysqli_query($conn, "SELECT * FROM anganwadi_inspection WHERE inspection_date='$date'");

$data = [];
while ($r = mysqli_fetch_assoc($q)) {
    $lat = '';
    $lng = '';
    $queryLat = mysqli_query($conn,"SELECT Latitude,Longitude FROM anganwadi WHERE anganwadi_number='{$r['angwandi_number']}'");
    $fetchLat = mysqli_fetch_assoc($queryLat);
 if ($fetchLat && isset($fetchLat['Latitude']) && isset($fetchLat['Longitude'])) {
    $lat = floatval($fetchLat['Latitude']);
     $lng = floatval($fetchLat['Longitude']);
} else {
    $lat = 0; // ya default value
    $lng = 0;
}

    if ($lat == 0 || $lng == 0) continue;

    $aasthapana = "अंगणवाडी";
    $place_name = htmlspecialchars($r['anganwadi_name'] ?? '');
    $department = "महिला व बाल विकास कल्याण विभाग";
    $name = htmlspecialchars($r['name'] ?? '') . " (" . $department . ")";
    $taluka = htmlspecialchars($r['taluka'] ?? '');
    $timestamp = date('d M Y', strtotime($r['inspection_date']));
    $objective = htmlspecialchars($r['objective'] ?? '');

    switch ($aasthapana) {
        case 'शाळा': $label_place = 'शाळा'; break;
        case 'अंगणवाडी': $label_place = 'अंगणवाडी'; break;
        case 'आरोग्य उपकेंद्र': $label_place = 'आरोग्य उपकेंद्र'; break;
        case 'ग्रामपंचायत': $label_place = 'ग्रामपंचायत'; break;
        case 'घरकुल': $label_place = 'घरकुल'; break;
        case 'बांधकाम': $label_place = 'बांधकाम'; break;
        case 'पांधन रस्ते': $label_place = 'पांधन रस्ते'; break;
        case 'पंचायत भवन': $label_place = 'पंचायत भवन'; break;
        default: $label_place = 'ठिकाण';
    }

    $photos_buttons = "";
    for ($i = 1; $i <= 4; $i++) {
        $image_filename = $r["image_filename_$i"] ?? '';
        if (!empty($image_filename)) {
            $photos_buttons .= "<a href='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "' class='action-button view-info open-popup' 
                style='background-color: #198131ff; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;' 
                data-image='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "'>फोटो $i</a>";
        }
    }

    $popup = "<div style='min-width: 250px; font-family: Arial, sans-serif;'>
      <div style='background: green; color: white; padding: 8px 12px; font-weight: bold; border-top-left-radius: 8px; border-top-right-radius: 8px;'>
        दौरा तपशील
      </div>
      <div style='padding: 10px; background: white; line-height: 1.5;'>
        <strong>तालुका :</strong> $taluka<br>
        <strong>$label_place : </strong> $place_name<br>
        <strong>निरीक्षक : </strong> $name<br>
        <strong>दि. व वेळ : </strong> $timestamp<br>
        <strong>उद्देश : </strong> $objective<br>
      </div>
      <div style='padding: 10px; background: #f0f0f0; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; text-align: center;'>
        $photos_buttons <br>
      </div>
    </div>";

    $data[] = [
        'lat' => $lat,
        'lng' => $lng,
        'popup' => $popup,
        'taluka' => $taluka,
        'source' => 'inspections',
        'aasthapana' => $aasthapana,
        'label_name' => $place_name
    ];
}

// school
$q = mysqli_query($conn, "SELECT * FROM school_visit_details  WHERE inspection_date BETWEEN '$from' AND '$to'");

// $data = [];
while ($r = mysqli_fetch_assoc($q)) {
    $queryLat = mysqli_query($conn,"SELECT latitude,longitude FROM schoolData WHERE udise_code='{$r['udise_code']}'");
    $fetchLat = mysqli_fetch_assoc($queryLat);
     if ($fetchLat && isset($fetchLat['latitude']) && isset($fetchLat['longitude'])) {
    $lat = floatval($fetchLat['latitude']);
    $lng = floatval($fetchLat['longitude']);
} else {
    $lat = 0; // ya default value
    $lng = 0;
}
    if ($lat == 0 || $lng == 0) continue;

    $aasthapana = "शाळा";
    $place_name = htmlspecialchars($r['school_name'] ?? '');
    $department = "शिक्षण विभाग";
    $name = htmlspecialchars($r['name'] ?? '') . " (" . $department . ")";
    $taluka = htmlspecialchars($r['taluka'] ?? '');
    $timestamp = date('d M Y', strtotime($r['inspection_date']));
    $objective = htmlspecialchars($r['objective'] ?? '');

    switch ($aasthapana) {
        case 'शाळा': $label_place = 'शाळा'; break;
        case 'अंगणवाडी': $label_place = 'अंगणवाडी'; break;
        case 'आरोग्य उपकेंद्र': $label_place = 'आरोग्य उपकेंद्र'; break;
        case 'ग्रामपंचायत': $label_place = 'ग्रामपंचायत'; break;
        case 'घरकुल': $label_place = 'घरकुल'; break;
        case 'बांधकाम': $label_place = 'बांधकाम'; break;
        case 'पांधन रस्ते': $label_place = 'पांधन रस्ते'; break;
        case 'पंचायत भवन': $label_place = 'पंचायत भवन'; break;
        default: $label_place = 'ठिकाण';
    }

    $photos_buttons = "";
    for ($i = 1; $i <= 4; $i++) {
        $image_filename = $r["visit_photo_$i"] ?? '';
        if (!empty($image_filename)) {
            $photos_buttons .= "<a href='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "' class='action-button view-info open-popup' 
                style='background-color: #198131ff; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;' 
                data-image='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "'>फोटो $i</a>";
        }
    }

    $popup = "<div style='min-width: 250px; font-family: Arial, sans-serif;'>
      <div style='background: green; color: white; padding: 8px 12px; font-weight: bold; border-top-left-radius: 8px; border-top-right-radius: 8px;'>
        दौरा तपशील
      </div>
      <div style='padding: 10px; background: white; line-height: 1.5;'>
        <strong>तालुका :</strong> $taluka<br>
        <strong>$label_place : </strong> $place_name<br>
        <strong>निरीक्षक : </strong> $name<br>
        <strong>दि. व वेळ : </strong> $timestamp<br>
        <strong>उद्देश : </strong> $objective<br>
      </div>
      <div style='padding: 10px; background: #f0f0f0; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; text-align: center;'>
        $photos_buttons <br>
      </div>
    </div>";

    $data[] = [
        'lat' => $lat,
        'lng' => $lng,
        'popup' => $popup,
        'taluka' => $taluka,
        'source' => 'inspections',
        'aasthapana' => $aasthapana,
        'label_name' => $place_name
    ];
}

// arogya upkendra 
$q = mysqli_query($conn, "SELECT * FROM health_subcenter_inspection  WHERE inspection_date BETWEEN '$from' AND '$to'");

// $data = [];
while ($r = mysqli_fetch_assoc($q)) {
    $queryLat = mysqli_query($conn,"SELECT Latitude,Longitude FROM healthFacilityData WHERE Facility_Type='Sub Center' AND Facility_Name='{$r['upakendra_name']}' ");
    $fetchLat = mysqli_fetch_assoc($queryLat);
     if ($fetchLat && isset($fetchLat['Latitude']) && isset($fetchLat['Longitude'])) {
    $lat = floatval($fetchLat['Latitude']);
    $lng = floatval($fetchLat['Longitude']);
} else {
    $lat = 0; // ya default value
    $lng = 0;
}
    if ($lat == 0 || $lng == 0) continue;

    $aasthapana = "आरोग्य उपकेंद्र";
    $place_name = htmlspecialchars($r['upakendra_name'] ?? '');
    $department = "आरोग्य विभाग";
    $name = htmlspecialchars($r['name'] ?? '') . " (" . $department . ")";
    $taluka = htmlspecialchars($r['taluka'] ?? '');
    $timestamp = date('d M Y', strtotime($r['inspection_date']));
    $objective = htmlspecialchars($r['objective'] ?? '');

    switch ($aasthapana) {
        case 'शाळा': $label_place = 'शाळा'; break;
        case 'अंगणवाडी': $label_place = 'अंगणवाडी'; break;
        case 'आरोग्य उपकेंद्र': $label_place = 'आरोग्य उपकेंद्र'; break;
        case 'ग्रामपंचायत': $label_place = 'ग्रामपंचायत'; break;
        case 'घरकुल': $label_place = 'घरकुल'; break;
        case 'बांधकाम': $label_place = 'बांधकाम'; break;
        case 'पांधन रस्ते': $label_place = 'पांधन रस्ते'; break;
        case 'पंचायत भवन': $label_place = 'पंचायत भवन'; break;
        default: $label_place = 'ठिकाण';
    }

    $photos_buttons = "";
    for ($i = 1; $i <= 4; $i++) {
        $image_filename = $r["image_filename_$i"] ?? '';
        if (!empty($image_filename)) {
            $photos_buttons .= "<a href='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "' class='action-button view-info open-popup' 
                style='background-color: #198131ff; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;' 
                data-image='./uploads/visit_photos/" . htmlspecialchars($image_filename) . "'>फोटो $i</a>";
        }
    }

    $popup = "<div style='min-width: 250px; font-family: Arial, sans-serif;'>
      <div style='background: green; color: white; padding: 8px 12px; font-weight: bold; border-top-left-radius: 8px; border-top-right-radius: 8px;'>
        दौरा तपशील
      </div>
      <div style='padding: 10px; background: white; line-height: 1.5;'>
        <strong>तालुका :</strong> $taluka<br>
        <strong>$label_place : </strong> $place_name<br>
        <strong>निरीक्षक : </strong> $name<br>
        <strong>दि. व वेळ : </strong> $timestamp<br>
        <strong>उद्देश : </strong> $objective<br>
      </div>
      <div style='padding: 10px; background: #f0f0f0; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; text-align: center;'>
        $photos_buttons <br>
      </div>
    </div>";

    $data[] = [
        'lat' => $lat,
        'lng' => $lng,
        'popup' => $popup,
        'taluka' => $taluka,
        'source' => 'inspections',
        'aasthapana' => $aasthapana,
        'label_name' => $place_name
    ];
}


// arogya kendra 
$q = mysqli_query($conn, "SELECT * FROM arogya_kendra_visit  WHERE inspection_date BETWEEN '$from' AND '$to'");

// $data = [];
while ($r = mysqli_fetch_assoc($q)) {
    $queryLat = mysqli_query($conn,"SELECT Latitude,Longitude FROM healthFacilityData WHERE Facility_Type!='Sub Center' AND Facility_Name='{$r['arogya_kendra_name']}' ");
    $fetchLat = mysqli_fetch_assoc($queryLat);
     if ($fetchLat && isset($fetchLat['Latitude']) && isset($fetchLat['Longitude'])) {
    $lat = floatval($fetchLat['Latitude']);
    $lng = floatval($fetchLat['Longitude']);
} else {
    $lat = 0; // ya default value
    $lng = 0;
}
    if ($lat == 0 || $lng == 0) continue;

    $aasthapana = "आरोग्य केंद्र";
    $place_name = htmlspecialchars($r['arogya_kendra_name'] ?? '');
    $department = "आरोग्य विभाग";
    $name = htmlspecialchars($r['name'] ?? '') . " (" . $department . ")";
    $taluka = htmlspecialchars($r['taluka'] ?? '');
    $timestamp = date('d M Y', strtotime($r['inspection_date']));
    $objective = htmlspecialchars($r['objective'] ?? '');

    switch ($aasthapana) {
        case 'शाळा': $label_place = 'शाळा'; break;
        case 'अंगणवाडी': $label_place = 'अंगणवाडी'; break;
        case 'आरोग्य उपकेंद्र': $label_place = 'आरोग्य उपकेंद्र'; break;
        case 'ग्रामपंचायत': $label_place = 'ग्रामपंचायत'; break;
        case 'घरकुल': $label_place = 'घरकुल'; break;
        case 'बांधकाम': $label_place = 'बांधकाम'; break;
        case 'पांधन रस्ते': $label_place = 'पांधन रस्ते'; break;
        case 'पंचायत भवन': $label_place = 'पंचायत भवन'; break;
        default: $label_place = 'ठिकाण';
    }

    $photos_buttons = "";
    for ($i = 1; $i <= 4; $i++) {
        $image_filename = $r["image_filename_$i"] ?? '';
        if (!empty($image_filename)) {
            $photos_buttons .= "<a href='#' class='action-button view-info open-popup' 
                style='background-color: #198131ff; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;' 
                data-image='fis/" . htmlspecialchars($image_filename) . "'>फोटो $i</a>";
        }
    }

    $popup = "<div style='min-width: 250px; font-family: Arial, sans-serif;'>
      <div style='background: green; color: white; padding: 8px 12px; font-weight: bold; border-top-left-radius: 8px; border-top-right-radius: 8px;'>
        दौरा तपशील
      </div>
      <div style='padding: 10px; background: white; line-height: 1.5;'>
        <strong>तालुका :</strong> $taluka<br>
        <strong>$label_place : </strong> $place_name<br>
        <strong>निरीक्षक : </strong> $name<br>
        <strong>दि. व वेळ : </strong> $timestamp<br>
        <strong>उद्देश : </strong> $objective<br>
      </div>
      <div style='padding: 10px; background: #f0f0f0; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; text-align: center;'>
        $photos_buttons <br>
      </div>
    </div>";

    $data[] = [
        'lat' => $lat,
        'lng' => $lng,
        'popup' => $popup,
        'taluka' => $taluka,
        'source' => 'inspections',
        'aasthapana' => $aasthapana,
        'label_name' => $place_name
    ];
}


header('Content-Type: application/json');
echo json_encode($data);
?>


