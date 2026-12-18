<?php
include 'connection.php';
session_start();
if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit;
}
$member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
if (empty($member_id)) {
    echo json_encode(["status" => "error", "message" => "Member fields are required."]);
    exit;
}
$sql = "SELECT * FROM id_card WHERE member_id = '$member_id'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    if ($user['status']=='approved') {
        $_SESSION['card_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        echo json_encode(["status" => "success", "message" => "Download Id Card"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Incorrect Member ID or Your Id Card Not Approved."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found."]);
}
mysqli_close($conn);
?>
