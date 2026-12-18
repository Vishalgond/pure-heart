<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pure Heart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-white">
    <header class="container">
        <div class="form-header d-flex justify-content-between align-items-center">
                <div class="download-btn">
                    <?php
                        if($_SERVER['PHP_SELF']=="/certificate_game/download_certificate.php"){
                    ?>
                     <a  class="btn btn-outline-success text-uppercase me-3 my-2" href="index.php">Apply Certificate</a>
                     <?php
                        }elseif($_SERVER['PHP_SELF']=="/certificate_game/index.php"){ ?>
                            <a  class="btn btn-outline-success text-uppercase me-3 my-2" href="download_certificate.php">Download Certificate</a>
                    <?php
                        }
                     ?>
                </div>
                    
                </div>                

</header>