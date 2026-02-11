<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit(); // Added exit() to prevent further execution after redirection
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
function getSessionVar($key, $default = '') {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

// Retrieve user-specific session info
$Role = getSessionVar('role');
$Username = getSessionVar('username');
$SystemRole = getSessionVar('system_role'); // Might indicate admin, etc.
$UserId = getSessionVar('user_id'); // Logged-in user's ID
$Name = getSessionVar('name');
$UserLevel = getSessionVar('level', 0); // Default to 0 (e.g., basic user) if not set

// Fetch data based on ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


if ($id <= 0) {
  die("Invalid or missing ID");
}

// $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Prepare and execute the SQL query
// $sql = "SELECT * FROM gp_visit WHERE id = ?";
$sql = "
SELECT 
    gv.*,
    u.name AS inspection_officer_name
FROM gp_visit gv
LEFT JOIN users u 
    ON gv.inspection_officer = u.user_id
WHERE gv.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if data is available
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // Fetch the row
// Prepare the SQL query using a prepared statement
// $sql = "SELECT * FROM health_subcenter_inspection WHERE id = ?";
// $stmt = $conn->prepare($sql);

// if ($stmt === false) {
//   die("Error preparing statement: " . $conn->error);
// }

// $stmt->bind_param("i", $id); // "i" indicates the parameter is an integer

// if ($stmt->execute()) {
//   $result = $stmt->get_result();
//   if ($result->num_rows > 0) {
//     $row = $result->fetch_assoc();
//   } else {
//     die("No record found with ID: " . htmlspecialchars($id));
//   }
// } else {
//   die("Error executing statement: " . $stmt->error);
// }

// $stmt->close();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ग्रामपंचायत माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // Ensure this path is correct
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- REQUIRED CSS -->
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. ?>

    <!-- Font Awesome CSS (Ensure this is loaded, required for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles -->
   <style>
         #printReportButton {
    background-color: #5c55bf; /* Bootstrap primary color */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none; /* Remove underline if it's an <a> tag */
    display: inline-block; /* Allows padding and margin */
  }
  #printReportButton i {
    margin-right: 5px; /* Space between icon and text */
  }
.back-button {
    /* margin-left: 65%;  */
    background-color: #5c55bf; /* Bootstrap primary color */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none; /* Remove underline if it's an <a> tag */
    display: inline-block; /* Allows padding and margin */
  }
  .back-button i {
    margin-right: 5px; /* Space between icon and text */
  }
        /* --- Your existing styles remain unchanged --- */
        table.dataTable {
            width: 100%;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse;
            border: 1px solid #dee2e6; /* Add border to the table itself */
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 10px;
            border: 1px solid #dee2e6; /* Ensure all cells have borders */
            text-align: left;
            vertical-align: top; /* Default vertical alignment */
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            /* cursor: pointer; */ /* Removed cursor pointer as it's not needed for static display */
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                margin-top: 10px;
            }
        }

        .dataTables_wrapper .dataTables_length select {
            padding-right: 25px;
        }

        .heading2 {
           padding-left: 5%;
           padding-bottom: 15px; /* Add some space below the heading */
            font-size: 20px;
            font-weight: bolder;
        }

        /* Column Width Adjustments */
        th:nth-child(1), /* अ.क्र */
        td:nth-child(1) {
            width: 5%;
            text-align: center; /* Center Serial Number */
        }

        th:nth-child(2), /* तपासणी विषय */
        td:nth-child(2) {
            width: 40%;
        }

        th:nth-child(3), /* तपशील */
        td:nth-child(3) {
            width: 30%;
        }

         th:nth-child(4), /* शेरा */
        td:nth-child(4) {
            width: 25%; /* Adjusted width slightly */
        }


        /* Style for the Shera cell */
        td[rowspan="21"] {
            vertical-align: middle; /* Vertically center content */
            text-align: center; /* Horizontally center content */
        }

        .center-text {
            text-align: center;
        }

        /* --- Remove styles not relevant to this display page if any --- */
        /* For example, filter container styles might not be needed here */
        .filter-container { display: none; } /* Hide if not used */

        .alert-secondary{
            display: none !important;
        }

        .t1 {
                width: 100%;
                margin: 20px 0;
            }
            .t1 th:nth-child(1), td:nth-child(1) {
                width: 10%;
                text-align: left;
            }
            .t1 th:nth-child(3), td:nth-child(3) {
                width: 10%;
            }
            .t1 th, .t1 td {
                padding: 10px 10px;
                text-align: left;
            }
        
    </style>

    <style media="print">
       /* Hide everything except the card content */
        body * {
            visibility: hidden;
        }

        .card, .card * {
            visibility: visible;
        }

        .card {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            border: none; /* Remove card border */
        }

        .card-header .btn {
            display: none; /* Hide print button in print view */
        }

        .t1{
            border-collapse: collapse !important;
            border: none !important;
        }
        .t1 td, .t1 th {
            border: none !important;
        }

        /* Improve table printing */
        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important; /* Take full width */
        }

        table.dataTable th,
        table.dataTable td {
            border: 1px solid #000 !important; /* Black borders */
            padding: 1px !important;
            font-size: 12px !important;
        }

        table.dataTable thead th {
            background-color: #eee !important;
            color: #000 !important;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #fff !important; /* Reset even row background */
        }
        

        @media print {
    .back-button,
    #printReportButton {
        display: none !important;
    }
}

        
        
    </style>
  
      <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    
    <style>
        
        h3 {
            text-align: center;
            margin-bottom: 20px;
            margin-top:50px
        }

        .mt-2 {
    margin-top: 4rem !important;
    margin-left: -62%;
}
    </style>
</head>
    
<script>
    function printTable() {
        var printContents = document.getElementById("tableToPrint").innerHTML;
        var originalContents = document.body.innerHTML;

        // Create a new window for printing
        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('<style>');
        printWindow.document.write('body { font-family: Arial, sans-serif; }');
        printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
        printWindow.document.write('.t1 th, .t1 td { border:none; }');
        printWindow.document.write('th, td { border: 1px solid black; padding: 3px; text-align: left; }');
        printWindow.document.write('th { background-color: #f2f2f2; }');
        printWindow.document.write('</style></head><body>');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        // printWindow.print();
        printWindow.focus(); // Bring the window to the front
        setTimeout(function() {
            printWindow.print();
        }, 250);

        printWindow.onafterprint = function () {
            printWindow.close();
        };
    }
</script>
    
      <script>
        function printReport() {
            var printContents = document.getElementById("reportToPrint").innerHTML;
            var printWindow = window.open('', '', 'height=600,width=800');
            
            printWindow.document.write('<html><head><title>Print</title>');
            printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
            printWindow.document.write('<style> body { font-family: Arial, sans-serif; padding: 20px; } .report-container { max-width: 900px; margin: auto; } </style></head><body>');
            printWindow.document.write(printContents);
            printWindow.document.write('</body></html>');
            
            printWindow.document.close();
            printWindow.print();
        }
    </script>
    
<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); // Ensure this path is correct ?>

        <div class="main-panel" style="">
            <?php include('include/header.php'); // Ensure this path is correct ?>

            <div class="container ">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                  <button onclick="goBack()" class="back-button p-2">
                                     <i class="fas fa-arrow-left"></i>
                                </button>
                         <button  onclick="printTable()" class="btn btn-primary me-2">
                               <i class="fas fa-print"></i>
                            </button>
                                      
                    </div>
                                 <div class="card-body">
             <div id="tableToPrint">   
    <div id="reportToPrint" class="report-container">
    <h2 style="margin-top:50px;text-align:center;">ग्रामपंचायत माहिती</h2>
    <hr>
        <!-- Additional Information Table -->
        <table class="t1">
            <tr>
                <th>तालुका :</th>
                <td><?= htmlspecialchars($row['Taluka']); ?></td>
                <th>ग्रामपंचायत :</strong> </th>
                <td><?= htmlspecialchars($row['gramPanchayat']); ?></td>
            </tr>
            <tr>

                <th>दिनांक :</th>
                <td><?= date("d/m/Y", strtotime($row['inspection_date'])); ?></td>
                
            </tr>
            <tr>
    <th>तपासणी अधिकारी :</th>
    <td colspan="3">
        <?= htmlspecialchars($row['inspection_officer_name'] ?? 'N/A'); ?>
    </td>
</tr>

        
        </table>


                 </div>  
                 
                 <hr>
 

    <h3>२. उपलब्ध झालेली माहिती </h3>
                            <table class="dataTable display"> <!-- Added 'display' class for basic styling -->
                                        <thead>
                                            <tr>
                                                <th>अनु. क्र.</th>
                                                <th>तपासणी विषय</th> <!-- Simplified Header -->
                                                <th>तपशील</th>

                                            </tr>
                                        </thead>
<tbody>
<?php
$table = "gp_visit_details";

/* ======================================================
   1️⃣ Get normal columns (comments)
====================================================== */
$sql = "SELECT MIN(COLUMN_NAME) AS COLUMN_NAME, COLUMN_COMMENT
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_NAME = '$table'
        AND COLUMN_NAME NOT IN ('id','form_id')
        AND COLUMN_COMMENT != ''
        AND COLUMN_COMMENT NOT LIKE 'भेटीचा थेट फोटो%'
        GROUP BY COLUMN_COMMENT";


$result = mysqli_query($conn, $sql);

$columns = [];
while ($row = mysqli_fetch_assoc($result)) {
    $columns[$row['COLUMN_NAME']] = $row['COLUMN_COMMENT'];
}

/* ======================================================
   2️⃣ Image columns
====================================================== */
$imageColumns = [
    'visit_photo_1'        => 'भेटीचा फोटो 1',
    'visit_photo_2'        => 'भेटीचा फोटो 2',
    'visit_photo_3'        => 'भेटीचा फोटो 3',
    'visit_photo_4'        => 'भेटीचा फोटो 4',
    'inspector_signature'  => 'तपासणी अधिकाऱ्याची स्वाक्षरी'
];

foreach ($imageColumns as $c => $label) {
    $columns[$c] = $label;
}

/* ======================================================
   3️⃣ Fetch data
====================================================== */
$dataSql = "SELECT * FROM $table WHERE form_id = '$id'";
$dataRes = mysqli_query($conn, $dataSql);
$dataRow = mysqli_fetch_assoc($dataRes);

$visitPhotoPath = "uploads/visit_photos/";
$i = 1;

/* ======================================================
   4️⃣ Render table
====================================================== */
foreach ($columns as $col => $comment) {

    $value = $dataRow[$col] ?? '';

    echo "<tr>";
    echo "<td>{$i}</td>";
    echo "<td>{$comment}</td>";

    /* ==================================================
       IMAGE COLUMNS
    ================================================== */
   if (array_key_exists($col, $imageColumns)) {

    if (!empty($value)) {

        // ---- IMAGE PATH ----
        if ($col === 'inspector_signature') {
            $imgSrc = $value;

            // ✅ ONLY IMAGE — NO DETAILS
            echo "<td>
                    <img src='{$imgSrc}'
                         style='height:120px;width:200px;border:1px solid #ccc;'>
                  </td>";

        } else {

            // ---- VISIT PHOTOS ONLY ----
            $imgSrc = $visitPhotoPath . $value;

            // Image index
            preg_match('/visit_photo_(\d+)/', $col, $m);
            $imgNo = $m[1] ?? null;

            // Exact lat / long
            $lat = $imgNo ? ($dataRow['latitude_'.$imgNo] ?? '') : '';
            $lng = $imgNo ? ($dataRow['longitude_'.$imgNo] ?? '') : '';

            // Date & time
            $photoTime = null;

            if (file_exists($imgSrc) && function_exists('exif_read_data')) {
                $exif = @exif_read_data($imgSrc);
                if (!empty($exif['DateTimeOriginal'])) {
                    $photoTime = strtotime($exif['DateTimeOriginal']);
                }
            }

            if (!$photoTime && file_exists($imgSrc)) {
                $photoTime = filemtime($imgSrc);
            }

            if (!$photoTime && !empty($row['inspection_date'])) {
                $photoTime = strtotime($row['inspection_date']);
            }

            $photoDate  = $photoTime ? date("d-m-Y", $photoTime) : 'NA';
            $photoClock = $photoTime ? date("h:i A", $photoTime) : 'NA';

            // ---- OUTPUT WITH SPAN ----
            echo "<td>
                <div style='position:relative;display:inline-block;'>

                    <img src='{$imgSrc}'
                         style='height:150px;width:190px;border:1px solid #ccc;display:block;'>

                    <span style='
                        position:absolute;
                        bottom:0px;
                        right:87px;
                        background:rgba(0,0,0,0.65);
                        color:#fff;
                        font-size:10px;
                        padding:4px 6px;
                        line-height:1.4;
                        border-radius:4px;
                        white-space:nowrap;
                    '>
                        <b>Lat:</b> {$lat}<br>
                        <b>Long:</b> {$lng}<br>
                        <b>Date:</b> {$photoDate}<br>
                        <b>Time:</b> {$photoClock}<br>
                        <b>ZP Latur</b>
                    </span>

                </div>";

            // Map button
            if (!empty($lat) && !empty($lng)) {
                echo "
                <a href='https://www.google.com/maps?q={$lat},{$lng}'
                   target='_blank'
                   class='btn btn-sm btn-success text-center mt-2'>
                    लोकेशन पहा📍
                </a>";
            }

            echo "</td>";
        }

    } else {
        echo "<td class='text-danger'>फोटो उपलब्ध नाही</td>";
    }
}


    /* ==================================================
       NORMAL TEXT
    ================================================== */
    else {
        echo "<td>{$value}</td>";
    }

    echo "</tr>";
    $i++;
}
?>
</tbody>


                            </table>
            

    
            
                </div>     
                </div> 
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            <?php include('include/footer.php'); ?>
            </div>       
    </div>


    <script>
    function goBack() {
        window.location.href = "javascript:history.back()"; // Redirect to previous page
    }
    </script>
    <?php
        } else {
            echo "<p>No records found.</p>";
        }

        // Close the connection
        $stmt->close();
        $conn->close();
    ?>
    <?php
    // Close database connection
    // if (isset($conn) && $conn instanceof mysqli) {
    //     $conn->close();
    // }
    // ?>