<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');

/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_raise_attendance.php
            # About Page: This page is used to fetch employee attendance details for AJAX link .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-01-31 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): hr_employe_attreport_view.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty
*/
?>
<?php 
if(isset($_POST['adddetails']))
{
    date_default_timezone_set('Asia/Kolkata');
    foreach($_REQUEST['mstr_emp_id'] as $value){
     $emp_id = $_REQUEST['emp_id'][$value];
     $mstr_emp_id = $_REQUEST['mstr_emp_id'][$value];
     $srvc_reg_id = $_REQUEST['srvc_reg_id'][$value];
     $emp_name = $_REQUEST['emp_name'][$value];
     $l_id = $_POST['l_id'];
     $l_type = $_POST['l_type'];
     $year = $_POST['year'];
     $month = $_POST['month'];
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
     
     $query = "INSERT INTO hr_attendance_monthly_details(`unique_id`,`emp_id`, `mstr_id`, `emp_srvc_id`, `emp_name`, `l_id`, `l_type`, `pyear`, `pmonth`, `flentry`, `slentry`, `tlentry`, `frthlentry`, `feleave`, `seleave`, `teleave`, `frtheleave`, `present`, `ttlabsent`, `offday`, `totalrpt`, `od`, `fl`, `hl`, `ap`, `ab`, `lb`, `la`, `ao`, `pd`, `created_on`, `updated_on`, `status`) VALUES ('$hamd_req_id','$emp_id','$mstr_emp_id','$srvc_reg_id','$emp_name','$l_id','$l_type','$year','$month','$fstlentry','$scndlentry','$trdlentry','$frthlentry','$fsteleave','$scndeleave','$trdeleave','$frheleave','$ttlpresent','$ttlabsent','$offday','$totalrpt','$od','$fl','$hl','$ap','$ab','$lb','$la','$ao','$pd','$created_on','','1')";

     $insqry= mysqli_query($con, $query);
     $lst_id = mysqli_insert_id($con);

     
   
    }//ending of foreach loop.
     $l_id = $_POST['l_id'];
     $l_type = $_POST['l_type'];
     $year = $_POST['year'];
     $month = $_POST['month'];
     $c_msg = $_POST['c_msg'];
     $created_by = $_SESSION['ERP_SESS_ID'];
    //echo $created_by;
    $created_on2 = date('Y-m-d h:i:s');
   
    
    
    $query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `c_msg`, `cmsg_by`, `cmsg_on`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `created_by`, `status`) VALUES ('$l_id','$l_type','$year','$month','$hamd_req_id ','1','0','0','0','$c_msg','$created_by','$created_on2','','','','','','','','','','$created_on2','$created_by',1)";
         
         $insqry2= mysqli_query($con, $query2);
    //echo mysqli_error($con);
    if($insqry2){
        
        //Blocking of Leave application part.
        
        $ftchlv = mysqli_query($con,"SELECT id, unique_id FROM hr_leave_app WHERE (MONTH(from_date)='$month' OR MONTH(to_date)='$month')");
        $ftchlvrw = mysqli_num_rows($ftchlv);
        if($ftchlvrw>0)
        {
            while($ftchlvrs = mysqli_fetch_object($ftchlv))
            {
                $updatelvstatus = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='2' WHERE unique_id='$ftchlvrs->unique_id'");
                //echo "UPDATE hr_leave_app SET cncl_status='2' WHERE unique_id='$ftchlvrs->unique_id'";
                $updatechklvstatus = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='2' WHERE unique_id='$ftchlvrs->unique_id'");
                //echo "UPDATE hr_leave_app SET cncl_status='2' WHERE unique_id='$ftchlvrs->unique_id'";
            }
        }
        //Blocking of Leave application part Ends here..........
        
        
        
        
         echo "<script>window.location.href='mngattendanceprocessing.php';</script>";
    }
         
}//ending of if clause.


?>

<?php
//-----------------------------------------fetching month year and location details from privious Page.
                                     $year = $_POST['varr'];
                                     //echo $empid;
                                     $month = $_POST['varrd'];
                                     $locationid = $_POST['varrl'];
                                     $loc_type = $_POST['varrlt'];

                                   /*  $date = date("Y-m-d");
                                     $cmonth = date("m", strtotime( $date ) ) ;
                                     $pmonth = date("m", strtotime ( '-1 month' , strtotime ( $date ) )) ;*/
                                   
?>
<?php 
// Function to calculate unapproved deductions....
// First deduction for befor lunch time punch out....
// Second deduction for punch out missing....
// Third deduction for after break punch out without approval....
function deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present)
{
      if($l_type == 'office' && $present > 0)
                {
               
              $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND x.m_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id'
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.fullday='fullday' OR y.fullday='1'))
AND DAYNAME(pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
         
                
             //Total halfday deduction as per punch_out missing without any leave.
                $ttlhlfabsnt2 = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
AND x.out_app_status='0' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT z.* FROM hr_leave_app z WHERE z.name='$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1') AND DAYNAME(x.pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')");
               // echo "SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x,hr_leave_app z WHERE x.out_app_status='0' AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' AND x.mstr_emp_id=z.name AND ((x.pdate NOT BETWEEN z.from_date AND z.to_date) OR (x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status='1' AND cncl_status='0')) AND DAYNAME(x.pdate) not in ('Sunday') AND NOT EXISTS(SELECT k.* FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT m.* FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)";
                    
             //Total halfday deduction as per punch out after break time without any approval.
                $ttlhlfabsntpout3 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
AND ((x.out_app_status='1' AND x.p_out_time>(SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.p_out_time<(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND x.m_out_time>(SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.m_out_time<(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.second_half='2nd_half' OR y.second_half='0.5'))
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$l_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                  //echo "SELECT COUNT(*) AS hlfabs2 FROM hr_attendance_mstr x, hr_timing y, hr_leave_app z WHERE x.pdate=y.dated AND x.loc_id=y.office AND (x.f_out_time > y.from_time OR x.p_out_time > y.from_time OR x.m_out_time > y.from_time) AND y.dated < x.pdate AND y.dated > x.pdate AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' AND x.mstr_emp_id=z.name AND ((x.pdate NOT BETWEEN z.from_date AND z.to_date) OR (x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status='1' AND cncl_status='0')) AND DAYNAME(pdate) not in ('Sunday') AND NOT EXISTS(SELECT k.* FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate)";
          
          
          //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.fullday='fullday' OR y.fullday='1'))");
          
              $ttlfulabsntrs1 = mysqli_num_rows($ttlfulabsnt1);
              $ttlhlfabsntrs2 = mysqli_fetch_object($ttlhlfabsnt2);
              $ttlhlfabsntpoutrs3 = mysqli_num_rows($ttlhlfabsntpout3);
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
              $ddct = ($ttlfulabsntrs1 + $ttlfulabsntrw + ($ttlhlfabsntrs2->hlfabs * 0.5) + ($ttlhlfabsntpoutrs3 * 0.5));
                $ttlpresent = $present - $ddct;
                $ddctvals = array($ddct,$ttlpresent);
                
          
                }
      return $ddctvals;
}
    

?>
<!--------------Checking wheater attendance passed or not---------------------->
<?php 

$chkmonth = mysqli_query($con,"SELECT id FROM hr_attendance_appr_details WHERE l_id='$locationid' AND l_type='$loc_type' AND fmonth='$month' AND fyear='$year' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
$chkmonthrw = mysqli_num_rows($chkmonth);

if($chkmonthrw<=0)
{ ?>
    

<!---------------Attendance Procesing Form of Employee------------------------------>
 
           <div class="col-lg-12" >
               <div class="panel panel-default">
                   <div class="panel-heading">
                       <?php    $monthNum = $_POST['varrd'];
                                $monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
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
                                        <span style="background-color:white;"><b>LA:-</b></span>&nbsp;<b><span id="department">Leave Adjustment.</span></b></p>
                                    <span style="float:right; padding-right:10px;">
                                
                                <!--<form method="post" class="form-inline" action="download_dattendance_report.php"> 
                                    
                                    <input type="submit" name="attendance_report" value="Download Bio Data" class="btn btn-warning btn-xs"> 
                                
                                </form> -->
                            <form method="post" class="form-inline" action="download_attendance_details.php" style="float:right;padding-bottom:10px;"> 
                                    <?php $year = $_POST['varr'];
                                           //echo $empid;
                                          $month = $_POST['varrd'];
                                          $locationid = $_POST['varrl'];
                                          $loc_type = $_POST['varrlt'];
                                      ?>
           
								                  
							      <input type="hidden" name="year" value="<?php echo $year; ?>">
                                  <input type="hidden" name="month" value="<?php echo $month; ?>">
                                  <input type="hidden" name="locationid" value="<?php echo $locationid; ?>">
                                  <input type="hidden" name="loc_type" value="<?php echo $loc_type; ?>">
							 
						                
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
                        <form action="hr_raise_attendance.php" method="post">
                                    <table class="table table-striped table-bordered table-hover" style="margin-left:5px;margin-right:5px;margin-top:10px;">
                                        <thead>
                                             <tr >
                                                <th scope="col" colspan="3">EMPLOYEE DETAILS</th>
                                                <th scope="col" colspan="4">LATE</th>
                                                <th scope="col" colspan="4">EARLY</th>
                                                <th scope="col" colspan="4">REPORT</th>
                                                <th scope="col" colspan="8">ADJUSTMENT</th>
                                                <th scope="col" colspan="2">FINAL RPT</th>
                                                 <th scope="col" colspan="2">ACTION</th>
                                             </tr>
                                             <tr class="stickone" style="background-color:#ed7b88;">
                                                 <th scope="col">SL. NO.</th>
                                                 <th scope="col">EMP CODE</th>
                                                 <th scope="col">EMP NAME</th>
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
                                                 <th scope="col">LEAVE CB</th>
                                                 <th scope="col">PRESENT DAYS</th>
                                                 <th scope="col">VIEW</th>
                                                 
                                                 
      
                                           </tr>
                                        </thead>
                                        <tbody>
                                            
      
      <?php 
       //For location hr_assignment_promotion_archive
      //Here we get the first and last date of the month.                                            
       $month2 = $year.'-'.$month;
      //echo $month2.'<br>';
      $msdtin = date('Y-m-01',strtotime($month2)); // hard-coded '01' for first day
      $cdate = date('Y-m-d');
      $mldt1  = date('Y-m-t',strtotime($month2));
      
 
     
      if($cdate<$mldt1)
      {
          $mldtin = $cdate;
          
      }
      else
      {
          $mldtin = $mldt1;
      }
     
      
      // Here we fetch total employee as per location id and location type and starting date of that month.
      $ftchttlemp = mysqli_query($con,"SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND k.status='0'");
      //echo "SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND k.status='0'";
      //echo "SELECT DISTINCT x.mstr_emp_id,k.fullname FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND y.location_id='$locationid' AND z.loc_type='$loc_type' AND x.pdate BETWEEN '$msdt' AND '$mldt'";
      $ftchttlemprw = mysqli_num_rows($ftchttlemp);//total no of employees
      //$ftchttlemprs = mysqli_fetch_assoc($ftchttlemp);
   //echo $ftchttlemprw;
     ?>
        
      <tr>
      <?php 
          $sl =1;//count for each row
        
          $len = count($ftchttlemprw);
          foreach ($ftchttlemp as $prsn) {
              //SERIAL NO.
              echo '<td>'.$sl.'</td>';
            
              //Employee Id.
              echo '<td>'.$prsn["mstr_emp_id"].'</td>';
              //Employee Name
              echo '<td>'.$prsn["fullname"].'</td>';
             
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
              $mstr_id = $prsn["mstr_emp_id"];//Here we fetch location type and location id for each employee for further use.
              //Getting start date of new joinee and last date of old joinee....................................................................
              $getfstday = mysqli_query($con,"SELECT y.date_of_joining, y.addnl_lst_wrking_dt FROM hr_attendance_mstr x,hr_employee_service_register y WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id='$mstr_id'");
              //echo "SELECT y.date_of_joining, y.addnl_lst_wrking_dt FROM hr_attendance_mstr x,hr_employee_service_register y WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id='$mstr_id'"."<br>";
              $getfstdayrs = mysqli_fetch_object($getfstday);
              if($getfstdayrs->date_of_joining > $msdtin && $getfstdayrs->date_of_joining<$mldtin)
              {
                 $msdt =  $getfstdayrs->date_of_joining;
              }
              else{
                  $msdt=$msdtin;
              }
              if($getfstdayrs->addnl_lst_wrking_dt > $msdtin && $getfstdayrs->addnl_lst_wrking_dt<$mldtin)
              {
                 $mldt =  $getfstdayrs->addnl_lst_wrking_dt;
                  //echo $mldt;
              }
              else{
                  $mldt=$mldtin;
              }
              //..........................................................................................................................................
              //Getting location id from last date.
              $ftchloc_tp = mysqli_query($con,"SELECT x.id, x.loc_type, x.loc_id FROM hr_attendance_mstr x,mstr_emp y WHERE x.mstr_emp_id=y.id AND x.mstr_emp_id='$mstr_id' AND x.pdate = '$mldt'");
              //echo "SELECT x.id, x.loc_type, x.loc_id FROM hr_attendance_mstr x,mstr_emp y WHERE x.mstr_emp_id=y.id AND x.mstr_emp_id='$mstr_id' AND x.pdate = '$mldt'"."<br>";
              $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
              $ftchlocrw = mysqli_num_rows($ftchloc_tp);
              
            if($ftchlocrw>0)// If a employee exist then proceed otherwise showing no records found.
            {
                $l_type=$ftchloc_tprs->loc_type;
                $l_id = $ftchloc_tprs->loc_id;
               
                //-------------------------------------------Late 1st attempt.
                if($l_type=='office')
                  {
                    
                    $ttlqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstttl FROM hr_attendance_mstr x WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttllvqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlodqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
             
              $ttlqry1rs = mysqli_fetch_object($ttlqry1);
              $ttllvqry1rs = mysqli_fetch_object($ttllvqry1);
			  $ttlodqry1rs = mysqli_fetch_object($ttlodqry1);
			   
			   
              if($ttlqry1rs->fstttl>0)
              {
                  
                  $fstlentry = ($ttlqry1rs->fstttl-($ttllvqry1rs->fstlvttl+$ttlodqry1rs->fstodttl));
                  
                  
                  
                  
                  echo '<td>'.$fstlentry.'</td>';
              }
              else{
                  $fstlentry=0;
                  echo '<td>0</td>';
              }
                    }
                else//For site employee.
                {
                    $fstlentry=0;
                    echo '<td>0</td>';
                }
              echo '<input type="hidden" name="fstlentry['.$prsn["mstr_emp_id"].']" value="'.$fstlentry.'">';
               
                echo '<input type="hidden" name="emp_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["employee_id"].'">';
                
                echo '<input type="hidden"  name="mstr_emp_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["mstr_emp_id"].'">';
                echo '<input type="hidden" name="srvc_reg_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["srvc_reg_id"].'">';
                echo '<input type="hidden" name="emp_name['.$prsn["mstr_emp_id"].']" value="'.$prsn["fullname"].'">';
                echo '<input type="hidden" name="l_id" value="'.$locationid.'">';
                echo '<input type="hidden" name="l_type" value="'.$loc_type.'">';
                echo '<input type="hidden" name="year" value="'.$year.'">';
                $mnth = date('m' ,strtotime($msdt));
                echo '<input type="hidden" name="month" value="'.$mnth.'">';
               
                
              //-------------------------------------------Late 2nd attempt.
             if($l_type=='office')
                  {
               $ttlqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttllvqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlodqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
             
              $ttlqry2rs = mysqli_fetch_object($ttlqry2);
              $ttllvqry2rs = mysqli_fetch_object($ttllvqry2);
			  $ttlodqry2rs = mysqli_fetch_object($ttlodqry2);
			   
			   
              if($ttlqry2rs->scndttl>0)
              {
                  
                  $scndlentry = ($ttlqry2rs->scndttl-($ttllvqry2rs->scndlvttl+$ttlodqry2rs->scndodttl));
                  
                  
                  
                  
                  echo '<td>'.$scndlentry.'</td>';
              }
              else{
                  $scndlentry = 0;
                  echo '<td>0</td>';
              }
                  }
                else//For site employee.
                {
                    $scndlentry = 0;
                    echo '<td>0</td>';
                } 
              echo '<input type="hidden" name="scndlentry['.$prsn["mstr_emp_id"].']" value="'.$scndlentry.'">';

               

              //-------------------------------------------Late 3rd attempt.
              if($l_type=='office')
                  {
              
            $ttlqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttllvqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlodqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
             
              $ttlqry3rs = mysqli_fetch_object($ttlqry3);
              $ttllvqry3rs = mysqli_fetch_object($ttllvqry3);
			  $ttlodqry3rs = mysqli_fetch_object($ttlodqry3);
			   
			   
              if($ttlqry3rs->thrdttl>0)
              {
                  
                  $trdlentry = ($ttlqry3rs->thrdttl-($ttllvqry3rs->thrdlvttl+$ttlodqry3rs->thrdodttl));
                  
                  
                  
                  
                  echo '<td>'.$trdlentry.'</td>';
              }
              else{
                  $trdlentry = 0;
                  echo '<td>0</td>';
              }
                  }
              
                else//For site employee.
                {
                    $trdlentry = 0;
                    echo '<td>0</td>';
                }
                echo '<input type="hidden" name="trdlentry['.$prsn["mstr_emp_id"].']" value="'.$trdlentry.'">';
              //-------------------------------------------Late 4th attempt.
             if($l_type=='office')
                  {
              $ttlqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttllvqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlodqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
             
              $ttlqry4rs = mysqli_fetch_object($ttlqry4);
              $ttllvqry4rs = mysqli_fetch_object($ttllvqry4);
			  $ttlodqry4rs = mysqli_fetch_object($ttlodqry4);
			   
			   
              if($ttlqry4rs->frthttl>0)
              {
                  
                  $frthlentry = ($ttlqry4rs->frthttl-($ttllvqry4rs->frthlvttl + $ttlodqry4rs->frthodttl));
                  
                  
                  
                  
                  echo '<td>'.$frthlentry.'</td>';
              }
              else{
                  $frthlentry = 0;
                  echo '<td>0</td>';
              }
                  }
             
                else//For site employee.
                {
                     $frthlentry = 0;
                    echo '<td>'.$frthlentry.'</td>';
                }
                echo '<input type="hidden" name="frthlentry['.$prsn["mstr_emp_id"].']" value="'.$frthlentry.'">';
               //-------------------------------------------Early 1st attempt.
              
              if($l_type=='office')
                  {
                  
                  
                   $ttlerly1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlyttl FROM hr_attendance_mstr x WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttlerlylvqry1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlerlyodqry1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
             
                  
            
              $ttlerly1rs = mysqli_fetch_object($ttlerly1);   
              $ttlerlylvqry1rs = mysqli_fetch_object($ttlerlylvqry1);
              $ttlerlyodqry1rs = mysqli_fetch_object($ttlerlyodqry1);
              $num5 = $ttlerly1rs->fsterlyttl - ($ttlerlylvqry1rs->fsterlylvttl + $ttlerlyodqry1rs->fsterlyodttl); 
			  
              if($ttlerly1rs->fsterlyttl>0 && $l_type == 'office')
              {
                  $fsteleave = $num5;
                  echo '<td>'.$fsteleave.'</td>';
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
                  
                  
              $ttlerly2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttlerlylvqry2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlerlyodqry2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
                  
                  
               $ttlerly2rs = mysqli_fetch_object($ttlerly2);   
              $ttlerlylvqry2rs = mysqli_fetch_object($ttlerlylvqry2);
              $ttlerlyodqry2rs = mysqli_fetch_object($ttlerlyodqry2);
              $num6 = $ttlerly2rs->scnderlyttl - ($ttlerlylvqry2rs->scnderlylvttl + $ttlerlyodqry2rs->scnderlyodttl); 
			  
			  
              if($ttlerly2rs->scnderlyttl>0 && $l_type == 'office')
              {
                  $scndeleave = $num6;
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
                  
                  
                  
                  $ttlerly3 = mysqli_query($con,"SELECT COUNT(*) AS trderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttlerlylvqry3 = mysqli_query($con,"SELECT COUNT(*) AS trderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlerlyodqry3 = mysqli_query($con,"SELECT COUNT(*) AS trderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
               
             $ttlerly3rs = mysqli_fetch_object($ttlerly3);   
              $ttlerlylvqry3rs = mysqli_fetch_object($ttlerlylvqry3);
              $ttlerlyodqry3rs = mysqli_fetch_object($ttlerlyodqry3);
              $num7 = $ttlerly3rs->trderlyttl - ($ttlerlylvqry3rs->trderlylvttl + $ttlerlyodqry3rs->trderlyodttl); 
              if($ttlerly3rs->trderlyttl>0 && $l_type == 'office')
              {
                  $trdeleave = $num7;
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
                  
                  
                  
               $ttlerly4 = mysqli_query($con,"SELECT COUNT(*) AS frtherlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
              $ttlerlylvqry4 = mysqli_query($con,"SELECT COUNT(*) AS frtherlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
                      
              $ttlerlyodqry4 = mysqli_query($con,"SELECT COUNT(*) AS frtherlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE   x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
                  
                  
             
             $ttlerly4rs = mysqli_fetch_object($ttlerly4);   
              $ttlerlylvqry4rs = mysqli_fetch_object($ttlerlylvqry4);
              $ttlerlyodqry4rs = mysqli_fetch_object($ttlerlyodqry4);
              $num8 = $ttlerly4rs->frtherlyttl - ($ttlerlylvqry4rs->frtherlylvttl + $ttlerlyodqry4rs->frtherlyodttl); 
              if($ttlerly4rs->frtherlyttl>0 && $l_type == 'office')
              {
                  $frtheleave = $num8;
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
              $ttlprsnt = mysqli_query($con,"SELECT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','2','3') AND pdate BETWEEN '$msdt' AND '$mldt'
              AND DAYNAME(pdate) not in ('Sunday') 
              AND NOT EXISTS(SELECT x.* FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated = hr_attendance_mstr.pdate) 
              AND NOT EXISTS(SELECT j.* FROM hr_addional_holidays j, hr_holidays k  WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year' AND j.dated = hr_attendance_mstr.pdate) AND mstr_emp_id = '$mstr_id'");
                
                
                
                
                
                
               
              //echo "SELECT COUNT(*) as ttlpresent FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate BETWEEN '$msdt' AND '$mldt' and mstr_emp_id = '$mstr_id'";
             
               $ttlprsntrs = mysqli_num_rows($ttlprsnt);
              
			   $present = $ttlprsntrs;
                if($l_type == 'office' && $present > 0)
                {
                   $prsnt = deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present);
                   $ttlpresent =  $prsnt[1];

                  echo '<td>'.$ttlpresent.'</td>';
                }
            else if($l_type=='project' && $present > 0){
                $ttlpresent=$present;
                      echo '<td>'.$ttlpresent.'</td>';
                }
              else{
                  $ttlpresent=0;
                  echo '<td>'.$ttlpresent.'</td>';
              }
                 echo '<input type="hidden" name="ttlpresent['.$prsn["mstr_emp_id"].']" value="'.$ttlpresent.'">';
              //-------------------------------------------Total Absent.
            
               
              $ttlabsent = mysqli_query($con,"SELECT pdate FROM hr_attendance_mstr WHERE in_app_status='0' AND pdate BETWEEN '$msdt' AND '$mldt' AND DAYNAME(pdate) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated = hr_attendance_mstr.pdate) AND NOT EXISTS(SELECT j.* FROM hr_addional_holidays j, hr_holidays k  WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year' AND j.dated = hr_attendance_mstr.pdate) AND mstr_emp_id = '$mstr_id' AND loc_type='$l_type'");
                  //echo "SELECT pdate FROM hr_attendance_mstr WHERE in_app_status='0' AND pdate BETWEEN '$msdt' AND '$mldt' AND DAYNAME(pdate) not in ('Sunday') AND NOT EXISTS(SELECT * FROM hr_common_holidays WHERE hr_common_holidays.dated = hr_attendance_mstr.pdate) AND NOT EXISTS(SELECT * FROM hr_addional_holidays WHERE hr_addional_holidays.dated = hr_attendance_mstr.pdate) AND mstr_emp_id = '$mstr_id' ";
                   $absent=mysqli_num_rows($ttlabsent);//--------------------total absent count.
              if($absent>0){
                         $tabsent=$absent;
                         //echo $tabsent;
                         $od=0;
                         while($ttlabsentrs2 = mysqli_fetch_object($ttlabsent)){
                    $dt= $ttlabsentrs2->pdate;
                   //echo $dt;
                                $oddtl = mysqli_query($con,"SELECT COUNT(*) AS od FROM hr_outstation_duty WHERE ((date(intime)<='$dt' AND outtime='0000-00-00 00:00:00') OR ('$dt' BETWEEN date(intime) AND date(outtime))) AND od_type='Outstation Duty' AND od_status='Approved' AND p_name='$mstr_id'");
                                //echo "SELECT COUNT(*) AS od FROM hr_outstation_duty WHERE ((date(intime)<='$dt' AND outtime='0000-00-00 00:00:00') OR ('$dt' BETWEEN date(intime) AND date(outtime))) AND od_type='Outstation Duty' AND od_status='Approved' AND p_name='$mstr_id'";
                                $oddtlrs = mysqli_fetch_object($oddtl);//--------------------exist in OD or not.
                   
                        
                                 //Checking wheater leave taken or not.
                                 $odlvdtl = mysqli_query($con,"SELECT COUNT(*) AS clv FROM hr_leave_app x,hr_chk_leave y WHERE x.name='$mstr_id' and '$dt' BETWEEN x.from_date AND x.to_date AND x.first_approve_status='1' AND x.unique_id=y.unique_id AND y.dated='$dt' AND y.cancel_status='0' AND y.fullday='fullday'");
                                 //echo "SELECT COUNT(*) as lv FROM hr_leave_app x WHERE x.name='$mstr_id' and '$dt' BETWEEN x.from_date AND x.to_date AND x.first_approve_status='1'";
                                 $odlvdtlrs = mysqli_fetch_object($odlvdtl);//-----------------exist in leave or not.
                            
                                 /*//Checking leave cancelationavailable or not
                                 $odlvcnldtl = mysqli_query($con,"SELECT COUNT(*) AS od1 FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' and '$dt' BETWEEN x.from_date AND x.to_date AND x.first_approve_status='1' AND x.unique_id=y.unique_id AND y.dated='$dt' AND y.cancel_status='1'");
                                 $odlvcnldtlrs = mysqli_fetch_object($odlvcnldtl);
                                  */
                    
                                 /*//Checking full day leave in od or not.
                                 $odlvfuldtl = mysqli_query($con,"SELECT COUNT(*) AS abs1 FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' and '$dt' BETWEEN x.from_date AND x.to_date AND x.first_approve_status='1' AND x.unique_id=y.unique_id AND y.fullday='fullday' AND y.dated='$dt' AND y.cancel_status='1'");
                                 $odlvfuldtlrs = mysqli_fetch_object($odlvfuldtl);*/
                    
                    
                                 
                                /* //Checking half day leave in od or not.
                                 $odlvhlfdtl = mysqli_query($con,"SELECT COUNT(*) AS hod FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' and '$dt' BETWEEN x.from_date AND x.to_date AND x.first_approve_status='1' AND x.unique_id=y.unique_id AND (y.first_half='1st_half' OR y.second_half='2nd_half') AND y.dated='$dt' AND y.cancel_status='0'");
                                 $odlvhlfdtlrs = mysqli_fetch_object($odlvhlfdtl);*/
                    
                 if($oddtlrs->od>0){
                    
                           if($odlvdtlrs->clv>0)
                              {
                               
                               $od= $od+0;
                               
                              }
                           else{
                               $od= $od+1;
                               }
                           //echo 'od';
                                 }
                    
                    else{
                        $od= $od+0;
                         }
                         //echo $od;

                    }//ending of while
                          if($l_type == 'office' && $present > 0){
                                   $ddct = deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present);
                                   $ddctv =  $ddct[0];
                                   $ttlabsent= ($tabsent+$ddctv)-$od;
                                  echo '<td>'.$ttlabsent.'</td>';
                                }
                          else 
                               {
                              $ttlabsent= $tabsent;
                              echo '<td>'.$ttlabsent.'</td>';
                               }
                          }// ending of if.
                   else{
                       if($l_type == 'office' && $present > 0){
                           $ddct = deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present);
                                   $ttlabsent =  $ddct[0];
                           echo '<td>'.$ttlabsent.'</td>';
                           $od = 0;
                       }
                       else{
                           $ttlabsent = 0;
                         echo '<td>'.$ttlabsent.'</td>';
                         $od = 0;
                       }
                         
                       }
                
            
                 echo '<input type="hidden" name="ttlabsent['.$prsn["mstr_emp_id"].']" value="'.$ttlabsent.'">';
              //-------------------------------------------Total off days.
             
             
              
              
              $ttlhldy = mysqli_query($con,"SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
                
                 
              $ttlhldyrs = mysqli_fetch_array($ttlhldy);
			   $ttlholidy = $ttlhldyrs['holidays'];
              $ttladhldy = mysqli_query($con,"SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
              
              $ttladhldyrs = mysqli_fetch_array($ttladhldy);
			   $ttladholidy = $ttladhldyrs['addholiday'];
             
                  $start = new DateTime($msdt);
                  $end = new DateTime($mldt);
                  $days = $start->diff($end, true)->days;

                  $sundays = intval($days / 7) + ($start->format('N') + $days % 7 >= 7);

                  
                // Off days=total holidays+total_additional_holidays_sundays
              $offday=$ttlholidy+$ttladholidy+$sundays;
              if($offday>0 && $ttlpresent>0)
              {
                  echo '<td>'.$offday.'</td>';
              }
              else{
                  $offday = 0;
                   echo '<td>'.$offday.'</td>';
              }
             
              
                echo '<input type="hidden" name="offday['.$prsn["mstr_emp_id"].']" value="'.$offday.'">';
                
                //------------------------------------------OD.
               
                  echo '<td>'.$od.'</td>';
                  echo '<input type="hidden" name="od['.$prsn["mstr_emp_id"].']" value="'.$od.'">';
              //------------------------------------------TOTAL FOR REPORT.
              if($ttlpresent>0){
                  //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
              $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
             
                  echo '<td>'.$totalrpt.'</td>';
              }else{
                  $totalrpt=0;
                   echo '<td>'.$totalrpt.'</td>';
              }
                echo '<input type="hidden" name="totalrpt['.$prsn["mstr_emp_id"].']" value="'.$totalrpt.'">';
             
              //------------------------------------------Full Leave(FL).
              $ftchfl = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND ((x.from_date BETWEEN '$msdt' AND '$mldt') OR (x.to_date BETWEEN '$msdt' AND '$mldt')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$msdt' AND '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
               
              $ftchflrs = mysqli_fetch_object($ftchfl);
              if($ftchflrs->num>0)
              {
                  $flnum = $ftchflrs->num;
                  $fl = ($flnum * 1);
                  echo '<td >'.$fl.'</td>';
              }
              else{
                  $fl=0;
                  echo '<td >'.$fl.'</td>';
              }
                 echo '<input type="hidden" name="fl['.$prsn["mstr_emp_id"].']" class="fl'.$sl.'" value="'.$fl.'">';
              //------------------------------------------Half Leave(HL).
              $ftchhl = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND ((x.from_date BETWEEN '$msdt' AND '$mldt') OR (x.to_date BETWEEN '$msdt' AND '$mldt')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$msdt' AND '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
              $ftchhlrs = mysqli_fetch_object($ftchhl);
              if($ftchhlrs->num>0)
              {
                  $hlnum = $ftchhlrs->num;
                  $hl = ($hlnum * 0.5);
                  echo '<td>'.$hl.'</td>';
              }
              else{
                  $hl=0;
                  echo '<td>'.$hl.'</td>';
              }
                echo '<input type="hidden" name="hl['.$prsn["mstr_emp_id"].']" class="hl'.$sl.'" value="'.$hl.'">';
               //------------------------------------------Actual Present.
              $ap= $ttlpresent+$offday+$od-$hl;
              echo '<td>'.$ap.'</td>';
                echo '<input type="hidden" name="ap['.$prsn["mstr_emp_id"].']" class="ap'.$sl.'" value="'.$ap.'">';
              //------------------------------------------Actual Absent(AB).
              $ab= $totalrpt-$ap;
              echo '<td>'.$ab.'</td>';
                 echo '<input type="hidden" name="ab['.$prsn["mstr_emp_id"].']" value="'.$ab.'">';
              //------------------------------------------leave Balance(LB).
              //Fetch opening balance for month(cb of last month+balance of current month)
                $srvc_reg = $prsn["srvc_reg_id"];
                $month=date('m', strtotime($msdt));
                $ftchlb = mysqli_query($con,"SELECT monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg' AND MONTH(per_month_1st_date) = '$month' ");
                $ftchlbrw = mysqli_num_rows($ftchlb);
                $ftchlbrs = mysqli_fetch_object($ftchlb);
                if($ftchlbrw>0)
                {
                    $lb=$ftchlbrs->monthly_ob;
                }
                else
                {
                    $lb=0;
                }
                
                
              echo '<td class="lbalancea'.$sl.'">'.$lb.'</td>';
                echo '<input type="hidden" name="lb['.$prsn["mstr_emp_id"].']" class="lbalance'.$sl.'" value="'.$lb.'">';
                echo '<input type="hidden" name="" class="lbalancebc'.$sl.'" value="'.$lb.'">';
              //------------------------------------------leave Adjustment(LA).
              //$la=$fl+$hl+0;// Here 0 is taken for AO(Additional off)
                  $lacount = $fl+$hl;
                   $ao = 0;
                if($lacount<($lb+$ao))
                  { $la = $lacount;
                    
                  }
                else{ $la = $lb+$ao;
                      }
                
             
              echo '<td class="ladjustmentc'.$sl.'">'.$la.'</td>';
                echo '<input type="hidden" name="la['.$prsn["mstr_emp_id"].']" id="ladjustment'.$sl.'" value="'.$la.'">';
              //------------------------------------------Additional off(AO).
             
              echo '<td>';
              echo '<input type="text" name="ao['.$prsn["mstr_emp_id"].']"  value="'.$ao.'" id="addoff'.$sl.'" class="form-control adoff'.$sl.'" style="width:70px;" min="0" oninput="validity.valid||(value="");"  step="0.5">';
              echo'</td>';
                //------------------------------------------Leave Closing Balance.
               $lvcb =$lb-$la;
               
              echo '<td class="lvcb'.$sl.'">'.$lvcb.'</td>';
               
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
                $pd = $ap+$la;
              echo '<td class="pdaysc'.$sl.'">'.$pd.'</td>';
                echo '<input type="hidden" name="pd['.$prsn["mstr_emp_id"].']" class="pdays'.$sl.'" value="'.$pd.'">';
              //------------------------------------------Details.
              ?>
            <td>
                
              <button class="btn btn-warning btn-xs" style="font-weight: bold;"><strong><a onclick="event.preventDefault(); window.open('hr_my_attreport_view.php?view_id=<?php echo $mstr_id?>&sdt=<?php echo $msdt?>&edt=<?php echo $mldt?>', '_blank', 'location=yes,top=100,left=400,height=550,width=1050,scrollbars=yes,status=yes');"style="text-decoration:none; color:white;" class=""><b>Details</b></a></strong></button></td>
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
      
                       var ap = parseFloat($(".ap<?php echo $sl; ?>").val());//previously counted actual present
                       if (isNaN(ap)) ap = 0;
                        //alert(ap);
      
                       //var pd = $("#pd<?php echo $sl; ?>").val();
                       
                         //alert(lbalance);
       
                       //alert(ladjustment);
                       var ao = parseFloat($(".adoff<?php echo $sl; ?>").val());
                       if (isNaN(ao)) ao = 0;
                       //alert(ao);
                       var ladjustmentcal;
                       // Condition for leave adjustment calculations...
                       var aocut = lbalance + ao;
                      if (isNaN(aocut)) aocut = 0;
                      
                       //alert(aocut);
                       var lv = fl+hl;
                      if (isNaN(lv)) lv = 0;
                        //alert(lv);
                         if((fl+hl)<aocut)
                         {
                             ladjustmentcal = fl+hl;
                         }
                         else{
                             ladjustmentcal = aocut;             
                         }
                       //var ladjustmentcal = fl+hl+ao;
                       var pdayscal = ap+ladjustmentcal;
                        //alert(pdayscal);
                       //var pd=ap+fl+hl;
                      var lvcb;
        if(ao == 0){
            
            
             var lbalance = parseFloat($(".lbalancebc<?php echo $sl; ?>").val());//fetched leave balance.
                       if (isNaN(lbalance)) lbalance = 0;
                     var aocut = lbalance + 0;
                      if (isNaN(aocut)) aocut = 0;
                      
                       //alert(aocut);
                       var lv = fl+hl;
                      if (isNaN(lv)) lv = 0;
                        //alert(lv);
                         if((fl+hl)<aocut)
                         {
                             ladjustmentcal = fl+hl;
                         }
                         else{
                             ladjustmentcal = aocut;             
                         }
                       //var ladjustmentcal = fl+hl+ao;
                       var pdayscal = ap+ladjustmentcal;
                       lvcb = aocut-ladjustmentcal;
            
            
            
        }
     else{
         var lbalance = parseFloat($(".lbalancebc<?php echo $sl; ?>").val());//fetched leave balance.
                       if (isNaN(lbalance)) lbalance = 0;
         var aocut = lbalance + ao;
                      if (isNaN(aocut)) aocut = 0;
                      
                       //alert(aocut);
                       var lv = fl+hl;
                      if (isNaN(lv)) lv = 0;
                        //alert(lv);
                         if((fl+hl)<aocut)
                         {
                             ladjustmentcal = fl+hl;
                         }
                         else{
                             ladjustmentcal = aocut;             
                         }
                       //var ladjustmentcal = fl+hl+ao;
                       var pdayscal = ap+ladjustmentcal;
                        lvcb = aocut-ladjustmentcal;
         
         
         
     }
      //var pdayscal = ap+(ladjustmentcal);
      if (isNaN(ladjustmentcal)) ladjustmentcal = 0;
                      
       $("#ladjustment<?php echo $sl; ?>").val(ladjustmentcal); 
          
       $(".ladjustmentc<?php echo $sl; ?>").html(ladjustmentcal); 
            if (isNaN(pdayscal)) pdayscal = 0;
       $(".pdays<?php echo $sl; ?>").val(pdayscal);
                      if (isNaN(pdayscal)) pdayscal = 0;
       $(".pdaysc<?php echo $sl; ?>").html(pdayscal);
                      if (isNaN(aocut)) aocut = 0;
       $(".lbalancea<?php echo $sl; ?>").html(aocut);
                      if (isNaN(aocut)) aocut = 0;
       $(".lbalance<?php echo $sl; ?>").val(aocut);
        if (isNaN(lvcb)) lvcb = 0;
                      
       $(".lvcb<?php echo $sl; ?>").html(lvcb);
            /*if (isNaN(ladjustmentcal)) ladjustmentcal = 0;
       $(".ladjustmentc<?php //echo $sl; ?>").html(ladjustmentcal);*/
            /*if (isNaN(pdayscal)) pdayscal =pd;
       $(".pdaysc<?php //echo $sl; ?>").html(pdayscal);*/
                      //pdays.html(pdays.html().replace(pdayscal));
        
                    
                  });
              
          </script>
<?php              
   $sl++;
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


<?php }
else{
    echo '<h4 style="align:center;color:red; margin-left:30%;">Attendance already raised for this month.</h4>';
}

?>
