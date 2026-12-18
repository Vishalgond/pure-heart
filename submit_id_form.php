<?php
include 'connection.php';
if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit;
}
$errors = [];
$member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);
$expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
$profile_image = mysqli_real_escape_string($conn, $_FILES['profile_image']['name']);


if (empty($member_id)) $errors['member_id'] = "Member id is required.";
if (empty($dob)) $errors['dob'] = "Date of birth is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Invalid email format.";
if (strlen($mobile) < 10) $errors['mobile'] = "Mobile number must be at least 10 digits.";
if (empty($joining_date)) $errors['joining_date'] = "Joining Date is required.";
if (empty($expiry_date)) $errors['expiry_date'] = "Expiry Date is required.";
if (empty($profile_image)) $errors['profile_image'] = "Profile image is required.";
if(!empty($profile_image)){
    $profile_image = time().$profile_image;
    $tmp_name = $_FILES['profile_image']['tmp_name'];
    move_uploaded_file($tmp_name,"profile/$profile_image");
}
if (!empty($errors)) {
    echo json_encode(["status" => "error", "errors" => $errors]);
    exit;
}

$sql = "INSERT INTO id_card (member_id, dob,email, mobile,joining_date,expiry_date,
profile_image,status) VALUES ('$member_id', '$dob', '$email','$mobile','$joining_date',
'$expiry_date','$profile_image','pending')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Applied successful!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
}
mysqli_close($conn);
?>
