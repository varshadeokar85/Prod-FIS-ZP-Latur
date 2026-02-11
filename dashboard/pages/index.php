<!DOCTYPE html>
<html lang="en">
<?php
include ('../include/conn.php');
session_start();

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM grievances");
$row = mysqli_fetch_assoc($result);
$totalGrievances = $row['total'];

$pendingResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM grievances WHERE status='Pending'");
$pendingRow = mysqli_fetch_assoc($pendingResult);
$totalPending = $pendingRow['total'];

$completedResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM grievances WHERE status='Completed'");
$completedRow = mysqli_fetch_assoc($completedResult);
$totalCompleted = $completedRow['total'];

$ForwardedResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM grievances WHERE status='Forwarded'");
$ForwardedRow = mysqli_fetch_assoc($ForwardedResult);
$totalForwarded = $ForwardedRow['total'];
?>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <title>
    Zilla Parishad Latur WahtsApp Dashbord
  </title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Fonts and icons -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <!-- DataTables FixedHeader CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <!-- DataTables FixedHeader JS -->
  <script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>

  <!-- DataTables Buttons CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

  <!-- DataTables Buttons JS -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

  <!-- JSZip (Excel ke liye) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

  <!-- pdfmake (PDF export ke liye) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

  <!-- HTML5 export -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

  <!-- Print button -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    body{ font-family: 'Poppins', sans-serif; }
    h1{ padding: 0 0 30px; }
    .panel{
        border-radius: 0;
        border: none;
    }
    .panel .panel-heading{
        background: #00324a;
        padding: 20px 40px;
        border-radius: 0;
        margin: 0 0;
    }
    .panel .panel-heading .title{
        color: #fff;
        font-size: 28px;
        font-weight: 400;
        text-transform: capitalize;
        margin: 0;
    }
    .panel .panel-heading .title span{ font-weight: 600; }
    .panel .panel-heading .radio-inline{
        color: #fff;
        padding: 6px 12px 6px 30px;
        margin: 0 -3px;
        border-radius: 0;
    }
    .panel .panel-heading .radio-inline:first-of-type{ border-radius: 5px 0 0 5px; }
    .panel .panel-heading .radio-inline:last-of-type{ border-radius: 0 5px 5px 0; }
    .panel .panel-body .table{ margin: 0; }
    .panel .panel-body .table tr td{ border-color: #e7e7e7; }
    .panel .panel-body .table thead tr.active th{
        background-color: transparent;
        font-size: 17px;
        font-weight: 600;
        padding: 12px;
        border-top: 1px solid #e7e7e7;
        border-bottom-color: #e7e7e7;
    }
    .panel .panel-body .table tbody tr:hover{ background-color: rgba(0,0,0,0.03); }
    .panel .panel-body .table tbody tr td{
        color: #555;
        font-size: 16px;
        padding: 12px 12px;
        vertical-align: middle;
    }
    .panel .panel-body .table tbody .btn{
        color: #fff;
        background: #37BC9B;
        font-size: 13px;
        padding: 5px 8px;
        border: none;
        border-radius: 2px;
        transition: all 0.3s ease;
    }
    .panel .panel-body .table tbody .btn:hover{ background: #2e9c81; }
    .panel .panel-footer{
        color: #999;
        background-color: transparent;
        padding: 15px;
        border: none;
        border-top: 1px solid #e7e7e7;
    }
    .panel .panel-footer .col{ line-height: 35px; }
    .pagination{ margin: 0; }
    .pagination li a{
        color: #00324a;
        font-size: 15px;
        font-weight: 600;
        text-align: center;
        line-height: 33px;
        height: 35px;
        width: 35px;
        padding: 0;
        display: block;
        transition: all 0.3s ease 0s;
    }
    .pagination li a:hover,
    .pagination li a:focus,
    .pagination li.active a{
        color: #fff;
        background-color: #00324a;
        border-color: #00324a;
    }
    @media only screen and (max-width:767px){
        .panel .panel-heading{ padding: 20px; }
        .panel .panel-heading .title{
            margin: 0 0 10px;
            text-align: center;
        }
        .inline-form{ text-align: center; }
    }

    /* Card CSS */
    @import url('https://fonts.googleapis.com/css2?family=Signika+Negative:wght@300..700&display=swap');
    h1 { padding: 0 0 30px;}
    :root{ 
        --white: #fff;
        --color1: #37AD4B;
        --color2: #03840B;
    }
    .counter{
        color: var(--color2);
        background: linear-gradient(130deg,var(--color1),var(--color2));
        font-family: "Signika Negative", sans-serif;
        text-align: center;
        width: 210px;
        height: 210px;
        border-radius: 30px 30px;
        padding: 46px 10px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
        margin-top: 20px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .counter:hover{
        transform: scale(1.05);
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
    .counter.active{
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
        transform: scale(1.05);
    }
    .counter:before,
    .counter:after{
        content: "";
        background: var(--white);
        width: calc(100% - 35px);
        height: calc(100% - 35px);
        border-radius: 15px 15px;
        transform: translateX(-50%) translateY(-50%);
        position: absolute;
        top: 50%;
        left: 50%;
        box-shadow: 0 0 10px rgba(0,0,0,0.5);
        z-index: -1;
    }
    .counter:after{
        background: #fff;
        width: calc(100% - 100px);
        height: 100%;
        border-radius: 0; 
        box-shadow: none;
        z-index: -2;
    }
    .counter .counter-icon{
        font-size: 30px;
        line-height: 30px;
        margin: 0 0 15px;
    }
    .counter .counter-icon i {line-height: inherit;}
    .counter h3{
        font-size: 18px;
        font-weight: 600;
        text-transform: capitalize;
        margin: 0 0 10px;
    }
    .counter .counter-value{
        font-size: 33px;
        font-weight: 600;
        line-height: 33px;
        display: block;
    }
    .counter.yellow{ 
        --color1: #FF9F01; 
        --color2: #E18700;
    }
    .counter.orange{ 
        --color1: #FD6403;
        --color2: #E12E02;
    }
    .counter.blue{ 
        --color1: #28ABE2;
        --color2: #0886C4;
    }
    @media screen and (max-width:990px){
        .counter{ margin-bottom: 40px; }
    }

    .dt-buttons .btn {
        width: 80px !important;
        height: 34px !important;
        margin-top: 13px !important;
        margin-right: 8px !important;
    }

    /* Ensure table body scrolls while header/footer remain fixed */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scrollBody {
        max-height: 400px; /* Adjust height as needed */
        overflow-y: auto;
    }
    .dataTables_scrollHead, .dataTables_scrollFoot {
        position: sticky;
        z-index: 10;
    }
   
  </style>
  <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
</head>

<body class="g-sidenav-show bg-gray-100">
  <?php include ('../include/sidebar.php');?>
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <!-- Navbar -->
    <?php include ('../include/nav.php');?>
    <!-- End Navbar -->
    <div class="container-fluid py-2">
      <div class="row">
        <div class="container">
          <div class="row">
            <div class="col-md-3 col-sm-6">
              <div class="counter" data-status="All">
                <div class="counter-icon">
                  <span><i class="fa fa-globe"></i></span>
                </div>
                <h3>Total Grievances</h3>
                <span class="counter-value"><?php echo $totalGrievances; ?></span>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="counter yellow" data-status="Pending">
                <div class="counter-icon">
                  <span><i class="fa fa-rocket"></i></span>
                </div>
                <h3>Pending Grievances</h3>
                <span class="counter-value"><?php echo $totalPending; ?></span>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="counter orange" data-status="Completed">
                <div class="counter-icon">
                  <span><i class="fa fa-user"></i></span>
                </div>
                <h3>Completed Grievances</h3>
                <span class="counter-value"><?php echo $totalCompleted; ?></span>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="counter blue" data-status="Forwarded">
                <div class="counter-icon">
                  <span><i class="fa fa-briefcase"></i></span>
                </div>
                <h3>Forwarded Grievances</h3>
                <span class="counter-value"><?php echo $totalForwarded; ?></span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-offset-1 col-md-12">
          <div class="panel">
            <div class="panel-heading">
              <div class="row">
                <div class="col col-sm-5 col-xs-12">
                  <h4 class="title">Grievances List</h4>
                </div>
              </div>
            </div>
            <div class="panel-body table-responsive">
              <table id="grievanceTable" class="table table-hover">
                <thead>
                  <tr class="active">
                    <th>SR NO</th>
                    <th>Application Name</th>
                    <th>Application Number</th>
                    <th>Send Number</th>
                    <th>Application Email</th>
                    <th>Complaint</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Ye tbody Ajax se fill hoga -->
                </tbody>
              </table>

              <!-- Forward Modal -->
              <div class="modal fade" id="forwardModal" tabindex="-1">
                <div class="modal-dialog">
                  <form action="complint_masterDB.php" method="POST">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Forward Grievance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" id="grievanceId">
                        <div class="mb-3">
                          <label for="forwardTo" class="form-label">Forward To</label>
                          <input type="text" class="form-control" name="ForwordTo" id="forwardTo" required>
                        </div>
                        <div class="mb-3">
                          <label for="forwardRemark" class="form-label">Remark</label>
                          <textarea class="form-control" name="replyRemark" id="forwardRemark" rows="3" required></textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="forwardBtn" class="btn btn-primary">Forward</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Completed Modal -->
              <div class="modal fade" id="completedModal" tabindex="-1">
                <div class="modal-dialog">
                  <form action="complint_masterDB.php" method="POST">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Mark as Completed</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" id="completedId">
                        <input type="hidden" name="status" value="Completed">
                        <div class="mb-3">
                          <label for="completedRemark" class="form-label">Remark</label>
                          <textarea class="form-control" name="replyRemark" id="completedRemark" rows="3" required></textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="completedBtn" class="btn btn-success">Submit</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php include ('../include/footer.php');?>
      </div>
    </main>
    <div class="fixed-plugin">
      <div class="card shadow-lg">
        <div class="card-header pb-0 pt-3">
          <div class="float-start">
            <h5 class="mt-3 mb-0">Material UI Configurator</h5>
            <p>See our dashboard options.</p>
          </div>
          <div class="float-end mt-4">
            <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
              <i class="material-symbols-rounded">clear</i>
            </button>
          </div>
        </div>
        <hr class="horizontal dark my-1">
        <div class="card-body pt-sm-3 pt-0">
          <div>
            <h6 class="mb-0">Sidebar Colors</h6>
          </div>
          <a href="javascript:void(0)" class="switch-trigger background-color">
            <div class="badge-colors my-2 text-start">
              <span class="badge filter bg-gradient-primary" data-color="primary" onclick="sidebarColor(this)"></span>
              <span class="badge filter bg-gradient-dark active" data-color="dark" onclick="sidebarColor(this)"></span>
              <span class="badge filter bg-gradient-info" data-color="info" onclick="sidebarColor(this)"></span>
              <span class="badge filter bg-gradient-success" data-color="success" onclick="sidebarColor(this)"></span>
              <span class="badge filter bg-gradient-warning" data-color="warning" onclick="sidebarColor(this)"></span>
              <span class="badge filter bg-gradient-danger" data-color="danger" onclick="sidebarColor(this)"></span>
            </div>
          </a>
          <div class="mt-3">
            <h6 class="mb-0">Sidenav Type</h6>
            <p class="text-sm">Choose between different sidenav types.</p>
          </div>
          <div class="d-flex">
            <button class="btn bg-gradient-dark px-3 mb-2" data-class="bg-gradient-dark" onclick="sidebarType(this)">Dark</button>
            <button class="btn bg-gradient-dark px-3 mb-2 ms-2" data-class="bg-transparent" onclick="sidebarType(this)">Transparent</button>
            <button class="btn bg-gradient-dark px-3 mb-2 active ms-2" data-class="bg-white" onclick="sidebarType(this)">White</button>
          </div>
          <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
          <div class="mt-3 d-flex">
            <h6 class="mb-0">Navbar Fixed</h6>
            <div class="form-check form-switch ps-0 ms-auto my-auto">
              <input class="form-check-input mt-1 ms-auto" type="checkbox" id="navbarFixed" onclick="navbarFixed(this)">
            </div>
          </div>
          <hr class="horizontal dark my-3">
          <div class="mt-2 d-flex">
            <h6 class="mb-0">Light / Dark</h6>
            <div class="form-check form-switch ps-0 ms-auto my-auto">
              <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version" onclick="darkMode(this)">
            </div>
          </div>
          <hr class="horizontal dark my-sm-4">
          <a class="btn bg-gradient-info w-100" href="https://www.creative-tim.com/product/material-dashboard-pro">Free Download</a>
          <a class="btn btn-outline-dark w-100" href="https://www.creative-tim.com/learning-lab/bootstrap/overview/material-dashboard">View documentation</a>
          <div class="w-100 text-center">
            <a class="github-button" href="https://github.com/creativetimofficial/material-dashboard" data-icon="octicon-star" data-size="large" data-show-count="true" aria-label="Star creativetimofficial/material-dashboard on GitHub">Star</a>
            <h6 class="mt-3">Thank you for sharing!</h6>
            <a href="https://twitter.com/intent/tweet?text=Check%20Material%20UI%20Dashboard%20made%20by%20%40CreativeTim%20%23webdesign%20%23dashboard%20%23bootstrap5&amp;url=https%3A%2F%2Fwww.creative-tim.com%2Fproduct%2Fsoft-ui-dashboard" class="btn btn-dark mb-0 me-2" target="_blank">
              <i class="fab fa-twitter me-1" aria-hidden="true"></i> Tweet
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.creative-tim.com/product/material-dashboard" class="btn btn-dark mb-0 me-2" target="_blank">
              <i class="fab fa-facebook-square me-1" aria-hidden="true"></i> Share
            </a>
          </div>
        </div>
      </div>
    </div>
    <!-- Core JS Files -->
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
      var win = navigator.platform.indexOf('Win') > -1;
      if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
          damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
      }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Material Dashboard -->
    <script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>

    <script>
      window.onload = function(){
        $('.counter-value').each(function(){
          $(this).prop('Counter',0).animate({
            Counter: $(this).text()
          },{
            duration: 3500,
            easing: 'swing',
            step: function (now){
              $(this).text(Math.ceil(now));
            }
          });
        });
      }
    </script>
    <script>
      var forwardModal = document.getElementById('forwardModal');
      forwardModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var grievanceId = button.getAttribute('data-id');
        document.getElementById('grievanceId').value = grievanceId;
      });

      var completedModal = document.getElementById('completedModal');
      completedModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var grievanceId = button.getAttribute('data-id');
        document.getElementById('completedId').value = grievanceId;
      });
    </script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if(isset($_GET['msg'])): ?>
    <script>
      document.addEventListener("DOMContentLoaded", function(){
        <?php if($_GET['msg'] == "Forwarded"){ ?>
          Swal.fire({
            icon: 'success',
            title: 'Forwarded Successfully!',
            showConfirmButton: false,
            timer: 2000
          });
        <?php } elseif($_GET['msg'] == "Completed"){ ?>
          Swal.fire({
            icon: 'success',
            title: 'Marked as Completed!',
            showConfirmButton: false,
            timer: 2000
          });
        <?php } else { ?>
          Swal.fire({
            icon: 'error',
            title: 'Something went wrong!',
            text: 'Please try again later.'
          });
        <?php } ?>
      });
    </script>
    <?php endif; ?>

    <script>
      $(document).ready(function(){
        // Initialize DataTable
        var table = $('#grievanceTable').DataTable({
          "ajax": {
            "url": "grievance_data.php",
            "data": function(d) {
              d.status = $('.counter.active').data('status') || 'All';
            },
            "error": function(xhr, error, thrown) {
              console.log('Ajax Error:', error, thrown);
              console.log('Response:', xhr.responseText);
              Swal.fire({
                icon: 'error',
                title: 'Error Loading Data',
                text: 'Unable to fetch grievances. Check console for details.'
              });
            }
          },
          "columns": [
            { "data": 0 }, // SR NO
            { "data": 1 }, // Application Name
            { "data": 2 }, // Application Number
            { "data": 3 }, // Send Number
            { "data": 4 }, // Application Email
            { "data": 5 }, // Complaint
            { "data": 6 }, // Status
            { "data": 7 }  // Action
          ],
          "processing": true,
          "serverSide": false,
          "pageLength": 10,
          "order": [[0, "asc"]],
          "fixedHeader": {
            "header": true,
            "footer": true
          },
          "scrollY": "400px", // Set scroll height
          "scrollCollapse": true,
          "paging": true,
          dom: 'Bfrtip',
          buttons: [
            {
              extend: 'excelHtml5',
              text: '<i class="fas fa-file-excel"></i> Excel',
              className: 'btn btn-success btn-sm'
            },
            {
              extend: 'print',
              text: '<i class="fas fa-print"></i> Print',
              className: 'btn btn-primary btn-sm'
            }
          ]
        });

        // Set default active card
        $('.counter[data-status="All"]').addClass('active');

        // Card click event to filter table
        $('.counter').on('click', function() {
          $('.counter').removeClass('active');
          $(this).addClass('active');
          
          var status = $(this).data('status');
          console.log('Filtering by status:', status);
          table.ajax.url('grievance_data2.php?status=' + encodeURIComponent(status)).load();
        });
      });
    </script>
  </body>
</html>