<?php
include 'layout/header.php';
?>
<div class="main-panel"   style="overflow:auto">
    <div class="content">
        <div class="container-fluid" >
            <h4 class="page-title">Certificate</h4>
                <table class="table  table-striped border border-4">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Member Id</th>
                        <th scope="col">Date Of Birth</th>
                        <th scope="col">Email</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Joining Date</th>
                        <th scope="col">Expiry Date</th>
                        <th scope="col">Profile</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "Select * from id_card";
                        $data = mysqli_query($conn,$sql);
                        if(mysqli_num_rows($data)>0){
                            while($row=mysqli_fetch_assoc($data)){
                        ?>
                        <tr>
                            <th scope="row"><?= $row['id']?></th>
                            <td><?= $row['member_id']?></td>
                            <td><?= $row['dob']?></td>
                            <td><?= $row['email']?></td>
                            <td><?= $row['mobile']?></td>
                            <td><?= $row['joining_date']?></td>
                            <td><?= $row['expiry_date']?></td>
                            <td><img width="50px" height="50px" src="../profile/<?= $row['profile_image']?>" alt=""></td>
                            <td><?= $row['status']?></td>
                            <td><?= $row['created_at']?></td>
                            <td class="d-flex">
                                <a href="action.php?type=iddel&id=<?= $row['id']?>">
                                    <i class="fa fa-trash text-danger p-1" style="font-size:20px"></i>
                                </a>
                                <a href="id-edit.php?id=<?= $row['id']?>">
                                    <i class="fa fa-edit text-success p-1" style="font-size:20px"></i>
                                </a>
                                <?php if($row['status']=='pending'){?>
                                <a href="action.php?type=idapp&id=<?= $row['id']?>">
                                    <i class="fa fa-check-circle text-success p-1" style="font-size:20px"></i>
                                </a>
                                <a href="action.php?type=idrej&id=<?= $row['id']?>">
                                    <i class="fa fa-times-circle text-danger p-1" style="font-size:20px"></i>
                                </a>
                                <?php }?>
                            </td>
                        </tr>
                        <?php   
                            }
                        }
                        ?>
                    </tbody>
                </table>              
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<?php
include('layout/footer.php');
?>