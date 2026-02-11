<?php
session_start();
include("include/sweatAlert.php"); // For displaying messages
include('include/conn.php');


if(isset($_POST['submitAllcoate']))  {
   
    
$user_id = $_SESSION['user_id'];
$visitDate = $_POST['visitDate'];
$officerSelect = $_POST['officerSelect'];
$createdDate = date('Y-m-d h:i:s');
$selectedVisits = $_POST['selectedVisits'];
    // Check if it's a string like "1,2" → convert to array
if (!is_array($selectedVisits)) {
$selectedVisits = explode(',', $selectedVisits);
}
// Now safely make SQL-friendly string
$ids = implode(",", array_map('intval', $selectedVisits));

$query = mysqli_query($conn,"
UPDATE anganwadi_inspection 
SET 
inspection_officer = '$officerSelect',
AllocatedBy = '$user_id',
AllocatedTo = '$officerSelect',
AllocateTime = '$createdDate',
visitDate = '$visitDate'
WHERE id IN($ids)
") or die($conn->error);

      if ($query) {
            echo "<script>sweetalert_succ('Officer Allocated Successfully', 'anganwadi_report.php');</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चूक झाली', 'anganwadi_report.php');</script>";
        }
 
}


if(isset($_POST['submitArogya']))  {
   
    
$user_id = $_SESSION['user_id'];
$visitDate = $_POST['visitDate'];
 $officerSelect = $_POST['officerSelect'];
$createdDate = date('Y-m-d h:i:s');

    $selectedVisits = $_POST['selectedVisits'];

    // Check if it's a string like "1,2" → convert to array
    if (!is_array($selectedVisits)) {
        $selectedVisits = explode(',', $selectedVisits);
    }

    // Now safely make SQL-friendly string
    $ids = implode(",", array_map('intval', $selectedVisits));

$query = mysqli_query($conn,
"UPDATE arogya_kendra_visit 
SET 
    inspection_officer = '$officerSelect',
    AllocatedBy = '$user_id',
    AllocatedTo = '$officerSelect',
    AllocateTime = '$createdDate',
    visitDate = '$visitDate'
WHERE id IN($ids)
") or die($conn->error);
      if ($query) {
            echo "<script>sweetalert_succ('Officer Allocated Successfully', 'arogyaform_report.php');</script>";
        } else {
            echo "<script>erroralertsorry('काहीतरी चूक झाली', 'arogyaform_report.php');</script>";
        }
 
}


if (isset($_POST['submitupkendra'])){
    $user_id = $_SESSION['user_id'];
    $visitDate = $_POST['visitDate'];
    $officerSelect = $_POST['officerSelect'];
    $createdDate = date('Y-m-d H:i:s');

    $selectedVisits = $_POST['selectedVisits'];

    // Check if it's a string like "1,2" → convert to array
    if (!is_array($selectedVisits)) {
        $selectedVisits = explode(',', $selectedVisits);
    }

    // Now safely make SQL-friendly string
    $ids = implode(",", array_map('intval', $selectedVisits));
 $query = mysqli_query($conn,"
UPDATE health_subcenter_inspection 
SET 
    inspection_officer = '$officerSelect',
    AllocatedBy = '$user_id',
    AllocatedTo = '$officerSelect',
    AllocateTime = '$createdDate',
    visitDate = '$visitDate'
WHERE id IN($ids)
") or die($conn->error);

    if ($query) {
        echo "<script>sweetalert_succ('Officer Allocated Successfully', 'arogya_upakendra_report.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली', 'arogya_upakendra_report.php');</script>";
    }
}


if (isset($_POST['submitschool']))  {
    $user_id = $_SESSION['user_id'];
    $visitDate = $_POST['visitDate'];
    $officerSelect = $_POST['officerSelect'];
    $createdDate = date('Y-m-d H:i:s');

    $selectedVisits = $_POST['selectedVisits'];

    // Check if it's a string like "1,2" → convert to array
    if (!is_array($selectedVisits)) {
        $selectedVisits = explode(',', $selectedVisits);
    }

    // Now safely make SQL-friendly string
    $ids = implode(",", array_map('intval', $selectedVisits));


    $query = mysqli_query($conn, 
        "UPDATE school_visit 
         SET AllocatedBy='$user_id',
             inspection_officer='$officerSelect',
             AllocateTime='$createdDate',
             visitDate='$visitDate' 
         WHERE id IN($ids)"
    ) or die($conn->error);

    if ($query) {
        echo "<script>sweetalert_succ('Officer Allocated Successfully', 'school_report.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली','school_report.php');</script>";
    }
}


if (isset($_POST['submitverternamry'])){
    $user_id = $_SESSION['user_id'];
    $visitDate = $_POST['visitDate'];
    $officerSelect = $_POST['officerSelect'];
    $createdDate = date('Y-m-d H:i:s');

    $selectedVisits = $_POST['selectedVisits'];

    // Check if it's a string like "1,2" → convert to array
    if (!is_array($selectedVisits)) {
        $selectedVisits = explode(',', $selectedVisits);
    }

    // Now safely make SQL-friendly string
   $ids = implode(",", array_map('intval', $selectedVisits));



    $query = mysqli_query($conn, 
        "UPDATE veterinary_visit 
         SET 
            inspection_officer='$officerSelect',
             created_dateTime='$createdDate',
             inspection_date='$visitDate' 
         WHERE id IN($ids)"
    ) or die($conn->error);

    if ($query) {
        echo "<script>sweetalert_succ('Officer Allocated Successfully', 'vaternary_Detailreport.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली','vaternary_Detailreport.php');</script>";
    }
}


if (isset($_POST['submitgrapmpanchayat'])){
    $user_id = $_SESSION['user_id'];
    $visitDate = $_POST['visitDate'];
    $officerSelect = $_POST['officerSelect'];
    $createdDate = date('Y-m-d H:i:s');

    $selectedVisits = $_POST['selectedVisits'];

    // Check if it's a string like "1,2" → convert to array
    if (!is_array($selectedVisits)) {
        $selectedVisits = explode(',', $selectedVisits);
    }

    // Now safely make SQL-friendly string
   $ids = implode(",", array_map('intval', $selectedVisits));



    $query = mysqli_query($conn, 
        "UPDATE gp_visit    
         SET AllocatedBy='$user_id',
             AllocatedTo='$officerSelect',
             inspection_officer='$officerSelect',
             AllocateTime='$createdDate',
             visitDate='$visitDate' 
         WHERE id IN($ids)"
    ) or die($conn->error);

    if ($query) {
        echo "<script>sweetalert_succ('Officer Allocated Successfully', 'grampanchayat_Detailreport.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चूक झाली','grampanchayat_Detailreport.php');</script>";
    }
}


?>