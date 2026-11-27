<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    require_once('../../approvalmatrixfunction.php');
    require_once '../../new_header.php';
?>
<?php
    if(isset($_POST['updateddoction'])) {
       if(!empty($_POST['update'])){
        foreach($_REQUEST["update"] as $updatekey=>$value){
           $id = $_REQUEST['update'][$updatekey];
           $month = mysqli_real_escape_string($con, $_POST['month']);
           $organisation = mysqli_real_escape_string($con, $_POST['org_id']);
           $location = mysqli_real_escape_string($con, $_POST['loc_id']);
           $ddoc_id = mysqli_real_escape_string($con, $_POST['deduction_id']);
           $amount = $_REQUEST['req'][$updatekey];
           $chkid = mysqli_query($con, "SELECT y.`id` from `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$id' AND x.`month` = '$month' AND x.`org_id` = '$organisation' AND x.`loc_id` = '$location' AND x.`deduction_id` = '$ddoc_id'");
           $chkidrs = mysqli_fetch_object($chkid);
                if (mysqli_num_rows($chkid) > 0) {
                    $update_on = date('Y-m-d H:i:s');
                    $update_prsn = $_SESSION['ERP_SESS_ID'];
                    $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list_test` SET `amount`='$amount', `update_on` = '$update_on', `update_prsn` = '$update_prsn' WHERE emp_srvc_reg_id = '$id' AND id= '$chkidrs->id'");
                }
                else {
                    $srvc_reg_id = $_REQUEST['update'][$updatekey];
                    $dept_id1 = mysqli_real_escape_string($con, $_POST['dept_id']);
                    $loc_id1 = mysqli_real_escape_string($con, $_POST['loc_id']);
                    $loc_type1 = $_POST['loc_type'][$updatekey];
                    $org_id1 = mysqli_real_escape_string($con, $_POST['org_id']);
                    $ddoc_type1 = mysqli_real_escape_string($con, $_POST['deduction_id']);
                    $my_details = mysqli_real_escape_string($con, $_POST['month']);
                    $amount1 = $_REQUEST['req'][$updatekey];
                    $created_on = date('Y-m-d H:i:s');
                    $rchk_amount = '';
                    $raise_prsn = $_SESSION['ERP_SESS_ID'];
                    $unique_id = $ddoc_type1.'-'.$my_details.'-'.$org_id1.'-'.$loc_id1;
                    $update_on = '';
                    $update_prsn = '';
                    $rchk_prsn = '';
                    $rchk_req_time = '';
                    $rchk_msg = '';
                    $appr_time = '';
                    $appr_prsn = '';
                    $appr_msg = '';
                    $rchked_prsn = '';
                    $rchked_time = '';
                    $appr_amount = '';
                    $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list_test` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$dept_id1','$amount1', '0', '0','$created_on', '','','1')");
                }
            }
            $uncheck=$_REQUEST['update'];
            $loc_id2 = $_POST['loc_id'];
            $org_id2 = $_POST['org_id'];
            $ddoc_type2 = $_POST['deduction_id'];
            $month2 = $_POST['month'];
            $query=mysqli_query($con,"SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$org_id2' AND x.`month` = '$month2' AND x.`loc_id` = '$loc_id2' AND x.`deduction_id` = '$ddoc_type2' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")");
            while($ro=mysqli_fetch_array($query)){
                $id3=$ro['id'];

                $delete_row = mysqli_query ($con, "Delete FROM `hr_monthly_deduction_list_test` WHERE `id` = '$id3'   ");

            }
            if($_POST['flw_id'] == 'papp')
               { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
            }
            else{
             echo "<script>window.location.href='mng_deduction_statement.php';</script>";
            }
 }
 else{
   $echomsg='Please select atleast one row.';
}
}
?>
<?php
    if (isset($_POST['verifyddoction'])) {
        $ip_address = $_SERVER['REMOTE_ADDR'];
        if(!empty($_POST['update'])){
          $vorg = $_POST['org_id'];
          $vloc = $_POST['loc_id'];
          $vmonth = $_POST['month'];
          $vddoc_id = $_POST['deduction_id'];
          $raise_prsn = $_SESSION['ERP_SESS_ID'];
          $appr_msg = mysqli_real_escape_string($con, $_POST['message']);
          $rchked_time = date('Y-m-d H:i:s');
          $unique_id1 = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;
          $unique_id = str_replace(' ', '', $unique_id1);
          $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_test` SET `created_on`= '$rchked_time', `approval_status`='2',`approval_stage`='0',`approve_by`='0' WHERE `org_id`='$vorg' AND `loc_id`='$vloc' AND `month`='$vmonth' AND `deduction_id`='$vddoc_id' AND `uniqueid`='$unique_id'");
          if($updatefsttbl){
            $ddctnapvdtlhstry = mysqli_query($con, "INSERT INTO `hr_deduction_history` (`dedctn_id`, `raise_prsn`,`approval_status`,`approval_stage`, `stage_remark`, `message`, `created_on`, `status`, `ip_address`) VALUES('$unique_id','$raise_prsn','2','0','Verified','$appr_msg','$rchked_time','1','$ip_address')");
          }

            foreach($_REQUEST['update'] as $verifykey=>$value){
              $v_id=$_REQUEST['update'][$verifykey];
              $vamount = $_REQUEST['amount'][$verifykey];
              $rchked_time = date('Y-m-d H:i:s');
              $appr_status = 4;
              $rchked_prsn = $_SESSION['ERP_SESS_ID'];
              $vrfy_ddoc=mysqli_query($con,"UPDATE `hr_monthly_deduction_list_test` SET `verified_amount`='$vamount' WHERE `uniqueid`='$unique_id' AND emp_srvc_reg_id= '$v_id'");
            }

          $uncheck=$_REQUEST['update'];
          $query="SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction_test` x, `hr_monthly_deduction_list_test` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
          $result=mysqli_query($con,$query);
          while($ro=mysqli_fetch_array($result)){
              $id3=$ro['id'];
              echo $id3;
              $delete_row = mysqli_query ($con, "Delete FROM hr_monthly_deduction_list_test WHERE id = '$id3'");
          }

            // $uid = mysqli_fetch_object(mysqli_query($con,"SELECT id FROM `hr_monthly_deduction_test` ORDER BY created_on DESC LIMIT 1"));
            // $notificationmsg = "Deduction Verified By ".$_SESSION['ERP_SESS_FULLNAME'];
            // sendWfnotification($con,$notificationmsg,$uid->id,"Deduction Process",'','',$raise_prsn,"hr/deduction_new/mng_deduction_statement.php",'');

            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_monthly_deduction_test` WHERE `uniqueid` = '".$unique_id."'");
            $final_req = mysqli_fetch_object($vendordetails);
            $last_ins_id = $final_req->id;
            $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'hr/deduction_new/mng_deduction_statement.php';
            $menuid = getMenuById($con, $url);
            $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `raise_prsn` FROM `hr_monthly_deduction_test` WHERE `id` = '$last_ins_id'"));
            $reciever = getapprover($con, $menuid, $final_req->approval_stage, $final_req->approval_status, '', '', $deptid, '',$sessionid);
            $notificationmsg = "Deduction is Verified  by :  " . $created_by . " and is pending for Next stage approval from your side";
            //notification msg
            saveNotice($con, $last_ins_id,"Other Deduction", '', "hr/deduction_new/manage_deduction.php", '', $notificationmsg, $reciever, $sessionid, $created_on);

        if($_POST['flw_id'] == 'papp')
            { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
        }
        else{
            echo "<script>window.location.href='manage_deduction.php';</script>";
        }
    }
    else{
       $echomsg='Please select atleast one row.';
    }
}
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> Monthly Deduction Details
                <span class="float-right list_icon mt-1">
                   <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>
    </div>
 <div class="col-lg-12">
    <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
</div>
<?php

$month = $_GET['month'];
$org = $_GET['org'];
$loc = $_GET['loc'];
$ddoc_type = $_GET['ddoc_type'];
$status_details = mysqli_query($con , "SELECT x.approval_status,x.id, y.status FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y WHERE x.deduction_id = y.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ");

$result = mysqli_fetch_object($status_details);
if($result->approval_status == '0' && $result->status == '1' ){
  ?>
  <div class="row" style="margin-top:10px; ">
    <form action="actionpg_monthly_deduction.php" method="post">
        <div class="panel panel-default ">

            <input type="hidden" id="getCount">
            <input type="hidden" id="idsVls_dd">

            <table class="table table-striped table responsive " >

             <tr>
                <th><input type="checkbox" class="ddAll" id="ddCheck" value="" onclick="allCheckFn('All','dd'), saveIdsVls('All', '0','dd')" > &nbsp;All</th>
                <th>#Id</th>
                <th>Employee Name</th>
                <th>Organisation</th>
                <th>Location</th>
                <th>Department</th>
                <th>Deduction Type</th>
                <th>Amount</th>
            </tr>

            <?php
            $month1 = $_GET['month'];
            $org1 = $_GET['org'];
            $loc1 = $_GET['loc'];
            $ddoc_type1 = $_GET['ddoc_type'];

            $all_rec = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname as name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname as name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc') ORDER BY name ASC");
            $i='1';
            $dataIds = '';
            while($allrec_fetch=mysqli_fetch_object($all_rec))
            {
              $id1 = $allrec_fetch->id;
              $dataIds .= $id1.',';
              $mddct_rec = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list_test` z WHERE x.uniqueid=z.uniqueid AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$id1' AND x.`org_id` = '$org1' AND x.`loc_id` = '$loc1' AND x.`deduction_id` = '$ddoc_type1' AND x.`month` = '$month1'");

              $mddctrec_fetch=mysqli_fetch_object($mddct_rec);
              if (mysqli_num_rows($mddct_rec) > 0) {
               ?>
               <tr>
                <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                    <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                    <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                    <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                    <input type="hidden" name="loc_type[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $allrec_fetch->loc_type;  ?>">
                    <input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetch->department_id;  ?>">
                    <input type="checkbox" name="update[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" class="form-check-input ddCheck" value="<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>" id="listId_<?=$i?>" onclick="allCheckFn(<?=$i?>,'dd'), saveIdsVls(<?=$i;?>, <?=$allrec_fetch->id;?>,'dd')" checked>
                </td>
                <td><?php echo $i; ?></td>
                <td><?php
                $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetch->emp_srvc_reg_id'");
                $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                if($ftchnmres1->ref_id != 0){
                    echo $ftchnmres1->emp_name;
                } else{
                  $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                  $ftchnmres = mysqli_fetch_object($ftchnmqry);
                  echo $ftchnmres->fullname;
              }

          ?></td>
          <td><?php echo $allrec_fetch->organisation;  ?></td>
          <td><?php echo $allrec_fetch->lname;  ?></td>
          <td><?php echo $allrec_fetch->dept_name;  ?></td>
          <td><?php echo $mddctrec_fetch->deduction_type;  ?></td>
          <td><input type="text" name="req[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $mddctrec_fetch->amount; ?>" style="width:150px;"></td>
      </tr>
  <?php } else { ?>
      <tr>
        <td>
            <input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
            <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
            <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
            <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
            <input type="hidden" name="loc_type[<?php echo $allrec_fetch->id; ?>]" class="form-check-input" value="<?php echo $allrec_fetch->loc_type;  ?>">
            <input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetch->department_id;  ?>">
            <input type="checkbox" name="update[<?php echo $allrec_fetch->id; ?>]" id="listId_<?=$i?>" class="form-check-input ddCheck" value="<?php echo $allrec_fetch->id; ?>" onclick="allCheckFn(<?=$i?>,'dd'), saveIdsVls(<?=$i;?>, <?=$allrec_fetch->id;?>,'dd')">
        </td>
        <td><?php echo $i;?></td>
        <td>
        <?php

            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetch->id'");
            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
            if($ftchnmres1->ref_id != 0){
                echo $ftchnmres1->emp_name;
            } else {
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }

        ?>

  </td>
  <td><?php echo $allrec_fetch->organisation;  ?></td>
  <td><?php echo $allrec_fetch->lname;  ?></td>
  <td><?php echo $allrec_fetch->dept_name;  ?></td>
  <td><?php

  $ddoctyp_name = mysqli_query($con,"Select y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$ddoc_type1'  ");
  $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
  echo $ddoctypname_fetch->deduction_type; ?></td>
  <td><input type="text" name="req[<?php echo $allrec_fetch->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"   class="form-check-input " style="width:150px;"></td></tr>



<?php }
$i++;}
?>
<input type="hidden" id="saveAllIdsVls_dd" value="<?=$dataIds?>">
</table>
<span>
 <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
 <input type="submit" name="updateddoction" value="UPDATE"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;">
</span>

</div>
</form>
</div>
<?php }

else if($result->approval_status == '3' && $result->status == '1'){
?>
    <div class="row" style="margin-top:10px;">
        <div class="panel panel-default">
            <form action="actionpg_monthly_deduction.php" method="post">
                <input type="hidden" name="deduction_id" value="<?=$result->id;?>">
                <input type="hidden" id="getCount">
            <input type="hidden" id="idsVls_dd">
              <table class="table table-striped table responsive">

                 <tr>
                    <th><input type="checkbox" class="ddAll" id="select-all" > &nbsp;All</th>
                    <th>Sl no.</th>
                    <th>Employee Name</th>
                    <th>Organisation</th>
                    <th>Location</th>
                    <th>Department</th>
                    <th>Deduction Type</th>
                    <th>Amount</th>
                    <th>Recheck Amount</th></tr>

                    <?php
                    $month = $_GET['month'];
                    $org = $_GET['org'];
                    $loc = $_GET['loc'];
                    $ddoc_type = $_GET['ddoc_type'];

                    $salary_ids = array();
                    $check_data = (mysqli_query($con, "SELECT m.month, m.org_nm, m.loc_id, m.status,n.unique_id,n.emp_id FROM hr_employee_salary_processing m ,hr_employee_salary_report n WHERE m.month = '$month' AND m.org_nm = '$org' AND m.loc_id = '$loc' AND m.status<>'1' AND m.id = n.unique_id"));
                    while($row = mysqli_fetch_assoc($check_data)){
                        $salary_ids[] = $row['emp_id'];
                    }


                    $rchkdetails = mysqli_query($con,"SELECT x.`id`, x.`ref_id`, x.`department_id`,x.`location_id`, x.`emp_name`, x.`org_nm`, y.`dept_name`, z.`lname`, z.`loc_type`, k.`organisation`, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc') ORDER BY name ASC");

                    $i=1;

                    $dataIds = '';

                    while($fetchrchkdetails = mysqli_fetch_object($rchkdetails)){
                       $emp_srvc_id = $fetchrchkdetails->id;
                       $dataIds .= $emp_srvc_id.',';
                       $mddct_recf = mysqli_query($con,"SELECT distinct x.`id`, z.`emp_srvc_reg_id`, z.`amount`,z.`rchk_amount`, x.`deduction_id`, y.`deduction_type`, x.`org_id`, x.loc_id, z.dept_id, o.organisation, p.lname ,q.dept_name ,z.rchk_amount FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list_test` z, prj_organisation o, hr_location p,hr_department q WHERE x.uniqueid=z.uniqueid AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$org' AND x.`loc_id` = '$loc' AND x.`deduction_id` = '$ddoc_type' AND x.`month` = '$month' AND x.org_id=o.id AND x.loc_id=p.id AND z.dept_id=q.id AND x.approval_status='3'");

                        $mddct_recfrs = mysqli_fetch_object($mddct_recf);
                         if (mysqli_num_rows($mddct_recf) > 0) {//CHECKING ID EXIST OR NOT
                           ?>

                           <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                                <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                                <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                <?php
                                    $emp_data = '';
                                    $ftchnmqry1 = mysqli_query($con, "SELECT id,ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddct_recfrs->emp_srvc_reg_id'");
                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                                    if($ftchnmres1->ref_id != 0){
                                        $emp_data = $ftchnmres1->id;
                                    } else{
                                      $ftchnmqry = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                        $emp_data = $ftchnmres->id;
                                    }
                                ?>
                                <input type="checkbox" name="update[<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>]" id="listId_<?=$i?>" class="form-check-input" value="<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>" checked >

                            </td>
                            <td><?php echo $i;?></td>
                            <td><?php
                            $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddct_recfrs->emp_srvc_reg_id'");
                            $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                            if($ftchnmres1->ref_id != 0){
                              echo $ftchnmres1->emp_name;
                          } else{
                           $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                           $ftchnmres = mysqli_fetch_object($ftchnmqry);
                           echo $ftchnmres->fullname;
                       }
                       ?>
                   </td>
                   <td><?php echo $fetchrchkdetails->organisation;  ?></td>
                   <td><?php echo $fetchrchkdetails->lname;  ?></td>
                   <td><?php echo $fetchrchkdetails->dept_name;  ?></td>
                   <td><?php echo $mddct_recfrs->deduction_type;  ?></td>
                   <td>
                        <?php if(in_array($emp_data, $salary_ids)){ ?>
                            <input type="text" name="amount[<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>]" class="form-control" value="0.00" style="width:150px;" readonly>
                        <?php } else { ?>
                            <input type="text" name="amount[<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->amount;  ?>" class="form-control" style="width:150px;" >
                        <?php } ?>
                    </td>
                   <td><input type="text" name="rchk_amount[]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->rchk_amount; ?>" class="form-control" style="width:150px;" readonly></td>
               </tr>
           <?php }
           else{?>
              <tr>
                <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
                    <input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                    <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
                    <input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                    <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $fetchrchkdetails->loc_type;?>">
                    <input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $fetchrchkdetails->department_id;?>">
                    <input type="checkbox" name="update[<?php echo $fetchrchkdetails->id; ?>]" class="form-check-input " value="<?php echo $fetchrchkdetails->id;?>" >
                </td>
                <td><?php echo $i;?></td>
                <td><?php
                $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$emp_srvc_id'");
                $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                if($ftchnmres1->ref_id != 0){
                    echo $ftchnmres1->emp_name;
                } else{
                   $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                   $ftchnmres = mysqli_fetch_object($ftchnmqry);
                   echo $ftchnmres->fullname;
               }
               ?>
           </td>
           <td><?php echo $fetchrchkdetails->organisation;  ?></td>
           <td><?php echo $fetchrchkdetails->lname;  ?></td>
           <td><?php echo $fetchrchkdetails->dept_name;  ?></td>
           <td><?php
           $ddoctyp_name = mysqli_query($con,"SELECT y.`deduction_type` FROM `hr_monthly_deduction_test` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$ddoc_type'  ");
           $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
           echo $ddoctypname_fetch->deduction_type; ?>
       </td>
       <td><input type="text" name="amount[]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->amount;  ?>" class="form-control" style="width:150px;"></td>
       <td><input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-control" style="width:150px;">
       </td></tr>
   <?php }
   $i++;} ?>
<input type="hidden" id="saveAllIdsVls_dd" value="<?=$dataIds?>">
</table>
    <div class="col-lg-12">
        <div class="col-lg-4">
          <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;" required></textarea>
        </div>
        <div class="col-lg-8">
            <span>
              <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
              <input type="submit" name="verifyddoction" value="VERIFY"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
            </span>
        </div>
    </div>
</form>
</div>
</div>
<?php }
else if($result->approval_status == '2' || $result->approval_status == '0' && $result->status == '1'){
    ?>
    <div class="row" style="margin-top:10px;">
        <form action="actionpg_monthly_deduction.php" >
            <div class="panel panel-default">
                <table class="table table-striped table responsive">
                    <tr>
                        <th>#sl no.</th>
                        <th>Employee Name</th>
                        <th>Organisation</th>
                        <th>Location</th>
                        <th>Department</th>
                        <th>Deduction Type</th>
                        <th>Verified Amount</th>
                    </tr>
                    <?php
                        $month = $_GET['month'];
                        $org = $_GET['org'];
                        $loc = $_GET['loc'];
                        $ddoc_type = $_GET['ddoc_type'];
                        $verified_details = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction_test` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");
                        $i=1;
                        while($ftchvrfydetails = mysqli_fetch_object($verified_details)){
                           ?>
                           <tr>
                            <td><?php echo $i;?></td>
                            <td>
                                <?php
                                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$ftchvrfydetails->emp_srvc_reg_id'");
                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                                    if($ftchnmres1->ref_id != 0){
                                        echo $ftchnmres1->emp_name;
                                    } else{
                                      $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                      echo $ftchnmres->fullname;
                                    }
                                ?>
                            </td>
                          <td><?php echo $ftchvrfydetails->organisation;  ?></td>
                          <td><?php echo $ftchvrfydetails->lname;  ?></td>
                          <td><?php echo $ftchvrfydetails->dept_name;  ?></td>
                          <td><?php echo $ftchvrfydetails->deduction_type;  ?></td>
                          <td><?php echo $ftchvrfydetails->verified_amount;  ?></td>
                    <?php $i++;} ?>
              </table>
          </div></form>

      </div>
  <?php }
                 else if($result->status == '0'){
    ?>
    <div class="panel panel-default">
        <div class="panel-body">
            <div class="row" style="margin-top:10px;">
                <table class="table table-striped table responsive">
                 <tr>
                    <th>#sl no</th>
                    <th>Employee Name</th>
                    <th>Organisation</th>
                    <th>Location</th>
                    <th>Department</th>
                    <th>Deduction Type</th>
                    <th>Amount</th></tr>
                    <?php
                    $month = $_GET['month'];
                    $org = $_GET['org'];
                    $loc = $_GET['loc'];
                    $ddoc_type = $_GET['ddoc_type'];

                    $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction_test` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");

                    $i=1;

                    while($fetchemidetails = mysqli_fetch_object($emidetails)){
                       ?>

                       <tr>

                        <td><?php echo $i;?></td>
                        <td><?php

                        $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                        $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                        if($ftchnmres1->ref_id != 0){
                            echo $ftchnmres1->emp_name;
                        } else{
                          $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                          $ftchnmres = mysqli_fetch_object($ftchnmqry);
                          echo $ftchnmres->fullname;
                      }

                  ?></td>
                  <td><?php echo $fetchemidetails->organisation;  ?></td>
                  <td><?php echo $fetchemidetails->lname;  ?></td>
                  <td><?php echo $fetchemidetails->dept_name;  ?></td>
                  <td><?php echo $fetchemidetails->deduction_type;  ?></td>
                  <td><?php echo $fetchemidetails->amount;  ?></td>
                  <?php $i++;} ?>
              </table>
          </div></div>
      </div>
  <?php }
  else{
    ?>
    <div class="row" style="margin-top:10px;">
        <div class="panel panel-default">
          <table class="table table-striped table responsive">
             <tr>
                <th>#sl no</th>
                <th>Employee Name</th>
                <th>Organisation</th>
                <th>Location</th>
                <th>Department</th>
                <th>Deduction Type</th>
                <th>Amount</th></tr>
                <?php
                $month = $_GET['month'];
                $org = $_GET['org'];
                $loc = $_GET['loc'];
                $ddoc_type = $_GET['ddoc_type'];
                $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction_test` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");

                $i=1;
                while($fetchemidetails = mysqli_fetch_object($emidetails)){
                   ?>
                   <tr>
                    <td><?php echo $i;?></td>
                    <td><?php
                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);
                    if($ftchnmres1->ref_id != 0){
                        echo $ftchnmres1->emp_name;
                    } else{
                      $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                      $ftchnmres = mysqli_fetch_object($ftchnmqry);
                      echo $ftchnmres->fullname;
                  }
              ?></td>
              <td><?php echo $fetchemidetails->organisation;  ?></td>
              <td><?php echo $fetchemidetails->lname;  ?></td>
              <td><?php echo $fetchemidetails->dept_name;  ?></td>
              <td><?php echo $fetchemidetails->deduction_type;  ?></td>
              <td><?php echo $fetchemidetails->amount;  ?></td>
              <?php $i++;} ?>
          </table>
      </div>
  </div>
<?php }
?>
</div>
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript" src="deduction_js_function.js"></script>