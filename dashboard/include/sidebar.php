<?php
// Always start session here
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2"
       id="sidenav-main">

  <!-- Sidebar Header -->
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
       aria-hidden="true"></i>

    <a class="navbar-brand px-4 py-3 m-0">
      <img src="../img/emblem.svg" style="width:36px;height:36px;" alt="logo">
      <span class="ms-1 fw-bold text-dark">ZP Latur</span>
    </a>
  </div>

  <hr class="horizontal dark mt-0 mb-2">

  <!-- Sidebar Menu -->
  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">

      <!-- Dashboard -->
      <li class="nav-item">
        <a class="nav-link text-dark" href="../pages/dashboard.php">
          <span class="material-symbols-rounded opacity-5">dashboard</span>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>

      <!-- Change Password (VISIBLE AFTER LOGIN) -->
      <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] !== ''): ?>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/change_password.php">
            <span class="material-symbols-rounded opacity-5">key</span>
            <span class="nav-link-text ms-1">Change Password</span>
          </a>
        </li>
      <?php endif; ?>

      <!-- Logout -->
      <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] !== ''): ?>
        <li class="nav-item">
          <a class="nav-link text-danger" href="../logout.php">
            <span class="material-symbols-rounded opacity-5">logout</span>
            <span class="nav-link-text ms-1">Logout</span>
          </a>
        </li>
      <?php endif; ?>

    </ul>
  </div>

</aside>





        <!-- <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/tables.html">
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Tables</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/billing.html">
            <i class="material-symbols-rounded opacity-5">receipt_long</i>
            <span class="nav-link-text ms-1">Billing</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/virtual-reality.html">
            <i class="material-symbols-rounded opacity-5">view_in_ar</i>
            <span class="nav-link-text ms-1">Virtual Reality</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/rtl.html">
            <i class="material-symbols-rounded opacity-5">format_textdirection_r_to_l</i>
            <span class="nav-link-text ms-1">RTL</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/notifications.html">
            <i class="material-symbols-rounded opacity-5">notifications</i>
            <span class="nav-link-text ms-1">Notifications</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account pages</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/profile.html">
            <i class="material-symbols-rounded opacity-5">person</i>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/sign-in.html">
            <i class="material-symbols-rounded opacity-5">login</i>
            <span class="nav-link-text ms-1">Sign In</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/sign-up.html">
            <i class="material-symbols-rounded opacity-5">assignment</i>
            <span class="nav-link-text ms-1">Sign Up</span>
          </a>
        </li>
      </ul> -->
    </div>
    <!-- <div class="sidenav-footer position-absolute w-100 bottom-0 ">
      <div class="mx-3">
        <a class="btn btn-outline-dark mt-4 w-100" href="https://www.creative-tim.com/learning-lab/bootstrap/overview/material-dashboard?ref=sidebarfree" type="button">Documentation</a>
        <a class="btn bg-gradient-dark w-100" href="https://www.creative-tim.com/product/material-dashboard-pro?ref=sidebarfree" type="button">Upgrade to pro</a>
      </div>
    </div> -->
  </aside>
    