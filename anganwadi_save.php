
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>  

<?php
session_start();
include('include/conn.php');

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$now   = date('Y-m-d H:i:s');

/* ================= IMAGE SAVE FUNCTION ================= */
function saveBase64Image($base64, $folder = "uploads/visit_images/")
{
    if (empty($base64)) return null;

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
    $imageData = base64_decode($base64);

    if ($imageData === false) return null;

    $filename = uniqid("visit_") . ".jpg";
    file_put_contents($folder . $filename, $imageData);

    return $filename;
}

/* ================= FORM DATA ================= */
$update_id = $_POST['update_id'] ?? null;

$data = [

    /* ===== BASIC ANGANWADI INFO (NEW ADD) ===== */
    'anganwadi_name'   => $_POST['anganwadi_name'] ?? '',
    'angwandi_number' => $_POST['anganwadi_number'] ?? '',
     'taluka'           => $_POST['taluka'] ?? '',
    'village'          => $_POST['village'] ?? '',

    /* ===== EXISTING FIELDS ===== */
    'anganwadi_helper_name' => $_POST['helper_name'] ?? '',
    'worker_helper_present' => $_POST['attendance'] ?? '',
    'center_surroundings_clean' => $_POST['cleanliness'] ?? '',
    'building_type' => $_POST['building_type'] ?? '',
    'toilet_available' => $_POST['toilet_available'] ?? '',
    'toilet_usage' => $_POST['toilet_used'] ?? '',
    'electricity_supply' => $_POST['electricity'] ?? '',
    'drinking_water_supply' => $_POST['drinking_water'] ?? '',
    'total_enrollment' => (int)($_POST['total_enrollment'] ?? 0),
    'children_present' => (int)($_POST['present_children'] ?? 0),
    'children_weight_measured' => (int)($_POST['weighed_children'] ?? 0),
    'normal_weight_children' => (int)($_POST['normal_children'] ?? 0),
    'suw_muw_children' => (int)($_POST['suw_muw_children'] ?? 0),
    'sam_children' => (int)($_POST['sam_children'] ?? 0),
    'mam_children' => (int)($_POST['mam_children'] ?? 0),
    'expbreakfast_meal' => $_POST['expdiet'] ?? '',
    'breakfast_meal' => $_POST['diet'] ?? '',
    'taste_quality' => $_POST['diet_quality'] ?? '',
    'anganwadi_feedback_suggestions' => $_POST['feedback'] ?? '',
    'shera' => $_POST['shera'] ?? '',
    'status' => "completed" ?? ''
];


/* ================= IMAGE + LOCATION ================= */
for ($i = 1; $i <= 4; $i++) {

    if (!empty($_POST["captured_image_data_$i"])) {

        $filename = saveBase64Image($_POST["captured_image_data_$i"]);

        if ($filename) {
            $data["image_filename_$i"] = $filename;
            $data["latitude_$i"]  = $_POST["latitude_$i"] ?? '';
            $data["longitude_$i"] = $_POST["longitude_$i"] ?? '';
        }
    }
}

/* ================= INSERT / UPDATE ================= */
if ($update_id) {

    $set = [];
    foreach ($data as $key => $val) {
        $val = mysqli_real_escape_string($conn, (string)$val);
        $set[] = "$key='$val'";
    }

    $sql = "UPDATE anganwadi_inspection SET 
            " . implode(',', $set) . ",
            updated_date='$now'
            WHERE id=" . intval($update_id);

} else {

    $columns = implode(',', array_keys($data));
    $values  = implode(',', array_map(
        fn($v) => "'" . mysqli_real_escape_string($conn, (string)$v) . "'",
        array_values($data)
    ));

    $sql = "INSERT INTO anganwadi_inspection 
            ($columns, created_date, visitDate, status)
            VALUES ($values, '$now', '$today', 'completed')";
}

/* ================= EXECUTE ================= */
if (!mysqli_query($conn, $sql)) {
    die("❌ Database Error: " . mysqli_error($conn));
}

session_start();

$_SESSION['message'] = "अहवाल यशस्वीरित्या अपडेट झाला!";
$_SESSION['icon'] = "success";

header("Location: anganwadi_inseption.php?id=".$_POST['update_id']);
exit();

