<?php require_once('../../auth.php');?>
<?php require_once('../../config.php'); ?><!--
   ::Page Nomenclature::
   # Module Name: HR - ARREAR
   # Page Name:  Arrear Rquest (addarrear.php)
   # About Page: This page is used Request raise for arrear.
   # Creation By: Subhankar Tripathy
   # Creation Date: 
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<?php require_once ('../../new_header.php'); ?>

<?php  include('../attendance_function.php'); ?>
<?php include('../../workflownotif.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<title>Arrear Add : Suryam Group</title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
  <!-- script and css for search select box -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
    $(document).ready(function () {
      $('#year').selectize({
        sortField: 'text'
      });
    });
</script>
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
.requered {
    color : red;
}
</style>
<style>
.disable{
pointer-events:none;
background:grey;
}
</style>
<?php 
if(isset($_POST['arrearsbmt'])) { // Add query
    $emp_id             = $_POST['emp_id'];
    // $master_id = $_POST['tab_id'];
    $month              = $_POST['month'];
    $year               = mysqli_real_escape_string($con, $_POST['year']);
    $remarks            = mysqli_real_escape_string($con, $_POST['remarks']);
    $l_adjast           = $_POST['l_adjast'];
    $ab                 = $_POST['ab'];
    $total_no_days      = $_POST['total_no_days'];
    $wol                = $_POST['wol'];
    $total_leave_count  = $_POST['total_leave_count'];
    $dep                = $_POST['dep'];
    $org                = $_POST['org'];
    $stage_no           = 0;
    $status             = 0;
    $created_on         = date('Y-m-d H:i:s');
    $created_by         = $_SESSION['ERP_SESS_ID'];
    $master_id          = 0;

    $insqry             = mysqli_query($con, "INSERT INTO `hr_arrear_enrty` (`emp_id`, `master_id`, `year`, `month`, `remarks`,`stage_no`,`status`,`created_on`,`l_adjast`,`absent`,`total_no`,`wol`,`total_count_leave`,`created_by`,`dep_id`,`org_id`) VALUES 
 ('$emp_id', '$master_id', '$year', '$month', '$remarks', '$stage_no','$status','$created_on','$l_adjast','$ab','$total_no_days','$wol','$total_leave_count','$created_by','$dep','$org')");
    if($insqry) {
        $last_id        = mysqli_insert_id($con);
        $total_record   = count($_POST['check_name']);
        for($i = 0; $i < $total_record; $i++) {
            $date       = $_POST['check_name'][$i];
            $status     = $_POST['status'][$i];
            $message    =  mysqli_real_escape_string($con,$_POST['message'][$i]);
            $remarkss   =  mysqli_real_escape_string($con,$_POST['messagechild'][$i]);
            $leve_adj   =  $_POST['lvad'][$i];
            $status_location =  mysqli_real_escape_string($con,$_POST['status_location'][$i]);
        
            $expn_sql_prev =  "INSERT INTO `hr_arrear_detail` (`arrear_id`,`date`,`remarks`,`leave_adjest`,`status`,`message`,`arrear_att_type`) VALUES ('$last_id','$date','$remarkss','$leve_adj','$status','$message','$status_location')";
            $sql7 = mysqli_query($con, $expn_sql_prev);
        }

        $sql = mysqli_query($con, "INSERT INTO `hr_arrear_message` (`arrear_id`, `arrear_type_id` `emp_id`, `status`, `stage_no`,`message`,`stage_remark`,`created_on`) VALUES ('$last_id', '0', '$emp_id', '0', '0','$remarks','Request Raised', '$created_on')");
        $url = 'hr/arrear/mngarrear.php';
        //  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
        //  $getmenid = mysqli_fetch_object($getmenuid);
        //  $menuid = $getmenid->id;
        $menuid = getMenuById($con,$url);// provide menu id
        $deptid = getdeptid($con,$created_by);
        $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$created_by);
        $last_id = $last_id;
        $notificationmsg = "Arrear Apply Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
        sendWfnotification($con,$notificationmsg,$last_id,"Arrear_leave",'','',$employeeid,"hr/arrear/mngarrear.php",'');
        echo "<script>window.location.href = 'mngarrear.php'</script>";
    } else {
        $msg = "Apply again";
        echo "<script>window.location.href = 'addarrear.php'</script>";
    }
}

?>
<?php 
if(isset($_POST['arrearsupdate'])) { // Update query
    $id             = $_POST['id'];
    $remarks        = mysqli_real_escape_string($con, $_POST['remarks']);
    $l_adjast       = $_POST['l_adjast'];
    $ab             = $_POST['ab'];
    $total_no_days  = $_POST['total_no_days'];
    $wol            = $_POST['wol'];
    $stage_no       = 0;
    $status         = 0;
    $created_on     = date('Y-m-d H:i:s');
    $created_by     = $_SESSION['ERP_SESS_ID'];
    $charityadd     = mysqli_query($con, "UPDATE hr_arrear_enrty SET `remarks` = '$remarks',`stage_no` = '$stage_no',`status` = '$status',`l_adjast` = '$l_adjast',`absent` = '$ab',`total_no` = '$total_no_days', `wol` = '$wol' WHERE id = $id");
    $total_record    = count($_POST['check_name']);
    if($total_record != 0 || $total_record != '') {
        $delete = mysqli_query($con, "DELETE FROM hr_arrear_detail WHERE arrear_id = $id");
        for($i = 0; $i < $total_record; $i++) {
            $date           = $_POST['check_name'][$i];
            $status         = $_POST['status'][$i];
            $message        =  mysqli_real_escape_string($con,$_POST['message'][$i]);
            $remarkss       =  mysqli_real_escape_string($con,$_POST['messagechild'][$i]);
            $leve_adj       =  $_POST['lvad'][$i];
            $expn_sql_prev  =  "INSERT INTO `hr_arrear_detail` (`arrear_id`,`date`,`remarks`,`leave_adjest`,`status`,`message`) VALUES ('$id','$date','$remarkss','$leve_adj','$status','$message')";
            $sql7           = mysqli_query($con, $expn_sql_prev);
        }
    }
    $url = 'hr/arrear/addarrear.php';
    //  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
    //  $getmenid = mysqli_fetch_object($getmenuid);
    //  $menuid = $getmenid->id;
    $menuid = getMenuById($con,$url);// provide menu id
    $deptid = getdeptid($con,$created_by);
    $employeeid = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,$created_by);
    $last_id = $last_id;
    $notificationmsg = "Arrear Edit By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
    sendWfnotification($con,$notificationmsg,$last_id,"Arrear_leave",'','',$employeeid,"hr/arrear/mngarrear.php",'');
    echo "<script>window.location.href = 'mngarrear.php'</script>";
}
?>
<?php
if(isset($_GET['id'])) {
    $id         = $_GET['id'];
    $edit_data  = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id` = $id");
    $edit_value = mysqli_fetch_object($edit_data);
}
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1"><?php if(isset($_GET['id'])){echo "Update Arrear Form";}else{echo "Arrear Leave Apply Form";}?></h4>
                  
              </div>
              <?php?>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <form name="form" method="post" action="addarrear.php" class="forms-sample" enctype="multipart/form-data">
                   <?php 
                   if(isset($_GET['id'])) {?>
                       
                    <input type="hidden" name="id" value="<?php echo $_GET[id];?>">   
                <?php   }
                   ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Request By</label>
                                            <input class="form-control" value="<?php echo $_SESSION['ERP_SESS_FULLNAME'];?>" readonly>
                                            <input type="hidden" name="emp_id" value="<?php echo $name_id;?>">
                                        </div>
                                    </div>
                                       <?php 
                                       $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type,p.id as org_id,z.id as dep_id FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$name_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type,p.id as org_id,z.id as dep_id FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$name_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
                                      
	                                     $dept = $afmstrdata->dept_name;
	                                     $dep_id = $afmstrdata->dep_id;
	                                     $org_id = $afmstrdata->org_id;
                                         $location = $afmstrdata->lname;
                                         $org = $afmstrdata->organisation;
                                         $empid = $afmstrdata->empID;
                                         $loc_id = $afmstrdata->loc_id;
                                         $loc_type = $afmstrdata->loc_type;
                                         $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
                                         $ob_data = mysqli_fetch_object($qry_ob);
                                         $monthly_ob = $ob_data->monthly_ob;
                                         $f_date = date('Y-m-01');
                                         $l_date = date('Y-m-t');
                                         $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND 
                                         (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
                                         $full_leave = mysqli_num_rows($qry_fullday_leave);
                                       
                                           $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND 
                                           y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                                           $half_leave = mysqli_num_rows($qry_halfday_leave); 
                                           $half_leave_data = $half_leave * 0.5;
                                           $total_leave_data = $half_leave_data + $full_leave;
                                           $lv_blnc = $monthly_ob - $total_leave_data;
                                        
                                         ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Department</label>
                                            <input class="form-control" value="<?php echo $dept;?>" readonly>
                                             <input type="hidden" name="dep" value="<?php echo $dep_id;?>" readonly>
                                        </div>
                                    </div>
                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Organization</label>
                                            <input class="form-control" value="<?php echo $org; ?>" readonly>
                                            <input type="hidden" name="org" value="<?php echo $org_id;?>" readonly>
                                        </div>
                                    </div>
                                    
                                <!--      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Year <span class="requered">*</span></label>
                                            <select class="form-control" name="year" id="year"  <?php if(isset($_GET['id'])) {echo 'disabled';}?> onchange="month_found()">
                                                <?php 
                                                if(isset($_GET['id'])) {
                                                    echo '<option value="'. $edit_value->year . '">' .$edit_value->year.'</option>';
                                                }
                                                ?>
                                                <option value="">-- Select Year --</option>
                                                <?php
                                               foreach(range(2022, (int)date("Y")) as $year) {
                                                    echo "<option value='".$year."'>".$year."</option>";
                                                } ?>
                                                
                                                </select>
                                        </div>
                                         <div class="col-md-12" id="errch_message_yr" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="year_message"></strong>
                                      </div>
                                    </div>
                                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Month <span class="requered">*</span></label>
                                        <select class="form-control" id="month" name="month" onchange="attendance_report();liv_forwrd();" <?php if(isset($_GET['id'])) {echo 'disabled';}?>>
                                             <?php 
                                                if(isset($_GET['id'])) {
                                                    echo '<option value="'. $edit_value->month . '">' . date("F", mktime(null, null, null, $edit_value->month)).'</option>';
                                                }
                                                ?>
                                            
                                        </select>
                                      </div>
                                       <div class="col-md-12" id="errch_message" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="month_message"></strong>
                                      </div>
                                     
                                    </div>-->
                                    <?php
                                    $chkattmnth = mysqli_query($con,"SELECT a.`pyear`,a.`pmonth` FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`='$_SESSION[ERP_SESS_ID]' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                      $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                      $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                      if($chkattmnthrw >0)
                                      {
                                           // $ldt =  $chkattmnthrs->dater;
                                          // $date = "2021-02-01";

                                           $newyr = $chkattmnthrs->pyear;
                                          
                                           $newmnth = $chkattmnthrs->pmonth;
                                          
                                      }
                                   
                                    
                                    
                                    ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Year <span class="requered">*</span></label>
                                            <select class="form-control" name="year" id="year"  <?php if(isset($_GET['id'])) {echo 'disabled';}?> onchange="month_found()">
                                                <?php 
                                                if(isset($_GET['id'])) {
                                                    echo '<option value="'. $edit_value->year . '">' .$edit_value->year.'</option>';
                                                }
                                                ?>
                                                <option value="">-- Select Year --</option>
                                                <?php
                                              // foreach(range(2022, (int)date("Y")) as $year) {
                                                    echo "<option value='".$newyr."'>".$newyr."</option>";
                                                //} ?>
                                                
                                                </select>
                                        </div>
                                         <div class="col-md-12" id="errch_message_yr" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="year_message"></strong>
                                      </div>
                                    </div>
                                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Month <span class="requered">*</span></label>
                                        <select class="form-control" id="month" name="month" onclick="attendance_report();liv_forwrd();" <?php if(isset($_GET['id'])) {echo 'disabled';}?>>
                                             <?php 
                                               /* if(isset($_GET['id'])) {
                                                    echo '<option value="'. $edit_value->month . '">' . date("F", mktime(null, null, null, $edit_value->month)).'</option>';
                                                }*/
                                                 echo '<option value="'. $newmnth . '">' . date("F", mktime(null, null, null, $newmnth)).'</option>';
                                                ?>
                                            
                                        </select>
                                      </div>
                                       <div class="col-md-12" id="errch_message" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="month_message"></strong>
                                      </div>
                                     
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                            <label>Leave Forwarded</label>
                                             <?php 
                                                if(isset($_GET['id'])) {
                                                     $qryf = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$edit_value->emp_id' 
                                                   UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$edit_value->emp_id');");
                                                   $edit_valueafmstrdataf = mysqli_fetch_object($qryf);
                                                   $edit_valueempidf = $edit_valueafmstrdataf->empID;
                                                   $editdate = date('Y-m-d', strtotime(date("$edit_value->year-$edit_value->month")." +1 month"));
                                                // $editdate = $edit_value->year.'-'.$edit_value->month.'-'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$edit_valueempidf' AND `per_month_1st_date` < '$editdate'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
                                                }
                                                ?>
                                            <text class="form-control" id="lv_frw" readonly><?php if(isset($_GET['id'])) { echo $obj->monthly_cb;}?></text>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <fieldset disabled>
                                           <div class="form-group">
                                                <label for="disabledSelect">Leave Blance</label>
                                                <input class="form-control" type="text" value = '<?php echo $lv_blnc; ?>' readonly>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                            
                            <?php if(isset($_GET['id'])){?>
                             <table class="table table-striped table-bordered table-hover order_teb" id="subhan_vali">
                       <thead>
                          <tr>
                                                <th>Select</th>
												<th>Date of Absents</th>
												<th>Type of Leave</th>
												<th>Manual/Auto</th>
												<th>Punch In</th>
												<th>Punch OUT</th>
												<th>Deduction Type</th>
                                                <th>Leave Adjustment</th>
                                                <th>Remarks</th> 
                        </tr>
                       </thead>
                       <tbody>
                           <?php
                          
                                  $loc_id = $afmstrdata->loc_id;
                                  $loc_type = $afmstrdata->loc_type;
                                  $emp_id = $edit_value->emp_id;
                               
                                $query = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE `arrear_id` = '$id'");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
                              ?>
                          <tr>
                          
                              <td>
                              <input class="check_number checkselect disable" checked data-type="<?php echo $fetch->status;?>" type="checkbox" id="check<?php echo $date; ?>" name="check_name[]" class="form-check-input old" value="<?php echo $fetch->date; ?>" onClick="checkboxes();calculation(this)"
                             >
                              </td>
                                        
                                        <script>
                                        
                                        function checkboxes(){
                                           let selectedCount = 0;
                                             let checked_num =  $('input[type="checkbox"]:checked');
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[0].childNodes[1].getAttribute('data-type');
                                            if(leave_value == 'A')
                                            selectedCount+= 1;
                                            else
                                            selectedCount+= 0.5;
                                            }
                                           
                                          document.getElementById("t_days_n").innerHTML = selectedCount;
                                          document.getElementById("t_days_n_v").value = selectedCount;
                                        }
                                        </script>
										 <td>
										 <?php 
										 $newDate = date("d-m-Y", strtotime($fetch->date)); echo $newDate;?></td>
										 <td><?php 
										 
										      if($fetch->status == A){echo "Full Day Deduction";}else if($fetch->status == HD){echo "Half Day Deduction";}else if($fetch->status == FHD){echo "1ST Half Deduction";}else if($fetch->status == SHD){echo "2ND Half Deduction";}else if($fetch->status == FHP){echo "2ND Half Deduction";}
										 
										 ?>
										 
										 <input type="hidden" name ="status[]" value="<?php echo $fetch->status; ?>">
										 </td> 
										 <td>
										     <?php
										     $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$fetch->date' AND status='1'");
										     $morp_e = mysqli_fetch_object($morp);
										     $entydatatype = $morp_e->in_status;
										     if($entydatatype == '1'){
										         echo "Bio Entry";
										     }else if($entydatatype == '2'){
										         echo "Manual Entry";
										     }else{
										         echo "NA";
										     }
										     ?>
										 </td>
										 <td>
										     <?php
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$fetch->date' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
										      
										      
										         if($loc_type == 'office')
                                                {
                                                $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated = '$newDate'");
                                                $ftchtmrs = mysqli_fetch_object($ftchtm);
                                                $mstrin = $ftchtmrs->in_time;
                                                $mstrin2 =date('H:i:s',strtotime($mstrin));
                                                //echo $row['p_in_time'];
                                                       if($row['f_in_time'] != '0000-00-00 00:00:00' )
                                                       {
                                                          //echo 'hi';
                                                           $fptm=$row['f_in_time'];
                                                              $oin=date('H:i:s',strtotime($fptm));
                                                              echo $oin;
                                                       }
                                                     else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2)
                                                           {
                                                         //echo 'hlo';
                                                              $ptm=$row['p_in_time'];
                                                              $oin=date('H:i:s',strtotime($ptm));
                                                              echo $oin;
                                                    
                                                             }
                                                      else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2)
                                                            {
                                                            //echo 'df';
                                                                 $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                                                                 $chkodrw = mysqli_num_rows($chkod);
                                                                 if($chkodrw>0)
                                                                   {
                                                           
                                                                     $oin =$mstrin2;
                                                                      echo $oin;
                                                        
                                                                    }
                                                                 else{
                                                                     $ptm=$row['p_in_time'];
                                                                     $oin=date('H:i:s',strtotime($ptm));
                                                                      echo $oin;
                                                                      }
                                                    
                                                    
                                                            }
                                                       else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2)
                                                            {
                                                           //echo 'gh';
                                                                 $ptm=$row['p_in_time'];
                                                                $oin=date('H:i:s',strtotime($ptm));
                                                                 echo $oin;
                                                            }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2)
                                                             {
                                                          //echo 'kl';
                                                                 $mtm=$row['m_in_time'];
                                                                 $oin=date('H:i:s',strtotime($mtm));
                                                                echo $oin;
                                                             } 
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2)
                                                             {
                                                          //echo 'jk';
                                                     
                                                                 $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                                                                 $chkodminrw = mysqli_num_rows($chkodmin);
                                                                 if($chkodminrw>0)
                                                                   {
                                                         
                                                                      $oin =$mstrin2;
                                                                      echo $oin;
                                                                     }
                                                                 else{
                                                                     $mtm=$row['m_in_time'];
                                                                     $oin=date('H:i:s',strtotime($mtm));
                                                                     echo $oin;
                                                                     }
                                                
                                                                }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2)
                                                                {
                                                         // echo 'lm';
                                                                   $mtm=$row['m_in_time'];
                                                                   $oin=date('H:i:s',strtotime($mtm));
                                                                    echo $oin;
                                                                  }
                                                      else {
                                                              $oin='00:00:00';
                                                              echo $oin;
                                                            }
                                                }
                                                else
                                                {
                                                    $oin='00:00:00';
                                                    echo $oin;
                                                }
                                                ?>
										 </td>
										 <td>
										     <?php 
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$fetch->date' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
                                                if($loc_type == 'office')
                                                {
                                                  if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
                                                   {
                                                    //echo $row['p_out_time'].'<br>';
                                                    $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id'");
                                                    $ftchotmrs = mysqli_fetch_object($ftchotm);
                                                    $mstrout=$ftchotmrs->out_time;
                                                    $mstrout2 =date('H:i:s',strtotime($mstrout));
                                                    //echo $mstrout2;
                                                    if($row['f_out_time'] != '0000-00-00 00:00:00' )
                                                   {
                                                     $fotm=$row['f_out_time'];
                                                     $oout=date('H:i:s',strtotime($fotm));
                                                     echo $oout;
                                                
                                                    } 
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2 )
                                                    {
                                                              $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2)
                                                      {
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                               
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                 
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                        
                                                        
                                                      }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                         $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                     }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3')
                                                       {
                                                        
                                                         $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodmoutrw = mysqli_num_rows($chkodmout);
                                                         if($chkodmoutrw>0)
                                                         {
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                         }
                                                         else{
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                             }
                                                         //echo 'hi';
                                                
                                                        }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                    }
                                                    else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                                                       {
                                                         
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                                 $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                       }
                                                    else {
                                                        $oout='00:00:00';
                                                       echo $oout;
                                                      }
                                                
                                                }
                                                  else
                                                   {
                                                    echo '00:00:00';
                                                   }
                                                }
                                                else
                                                {
                                                  echo '00:00:00';   
                                                }
                                                ?>
										 </td>
										 <td><?php echo $fetch->message;?>
										 <input type="hidden" name="message[]" value="<?php echo $fetch->message;?>">
										 </td>
                                         <td>
                                             <select class="form-control selectpicker" data-type="<?php echo $fetch->status ;?>" name="lvad[]" id="lvad<?php echo $i;?>" onchange="select_data(this)">
                                                 <?php if(isset($_GET['id'])){ ?>
                                                 <option value="<?php echo $fetch->leave_adjest;?>"><?php echo $fetch->leave_adjest;?></option>
                                               <?php  }?>
                                                 <option value="NO">NO</option>
                                              <option value="YES">YES</option>
                                            </select>
                                         </td>

                                         <td>
                                         <input type="text" name="messagechild[]" value="<?php
                                        echo $fetch->remarks;?>" class="form-control">
                                         </td>
                             </tr>
                        <?php 
                        $i++;
                          } ?>
                    
                       </tbody>
                    </table>
                            
                            
                            
                            
                           <?php }?>
                            
                            <div class="row">
                                <div id="example_load" style="display: none">
                                   <div id="preloader-background">
                                   <div id="circle-loader"></div>
                                   <svg id="centre-logo" width="0.833in" height="0.931in">
                                    <?php $sql = mysqli_query($con, "SELECT `value` FROM site_setting_tbl WHERE code='loader'");$data = mysqli_fetch_object($sql);?>
                                       <image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/<?php echo $data->value;?>" />
                                   </svg>
                                </div>
          
                                   </div>
                                </div>
                                <div id ="atten_reports">
               
                                 </div>
                
                
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Total Count of Leave  Selected</label>
                                            <text class="form-control" id="t_days_n" readonly><?php if(isset($_GET['id'])) { echo $edit_value->total_count_leave;}?></text>
                                                <input type="hidden" id="t_days_n_v" name="total_leave_count" value="<?php if(isset($_GET['id'])) { echo $edit_value->total_count_leave;}?>">
                                                
                                            </text>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Leave Adjusted</label>
                                            <text class="form-control" id="l_adjast" readonly><?php if(isset($_GET['id'])) { echo $edit_value->l_adjast;}?></text>
                                            <input type="hidden" id="l_adjast_v" name="l_adjast" value="<?php if(isset($_GET['id'])) { echo $edit_value->l_adjast;}?>">
                                        </div>
                                    </div>
                                   <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Absent</label>
                                            <text class="form-control" id="ab" readonly><?php if(isset($_GET['id'])) { echo $edit_value->absent;}?></text>
                                            <input type="hidden" id="ab_v" name="ab" value="<?php if(isset($_GET['id'])) { echo $edit_value->absent;}?>">
                                        </div>
                                    </div>
                                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Without Leave Adjustment</label>
                                            <text class="form-control" id="wol" readonly><?php if(isset($_GET['id'])) { echo $edit_value->wol;}?></text>
                                            <input type="hidden" id="wol_v" name="wol" value="<?php if(isset($_GET['id'])) { echo $edit_value->wol;}?>">
                                            
                                        </div>
                                    </div>
                                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Arrear Alow</label>
                                       <text class="form-control" id="total_no_days" readonly><?php if(isset($_GET['id'])) { echo $edit_value->total_no;}?></text>
                                       <input type="hidden" id="total_no_days_v" name="total_no_days" value="<?php if(isset($_GET['id'])) { echo $edit_value->total_no;}?>">
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Remarks <span class="requered">*</span></label>
                                            <textarea class="form-control" name="remarks" id="remarks" rows="3"><?php if(isset($_GET['id'])) { echo $edit_value->remarks;}?></textarea>
                                        </div>
                                         <div class="col-md-12" id="errorremarks" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="remarksmmsg"></strong>
                                          </div>
                                    </div>
                              <div class="col-lg-12"> 
                               <input type="submit" name="<?php if(isset($_GET['id'])){echo "arrearsupdate";} else{echo "arrearsbmt";}?>" id="arrsbmt" class="btn btn-success float-right" value="<?php if(isset($_GET['id'])){echo "Update";} else{echo "Submit";}?>">
                            </div>
                
                </form>
                            </div>  
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
    <script>
	// Form Validation
	$(document).ready(function() {
		$("#arrsbmt").click(function() {
		    var year = $("#year").val();
			var month = $("#month").val();
            var remarks = $("#remarks").val();
            var remarkstable = document.querySelectorAll('[id^=remarkstable]');
            var check_data = document.querySelectorAll("input[name^='check']:checked");
			// Checking for Blank Fields.
			if (year == ''){
				$("#year_message").html("Select Year");
               $("#errch_message_yr").show().delay(6000).fadeOut();
               $('#year').css("border","1px solid #ec1313");
               $('#year').focus();
               return false;
			}
			else if (month == '') {
				$("#month_message").html("Select Month");
               $("#errch_message").show().delay(6000).fadeOut();
               $('#month').css("border","1px solid #ec1313");
               $('#month').focus();
               return false;
			}else if(month !='' && (check_data.length) == 0){
                  $(subhan_vali).css("border", "2px solid #ec1313");
                  alert("Select Date of Attendance altist one.");
                  return false;
            }
	    	else if (remarks == '') {
			$("#remarksmmsg").html("Remarks Requer");
               $("#errorremarks").show().delay(6000).fadeOut();
                $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();
			return false;
	    	}
			 else {
				return true;
			}
		});
	});
</script>
    <script>
function attendance_report(){
    var month = $('#month').val();
    var year = $('#year').val();
    var loc_id = <?php echo $loc_id; ?>;
    var loc_type = '<?php echo $loc_type; ?>';
    var emp_id = <?php echo $name_id;?>;
    var empid = <?php echo $empid; ?>;
    if(month != '' && year != ''){
        $('#example_load').show();
$.ajax({
  url:"<?php echo SITE_URL; ?>/basic/hr/arrear/attreoprt_ajax.php",
  data:{month : month,year : year,loc_id : loc_id,loc_type : loc_type,emp_id : emp_id,empid: empid },
  type:'POST',
  success:function(response) {
      $('#example_load').hide();
      var resp = $.trim(response); 
      $("#atten_reports").html(resp);
  }
});
    }else{
        alert("Select Month and Year Properly"); 
        location.reload();
    }
}

    </script>
    <script>
function liv_forwrd(){
  var month = $('#month').val();
    var year = $('#year').val();
    var empid = <?php echo $empid; ?>;
    if(month != '' && year != ''){
$.ajax({
  url:"<?php echo SITE_URL; ?>/basic/hr/arrear/arrear_ajax.php",
  data:{month : month,year : year,empid : empid },
  type:'POST',
  success:function(response) {
      var resp = $.trim(response);
      let data = JSON.parse(resp);
      document.getElementById("lv_frw").innerHTML = data['monthly_cb'];
  }
});
    }else{
        alert("Select Month and Year Properly"); 
        location.reload();
    }
}
</script>
    <script>
/*function month_found(){
    var year = $('#year').val();
$.ajax({
  url:"<?php echo SITE_URL; ?>/basic/hr/arrear/total_day_ajax.php",
  data:{year : year },
  type:'POST',
  success:function(response) {
      var resp = $.trim(response);
    $("#month").html(resp);
  }
  
});
}*/
</script>
<script>
<?php
$f_date = date('Y-m-d', strtotime(date("$edit_value->year-$edit_value->month")." +1 month"));
$qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$f_date'  ORDER BY `id` DESC LIMIT 1");
$lvf = mysqli_fetch_object($qry_leave_frwd);
$cb = $lvf->monthly_cb;
?>

  function select_data(e){
            let lfv = <?php echo $cb;?>;
                                             
                                            let nocount = 0; 
                                             let count = 0;
                                             let leave_county = 0;
                                             let leave_countn = 0;
                                             let checked_num =  $('.checkselect:checked');
                                            // console.log(checked_num);
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[7].childNodes[1].getAttribute('data-type');
                                                //console.log(leave_value);
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='yes'){
                                            count++;
                                             if(leave_value == 'A')
                                            leave_county+= 1;
                                            else
                                            leave_county+= 0.5;
                                            }
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='no'){
                                            nocount++;
                                             if(leave_value == 'A')
                                            leave_countn+= 1;
                                            else
                                            leave_countn+= 0.5;
                                            }
                                            }
                                            if(leave_county > lfv){
                                                let ab = leave_county - lfv;
                                                let no = Math.abs(leave_county - nocount);
                                                let total = lfv + leave_countn;
                                                // let total = lfv + ab + no;
                                               document.getElementById('l_adjast').innerHTML = lfv; 
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = leave_countn;
                                               
                                               document.getElementById('l_adjast_v').value = lfv; 
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = leave_countn;
                                            }else{
                                                let ab = 0;
                                                let no = Math.abs(leave_county - nocount);
                                                let total = leave_county + leave_countn;
                                                document.getElementById('l_adjast').innerHTML = leave_county;
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = leave_countn;
                                               
                                               document.getElementById('l_adjast_v').value = leave_county;
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = leave_countn;
                                            }
    
    
}


function calculation(e){
                                             let lfv = <?php echo $cb;?>;
                                             let counth = 0;
                                             let nocounth = 0;
                                             let nocount = 0;
                                             let count = 0;
                                             let leave_county = 0;
                                             let leave_countn = 0;
                                             let checked_num =  $('input[type="checkbox"]:checked');
                                             for(let i=0;i<checked_num.length;i++){
                                                let tdNodes = [];
                                                let tds = checked_num[i].parentNode.parentNode.childNodes;
                                                for(let j=0;j<tds.length;j++){
                                                if(tds[j].nodeName.toLowerCase() === 'td')
                                                tdNodes.push(tds[j])
                                                }
                                                let leave_value = tdNodes[0].childNodes[1].getAttribute('data-type');
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='yes'){
                                            count++;
                                            if(leave_value == 'A')
                                            leave_county+= 1;
                                            else
                                            leave_county+= 0.5;
                                            }
                                            if(tdNodes[7].childNodes[1].value.toLowerCase()==='no'){
                                            nocount++;
                                            
                                            if(leave_value == 'A')
                                            leave_countn+= 1;
                                            else
                                            leave_countn+= 0.5;
                                            }
                                            }
                                            if(leave_county > lfv){
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = totaly - lfv;
                                                // let total = lfv + ab + nocount;
                                                let total = lfv + leave_countn;
                                               document.getElementById('l_adjast').innerHTML = lfv; 
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = lfv; 
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }else{
                                                let totaly = leave_county;
                                                let totaln = leave_countn;
                                                let ab = 0;
                                                let total = leave_county + leave_countn;
                                                document.getElementById('l_adjast').innerHTML = totaly;
                                               document.getElementById('ab').innerHTML = ab;
                                               document.getElementById('total_no_days').innerHTML = total;
                                               document.getElementById('wol').innerHTML = totaln;
                                               
                                               document.getElementById('l_adjast_v').value = totaly;
                                               document.getElementById('ab_v').value = ab;
                                               document.getElementById('total_no_days_v').value = total;
                                               document.getElementById('wol_v').value = totaln;
                                            }
                                        }
</script>
    <script>
// function month_active(){
//   document.getElementById("month").disabled = false;
// }
// </script>
    <script>
        //countrycode js ------------>
        $(function() {
          $("#country").change(function() {
            let countryCode = $(this).find('option:selected').data('country-code');
            let value = "+" + $(this).val();
            $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
          });
          
          var code = "+91";
          $('#txtPhone').val(code).intlTelInput();
        });
    </script>
    	<script>

// window.onload = function()
//     {
//         timedHide(document.getElementById('massage_view'), 10);
//         function timedHide(element, seconds)
//     {
//         if (element) {
//             setTimeout(function() {
//                 element.style.display = 'none';
//             }, seconds*1000);
//         }
//     }
//     }
</script>
    <!-- /#page-wrapper -->


   
  




