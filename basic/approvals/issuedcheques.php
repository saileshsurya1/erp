<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('functions.php'); ?>
<?php 
  if(isset($_GET['isueid'])) {
    $isueid=$_GET['isueid'];
    $rcdid=$isueid;
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET recvdstatus='2' WHERE  id='$rcdid'");
  }
?>
<?php 
  $pdate = date('Y-m-d');
  $adtn="";
  $allpendid = array("43");
  $finhdid = array("43","87","20");    // Financial Dept Approval IDs
  // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir Lalit Kumar Barik = 216
  if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
  $adtn=1;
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
    $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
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
              <ul class="nav nav-tabs" style="font-weight: bold">
                <!-- <li><a href="#tab-primary-2" data-toggle="tab">Live Cheques (<?php // echo chqEntLive($con); ?>)</a></li> -->
                <?php
                $sessionid=$_SESSION['ERP_SESS_ID'];
                $adtn="";
                $finhdid = array("13","8","216");    // Financial Dept Approval IDs
                // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
                if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                $adtn=1;
                }
                if ($adtn==1) { 
                ?>
                <?php } ?>
                <li><a href="#tab-primary-6" data-toggle="tab">My Pending (<?php echo chqEntMyAcptChq($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade in active" id="tab-primary-6">
                <div class="table-responsive">
                  <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr> 
                        <th>Sl.No.</th>
                        <th>Req no.</th>
                        <th>CHQ No.</th>
                        <th>Amount</th>
                        <th>Issue Dt.</th>
                        <th>CHQ Type</th>
                        <th>Department</th>
                        <th>Purpose</th>
                        <th>Party/Client</th>
                        <th>Cheque Status</th>
                        <th>Received Status</th>
                        <th>Operations</th>
                      </tr> 
                    </thead>
                    <tbody>
                    <?php
                    if (in_array($_SESSION['ERP_SESS_ID'], $allpendid)) {
                    $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc ");
                    }
                    else{
                    $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`created_by`='$sessionid' and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc ");
                    }
                    $total_results = mysqli_num_rows($result);
                    $st=1;
                    while($fetch=mysqli_fetch_object($result))  
                    { $id=$fetch->id; ?>
                      <tr>
                        <td><?php  echo $st; ?></td>
                        <td><?php echo $fetch->chquniqnm; ?></td>
                        <td><?php  echo $fetch->no_ofchq; ?></td>
                        <td><?php  echo $fetch->amount; ?></td>
                        <td><?php  echo $fetch->issuedate; ?></td>
                        <td><?php echo $fetch->chqtyp; ?></td>
                        <td><?php echo $fetch->dept_name; ?></td>
                        <td>
                          <?php 
                          if($fetch->prps_rl_nm==0) {
                          echo "OTHERS(SPECIFY DETAILS)";
                          }else if($fetch->prps_rl_nm==2){  
                          echo "Insurance";
                          }else if($fetch->prps_rl_nm==3){  
                          echo "Finance";          
                          }else if($fetch->prps_rl_nm==4){  
                          echo "New account Opening";
                          }else if($fetch->prps_rl_nm==5){
                          echo "For Unsecured Loan";
                          }else if($fetch->prps_rl_nm==6){
                          echo "DD";
                          }else if($fetch->prps_rl_nm==7){
                          echo "FD";
                          }else if($fetch->prps_rl_nm==8){
                          echo "Vendor";
                          }else if($fetch->prps_rl_nm==9){
                          echo "Transporter";
                          }else if($fetch->prps_rl_nm==10){
                          echo "Employee";
                          }else if($fetch->prps_rl_nm==1){
                          echo "SUPPLY";
                          }
                          ?>   
                        </td>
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
                          if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }
                          if($fetch->approvestatus=='6'){ echo "<span style='color:orange'> Pending Return</span>"; }
                          if($fetch->approvestatus=='7'){ echo "<span style='color:orange'>Pending Cancel</span>"; } ?>
                        </th>
                        <th>
                          <?php 
                          if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                        </th>
                        <td>
                          <?php 
                          $aprvstg=$fetch->approvestatus;
                          $created_by=$fetch->created_by;
                          ?>
                            <a href="../finance/chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                        </td>
                      </tr>
                    <?php $st++;
                    } ?>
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