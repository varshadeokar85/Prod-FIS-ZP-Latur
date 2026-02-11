<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header("location: login.php");
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included


// --- End Filter Handling ---

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

   

    <!-- REQUIRED CSS -->
    <!-- Core CSS -->
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. 
    ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Font Awesome CSS (Ensure this is loaded, required for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles (Merged & Refined) -->
   
     <style>
    .form-card {
      max-width: 700px;
      margin: 30px auto;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: #fff;
    }
    .form-label {
      font-weight: 600;
      color: #2e2e2e;
    }
    .input-group-text {
      background: #f1f5f9;
      border-right: none;
    }
    .form-control, .form-select {
      border-left: none;
    }
    .form-heading {
      text-align: center;
      margin-bottom: 20px;
      font-size: 1.6rem;
      font-weight: bold;
      color: #16a34a;
    }

    .footer {
    border-top: 1px solid #eee;
    padding: 15px;
    background: #fff;
    position: absolute;
    width: 100%;
    margin-top: 95rem;
}
@media (max-width: 768px) {
    .footer {
        /* position: static;      let it flow naturally */
        margin-top: 105rem;      /* adjust space above footer */
    }
}

  </style>
</head>

<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); // Ensure this path is correct 
        ?>

        <div class="main-panel">
            <?php include('include/header.php'); // Ensure this path is correct 
            ?>

            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header text-center">
                                     <div class="heading-dot">कर्मचारी तयार करा</div>
                                </div>
<!-- Card heading style -->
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

@keyframes moveDot {तालुका निवडा:
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}


                  </style>

<!-- Card heading style end -->

                                <div class="card-body">
                                    <!-- Filter Form -->
                                     <?php
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM users WHERE id='$id' LIMIT 1");
    $editData = $res->fetch_assoc();
}
?>
<form action="create_user_db.php" method="POST">
      <input type="hidden" name="update" value="<?php echo $editData['id'] ?? ''; ?>">

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">पूर्ण नाव</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" name="name" class="form-control" placeholder="पूर्ण नाव भरा" value="<?php echo $editData['name']; ?>" required>
      </div>
    </div>

    <!-- <div class="col-md-6">
      <label for="talukaFilter">तालुका निवडा:</label>
      <select id="talukaFilter" class="select2-filter form-control" style="width: 100%;" name="taluka" required>
          <option value="">सर्व तालुके</option>
          <?php
          $talukaQuery = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
          $talukaResult = $conn->query($talukaQuery);
          if ($talukaResult && $talukaResult->num_rows > 0) {
              while ($row = $talukaResult->fetch_assoc()) {
                  $talukaValue = htmlspecialchars($row['taluka']);
                  echo "<option value='$talukaValue'>$talukaValue</option>";
              }
          }
          ?>
      </select>
    </div> -->
<?php
// Check if user is Admin
if ($_SESSION['system_role'] == "Admin" || $_SESSION['system_role'] == "hod") { ?>
    <div class="col-md-6">
        <label class="form-label">विभाग</label>
        <div class="input-group">
            <select id="department" class="select2-filter form-control" style="width: 100%;" name="department" required onchange="fetchRoles(this.value)">
                <option value="">विभाग</option>
                <?php
                $deptQuery = "SELECT * FROM `departments`";
                $deptResult = $conn->query($deptQuery);
                if ($deptResult && $deptResult->num_rows > 0) {
                    while ($row = $deptResult->fetch_assoc()) {
                        $deptValue = htmlspecialchars($row['id']);
                        $selected = ($editData && $editData['department'] == $row['id']) ? 'selected' : '';
                        echo "<option value='$deptValue' $selected>{$row['department']}</option>";
                    }
                }
                ?>
            </select>
        </div>
    </div>
<?php 
    $hodDeptId = ""; // not used for Admin
} 
// else {
    // HOD login, set hidden department input
    //$hodDeptId = $_SESSION['department']; 
    //?>
    <!--<input type="hidden" name="department" id="department" value="<?php echo $hodDeptId ?>">-->
<?php

// } 

?>

<div class="col-md-6">
    <label for="roleFilter">पद निवडा</label>
    <select id="roleFilter" class="select2-filter form-control" style="width: 100%;" name="role" required>
        <option value="">प्रथम विभाग निवडा</option>
        <?php
        // If HOD, fetch roles directly for their department
        if ($_SESSION['system_role'] != "Admin" && !empty($hodDeptId)) {
            $roleQuery = "SELECT * FROM `roles` WHERE `dept_id` = '$hodDeptId' AND role!='HOD'";
            $roleResult = $conn->query($roleQuery);
            if ($roleResult && $roleResult->num_rows > 0) {
                while ($row = $roleResult->fetch_assoc()) {
                    $selected = ($editData && $editData['role'] == $row['role_name']) ? 'selected' : '';
                    echo "<option value='{$row['role_name']}' $selected>{$row['role_name']}</option>";
                }
            }
        }
        ?>
    </select>
</div>



  <!--</div>-->

  <!--<div class="row mb-3">-->
    <div class="col-md-6">
      <label class="form-label">युजरनेम (मोबाईल नंबर)</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-user-tag"></i></span>
        <input type="text" 
               name="user_id"
               id="user_id" 
               class="form-control" 
               placeholder="मोबाईल नंबर भरा"
               maxlength="10"
               value="<?php echo $editData['username']; ?>"
               required>
      </div>
      <div id="error-msg" class="form-text text-danger"></div>
    </div>

    
  </div>

<div class="text-center mt-4">
    <?php if ($editData): ?>
        <button type="submit" name="update" value="<?php echo $editData['id']; ?>" class="btn btn-warning px-4">
            <i class="fa fa-save"></i> अपडेट करा
        </button>
    <?php else: ?>
        <button type="submit" name="create" class="btn btn-secondary px-4 ">
            <i class="fa fa-save"></i> सबमिट
        </button>
    <?php endif; ?>
</div>

</form>
                                    <hr> <!-- Separator -->
                                    <hr> <!-- Separator -->

<div class="d-flex justify-content-center">
<h4 class="mt-4 fw-bold text-primary"><u>नोंदणीकृत अधिकारी / कर्मचारी</u></h4>
</div>

<div class="table-responsive">
  <table id="usersTable" class="display nowrap table table-striped" style="width:100%">
    <thead>
      <tr style="background-color: #5c55bf; color:white;">
        <th style="background-color: #5c55bf; color:white;" >अ.क्र.</th>
        <th style="background-color: #5c55bf; color:white;">पूर्ण नाव</th>
        <!-- <th style="background-color: #5c55bf; color:white;">तालुका</th> -->
        <th style="background-color: #5c55bf; color:white;">विभाग</th>
                <!--<td>".$fetchDept."</td>-->
        <th style="background-color: #5c55bf; color:white;">पद</th>
        <th style="background-color: #5c55bf; color:white;">युजरनेम (मोबाईल नंबर)</th>
        <th style="background-color: #5c55bf; color:white;">पासवर्ड</th>
        <!--<th style="background-color: #5c55bf; color:white;">Status</th>-->
                <!--<td>".$row['status']."</td>-->

        <th style="background-color: #5c55bf; color:white;">Action</th>
      </tr>
    </thead>
   <tbody>
<?php
if($_SESSION['system_role']=="hod"){
    $user_con = " AND department='{$_SESSION['department']}' ";
}
$result = $conn->query("SELECT * FROM users WHERE 1 $user_con AND role != 'CEO' ORDER BY id DESC");
$sr = 1;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $queryDept = mysqli_query($conn,"SELECT department FROM departments WHERE id='{$row['department']}' ");
        $fetchDept = mysqli_fetch_assoc($queryDept)['department'];
        echo "<tr>
    <td>".$sr++."</td>
    <td>".$row['name']."</td>
    <td>".$fetchDept."</td>
    <td>".$row['role']."</td>
    <td>".$row['username']."</td>
    <td>".$row['password']."</td>
    <td>
        <a href='create_user.php?edit=".$row['id']."' class='btn btn-primary btn-sm'>
            <i class='fas fa-edit'></i>
        </a>
        <a href='create_user_db.php?delet=".$row['id']."' 
           class='btn btn-danger btn-sm'
           onclick=\"return confirm('Are you sure you want to delete this user?');\">
            <i class='fa fa-trash'></i>
        </a>
    </td>
</tr>";

    }
}
?>
</tbody>


  </table>
</div>

                                 
                                    </div> <!-- End table-responsive -->
                                </div> <!-- End card-body -->
                            </div> <!-- End card -->
                        </div> <!-- End col-md-12 -->
                    </div> <!-- End row -->
                </div> <!-- End page-inner -->
            </div> <!-- End container -->

            <?php include('include/footer.php'); // Optional footer 
            ?>
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Image Popup Structure -->
    <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Image Popup">
    </div>

    <!-- REQUIRED JS -->
    <!-- jQuery (Load this first!) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Bootstrap Bundle JS (usually includes Popper) -->
    <!-- Make sure Bootstrap JS version matches the CSS version used in links.php -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> <!-- Example for Bootstrap 5 -->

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
<script>
    $(document).ready(function () {
    $('#usersTable').DataTable({
        responsive: true,
        // dom: 'Bfrtip',
        // buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});

</script>
<?php 
if(isset($editData['department'])){ 
    $deptId = $editData['department'];
    $role = $editData['role'];
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Pass deptId and role separately
            fetchRoles("<?php echo $deptId; ?>", "<?php echo $role; ?>");
        });
    </script>
<?php
}
?>
<script>
function fetchRoles(deptId, role = "") {
    if (deptId === "") {
        document.getElementById("roleFilter").innerHTML = "<option value=''>प्रथम विभाग निवडा</option>";
        return;
    }

    // AJAX Call
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "get_roles.php?dept_id=" + deptId + "&role=" + role, true);
    xhr.onload = function () {
        if (this.status == 200) {
            document.getElementById("roleFilter").innerHTML = this.responseText;

            // जर role दिला असेल तर auto-select कर
            if (role !== "") {
                document.getElementById("roleFilter").value = role;
            }
        }
    };
    xhr.send();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['success'])): ?>
    <script>
        <?php if ($_GET['success'] == 1): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर तयार झाला',
                text: 'डीफॉल्ट पासवर्ड आहे: <?php echo $_GET['password']; ?>',
                confirmButtonText: 'ठीक आहे'
            });
        <?php elseif ($_GET['success'] == 2): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर अपडेट झाला',
                confirmButtonText: 'ठीक आहे'
            });
        <?php elseif ($_GET['success'] == 3): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर हटवला गेला',
                confirmButtonText: 'ठीक आहे'
            });
        <?php endif; ?>
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'त्रुटी आली',
            text: '<?php echo $_GET['error']; ?>',
            confirmButtonText: 'ठीक आहे'
        });
    </script>
<?php endif; ?>


</body>
</html>