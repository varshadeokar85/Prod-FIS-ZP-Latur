<!DOCTYPE html>

<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header("location: login.php");
    exit; // Add exit after redirect
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included

// Check if the connection was successful
if ($conn->connect_error) {
    // Log error instead of dying directly on production
    error_log("Database Connection failed: " . $conn->connect_error);
    // Display a user-friendly message or redirect
    die("Connection failed. Please try again later or contact support.");
}

// Function to safely get session data
function getSessionVar($key, $default = '')
{
    // Use null coalescing operator (PHP 7+) for brevity
    return $_SESSION[$key] ?? $default;
}

// Retrieve user-specific session info
$Role = getSessionVar('role');
$Username = getSessionVar('username');
$SystemRole = getSessionVar('system_role'); // Might indicate admin, etc.
$UserId = getSessionVar('user_id'); // Logged-in user's ID
$Name = getSessionVar('name');
$UserLevel = getSessionVar('level', 0); // Default to 0 (e.g., basic user) if not set

// --- Filter Logic ---
$filter = "WHERE id != '' "; // Base filter
$taluka_filter = $_REQUEST['taluka'] ?? '';
$village_filter = $_REQUEST['village'] ?? '';
$phc_name_filter = $_REQUEST['phc_name'] ?? '';
$from_date_filter = $_REQUEST['from_date'] ?? '';
$to_date_filter = $_REQUEST['to_date'] ?? '';

// Apply filters only if 'show' button was pressed (or if values exist from previous request)
// Use $_REQUEST to catch both GET and POST filter values if needed
if (!empty($taluka_filter)) {
    $filter .= " AND Taluka = '" . $conn->real_escape_string($taluka_filter) . "'";
}
if (!empty($village_filter)) {
    $filter .= " AND Village = '" . $conn->real_escape_string($village_filter) . "'";
}

if (!empty($phc_name_filter)) {
    $filter .= " AND Veterinary_clinic = '" . $conn->real_escape_string($phc_name_filter) . "'";
}

// Date filter (if From and To dates are provided)
if (!empty($from_date_filter) && !empty($to_date_filter)) {
    $safe_from_date = $conn->real_escape_string($from_date_filter);
    $safe_to_date = $conn->real_escape_string($to_date_filter);
    // Ensure correct format if needed, although type="date" usually provides YYYY-MM-DD
    $filter .= " AND inspection_date BETWEEN '$safe_from_date' AND '$safe_to_date'";
}


   if ($SystemRole != "Admin" && $SystemRole != "hod") { // <<< MODIFIED CONDITION >>>
                                                    if (!empty($UserId)) {
                                                        // Filter by the logged-in user's ID for non-Admin/non-HOD roles
                                                        $filter .= "  AND inspection_officer = '$UserId'";
                                                    }
                                                    }
// --- End Filter Logic ---

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>आरोग्य केंद्र माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // Ensure this path is correct
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- REQUIRED CSS -->
    <?php include('include/links.php'); ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Custom Styles (Merged & Refined) -->
    <style>
        /* General Table Styles */
        table.dataTable {
            width: 100% !important;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse !important;
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            vertical-align: middle;
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
            white-space: nowrap;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table.dataTable tbody tr:hover {
            background-color: #e9ecef;
        }

        /* DataTables Controls */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            margin-bottom: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            margin-left: 0.5rem;
            display: inline-block;
            width: auto;
        }

        .dataTables_wrapper .dt-buttons {
            margin-bottom: 1rem;
        }

        /* Filter Container */
        .filter-container {
            display: flex;
            gap: 0px;
            /* margin-bottom: 1.5rem; */
            flex-wrap: wrap;
            align-items: flex-end; /* Key to align items to the bottom */
            margin-bottom: 0px;
        }

        .filter-container label {
            margin-bottom: 5px;
            display: block;
            font-weight: 500;
            font-size: 14px;
            color: #495057;
        }

        .filter-container .filter-control { /* Generic class for filter inputs/selects */
        /*  flex: 1 1 180px;  Allow flex-grow, flex-shrink, base width */
          min-width: 200px; /* Prevent excessive shrinking */
          margin-right: 20px; /* Reduce space between stacked elements */
          padding: 0;          /* Remove any default padding */
        }

        .filter-container .filter-buttons {
            display: flex;
            gap: 10px; /* Space between buttons */
            align-items: flex-end; /* Align buttons with bottom of inputs */
            flex-shrink: 0; /* Prevent buttons div from shrinking */
             margin-top: 25px; /* Align buttons vertically (adjust as needed) */
        }


        .filter-container .filter-buttons .btn {
             height: 40px; /* Match Select2 height */
             padding: 0 15px;
             margin-bottom: 0px;
        }


        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 40px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            padding-left: 12px;
            color: #495057;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 7px;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #ced4da;
        }

        .select2-results__option {
            padding: 8px 12px;
        }

        .select2-results__option--highlighted[aria-selected] {
            background-color: #007bff;
            color: white;
        }

        /* Action Buttons */
        .action-button {
            padding: 5px 10px;
            color: white !important;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            border: none;
            line-height: 1.5;
            white-space: nowrap;
        }

        .action-button.fill-info {
            background-color: #28a745; /* Green */
        }
        .action-button.fill-info:hover { background-color: #218838; }

        .action-button.view-info {
            background-color: #007bff; /* Blue */
        }
        .action-button.view-info:hover { background-color: #0056b3; }

        .action-button i {
            font-size: 1em;
        }

        /* Status Text */
        .status-pending { font-weight: bold; color: red; }
        .status-completed { color: #28a745; font-weight: bold; }

        /* Alignment */
        .dt-right { text-align: right; }
        .dt-center { text-align: center; }




        /* Responsive Adjustments */
         @media (max-width: 991px) { 
             .filter-container {
                flex-direction: column;
                align-items: stretch; 
            }
            .filter-container .filter-control,
            .filter-container .filter-buttons {
                width: 100%; 
                margin-bottom: 10px;
            } 
            .filter-container .filter-buttons {
                margin-top: 10px;
                justify-content: center;  
             }
            }
        
        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                margin-top: 10px;
            }
            .dt-buttons { text-align: center; }
        }
        .filter-container .filter-buttons .btn {
    height: 40px;
    padding: 10px 15px;
}

        .alert-secondary{ display: none !important; }

      /* Image Popup Styles */
.image-popup {
    position: fixed;
    top: 0;
    left: 0;  
    width: 100vw;
    height: 100vh;
    display: none;
    justify-content: center;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.85);
    z-index: 2000;
    overflow: hidden;
}

.image-popup img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 5px;
    transition: transform 0.3s ease;
    cursor: zoom-in;
    z-index: 2001;
}

.image-popup.zoomed img {
    transform: scale(2);
    cursor: zoom-out;
}

.image-popup .close-button {
    position: fixed;
    top: 70px;
    right: 20px;
    color: white;
    font-size: 30px;
    cursor: pointer;

}

.image-popup img {
    position: fixed;
    left: 32%;
    top: 15%;
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

@media screen and (max-width: 600px) {
    .image-popup .close-button {
        top: 20px;
        right: 10px;
        font-size: 24px;
    }

    .image-popup img {
        position: fixed;
        top: 30%;
        left: 5%;
        max-width: 90%;
        max-height: 70%;
    }
}

    </style>
    <style>
        .action-button.disabled {
            pointer-events: none;
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); ?>

        <div class="main-panel">
            <?php include('include/header.php'); ?>

            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                    <div class="heading-dot">पशुसंवर्धन भेटीची अहवाल </div>
                                    </center>
                                                   <style>

.heading-dot {
  position: relative;
  display: inline-block;
  font-size: 2rem;
  font-weight: 700;
  color: #5c55bf;
  padding-bottom: 10px;
}

.heading-dot::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 0;
  height: 3px;
  width: 120px;
  background: #5c55bf;
  border-radius: 50px;
  transform: translateX(-50%);
}

.heading-dot::before {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  height: 8px;
  width: 8px;
  background: #5c55bf;
  border-radius: 50%;
  transform: translateX(-50%);
  animation: moveDot 2s linear infinite;
}

@keyframes moveDot {
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}

th{
background-color:#5c55bf !important;
color:white;
}


                  </style>
                                </div>
                                <div class="card-body">

                                    <!-- Modified Filter Form -->
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get">
                                        <div class="filter-container">
                                            <!-- Taluka Dropdown -->
                                            <div class="filter-control">
                                                <label for="taluka">तालुका निवडा:</label>
                                                <?php
                                                $talukaOptions = '';
                                                if ($conn) {
                                                    $talukaQuery = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka != '' ORDER BY taluka";
                                                    $talukaResult = $conn->query($talukaQuery);
                                                    if ($talukaResult && $talukaResult->num_rows > 0) {
                                                        while ($row = $talukaResult->fetch_assoc()) {
                                                            $talukaName = htmlspecialchars($row["taluka"]);
                                                            $selected = ($taluka_filter == $talukaName) ? 'selected' : ''; // Use variable from top
                                                            $talukaOptions .= "<option value='$talukaName' $selected>$talukaName</option>";
                                                        }
                                                    } else {
                                                        $talukaOptions .= "<option value='' disabled>तालुका उपलब्ध नाहीत</option>";
                                                    }
                                                }
                                                ?>
                                                <select class="form-select select2" id="taluka" name="taluka" style="width: 100%;">
                                                    <option value="" selected="" disabled> निवडा</option>
                                                    <?php echo $talukaOptions; ?>
                                                </select>
                                            </div>
                                                                             <!-- Village -->
                                        <div class="col-md-3 col-lg-3">
                                            <div class="form-group">

                                                <label for="village">आरोग्य केंद्र<span class="text-danger">*</span></label>
                                                <select id="village" name="village" class="form-select select2-village" >
                                                    <option value="">प्रथम तालुका निवडा</option>
                                                    <?php
                                                    if (isset($_REQUEST['taluka'])) {
                                                // गाव मिळवा
                                                $taluka = $_REQUEST['taluka'];
                                                $stmt = $conn->prepare("SELECT DISTINCT village FROM taluka_villages WHERE taluka=? ORDER BY village ASC");
                                                $stmt->bind_param("s", $taluka);
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                            
                                                while ($row = $result->fetch_assoc()) {
                                                    if($village_filter==$row['village']){ $km = "selected"; }else{ $km=''; }
                                                    echo "<option $km value='".$row['village']."'>".$row['village']."</option>";
                                                }
                                            }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        

                                            <!-- Date Range Inputs -->
                                            <div class="filter-control">
                                                <label for="from_date">From:</label>
                                                <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo htmlspecialchars($from_date_filter); ?>">
                                            </div>

                                            <div class="filter-control">
                                                <label for="to_date">To:</label>
                                                <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo htmlspecialchars($to_date_filter); ?>">
                                            </div>

                                            <!-- Buttons Div -->
                                            <div class="filter-buttons">
                                                <button class="btn btn-primary" type="submit" name="show" value="show">Show</button>
                                                <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="btn btn-secondary">Remove</a>
                                            </div>
                                        </div>
                                    </form>
                                    <hr> <!-- Separator -->
                                    <?php
                                    $canAllocate = in_array(strtolower($SystemRole), ['admin', 'hod'], true);
                                    ?>

                                    <?php if ($canAllocate): ?>
                                    <div class="d-flex justify-content-end mb-3">
                                        <button type="button" class="btn btn-success" id="allocateButton"
                                            data-bs-toggle="modal" data-bs-target="#allocateModal">
                                            <i class="fas fa-user-check"></i> Allocate
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                    <!-- DataTable -->
                                    <div class="table-responsive">
                                        <table id="arogyaKendraTable" class="display">

  <thead>
<tr>
    <!-- Checkbox column -->
    <th class="dt-center">
        <input type="checkbox" id="selectAll">
    </th>

    <!-- Serial number -->
    <th class="dt-center">अ. क्र.</th>

    <th>तालुका</th>
    
    <th>निरीक्षण अधिकारी</th>
    <th>भेटीचा दिनांक</th>
    <th>Remark</th>
    <th>Action</th>
    <!-- <th>विजिट फोटो</th> -->
    <th>स्थिती</th>
</tr>
</thead>


                                            <tbody>
                                                <?php
                                                // Use the $filter variable constructed at the top
                                                $sql = "SELECT * FROM  veterinary_visit $filter ORDER BY inspection_date DESC, Taluka ASC"; // Added default sorting

                                                $result = $conn->query($sql);
                                                $serial_number = 1;

                                                if (!$result) {
                                                    error_log("Error executing query: " . $conn->error);
                                                    echo '<tr><td colspan="8" class="text-center text-danger">Error retrieving data. Please contact administrator. Error: ' . htmlspecialchars($conn->error) . '</td></tr>';
                                                } elseif ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $id = htmlspecialchars($row['id']);
                                                        $taluka = htmlspecialchars($row['Taluka'] ?? '-');
                                                        // $villlage = htmlspecialchars($row['gramPanchayat'] ?? '-');
                                                        
                                                        // CHANGED: Get inspection officer name
                                                        $inspectionOfficer = htmlspecialchars($Name); // Default to current user's name
                                                        if (isset($row['inspection_officer']) && !empty($row['inspection_officer'])) {
                                                            $officer_id = $row['inspection_officer'];
                                                            $officer_query = $conn->query("SELECT name FROM users WHERE user_id = '$officer_id'");
                                                            if ($officer_query && $officer_query->num_rows > 0) {
                                                                $officer_row = $officer_query->fetch_assoc();
                                                                $inspectionOfficer = htmlspecialchars($officer_row['name'] ?? $Name);
                                                            }
                                                        }
                                                        
                                                        $bhetichaDinank = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                        $remark = !empty($row['schedule_remark']) ? htmlspecialchars($row['schedule_remark']) : '-';

                                                        $status = htmlspecialchars($row['status'] ?? '');

                                                        $isComplete = ($status === 'Completed');
$actionButton = '';

// ✅ CEO LOGIN LOGIC
if ($Role === 'CEO') {

    if ($isComplete) {
        // ✅ Completed → View only
        $actionUrl = "view_veterinary_report.php?id=" . $id;
        $actionButton = "
            <a href='{$actionUrl}' class='action-button fill-info'>
                <i class='fas fa-eye'></i> भेटीची माहिती पहा
            </a>";
    } else {
        // ❌ Not completed → Text only
        $actionButton = "<span class='status-pending'>भेटीची माहिती भरलेली नाही</span>";
    }

} 
// 🔹 EXISTING LOGIC FOR OTHER ROLES
else {

    if ($isComplete) {
        $actionUrl = "view_veterinary_report.php?id=" . $id;
        $actionButton = "
            <a href='{$actionUrl}' class='action-button fill-info'>
                <i class='fas fa-eye'></i> भेटीची माहिती पहा
            </a>";
    } else {

        $queryLatLong = mysqli_query(
            $conn,
            "SELECT Latitude,Longitude 
             FROM VeterinaryDispensary 
             WHERE Taluka='$taluka' AND Village='$villlage'"
        );

        $fetchLatLot = mysqli_fetch_assoc($queryLatLong);
        $latArogya = $fetchLatLot['Latitude'] ?? '';
        $longArogya = $fetchLatLot['Longitude'] ?? '';

        $dataAttributes = '';
        if (!empty($latArogya) && !empty($longArogya)) {
            $dataAttributes = "
                data-master-lat='" . htmlspecialchars($latArogya) . "'
                data-master-lon='" . htmlspecialchars($longArogya) . "'";
        }

        $actionUrl = "animal_husbandry_report.php?id=" . $id;
        $today = date('Y-m-d');
        $visitDate = $row['inspection_date'];
        $isBeforeVisit = strtotime($today) < strtotime($visitDate);

        if ($isBeforeVisit) {
            $actionButton = "
                <span class='action-button view-info disabled'>
                    <i class='fas fa-ban'></i> भेटीची माहिती भरा
                </span>";
        } else {
            $actionButton = "
                <a href='{$actionUrl}' {$dataAttributes}
                   class='action-button view-info fill-form-btn'>
                   <i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा
                </a>";
        }
    }
}

                                                        // Image Display Logic
                                                        // $imageButtons = '';
                                                        // if ($isComplete) {
                                                        //     $queryImages = mysqli_query($conn,"SELECT image_filename_1,image_filename_2,image_filename_3,image_filename_4 FROM health_center_inspection WHERE form_id='{$row['id']}'");
                                                        //     if ($queryImages && mysqli_num_rows($queryImages) > 0) {
                                                        //         $row1 = mysqli_fetch_assoc($queryImages);
                                                        //         if (!empty($row1['image_filename_1'])) {
                                                        //             $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='." . htmlspecialchars($row1['image_filename_1']) . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                        //         }
                                                        //         if (!empty($row1['image_filename_2'])) {
                                                        //             $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='." . htmlspecialchars($row1['image_filename_2']) . "'><i class='fas fa-image'></i> फोटो 2</a> ";
                                                        //         }
                                                        //         if (!empty($row1['image_filename_3'])) {
                                                        //             $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='." . htmlspecialchars($row1['image_filename_3']) . "'><i class='fas fa-image'></i> फोटो 3</a> ";
                                                        //         }
                                                        //         if (!empty($row1['image_filename_4'])) {
                                                        //             $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='." . htmlspecialchars($row1['image_filename_4']) . "'><i class='fas fa-image'></i> फोटो 4</a> ";
                                                        //         }
                                                        //     }
                                                        // }

                                                        echo "<tr>";

/* Checkbox column */
echo "<td class='dt-center'>
        <input type='checkbox' class='rowCheckbox' value='{$id}'>
      </td>";

/* Serial number column */
echo "<td class='dt-center'>" . $serial_number++ . "</td>";

echo "<td>$taluka</td>";
// echo "<td>$villlage</td>";
echo "<td>$inspectionOfficer</td>";
echo "<td>$bhetichaDinank</td>";
echo "<td>$remark</td>";   
echo "<td class='dt-center'>$actionButton</td>";
// echo "<td class='dt-center'>$imageButtons</td>";
echo "<td class='dt-center'>" . (!empty($row['inspection_officer']) ? "Allocated" : "-") . "</td>";

echo "</tr>";


                                                    }
                                                    $result->free();
                                                } else {
                                                    // echo '<tr><td colspan="8" class="text-center">No records found</td></tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div> <!-- End table-responsive -->
                                    
                                                                <div class="modal fade" id="allocateModal" tabindex="-1" aria-labelledby="allocateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="allocateModalLabel">Allocate Visits</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
         <form action="visitAllocation.php" method="POST">
      <div class="modal-body">
       
        <!--<p>Selected Visit IDs:</p>-->
        <textarea id="selectedVisits" name="selectedVisits" class="form-control" rows="4" readonly hidden=""></textarea>
        
         <p>Visit Date</p>
        <input type="date" id="visitDate" name="visitDate" class="form-control">
        

        <!-- Example: Add allocation options here -->
        <div class="mt-3">
          <label for="officerSelect">Select Officer:</label>
          <select id="officerSelect" name="officerSelect" class="form-select">
               <option value="" disabled="" selected="">Select Officer</option>
              <?php
              $filterring= "";
                      if($_SESSION['system_role'] == "hod") {
                  
                  $filterring = " AND department='{$_SESSION['department']}' AND system_role!='hod' ";
                  
              } 
              
              $select = mysqli_query($conn,"select * from users where system_role!='Admin' $filterring ") or die($conn->error);
              while($fetch = mysqli_fetch_assoc($select)) {
              ?>
           
            <option value="<?php echo $fetch['user_id']  ?>"><?php echo $fetch['name'] ?></option>
           
            <?php } ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success" name="submitverternamry" >Confirm Allocation</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectAll = document.getElementById("selectAll");
    const rowCheckboxes = document.querySelectorAll(".rowCheckbox");
    const allocateButton = document.getElementById("allocateButton");
    const selectedVisitsTextarea = document.getElementById("selectedVisits");

    // Select/Deselect all
    selectAll.addEventListener("change", function () {
        rowCheckboxes.forEach(cb => cb.checked = selectAll.checked);
    });

    // When Allocate button clicked → collect checked IDs
    allocateButton.addEventListener("click", function () {
        const selectedIds = Array.from(rowCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        if (selectedIds.length === 0) {
            alert("Please select at least one record to allocate!");
            // Prevent modal from opening
            const modal = bootstrap.Modal.getInstance(document.getElementById('allocateModal'));
            if (modal) modal.hide();
            return false;
        }

        // Show selected IDs in the modal textarea
        selectedVisitsTextarea.value = selectedIds.join(", ");
    });

    // Handle Confirm Allocation button
    document.getElementById("confirmAllocate").addEventListener("click", function () {
        const officer = document.getElementById("officerSelect").value;
        const ids = selectedVisitsTextarea.value.trim();

        if (!officer) {
            alert("Please select an officer to allocate.");
            return;
        }

        // Example: Send AJAX request (you can change URL & parameters)
        fetch("allocate_visits.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "officer=" + encodeURIComponent(officer) + "&ids=" + encodeURIComponent(ids)
        })
        .then(response => response.text())
        .then(data => {
            alert("Allocation Successful!");
            location.reload(); // Refresh after allocation
        })
        .catch(err => console.error(err));
    });
});
</script>
                                </div> <!-- End card-body -->
                            </div> <!-- End card -->
                        </div> <!-- End col-md-12 -->
                    </div> <!-- End row -->
                </div> <!-- End page-inner -->
            </div> <!-- End container -->

            <?php include('include/footer.php'); ?>
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Image Popup Structure -->
    <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Image Popup">
    </div>

    <!-- REQUIRED JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    

    <!-- Your Custom Scripts -->
    <script>
        $(document).ready(function() {
            // Initialize Select2
             $('.select2').select2({
                 placeholder: $(this).data('placeholder')
             });

             // Initialize DataTable
             console.log("Document ready. Initializing DataTable for Grampanchayat...");
             if ($.fn.dataTable) {
                 console.log("DataTable function is available.");
                 var table = $('#arogyaKendraTable').DataTable({
                     responsive: false,
                     dom:"<'row'<'col-sm-12 mt-3'B>>" + "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" + // Length and Filter on top // Buttons below filters
                          "<'row'<'col-sm-12'tr>>" + // Table
                          "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>", // Info and Pagination
                     buttons: [{
                         extend: 'excelHtml5',
                         text: '<i class="fas fa-file-excel"></i> Export to Excel',
                         className: 'btn btn-sm btn-success',
                         exportOptions: {
                             // CHANGED: Updated column indices to include all data columns
                             columns: [0, 1, 2, 3, 4,5, 7], // Indices: अ. क्र., तालुका, ग्रामपंचायत, निरीक्षण अधिकारी, भेट दिनांक, स्थिती
                             format: {
                                 body: function(data, row, column, node) {
                                     // Check if it's column index 4 (visit date)
                                     if (column === 4) {
                                         // Convert DD-MM-YYYY to YYYY-MM-DD for Excel
                                         var dateParts = data.split('-');
                                         if (dateParts.length === 3) {
                                             return dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];
                                         }
                                     }
                                     return data;
                                 }
                             }
                         },
                         customize: function(xlsx) {
                             var sheet = xlsx.xl.worksheets['sheet1.xml'];
                             
                             // Set column widths
                             $('col', sheet).each(function(index) {
                                 var width;
                                 switch(index) {
                                     case 0: width = 8; break; // Serial No
                                     case 1: width = 15; break; // Taluka
                                     case 2: width = 25; break; // Grampanchayat
                                     case 3: width = 20; break; // Inspection Officer
                                     case 4: width = 15; break; // Visit Date
                                     case 5: width = 15; break; // Status
                                     default: width = 15;
                                 }
                                 $(this).attr('width', width);
                             });
                         },
                         filename: function() {
                             var date = new Date();
                             return 'Grampanchayat_Report_' + date.getFullYear() + '-' + 
                                    (date.getMonth() + 1).toString().padStart(2, '0') + '-' + 
                                    date.getDate().toString().padStart(2, '0');
                         }
                     }],
                     language: {
                         emptyTable: "No records found matching the criteria.",
                         search: "शोधा:",
                         lengthMenu: "Show _MENU_ entries",
                         info: "Showing _START_ to _END_ of _TOTAL_ entries",
                         infoEmpty: "Showing 0 to 0 of 0 entries",
                         infoFiltered: "(filtered from _MAX_ total entries)",
                         paginate: { first: "First", last: "Last", next: "Next", previous: "Previous" },
                     },
                    columnDefs: [
  { targets: 0, orderable: false, searchable: false }, // checkbox
  { targets: 1, orderable: false, searchable: false }, // serial
  { targets: [6,7], orderable: false },                 // action, status
  { className: "dt-center", targets: [0,1,6,7] }
]

                 });
             } else {
                 console.error("DataTable function is NOT available.");
             }
             console.log("Grampanchayat initialization scripts finished.");

            // Sidebar toggle (if using the template's toggle)
            $('.nav-toggle').click(function() {
                $('html').toggleClass('nav_open');
            });
        });
    </script>
    <script>
    // Taluka बदलल्यावर गाव लोड करणे
    $("#taluka").on("change", function(){
      var taluka = $(this).val();
      $.ajax({
        url: "fetch_villages.php",
        type: "POST",
        data: { taluka: taluka },
        success: function(data){
          $("#village").html(data);
        }
      });
    });

    </script>
    <script>
    $(function(){
        $(document).on('click', '.open-popup', function(e){
            e.preventDefault();
            var imgUrl = $(this).data('image');
            if (!imgUrl) return;

            var $popup = $('.image-popup'),
                $img   = $popup.find('img');

            $img.attr('src', imgUrl);
            $popup.fadeIn(200);
        });
        $(document).on('click', '.image-popup .close-button', function(){
            $('.image-popup').fadeOut(200);
        });
        $(document).on('click', '.image-popup', function(e){
            if (e.target === this) {
                $(this).fadeOut(200);
            }
        });
        $(document).on('click', '.image-popup img', function(){
            $('.image-popup').toggleClass('zoomed');
        });
    });
    </script>
<script>
    
  $(document).ready(function() {
            // --- Haversine Distance & Geolocation ---
            function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
                const R = 6371e3; const rad = Math.PI / 180;
                const dLat = (lat2 - lat1) * rad; const dLon = (lon2 - lon1) * rad;
                lat1 = lat1 * rad; lat2 = lat2 * rad;
                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.sin(dLon / 2) * Math.sin(dLon / 2) * Math.cos(lat1) * Math.cos(lat2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            }

            $(document).on('click', '.fill-form-btn', function(e) {
                e.preventDefault();
                const $button = $(this);
                const masterLatStr = $button.data('master-lat');
                const masterLonStr = $button.data('master-lon');
                const visitUrl = $button.attr('href');

                if (!masterLatStr || !masterLonStr || masterLatStr === '' || masterLonStr === '') {
                    Swal.fire({ icon: 'warning', title: 'आरोग्य केंद्र स्थान उपलब्ध नाही', text: 'या आरोग्य केंद्र नकाशावरील स्थान नोंदवलेले नाही. तुम्ही माहिती भरू शकता पण स्थान तपासणी होणार नाही.', confirmButtonText: 'ठीक आहे, पुढे जा', showCancelButton: true, cancelButtonText: 'रद्द करा'
                    }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                    return;
                }
                const masterLat = parseFloat(masterLatStr); const masterLon = parseFloat(masterLonStr);
                if (isNaN(masterLat) || isNaN(masterLon)) { Swal.fire('त्रुटी', 'आरोग्य केंद्र स्थान अवैध आहे.', 'error'); return; }
                if (!navigator.geolocation) { Swal.fire('जियोलोकेशन समर्थित नाही', 'तुमच्या ब्राउझरमध्ये जियोलोकेशन समर्थित नाही किंवा बंद केले आहे.', 'error'); return; }

                Swal.fire({ title: 'तुमचे स्थान तपासत आहे...', text: 'कृपया थोडा वेळ थांबा.', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        Swal.close();
                        const userLat = position.coords.latitude; const userLon = position.coords.longitude;
                        const distance = calculateHaversineDistance(masterLat, masterLon, userLat, userLon);
                        if (distance <= 500) { // Increased range to 500m for testing, adjust as needed (original 50m)
                            Swal.fire({ icon: 'success', title: 'स्थान यशस्वीरित्या तपासले!', html: `तुम्ही आरोग्य केंद्र जवळ आहात (अंतर: <b>${distance.toFixed(0)} मीटर</b>). <br>तुम्ही आता फॉर्म भरू शकता.`, confirmButtonText: 'फॉर्म भरा'
                            }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                        } else {
                            Swal.fire({ icon: 'error', title: 'तुम्ही आरोग्य केंद्र दूर आहात!', html: `तुमचे आणि आरोग्य केंद्र अंतर अंदाजे <b>${distance.toFixed(0)} मीटर</b> आहे. <br>फॉर्म भरण्यासाठी तुम्हालाआरोग्य केंद्र 500 मीटरच्या परिसरात असणे आवश्यक आहे.`, confirmButtonText: 'ठीक आहे' });
                        }
                    },
                    function(error) {
                        Swal.close(); let message = 'तुमचे वर्तमान स्थान मिळू शकले नाही. ';
                        switch (error.code) {
                            case error.PERMISSION_DENIED: message += "तुम्ही जियोलोकेशनसाठी परवानगी नाकारली आहे."; break;
                            case error.POSITION_UNAVAILABLE: message += "स्थानाची माहिती उपलब्ध नाही."; break;
                            case error.TIMEOUT: message += "स्थान मिळवण्याची विनंती कालबाह्य झाली."; break;
                            default: message += "अज्ञात त्रुटी आली (Code: " + error.code + ")."; break;
                        } Swal.fire('जियोलोकेशन त्रुटी', message, 'error');
                    }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
            console.log("Grampanchayat initialization scripts finished.");
        }); // End document ready
</script>
   
    <?php
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
    if (isset($_SESSION['message'])) {
        $message = json_encode($_SESSION['message']);
        $icon = json_encode($_SESSION['icon'] ?? 'info');
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: {$icon}, title: {$message}, showConfirmButton: true, timer: 3500, timerProgressBar: true });
                } else {
                    alert({$message});
                }
            });
        </script>";
        unset($_SESSION['message']);
        unset($_SESSION['icon']);
    }
    ?>
<div class="image-popup">
    <span class="close-button">&times;</span>
    <img src="" alt="Zoomed Image">
</div>

</body>
</html>
