<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include('include/conn.php');
include('include/sweetalert.php');

$alertData = null;

if (isset($_POST['change_password'])) {

    $userId  = $_SESSION['user_id'];
    $new     = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if (strlen($new) < 6) {
        $alertData = [
            'title' => 'Error',
            'text'  => 'पासवर्ड किमान ६ अक्षरांचा असावा',
            'icon'  => 'error'
        ];
    }
    elseif ($new !== $confirm) {
        $alertData = [
            'title' => 'Error',
            'text'  => 'Passwords do not match',
            'icon'  => 'error'
        ];
    }
    else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users SET `password` = ? WHERE user_id = ?"
        );

        if (!$stmt) {
            $alertData = [
                'title' => 'Error',
                'text'  => 'Database error',
                'icon'  => 'error'
            ];
        } else {

            mysqli_stmt_bind_param($stmt, "ss", $confirm, $userId);

            if (mysqli_stmt_execute($stmt)) {
                $alertData = [
                    'title' => 'Success',
                    'text'  => 'Password updated successfully',
                    'icon'  => 'success'
                ];
            } else {
                $alertData = [
                    'title' => 'Error',
                    'text'  => 'Password update failed',
                    'icon'  => 'error'
                ];
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include("include/title.php"); ?>
    <?php include('include/links.php'); ?>
    
    <!-- Add Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
    /* Modern Clean Styling */
    body {
        background-color: #f8fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .content-wrapper {
        padding: 30px;
        margin-top: 70px;
    }
    
    /* Card Styling */
    .password-card {
        max-width: 600px;
        margin: 0 auto;
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        background: white;
        transition: transform 0.3s ease;
    }
    
    .password-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .card-header:before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.1;
    }
    
    .card-header h4 {
        font-weight: 600;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }
    
    .card-header i {
        background: rgba(255,255,255,0.2);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 20px;
    }
    
    /* Form Styling */
    .card-body {
        padding: 40px;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        font-size: 15px;
    }
    
    .form-label i {
        color: #667eea;
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }
    
    .password-input-group {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .password-input-group:focus-within {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .password-input-group .form-control {
        border: none;
        padding: 15px 50px 15px 20px;
        font-size: 15px;
        background: #f8fafc;
        border-radius: 10px;
    }
    
    .password-input-group .form-control:focus {
        box-shadow: none;
        background: white;
    }
    
    .password-input-group .toggle-password-btn {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 50px;
        background: transparent;
        border: none;
        color: #a0aec0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
    }
    
    .password-input-group .toggle-password-btn:hover {
        color: #667eea;
    }
    
    /* Password strength indicator */
    .strength-meter {
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        margin-top: 8px;
        overflow: hidden;
        position: relative;
    }
    
    .strength-meter-fill {
        height: 100%;
        width: 0;
        border-radius: 3px;
        transition: all 0.3s ease;
    }
    
    .strength-text {
        font-size: 12px;
        margin-top: 5px;
        font-weight: 600;
        color: #a0aec0;
    }
    
    /* Password match indicator */
    .match-indicator {
        font-size: 13px;
        margin-top: 5px;
        padding-left: 5px;
        font-weight: 500;
    }
    
    .match-indicator i {
        margin-right: 5px;
    }
    
    /* Button Styling */
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 40px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 200px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-submit i {
        margin-right: 10px;
        font-size: 18px;
    }
    
    .btn-cancel {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
        padding: 13px 35px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 180px;
    }
    
    .btn-cancel:hover {
        background: #edf2f7;
        border-color: #cbd5e0;
        transform: translateY(-2px);
    }
    
    /* Grid Layout */
    .password-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    @media (min-width: 768px) {
        .password-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    /* Requirements List */
    .requirements {
        background: #f8fafc;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        border-left: 4px solid #667eea;
    }
    
    .requirements h6 {
        color: #2d3748;
        margin-bottom: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
    }
    
    .requirements h6 i {
        color: #667eea;
        margin-right: 10px;
    }
    
    .requirements ul {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }
    
    .requirements li {
        padding: 5px 0;
        color: #4a5568;
        display: flex;
        align-items: center;
    }
    
    .requirements li i {
        font-size: 12px;
        margin-right: 10px;
        width: 20px;
    }
    
    .requirements li.valid {
        color: #38a169;
    }
    
    .requirements li.invalid {
        color: #e53e3e;
    }
    
    /* Footer */
    .password-footer {
        text-align: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        color: #a0aec0;
        font-size: 14px;
    }
    
    .password-footer i {
        color: #667eea;
        margin: 0 5px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .content-wrapper {
            padding: 20px 15px;
        }
        
        .card-body {
            padding: 25px 20px;
        }
        
        .card-header {
            padding: 25px 20px;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
            margin-bottom: 10px;
        }
        
        .btn-cancel {
            margin-top: 10px;
        }
    }
    </style>
</head>

<body>
<div class="wrapper">
    <!-- SIDEBAR -->
    <?php include('include/sidebar.php'); ?>

    <div class="main-panel">
        <!-- HEADER -->
        <?php include('include/header.php'); ?>

        <!-- CONTENT -->
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="password-card">
                            <div class="card-header">
                                <i class="fas fa-lock"></i>
                                <h4>पासवर्ड बदला</h4>
                            </div>
                            
                            <div class="card-body">
                                <form method="POST" id="changePasswordForm" autocomplete="off">
                                    
                                    <div class="password-grid mb-4">
                                        <!-- New Password -->
                                        <div class="form-group">
                                            <label for="new_password" class="form-label">
                                                <i class="fas fa-key"></i> नवीन पासवर्ड *
                                            </label>
                                            <div class="password-input-group">
                                                <input type="password" class="form-control" 
                                                       id="new_password" name="new_password" 
                                                       required placeholder="किमान ६ अक्षरे"
                                                       onkeyup="checkPasswordStrength()">
                                                <button type="button" class="toggle-password-btn" 
                                                        data-target="new_password" title="Show Password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="strength-meter">
                                                <div class="strength-meter-fill" id="strengthMeter"></div>
                                            </div>
                                            <div class="strength-text" id="strengthText">Password strength</div>
                                        </div>
                                        
                                        <!-- Confirm Password -->
                                        <div class="form-group">
                                            <label for="confirm_password" class="form-label">
                                                <i class="fas fa-lock"></i> पासवर्ड निश्चित करा *
                                            </label>
                                            <div class="password-input-group">
                                                <input type="password" class="form-control" 
                                                       id="confirm_password" name="confirm_password" 
                                                       required placeholder="नवीन पासवर्ड निश्चित करा"
                                                       onkeyup="checkPasswordMatch()">
                                                <button type="button" class="toggle-password-btn" 
                                                        data-target="confirm_password" title="Show Password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="match-indicator" id="matchIndicator">
                                                <i class="fas fa-info-circle"></i>
                                                <span>Enter password to check match</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Password Requirements -->
                                    <div class="requirements">
                                        <h6><i class="fas fa-list-check"></i> पासवर्ड आवश्यकता</h6>
                                        <ul>
                                            <li id="reqLength" class="invalid">
                                                <i class="fas fa-circle"></i>
                                                किमान ६ अक्षरे
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Buttons -->
                                    <div class="text-center mt-5">
                                        <button type="submit" name="change_password" 
                                                class="btn-submit mr-3">
                                            <i class="fas fa-check-circle"></i>
                                            पासवर्ड अद्यतनित करा
                                        </button>
                                        
                                    </div>
                                    
                                    <!-- Footer Note -->
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <?php include('include/footer.php'); ?>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password-btn').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if(input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                this.setAttribute('title', 'Hide Password');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                this.setAttribute('title', 'Show Password');
            }
        });
    });
    
    // Check password strength
    function checkPasswordStrength() {
        const password = document.getElementById('new_password').value;
        const meter = document.getElementById('strengthMeter');
        const text = document.getElementById('strengthText');
        const reqLength = document.getElementById('reqLength');
        
        // Update requirement
        if (password.length >= 6) {
            reqLength.className = 'valid';
            reqLength.innerHTML = '<i class="fas fa-check-circle"></i> किमान ६ अक्षरे ✓';
        } else {
            reqLength.className = 'invalid';
            reqLength.innerHTML = '<i class="fas fa-circle"></i> किमान ६ अक्षरे';
        }
        
        // Calculate strength
        let strength = 0;
        let color = '#e53e3e';
        let strengthText = 'कमकुवत';
        
        if (password.length >= 6) {
            strength = 25;
            color = '#f56565';
            strengthText = 'कमकुवत';
        }
        
        if (password.length >= 8) {
            strength = 50;
            color = '#ed8936';
            strengthText = 'मध्यम';
        }
        
        if (password.length >= 10) {
            strength = 75;
            color = '#48bb78';
            strengthText = 'चांगली';
        }
        
        if (password.length >= 12) {
            strength = 100;
            color = '#38a169';
            strengthText = 'मजबूत';
        }
        
        // Update UI
        meter.style.width = strength + '%';
        meter.style.background = color;
        text.textContent = 'Strength: ' + strengthText;
        text.style.color = color;
        
        // Also check password match
        checkPasswordMatch();
    }
    
    // Check if passwords match
    function checkPasswordMatch() {
        const password = document.getElementById('new_password').value;
        const confirm = document.getElementById('confirm_password').value;
        const indicator = document.getElementById('matchIndicator');
        
        if (confirm === '') {
            indicator.innerHTML = '<i class="fas fa-info-circle"></i> Enter password to check match';
            indicator.style.color = '#a0aec0';
            return;
        }
        
        if (password === confirm && password.length >= 6) {
            indicator.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match ✓';
            indicator.style.color = '#38a169';
        } else if (password.length < 6) {
            indicator.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password must be at least 6 characters';
            indicator.style.color = '#ed8936';
        } else {
            indicator.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match';
            indicator.style.color = '#f56565';
        }
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Focus on new password field
        document.getElementById('new_password').focus();
        
        // Initialize tooltips for password toggle buttons
        document.querySelectorAll('.toggle-password-btn').forEach(button => {
            button.setAttribute('title', 'Show Password');
        });
    });
</script>

<?php
if ($alertData) {
    showSweetAlert(
        $alertData['title'],
        $alertData['text'],
        $alertData['icon']
    );
}
?>

</body>
</html>