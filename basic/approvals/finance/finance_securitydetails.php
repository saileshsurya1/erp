<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php');
include_once('../../approvalmatrixfunction.php'); 
?>
<?php include('../functions.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

<?php if($_GET['type'] == 'FD'){
   $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_fddtls";
    $histrytable = "fin_fd_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $tblid = 'id';
    $dtlsrefidcol = "fd_id";
    $dtlsstatuscol = "check_status";
    $url = "finance/security/allfd.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,$sub_prjvar='',$crt_empid='',$historytable='', $typefield = "",$typevalue="",$histrytable,$dtlsrefidcol,$created_by,$dtlsstatuscol,$tblid);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-primary">
                    <div class="panel-heading clearfix">
                        <ul class="nav nav-tabs">
                            <li class="active"><a style="color: #0a0a0a;" data-toggle="tab" aria-expanded="true">My
                                    Pendings(<?php echo $pcount; ?>)<span class="badge"></a></li>
                        </ul>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table table-striped table-bordered table-hover" width="100%" id="mypend">
                            <thead class="bg-dark">
                                <tr style=" background-color:#ADD8E6">
                                    <th class="text-center" id="sl_no">Sl No.</th>
                                    <th class="text-center" id="fd_date">FD Date</th>
                                    <th id="fd_no">FD No</th>
                                    <th id="fd_amt">FD Amount</th>
                                    <th id="fd_accntno">Bank Ac</th>
                                    <th id="fd_banknm">Bank Name</th>
                                    <th id="fd_exp">Exp Date</th>
                                    <th id="fd_lien">Lien</th>
                                    <th id="fd_rby">Raised By</th>
                                    <th id="status">Status</th>
                                    <th id="status">Approved Status</th>
                                    <th>Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE (x.`status` = '0' OR x.`status` = '2')  ORDER BY x.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        $stat = $fetch->status;
                                        $stage_no = $fetch->stage_no;
                                        $dt = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        $dt_x = $fetch->fdexpr_date;
                                        $datefomatx = getdateformat($con); //D-M-Y
                                        $dtx = date($datefomatx, strtotime($dt_x));
                                        $table = "fin_fd_enquiry_msgs";
                                        $fieldname = "fd_id";
                                        $refid = $fetch->id;
                                        $refcolmn = "check_status";
                                        $empid = $fetch->created_by;
                                        $deptid = getdeptid($con, $empid);
                                        $approver_array=[];	
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $approver_array[] = $employeeid;
                                        /* function to get status */
                                        $getfield = "remark";
                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        $color = 'color:green';
                                        /* function to get next approver */
                                        if ($stat == 0 || $stat == 2){
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $color1 = 'color:Red';
                                        }else {
                                            $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                                            $color1 = 'color:Green';
                                        }

                                        
                                            $approver_values = explode(',', $approver_array[0]);
                        
                                            if (in_array($sessionid, $approver_values)) {
                                    ?>

                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo $dts; ?></td>
                                    <td class="text-center"><?php echo $fetch->fd_no; ?></td>
                                    <td class="text-center"><?php echo $fetch->fd_amt; ?></td>
                                    <td class="text-center"><?php echo $fetch->accntno; ?></td>
                                    <td class="text-center"><?php echo $fetch->fd_banknm; ?></td>
                                    <td class="text-center"><?php echo $dtx; ?></td>
                                    <td class="text-center"><?php echo $fetch->fd_lien; ?></td>
                                    <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                    <td class="text-center">
                                        <?php
                                                if ($stat == 0) {
                                                    $status = 'Request Raised';
                                                    $color = 'color:orange';
                                                } else {
                                                    $getfield = "remark";
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                }
                                                if ($stat == 0 || $stat == 2) {

                                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color1 = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'fin_fd_enquiry_msgs', 'fd_id', $fetch->id, $stat, 'created_by');
                                                    $color1 = 'color:Green';
                                                }
                                                ?>
                                        <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                    </td>
                                    <td>
                                        <span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewfd.php?id=<?php echo $fetch->id; ?>"
                                            style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i
                                                class="fa fa-eye"></i><b>View</b></a>
                                    </td>
                                </tr>
                                <?php
                                        $i++;
                                            }
                                        
                                    } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php }elseif($_GET['type'] == 'EMD'){?>
    <?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $empId = array('20');
  $empId1 = array('43');
  $i=1;
  if(in_array($session_id, $empId))
  {
    $today = date("Y-m-d");
    $result = mysqli_query($con,"SELECT * FROM `fin_emddtls` WHERE  `status`='0' ORDER BY `id` DESC");  
  }
  if(in_array($session_id, $empId1))
  {
    $today = date("Y-m-d");
    $result = mysqli_query($con,"SELECT * FROM `fin_emddtls` WHERE  `status`='1'  ORDER BY `id` DESC");
  }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings <?php if(totalemdrecord($con,$sessionid)>0){?>(<?php echo totalemdrecord($con,$sessionid); ?>)<?php }?></a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#e0dbdb;">
                        <th>#</th>
                        <th>EMD ID</th>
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
                                 ?>   
                            </td>
                            <td><?php echo $fetch->emdpreprd_dt; ?></td>
                            <td><?php echo $fetch->emd_amnt; ?></td>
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
                                echo $fetchst->sname;?>
                            </td>
                            <td><?php 
                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche= mysqli_fetch_object($emps);
                                echo $fetche->fullname;?>
                            </td>
                            <td><?php $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                     echo $getnmdprts->department;  ?>
                            </td>
                            <td> 
                                <?php 
                                    if($fetch->status == 0){
                                        echo "Waiting For Approval";
                                    }elseif ($fetch->status == 1) {
                                        echo "First Stage (Approve)";
                                    }elseif ($fetch->status == 2) {
                                        echo "Approved";
                                    }elseif ($fetch->status == 3) {
                                        echo "Used";
                                    }elseif ($fetch->status == 4) {
                                        echo "Return";
                                    }elseif ($fetch->status == 5) {
                                        echo "Return";
                                    }elseif ($fetch->status == 6) {
                                        echo "First Stage(Cancel)";
                                    }elseif ($fetch->status == 7) {
                                        echo "Second Stage(Cancel)";
                                    }elseif ($fetch->status == 8) {
                                        echo "First Stage (Recheck)";
                                    }elseif($fetch->status == 9){
                                        echo "Second Stage(Recheck)";
                                    }
                                ?>            
                            </td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewemd.php?id=<?php echo $fetch->id;?>&types=EMD" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                            </td>
                        </tr>                                    
                        <?php  $i++;} ?>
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
<?php }elseif($_GET['type'] == 'BG'){?>
<?php 
      $sessionid=$_SESSION['ERP_SESS_ID'];
      $bgId = array('20');
      $bgId1 = array('43');
      $i=1;
      if(in_array($session_id, $bgId))
      {
        $today = date("Y-m-d");
        $result = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE  `status`='0' And bgexpr_dt > $today ORDER BY `id` DESC");  
      }
      if(in_array($session_id, $bgId1))
      {
        $today = date("Y-m-d");
        $result = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE  `status`='1'  And bgexpr_dt > $today  ORDER BY `id` DESC");
      }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings <?php if(totalbgrecord($con,$sessionid)>0){?>(<?php echo totalbgrecord($con,$sessionid); ?>)<?php }?></a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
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
                                <td>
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
                                    
                                     ?>
                                </td>
                                <td><?php 
                                    $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                    $fetche= mysqli_fetch_object($emps);
                                    
                                    echo $fetche->fullname;
                                     ?></td>
                                <td><?php echo $fetch->dept_bg; ?></td>
                                <td> 
                                    <?php 
                                        if($fetch->status == 0){
                                            echo "Waiting For Approval";
                                        }elseif ($fetch->status == 1) {
                                            echo "First Stage (Approve)";
                                        }elseif ($fetch->status == 2) {
                                            echo "Approved";
                                        }elseif ($fetch->status == 3) {
                                            echo "Used";
                                        }elseif ($fetch->status == 4) {
                                            echo "Return";
                                        }elseif ($fetch->status == 5) {
                                            echo "Return";
                                        }elseif ($fetch->status == 6) {
                                            echo "First Stage(Cancel)";
                                        }elseif ($fetch->status == 7) {
                                            echo "Second Stage(Cancel)";
                                        }elseif ($fetch->status == 8) {
                                            echo "First Stage (Recheck)";
                                        }elseif($fetch->status == 9){
                                            echo "Second Stage(Recheck)";
                                        }
                                    ?>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewbg.php?id=<?php echo $fetch->id;?>&types=BG" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                </td>
                            </tr>
                        <?php  $i++;} ?>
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
<?php }elseif($_GET['type'] == 'CPBG'){?>
<?php 
      $sessionid=$_SESSION['ERP_SESS_ID'];
      $cpbgId = array('20');
      $cpbgId1 = array('43');
      $i=1;
      if(in_array($session_id, $cpbgId))
      {
        $today = date("Y-m-d");
        $result = mysqli_query($con,"SELECT * FROM `fin_cpbgdtls` WHERE  `status`='0'  ORDER BY `id` DESC");  
      }
      if(in_array($session_id, $cpbgId1))
      {
        $today = date("Y-m-d");
        $result = mysqli_query($con,"SELECT * FROM `fin_cpbgdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
      }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings <? if(totalcpbgrecord($con,$sessionid)>0){?>(<?php echo totalcpbgrecord($con,$sessionid); ?>)<?php }?></a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr style="background-color:#e0dbdb;">
                           <th>#</th>
                           <th>CPBG NO.</th>
                           <th>Organisation</th>
                           <th>Tender No</th>
                           <th>State</th>
                           <th>Dept</th>
                           <th>Amount</th>
                           <th>R. Date</th>
                           <th>Status</th>
                           <th>Expiry Status</th>
                           <th>View & Operate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                           $today = date("Y-m-d"); 
                           $i=1;
                           while($fetch=mysqli_fetch_object($result))
                           {           
                           ?>  
                        <tr>
                           <td><?php echo $i; ?></td>
                           <td><?php echo "CPBG".$fetch->id; ?></td>
                           <td><?php 
                              $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                 $ftporg= mysqli_fetch_object($orgp);
                              
                              echo $ftporg->organisation; 
                               ?></td>
                           <td><?php 
                              $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
                                 $fted= mysqli_fetch_object($tend);
                              echo $fted->tndrnum; 
                               ?></td>
                           <td><?php 
                              $bds=$fetch->state_cpbg;
                              
                              $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                              
                              $fetchst = mysqli_fetch_object($sqry);
                              
                              echo $fetchst->sname;
                              
                               ?></td>
                           <td>
                              <?php  
                                 $deptid = $fetch->dept_cpbg;
                                 $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                 $fetchst = mysqli_fetch_object($sqry);
                                 echo $fetchst->department; 
                                 ?>
                           </td>
                           <td><?php echo $fetch->cpbg_amnt; ?></td>
                           <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                           <td> 
                              <?php 
                                 if($fetch->status == 0){
                                 
                                     echo "Waiting For Approval";
                                 
                                 }elseif ($fetch->status == 1) {
                                 
                                     echo "First Stage (Approve)";
                                 
                                 }elseif ($fetch->status == 2) {
                                 
                                     echo "Approved";
                                 
                                 }elseif ($fetch->status == 3) {
                                 
                                     echo "Used";
                                 
                                 }elseif ($fetch->status == 4) {
                                 
                                     echo "Return";
                                 
                                 }elseif ($fetch->status == 5) {
                                 
                                     echo "Return";
                                 
                                 }elseif ($fetch->status == 6) {
                                 
                                     echo "First Stage(Cancel)";
                                 
                                 }elseif ($fetch->status == 7) {
                                 
                                     echo "Second Stage(Cancel)";
                                 
                                 }elseif ($fetch->status == 8) {
                                 
                                     echo "First Stage (Recheck)";
                                 
                                 }elseif($fetch->status == 9){
                                 
                                     echo "Second Stage(Recheck)";
                                 
                                 }
                                 
                                 ?>
                           </td>
                           <td>
                              <?php 
                                 $cpbgexpi= mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
                                 while($fetchss=mysqli_fetch_object($cpbgexpi)){
                                     $date = date("Y-m-d");
                                     if($fetchss->expiry_date != ''){
                                         $expdate = date('Y-m-d',strtotime('-15 days',strtotime(str_replace('/', '-', $fetchss->expiry_date))));
                                         if ($date > $expdate) {
                                             echo '<span style="color:red">Expired</span>';
                                             break;
                                         }else{
                                             echo '<span style="color:red">No Expiry</span>';
                                             break;
                                         }
                                     }else{
                                         echo '<span style="color:red">No Expiry Date Available</span>';
                                         break;
                                     }
                                     
                                 }
                                 ?>
                           </td>
                           <td>
                              <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewcpbg.php?id=<?php echo $fetch->id;?>&types=CPBG" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                           </td>
                        </tr>
                        <?php  $i++;} ?>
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
<?php }elseif($_GET['type'] == 'DD'){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_ddtls";
    $histrytable = "fin_dd_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $tblid = 'id';
    $dtlsrefidcol = "fd_id";
    $dtlsstatuscol = "check_status";
    $url = "finance/security/alldd.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid,$sub_prjvar='',$crt_empid='',$historytable='', $typefield = "",$typevalue="",$histrytable,$dtlsrefidcol,$created_by,$dtlsstatuscol,$tblid);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="panel tabbed-panel panel-primary">
                        <div class="panel-heading clearfix">
                            <ul class="nav nav-tabs">
                                <li class="active"><a style="color: #0a0a0a;" data-toggle="tab" aria-expanded="true">My
                                        Pendings(<?php echo $pcount; ?>)<span class="badge"></a></li>
                            </ul>
                        </div>
                        <div class="table-responsive mt-2">
                            <table class="table table-striped table-bordered table-hover" width="100%" id="mypend">
                                <thead class="bg-dark">
                                    <tr style=" background-color:#ADD8E6">
                                        <th class="text-center" id="sl_no">Sl No.</th>
                                        <th class="text-center" id="organisation">Organisation</th>
                                        <th id="dd_no">DD No</th>
                                        <th id="dd_date">DD Date</th>
                                        <th id="dd_exp">DD Exp Date</th>
                                        <th id="dd_amt">DD Amount</th>
                                        <th id="dd_beneficiary">Beneficiary</th>
                                        <th id="paybleBranch">Payable Branch</th>
                                        <th id="dd_banknm">Bank Name</th>
                                        <th id="dd_accntno">Account No.</th>
                                        <th id="dd_rby">Raised By</th>
                                        <th id="status">Status</th>
                                        <th id="status">Approved Status</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $today = date("Y-m-d");
                                    $result = mysqli_query($con, "SELECT d.* , m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id where (d.`status` = '0' OR d.`status` = '2') And d.`ddexpr_date` > '$today'   ORDER BY d.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        $stat = $fetch->status;
                                        $stage_no = $fetch->stage_no;
                                        $dt = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        $dt_x = $fetch->fdexpr_date;
                                        $datefomatx = getdateformat($con); //D-M-Y
                                        $dtx = date($datefomatx, strtotime($dt_x));
                                        $table = "fin_dd_enquiry_msgs";
                                        $fieldname = "dd_id";
                                        $refid = $fetch->id;
                                        $refcolmn = "check_status";
                                        $empid = $fetch->created_by;
                                        $deptid = getdeptid($con, $empid);
                                        $approver_array=[];	
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $approver_array[] = $employeeid;
                                        /* function to get status */
                                        $getfield = "remark";
                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        $color = 'color:green';
                                        /* function to get next approver */
                                        if ($stat == 0 || $stat == 2){
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $color1 = 'color:Red';
                                        }else {
                                            $data = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by');
                                            $color1 = 'color:Green';
                                        }

                                        
                                            $approver_values = explode(',', $approver_array[0]);
                        
                                            if (in_array($sessionid, $approver_values)) {
                                    ?>

                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $fetch->pname; ?></td>
                                        <td class="text-center"><?php echo $fetch->dd_no; ?></td>
                                        <td class="text-center"><?php echo $dts; ?></td>
                                        <td class="text-center"><?php echo $dtx; ?></td>
                                        <td class="text-center"><?php echo $fetch->dd_amt; ?></td>
                                        <td class="text-center"><?php echo $fetch->benfry_dd; ?></td>
                                        <td class="text-center"><?php echo $fetch->pbranch_dd; ?></td>
                                        <td class="text-center"><?php echo $fetch->dd_banknm; ?></td>
                                        
                                        <td class="text-center"><?php echo $fetch->dd_accntno; ?></td>
                                        <td class="text-center"><?php echo $fetch->mname; ?></td>
                                        <td class="text-center">
                                            <?php
                                                if ($stat == 0) {
                                                    $status = 'Request Raised';
                                                    $color = 'color:orange';
                                                } else {
                                                    $getfield = "remark";
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                }
                                                if ($stat == 0 || $stat == 2) {

                                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color1 = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by');
                                                    $color1 = 'color:Green';
                                                }
                                                ?>
                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                        </td>
                                        <td>
                                            <span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewdd.php?id=<?php echo $fetch->id; ?>"
                                                style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i
                                                    class="fa fa-eye"></i><b>View</b></a>
                                        </td>
                                    </tr>
                                    <?php
                                        $i++;
                                            }
                                        
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
<?php }elseif($_GET['type'] == 'SPBG'){?>
    <?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $empId = array('20');
  $empId1 = array('43');
  $i=1;
  if(in_array($session_id, $empId))
  {
    $today = date("Y-m-d");
    $result = mysqli_query($con,"SELECT * FROM `fin_spbgdtls` WHERE  `status`='0' ORDER BY `id` DESC");  
  }
  if(in_array($session_id, $empId1))
  {
    $today = date("Y-m-d");
    $result = mysqli_query($con,"SELECT * FROM `fin_spbgdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
  }
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings <? if(totalspbgrecord($con,$sessionid)>0){?>(<?php echo totalspbgrecord($con,$sessionid); ?>)<?php }?></a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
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
                            $i=1;
                        while($fetch=mysqli_fetch_object($result))
                        {           
                        ?>  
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
                            <td>
                            <?php 
                                $bds=$fetch->state_spbg;
                                $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                $fetchst = mysqli_fetch_object($sqry);
                                echo $fetchst->sname;
                            ?>
                            </td>
                            <td>
                                <?php  
                                $deptid = $fetch->spbg_dept ;
                                $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                $fetchst = mysqli_fetch_object($sqry);
                                echo $fetchst->department; 
                                ?>
                            </td>
                            <td><?php echo $fetch->spbg_amnt; ?></td>
                            <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                            <td> 
                                <?php 
                                    if($fetch->status == 0){
                                        echo "Waiting For Approval";
                                    }elseif ($fetch->status == 1) {
                                        echo "First Stage (Approve)";
                                    }elseif ($fetch->status == 2) {
                                        echo "Approved";
                                    }elseif ($fetch->status == 3) {
                                        echo "Used";
                                    }elseif ($fetch->status == 4) {
                                        echo "Return";
                                    }elseif ($fetch->status == 5) {
                                        echo "Encashed";
                                    }elseif ($fetch->status == 6) {
                                        echo "First Stage(Cancel)";
                                    }elseif ($fetch->status == 7) {
                                        echo "Second Stage(Cancel)";
                                    }elseif ($fetch->status == 8) {
                                        echo "First Stage (Recheck)";
                                    }elseif($fetch->status == 9){
                                        echo "Second Stage(Recheck)";
                                    }elseif($fetch->status == 10){
                                        echo "Cancelled After Approval";
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/viewspbg.php?id=<?php echo $fetch->id;?>&types=SPBG" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                            </td>
                        </tr>
                    <?php  $i++;} ?>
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
<?php }elseif($_GET['type'] == 'finaps'){
   $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_apsdtls";
    $histrytable = "fin_aps_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $tblid = 'id';
    $dtlsrefidcol = "aps_id";
    $dtlsstatuscol = "check_status";
    $url = "finance/security/APS/allaps.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,$sub_prjvar='',$crt_empid='',$historytable='', $typefield = "",$typevalue="",$histrytable,$dtlsrefidcol,$created_by,$dtlsstatuscol,$tblid);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-primary">
                    <div class="panel-heading clearfix">
                        <ul class="nav nav-tabs">
                            <li class="active"><a style="color: #0a0a0a;" data-toggle="tab" aria-expanded="true">My
                                    Pendings(<?php echo $pcount; ?>)<span class="badge"></a></li>
                        </ul>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table table-striped table-bordered table-hover" width="100%" id="mypend">
                            <thead class="bg-dark">
                                <tr style=" background-color:#ADD8E6">
                                    <th class="text-center" id="sl_no">Sl No.</th>
                                    <th>APS NO.</th>
                                    <th>Organisation</th>
                                    <th>Tender No</th>
                                    <th>State</th>
                                    <th>Dept</th>
                                    <th>Amount</th>
                                    <th>Return date</th>
                                   
                                    <th id="status">Status</th>
                                    <th id="fd_rby">Raised By</th>
                                    <th id="status">Approved Status</th>
                                    <th>Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $result = mysqli_query($con, "SELECT x.`id`,x.`orgnstion`,x.`aps_amnt`,x.`apsd_dt`,x.`created_on`,x.`return_dt`,x.`aps_tender_no`,x.`dept_aps`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation , t.order_entry_id , d.department ,s.sname FROM fin_apsdtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN prj_state s ON s.id = x.state_aps WHERE (x.`status` = '0' OR x.`status` = '2') ");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        $stat = $fetch->status;
                                        $stage_no = $fetch->stage_no;
                                        $dt = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        $dt_x = $fetch->fdexpr_date;
                                        $datefomatx = getdateformat($con); //D-M-Y
                                        $dtx = date($datefomatx, strtotime($dt_x));
                                        $table = "fin_aps_enquiry_msgs";
                                        $fieldname = "aps_id";
                                        $refid = $fetch->id;
                                        $refcolmn = "check_status";
                                        $empid = $fetch->created_by;
                                        $deptid = getdeptid($con, $empid);
                                        $approver_array=[];	
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $approver_array[] = $employeeid;
                                        /* function to get status */
                                        $getfield = "remark";
                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        $color = 'color:green';
                                        /* function to get next approver */
                                        if ($stat == 0 || $stat == 2){
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $color1 = 'color:Red';
                                        }else {
                                            $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                                            $color1 = 'color:Green';
                                        }

                                        
                                            $approver_values = explode(',', $approver_array[0]);
                        
                                            if (in_array($sessionid, $approver_values)) {
                                              $return_date = $fetch->return_dt;
                                              $aps_datefomat = getdateformat($con); //D-M-Y
                                              $aps_return_dt = date($aps_datefomat, strtotime($return_date));
                                    ?>

                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo "aps" . $fetch->id ?></td>
                                    <td class="text-center"><?php echo $fetch->organisation; ?></td>
                                    <td class="text-center"><?php echo $fetch->order_entry_id; ?></td>
                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                    <td class="text-center"><?php echo $fetch->department ?></td>
                                    <td class="text-center"><?php echo $fetch->aps_amnt; ?></td>
                                    <td class="text-center"><?php echo $aps_return_dt ?></td>
                                    <td class="text-center">
                                        <?php
                                                if ($stat == 0) {
                                                    $status = 'Request Raised';
                                                    $color = 'color:orange';
                                                } else {
                                                    $getfield = "remark";
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                }
                                                if ($stat == 0 || $stat == 2) {

                                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $color1 = 'color:Red';
                                                } else {
                                                    $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                                                    $color1 = 'color:Green';
                                                }
                                                ?>
                                        <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                    </td>
                                    <td>
                                        <span style="<?php echo $color1; ?>"><b><?php echo $fetch->fullname;; ?></b></span>
                                    </td>
                                    <td>
                                        <span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo SITE_URL; ?>/basic/finance/security/APS/viewaps.php?id=<?php echo $fetch->id; ?>"
                                            style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i
                                                class="fa fa-eye"></i><b>View</b></a>
                                    </td>
                                </tr>
                                <?php
                                        $i++;
                                            }
                                        
                                    } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php }?>
<!-- /row ends here -->