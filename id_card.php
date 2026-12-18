<?php
session_start();
if (!isset($_SESSION['card_id'])) {
    header("Location: download_id.php");
    exit;
}
?>
<?php
include 'layout/header.php';
?>
<?php
    include 'connection.php';
    $id = $_SESSION['card_id'];
    $sql = "Select * from id_card where id=$id";
    $data = mysqli_query($conn,$sql);
    if(mysqli_num_rows($data)>0){
        $result = mysqli_fetch_assoc($data);
    }
    ?>
<div class="d-flex justify-content-center mb-2 ">
    <button id="btn-generate" onclick="Convert_HTML_To_PDF();" class=" px-2 rounded"> Print</button>
</div>
<div class="id_card" id="pdf-content">
    <div class="id-card_image">
        <img src="profile/<?= $result['profile_image']?>">
    </div>
    <div class="member_id"><?= $result['member_id']?></div>
    <div class="dob"><?= $result['dob']?></div>
    <div class="phone_number"><?= $result['mobile']?></div>
    <div class="email_id"><?= $result['email']?></div>
    <div class="joining_date"><?= $result['joining_date']?></div>
    <div class="expariy_date"><?= $result['expiry_date']?></div>
    <div class="address">Techsima Solution private limited</div>
</div>

<script
	src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        window.jsPDF = window.jspdf.jsPDF;
        function Convert_HTML_To_PDF() {
            var elementHTML = document.querySelector("#pdf-content");
            html2canvas(elementHTML).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                var doc = new jsPDF();
                doc.addImage(imgData, 'PNG', 15, 18, 180, 0);
                doc.save('sports-certificate.pdf');
            });
        }
    </script>
</body>

</html>