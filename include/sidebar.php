<?php
// session_start(); 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}  // Check if the user is logged in (i.e., 'username' session variable is set) 
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // If not logged in, redirect to login page    
    echo "<script>window.location='login.php';</script>"; // Replace 'login.php' with your actual login page     
    exit(); // Ensure no further code is executed 
} else {     // If logged in, you can proceed with the content 
}
include('conn.php');
include('sweatAlert.php');
$pageName = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>
<style>
    .dropdown-toggle::after {
        display: none;
    }

    .dropdown-item {
        font-size: 16px;
        height: 45px;
        display: flex;
        align-items: center;
    }

    #desk-view {
        display: block;
    }

    .sidebar-logo {
        display: block;
    }

    #mob-view {
        display: none;
    }

    @media only screen and (max-width: 600px) {
        #desk-view {
            display: none;
        }

        #mob-view {
            display: block;
        }

        .sidebar-logo {
            display: none;
        }

    }

    @media screen and (max-width: 991.5px) {
        .logo-header .logo {
            position: absolute;
            left: 22%;
            transform: translateX(-50%);
        }

        .h4k {
            left: 49% !important;
        }
    }
</style>
<div class="sidebar sidebar-style-2" data-background-color="purple2">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="white">
            <a href="#" class="logo mt-3">
                <img src="img/zp-latur.png" alt="navbar brand" class="navbar-brand" height="20" style="width: 70px;     height: 66px;" />
            </a>
            <h4 class="m-2 logo h4k" style="font-weight :bold;text-align: center; margin-top:2rem !important;">जिल्हा परिषद, लातूर</h4>
            <div class="nav-toggle btn-toggle toggle-sidebar sidenav-toggler" style="cursor: pointer">
                <!--               <button class="btn btn-toggle toggle-sidebar">                 <i class="gg-menu-right"></i>               </button>               <button class="btn btn-toggle sidenav-toggler">                 <i class="gg-menu-left"></i>               </button> -->
            </div>
            <div id="mob-view">
                <div style="position: fixed;right: 0;top: 0;display: flex;">
                    <?php
                    if ($_SESSION['designation'] == "Member") {
                    ?>
                    <?php
                    } else {
                    ?>
                        <!--                    <a href="qrCodeScanner.php?check_sports=">                              <div class="avatar-sm">                               <img                                 src="img/scan_icon.png" class="avatar-img"                               />                             </div>                                                        </a> --> <?php } ?>
                    <a class="dropdown-toggle profile-pic px-2" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm">
                            <img src="assets/img/profile1.jpg" alt="..." class="avatar-img rounded-circle" />
                        </div>
                        <span class="profile-username">
                            <span class="op-7">Hi,</span>
                            <span class="fw-bold"><?php echo $_SESSION['name']; ?></span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <div class="dropdown-user-scroll scrollbar-outer">
                            <li>
                                <div class="user-box">
                                    <div class="avatar-lg">
                                        <img src="assets/img/profile1.jpg" alt="image profile" class="avatar-img rounded" />
                                    </div>
                                    <div class="u-text">
                                        <h4><?php echo $_SESSION['name']; ?></h4>
                                        <p class="text-muted"></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" onclick="logoutFun1('logout.php')">Logout</a>
                            </li>
                        </div>
                    </ul> <!--                </li>-->
                </div>
            </div>
        </div>
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <?php if ($_SESSION['system_role'] == "Admin") {                     ?>
                    <li class="nav-item  <?php if ($pageName == "adminDashboard.php") {
                                                echo "active";
                                            } ?>">
                        <a href="adminDashboard.php" class="collapsed" aria-expanded="false">
                            <i class="fas fa-home"></i>
                            <p>डॅशबोर्ड</p> <!--                  <span class="caret icon-arrow-right"></span>-->
                        </a>
                    </li>
                    <li class="nav-item <?php if ($pageName == "appoinment_anganwadi.php") {
                                            echo "active";
                                        } ?>"> <a href="appoinment_anganwadi.php"> <i class="fas fa-school"></i>
                            <p>अंगणवाडी भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "anganwadi_report.php") {
                                            echo "active";
                                        } ?>"> <a href="anganwadi_report.php"> <i class="fas fa-child"></i>
                            <p>अंगणवाडी भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--<li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                                                echo "active";
                                                            } ?>">                 <a  href="arogya_upakendra_report.php">                    <i class="fas fa-address-card"></i>                   <p>आरोग्य विभाग - ग्राफ्स                   </p> <!-                  <span class="caret"></span>                 </a>                               </li> --> <!-- Added new Aarogya and upakendra vibhag -->
                    <li class="nav-item <?php if ($pageName == "arogyaform.php") {
                                            echo "active";
                                        } ?>"> <a href="arogyaform.php"> <i class="fas fa-plus"></i>
                            <p>आरोग्य केंद्र भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogyaform_report.php") {
                                            echo "active";
                                        } ?>"> <a href="arogyaform_report.php"> <i class="fas fa-user-md"></i>
                            <p>आरोग्य केंद्र भेटीचा अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_form.php") {
                                            echo "active";
                                        } ?>"> <a href="arogya_upakendra_form.php"> <i class="fas fa-clipboard-list"></i>
                            <p>उपकेंद्र भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                            echo "active";
                                        } ?>"> <a href="arogya_upakendra_report.php"> <i class="fas fa-tasks"></i>
                            <p>उपकेंद्र भेटीचा अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding SchoolMeet from and School report -->
                    <li class="nav-item <?php if ($pageName == "schoolMeetForm.php") {
                                            echo "active";
                                        } ?>"> <a href="schoolMeetForm.php"> <i class="fas fa-address-card"></i>
                            <p>शालेय भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "school_report.php") {
                                            echo "active";
                                        } ?>"> <a href="school_report.php"> <i class="fas fa-compass"></i>
                            <p>शालेय भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding Pashusavardhan -->
                    <li class="nav-item <?php if ($pageName == "animalhusbandryform.php") {
                                            echo "active";
                                        } ?>"> <a href="animalhusbandryform.php"> <i class="fas fa-address-card"></i>
                            <p>पशुसंवर्धन भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "vaternary_Detailreport.php") {
                                            echo "active";
                                        } ?>"> <a href="vaternary_Detailreport.php"> <i class="fas fa-compass"></i>
                            <p>पशुसंवर्धन भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- ग्रामपंचायत adding  -->
                    <li class="nav-item <?php if ($pageName == "gramPanchayat_Master.php") {
                                            echo "active";
                                        } ?>"> <a href="gramPanchayat_Master.php"> <i class="fas fa-address-card"></i>
                            <p>ग्रामपंचायत भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "grampanchayat_Detailreport.php") {
                                            echo "active";
                                        } ?>"> <a href="grampanchayat_Detailreport.php"> <i class="fas fa-home"></i>
                            <p>ग्रामपंचायत भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  -->
                    <li class="nav-item <?php if ($pageName == "inspectionofficer_report.php") {
                                            echo "active";
                                        } ?>"> <a href="inspectionofficer_report.php"> <i class="fas fa-pen-square"></i>
                            <p>अधिकारी निहाय भेटीची माहिती </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "taluka_wise_report.php") {
                                            echo "active";
                                        } ?>"> <a href="taluka_wise_report.php"> <i class="far fa-newspaper"></i>
                            <p>तालुका निहाय भेटीची माहिती </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "create_user.php") {
                                            echo "active";
                                        } ?>"> <a href="create_user.php"> <i class="fas fa-tasks"></i>
                            <p>कर्मचारी तयार करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <?php } elseif ($_SESSION['system_role'] == "inspection_officer") { 
                            
                                                ?>
       <li class="nav-item <?php echo ($pageName == "EmpDashboard.php") ? "active" : ""; ?>">
    <a href="EmpDashboard.php">
        <i class="fas fa-home"></i>
        <p>डॅशबोर्ड</p>
    </a>
</li>

 
                         <li class="nav-item <?php if ($pageName == "appoinment_anganwadi.php") {
                             echo "active";
                                  } ?>"> <a href="appoinment_anganwadi.php"> <i class="fas fa-school"></i>
                            <p>अंगणवाडी भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "anganwadi_report.php") {
                                            echo "active";
                                        } ?>"> <a href="anganwadi_report.php"> <i class="fas fa-child"></i>
                            <p>अंगणवाडी भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--<li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                                                echo "active";
                                                            } ?>"> <!--                <a  href="arogya_upakendra_report.php">--> <!--                   <i class="fas fa-address-card"></i>--> <!--                  <p>आरोग्य विभाग - ग्राफ्स--> <!--                  </p>--> <!--<!-                  <span class="caret"></span>--> <!--                </a>--> <!--              </li> --> <!-- Added new Aarogya and upakendra vibhag -->
                    <li class="nav-item <?php if ($pageName == "arogyaform.php") {
                                            echo "active";
                                        } ?>"> <a href="arogyaform.php"> <i class="fas fa-plus"></i>
                            <p>आरोग्य केंद्र भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogyaform_report.php") {
                                            echo "active";
                                        } ?>"> <a href="arogyaform_report.php"> <i class="fas fa-user-md"></i>
                            <p>आरोग्य केंद्र भेटीचा अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_form.php") {
                                            echo "active";
                                        } ?>"> <a href="arogya_upakendra_form.php"> <i class="fas fa-clipboard-list"></i>
                            <p>उपकेंद्र भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                            echo "active";
                                        } ?>"> <a href="arogya_upakendra_report.php"> <i class="fas fa-tasks"></i>
                            <p>उपकेंद्र भेटीचा अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding SchoolMeet from and School report -->
                    <li class="nav-item <?php if ($pageName == "schoolMeetForm.php") {
                                            echo "active";
                                        } ?>"> <a href="schoolMeetForm.php"> <i class="fas fa-address-card"></i>
                            <p>शालेय भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "school_report.php") {
                                            echo "active";
                                        } ?>"> <a href="school_report.php"> <i class="fas fa-compass"></i>
                            <p>शालेय भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding Pashusavardhan -->
                    <li class="nav-item <?php if ($pageName == "animalhusbandryform.php") {
                                            echo "active";
                                        } ?>"> <a href="animalhusbandryform.php"> <i class="fas fa-address-card"></i>
                            <p>पशुसंवर्धन भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "vaternary_Detailreport.php") {
                                            echo "active";
                                        } ?>"> <a href="vaternary_Detailreport.php"> <i class="fas fa-compass"></i>
                            <p>पशुसंवर्धन भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- ग्रामपंचायत adding  -->
                    <li class="nav-item <?php if ($pageName == "gramPanchayat_Master.php") {
                                            echo "active";
                                        } ?>"> <a href="gramPanchayat_Master.php"> <i class="fas fa-address-card"></i>
                            <p>ग्रामपंचायत भेटीची नोंद करा </p> <!--<span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "grampanchayat_Detailreport.php") {
                                            echo "active";
                                        } ?>"> <a href="grampanchayat_Detailreport.php"> <i class="fas fa-home"></i>
                            <p>ग्रामपंचायत भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <?php               } elseif ($_SESSION['system_role'] == "hod") {                 ?> <li class="nav-item  <?php if ($pageName == "hodDashboard.php") {
                                                                                                                                                        echo "active";
                                                                                                                                                    } ?>"> <a href="hodDashboard.php" class="collapsed" aria-expanded="false"> <i class="fas fa-home"></i>
                            <p>डॅशबोर्ड</p> <!--                  <span class="caret icon-arrow-right"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "create_user.php") {
                                                    echo "active";
                                                } ?>"> <a href="create_user.php"> <i class="fas fa-tasks"></i>
                            <p>कर्मचारी तयार करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "appoinment_anganwadi.php") {
                                                    echo "active";
                                                } ?>"> <a href="appoinment_anganwadi.php"> <i class="fas fa-school"></i>
                            <p>अंगणवाडी भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "anganwadi_report.php") {
                                                    echo "active";
                                                } ?>"> <a href="anganwadi_report.php"> <i class="fas fa-child"></i>
                            <p>अंगणवाडी भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--<li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                                                echo "active";
                                                            } ?>">                 <a  href="arogya_upakendra_report.php">                    <i class="fas fa-address-card"></i>                   <p>आरोग्य विभाग - ग्राफ्स                   </p> <!-                  <span class="caret"></span>                 </a>                               </li> --> <!-- Added new Aarogya and upakendra vibhag -->
                    <li class="nav-item <?php if ($pageName == "arogyaform.php") {
                                                    echo "active";
                                                } ?>"> <a href="arogyaform.php"> <i class="fas fa-plus"></i>
                            <p>आरोग्य केंद्र भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogyaform_report.php") {
                                                    echo "active";
                                                } ?>"> <a href="arogyaform_report.php"> <i class="fas fa-user-md"></i>
                            <p>आरोग्य केंद्र भेटीचा अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_form.php") {
                                                    echo "active";
                                                } ?>"> <a href="arogya_upakendra_form.php"> <i class="fas fa-clipboard-list"></i>
                            <p>उपकेंद्र भेटीची नोंद करा </p> <!--               <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "arogya_upakendra_report.php") {
                                                    echo "active";
                                                } ?>"> <a href="arogya_upakendra_report.php"> <i class="fas fa-tasks"></i>
                            <p>उपकेंद्र भेटीचा अहवाल </p> <!--               <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding SchoolMeet from and School report -->
                    <li class="nav-item <?php if ($pageName == "schoolMeetForm.php") {
                                                    echo "active";
                                                } ?>"> <a href="schoolMeetForm.php"> <i class="fas fa-address-card"></i>
                            <p>शालेय भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "school_report.php") {
                                                    echo "active";
                                                } ?>"> <a href="school_report.php"> <i class="fas fa-compass"></i>
                            <p>शालेय भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- Adding Pashusavardhan -->
                    <li class="nav-item <?php if ($pageName == "animalhusbandryform.php") {
                                                    echo "active";
                                                } ?>"> <a href="animalhusbandryform.php"> <i class="fas fa-address-card"></i>
                            <p>पशुसंवर्धन भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "vaternary_Detailreport.php") {
                                                    echo "active";
                                                } ?>"> <a href="vaternary_Detailreport.php"> <i class="fas fa-compass"></i>
                            <p>पशुसंवर्धन भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <!-- ग्रामपंचायत adding  -->
                    <li class="nav-item <?php if ($pageName == "gramPanchayat_Master.php") {
                                                    echo "active";
                                                } ?>"> <a href="gramPanchayat_Master.php"> <i class="fas fa-address-card"></i>
                            <p>ग्रामपंचायत भेटीची नोंद करा </p> <!--                  <span class="caret"></span>-->
                        </a> </li>
                    <li class="nav-item <?php if ($pageName == "grampanchayat_Detailreport.php") {
                                                    echo "active";
                                                } ?>"> <a href="grampanchayat_Detailreport.php"> <i class="fas fa-home"></i>
                            <p>ग्रामपंचायत भेटीची अहवाल </p> <!--                  <span class="caret"></span>-->
                        </a> </li> <!--  --> <?php                   }                 ?> <li class="nav-item <?php if ($pageName == "change_password.php") {
                                                                                                                    echo "active";
                                                                                                                } ?>"> <a href="change_password.php"> <i class="fas fa-key"></i>
                        <p>पासवर्ड बदला</p>
                    </a> </li>
                <li class="nav-item"> <a href="#" onclick="logoutFun1('logout.php')"> <i class="fas fa-power-off"></i>
                        <p>लॉग आउट</p> <!--                  <span class="badge badge-secondary">1</span>-->
                    </a> </li>
            </ul>
        </div>
    </div>
</div> <!-- End Sidebar --> <!--  Core JS Files   -->
<script src="assets/js/core/jquery-3.7.1.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="assets/js/plugin/chart.js/chart.min.js"></script>
<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>
<script src="assets/js/plugin/chart-circle/circles.min.js"></script>
<script src="assets/js/plugin/datatables/datatables.min.js"></script>
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
<script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
<script src="assets/js/plugin/jsvectormap/world.js"></script>
<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>
<script src="assets/js/setting-demo.js"></script>
<script src="assets/js/demo.js"></script>