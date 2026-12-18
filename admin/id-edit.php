<?php
include 'layout/header.php';
$member_id=$dob=$email=
$mobile=$joining_date=$expiry_date=$profile_image= "";
$final = "";
$user_id = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['signup']) || isset($_POST['update_user']))) {
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $profile_image = mysqli_real_escape_string($conn, $_FILES['profile_image']['name']);
    if (empty($member_id) || empty($dob) || empty($email) 
    || empty($mobile) ||empty($joining_date) || empty($expiry_date)) {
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
            $update_sql = "UPDATE id_card SET member_id='$member_id',dob='$dob',email='$email',
            mobile='$mobile',joining_date='$joining_date',expiry_date='$expiry_date',
            profile_image='$profile_image' WHERE id='$user_id'";
            if (mysqli_query($conn, $update_sql)) {
                $final = "Certificate updated successfully!";
                header('Location:id_card.php');
            } else {
                $final = "Error updating user: " . mysqli_error($con);
            }  
        }
    }
}
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM id_card WHERE id='$user_id'");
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
                                <div class="member_id mb-3">
                                    <label class="" for="member_id">Member Id</label>
                                    <input id="member_id" name="member_id" type="text" class="form-control" placeholder="Your Certificate Number" value="<?php echo htmlspecialchars($row['member_id']); ?>">
                                </div>
                                <div class="dob mb-3">
                                    <label class="" for="dob">Date Of Birth</label>
                                    <input id="dob" name="dob" type="date" class="form-control" placeholder="Your DOB" value="<?php echo htmlspecialchars($row['dob']); ?>">
                                </div>
                                <div class="email mb-3">
                                    <label class="" for="email">Email</label>
                                    <input id="email" name="email" type="text" class="form-control" placeholder="Your Father Name" value="<?php echo htmlspecialchars($row['email']); ?>">
                                </div>
                                <div class="mobile mb-3">
                                    <label class="" for="mobile">Mobile</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" value="<?= $row['mobile']?>">
                                </div>
                                <div class="joining_date mb-3">
                                    <label class="" for="joining_date">Joining Date</label>
                                    <input id="joining_date" name="joining_date" type="date" class="form-control" placeholder="Your DOB" value="<?php echo htmlspecialchars($row['joining_date']); ?>">
                                </div>
                                <div class="expiry_date mb-3">
                                    <label class="" for="expiry_date">Expiry Date</label>
                                    <input id="expiry_date" name="expiry_date" type="date" class="form-control" placeholder="Your DOB" value="<?php echo htmlspecialchars($row['expiry_date']); ?>">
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