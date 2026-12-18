<?php
include 'layout/header.php';
?>
<body>
    <div class="container d-flex justify-content-center align-items-center py-5">
        <div class="card p-4 shadow-lg" style="max-width: 400px; width: 100%;">
            <h6 class="mb-0 text-center fs-3">Download  ID Card</h6>
                <hr>
            <form id="idCardForm" class="form">
                <div class="mb-3">
                    <label for="member_id" class="form-label">Member Id</label>
                    <input type="text" id="member_id" name="member_id" class="form-control" placeholder="Enter your phone number">
                </div>                
                <div class="col-12">
                    <button type="submit" class="btn btn-outline-success btn-lg rounded-0">Download Now</button>
                </div>
            </form>
            <div id="message" class="mt-3"></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('#idCardForm').submit(function (event) {
                event.preventDefault();
                $('#message').html('');
                $.ajax({
                    url: 'download_id_post.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        try {
                            let result = JSON.parse(response);
                            if (result.status === "success") {
                                $('#message').html('<div class="alert alert-success">' + result.message + '</div>');
                                window.location.href = 'id_card.php';
                            } else {
                                $('#message').html('<div class="alert alert-danger">' + result.message + '</div>');
                            }
                        } catch (e) {
                            $('#message').html('<div class="alert alert-danger">Invalid server response.</div>');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
