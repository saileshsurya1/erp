<?php include("../../config.php"); ?>     
<?php 
    if(isset($_POST['orgnemdlv'])){
        $orgidl= $_POST['orgnemdlv'];?>  
        <div class="panel panel-default">
            <div class="panel-heading">
                <label>Total Amount:<font color='Red'><b><span id="totlv"></span></b></font></label>
                <a href="downloademdlv.php?orgnl=<?php echo $orgidl; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped" id='livebg' style="width:100%;" border='2'>
                        <thead>
                            <tr style="background-color:#e0dbdb;">
                                <th>#</th>
                                <th>EMD Name</th>
                                <th>Organisation</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Tender No</th>
                                <th>State</th>
                                <th>Prepared By</th>
                                <th>Dept.</th>
                                <th>Status</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $tdatel= date('Y-m-d');
                                    $result = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `status`='2' AND `orgnstion`='$orgidl' ORDER BY `id` DESC");
                                    $i=1;
                                   while($fetch=mysqli_fetch_object($result))
                                   {?>             
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo "EMD".$fetch->id; ?></td>
                                <td><?php 
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                       $ftporg= mysqli_fetch_object($orgp);
                                    
                                    echo $ftporg->organisation; 
                                     ?></td>
                                <td><?php echo $fetch->emdpreprd_dt; ?></td>
                                <td class="lvtol">
                                    <?php echo $fetch->emd_amnt; ?>  
                                </td>
                                <td>
                                    <?php 
                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->emd_tender_no'");
                                    $tendorg= mysqli_fetch_object($tend);
                                    if(!empty($tendorg->tndrnum)){echo $tendorg->tndrnum;}else{ echo "Not Available";} ?>  
                                </td>
                                <td><?php 
                                    $bds=$fetch->state_emd;
                                    
                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                    
                                    $fetchst = mysqli_fetch_object($sqry);
                                    
                                    echo $fetchst->sname;
                                    
                                     ?></td>
                                <td><?php 
                                    $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                    $fetche= mysqli_fetch_object($emps);
                                    
                                    echo $fetche->fullname;
                                     ?></td>
                                <td><?php 
                                    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    echo $getnmdprts->department; ?></td>
                                <td><?php echo "Live"; ?></td>
                                <td><a href="viewreg_emd.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                </td>
                            </tr>
                            <?php  $i++;}  ?>
                        </tbody>
                    </table>
                </div>
                <!-- /.table-responsive -->
            </div>
            <!-- /.panel-body -->
        </div>
<!-- /.panel -->
<?php } ?>
<?php
    if(isset($_POST['orgclose'])){
        $orgnicls = $_POST['orgclose'];?>
        <div class="panel panel-default">
            <div class="panel-heading">
                <label>Total Amount:<font color='Red'><b><span id="ctotal"></span></b></font></label>
                <a href="downloadbgcls.php?orgcl=<?php echo $orgnicls; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped" id='closebg' style="width:100%;" border='2'>
                        <thead>
                            <tr style="background-color:#e0dbdb;">
                                <th>#</th>
                                <th>EMD Name</th>
                                <th>Organisation</th>
                                <th> Date</th>
                                <th>Amount</th>
                                <th>Tender No</th>
                                <th>State</th>
                                <th>Prepared By</th>
                                <th>Dept.</th>
                                <th>Status</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $tdatel= date('Y-m-d');
                                $result1 = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE (`status`='4' or `status`='5' or `status`='3' or `status`='10') AND `orgnstion`='$orgnicls' ORDER BY `id` DESC");
                                $i=1;
                                   while($fetchcl=mysqli_fetch_object($result1))
                                   {?>             
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo "EMD".$fetchcl->id; ?></td>
                                <td><?php 
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetchcl->orgnstion'");
                                       $ftporg= mysqli_fetch_object($orgp);
                                        echo $ftporg->organisation; 
                                     ?>
                                </td>
                                <td><?php echo $fetchcl->emdpreprd_dt; ?></td>
                                <td class="clstol">
                                    <?php echo $fetchcl->emd_amnt; ?>  
                                </td>
                                <td>
                                    <?php 
                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetchcl->emd_tender_no'");
                                    $tendorg= mysqli_fetch_object($tend);
                                    if(!empty($tendorg->tndrnum)){echo $tendorg->tndrnum;}else{ echo "Not Available";} ?>  
                                </td>
                                <td><?php 
                                    $bds=$fetchcl->state_emd;
                                    
                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                    
                                    $fetchst = mysqli_fetch_object($sqry);
                                    
                                    echo $fetchst->sname;
                                    
                                     ?></td>
                                <td><?php 
                                    $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcl->created_by'");
                                    $fetche= mysqli_fetch_object($emps);
                                    
                                    echo $fetche->fullname;
                                     ?></td>
                                <td><?php 
                                    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetchcl->dept_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    echo $getnmdprts->department; ?></td>
                                <td><?php 
                                    if($fetchcl->status == 3){ 
                                        echo "Used";
                                    }elseif($fetchcl->status == 4){ 
                                        echo "Returned";
                                    }elseif($fetchcl->status == 5){
                                         echo "Encashed";
                                    }elseif($fetchcl->status == 10){
                                         echo "Cancelled";
                                    }
                                ?></td>
                                <td><a href="viewreg_emd.php?id=<?php echo $fetchcl->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                </td>
                            </tr>
                            <?php $i++;} ?>
                        </tbody>
                    </table>
                </div>
                <!-- /.table-responsive -->
            </div>
            <!-- /.panel-body -->
        </div>
<!-- /.panel -->
<?php 
    }
    
     ?>