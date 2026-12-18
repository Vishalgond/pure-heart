<?php
include 'layout/header.php';
?>
    <div class="container p-5 bg-light rounded-4"> 
        <h2 class="text-center text-uppercase bg-danger rounded-pill py-2 mb-3"><span class="text-white">Apply</span><span  class="text-info"> Id Card</span></h2>
        <form class="row" enctype="multipart/form-data">
            <div class="col-lg-12 form">
                <div class="row">
                <div class="col-md-6 mb-3">
                        <label for="member_id" class="form-label">Member Id *</label>
                        <input type="text" id="member_id" name="member_id" class="form-control">
                    </div>                   
                    <div class="col-md-6  mb-3">
                        <label for="dob" class="form-label">Date Of Birth*</label>
                        <input type="date" id="dob" name="dob" class="form-control" >
                    </div>
                    <div class="col-md-6  mb-3">
                        <label for="mobile" class="form-label">Phone Number*</label>
                        <input type="number" id="mobile" name="mobile" class="form-control" >
                    </div>
                    <div class="col-md-6  mb-3">
                        <label for="gamil" class="form-label">Email Id*</label>
                        <input type="email" id="email" name="email" class="form-control" >
                    </div>
                    <div class="col-md-6  mb-3">
                        <label for="Joining_date" class="form-label">Joining Date*</label>
                        <input type="date" id="joining_date" name="joining_date" class="form-control" >
                    </div>
                    <div class="col-md-6  mb-3">
                        <label for="expariy_date" class="form-label">Expariy Date*</label>
                        <input type="date" id="expiry_date" name="expiry_date" class="form-control" >
                    </div>                                 
                <div class="col-md-6  mb-3">
                    <label for="profile-image" class="form-label">Profile Picture* </label>
                    <input type="file" id="profile_image" name="profile_image" class="form-control"
                        >
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-outline-success btn-lg rounded-0">Apply Now</button>
                </div>                    
                </div>
                </div>
                </div>
        </form>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.js"></script>
    <script>
    $(document).ready(function () {
        $('form').submit(function (event) {
            event.preventDefault();
            $('.error-message').remove();
            $('input, select, textarea').removeClass('is-invalid');
            let formData = new FormData(this);
            $.ajax({
                url: 'submit_id_form.php', 
                type: 'POST',
                data: formData,
                contentType: false, 
                processData: false, 
                success: function (response) {
                    try {
                        let result = JSON.parse(response);
                        if (result.status == "error") {
                            Object.keys(result.errors).forEach(function (key) {
                                $('#' + key).addClass('is-invalid');
                                $('#' + key).after('<div class="error-message text-danger">' + result.errors[key] + '</div>');
                            });
                        } else if (result.status == "success") {
                            alert(result.message);
                            $('form')[0].reset();
                        }
                    } catch (e) {
                        alert(response)
                        alert('Unexpected response from server.');
                    }
                },
                error: function () {
                    alert('Something went wrong!');
                }
            });
        });
    });
    </script>
</body>
</html>