<?php
include 'layout/header.php';
$certificate_number=$name=$father_name=$dob=$level=
$event=$position=$age=$aadhaar=$mobile=$profile_image= "";
$final = "";
$user_id = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['signup']) || isset($_POST['update_user']))) {
    $certificate_number = mysqli_real_escape_string($conn, $_POST['certificate_number']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $event = mysqli_real_escape_string($conn, $_POST['event']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $aadhaar = mysqli_real_escape_string($conn, $_POST['aadhaar']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $profile_image = mysqli_real_escape_string($conn, $_FILES['profile_image']['name']);
    if (empty($certificate_number) || empty($name) || empty($father_name) 
    || empty($dob) ||empty($level) || empty($event) || empty($position) || empty($age)
    || empty($aadhaar) || empty($mobile)) {
        $final = "All fields are required.";
    } else {
        if (isset($_POST['update_user'])) {
            if(!empty($profile_image)){
                $profile_image = time().$profile_image;
                $tmp_name = $_FILES['profile_image']['tmp_name'];
                move_uploaded_file($tmp_name,"../profile/$profile_image");
            }else{
                $profile_image = $_POST['old_profile_image'];
            }
            $user_id = $_POST['user_id'];
            $update_sql = "UPDATE certificate SET certificate_number='$certificate_number',
            name='$name', father_name='$father_name', dob='$dob',level='$level',
            event='$event',position='$position',age='$age',aadhaar='$aadhaar',mobile='$mobile',
            profile_image='$profile_image' WHERE id='$user_id'";
            if (mysqli_query($conn, $update_sql)) {
                $final = "Certificate updated successfully!";
                header('Location:certificate.php');
            } else {
                $final = "Error updating user: " . mysqli_error($con);
            }  
        }
    }
}
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM certificate WHERE id='$user_id'");
    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    }
}
?>
<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <h4 class="page-title">Update Certificate</h4>
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-2"></div>
                        <div class="col-lg-8 text-start">
                            <form class="auth-form login-form" action="" method="post" enctype="multipart/form-data">
                                <?php if (!empty($final)) { ?>
                                    <div class="alert alert-info">
                                        <?php echo $final; ?>
                                    </div>
                                <?php } ?>
                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                <div class="email mb-3">
                                    <label class="" for="name">Certificate Number</label>
                                    <input id="certificate_number" name="certificate_number" type="text" class="form-control" placeholder="Your Certificate Number" value="<?php echo htmlspecialchars($row['certificate_number']); ?>">
                                </div>
                                <div class="email mb-3">
                                    <label class="" for="name">Name</label>
                                    <input id="name" name="name" type="text" class="form-control" placeholder="Your Name" value="<?php echo htmlspecialchars($row['name']); ?>">
                                </div>
                                <div class="email mb-3">
                                    <label class="" for="father_name">Father Name</label>
                                    <input id="father_name" name="father_name" type="text" class="form-control" placeholder="Your Father Name" value="<?php echo htmlspecialchars($row['father_name']); ?>">
                                </div>
                                <div class="email mb-3">
                                    <label class="" for="dob">Date Of Birth</label>
                                    <input id="dob" name="dob" type="date" class="form-control" placeholder="Your DOB" value="<?php echo htmlspecialchars($row['dob']); ?>">
                                </div>
                                <div class="email mb-3">
                                    <label class="" for="level">Level</label>
                                    <select name="level" class="form-control" id="level">
                                        <option <?= $row['level']=='District Level'?'selected':'';?> value="District Level">District Level</option>
                                        <option <?= $row['level']=='State Level'?'selected':'';?> value="State Level">State Level</option>
                                    </select>
                                </div>
                                <div class="event mb-3">
                                    <label class="" for="event">Event</label>
                                    <input id="event" name="event" type="text" class="form-control" placeholder="Your Event" value="<?php echo htmlspecialchars($row['event']); ?>">
                                </div>
                                <div class="position mb-3">
                                    <label class="" for="position">Position</label>
                                    <select name="position" class="form-control" id="position">
                                        <option <?= $row['position']=='Gold'?'selected':'';?> value="Gold">Gold</option>
                                        <option <?= $row['position']=='Silver'?'selected':'';?> value="Silver">Silver</option>
                                        <option <?= $row['position']=='Bronze'?'selected':'';?> value="Bronze">Bronze</option>
                                    </select>
                                </div>
                                <div class="age mb-3">
                                    <label class="" for="age">Age</label>
                                    <input id="age" name="age" type="text" class="form-control" value="<?= $row['age']?>">
                                </div>
                                <div class="aadhaar mb-3">
                                    <label class="" for="aadhaar">Adhaar</label>
                                    <input id="aadhaar" name="aadhaar" type="text" class="form-control" value="<?= $row['aadhaar']?>">
                                </div>
                                <div class="mobile mb-3">
                                    <label class="" for="mobile">Mobile Number</label>
                                    <input id="mobile" name="mobile" type="text" class="form-control" value="<?= $row['mobile']?>">
                                </div>
                                <div class="profile_image mb-3">
                                    <label class="" for="profile_image">Profile Image</label>
                                    <input id="profile_image" name="profile_image" type="file" class="form-control">
                                    <input id="old_profile_image" name="old_profile_image" type="hidden" class="form-control" value="<?= $row['profile_image']?>">
                                </div>
                                <img src="../profile/<?= $row['profile_image']?>" width="70px" height="70px" alt="">
                                <div class="text-center">
                                    <button type="submit" name="update_user" class="btn btn-primary w-50 theme-btn mx-auto">Update User</button>
                                </div>
                            </form>
                        </div>
                        <hr>
                        <div class="col-lg-2"></div>
                    </div>
                </div>   
</div>
</div>
</div>
<?php
include('layout/footer.php');
?>