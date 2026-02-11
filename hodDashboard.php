    <?php
    session_start();
    include('include/conn.php');

    // --- Card Link Logic ---
    // Default to '#'
    $DownTrackingPage = "#";

    // Specific pages for Dept 1 and 2
    if (isset($_SESSION['department'])) { // Check if department is set
        if ($_SESSION['department'] == "1") {
            $DownTrackingPage = "school_report_tracking.php";
        } elseif ($_SESSION['department'] == "2") {
            $DownTrackingPage = "anganwadi_report_tracking.php";
        }elseif ($_SESSION['department'] == "5") {
            $DownTrackingPage = "vaternary_downTrack.php";
        }
        elseif ($_SESSION['department'] == "4") {
            $DownTrackingPage = "gp_downTrack.php";
        }
        // Dept 3 and others will keep the default "#" from above
    }
    // --- End Card Link Logic ---


    // --- User Specific Condition (REMOVED from CARD COUNT QUERIES below) ---
    // We *keep* the $user_id_safe definition in case it's needed elsewhere (e.g., tables),
    // but we WON'T use it in the card count queries anymore.
    $user_id_safe = "";
    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    }
    // --- End User Specific Condition ---

    $today = date('Y-m-d'); // Define today's date once

    // --- Department Check (Important for safety) ---
    if (!isset($_SESSION['department']) || empty($_SESSION['department'])) {
        // Handle cases where department is not set in session
        // Redirect to login or show an error message
        // For now, we'll set default counts to avoid errors, but you should implement proper handling.
        $_SESSION['department'] = null; // Or some default/error indicator
        // die("Department information is missing. Please log in again."); // Example error handling
    }
    $department = $_SESSION['department']; // Use a local variable for clarity
$role = $_SESSION['role'] ?? '';

/*
FORCE ALL DEPARTMENTS FOR HOD (ONLY FOR DASHBOARD CARDS)
CEO already sees all.
*/
if ($role === 'HOD') {
    $department = 'ALL';
}

    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <title>दौरा नियंत्रण प्रणाली</title>
        <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
        <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

        <!-- Fonts and icons -->
        <script src="assets/js/plugin/webfont/webfont.min.js"></script>
        <script>
            WebFont.load({
                google: { families: ["Public Sans:300,400,500,600,700"] },
                custom: {
                    families: [ "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                    urls: ["assets/css/fonts.min.css"],
                },
                active: function () { sessionStorage.fonts = true; },
            });
        </script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- CSS Files -->
        <?php include('include/links.php'); ?>
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
        <!-- End CSS Files -->

        <style>
            /* ================= Card Base ================= */
.card.card-stats {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 15px;
    margin: 15px;
    height: auto;
    text-align: center;
    border-radius: 16px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease-in-out;
    color: #fff;
    cursor: pointer;
    overflow: hidden;
}

/* Hover animation */
.card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

/* Card Links */
.card a {
    text-decoration: none;
    color: white;
    transition: all 0.2s;
}

.card a:hover {
    text-decoration: underline;
}

/* Card Body Fix */
.card-stats .card-body {
    padding: 1px !important;
}

/* ================= Typography ================= */
.card h4 {
    margin: 5px 0;
    font-size: 1.2rem;
    font-weight: bold;
}

.card-title {
    margin: 0;
    font-size: 20px;
}

.card-category {
    font-size: 1rem;
    font-weight: bold;
    color: #ffffff;
    margin-bottom: 5px;
    text-align: center;
    white-space: nowrap;
}

/* ================= Card Sections ================= */
.card-top {
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding-bottom: 6px;
    margin-bottom: 6px;
}

.card-bottom {
    display: flex;
    justify-content: space-around;
    gap: 10px;
    text-align: center;
}

.card-bottom div {
    flex: 1;
    font-size: 0.9rem;
    font-weight: bold;
}

/* ================= Card Variants ================= */
.card-primary {
    background: linear-gradient(135deg, #4a42c2, #6a5ae0);
}

.card-warning {
    background: linear-gradient(135deg, #f6b93b, #fa8231);
}

.card-info {
    background: linear-gradient(135deg, #17a2b8, #2ac1d5);
}

.card-success {
    background: linear-gradient(135deg, #28a745, #4cd964);
}

.card-danger {
    background: linear-gradient(135deg, #e74c3c, #ff6b6b);
}

/* Custom Blue Variant */
.card-primary1 {
    background: linear-gradient(135deg, #426cf5, #4f9eff);
    color: white;
}

/* ================= Layout Adjustments ================= */
.cards-noPad {
    padding-left: 0px;
    padding-right: 0px;
}

#reportDept {
    width: 100%;
    height: 100vh;
    border: none;
    overflow: hidden;
}

@media (max-width: 1250px) {
    .card-category {
        text-align: center;
    }
    .newone {
        padding-right: 0px !important;
        margin-left: 10px;
    }
}

@media (min-width: 576px) {
    .page-inner {
        padding-right: 10px;
        padding-left: 10px;
    }
}

@media (max-width: 1250px) {
    .newone {
        padding-right: 16px !important;
        margin-left: 0;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .card.card-stats {
        margin: 8px;
        padding: 10px;
    }
    .card h4 {
        font-size: 1rem;
    }
    .card-bottom div {
        font-size: 0.8rem;
    }
}

/* Remove Bootstrap gray alert */
.alert-secondary {
    display: none !important;
}

/* Button Styling */
.btn-primary {
    background-color: #4a42c2 !important;
    border: #4a42c2 !important;
}
</style>


                      <style>
/* Card styling */


.card-primary1:hover {
    transform: translateY(-6px);
    box-shadow: 0px 6px 14px rgba(0,0,0,0.2);
}

/* Card sections */
.card-top {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
}

.card-category {
    font-size: 14px;
    margin-bottom: 12px;
}



/* Brand color-based variations (7 cards) */
#card01 { background: navy; color:white; }  /* Main signature color */
#card02 { background: #3cb371; color:white; }  /* Soft blue */
#card03 { background: #b42f07ff; }  /* Teal green */
#card04 { background: blueviolet; }  /* Pink */
#card05 { background: gray   ; }  /* Orange */
#card06 { background: #008080; }  /* Fresh green */
#card07 { background: #1679afff; }  /* Cool gray */
#card08 { background: #9b1479ff; }  /* Cool gray */




   


                
            /* --- Your Existing CSS --- */
            td.dt-center {
                display: flex !important;
                flex-direction: row !important  ;
                justify-content: center !important;
                align-items: center !important;
            }
            table.table-bordered.dataTable th:last-child {
                border-right-width: 0;
                display: flex;
                flex-direction: row;
                align-content: center;
                justify-content: center;
                align-items: center;
            }
            table.dataTable { width: 100%; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse; }
            table.dataTable th, table.dataTable td { padding: 8px 10px; border: 1px solid #dee2e6; text-align: left; }
            table.dataTable thead th { background-color: #f8f9fa; font-weight: bold; border-bottom: 2px solid #dee2e6; cursor: pointer; }
            table.dataTable tbody tr:nth-child(even) { background-color: #f2f2f2; }
            .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 8px; }
            @media (max-width: 768px) { .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { text-align: center !important; margin-top: 10px; } }
            .dataTables_wrapper .dataTables_length select { padding-right: 25px; }
            .filter-container { display: flex; gap: 20px; margin-bottom: 1rem; flex-wrap: wrap; }
            .filter-container label { margin-bottom: 5px; display: block; font-size: 14px; color: #212529; }
            .filter-container select { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 16px; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 5'%3E%3Cpath fill='%23333' d='M0 0l4 4 4-4z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-size: 8px 5px; width: 100%; }
            .filter-container>div { width: 45%; flex-grow: 1; }
            .filter-container .show-button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; height: 40px; margin-top: 23px; }
            @media (max-width: 768px) { .filter-container { flex-direction: column; gap: 10px; } .filter-container>div { width: 100%; } .filter-container .show-button { width: 100%; margin-top: 0px; } }

            .action-button { width:150px; padding: 5px 10px; background-color: #007bff; color: white !important; border: none; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-block; font-size: 14px; }
            .action-buttons {width:150px; padding: 5px 10px; background-color: #28a745; color: white !important; border: none; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-block; font-size: 14px; }
            .action-button i, .action-buttons i { margin-right: 5px; }


            .card-spacing { margin-left: -0.75rem; margin-right: -0.75rem; }
            .card-spacing>.col-md { padding-left: 0.75rem; padding-right: 0.75rem; }
            .alert-secondary { display: none !important; }

            .card-stats .card-body .numbers p.card-category {
                margin-bottom: 5px;
                font-size: 16px;
                white-space: nowrap;
            }
            .card-stats .card-body .numbers h4.card-title {
                margin: 0;
                font-size: 20px;
                white-space: nowrap;
            }
            .card-stats a {
                text-decoration: none;
                color: white;
                display: block;
            }

            .card-dept3 { padding: 0px; }
            .card-dept3 a { text-decoration: none; color: white; }
            .card-dept3 .card-body-dept3 { padding: 12px; }
            .card-dept3 .card-top { text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.2); padding-bottom: 8px; margin-bottom: 8px; color: white; }
            .card-dept3 .card-top .row { align-items: center; }
            .card-dept3 .card-top .card-category-dept3 { margin: 0; font-size: 16px; text-align: center; white-space: nowrap; }
            .card-dept3 .card-top .card-title-dept3 { margin: 0; font-size: 18px; white-space: nowrap; }
            .card-dept3 .card-bottom { display: flex; justify-content: space-between; text-align: center; font-size: 14px; }
            .card-dept3 .card-bottom > div { width: 50%; }
            .card-dept3 .card-bottom span { display: block; }

            .dt-center { text-align: center; }
            .table-container { display: none; }
            .table-container.active { display: block; }
            .btn-dept3 { margin-right: 5px; }
            .btn-dept3.active { background-color: #0056b3; border-color: #0056b3; }
            .card-purn-green { background-color: #28a745 !important; color: #ffffff !important; border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); }
            .card-purn-green .card-body, .card-purn-green .card-body-dept3, .card-purn-green .card-title, .card-purn-green .card-category, .card-purn-green .card-title-dept3, .card-purn-green .card-category-dept3, .card-purn-green .card-bottom a { color: #ffffff !important; }
            .card-purn-green .card-bottom a:hover { color: #c9f7cf !important; text-decoration: underline; }

        </style>
    </head>

    <body>
        <div class="wrapper">
            <!-- Sidebar -->
            <?php include('include/sidebar.php'); ?>
            <!-- End Sidebar -->

            <div class="main-panel">
                <!-- Header-->
                <?php include('include/header.php'); ?>
                <!-- End Header-->

                <div class="container">
                    <div class="page-inner">
                        <!-- Card -->
                        <h3 class="fw-bold mb-3">डॅशबोर्ड</h3>
                        <div class="card-spacing">
                            
 <!-- card 1 -->

                      <div class="row d-flex " style="justify-content: center;">
                         
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad" >
                             <!-- <a href="school_report_copy.php?dateType=all"> -->
                            <div class="card card-stats  card-round" id="card01" style="cursor:auto;">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12   ">
                                                <h4 class="card-category">एकूण तपासणी</h4>
                                            </div>
                                            <div class="col-md-12">
                                                <h4 class="card-title text-white" id="total-count">
                                                    <?php
                                                    $get_school = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM school_visit");
                                                    $row_school = mysqli_fetch_assoc($get_school)['cnt'];
                                                    
                                                    $get_arogya = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
                                                    $row_arogya = mysqli_fetch_assoc($get_arogya)['cnt'];
                                                    
                                                    $get_upkendra = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
                                                    $row_upkendra = mysqli_fetch_assoc($get_upkendra)['cnt'];
                                                    
                                                    $get_anganwadi = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
                                                    $row_anganwadi = mysqli_fetch_assoc($get_anganwadi)['cnt'];
                                                    
                                                    $get_vatenary = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM veterinary_visit");
                                                    $row_vatenary = mysqli_fetch_assoc($get_vatenary)['cnt'];

                                                    $get_gp = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM gp_visit");
                                                    $row_gp = mysqli_fetch_assoc($get_gp)['cnt'];
                                                    
                                                    $total = $row_school+$row_arogya+$row_upkendra+$row_anganwadi+$row_vatenary+$row_gp;
                                                    echo $total;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <!-- </a> -->
                        </div>

                        <!-- =================================== -->

                        <!-- card 2 -->

                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                             <!-- <a href="school_report_copy.php?dateType=today"> -->
                            <div class="card card-stats  card-round" id="card02" style="cursor:auto;">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category">आजच्या तपासणी</h4>
                                            </div>
                                            <div class="col-md-12">
                                                <h4 class="card-title text-white">
                                                    <?php
                                                    $today = date('Y-m-d');
                                                    // $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%'");
                                                    // echo mysqli_num_rows($get_insp);
                                                    
                                                     $get_schoolT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM school_visit WHERE inspection_date = '$today'");
                                                    $row_schoolT = mysqli_fetch_assoc($get_schoolT)['cnt'];
                                                    
                                                    $get_arogyaT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date='$today' ");
                                                    $row_arogyaT = mysqli_fetch_assoc($get_arogyaT)['cnt'];
                                                    
                                                    $get_upkendraT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date='$today'");
                                                    $row_upkendraT = mysqli_fetch_assoc($get_upkendraT)['cnt'];
                                                    
                                                    $get_anganwadiT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection WHERE inspection_date='$today'");
                                                    $row_anganwadiT = mysqli_fetch_assoc($get_anganwadiT)['cnt'];
                                                    
                                                    $get_vatenaryT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM veterinary_visit WHERE inspection_date='$today'");
                                                    $row_vatenaryT = mysqli_fetch_assoc($get_vatenaryT)['cnt'];

                                                     $get_gpT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM gp_visit WHERE inspection_date='$today'");
                                                    $row_gpT = mysqli_fetch_assoc($get_gpT)['cnt'];
                                                    
                                                    $totalT = $row_schoolT+$row_arogyaT+$row_upkendraT+$row_anganwadiT+$row_vatenaryT+$row_gpT;
                                                    echo $totalT;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                             </a>
                        </div>
                        <!-- =================================== -->

                        <!-- card 3 -->

                       <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2PX;" id="card03">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">शालेय तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'अंगणवाडी'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'अंगणवाडी'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>आजच्या <br>
                                                    <?php echo $row_schoolT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>एकूण <br>
                                                    <?php echo $row_school ; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- =================================== -->

                        <!-- card 4 -->
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2PX;" id="card04">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">अंगणवाडीतील तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'अंगणवाडी'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'अंगणवाडी'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?dateType=today&type=अंगणवाडीतील उदिष्ट"><span>आजच्या <br>
                                                    <?php echo $row_anganwadiT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="anganwadi_report_tracking.php?dateType=all&type=अंगणवाडीतील उदिष्ट"><span>एकूण <br>
                                                    <?php echo $row_anganwadi ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--</div>-->
                        <!-- <div class="row d-flex justify-content-between">-->
                         <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2px;" id="card05">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top pt-1">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">आरोग्य केंद्रावरील तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="arogya_report_tracking.php?dateType=today&type=आरोग्य केंद्र"><span>आजच्या <br>
                                                    <?php echo $row_arogyaT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="arogya_report_tracking.php?dateType=all&type=आरोग्य केंद्र"><span>एकूण <br>
                                                    <?php echo $row_arogya ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card 4 -->
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2px;" id="card06">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">आरोग्य उपकेंद्रावरील तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="health_report_tracking.php?dateType=today&type=आरोग्य उपकेंद्रावरील उदिष्ट"><span>आजच्या <br>
                                                    <?php echo $row_upkendraT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="health_report_tracking.php?dateType=all&type=आरोग्य उपकेंद्रावरील उदिष्ट"><span>एकूण <br>
                                                    <?php  echo $row_upkendra ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         

<!-- card 4 -->
                            <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats " style="padding: 2px;" id="card07">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">पशुसंवर्धन तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="vaternary_downTrack.php?dateType=today&type=पशुसंवर्धन"><span>आजच्या <br>
                                                    <?php echo $row_vatenaryT; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="vaternary_downTrack.php?dateType=all&type=पशुसंवर्धन"><span>एकूण <br>
                                                    <?php  echo $row_vatenary ; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                           <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats " style="padding: 2px;" id="card08">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">ग्रामपंचायत तपासणी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                  <div class="card-bottom">
                                        <div>
                                            <a href="gp_downTrack.php?dateType=today&type=ग्रामपंचायत"><span>आजच्या <br>
                                                    <?php echo $row_gpT; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="gp_downTrack.php?dateType=all&type=ग्रामपंचायत"><span>एकूण <br>
                                                    <?php  echo $row_gp; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         </div>
<?php
if ($role === 'HOD') {
    exit;
}
?>



                        <?php
                        $hodDepartmentId = $_SESSION['department']; // Initialize to null
                        $hodDepartmentName = null; // Initialize department name to null
                        $deptNameStmt = mysqli_prepare($conn, "SELECT department FROM departments WHERE id = ? LIMIT 1");

                        if ($deptNameStmt) {
                            mysqli_stmt_bind_param($deptNameStmt, "s", $hodDepartmentId); // Assuming dept_id is varchar like user's department column. Change 's' to 'i' if it's an integer.
                            mysqli_stmt_execute($deptNameStmt);
                            $deptNameResult = mysqli_stmt_get_result($deptNameStmt);
                    
                            if ($deptNameRow = mysqli_fetch_assoc($deptNameResult)) {
                                $hodDepartmentName = $deptNameRow['department']; // Assign the fetched department name
                            } else {
                                // Department ID found in users table, but no matching department in departments table.
                                // Log this potential data inconsistency, but maybe allow proceeding using the ID as fallback.
                                error_log("Warning: Could not find department name for department ID: " . $hodDepartmentId . " (User ID: " . $loggedInUserId . ")");
                                // $hodDepartmentName remains null, we can handle this in the HTML title later
                            }
                            mysqli_free_result($deptNameResult);
                            mysqli_stmt_close($deptNameStmt);
                        } else {
                            // Failed to prepare the query to get the department name
                            $error_message = "Failed to prepare department name query: (" . mysqli_errno($conn) . ") " . mysqli_error($conn);
                            // Log the error, but don't necessarily die. The report might still work, just without the name.
                            error_log($error_message);
                            // $hodDepartmentName remains null
                        } 
                        ?>

                        <?php if ($department == "1" || $department == "2"): ?> 

                            <div class="row">
                        

                        
                        <?php if ($department == "1"): ?>
                            
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <div class="card-header">
                                                <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                            </div>
                                            <!-- <select>        <?php
                                                            $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka_villages ");
                                                            while ($row = mysqli_fetch_assoc($query)) {
                                                                $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                                echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                            }
                                                            ?>  
                                                            </select> -->
                                                                                    
                                            <hr style="margin :0px">
                                            <iframe style="width: 100%; height: 435px; border: none;"
                                                id="reportDept" src="pendingreportSchool.php"></iframe>
                                        </div>
                                    </div>
                                    <script>
                                        // Resize iframe dynamically
                                        function resizeIframe() {
                                            let iframe = document.getElementById('reportDept');
                                            // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                        }
                    
                                        document.getElementById('reportDept').addEventListener('load', resizeIframe);
                                    </script>
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <!--
                                        <div class="card-header">
                        <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
                    </div> -->

                                    <div class="col-sm-12 col-md-10 mt-2 my-2 m-1">
                                        <label for="Department">भौतिक सुविधा</label>
                                        <select class="form-select" id="facility" name="facility" onchange="showfacility()" required>
                                            <option selected value="">सर्व</option>

                                            <option value="q13">We Learn English (वेळ: 10:15 ते 10:45) Radio Program व सराव</option>
                                            <option value="q12"> प्रत्येक वर्गात घड्याळी अर्धा तास मूकवाचन उपक्रम चालतो का? (वेळ: 3:45 ते 4:15)</option>
                                            <option value="q14">चला शिकूया प्रयोगातून विज्ञान व आनंददायी शनिवार.</option>
                                            <option value="q15">नियमित वर्गप्रक्रियेत विज्ञान प्रयोगशाळा/विज्ञान पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q16">वर्गप्रक्रियेत भाषा, गणित, इंग्रजी व इतर साहित्य पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q17">वर्ग प्रक्रियेत स्वयं अध्ययन, पिअर लर्निंग , ग्रुप लर्निंग पद्धतीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q18">कार्यानुभव, कला, आरोग्य व शारीरिक शिक्षण हे विषय प्रत्यक्षात होतात का? ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q19">प्रत्येक विद्यार्थ्याच्या स्तरानुसार गृहपाठ देऊन तपासणे. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q20">प्रत्येक वर्गात ग्रंथालय/वाचन कोपरा उपलब्ध.</option>
                                            <option value="q22">जून 2024 पासून प्रत्येक महिन्याचे SMC बैठक इतिवृत्त उपलब्ध आहे.</option>
                                            <option value="q23">प्रत्येक शुक्रवारी प्रत्येक अंगणवाडीला एका शिक्षकाची घड्याळी 1 तास भेट होते.</option>
                                            <option value="q24">शिक्षण परिषदेतील विषयाची वर्गात प्रत्यक्ष अंमलबजावणी. ( कार्यरत शिक्षक संख्येनुसार )</option>


                                        </select>
                                    </div>

                                    </form>

                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="facilityGraph_db.php"></iframe>

                                    <!-- Card With Icon States Color -->
                                </div>
                            </div>
    <div class="col-sm-12 col-md-6 newone">
        <div class="card card-stats card-round">
            <form id="schoolchart" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                <div class="col-sm-12 col-md-10 mt-2 mb-2">
                    <label for="schooltaluka" class="form-label">तालुका निवडा:</label>
                    <select class="form-select" id="schooltaluka" name="buildingTaluka">
                        <option value="">सर्व</option>
                        <?php
                        include('include/conn.php');
                        if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
                            $result = $conn->query($query);
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = (isset($_GET['buildingTaluka']) && $_GET['buildingTaluka'] === $row['taluka']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                $result->free();
                            } else {
                                error_log("Error fetching talukas: " . $conn->error);
                                echo '<option value="">Error loading talukas</option>';
                            }
                        } else {
                            error_log("Database connection failed for taluka dropdown.");
                            echo '<option value="">Database connection failed</option>';
                        }
                        ?>
                    </select>
                </div>
            </form>
            <hr style="margin: 0px">
            <div id="loading" style="text-align: center; padding: 10px; display: none;">Loading...</div>
            <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                    id="sChartFrame"
                    src="school_chart.php?buildingTaluka=<?php echo isset($_GET['buildingTaluka']) ? urlencode($_GET['buildingTaluka']) : 'Gangakhed'; ?>"></iframe>
        </div>
    </div>

    <script>
        document.getElementById('schooltaluka').addEventListener('change', function() {
            const taluka = this.value;
            const iframe = document.getElementById('sChartFrame');
            const loading = document.getElementById('loading');
            
            // Show loading indicator
            loading.style.display = 'block';
            iframe.style.display = 'none';
            
            // Update iframe src
            iframe.src = 'school_chart.php?buildingTaluka=' + encodeURIComponent(taluka);
            
            // Handle iframe load
            iframe.onload = function() {
                loading.style.display = 'none';
                iframe.style.display = 'block';
                console.log('Iframe loaded for taluka: ' + taluka);
            };
            
            // Handle iframe errors
            iframe.onerror = function() {
                loading.style.display = 'none';
                console.error('Error loading iframe for taluka: ' + taluka);
                alert('Failed to load chart. Please check the console for errors.');
            };
        });
    </script>
                        <?php endif; ?>

                        <?php if ($department == "2"): ?>

                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreport.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>
                        
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <form id="buildingChartForm" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                                        <div class="col-sm-12 col-md-10 mt-2 mb-2">
                                            <label for="buildingTalukaSelect" class="form-label">तालुका निवडा:</label>
                                            <select class="form-select" id="buildingTalukaSelect" name="buildingTaluka">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php');
                                                if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                                                    $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
                                                    $result = $conn->query($query);

                                                    if ($result) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo '<option value="' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                                        }
                                                        $result->free(); // Free result set
                                                    } else {
                                                        error_log("Error fetching talukas for building chart dropdown: " . $conn->error);
                                                    }
                                                } else {
                                                    error_log("Database connection failed for building chart dropdown.");
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="buildingChartFrame"
                                        src="anganwadi_building_chart.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Ensure the DOM is fully loaded before running the script
                                document.addEventListener('DOMContentLoaded', function() {
                                    const talukaSelect = document.getElementById('buildingTalukaSelect');
                                    const chartFrame = document.getElementById('buildingChartFrame');
                                    const baseChartUrl = 'anganwadi_building_chart.php'; // Base URL of your chart page

                                    if (talukaSelect && chartFrame) {
                                        talukaSelect.addEventListener('change', function() {
                                            const selectedTaluka = this.value; // Get the selected taluka value
                                            let newSrc = baseChartUrl;

                                            if (selectedTaluka) {
                                                // If a specific taluka is selected, add it as a URL parameter
                                                newSrc += `?taluka=${encodeURIComponent(selectedTaluka)}`;
                                            }
                                            // Else (if "All Talukas" is selected, value is ""), use the base URL

                                            // Update the iframe's src attribute to reload it with the new parameter
                                            chartFrame.src = newSrc;
                                            console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                        });
                                    } else {
                                        console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                    }
                                });

                                document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                    let selectedTaluka = this.value;
                                    let iframe = document.getElementById('newGraphFrame');
                                    iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka);
                                });
                            </script>

                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round" style="height: 94%;"> <!-- Added height: 100% to the card -->
                                    <form id="newGraphForm" method="GET" class="row">
                                        <div class="col-sm-6 col-md-10 mt-2 my-2 m-1">
                                            <label for="newTalukaSelect">तालुका निवडा:</label>
                                            <select class="form-select" id="newTalukaSelect" name="newTalukaSelect">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php'); // Ensure correct path
                                                $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                                $result = $conn->query($query);
                                                while ($row = $result->fetch_assoc()) {
                                                    echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                                }
                                                $conn->close();
                                                ?>
                                            </select>
                                        </div>
                                    </form>

                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="newGraphFrame" src="no.php"></iframe>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <form id="childrenchart" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                                        <div class="col-sm-12 col-md-10 mt-2 mb-2">
                                            <label for="childrentaluka" class="form-label">तालुका निवडा:</label>
                                            <select class="form-select" id="childrentaluka" name="buildingTaluka">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php');
                                                if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                                                    $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
                                                    $result = $conn->query($query);

                                                    if ($result) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo '<option value="' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                                        }
                                                        $result->free(); // Free result set
                                                    } else {
                                                        error_log("Error fetching talukas for building chart dropdown: " . $conn->error);
                                                    }
                                                } else {
                                                    error_log("Database connection failed for building chart dropdown.");
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="ChartFrame"
                                        src="graph_yash.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Ensure the DOM is fully loaded before running the script
                                document.addEventListener('DOMContentLoaded', function() {
                                    const talukaSelect = document.getElementById('childrentaluka');
                                    const chartFrame = document.getElementById('ChartFrame');
                                    const baseChartUrl = 'graph_yash.php'; // Base URL of your chart page

                                    if (talukaSelect && chartFrame) {
                                        talukaSelect.addEventListener('change', function() {
                                            const selectedTaluka = this.value; // Get the selected taluka value
                                            let newSrc = baseChartUrl;

                                            if (selectedTaluka) {
                                                // If a specific taluka is selected, add it as a URL parameter
                                                newSrc += `?taluka=${encodeURIComponent(selectedTaluka)}`;
                                            }
                                            // Else (if "All Talukas" is selected, value is ""), use the base URL

                                            // Update the iframe's src attribute to reload it with the new parameter
                                            chartFrame.src = newSrc;
                                            console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                        });
                                    } else {
                                        console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                    }
                                });

                                document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                    let selectedTaluka = this.value;
                                    let iframe = document.getElementById('newGraphFrame');
                                    iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka);
                                });
                            </script>
                        <?php endif; ?>



                        </div>
                    </div> <!-- End row -->
                    <?php
// STOP dashboard here for HOD
if ($role === 'HOD') {
    include('include/scripts.php'); // load JS
    exit; // ⛔ stop everything below (charts, graphs, iframes)
}
?>

                            <?php endif; ?>             

                            <?php if ($department == "3"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportArogya.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – औषध वाटप कक्ष  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="aushadh_graph.php"
                                                data-src="aushadh_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – प्रसूती कक्ष होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="rooms_graph.php"
                                                data-src="rooms_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – सवसाधारण मािहती होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeGeneralGraph" src="general_information_graph.php"
                                                data-src="general_information_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeArogyaGraph" src="monthly_heath_graph.php"
                                                data-src="monthly_heath_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – इतर होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" data-src="other_graph.php" src="other_graph.php"></iframe>
                                        </div>
                                    </div> -->



                                    <!-- //Subcenter Graphs -->
    <!-- 
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="parisar_graph.php"
                                                data-src="parisar_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upseva_graph.php"
                                                data-src="upseva_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">अंतर्गत व बाह्य स्वच्छता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="bahsaw_graph.php"
                                                data-src="bahsaw_graph.php"></iframe>
                                        </div>
                                    </div>
    -->
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="vyavsta_graph.php"
                                                data-src="vyavsta_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">रुग्ण तपासणी कक्ष – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="rugna_graph.php"
                                                data-src="rugna_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">मनुष्यबळ उपलब्धता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="manforce_graph.php"
                                                data-src="manforce_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">औषधी व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upaushadh_graph.php"
                                                data-src="upaushadh_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="sathrog_graph.php"
                                                data-src="sathrog_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="uprecord_graph.php"
                                                data-src="uprecord_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>

                                <?php if ($department == "4"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportGrampanchayat.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आधिक व्यवहारात नंदशवनास आलेली नियमबाह्यता	-  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                                                              <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="GramfacilityGraph_db.php"></iframe>

                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">ग्रामपंचायतीने खरेदीसाठी मान्यता ठरली आहे काय - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="q2_graph.php"
                                                data-src="q2_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">खरेदी करण्यासाठी नियमाप्रमाणे दरपत्रके मागवली होती - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeGeneralGraph" src="q2_graph_db.php"
                                                data-src="q2_graph_db.php"></iframe>
                                        </div>
                                    </div>


                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeArogyaGraph" src="monthly_heath_graph.php"
                                                data-src="monthly_heath_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – इतर होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" data-src="other_graph.php" src="other_graph.php"></iframe>
                                        </div>
                                    </div> -->



                                    <!-- //Subcenter Graphs -->
    <!-- 
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="parisar_graph.php"
                                                data-src="parisar_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upseva_graph.php"
                                                data-src="upseva_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">अंतर्गत व बाह्य स्वच्छता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="bahsaw_graph.php"
                                                data-src="bahsaw_graph.php"></iframe>
                                        </div>
                                    </div>
    -->
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">खरेदी केलेल्या साठहत्याच्या नमुना ९, १५ व १६ मधील नोंदी घेण्यात आले आहेत काय – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="q4_graph.php"
                                                data-src="vyavsta_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">रुग्ण तपासणी कक्ष – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="rugna_graph.php"
                                                data-src="rugna_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">मनुष्यबळ उपलब्धता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="manforce_graph.php"
                                                data-src="manforce_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">औषधी व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upaushadh_graph.php"
                                                data-src="upaushadh_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="sathrog_graph.php"
                                                data-src="sathrog_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="uprecord_graph.php"
                                                data-src="uprecord_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>


                                  <?php if ($department == "5"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportPashu.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">विल्हेवाट नोंदवही ठेवण्यात आलेली आहे का -  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                                                              <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="g1_pashu.php"></iframe>

                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">पशुवैद्यकीय बाह्यरुग्ण नोंदवही अद्यावत आहे - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="g2_pashu.php"
                                                data-src="g1_pashu.php"></iframe>
                                        </div>
                                    </div>


                                 

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>
                    </div>
                    </div>

                </div>
                </div> 
            </div> 
            
        </div> 
            
    
        <!-- Core JS Files -->
        <?php 
        
        include('include/scripts.php'); ?>
        
        
        
        <?php include('include/scripts.php'); ?>


        
        
        
        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
        <!-- End Core JS Files -->

        <script>
            // Your existing Javascript for DataTables initialization and Dept 3 table switching remains the same.
            // It doesn't need changes for the card count logic update.

            function initializeDataTable(tableId) {
                $.fn.dataTable.ext.errMode = 'none';
                $('#' + tableId).on('error.dt', function(e, settings, techNote, message) {
                    console.warn('DataTables Error:', message);
                });

                if ($.fn.DataTable.isDataTable('#' + tableId)) {
                    $('#' + tableId).DataTable().destroy();
                }

                $('#' + tableId).DataTable({
                    responsive: true,
                    language: {
                        search: "शोधा:",
                        lengthMenu: "प्रति पृष्ठ _MENU_ नोंदी दर्शवा",
                        info: "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे",
                        infoEmpty: "कोणत्याही नोंदी उपलब्ध नाहीत",
                        infoFiltered: "(एकूण _MAX_ नोंदींमधून फिल्टर केले)",
                        paginate: {
                            first: "पहिले",
                            last: "शेवटचे",
                            next: "पुढील",
                            previous: "मागील"
                        },
                        zeroRecords: "कोणत्याही जुळणाऱ्या नोंदी आढळल्या नाहीत"
                    },
                    autoWidth: false,
                    columnDefs: [
                    { targets: [-1], orderable: false, searchable: false }
                    ]
                });
                setTimeout(function() {
                    if ($.fn.DataTable.isDataTable('#' + tableId)) {
                        $('#' + tableId).DataTable().columns.adjust().responsive.recalc();
                    }
                }, 50);
            }

            function showTable(type) {
                const arogyaContainer = document.getElementById('arogyaTableContainer');
                const upakendraContainer = document.getElementById('upakendraTableContainer');
                const btnArogya = document.getElementById('btnShowArogya');
                const btnUpakendra = document.getElementById('btnShowUpakendra');

                // Ensure elements exist before manipulating them
                if (!arogyaContainer || !upakendraContainer || !btnArogya || !btnUpakendra) {
                    console.error("Table container or button elements not found for Dept 3 switching.");
                    return;
                }

                if (type === 'arogya') {
                    arogyaContainer.classList.add('active');
                    upakendraContainer.classList.remove('active');
                    btnArogya.classList.add('active', 'btn-primary');
                    btnArogya.classList.remove('btn-secondary');
                    btnUpakendra.classList.remove('active', 'btn-primary');
                    btnUpakendra.classList.add('btn-secondary');

                    initializeDataTable('arogyaTable');
                } else if (type === 'upakendra') {
                    arogyaContainer.classList.remove('active');
                    upakendraContainer.classList.add('active');
                    btnArogya.classList.remove('active', 'btn-primary');
                    btnArogya.classList.add('btn-secondary');
                    btnUpakendra.classList.add('active', 'btn-primary');
                    btnUpakendra.classList.remove('btn-secondary');

                    initializeDataTable('upakendraTable');
                }
            }

            $(document).ready(function() {
                var currentDepartment = <?php echo json_encode($department); ?>; // Pass PHP dept to JS

                // Initialize the default visible table on page load
                if (currentDepartment == "1" || currentDepartment == "2") {
                    // If you add a table below the cards for Dept 1/2 later, initialize it here.
                    // e.g., initializeDataTable('dataTableToday');
                } else if (currentDepartment == "3") {
                    // Initialize the initially active table (Arogya) for Dept 3
                    // Make sure 'arogyaTable' ID exists in your HTML if you add tables below
                    if ($('#arogyaTable').length) {
                        initializeDataTable('arogyaTable');
                    }
                    // The 'upakendraTable' will be initialized when its button is clicked via showTable()
                }

                // Tooltip initialization (using Bootstrap 5 method)
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]:not([data-bs-toggle="tooltip"])'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    if (!tooltipTriggerEl.hasAttribute('data-bs-toggle')) {
                        tooltipTriggerEl.setAttribute('data-bs-toggle', 'tooltip');
                    }
                    return new bootstrap.Tooltip(tooltipTriggerEl, {
                        placement: 'top',
                        trigger: 'hover focus'
                    });
                });
            });
        </script>


                    <!--   Core JS Files   -->
                    <?php include('include/scripts.php'); ?>
                    <!--  End Core JS Files   -->

                    <script>
                        $(document).ready(function() {
                            $("#basic-datatables").DataTable({});

                            $("#multi-filter-select").DataTable({
                                pageLength: 5,
                                initComplete: function() {
                                    this.api()
                                        .columns()
                                        .every(function() {
                                            var column = this;
                                            var select = $(
                                                    '<select class="form-select"><option value=""></option></select>'
                                                )
                                                .appendTo($(column.footer()).empty())
                                                .on("change", function() {
                                                    var val = $.fn.dataTable.util.escapeRegex($(this)
                                                        .val());

                                                    column
                                                        .search(val ? "^" + val + "$" : "", true, false)
                                                        .draw();
                                                });

                                            column
                                                .data()
                                                .unique()
                                                .sort()
                                                .each(function(d, j) {
                                                    select.append(
                                                        '<option value="' + d + '">' + d +
                                                        "</option>"
                                                    );
                                                });
                                        });
                                },
                            });

                            // Add Row
                            $("#add-row").DataTable({
                                pageLength: 5,
                            });

                            var action =
                                '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

                            $("#addRowButton").click(function() {
                                $("#add-row")
                                    .dataTable()
                                    .fnAddData([
                                        $("#addName").val(),
                                        $("#addPosition").val(),
                                        $("#addOffice").val(),
                                        action,
                                    ]);
                                $("#addRowModal").modal("hide");
                            });
                        });
                    </script>
                    <!-- Include jQuery for AJAX -->
                    <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->

                    <script>
                        $(document).ready(function() {
                            $("#basic-datatables").DataTable();
                        });
                    </script>


                    <script>
                        function showfacility() {
                            // Get the selected date value from the dropdown
                            var facility = $("#facility").val();

                            $("#showpie").attr("src", "facilityGraph_db.php?facility=" + facility);

                        }
                    </script>

                    <script>
                        function changeSRC() {
                            var department = document.getElementById("Department").value;
                            var graphFrame = document.getElementById("graphFrame");
                            graphFrame.src = "graaph.php?department=" + department;
                        }
                        changeSRC();
                        //    src="graaph.php?department=<?php echo urlencode($selectedDepartment); ?>"
                    </script>
                    <script>
                        function changeExp() {
                            var department = document.getElementById("DepartmentExp").value;
                            var graphFrame = document.getElementById("graphFrameExp");
                            graphFrame.src = "graph_expenditure.php?department=" + department;
                        }
                        changeExp();
                        //    src="graaph.php?department=<?php echo urlencode($selectedDepartment); ?>"
                    </script>
                    <script>
                        function changeSRCDept() {
                            var taluka = document.getElementById("taluka").value;
                            var graphFrame = document.getElementById("graphFrameDept");
                            graphFrame.src = "graphv1.php?taluka=" + taluka;
                        }
                        changeSRCDept();
                    </script>
                    <script>
                        function changeExpenditure() {
                            var DepartmentExpenditure = document.getElementById("DepartmentExpenditure").value;
                            var graphFrame = document.getElementById("graphFrameExpenditure");
                            graphFrame.src = "graphExpenditure_taluka.php?department=" + DepartmentExpenditure;
                        }
                        changeExpenditure();
                    </script>
                    <script>
                        function changeSRCDeptExp() {
                            var taluka = document.getElementById("expeTaluka").value;
                            var graphFrame = document.getElementById("expenditureDept");
                            graphFrame.src = "graphExpenditure_Dept.php?taluka=" + taluka;
                        }
                        changeSRCDeptExp();
                    </script>

                    <!-- CSS links -->
                    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
                    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
                    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">

                    <!-- JavaScript links -->
                    <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->
                    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
                    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
                    <script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
                    <script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
                    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
                    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>

                    <script>
                        $(document).ready(function() {
                            new DataTable('#example', {
                                // dom: 'Bfrtip',
                                buttons: ['colvis']
                            });
                        });
                    </script>
    </body>
    </html>