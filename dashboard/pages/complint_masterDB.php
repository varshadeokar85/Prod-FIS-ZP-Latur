<?php
include ('../include/conn.php');

// ========= FORWARD =========
if (isset($_POST['forwardBtn'])) {
    $id = intval($_POST['id']);
    $ForwordTo = mysqli_real_escape_string($conn, $_POST['ForwordTo']);
    $replyRemark = mysqli_real_escape_string($conn, $_POST['replyRemark']);

    $sql = "UPDATE grievances 
            SET status='Forwarded', ForwordTo='$ForwordTo', replyRemark='$replyRemark' 
            WHERE id=$id";

   if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Forwarded");
        exit;
    } else {
        header("Location: index.php?msg=Error");
        exit;
    }
}

// ========= COMPLETED =========
if (isset($_POST['completedBtn'])) {
    $id = intval($_POST['id']);
    $replyRemark = mysqli_real_escape_string($conn, $_POST['replyRemark']);

    $sql = "UPDATE grievances 
            SET status='Completed', replyRemark='$replyRemark' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Completed");
        exit;
    } else {
        header("Location: index.php?msg=Error");
        exit;
    }
}
?>

