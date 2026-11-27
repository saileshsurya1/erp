<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('conditionsformatrix.php'); ?>
<?php include('functions.php'); ?>
<?php
$pndngassign_status='';
  $assignassign_status="";
  $recheckid="";
  $fstadm_apvlstg = array("52"); // First Stage Approval IDs
                          // Uttam Kumar Mishra=52 
  //$purchase_hedid = array("82"); // Purchase Dept Head Approval IDs
  ////////Purchase Dept Head Approval IDs /////////
  $get_purchs_hdid= mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `department_id`='10' AND `hierarchy_level`='1' ");
  while($ftch_purchs_hdid = mysqli_fetch_object($get_purchs_hdid)){
    if($ftch_purchs_hdid->ref_id=='0'){
      $get_prhedempid= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftch_purchs_hdid->emp_name' AND status='1' ");
      $ftch_prhedempid = mysqli_fetch_object($get_prhedempid);
      $purchase_hedid = $ftch_prhedempid->id;

    }else{
      $get_prhed_msempid= mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `emp_id`='$ftch_purchs_hdid->ref_id' AND status='1' ");
      $ftch_prhed_msempid = mysqli_fetch_object($get_prhedempid);
       $purchase_hedid = $ftch_prhed_msempid->emp_id;
    }
  }
  //echo $aprvrid;
  ///////////////Purchase Dept Head Approval IDs //////////////   
  
  if (in_array($_SESSION['ERP_SESS_ID'], $fstadm_apvlstg)) {
    $pndngassign_status="0";
    $assignassign_status="AND (x.assign_status='1')";
    $recheckid="4";
  }
  else if ($_SESSION['ERP_SESS_ID']==$purchase_hedid) {
    $pndngassign_status="1";
    $assignassign_status="AND x.assign_status='2'";
  }
  ?>
<!-- Data tables-->
  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
  <link href="../css/startmin.css" rel="stylesheet">


<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#chqrchk,#chqecr').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>


  <div class ="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
            
    <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li><a href="#tab-primary-6" data-toggle="tab">My Pendings (<?php echo chqAsgnPdng($con,$pndngassign_status); ?>)</a></li>
              </ul>
            </div>
          </div>
                            <div class="panel-body">
                              <div class="tab-content">

<div class="tab-pane fade in active" id="tab-primary-6">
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
                            $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`assign_status`='$pndngassign_status' ORDER BY x.`id` DESC");
                            $total_results = mysqli_num_rows($result);        
                            if($total_results>0){
                            $st=1;
                              while($fetch=mysqli_fetch_object($result))  
                              { $id=$fetch->id; ?>
                                <tr>
                                  <td><?php echo $st; ?></td>
                                  <td><?php echo $fetch->chquniqnm; ?> </td>
                                  <td><?php echo $fetch->no_ofchq; ?></td>
                                  <td><?php echo $fetch->amount; ?></td>
                                  <td><?php echo $fetch->issuedate; ?></td>
                                  <td><?php echo $fetch->chqtyp; ?></td>
                                  <th>
                                    <?php 
                                    if($fetch->prps_typ==0){
                                      echo $fetch->party_other_nm;
                                    }else{
                                      $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                      $res = mysqli_query($con, $sql);
                                      $fthsplr = mysqli_fetch_object($res);
                                      $suplrnm=$fthsplr->supplier_name;
                                      echo $suplrnm;
                                    } ?>
                                  </th>
                                  <th>
                                    <?php 
                                    if($fetch->approvestatus=='1'){ echo "<span style='color:green'> Live </span>"; } ?> 
                                  </th>
                                  <th>
                                    <?php
                                    if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                    if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                    if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                    if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck </span>"; }
                                    if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                  </th>
                                  <td>
                                    <?php
                                    if($fetch->assign_status==0){  ?>
                                      <a href="../finance/cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                                       
                                      <!-- <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>--><!-- 
                                      <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                    <?php
                                    }else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                                      <!-- <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> -->
                                      <a href="../finance/cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View & Approve</b></a>
                                    <?php
                                    }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                                      <a href="../finance/cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                    <?php 
                                    } ?>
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
      <table id="chqecr" class="table table-striped table-hover table-bordered" width="100%">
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
            <td><?php echo $fetch->chqno; ?></td>
            <td><?php echo $fetch->amount; ?></td>
            <td><?php echo $fetch->issuedate; ?></td>
            <td><?php echo $fetch->chqtyp; ?></td>
            <td><?php 
              if($fetch->prps_typ==0){
                echo $fetch->party_other_nm;
            }else{
              $sql = "SELECT `supplier_name` FROM prj_supplier where `status`='1' and `id`='$fetch->party_rl_nm' ";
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
