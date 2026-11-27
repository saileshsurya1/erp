<?php include("../config.php"); ?>     
<?php 
    if(isset($_POST['orgnspbglv'])){
        $orgidl= $_POST['orgnspbglv'];?>  
        <div class="panel panel-default">
            <div class="panel-heading">
                <label>Total Amount:<font color='Red'><b><span id="totlv"></span></b></font></label>
                <a href="downloadspbglv.php?orgnl=<?php echo $orgidl; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped" id='livebg' style="width:100%;" border='2'>
                        <thead>
                            <tr style="background-color:#e0dbdb;">
                                <th>#</th>
                                <th>SPBG NO.</th>
                                <th>Organisation</th>
                                <th>Tender No</th>
                                <th>State</th>
                                <th>Dept</th>
                                <th>Amount</th>
                                <th>R. Date</th>
                                <th>Status</th>
                                <th>View & Operate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $tdatel= date('Y-m-d');
                                    $result = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE `finalspbg_status`='0' AND `scnds_aprvl`='2' AND `status`='1' AND `orgnstion`='$orgidl' AND `return_dt` > '$tdatel' ORDER BY `id` DESC");
                                    $i=1;
                                   while($fetch=mysqli_fetch_object($result))
                                   {?>             
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo "SPBG".$fetch->id; ?></td>
                                <td><?php 
                                $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                   $ftporg= mysqli_fetch_object($orgp);
                                
                                echo $ftporg->organisation; 
                                 ?></td>
                                <td><?php 
                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->spbg_tender_no'");
                                    $fted= mysqli_fetch_object($tend);
                                    echo $fted->tndrnum; 
                                     ?></td>
                                <td><?php 
                                    $bds=$fetch->state_spbg;
                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                    $fetchst = mysqli_fetch_object($sqry);
                                    echo $fetchst->sname;
                                 ?></td>
                                <td>
                                    <?php  
                                    $deptid = $fetch->dept_spbg;
                                    $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                    $fetchst = mysqli_fetch_object($sqry);
                                    echo $fetchst->department; 
                                    ?>
                                </td>
                                <td class="lvtol"><?php echo $fetch->spbg_amnt; ?></td>
                                <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                <td><?php echo "Live"; ?></td>
                                <td><a href="viewspbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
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
                <a href="downloadspbgcls.php?orgcl=<?php echo $orgnicls; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped" id='closebg' style="width:100%;" border='2'>
                        <thead>
                            <tr style="background-color:#e0dbdb;">
                                 <th>#</th>
                                <th>SPBG NO.</th>
                                <th>Organisation</th>
                                <th>Tender No</th>
                                <th>State</th>
                                <th>Dept</th>
                                <th>Amount</th>
                                <th>R. Date</th>
                                <th>Status</th>
                                <th>View & Operate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $tdatel= date('Y-m-d');
                                $result1 = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE `scnds_aprvl`='2' AND `finalspbg_status`='1' AND `status`='1' AND `orgnstion`='$orgnicls' ORDER BY `id` DESC");
                                $i=1;
                                   while($fetchcl=mysqli_fetch_object($result1))
                                   {?>             
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo "SPBG".$fetch->id; ?></td>
                                <td><?php 
                                $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                   $ftporg= mysqli_fetch_object($orgp);
                                
                                echo $ftporg->organisation; 
                                 ?></td>
                                <td><?php 
                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->spbg_tender_no'");
                                       $fted= mysqli_fetch_object($tend);
                                    echo $fted->tndrnum; 
                                     ?></td>
                                <td><?php 
                                    $bds=$fetch->state_spbg;
                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                    $fetchst = mysqli_fetch_object($sqry);
                                    echo $fetchst->sname;
                                 ?></td>
                                <td>
                                    <?php  
                                    $deptid = $fetch->dept_spbg;
                                    $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                    $fetchst = mysqli_fetch_object($sqry);
                                    echo $fetchst->department; 
                                    ?>
                                </td>
                                <td class="lvtol"><?php echo $fetch->spbg_amnt; ?></td>
                                <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                <td><?php echo "Closed"; ?></td>
                                <td><a href="viewspbg.php?id=<?php echo $fetchcl->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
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