<?php include("../config.php"); ?>
<?php
   if(isset($_POST['orga'])) {
       $orgidc= $_POST['orga'];?>  
<div class="panel panel-default">
   <div class="panel-heading">
      <label>Total Amount:<font color='Red'><b><span id="sumactval"></span></b></font></label>
      <a href="downloadfdr.php?orgcl=<?php echo $orgidc; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
      <div class="table-responsive">
         <table class="table table-striped" id='alfd' style="width:100%;" border='2'>
            <thead>
               <tr style="background-color:#e0dbdb;">
                  <th>#</th>
                  <th>FD Date</th>
                  <th>FD No</th>
                  <th>FD Amount</th>
                  <th>Bank Ac</th>
                  <th>Bank Name</th>
                  <th>Exp Date</th>
                  <th>Lien</th>
                  <th>Raised By</th>
                  <th>Status</th>
                  <th>Operations</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $today = date("Y-m-d");
                  //$result = mysqli_query($con, "SELECT x.*,y.*, x.`id` AS `fdid` FROM `fin_fddtls` x, `fin_fdregister_status` y WHERE x.`id`=y.`fd_id` AND  (x.`status`='5' or y.`status`='10') And fdexpr_date > $today AND x.`orgnist`='$orgidc' ORDER BY x.`id` DESC");
                  $result = mysqli_query($con, "SELECT x.* FROM `fin_fddtls` x WHERE (x.`status`='5' or x.`status`='10') And fdexpr_date > $today AND x.`orgnist`='$orgidc' ORDER BY x.`id` DESC");
                  $i=1;
                  while($fetch=mysqli_fetch_object($result))
                  {                       
                  ?>             
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->fd_date; ?></td>
                  <td><?php echo $fetch->fd_no; ?></td>
                  <td class="ctol"><?php echo $fetch->fd_amt; ?></td>
                  <td><?php echo $fetch->accntno; ?></td>
                  <td><?php echo $fetch->fd_banknm; ?></td>
                  <td><?php echo $fetch->fdexpr_date; ?></td>
                  <td><?php echo $fetch->fd_lien; ?></td>
                  <td>
                     <?php 
                        $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetchemp = mysqli_fetch_object($sqlrby);
                        echo $fetchemp->fullname;
                         ?>
                  </td>
                  <td>
                     <?php 
                        if($fetch->status == 10){
                           echo "Cancel";
                           } 
                           elseif($fetch->status == 5){ 
                            echo "Encashed";
                           }
                     ?>
                  </td>
                  <td>
                     <!-- <a onClick="window.open('view_regv.php?id=<?php //echo $fetch->fdid; ?>', '_blank','width=700,height=500,top=50,left=350')" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a> -->
                     <a href="vwregstfd.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                  </td>
               </tr>
               <?php  $i++;} ?>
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
   if(isset($_POST['organisation'])) {
   
       $orgid= $_POST['organisation'];
       ?>        
<div   class="panel panel-default">
   <div class="panel-heading">
      <label>Total Amount:<font color='Red'><b><span id="sumval"></span></b></font></label>
      <a href="dwnloadlrg.php?orglv=<?php echo $orgid; ?>" class="btn btn-warning btn-xs" style="text-decoration:none; float: right;" target="_blank"><b>Download</b></a>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
      <div class="table-responsive">
         <table class="table table-striped" id='alfd' style="width:100%;" border='2'>
            <thead>
               <tr style="background-color:#e0dbdb;">
                  <th>#</th>
                  <th>FD Date</th>
                  <th>FD No</th>
                  <th>FD Amount</th>
                  <th>Bank Ac</th>
                  <th>Bank Name</th>
                  <th>Exp Date</th>
                  <th>Lien</th>
                  <th>Raised By</th>
                  <th>Status</th>
                  <th>Operations</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $result = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `status`='2' AND `orgnist`='$orgid' ORDER BY `id` DESC"); 
                  
                  $i=1;
                  while($fetch=mysqli_fetch_object($result)){?>                 
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->fd_date; ?></td>
                  <td><?php echo $fetch->fd_no; ?></td>
                  <td class="tol"><?php echo $fetch->fd_amt; ?></td>
                  <td><?php echo $fetch->accntno; ?></td>
                  <td><?php echo $fetch->fd_banknm; ?></td>
                  <td><?php echo $fetch->fdexpr_date; ?></td>
                  <td><?php echo $fetch->fd_lien; ?></td>
                  <td><?php 
                     $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                     $fetchemp = mysqli_fetch_object($sqlrby);
                     echo $fetchemp->fullname;
                      ?></td>
                  <td>
                     <?php
                        echo "Live";
                        
                        ?>
                  </td>
                  <td><a href="vwregstfd.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>
               </tr>
               <?php   $i++;} ?>
            </tbody>
         </table>
      </div>
      <!-- /.table-responsive -->
   </div>
   <!-- /.panel-body -->
</div>
<?php } ?>