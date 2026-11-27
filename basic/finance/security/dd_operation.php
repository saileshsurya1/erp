<?php include("../../config.php"); ?>     
<?php if(isset($_POST['orgalive'])){
   $orgidl= $_POST['orgalive'];
?>  
<div class="panel panel-default">
   <div class="panel-heading">
      <label>Total Amount:<font color='Red'><b><span id="totlv"></span></b></font></label>
      <a href="downloadddl.php?orgnl=<?php echo $orgidl; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
      <div class="table-responsive">
         <table class="table table-striped" id='livedd' style="width:100%;" border='2'>
            <thead>
               <tr style="background-color:#e0dbdb;">
                  <th>#</th>
                  <th>Organisation</th>
                  <th>DD No</th>
                  <th>DD Date</th>
                  <th>DD Exp Date</th>
                  <th>DD Amount</th>
                  <th>Beneficiary</th>
                  <th>Payable Branch</th>
                  <th>Bank Name</th>
                  <th>Account No.</th>
                  <th>Raised By</th>
                  <th>Status</th>
                  <th>Operations</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $tdatel= date('Y-m-d');
                     $result = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `status`='2' AND `orgns_dd`='$orgidl' AND `ddexpr_date` >= '$tdatel' ORDER BY `id` DESC"); 
                     $i=1;
                     while($fetch=mysqli_fetch_object($result))
                     {?>             
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php 
                     $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                     $ftporg= mysqli_fetch_object($orgp);
                     
                     echo $ftporg->organisation; 
                     ?></td>
                  <td><?php echo $fetch->dd_no; ?></td>
                  <td><?php echo $fetch->dd_date; ?></td>
                  <td>
                     <?php echo $fetch->ddexpr_date; ?>  
                  </td>
                  <td class="ltol"><?php echo $fetch->dd_amt; ?></td>
                  <td><?php echo $fetch->benfry_dd; ?></td>
                  <td><?php echo $fetch->pbranch_dd; ?></td>
                  <td><?php echo $fetch->dd_banknm; ?></td>
                  <td><?php echo $fetch->dd_accntno; ?></td>
                  <td><?php 
                     $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                     $fetche= mysqli_fetch_object($emps);
                     
                     echo $fetche->fullname;
                      ?></td>
                  <td><?php echo "Live"; ?></td>
                  <td><a href="viewdd_reg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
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
      <label>Total Amount:<font color='Red'><b><span id="ctotalv"></span></b></font></label>
      <a href="downloaddcl.php?orgcl=<?php echo $orgnicls; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
      <div class="table-responsive">
         <table class="table table-striped" id='closedd' style="width:100%;" border='2'>
            <thead>
               <tr style="background-color:#e0dbdb;">
                  <th>#</th>
                  <th>Organisation</th>
                  <th>DD No</th>
                  <th>DD Date</th>
                  <th>DD Exp Date</th>
                  <th>DD Amount</th>
                  <th>Beneficiary</th>
                  <th>Payable Branch</th>
                  <th>Bank Name</th>
                  <th>Account No.</th>
                  <th>Raised By</th>
                  <th>Status</th>
                  <th>Operations</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $tdatel= date('Y-m-d');
                  $result1 = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE (`status`='2' and `ddexpr_date` < '$tdatel') or (`status`='5' or `status`='10' or `status`='11') AND `orgns_dd`='$orgnicls' ORDER BY `id` DESC");
                  $i=1;
                  while($fetchcl=mysqli_fetch_object($result1))
                  {?>             
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php 
                     $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetchcl->orgns_dd'");
                     $ftporg= mysqli_fetch_object($orgp);
                     
                     echo $ftporg->organisation; 
                     ?></td>
                  <td><?php echo $fetchcl->dd_no; ?></td>
                  <td><?php echo $fetchcl->dd_date; ?></td>
                  <td>
                     <?php echo $fetchcl->ddexpr_date; ?>  
                  </td>
                  <td class="ctol"><?php echo $fetchcl->dd_amt; ?></td>
                  <td><?php echo $fetchcl->benfry_dd; ?></td>
                  <td><?php echo $fetchcl->pbranch_dd; ?></td>
                  <td><?php echo $fetchcl->dd_banknm; ?></td>
                  <td><?php echo $fetchcl->dd_accntno; ?></td>
                  <td><?php 
                     $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchcl->created_by'");
                     $fetche= mysqli_fetch_object($emps);
                     
                     echo $fetche->fullname;
                      ?></td>
                  <td>
                     <?php 
                        if($fetchcl->status == 10){
                           echo "Cancelled";
                        }elseif($fetchcl->status == 5){ 
                            echo "Encashed";
                        }elseif($fetchcl->status == 11){
                           echo "Withdraw";
                        }else{
                           echo "closed/Expired";
                        }
                     ?>
                  </td>
                  <td>  <a onClick="window.open('vwdd_reg.php?id=<?php echo $fetchcl->id; ?>', '_blank','width=700,height=500,top=50,left=350')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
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