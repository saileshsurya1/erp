<?php include("../../config.php"); ?>     
<?php if(isset($_POST['orgalive'])){
   $orgidl= $_POST['orgalive'];
   ?>  
<div class="panel panel-default">
   <div class="panel-heading">
      <label>Total Amount:<font color='Red'><b><span id="totlv"></span></b></font></label>
      <a href="downloadbglv.php?orgnl=<?php echo $orgidl; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
      <div class="table-responsive">
         <table class="table table-striped" id='livebg' style="width:100%;" border='2'>
            <thead>
               <tr style="background-color:#e0dbdb;">
                  <th>#</th>
                  <th>Organisation</th>
                  <th>BG Date</th>
                  <th>Doc No</th>
                  <th>Doc Date</th>
                  <th>Amount</th>
                  <th>Bank</th>
                  <th>Expiry</th>
                  <th>Issued To</th>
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
                        $result = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `status`='2' AND `orgnstion`='$orgidl' ORDER BY `id` DESC"); 
                  
                  
                     
                     $i=1;
                     while($fetch=mysqli_fetch_object($result))
                     {
                                      
                           
                     ?>             
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php 
                     $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                        $ftporg= mysqli_fetch_object($orgp);
                     
                     echo $ftporg->organisation; 
                      ?></td>
                  <td><?php echo $fetch->bgpreprd_dt; ?></td>
                  <td><?php echo $fetch->bgdoc_no; ?></td>
                  <td><?php echo $fetch->bgd_dt; ?></td>
                  <td class="lvtol">
                     <?php echo $fetch->bg_amnt; ?>  
                  </td>
                  <td><?php echo $fetch->bg_bnknm; ?></td>
                  <td><?php echo $fetch->bgexpr_dt; ?></td>
                  <td><?php echo $fetch->isuedto; ?></td>
                  <td><?php 
                     $bds=$fetch->state_bg;
                     
                     $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                     
                     $fetchst = mysqli_fetch_object($sqry);
                     
                     echo $fetchst->sname;
                     
                      ?></td>
                  <td><?php 
                     $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                     $fetche= mysqli_fetch_object($emps);
                     
                     echo $fetche->fullname;
                      ?></td>
                  <td><?php echo $fetch->dept_bg; ?></td>
                  <td><?php echo "Live"; ?></td>
                  <td><a href="viewreg_bg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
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
   
   $orgnicls = $_POST['orgclose'];
   
   
   ?>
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
                  <th>Organisation</th>
                  <th>BG Date</th>
                  <th>Doc No</th>
                  <th>Doc Date</th>
                  <th>Amount</th>
                  <th>Bank</th>
                  <th>Expiry</th>
                  <th>Issued To</th>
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
                        $result1 = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE (`status`='3' OR `status`='4' OR `status`='5' OR `status`='10') or ('$tdatel' >= `bgexpr_dt` AND `status`='2') AND `orgnstion`='$orgnicls' ORDER BY `id` DESC");
                     $i=1;
                     while($fetchcl=mysqli_fetch_object($result1))
                     {?>             
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php 
                     $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgnicls'");
                    $ftporg= mysqli_fetch_object($orgp);
                     
                     echo $ftporg->organisation; 
                      ?></td>
                  <td><?php echo $fetchcl->bgpreprd_dt; ?></td>
                  <td><?php echo $fetchcl->bgdoc_no; ?></td>
                  <td><?php echo $fetchcl->bgd_dt; ?></td>
                  <td class="clstol">
                     <?php echo $fetchcl->bg_amnt; ?>  
                  </td>
                  <td><?php echo $fetchcl->bg_bnknm; ?></td>
                  <td><?php echo $fetchcl->bgexpr_dt; ?></td>
                  <td><?php echo $fetchcl->isuedto; ?></td>
                  <td><?php 
                     $bds=$fetchcl->state_bg;
                     
                     $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                     
                     $fetchst = mysqli_fetch_object($sqry);
                     
                     echo $fetchst->sname;
                     
                      ?></td>
                  <td><?php 
                     $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcl->created_by'");
                     $fetche= mysqli_fetch_object($emps);
                     
                     echo $fetche->fullname;
                      ?></td>
                  <td><?php echo $fetchcl->dept_bg; ?></td>
                  <td>
                     <?php 
                     if($fetchcl->status == 3){ 
                         echo "Used";
                     }elseif($fetchcl->status == 4){ 
                         echo "Returned";
                     }elseif($fetchcl->status == 5){
                          echo "Enchased";
                     }elseif($fetchcl->status == 10){
                          echo "Cancelled";
                     }elseif($fetchcl->status == 2 || '$tdatel' >= `$fetchcl->bgexpr_dt`){
                          echo "Expired";
                     }
                     ?>
                  </td>
                  <td><a href="viewreg_bg.php?id=<?php echo $fetchcl->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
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