<?php
require_once('../../auth.php');
include("../../config.php");
$sid = $_SESSION['ERP_SESS_ID'];
$output = '';
if ($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['rntcd'] != '' || $_POST['rntrt'] != '' || $_POST['owner_id'] != '' || $_POST['org'] != '' || $_POST['projectnm'] != '' || $_POST['subproject'] != '') {
  $rntcd = $_POST['rntcd'];
  $rntrt = $_POST['rntrt'];
  $owner_id = $_POST['owner_id'];
  $org = $_POST['org'];
  $projectnm = $_POST['projectnm'];
  $subproject = $_POST['subproject'];
  $from_date = $_POST['from_date'];
  $to_date = $_POST['to_date'];
  
  $currentstatus = $_POST['currentstatus'];
  $whrcon=""; 
  if ($_POST['rntcd']) {
  $rntcd = $_POST['rntcd'];
  $whrcon .=" AND x.rent_code='".$rntcd."' ";
  }
  if ($_POST['rntrt']) {
    $rntrt = $_POST['rntrt'];
    $whrcon .=" AND x.rent_rate LIKE '%".$rntrt."%' ";
  }
  if ($_POST['owner_id']) {
    $owner_id = $_POST['owner_id'];
    $whrcon .=" AND x.owner_id='".$owner_id."' ";
  }
  if ($_POST['org']) {
    $org = $_POST['org'];
    $whrcon .=" AND x.org_id='".$org."' ";
  }
  if ($_POST['projectnm']) {
    $projectnm = $_POST['projectnm'];
    $whrcon .=" AND x.prj_id='".$projectnm."' ";
  }
  if ($_POST['subproject']) {
    $subproject = $_POST['subproject'];
    $whrcon .=" AND x.sp_id='".$subproject."' ";
  }
  if ($_POST['from_date'] && $_POST['to_date']) {
    $date1 = date("Y-m-d", strtotime($_POST['from_date']));
    $date2 = date("Y-m-d", strtotime($_POST['to_date']));
	
    $whrcon .="  AND DATE(x.`rent_end_dt`) BETWEEN '$date1' AND '$date2' ";
  }
  if ($currentstatus == '1') {
	$result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' AND x.`ent_status`='1' AND (x.`rent_end_dt` > curdate()) ".$whrcon." order by x.`id` desc");
  }
  if ($currentstatus == '0') {
    $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' AND x.`ent_status`='0' ".$whrcon." order by x.`id` desc ");
  }
  if ($currentstatus == '2') {
    $result = mysqli_query($con, "SELECT x.`id`,x.`rent_code`,x.`org_id`,x.`prj_id`,x.`sp_id`,x.`req_no`,x.`rent_rate`,x.`owner_id`,x.`rent_start_dt`,x.`rent_end_dt`,x.`created_by`,x.`created_on`,x.`status`,x.`ent_status` FROM `rent_entry_details` x WHERE (x.`rent_end_dt` < curdate() OR x.`rent_end_dt` between curdate() and DATE_ADD(CURDATE(), INTERVAL 60 DAY)) ".$whrcon."  AND x.`is_renew`='0' order by x.`id` desc ");
  } if ($currentstatus == '10') {
    $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' ORDER BY x.`id` desc ");
  }
  $total_results = mysqli_num_rows($result);
  if ($total_results) {
  $i = 1;
  $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><th class="sn sorting">Sl. No.</th><th class="text-center rentcd sorting">Rent Code</th><th class="text-center rentrate sorting">Rent Rate</th><th class="text-center owner sorting">Owner</th><th class="text-center orgnstn sorting">Organisation</th><th class="text-center project sorting">Project</th><th class="text-center subproject sorting">Sub Project</th><th class="text-center rntstdt sorting">Rent Start Date</th><th class="text-center rntenddt sorting">Rent End Date</th>
  <th class="text-center crtdby sorting">Created By</th><th class="text-center crtdon sorting">Created On</th><th class="text-center ststus sorting">Status</th><th>Operation</th></thead><tbody>';
  while ($fetch = mysqli_fetch_object($result)) {
    if ($currentstatus == '2') {
    $sqlqwerty=mysqli_query($con,"SELECT companynm from `prj_creditor` where id='$fetch->owner_id'");
    $fetchqwerty=mysqli_fetch_object($sqlqwerty);
    $sqlorg=mysqli_query($con,"SELECT organisation from `prj_organisation` where id='$fetch->org_id'");
    $fetchorg=mysqli_fetch_object($sqlorg);
    $sqlprj=mysqli_query($con,"SELECT pname from `prj_project` where id='$fetch->prj_id'");
    $fetchprj=mysqli_fetch_object($sqlprj);
    $sqlsubprj=mysqli_query($con,"SELECT spname from `prj_subproject` where id='$fetch->sp_id'");
    $fetchsubprj=mysqli_fetch_object($sqlsubprj);
    $sqlemp=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->created_by'");
    $fetchemp=mysqli_fetch_object($sqlemp);
    $rent_code = $fetch->rent_code;
    $rent_rate = $fetch->rent_rate;
    $companynm = $fetchqwerty->companynm;
    $organisation = $fetchorg->organisation;
    $pname = $fetchprj->pname;
    $spname = $fetchsubprj->spname;
    $rent_start_dt = $fetch->rent_start_dt;
    $rent_end_dt = $fetch->rent_end_dt;
    $fullname = $fetchemp->fullname;
    $creationdate = $fetch->created_on;
    }else{
    $rent_code = $fetch->rent_code;
    $rent_rate = $fetch->rent_rate;
    $companynm = $fetch->companynm;
    $organisation = $fetch->organisation;
    $pname = $fetch->pname;
    $spname = $fetch->spname;
    $rent_start_dt = $fetch->rent_start_dt;
    $rent_end_dt = $fetch->rent_end_dt;
    $fullname = $fetch->fullname;
    $creationdate = $fetch->created_on;
    }
    $status = '';
    if( $fetch->ent_status == '0') {
      $status = "Pending";
    } else if($fetch->ent_status == '1') {
      $status = "Approved";
    }
    else {
      $status = "Rejected";
    }
    if($fetch->ent_status == '0' && $fetch->created_by == $sid) {
      $operation = "<a href='add_rent_dtls.php?id=<?php echo $fetch->id; ?>' style='text-decoration:none;' class='btn btn-warning btn-xs'><b>Edit</b></a>&nbsp;";
    } 
    if ($fetch->status == 1) {
      $operation2 = "<a href='javascript:void(0)' class='btn btn-warning btn-xs text-decoration-none' onclick='updateStatusActive($fetch->id,$fetch->status)' ><b>Inctive</b></a>&nbsp;";
    }else{
      $operation2 = "<a href='javascript:void(0)' class='btn btn-success btn-xs text-decoration-none' onclick='updateStatusActive($fetch->id,$fetch->status)' ><b>Active</b></a>&nbsp;";
    }
    $operation3 = "<a href='vw_rent_dtls.php?id=$fetch->id' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>View</b></a>&nbsp;";
    if ($currentstatus == '2') {
      $created_on= date('Y-m-d'); 
      $startdt = 60;
      $expdtt = date("Y-m-d", strtotime($fetch->rent_end_dt));
      $cdate = new DateTime($expdtt);
      $cdate->modify("-". ($startdt ) . " day");
      $bdate = $cdate->format('Y-m-d');
      $dbDate = $fetch->rent_end_dt;
      if ($fetch->created_by == $_SESSION['ERP_SESS_ID'] && strtotime($created_on) >= strtotime($bdate)) {
        $operation1 = "<button type='button' class='btn btn-danger btn-xs text-decoration-none' data-toggle='modal' data-target='#OrderDetails". $fetch->id."'> Renew</button>";
      }   
    }else{
      $operation1 = "";
    }
      $output .= '<tr><td>' . $i . '</td><td>' . $rent_code . '</td><td>' . $rent_rate . '</td><td>' . $companynm . '</td><td>' . $organisation . '</td><td>' . $pname . '</td><td>' . $spname . '</td><td>' . $rent_start_dt . '</td><td>' . $rent_end_dt . '</td><td>' . $fullname . '</td><td>' . $creationdate . '</td><td><span href="#tab-info-4" data-toggle="tab" aria-expanded="true">' . $status . '</span></td>
      <td>'. $operation . ''. $operation1 . ''. $operation2 . ''. $operation3 . '</td>';
      $output .= '</td><div class="modal" id="OrderDetails' . $fetch->id. '">
  <div class="modal-dialog" style="width:60%">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Renew</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form name="form" id="userForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
          <input type="hidden" name="rent_id" id="rent_id" value="' . $fetch->id. '">
          <div class="form-row" >
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="rent_start_dt">From Date</label>
                <div class="input-group date" id="datetimepicker1">
                  <input type="date" class="form-control" name="rent_start_dt" id="rent_start_dt" autocomplete="off"  placeholder="Rent Start Date" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorrent_start_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_start_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="rent_end_dt">End Date</label>
                  <div class="input-group date" id="datetimepicker2">
                  <input type="date" class="form-control" name="rent_end_dt" id="rent_end_dt" autocomplete="off"  placeholder="Rent End Date" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorrent_end_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="rent_end_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="sd_amount">SD Amount</label>
                <input type="number" name="sd_amount" id="sd_amount" class="form-control" value="" placeholder="SD Amount" autocomplete="off" onkeypress="return isNumber(event)">
                <div class="col-md-12" id="errorsd_amount" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="sd_amountmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="shape">Shape</label>
                <select name="shape" id="shape"  class="form-control select2">
                  <option value="">--Select--</option>
                  <option value="N/A">N/A</option>
                  <option value="RTGS">RTGS</option>
                  <option value="CASH">CASH</option>
                  <option value="DD">DD</option>
                  <option value="FD">FD</option>
                  <option value="CH">CH</option>
                </select>
                <div class="col-md-12" id="errorshape" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="shapemsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="pymnt_dt">Payment Started From</label>
                <div class="input-group date" id="datetimepicker3">
                  <input type="date" class="form-control" name="pymnt_dt" id="pymnt_dt" autocomplete="off"  placeholder="Payment Date" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="due_dt">Due Date</label>
                <div class="input-group date" id="datetimepicker4">
                  <input type="date" class="form-control" name="due_dt" id="due_dt" autocomplete="off"  placeholder="Rent End Date" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="errordue_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="due_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                  <label for="increment">Increment</label>
                  <input type="text" name="increment" id="increment" class="form-control" value="" placeholder="Increment" autocomplete="off" onkeypress="return isNumber(event)">
                <div class="col-md-12" id="errorincrement" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="incrementmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_no">Rent Agreement No.</label>
                <input type="text" name="agrmnt_no" id="agrmnt_no" class="form-control" value="" placeholder="Rent Agreement No." autocomplete="off">
                <div class="col-md-12" id="erroragrmnt_no" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="agrmnt_nomsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_dt">Agreement Date</label>
                <div class="input-group date" id="datetimepicker5">
                  <input type="date" class="form-control" name="agrmnt_dt" id="agrmnt_dt" autocomplete="off"  placeholder="Agreement Date" value="">
                  <span class="input-group-addon">
                  <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
                <div class="col-md-12" id="erroragrmnt_dt" style="display:none;" align="center">
                  <strong style="color:red;font-size: 12px;" id="agrmnt_dtmsg"></strong>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label for="agrmnt_attach">Agreement Attach <span style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
                <input type="file" name="agrmnt_attach[]" id="agrmnt_attach" class="form-control" value="" multiple>
              </div>
              <div class="col-md-12" id="erroragrmnt_attach" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="agrmnt_attachmsg"></strong>
              </div>
            </div>
          </div>
          <div class="modal-footer">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <input type="submit" name="rentdtls" id="rentdtlsajax" onclick="valid()" value="ADD" class="btn btn-success mr-2">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div></tr>';
      $i++;
    }
  $output .= '</tbody></table>';
} else {
  $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><th class="sn sorting">Sl. No.</th><th class="text-center rentcd sorting">Rent Code</th><th class="text-center rentrate sorting">Rent Rate</th><th class="text-center owner sorting">Owner</th><th class="text-center orgnstn sorting">Organisation</th><th class="text-center project sorting">Project</th><th class="text-center subproject sorting">Sub Project</th><th class="text-center rntstdt sorting">Rent Start Date</th><th class="text-center rntenddt sorting">Rent End Date</th>
  <th class="text-center crtdby sorting">Created By</th><th class="text-center crtdon sorting">Created On</th><th class="text-center ststus sorting">Status</th><th>Operation</th></thead><tbody><tr><td colspan="13" style="text-align: center;"; ><b>No Record found</b></td></tr></table>';
}
  echo $output;
} else {
  echo 5;
}
