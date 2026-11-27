<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
     require_once('attendance_function_new.php');


?>
<?php 
if(isset($_POST['adddetails']))
{
    date_default_timezone_set('Asia/Kolkata');
    $attRaise = $_REQUEST['attRaise'];
    $l_id = $_POST['l_id'];
    $l_type = $_POST['l_type'];
    $year = $_POST['year'];
    $month = $_POST['month'];
    $org_id = $_POST['orgIds'];
    
    foreach($_REQUEST['mstr_emp_id'] as $value){
      $emp_id = $_REQUEST['emp_id'][$value];
      $mstr_emp_id = $_REQUEST['mstr_emp_id'][$value];
        // echo "<pre>";
        // echo 'mstr_emp_id :- '.$mstr_emp_id;
        // echo "<br>";
        // print_r($attRaise['mstrEmpId']);
        
    //-----New added of $l_id Start
        if($l_id=='' || $l_id==NULL){
            $qry = mysqli_query($con, "SELECT loc_id FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '$emp_id' ORDER BY id DESC LIMIT 1");
            $rows = mysqli_fetch_object($qry);
            $l_id = $rows->loc_id;
        }if($l_type=='' || $l_type==NULL){
            $qry = mysqli_query($con, "SELECT loc_type FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '$emp_id' ORDER BY id DESC LIMIT 1");
            $rows = mysqli_fetch_object($qry);
            $l_type = $rows->loc_type;
        }if($org_id=='' || $org_id==NULL){
            $qry_chk = mysqli_query($con, "SELECT mstr_ref_id FROM `mstr_emp` WHERE `id` = '$emp_id'");
            $rows = mysqli_fetch_object($qry_chk);
            $mstrRefId = $rows->mstr_ref_id;
    
            $qry_chk_b = mysqli_query($con, "SELECT org_nm FROM `hr_employee_service_register` WHERE `emp_name` = '$emp_id'");
            $nmRows = mysqli_num_rows($qry_chk_b);
            if($nmRows>0){
              $rows = mysqli_fetch_object($qry_chk_b);
              $org_id = $rows->org_nm;  
            }else{
              $qry_chk_a = mysqli_query($con, "SELECT org_nm FROM `hr_employee_service_register` WHERE `ref_id` = '$mstrRefId'");
              $rows = mysqli_fetch_object($qry_chk_a);
              $org_id = $rows->org_nm; 
            }
          }
    //-----New added of $l_id END
            
      if(in_array($mstr_emp_id, $attRaise['mstrEmpId'])){
        $srvc_reg_id = $_REQUEST['srvc_reg_id'][$value];
        $emp_name = $_REQUEST['emp_name'][$value];
        
        if($org_id==''){
            $org_id = '0';
        }
        $fstlentry = $_REQUEST['fstlentry'][$value];
        $scndlentry = $_REQUEST['scndlentry'][$value];

        $trdlentry = $_REQUEST['trdlentry'][$value];

        $frthlentry = $_REQUEST['frthlentry'][$value];

        $fsteleave = $_REQUEST['fsteleave'][$value];

        $scndeleave = $_REQUEST['scndeleave'][$value];

        $trdeleave = $_REQUEST['trdeleave'][$value];
        $frheleave = $_REQUEST['frtheleave'][$value];
        $ttlpresent = $_REQUEST['ttlpresent'][$value];
        $ttlabsent = $_REQUEST['ttlabsent'][$value];
        $offday = $_REQUEST['offday'][$value];
        $totalrpt = $_REQUEST['totalrpt'][$value];
        $od = $_REQUEST['od'][$value];
        $fl = $_REQUEST['fl'][$value];
        $hl = $_REQUEST['hl'][$value];
        $ap = $_REQUEST['ap'][$value];
        $ab = $_REQUEST['ab'][$value];
        $lb = $_REQUEST['lb'][$value];
        $la = $_REQUEST['la'][$value];
        $aoftch = $_REQUEST['ao'][$value];
        $ldftch = $_REQUEST['ld'][$value];
          //echo $ldftch;
        $pd = $_REQUEST['pd'][$value];
        if($aoftch == '')
        {
            $ao = 0;
        }
        else{
            $ao = $aoftch;
        }
        $created_on = date('Y-m-d h:i:s');
        $hamd_req_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;
        $ot = $_REQUEST['ot'][$value];

//-----------------------(SANJAY)
$fromDate = $year.'-'.$month.'-01';
$toDate = $year.'-'.$month.'-31';
$dateWithEmpID = "SELECT sum(over_time) as otVls FROM hr_attendance_mstr WHERE pdate >= '$fromDate' AND pdate <= '$toDate' AND mstr_emp_id = '$mstr_emp_id' ";
// type = manufacture, and not in Holiday
$notHoliday = " AND loc_type = 'fact'
AND DAYNAME(pdate) not in ('Sunday')
AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";
// No Leave
$noLeave = "  AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))";
// OT
$ot_qry = mysqli_query($con, "$dateWithEmpID AND over_time!='' $notHoliday $noLeave AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))");
$otRows = mysqli_fetch_object($ot_qry);
$otData = $otRows->otVls;
if($otData==''){
  $otData='0';
}else{
  $otData=$ot;
}
//-----------------------(SANJAY)

     
    
      $query = "INSERT INTO hr_attendance_monthly_details(`unique_id`,`emp_id`, `mstr_id`, `emp_srvc_id`, `emp_name`, `l_id`, `l_type`, `pyear`, `pmonth`, `flentry`, `slentry`, `tlentry`, `frthlentry`, `feleave`, `seleave`, `teleave`, `frtheleave`, `present`, `ttlabsent`, `offday`, `totalrpt`, `od`, `fl`, `hl`, `ap`, `ab`, `lb`, `la`, `ao`, `ld`,`pd`, `created_on`, `status`, `ot`, `org_id`) VALUES ('$hamd_req_id','$emp_id','$mstr_emp_id','$srvc_reg_id','$emp_name','$l_id','$l_type','$year','$month','$fstlentry','$scndlentry','$trdlentry','$frthlentry','$fsteleave','$scndeleave','$trdeleave','$frheleave','$ttlpresent','$ttlabsent','$offday','$totalrpt','$od','$fl','$hl','$ap','$ab','$lb','$la','$ao','$ldftch','$pd','$created_on','1','$otData','$org_id')";
      $insqry= mysqli_query($con, $query);
      $lst_id = mysqli_insert_id($con);

    }

  }//ending of foreach loop.

        // echo 'mstr_emp_idsss :- ';
        // print_r($attRaise['mstrEmpId']);
        // exit();
    
    $l_id = $_POST['l_id'];
    $l_type = $_POST['l_type'];
    $year = $_POST['year'];
    $month = $_POST['month'];
    $org_id = $_POST['orgIds'];
    $c_msg = $_POST['c_msg'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    //echo $created_by;
    $created_on2 = date('Y-m-d h:i:s');
   
    if($org_id=='' && $org_id==NULL){$org_id='0';}
if($hamd_req_id=='' && $hamd_req_id==NULL){$hamd_req_id='0';}

    //-------Filter code
    $fltrQryStmnt = "SELECT x.id FROM hr_attendance_monthly_details as x, hr_attendance_appr_details as y WHERE x.unique_id = y.hamd_req_id AND y.fyear='$year' AND y.fmonth='$month' AND y.org_id='$org_id' AND y.hamd_req_id='$hamd_req_id'";
    $fltrQry = mysqli_query($con,$fltrQryStmnt);
    $fltrQryVls = mysqli_num_rows($fltrQry);
    if($fltrQryVls == 0){
        
        $query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `org_id`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `c_msg`, `cmsg_by`, `cmsg_on`, `created_on`, `created_by`, `status`) VALUES ('$l_id','$l_type','$year','$month','$org_id','$hamd_req_id','1','0','0','0','$c_msg','$created_by','$created_on2','$created_on2','$created_by','1')";
    }
    //-------Filter code
    
    // $query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `org_id`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `c_msg`, `cmsg_by`, `cmsg_on`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `created_by`, `status`) VALUES ('$l_id','$l_type','$year','$month','$org_id','$hamd_req_id','1','0','0','0','$c_msg','$created_by','$created_on2','','','','','','','','','','$created_on2','$created_by','1')";
    
    // echo 'query2 :- '.$query2;
    $insqry2= mysqli_query($con, $query2);
    echo mysqli_error($con);
    if($insqry2){
   
      // Ne added Attendance Status form 26-07-2024 (SANJAY) --Start
      /*
      $l_type;
      $year;
      $month;
      $mstr_emp_id;
      $hamd_req_id;
      */
      
      foreach($attRaise['mstrEmpId'] as $userIdVls){
          
      $loc_type = $l_type;
      $loc_id = $l_id;
      $mstr_emp_id = $userIdVls;
      $id = $mstr_emp_id;
     
    
      $sltQry_a = "SELECT pdate, p_in_time, m_in_time, od_in_time, in_app_status, p_out_time, m_out_time, od_out_time, out_app_status FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '$mstr_emp_id' AND loc_type='$l_type' AND MONTH(pdate)='$month' AND YEAR(pdate)='$year'";
      
      $sltQry = mysqli_query($con, $sltQry_a);
      $att_process_sts = '';
      while($sltRows = mysqli_fetch_object($sltQry)){
        $newDate = $sltRows->pdate;
        $p_in_times = $sltRows->p_in_time;
        $m_in_times = $sltRows->m_in_time;
        $od_in_times = $sltRows->od_in_time;
        $inTms = explode(' ', $od_in_times);
        $od_in_times = $inTms[1];
        $in_app_statuss = $sltRows->in_app_status;
        $inTimes = '00:00:00';
        if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
          $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
        }
        if(($p_in_times!='00:00:00' && $in_app_statuss == '1') && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
              $inTimes = $p_in_times;
        }
        if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
              $inTimes = MIN($p_in_times, $m_in_times);
        }
        if(($p_in_times!='00:00:00' && $in_app_statuss == '1') && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
              $inTimes = MIN($p_in_times, $od_in_times);
        }
        if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
              $inTimes = MIN($m_in_times, $od_in_times);
        }
        if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
              $inTimes = $m_in_times;
        }
        if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
              $inTimes = $od_in_times;
        }
        if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
              $inTimes = $m_in_times;
        }

        $p_out_times = $sltRows->p_out_time;
        $m_out_times = $sltRows->m_out_time;
        $mOutTms = explode(' ', $m_out_times);
        $m_out_times = $mOutTms[1];
        $od_out_times = $sltRows->od_out_time;
        $outTms = explode(' ', $od_out_times);
        $od_out_times = $outTms[1];
        $out_app_statuss = $sltRows->out_app_status;
        $outTimes = '00:00:00';
        if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
            $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
        }
        if(($p_out_times!='00:00:00' && $out_app_statuss == '1') && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
              $outTimes = $p_out_times;
        }
        if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
              $outTimes = MAX($p_out_times, $m_out_times);
        }
        if(($p_out_times!='00:00:00' && $out_app_statuss == '1') && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
              $outTimes = MAX($p_out_times, $od_out_times);
        }
        if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
              $outTimes = MAX($m_out_times, $od_out_times);
        }
        if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
              $outTimes = $m_out_times;
        }
        if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
              $outTimes = $od_out_times;
        }
        if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
              $outTimes = '00:00:00';
        }
        
        include('new_attendance_status.php');
        if($sts_msg==''){
          $stsInsertQry = "INSERT INTO `attendance_status`(`mstr_emp_id`,`unique_id`, `att_date`, `att_in_time`, `att_out_time`, `att_status`) VALUES ('$mstr_emp_id','$hamd_req_id','$newDate','$inTimes','$outTimes','$att_process_sts')";
        }else{
          $stsInsertQry = "INSERT INTO `attendance_status`(`mstr_emp_id`,`unique_id`, `att_date`, `att_in_time`, `att_out_time`, `att_status`, `sts_msg`) VALUES ('$mstr_emp_id','$hamd_req_id','$newDate','$inTimes','$outTimes','$att_process_sts','$sts_msg')";
        }
        
        // echo $stsInsertQry.'<br>';
        $qryFn = mysqli_query($con, $stsInsertQry);

      }
    }



      // Ne added Attendance Status form 26-07-2024 (SANJAY) --End
      
         
    }
    echo "<script>window.location.href='mngattendanceprocessing_new.php';</script>";
         
}//ending of if clause.


?>

<?php
//-----------------------------------------fetching month year and location details from privious Page.
                                     $year = $_POST['varr'];
                                     //echo $empid;
                                     $month = $_POST['varrd'];
                                     $locationid = $_POST['varrl'];
                                     $loc_type = $_POST['varrlt'];
                                     $orgIds = $_POST['org_id'];
                                     $deptIds = $_POST['dept_id'];
if($year != '' && $year != NULL){
  $yrVls = " AND fyear='$year'";
  $getYrVls = " AND year(x.pdate)='$year'";
}else{
  $yrVls = "";
  $getYrVls = "";
}
if($month != '' && $month != NULL){
  $mntVls = " AND fmonth='$month'";
  $getMntVls = " AND month(x.pdate)='$month'";
}else{
  $mntVls = "";
  $getMntVls = "";
}
if($locationid != '' && $locationid != NULL){
  $lcVls = " AND l_id='$locationid'";
  $locId = " AND x.loc_id='$locationid'";
}else{
  $lcVls = "";
  $locId = "";
}
if($loc_type != '' && $loc_type != NULL){
  $lcTypVls = " AND l_type='$loc_type'";
  $locTypeVls = " AND x.loc_type='$loc_type'";
}else{
  $lcTypVls = "";
  $locTypeVls = "";
}
if($orgIds != '' && $orgIds != NULL && $orgIds != '0'){
  $orgVls = " AND org_id='$orgIds'";
  $orgNmVls = " AND y.org_nm='$orgIds'";
  
}else{
  $orgVls = "";
  $orgNmVls = "";
}
if($deptIds != '' && $deptIds != NULL && $deptIds != '0'){
  $deptVls = " AND dept_id='$deptIds'";
  $deptNmVls = " AND y.department_id='$deptIds'";
}else{
  $deptVls = "";
  $deptNmVls = "";
}
$month_yr_lcId_lcTyp_orgId = " $lcVls $lcTypVls $mntVls $yrVls $orgVls";
$lc_lctyp_Vls = " $getYrVls $getMntVls $locId $locTypeVls $orgNmVls $deptNmVls";


                                      if(isset($_POST['varao']) && isset($_POST['varao']))
                                      {
                                        $aos = $_POST['varao'];
                                        $ajxslno = $_POST['slno'];
                                      }
                                 
?>

<!--------------Checking wheater attendance passed or not---------------------->
<?php 

// echo "SELECT id FROM hr_attendance_appr_details_new WHERE $month_yr_lcId_lcTyp_orgId AND (hr_actn='0' OR hr_actn='1' OR hr_actn='2') AND (f_actn='0' OR f_actn='1' OR f_actn='2') AND (m_actn='0' OR m_actn='1' OR m_actn='2') ORDER BY id DESC LIMIT 1";
// l_id='$locationid' AND l_type='$loc_type' AND fmonth='$month' AND fyear='$year'
// $chkmonth = mysqli_query($con,"SELECT id FROM hr_attendance_appr_details WHERE  l_id='$locationid' AND l_type='$loc_type' AND fmonth='$month' AND fyear='$year' AND (hr_actn='0' OR hr_actn='1' OR hr_actn='2') AND (f_actn='0' OR f_actn='1' OR f_actn='2') AND (m_actn='0' OR m_actn='1' OR m_actn='2') ORDER BY id DESC LIMIT 1");
$chkmonth = mysqli_query($con,"SELECT id FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1' OR hr_actn='2') AND (f_actn='0' OR f_actn='1' OR f_actn='2') AND (m_actn='0' OR m_actn='1' OR m_actn='2') $month_yr_lcId_lcTyp_orgId ORDER BY id DESC LIMIT 1");
//echo "SELECT id FROM hr_attendance_appr_details WHERE l_id='$locationid' AND l_type='$loc_type' AND fmonth='$month' AND fyear='$year' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1";
$chkmonthrw = mysqli_num_rows($chkmonth);

// if($chkmonthrw<=0)
// {
?>
    

<!---------------Attendance Procesing Form of Employee------------------------------>
 
           <div class="col-lg-12" >
               <div class="panel panel-default">
                   <div class="panel-heading">
                       <?php    
                                $monthName = date("F", mktime(0, 0, 0, $month, 10));
                                //echo $monthName; // Output: May
                            ?>
                       <p  style="text-align: center;text-size:50px;text-color:solid black"><b>ATTENDANCE REPORT FOR THE MONTH <span style = "text-transform:uppercase;"><?php echo $monthName.'-'.$year; ?></span></b></p>
                   </div>
                        
                   <div class="panel-body">
                       <div class="panel panel-default" style="margin-top:15px;margin-left:15px;margin-right:15px;">
                         <div class="panel-heading" style="height:100%;background-color:#BDC3C7;">

                            <div class="row">
                                 <!-- Here are the abbriviation used in attendance details table--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  
                                     <?php /*if(isset($_GET['loc_id'])){ 
                                            $location_id = $_GET['loc_id'];
                                            $ftchloc = mysqli_query($con,"SELECT lname FROM hr_location WHERE id='$location_id'");
                                            $ftchlocrs = mysqli_fetch_object($ftchloc);}*/ ?>
                                     <!-- <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location:</b></span>&nbsp;&nbsp;<b><span id="location"><?php //echo $ftchlocrs->lname; ?></span></b></p>
                                       </div>-->
                                       <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Location Type:</b></span>&nbsp;&nbsp;<b><span id="location_type"><?php //if(isset($_GET['loc_type'])){ echo $_GET['loc_type'];} ?></span></b></p>
                                       </div>-->
                                   
                                        <p><span style="background-color:white;"><b>OD:-</b></span>&nbsp;<b><span id="department">Out Station Duty.</span></b>&nbsp;&nbsp;
                                            <span style="background-color:white;"><b>FL:-</b></span>&nbsp;<b><span id="department">Full Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>HL:-</b></span>&nbsp;<b><span id="department">Half Leave.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AP:-</b></span>&nbsp;<b><span id="department">Actual Present.</span></b>&nbsp;&nbsp;
                                             <span style="background-color:white;"><b>AB:-</b></span>&nbsp;<b><span id="department">Actual Absent.</span></b>&nbsp;&nbsp;
                                             </p>
                                   
                                </div>
                                <!--Second Row--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       
                                    <!--<div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Month:</b></span>&nbsp;&nbsp;<b><span id="position"><?php //if(isset($_GET['month'])){ echo $_GET['month'];} ?></span></b></p>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-2">
                                          <p><span><b>Year:</b></span>&nbsp;&nbsp;<b><span id="department"><?php //if(isset($_GET['year'])){ echo $_GET['year'];} ?></span></b></p>
                                       </div>-->
                                    
                                        
                                       <p>
                                           <span style="background-color:white;"><b>AO:-</b></span>&nbsp;<b><span id="department">Additional Off.</span></b>&nbsp;&nbsp;
                                        <span style="background-color:white;"><b>LA:-</b></span>&nbsp;<b><span id="department">Leave Adjustment.</span></b>
                                        <span style="background-color:white;"><b>LD:-</b></span>&nbsp;<b><span id="department">Late Come & Early Go Deduction.</span></b></p>
                                    <span style="float:right; padding-right:10px;">
                                
                                <!--<form method="post" class="form-inline" action="download_dattendance_report.php"> 
                                    
                                    <input type="submit" name="attendance_report" value="Download Bio Data" class="btn btn-warning btn-xs"> 
                                
                                </form> -->
                            <form method="post" class="form-inline" action="download_attendance_details_new.php" style="float:right;padding-bottom:10px;"> 
                                    <?php /*$year = $_POST['varr'];
                                           //echo $empid;
                                          $month = $_POST['varrd'];
                                          $locationid = $_POST['varrl'];
                                          $loc_type = $_POST['varrlt'];*/
                                      ?>
           
							 
						                
                               <div class='input-group date' id=''>		
                                    <input type="submit" name="attendance_report2" value="Download Details" class="btn btn-warning btn-xs"> 
                                </div>
                                 </form> 
                                <!--<input type="button" onClick="printlist('xyz')" class="btn btn-primary" style="font-weight:600; margin-right: 10px;" value="Print" />
                               -->
                                
                         </span>
                                    
                                </div>
                            </div>
                                <!--<span><button onClick='javascript:location.href="applyleave.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD LEAVE APPLICATION</button>

								</span>

								

								<span style="float:right;">

								<form name='search' method='get'>

									<input type='text' name='p_name' placeholder='Search Name' autocomplete='off' style="width:100px;" required>

									<input type='submit' value='Search' class="btn btn-success btn-xs">

								</form>

								</span>

							<?php //if(isset($_GET['p_name']))	{ // Show Only if Search Action Performed ?>

								<span style="float:right; padding-right:10px;">

								<button onClick='javascript:location.href="mngleave.php"' class="btn btn-primary btn-xs">Refresh</button>

								</span>

							<?php //} ?>-->

				       </div><!-- panel heading -->

		         <div class="panel-body">
								 <div class="table-responsive" id="xyz">
                        <form action="hr_raise_attendance_new.php" method="post">
                            <input type="hidden" id="getEdit_attRaise" value="1">
                            <input type="hidden" id="getEditVlsChk_attRaise">
                            <input type="hidden" id="getEditVls_attRaise">
                            
                            <input type="hidden" name="year" value="<?php echo $year; ?>">
                            <input type="hidden" name="month" value="<?php echo $month; ?>">
                            <input type="hidden" name="locationid" value="<?php echo $locationid; ?>">
                            <input type="hidden" name="loc_type" value="<?php echo $loc_type; ?>">
                            <input type="hidden" name="orgIds" value="<?php echo $orgIds; ?>">
                            
                                    <table class="table table-striped table-bordered table-hover" style="margin-left:5px;margin-right:5px;margin-top:10px;">
                                        <thead>
                                             <tr >
                                                <th scope="col" colspan="6">EMPLOYEE DETAILS</th>
                                                <th scope="col" colspan="4">LATE</th>
                                                <th scope="col" colspan="4">EARLY</th>
                                                <th scope="col" colspan="5">REPORT</th>
                                                <th scope="col" colspan="9">ADJUSTMENT</th>
                                                <th scope="col" colspan="2">FINAL RPT</th>
                                                 <th scope="col" colspan="2">ACTION</th>
                                             </tr>
                                             <tr class="stickone" style="background-color:#ed7b88;">
                                                 <th scope="col"><input type="checkbox" class="attRaiseAll" id="attRaiseCheck" name="attRaise['mstrEmpId'][]" value="All" onclick="allCheckFn('All','attRaise')" style="position: absolute;">   &#x00A0;  <span style="margin-left:20px;">SL.NO.</span></th>
                                                 <th scope="col">EMP CODE</th>
                                                 <th scope="col">EMP NAME</th>
                                                 <th scope="col">LOCATION</th>
                                                 <th scope="col">DEPARTMENT</th>
                                                 <th scope="col">ORGANISATION</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">1ST</th>
                                                 <th scope="col">2ND</th>
                                                 <th scope="col">3RD</th>
                                                 <th scope="col">4TH</th>
                                                 <th scope="col">PRESENT</th>
                                                 <th scope="col">ABSENT</th>
                                                 <th scope="col">OFF DAYS</th>
                                                 <th scope="col">OD</th>
                                                 <th scope="col">TOTAL</th>
                                                 
                                                 <th scope="col">FL</th>
                                                 <th scope="col">HL</th>
                                                 <th scope="col">AP</th>
                                                 <th scope="col">AB</th>
                                                 <th scope="col">LEAVE OB</th>
                                                 <th scope="col">LA</th>
                                                 <th scope="col">AO</th>
                                                 <th scope="col">LD</th>
                                                 <th scope="col">OT</th>
                                                 <th scope="col">LEAVE CB</th>
                                                 <th scope="col">PRESENT DAYS</th>
                                                 <th scope="col">VIEW</th>
                                                 
                                                 
      
                                           </tr>
                                        </thead>
                                        <tbody id="atddetailsss">
                                            
      
      <?php 
       
      //Here we get the first and last date of the month.                                            
       $month2 = $year.'-'.$month;
      //echo $month2.'<br>';
      $msdtin = date('Y-m-01',strtotime($month2)); // hard-coded '01' for first day
      $cdate = date('Y-m-d');
      $mldt1  = date('Y-m-t',strtotime($month2));
      
 
     //Getting months last date.......
      if($cdate<$mldt1)
      {
          $mldtin = $cdate;
          
      }
      else
      {
          $mldtin = $mldt1;
      }
      
     
      
      // Here we fetch total employee as per location id and location type present on last date and whose last working day present between fst and last date of the month..
    

      // $ftchttlemp = mysqli_query($con,"SELECT x.mstr_emp_id, x.srvc_reg_id, a.lname, b.dept_name,  k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k , `hr_location` a, `hr_department` b WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.`loc_id`=a.`id` AND x.`dept`=b.`id` AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, a.lname, b.dept_name,k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k , `hr_location` a, `hr_department` b WHERE x.srvc_reg_id=y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.`loc_id`=a.`id` AND x.`dept`=b.`id` AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND x.`pdate` = y.`addnl_lst_wrking_dt` AND k.status='0'");
      
      $ftchttlemp = mysqli_query($con,"SELECT x.mstr_emp_id, x.srvc_reg_id, a.lname, b.dept_name,  k.fullname,y.employee_id, c.organisation, c.id as ogIds FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k , `hr_location` a, `hr_department` b, `prj_organisation` c WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.`loc_id`=a.`id` AND x.`dept`=b.`id` AND y.`org_nm`=c.`id` $lc_lctyp_Vls AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, a.lname, b.dept_name,k.fullname,y.employee_id,c.organisation, c.id as ogIds FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k , `hr_location` a, `hr_department` b, `prj_organisation` c WHERE x.srvc_reg_id=y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.`loc_id`=a.`id` AND x.`dept`=b.`id` AND y.`org_nm`=c.`id` $lc_lctyp_Vls AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND x.`pdate` = y.`addnl_lst_wrking_dt` AND k.status='0'"); // Manual

      $ftchttlemprw = mysqli_num_rows($ftchttlemp);//total no of employees
      //$ftchttlemprs = mysqli_fetch_assoc($ftchttlemp);
  //  echo 'ftchttlemprw :- '.$ftchttlemprw;
     ?>
        
      <tr>
      <?php 
          $sl =1;//count for each row
          $i=0;
          $len = count($ftchttlemprw);
          foreach ($ftchttlemp as $prsn) {
              
            //-------Filter code
            $fltrQryStmnt = "SELECT x.emp_id as empIdss, x.mstr_id as mstrIdss FROM hr_attendance_monthly_details as x, hr_attendance_appr_details as y WHERE x.unique_id = y.hamd_req_id AND y.fyear='$year' AND y.fmonth='$month' AND x.mstr_id='".$prsn['mstr_emp_id']."'";
            $fltrQry = mysqli_query($con,$fltrQryStmnt);
            $fltrQryVls = mysqli_num_rows($fltrQry);
            if($fltrQryVls == 0){
            //-------Filter code
                
              //SERIAL NO.
              echo '<td><input type="checkbox" class="attRaiseCheck" name="attRaise['.'mstrEmpId'.'][]" id="listId_'.$i.'" value="'.$prsn["mstr_emp_id"].'" onclick="allCheckFn('.$i.')"> &#x00A0; '.$sl.'</td>';
              $i++;
            
              //Employee's master table(mstr_emp) id.
              echo '<td>'.$prsn["mstr_emp_id"].'</td>';
              //Employee Name
              echo '<td>'.$prsn["fullname"].'</td>';
              echo '<td>'.$prsn["lname"].'</td>';
              echo '<td>'.$prsn["dept_name"].'</td>';
              echo '<td>'.$prsn["organisation"].'<input type="hidden" name="orgsVls['.$prsn["mstr_emp_id"].']" value="'.$prsn["ogIds"].'"></td>';
             
              /*if($sl == 1)
              {$msdt=$sessionsd;}
              else
              {
                  $mnth=$dt->format("Y-m-d");
                  $msdt=date('Y-m-01',strtotime($mnth));
              }
              if($sl == $len-1)
              {$mldt=$enddt;}
              else
              {
                  $mnth=$dt->format("Y-m-d");
                  $mldt=date('Y-m-t',strtotime($mnth));
              }*/
              
              
              
              
              //Getting start date of new joinee and last date of old joinee....................................................................
              $mstr_id = $prsn["mstr_emp_id"];
              $getfstday = mysqli_query($con,"SELECT y.date_of_joining, y.addnl_lst_wrking_dt FROM hr_attendance_mstr x,hr_employee_service_register y WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id='$mstr_id'");
              //echo "SELECT y.date_of_joining, y.addnl_lst_wrking_dt FROM hr_attendance_mstr x,hr_employee_service_register y WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id='$mstr_id'"."<br>";
              $getfstdayrs = mysqli_fetch_object($getfstday);
              
              //Here we get month start date as per joining date.......
              if($getfstdayrs->date_of_joining >= $msdtin && $getfstdayrs->date_of_joining <= $mldtin)
              {
                 $msdt =  $getfstdayrs->date_of_joining;
              }
              else{
                  $msdt=$msdtin;
              }
              
              
              //  //Here we get month last date as per last-working date.......
              if($getfstdayrs->addnl_lst_wrking_dt >= $msdtin && $getfstdayrs->addnl_lst_wrking_dt <= $mldtin)
              {
                 $mldt =  $getfstdayrs->addnl_lst_wrking_dt;
                  //echo $mldt;
              }
              else{
                  $mldt=$mldtin;
              }


              
              
    //..........................................................................................................................................
              //Getting location id from last date.
            //   $ftchloc_tp = mysqli_query($con,"SELECT x.id, x.loc_type, x.loc_id FROM hr_attendance_mstr x,mstr_emp y WHERE x.mstr_emp_id=y.id AND x.mstr_emp_id='$mstr_id' AND x.pdate = '$mldt'"); // original
            
              $ftchloc_tp = mysqli_query($con,"SELECT x.id, x.loc_type, x.loc_id FROM hr_attendance_mstr x,mstr_emp y WHERE x.mstr_emp_id=y.id AND x.mstr_emp_id='$mstr_id' AND x.pdate = '$mldt'");
              
              //echo "SELECT x.id, x.loc_type, x.loc_id FROM hr_attendance_mstr x,mstr_emp y WHERE x.mstr_emp_id=y.id AND x.mstr_emp_id='$mstr_id' AND x.pdate = '$mldt'"."<br>";
              $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
              $ftchlocrw = mysqli_num_rows($ftchloc_tp);
              
            if($ftchlocrw>0)// If a employee exist then proceed otherwise showing no records found.
            {
                $l_type=$ftchloc_tprs->loc_type;
                $l_id = $ftchloc_tprs->loc_id;
                  $latecome = Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year);
                //-------------------------------------------Late 1st attempt.
               if($l_type=='office')
                    {
                       if($latecome[0] > '0')
                         {
                           $fstlentry = $latecome[1];
                           echo '<td>'.$fstlentry.'</td>';
                         }
                        else{
                            $fstlentry = 0;
                           echo '<td>'.$fstlentry.'</td>';
                           }
                     }
                   else//For site employee.
                    {
                      $fstlentry = 0;
                      echo '<td>'.$fstlentry.'</td>';
                    }
                echo '<input type="hidden" name="fstlentry['.$prsn["mstr_emp_id"].']" value="'.$fstlentry.'">';
               
                echo '<input type="hidden" name="emp_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["employee_id"].'">';
                
                echo '<input type="hidden"  name="mstr_emp_id['.$prsn["mstr_emp_id"].']" class="empiddetail'.$sl.'" value="'.$prsn["mstr_emp_id"].'">';
                echo '<input type="hidden" name="srvc_reg_id['.$prsn["mstr_emp_id"].']"  value="'.$prsn["srvc_reg_id"].'">';
                echo '<input type="hidden" name="emp_name['.$prsn["mstr_emp_id"].']" value="'.$prsn["fullname"].'">';
                echo '<input type="hidden" name="l_id" value="'.$l_id.'">';
                echo '<input type="hidden" name="l_type" value="'.$l_type.'">';
                echo '<input type="hidden" name="year" value="'.$year.'">';
                $mnth = date('m' ,strtotime($msdt));
                echo '<input type="hidden" name="month" value="'.$mnth.'">';
               
                
              //-------------------------------------------Late 2nd attempt.
             if($l_type=='office')
                      {
                       if($latecome[2] > '0')
                         {
                         $scndlentry = $latecome[3];
                         echo '<td>'.$scndlentry.'</td>';
                         }
                       else{
                         $scndlentry = 0;
                         echo '<td>'.$scndlentry.'</td>';
                          }
                      }
                    else//For site employee.
                    {
                        $scndlentry = 0;
                        echo '<td>'.$scndlentry.'</td>';
                    } 
                echo '<input type="hidden" name="scndlentry['.$prsn["mstr_emp_id"].']" value="'.$scndlentry.'">';
             //-------------------------------------------Late 3rd attempt.
              if($l_type=='office')
                      {
                       if($latecome[4] > '0')
                        {
                         $trdlentry = $latecome[5];
                         echo '<td>'.$trdlentry.'</td>';
                        }
                       else{
                         $trdlentry = 0;
                         echo '<td>'.$trdlentry.'</td>';
                           }
                      }
                   else//For site employee.
                    {
                       $trdlentry = 0;
                       echo '<td>'.$trdlentry.'</td>';
                    }
                echo '<input type="hidden" name="trdlentry['.$prsn["mstr_emp_id"].']" value="'.$trdlentry.'">';
             //-------------------------------------------Late 4th attempt.
            if($l_type=='office')
                      {
                         if($latecome[6] > '0')
                           {
                             $frthlentry = $latecome[6];
                             echo '<td>'.$frthlentry.'</td>';
                           }
                         else{
                             $frthlentry = 0;
                             echo '<td>'.$frthlentry.'</td>';
                            }
                      }
                 else//For site employee.
                    {
                       $frthlentry = 0;
                       echo '<td>'.$frthlentry.'</td>';
                    }
                echo '<input type="hidden" name="frthlentry['.$prsn["mstr_emp_id"].']" value="'.$frthlentry.'">';
                $earlygo = Totalearlygo($con,$l_id,$mstr_id,$msdt,$mldt,$year);
            //-------------------------------------------Early 1st attempt.
              
               if($l_type=='office')
                    {
                     if($earlygo[0] > '0')
                       {
                      echo '<td>'.$earlygo[1].'</td>';
                  }
                  else{
                      $fsteleave = 0;
                      echo '<td>'.$fsteleave.'</td>';
                  }
                      }
                  else//For site employee.
                    {
                         $fsteleave = 0;
                      echo '<td>'.$fsteleave.'</td>';
                    }

                echo '<input type="hidden" name="fsteleave['.$prsn["mstr_emp_id"].']" value="'.$fsteleave.'">';
              //-------------------------------------------Early 2nd attempt.
              
              if($l_type=='office')
                      {
                      if($earlygo[2] > '0')
                       {
                          $scndeleave = $earlygo[3];
                          echo '<td>'.$scndeleave.'</td>';
                        }
                      else{
                          $scndeleave = 0;
                          echo '<td>'.$scndeleave.'</td>';
                           }
                  }
                  else//For site employee.
                    {
                        $scndeleave = 0;
                        echo '<td>'.$scndeleave.'</td>';
                    }
                echo '<input type="hidden" name="scndeleave['.$prsn["mstr_emp_id"].']" value="'.$scndeleave.'">';
              //-------------------------------------------Early 3rd attempt.
             if($l_type=='office')
                    {
                      if($earlygo[4])
                         {
                            $trdeleave = $earlygo[5];
                            echo '<td>'.$trdeleave.'</td>';
                         }
                        else{
                            $trdeleave = 0;
                            echo '<td>'.$trdeleave.'</td>';
                          }
                      }
                    else//For site employee.
                    {
                       $trdeleave = 0;
                       echo '<td>'.$trdeleave.'</td>';
                    }
                 echo '<input type="hidden" name="trdeleave['.$prsn["mstr_emp_id"].']" value="'.$trdeleave.'">';
              //-------------------------------------------Early 4th attempt.
             
               if($l_type=='office')
                    {
                       if($earlygo[6])
                         {
                           $frtheleave = $earlygo[6];
                           echo '<td>'.$frtheleave.'</td>';
                          }
                        else{
                            $frtheleave =0;
                            echo '<td>'.$frtheleave.'</td>';
                            }
                      }
                    else//For site employee.
                    {
                       $frtheleave =0;
                       echo '<td>'.$frtheleave.'</td>';
                    }
                echo '<input type="hidden" name="frtheleave['.$prsn["mstr_emp_id"].']" value="'.$frtheleave.'">';
              //-------------------------------------------Total Present.
             
              //Total Present as per approval status.
             $present=[];
             
                $monthLastDay = date($mldt,strtotime(date($msdt)));
                $days = date("d", strtotime($monthLastDay));
                
             $present = attendanceComponents($con,$msdt,$mldt,$mstr_id,$year);
             $onod = Onodpresent($con,$mstr_id,$msdt,$mldt,$l_id);

             $ttlprsentsss = TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type);
            $od = ODPresentorNot($con, $msdt, $mldt, $l_id, $mstr_id, $year);
            $offDaysCalc = offDaysCalc($con,$msdt,$mldt,$l_id,$year,$mstr_id);
            $ttlpsnt = $days-($od+$offDaysCalc);
           
                  $ttlpresent1 = $present[0];
                  // $ttlpresent = $ttlpresent1 + ($onod * 0.5);
                  $ttlpresent = $ttlpresent1; // New Modification
                   //----Will continue
                   if($l_type == 'fact'){ // manufacture
                    $mpresents = TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                    $ttlPrsnts = $ttlpresent + $mpresents;
                    if($days < $ttlPrsnts){
                      $ttlpresent = $days;
                      $extraDays = $ttlPrsnts - $days;
                    }else{
                      $ttlpresent = $ttlPrsnts;
                    }
                  }
                  $ap = $ttlpresent+$offDaysCalc;
                  echo '<td>'.$ttlpresent.'</td>';
                 echo '<input type="hidden" name="ttlpresent['.$prsn["mstr_emp_id"].']" value="'.$ttlpresent.'">';
              //-------------------------------------------Total Absent as per status.
                 $ttlabsent1 = $present[1];
                //  $ttlabsent = $ttlabsent1 - ($onod * 0.5);
                $ttlabsent = $ttlabsent1; // New Modification
                if($l_type == 'fact'){ // manufacture
                  $afqry = TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                  $afqry_a = mysqli_query($con, $afqry);
                  $ttlabsent = mysqli_num_rows($afqry_a);
                }
                  echo '<td>'.$ttlabsent.'</td>';
                 echo '<input type="hidden" name="ttlabsent['.$prsn["mstr_emp_id"].']" value="'.$ttlabsent.'">';
              //-------------------------------------------Total off days.
                  $offday = $present[2];
                  echo '<td>'.$offDaysCalc.'</td>';
                echo '<input type="hidden" name="offday['.$prsn["mstr_emp_id"].']" value="'.$offday.'">';
                
               //------------------------------------------OD.
                  //  $od=$present[3];
                   echo '<td>'.$od.'</td>';
                  echo '<input type="hidden" name="od['.$prsn["mstr_emp_id"].']" value="'.$od.'">';
              
              //------------------------------------------TOTAL FOR REPORT.
             if($l_type == 'office'){
                  if($offDaysCalc>0 && ($ttlpresent>0 || $present[4] == $od || ($present[4] != $od && $od > 2))){
                  //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                  $totalrpt=$ttlpresent+$ttlabsent+$offDaysCalc+$od;
             
                  echo '<td>'.$totalrpt.'</td>';
                  }
                  else{
                  $totalrpt=0;
                   echo '<td>'.$totalrpt.'</td>';
                   }
             }else if($l_type == 'project'){
                  $totalrpt=$ttlpresent+$ttlabsent+$offDaysCalc+$od;
             
                  echo '<td>'.$totalrpt.'</td>';
             }
             else{ // manufacture
                  $totalrpt=$ttlpresent+$ttlabsent+$offDaysCalc;
            
                  echo '<td>'.$totalrpt.'</td>';
            }
                echo '<input type="hidden" name="totalrpt['.$prsn["mstr_emp_id"].']" value="'.$totalrpt.'">';
             
              //------------------------------------------Full Leave(FL).
             
               
              $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
              if($ftchflrw > 0)
              {
                 
                  $fl = ($ftchflrw * 1);
                  echo '<td >'.$fl.'</td>';
              }
              else{
                  $fl=0;
                  echo '<td >'.$fl.'</td>';
              }
                 echo '<input type="hidden" name="fl['.$prsn["mstr_emp_id"].']" class="fl'.$sl.'" value="'.$fl.'">';
              //------------------------------------------Half Leave(HL).
              
              $ftchhlrw = TotalHalfLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
             
              if($ftchhlrw > 0)
              {
                  
                  $hl = ($ftchhlrw * 0.5);
                  echo '<td>'.$hl.'</td>';
              }
              else{
                  $hl=0;
                  echo '<td>'.$hl.'</td>';
              }
                echo '<input type="hidden" name="hl['.$prsn["mstr_emp_id"].']" class="hl'.$sl.'" value="'.$hl.'">';
                 $ftchhlv = xyz($con, $msdt, $mldt, $mstr_id, $year);
                                                         $hll= ($ftchhlv*0.5);
                                              $hlddct = $hl-$hll;
                $ttllv = $ftchflrw + $ftchhlrw;
              //------------------------------------------Actual Present.
                // $ap= ($ttlpresent+$offday+$od)-$hlddct;
              echo '<td>'.$ap.'</td>';
                echo '<input type="hidden" name="ap['.$prsn["mstr_emp_id"].']" class="ap'.$sl.'" value="'.$ap.'">';
              //------------------------------------------Actual Absent(AB).
              $ab= $totalrpt-$ap;
              echo '<td>'.$ab.'</td>';
                 echo '<input type="hidden" name="ab['.$prsn["mstr_emp_id"].']" value="'.$ab.'">';
                
              //------------------------------------------leave Balance(LB).
                //Fetch approved CL off all employee.
                /*$ftchcl = mysqli_query($con,"SELECT SUM(leave_type) AS cl FROM hr_outstation_duty x, hr_outstation_duty_addnl_cl y WHERE x.unique_id=y.unique_id AND p_name='$mstr_id' AND MONTH(leave_date)='$month'");
                $ftchclrs = mysqli_fetch_object($ftchcl);
                if(is_null($ftchclrs)){
                    $cl = 0;
                }
                else{
                    $cl = $ftchclrs->cl;
                }*/
                //Late Come and early go deduction count......
                if(($frthlentry - 1) < 0)
                {
                    $lc = 0;
                }
                else{
                    $lc = $frthlentry - 1;
                }
                
                if(($frtheleave - 1) < 0)
                {
                    $rrlygo = 0;
                }
                else{
                    $rrlygo = $frtheleave - 1;
                }
                $ldc =($lc + $rrlygo);
                if($ldc > 0)
                {
                    $ld=$ldc * 0.5;
                }else{
                    $ld=0;
                }
                //Fetching ao if present in draft..
                $uniqueid = $locationid.'-'.$loc_type.'-'.$year.'-'.$month;
                //   $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$uniqueid' AND `emp_id`='$mstr_id'");
                $ftchdrftao = mysqli_query($con,"SELECT *
                    FROM hr_attendance_draftsave
                    WHERE `unique_id` LIKE '%-$year%' AND `unique_id` LIKE '%-$month%' AND `emp_id`='$mstr_id'");
                  $ftchdrftaorw = mysqli_num_rows($ftchdrftao);
                  $ftchdrftaors = mysqli_fetch_object($ftchdrftao);
                  if($ftchdrftaorw > 0)
                  {
                      $ao = $ftchdrftaors->ao;
                  }
                 else{
                    $ao = 0;
                  }
                
                //Fetching ao if present in draft endssss..
                
              
                $srvc_reg = $prsn["srvc_reg_id"];
                //Fetch joining date...
                $ftchjoindt = mysqli_query($con,"SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id`='$srvc_reg'");
                $doj = mysqli_fetch_object($ftchjoindt);
                $a = date ("Y-m-d", strtotime ($doj->date_of_joining ."+90 days"));
                
                  //echo '<td class="ladjustmentc'.$sl.'">'.$srvc_reg.'-'.$mstr_id.'-'.$msdt.'-'.$mldt.'-'.$a.'</td>';
                $lvbldata = lvdetails($con,$srvc_reg,$mstr_id,$msdt,$mldt,$a,$fl,$hl);
                 //echo '<td class="lvcb'.$sl.'">'.$lvbldata[0].'</td>';
                 //total fst half leave....
                 echo '<input type="hidden" class="ttlfsthlflv'.$sl.'" value="'.$lvbldata[1].'">';
                //Leave for rest 2ndhalf days....
                 echo '<input type="hidden" class="lvfrrestdy'.$sl.'" value="'.$lvbldata[2].'">';
                //Leave for 3 months....
                 echo '<input type="hidden" class="lvfrthermnth'.$sl.'" value="'.$lvbldata[3].'">';
                //Total 2nd half leave....
                 echo '<input type="hidden" class="ttllvshhlf'.$sl.'" value="'.$lvbldata[4].'">';
                //Leave for 3 months....
                 echo '<input type="hidden" class="msdt'.$sl.'" value="'.$msdt.'">';
                //Total 2nd half leave....
                 echo '<input type="hidden" class="mldt'.$sl.'" value="'.$mldt.'">';
                //Leave for 3 months....
                 echo '<input type="hidden" class="a'.$sl.'" value="'.$a.'">';
                //actual leave balance...
                if($lvbldata[0]>0)
                {
                    $lvblncactal = $lvbldata[0];
                }
                else{
                    $lvblncactal = 0;
                }
                 $leavedatarw = $lvbldata[0];
                
                //Condition for leave start date.....
                if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
                {
                   
                    //$lvblncactal = $lvblncactal+$cl;
                         $lvct = (float)$lvblncactal;
                         $lvao = (float)$ao;
                          $lvopblf = $lvct + ($lvao);
                          if($lvopblf <= 0)
                           {
                             $lvopbl = 0;
                           }
                          else
                           {
                             $lvopbl = $lvopblf;
                           }
                          //Leave adjust in fst half....
                           $lvadjustfsthlf = $lvopbl - $lvbldata[1];
                          ///.....................................
                          
                          if($lvadjustfsthlf == 0)
                           {
                            $restcl = 0;
                            $lvadjustfsthlf = $lvbldata[1];
                            $lvnotadjust = 0; 
                            }
                           else if($lvadjustfsthlf > 0)
                            {
                             $restcl = $lvadjustfsthlf;
                             $lvadjustfsthlf = $lvbldata[1];
                             $lvnotadjust = 0; 
                            }
                          else if($lvadjustfsthlf < 0)
                            {
                             $restcl = 0;
                         
                             $lvadjustfsthlf = ($lvbldata[1] + ($lvadjustfsthlf));
                             $lvnotadjust = ($lvbldata[1] - $lvadjustfsthlf); 
                             }
                      
                      
                      
                      
                      
                          //Leave balance on leave start date..
                          $lvblonlvsdt = ($restcl + $lvbldata[3] + $lvbldata[2]);
                          $lb = $lvblonlvsdt;
                      
                          //Month closing report for lvbl...              
                          $lvcbrpt = $lvblonlvsdt - $lvbldata[4];  
                                   
                          //Leave closing.......
                          if($lvcbrpt > 0)
                            {
                               $lvclbl = $lvcbrpt;
                            }
                          else
                            {
                               $lvclbl = 0;
                             }
                          //Opening balance....
                           if($lvblonlvsdt > 0)
                             {
                                $lvbl =$lvblonlvsdt;
                             }
                            else{
                               $lvbl = 0;
                                }
                          //Leave adjust.......
                              $lvadjust = $lvadjustfsthlf + $lvbldata[4];
                    
                }
                else
                {
                   
                    //$lvblncactal = $lvblncactal+$cl;
                     $lvopblf = $lvblncactal + $ao;
                             if($lvopblf <= 0)
                               {
                                $lb = 0;
                               }
                             else
                               {
                                $lb = $lvopblf;
                               }
                   
                   
                          //Leave Adjustment...
                           $lacount = $fl + $hl;
                              if($lacount < $lb)
                                { 
                                   $lvadjust = $lacount;
                                 }
                              else{ 
                                   $lvadjust = $lb;
                                  }
                   
                          //Leave Closing Balance..........
                             $lvcbrpt = $lb - $lvadjust;
                               if($lvcbrpt > 0)
                                 {
                                   $lvclbl = $lvcbrpt;
                                 }
                               else
                                 {
                                    $lvclbl = 0;
                                  }
                      
                }
               
                echo '<td class="lbalancea'.$sl.'">'.$lvblncactal.'</td>';
               
               
                 
                echo '<input type="hidden" name="lb['.$prsn["mstr_emp_id"].']" class="lbalance'.$sl.'" value="'.$lb.'">';
                echo '<input type="hidden" name="" class="lbalancebc'.$sl.'" value="'.$lvblncactal.'">';
                //echo '<input type="hidden" name="" class="cl'.$sl.'" value="'.$cl.'">';
        
        
              //------------------------------------------Leave adjustment Calculation......
             
                echo '<td class="ladjustmentc'.$sl.'">'.$lvadjust.'</td>';
                echo '<input type="hidden" name="la['.$prsn["mstr_emp_id"].']" id="ladjustment'.$sl.'" value="'.$lvadjust.'">';
              //------------------------------------------Additional off(AO).
             
              echo '<td>';
              echo '<input type="text" name="ao['.$prsn["mstr_emp_id"].']"  value="'.$ao.'" id="addoff'.$sl.'" class="form-control adoff'.$sl.'" style="width:70px;">';
              echo'</td>';
                //------------------------------------------Late Come & Early Go Deduction.
               
               
              echo '<td class="ld'.$sl.'">'.$ld.'</td>';
              echo '<input type="hidden" name="ld['.$prsn["mstr_emp_id"].']" id="ld'.$sl.'" value="'.$ld.'">';
                //------------------------------------------Leave Closing Balance.
                
               
                //------------------------------------------Over Time Deduction.
                if($l_type == 'fact'){ // manufacture
                
                  // $ttlpsnt = $days-($od+$offDaysCalc);
                  $mpresents = TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                  $qrys = "SELECT over_time as otDays, pdate FROM hr_attendance_mstr WHERE `pdate`>='$msdt' AND `pdate`<='$mldt' AND `mstr_emp_id`='$mstr_id' AND `over_time`<>''";
                  $qryRow = mysqli_query($con, $qrys);
                   // $rowVls = mysqli_fetch_array($qryRow);
                   // $otDays = $rowVls['otDays'];
                   
                  $aa='0';
                  $saveDt = '';
                  while($rowVls = mysqli_fetch_array($qryRow)){
                       if($saveDt != $rowVls['pdate']){
                           $aa = $aa + $rowVls['otDays'];
                           $saveDt = $rowVls['pdate'];
                       }
                  }
                  $otDays = $aa;
                  if($otDays==''){
                      $otDays='0';
                  }
  
                  $tlPst = $ttlpresent1 + $mpresents;
                  if($days < $tlPst){
                    $ttlpresent2a = $days;
                    $extraDays = $tlPst - $days;
                    $ots = ($extraDays * 8);
                    $totalOT = $ots + $otDays;
                  }else{
                      $totalOT = $otDays;
                      $ttlpresent2a = $tlPst;
                      /*
                    if($otDays % 8=='0'){
                      $getday = $otDays / 8; 
                      $totalOT = '0'; 
                    }else{
                      $aa = ($otDays % 8);
                      $getday = $otDays - $aa;
                      $totalOT = $aa;
                    }
                    $ttlRptDay = $tlPst + $getday;
                    */
                  }
                  //****************** */
                }else{
                  $totalOT = '0';
                }
                echo '<td class="ot'.$sl.'">'.$totalOT.'</td>';
                echo '<input type="hidden" name="ot['.$prsn["mstr_emp_id"].']" class="otDays'.$sl.'" value="'.$totalOT.'">';

               $lvcb =$lb-$lvadjust;
               
              echo '<td class="lvcb'.$sl.'">'.$lvclbl.'</td>';
              //------------------------------------------Present Days.
               /* if($lb=='0')
                  {
                      $pd=$ap;
                  }
                  else if($lb>$la)
                  {$pd=$ap-$la;}
                  else if($lb<$la){
                   $la2=$la-$lb;
                   $pd=$ap-$la2;
                  }
                  else if($lb==$la)
                  {
                      $pd=$ap+$la;
                  }*/
                   /*if($lb=='0')
                  {
                      $pd=$ap;
                  }
                  else if($lb>$la)
                  {$pd=$totalrpt;}
                  else if($lb<$la){
                   $la2=$la-$lb;
                   $pd=$ap-$la2;
                  }
                  else if($lb==$la)
                  {
                      $pd=$ap+$la;
                  }*/
                // $pd = $ap + $lvadjust - $ld;
                if($ttlpresent==0 && $ttllv == 0 && $od== 0){ 
                    $pd = 0;    
                }else{
                  // $pd = $ap + $lvadjust - $ld;
                  $pd = $ap + $lvadjust;
                  if($l_type == 'fact'){ // manufacture
                    $pdss = $tlPst + $lvadjust + $offDaysCalc;
                    if($days < $pdss){
                      $pd = $days;
                    }else{
                      $pd = $pdss;
                    }
                  }
                }
                
                $lvadjust = '0';
              echo '<td class="pdaysc'.$sl.'">'.$pd.'</td>';
                echo '<input type="hidden" name="pd['.$prsn["mstr_emp_id"].']" class="pdays'.$sl.'" value="'.$pd.'">';
              //------------------------------------------Details.
              ?>
            <td>
                
              <a onclick="event.preventDefault(); window.open('hr_my_attreport_view_new.php?view_id=<?php echo $mstr_id?>&sdt=<?php echo $msdt?>&edt=<?php echo $mldt?>', '_blank', 'location=yes,top=100,left=400,height=550,width=1050,scrollbars=yes,status=yes');"style="text-decoration:none; color:white;" class=""><button class="btn btn-warning btn-xs" style="font-weight: bold;"><strong><b>Details</b></strong></button></a></td>
          <?php 
            }else{
                echo '<td colspan="22"><center>No Records Found</center></td>';
            }
                  echo '</tr>';    ?>
          
              <script>
                  //This script is used for calculation of leave adjustment and present days.
                  $('#addoff<?php echo $sl; ?>').on('keyup',function() { // this event is fire only when user modify data of additional off field.
                        
                      var fl = parseInt($(".fl<?php echo $sl; ?>").val());// previously calculated full leave.
                       if (isNaN(fl)) fl = 0;
                       //alert(fl);
                       var hl = parseFloat($(".hl<?php echo $sl; ?>").val());//Previously calculated half leave.
                       if (isNaN(hl)) hl = 0;
                       //alert(hl);
                       var totalfsthllv = parseFloat($(".ttlfsthlflv<?php echo $sl; ?>").val());// previously calculated full leave.
                       if (isNaN(totalfsthllv)) totalfsthllv = 0;
                       //alert(fl);
                       var lvfrrstday = parseFloat($(".lvfrrestdy<?php echo $sl; ?>").val());//Previously calculated half leave.
                       if (isNaN(lvfrrstday)) lvfrrstday = 0;
                       //alert(hl);
      
                       var lvfrthreemnth = parseFloat($(".lvfrthermnth<?php echo $sl; ?>").val());//previously counted actual present
                       if (isNaN(lvfrthreemnth)) lvfrthreemnth = 0;
                       // alert(lvfrthreemnth);
      
                       var ttlscndhlflv = parseFloat($(".ttllvshhlf<?php echo $sl; ?>").val());//previously counted actual present
                       if (isNaN(ttlscndhlflv)) ttlscndhlflv = 0;
       
                       //alert(ttlscndhlflv);
                       var ao = parseFloat($(".adoff<?php echo $sl; ?>").val());
                       if (isNaN(ao)) ao = 0;
                     /* var cl = parseFloat($(".cl<?php echo $sl; ?>").val());
                       if (isNaN(cl)) cl = 0;
                      */
                       var ld = parseFloat($("#ld<?php echo $sl; ?>").val());
                      //alert(ld);
                       if (isNaN(ld)) ld = 0;
                      //alert(ao);
                      var ap = parseFloat($(".ap<?php echo $sl; ?>").val());
                       if (isNaN(ap)) ap = 0;
                        
                      var msdt = $(".msdt<?php echo $sl; ?>").val();
                      
                      var mldt = $(".mldt<?php echo $sl; ?>").val();
                       //alert(mldt);
                      var a = $(".a<?php echo $sl; ?>").val();
                      // alert(a);
                     
                       
                      
                      if((a >= msdt && a < mldt) || (a > msdt && a <= mldt))
                       { 
                           
                          
                          var lbalance = parseFloat($(".lbalancebc<?php echo $sl; ?>").val());//fetched leave balance.
                          if (isNaN(lbalance)) lbalance = 0;
                           var lxyz = lbalance;
                           //alert(ld);
                          //Leave opening balance.
                          var lvopblf = lxyz + ao;
                           //alert(lvopblf);
                          if(lvopblf <= 0)
                           {
                             lvopbl = 0;
                           }
                          else
                           {
                             lvopbl = lvopblf;
                           }
                          
                           
                          //Leave adjust in fst half....
                           var lvadjustfsthlf = lvopbl - totalfsthllv;
                          ///.....................................
                           var restcl; 
                            
                            var lvnotadjust;
                          if(lvadjustfsthlf == 0)
                           {
                            restcl = 0;
                            lvadjustfsthlf = totalfsthllv;
                            lvnotadjust = 0; 
                            }
                           else if(lvadjustfsthlf > 0)
                            {
                             restcl = lvadjustfsthlf;
                             lvadjustfsthlf = totalfsthllv;
                             lvnotadjust = 0; 
                            }
                          else if(lvadjustfsthlf < 0)
                            {
                             restcl = 0;
                         
                             lvadjustfsthlf = (totalfsthllv + (lvadjustfsthlf));
                             lvnotadjust = (totalfsthllv - lvadjustfsthlf); 
                             }
                      
                      
                      
                      
                      
                          //Leave balance on leave start date..
                          var lvblonlvsdt = (restcl + lvfrthreemnth + lvfrrstday);
                      
                          //Month closing report for lvbl...              
                            var lvcbrpt = lvblonlvsdt - ttlscndhlflv;  
                                   
                          //Leave closing.......
                          if(lvcbrpt > 0)
                            {
                               var lvclbl = lvcbrpt;
                            }
                          else
                            {
                               var lvclbl = 0;
                             }
                          //Opening balance....
                           if(lvblonlvsdt > 0)
                             {
                                var lvbl =lvblonlvsdt;
                             }
                            else{
                               var lvbl = 0;
                                }
                          //Leave adjust.......
                              var lvadjust = lvadjustfsthlf + ttlscndhlflv;
                         //Present days.....
                             var pdays = ap + lvadjust - ld;
                    
                          
                    }
                      else
                      {
                        
                           var lbalance = parseFloat($(".lbalancebc<?php echo $sl; ?>").val());//fetched leave balance.
                           if (isNaN(lbalance)) lbalance = 0;
                          //var lxyz = lbalance + cl;
                           //Leave opening balance.
                           //alert(ld);
                           var lvopblf = lbalance + ao;
                             if(lvopblf <= 0)
                               {
                                lvopbl = 0;
                               }
                             else
                               {
                                lvopbl = lvopblf;
                               }
                   
                   
                          //Leave Adjustment...
                           var lacount = fl + hl;
                              if(lacount < lvopbl)
                                { 
                                   var lvadjust = lacount;
                                 }
                              else{ 
                                   var lvadjust = lvopbl;
                                  }
                   
                          //Leave Closing Balance..........
                             var lvcbrpt = lvopbl - lvadjust;
                               if(lvcbrpt > 0)
                                 {
                                   var lvclbl = lvcbrpt;
                                 }
                               else
                                 {
                                    var lvclbl = 0;
                                  }
                     
                           //Present days....
                           var pdays = ap + lvadjust - ld;
                    
                      
                       
                      }
                      
                    
      //var pdayscal = ap+(ladjustmentcal);
      if (isNaN(lvadjust)) lvadjust = 0;
                      
       $("#ladjustment<?php echo $sl; ?>").val(lvadjust); 
          
       $(".ladjustmentc<?php echo $sl; ?>").html(lvadjust); 
            if (isNaN(pdays)) pdays = 0;
       $(".pdays<?php echo $sl; ?>").val(pdays);
                      if (isNaN(pdays)) pdays = 0;
       $(".pdaysc<?php echo $sl; ?>").html(pdays);
                      if (isNaN(lvopbl)) lvopbl = 0;
       //$(".lbalancea<?php echo $sl; ?>").html(lvopbl);
                     // if (isNaN(lvopbl)) lvopbl = 0;
       //$(".lbalance<?php echo $sl; ?>").val(lvopbl);
        //if (isNaN(lvclbl)) lvclbl = 0;
                      
       $(".lvcb<?php echo $sl; ?>").html(lvclbl);
            /*if (isNaN(ladjustmentcal)) ladjustmentcal = 0;
       $(".ladjustmentc<?php //echo $sl; ?>").html(ladjustmentcal);*/
            /*if (isNaN(pdayscal)) pdayscal =pd;
       $(".pdaysc<?php //echo $sl; ?>").html(pdayscal);*/
                      //pdays.html(pdays.html().replace(pdayscal));
        
                    
                  //This script is used for storing of ao value as draft...
                   var yearid = $("#yearid").val();
                   
         
                   var monthid = $("#monthid").val();
         
                   var locationid = $("#locationid").val();
        
                   var location_type = $("#location_type").val(); 
                   
                   var empaodetails = $(".empiddetail<?php echo $sl; ?>").val();
                   //alert(empaodetails);
                //   console.log(yearid);
                //   console.log(monthid);
                //   console.log(locationid);
                //   console.log(location_type);
                //   console.log(empaodetails);
                   $.ajax({
                     url:"hr_attendance_savedraft_new.php",
                     data:{varr:yearid,varrd:monthid,varrl:locationid,varrlt:location_type,varrao:ao,varrempid:empaodetails},
                     type:'post',
                     success:function(response) {
                         //console.log(response);
                     /*var sd = $.trim(response);
                     $("#atddetails").html(sd);*/
                          }
                      });
                  });
                  
                  
                  
          </script>
<?php              
   $sl++;
    }
}
 
?>
          
  </tbody>
                                       
   
</table>
                            
                            <textarea row="5" col="5" name="c_msg" placeholder="Type Your Message Here..." class="form-control" style="width:500px;height:70px;margin-left:15px;"></textarea>
                     <input type="submit" name="adddetails" value="SUBMIT" class="btn btn-success mr-2" style="float:right;margin-right:10px;margin-bottom:10px;">
                    <input type="reset" name="resetdetails" value="RESET" class="btn btn-warning mr-2" style="float:right;margin-right:5px;margin-bottom:10px;">
                                     </form>
				 </div>
                         </div><!-- panel body -->
                 </div><!-- panel default -->
                   </div>
               </div>
           </div><!-- col-lg-12 -->


<?php
/*
}
else{
    echo '<h4 style="align:center;color:red; margin-left:30%;">Attendance already raised for this month.</h4>';
}
*/


/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_raise_attendance.php
            # About Page: This page is used to fetch employee attendance details for AJAX link .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-01-31 

            # Modification By: 2022-09-30,2022-11-22
            # Modification Date: Sradha Suman Behera

            # Linked Page(s): hr_employe_attreport_view.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty,hr_attendance_draftsave
*/
?>
