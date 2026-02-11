<?php
include ('../include/conn.php');

// Get the status filter from the query parameter, default to 'All'
$status = isset($_GET['status']) ? $_GET['status'] : 'All';

// Build the query based on status
$query = "SELECT * FROM grievances";
if ($status !== 'All') {
    $query .= " WHERE status = '" . mysqli_real_escape_string($conn, $status) . "'";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    error_log('Database query error: ' . mysqli_error($conn));
    echo json_encode(["data" => [], "error" => "Database query failed: " . mysqli_error($conn)]);
    exit;
}

$data = [];
$sr = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $statusBadge = '';
    if ($row['status'] == 'Pending') {
        $statusBadge = '<span class="badge bg-warning text-dark">Pending</span>';
    } elseif ($row['status'] == 'Completed') {
        $statusBadge = '<span class="badge bg-success">Completed</span>';
    } else {
        $statusBadge = '<span class="badge bg-secondary">'.$row['status'].'</span>';
    }

    $actionBtns = '';
    if ($row['status'] == 'Pending') {
        $actionBtns = '
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#forwardModal" data-id="'.$row['id'].'">Forward</button>
        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#completedModal" data-id="'.$row['id'].'">Completed</button>';
    } elseif ($row['status'] == 'Forwarded') {
        $actionBtns = '
        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#completedModal" data-id="'.$row['id'].'">Completed</button>';
    } else {
        $actionBtns = '<span class="badge bg-success">Completed</span>';
    }

    $data[] = [
        $sr++,
        $row['applicantName'],
        $row['applicantNumber'],
        $row['senderNumber'],
        $row['applicantEmail'],
        $row['brief'],
        $statusBadge,
        $actionBtns
    ];
}

echo json_encode(["data" => $data]);
?>