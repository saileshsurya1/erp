<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
  <link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#chqpndng,#chqrchk').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

            <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            
    <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                      <?php 
                                        $pndngassign_status='';
                                        $assignassign_status="";
                                          $recheckid="";
                                        $commhdid = array("327","18","328"); // Commercial Dept Approval IDs
                                          // Ashutosh=327   sisr sir = 18  Sambit=328
                                        $finempid = array("281","74","216"); // Financial Dept Approval IDs   
                                          // lalit sir =216    Bikash Sir=281   Sushant sir=74
                                        $finhdid = array("13","8");    // Financial Dept Approval IDs
                                          // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
                                        if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
                                          $pndngassign_status="0";
                                          //$assignassign_status="1";
                                          $assignassign_status="AND (x.assign_status='1' or x.assign_status='2')";
                                          $recheckid="4";
                                        }
                                        else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                                          $pndngassign_status="1";
                                          $assignassign_status="AND x.assign_status='2'";
                                          //$pndngassign_status=" AND x.`aprvl_status`= '1' ";
                                        }
                                      ?>
                                        <li><a href="#tab-primary-6" data-toggle="tab">
                                      <?php
                                        $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' and x.`recvdstatus`='2' AND x.`assign_status`='$pndngassign_status' order by x.`id` desc");
                                        $total_results = mysqli_num_rows($result);
                                      ?>
                                        My Pendings (<?php echo $total_results; ?>)</a></li>
                                        <li><a href="#tab-primary-7" data-toggle="tab">
                                                      
                                            <?php    
                                            $result = mysqli_query($con,"SELECT y.`chquniqnm`,x.*,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` AND x.`issuebank`=z.`id` AND x.`dprtmnt`=a.`id` AND x.`status`='1' AND x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' AND x.`recvdstatus`='2' AND x.`assign_status`='$recheckid' order by x.`id` desc");
                                            $total_results = mysqli_num_rows($result);
                                             ?>
                                        My Rechecks (<?php echo $total_results; ?>)</a></li>
                                  </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">

<div class="tab-pane fade" id="tab-primary-6">
  <div class="table-responsive">
      <table id="chqpndng" class="table table-striped table-hover table-bordered" width="100%">
        <thead>
           <tr>
              <th>Sl.No.</th>
              <th>Req no.</th>
              <th>CHQ No.</th>
              <th>Amount</th>
              <th>Issue Dt.</th>
              <th>CHQ Type</th>
              <th>Party/Client</th>
              <th>Cheque Status</th>
              <th>Assign Status</th>
              <th>Operations</th>
            </tr>  
        </thead>
        <tbody>
<?php  
$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' and x.`recvdstatus`='2' AND x.`assign_status`='$pndngassign_status' order by x.`id` desc");
  $total_results = mysqli_num_rows($result);

  //$aprvrid = array("215","287","72","328"); // Approval IDs          
  if($total_results>0){

$st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
            <td><?php  echo $st; ?></td>
            <td>
                <?php echo $fetch->chquniqnm; ?>
            </td>
            <td><?php  echo $fetch->chqno; ?></td>
            <td><?php  echo $fetch->amount; ?></td>
            <td><?php  echo $fetch->issuedate; ?></td>
            <td><?php echo $fetch->chqtyp; ?></td>
            <td><?php 
              if($fetch->prps_typ==0){
                echo $fetch->party_other_nm;
            }else{
              $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
              $res = mysqli_query($con, $sql);
              $fthsplr = mysqli_fetch_object($res);
              $suplrnm=$fthsplr->supplier_name;
              echo $suplrnm;
            } ?></th>
            <th>
              <?php 
                if($fetch->approvestatus=='0'){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?>
            </th>
            <th>
              <?php
                if($fetch->assign_status==0){ echo "<span style='color:blue'>Pending</span>"; }else if($fetch->assign_status==1){ echo "<span style='color:orange'> Submitted</span>"; }else if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel</span>"; }else if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck</span>"; }else{ echo "<span style='color:green'>Assigned</span>"; } ?>
            </th>
            <td>
              <?php
                if($fetch->assign_status==0){  ?>
                  <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                 
                 <!-- <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>--><!-- 
                  <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                <?php
                }else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                  <!-- <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> -->
                  <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View & Approve</b></a>
                <?php
                }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                  <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                <?php } ?>
            </td>
          </tr>               
    <?php $st++; 
        }
  } ?>
        
      </tbody>
  </table>
</div>
</div>




<div class="tab-pane fade" id="tab-primary-7">
  <div class="table-responsive">
      <table id="chqrchk" class="table table-striped table-hover table-bordered" width="100%">
        <thead>
           <tr>
              <th>Sl.No.</th>
              <th>Req no.</th>
              <th>CHQ No.</th>
              <th>Amount</th>
              <th>Issue Dt.</th>
              <th>CHQ Type</th>
              <th>Party/Client</th>
              <th>Cheque Status</th>
              <th>Assign Status</th>
              <th>Operations</th>
            </tr>  
        </thead>
        <tbody>
<?php  
$result = mysqli_query($con,"SELECT y.`chquniqnm`,x.*,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` AND x.`issuebank`=z.`id` AND x.`dprtmnt`=a.`id` AND x.`status`='1' AND x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' AND x.`recvdstatus`='2' AND x.`assign_status`='$recheckid' order by x.`id` desc");

  $total_results = mysqli_num_rows($result);

$st=1;
        while($fetch=mysqli_fetch_object($result))
        { 
          $id=$fetch->id; ?>
          <tr>
            <td><?php  echo $st; ?></td>
            <td>
                <?php
                echo $fetch->chquniqnm;
                ?>
            </td>
            <td><?php  echo $fetch->chqno; ?></td>
            <td><?php  echo $fetch->amount; ?></td>
            <td><?php  echo $fetch->issuedate; ?></td>
            <td><?php echo $fetch->chqtyp; ?></td>
            <td><?php 
              if($fetch->prps_typ==0){
                echo $fetch->party_other_nm;
            }else{
              $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
              $res = mysqli_query($con, $sql);
              $fthsplr = mysqli_fetch_object($res);
              $suplrnm=$fthsplr->supplier_name;
              echo $suplrnm;
            } ?></th>
            <th>
              <?php 
                if($fetch->approvestatus=='0'){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?>
            </th>
            <th>
              <?php
                if($fetch->assign_status==0){ echo "<span style='color:blue'>Pending</span>"; }else if($fetch->assign_status==1){ echo "<span style='color:orange'> Submitted</span>"; }else if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel</span>"; }else if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck</span>"; }else{ echo "<span style='color:green'>Assigned</span>"; } ?>
            </th>
            <td>
              <?php
                 if($fetch->assign_status==4){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                   <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> 
                   <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
                <?php
                } ?>



              <?php
                if($fetch->assign_status==0){  ?>
                  <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                  <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a><!-- 
                  <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                <?php
                }else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                  <!-- <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> -->
                  <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View & Approve</b></a>
                <?php
                }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                  <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                <?php } ?>
            </td>
          </tr>               
    <?php $st++; 
        }
  ?>
        
      </tbody>
  </table>
</div>
</div>
                                </div>
                            </div>
                        </div>
          <!-- uy -->
          <!-- /.table-responsive -->
                </div>
              <!-- panel body ends-->
                     </div>
                </div>
            </div>
<!-- /row ends here -->