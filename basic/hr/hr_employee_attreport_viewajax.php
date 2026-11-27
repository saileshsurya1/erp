<?php require_once('../config.php');
   require_once('attendance_function.php');
   /*
   ::Page Nomenclature::
   # Module Name: HR
   # Page Name: hr_employee_attreport_viewajax.php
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
    <style type="text/css">
      .table-responsive {
         overflow: scroll;
         height: 40em;
       }
      table {
         border-spacing: 0;
         border-collapse: inherit;
      }
      .table-fixed table thead {
         position: sticky !important;
         top: 0;
      }
      </style>
<div class="table-responsive" id="xyz">
   <?php 
      //-----------------fetching current session and its starting date.
         $empid = $_POST['varr'];
         //echo $empid;
         $session = $_POST['varrd'];
         $arr= explode('-',$session);
         $sessionsyr=$arr[0];
                                        
           $a2 = mysqli_query($con,"SELECT x.`year` ,x.`strated_from` FROM hr_leave_master x WHERE x.`year`='$sessionsyr' ORDER BY `strated_from` DESC LIMIT 1");
           //echo "SELECT x.`year` ,x.`strated_from` FROM hr_leave_master x WHERE x.`year`='$sessionsyr' ORDER BY `strated_from` DESC LIMIT 1";

      $res2 = mysqli_fetch_object($a2);
        $sessionsyr= $res2->year;
                $sessionsd = $res2->strated_from;
                
                   
                $sdate = date('d-m-Y', strtotime($sessionsd));
        if(($sessionsyr)/4==0){
        $sessionldfrmt = strtotime("+365 days", strtotime($sdate));//leap year
        } else {
        $sessionldfrmt = strtotime("+364 days", strtotime($sdate));//not a leap year  
        }
        //$effectiveDate = strtotime("+364 days", strtotime($dt));
          $sessionld = date("Y-m-d", $sessionldfrmt);
        //echo $sessionld;
                $sessionlyr = date("Y", $sessionldfrmt);
         ?>
 <div class="table-fixed">
   <table class="table table-striped table-bordered table-hover">
      <caption class="bg-dark border-0 fw-bolder text-center text-info">EMPLOYEE ATTENDANCE DETAILS</caption>
      <thead>
         <tr class="bg-primary">
            <th scope="col" colspan="3">EMPLOYEE DETAILS</th>
            <th scope="col" colspan="4">LATE</th>
            <th scope="col" colspan="4">EARLY</th>
            <th scope="col" colspan="5">REPORT</th>
            <th scope="col" colspan="8">ADJUSTMENT</th>
            <th scope="col" colspan="3">FINAL RPT</th>
         </tr>
         <tr class="bg-dark text-primary">
            <th scope="col">SL. NO.</th>
            <th scope="col">YEAR</th>
            <th scope="col">MONTH</th>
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
            <th scope="col">LV BALANCE</th>
            <th scope="col">LA</th>
            <th scope="col">AO</th>
            <th scope="col">LD</th>
            <th scope="col">LV CB</th>
            <th scope="col">PRESENT DAYS</th>
            <th scope="col">DETAILS</th>
         </tr>
      </thead>
      <tbody>
         
         <?php 
            //here we calculates total month in a period.
            $start    = new DateTime($sessionsd);
            $start->modify('first day of this month');
            $currentdt=date('Y-m-d');
                  //$currentdt='2021-05-03';
            //If current date is smaller than last date of selected period then the last date of month count should be cirrent date.
            if($currentdt <= $sessionld)
            {
                $enddt = $currentdt;
            }
            else
            {
                 $enddt=$sessionld;
            }
                  
                  
            $end      = new DateTime($enddt);
            $end->modify('first day of next month');
            $interval = DateInterval::createFromDateString('1 month');
            $period   = new DatePeriod($start, $interval, $end);
            
            
            ?>
         <tr>
            <?php 
               $sl =1;
               $len = count($period);
               foreach ($period as $dt) {
                   //SERIAL NO.
                   echo '<td>'.$sl.'</td>';
                   //SESSION.
                   echo '<td>'.$sessionsyr.'-'.$sessionlyr.'</td>';
                   //MONTHS
                   echo '<td>'.$dt->format("F").'</td>';
                  
                  //here we calculate month start date.
                   if($sl == 1)//Month Start date.
                   { $msdt = $sessionsd; }
                   
                   else
                   {
                       $mnth=$dt->format("Y-m-d");
                       $msdt=date('Y-m-01',strtotime($mnth));
                   }
                   
                   //here we calculate month end date.
                   if($sl == $len-1)//Month last date.
                   {$mldt=$enddt;}
                   else
                   {
                       $mnth=$dt->format("Y-m-d");
                       $mldt=date('Y-m-t',strtotime($mnth));
                   }
                   //Checking current date with last working date...
                   $cdate = date('Y-m-d');
                   if($cdate<$mldt)
                   {
                       $mldt = $cdate;
                   }
                   
                   
                  
                   
                   
                   //Fetching employee details..
                   $mstr_id = $_POST['varr'];
                   
                                                           
                                                             $qry2 = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$mstr_id'");
                                             
                                                                  $res2 = mysqli_fetch_object($qry2);
                                                                  $m_ref2 = $res2->mstr_ref_id;
                                                                  if($m_ref2 == 0){
               
                                                                   $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$mstr_id'");
                                                                
                            
                                                                    } else {
               
                                                                    $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname,k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref2'");
                                                                    
                                                                     }
                                                                 $afmstrdata2 = mysqli_fetch_object($ftchmstrdata2);
                                                                 
                                                            //fetching data for basic details.........   
                                                            
                                                            
                  $lstwrkdy = $afmstrdata2->addnl_lst_wrking_dt;
                   
                   if($lstwrkdy < $mldt && $lstwrkdy != '0000-00-00')
                   {
                       $mldt = $lstwrkdy;
                   }
                   
                    //Fetching location details from last date of the month.
                    $ftchloc_tp = mysqli_query($con,"SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'");
                   // echo "SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt''$msdt'";
                    $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
                    $ftchlocnmrws = mysqli_num_rows($ftchloc_tp);
                   
                   //Fetching attendance exist or not in stating date.
                   //Getting start date of an employee.
                   $getsdt = mysqli_query($con,"SELECT MIN(pdate) AS sdate FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate BETWEEN '$msdt' AND '$mldt'");
                   $getsdtrs = mysqli_fetch_object($getsdt);
                   if(!empty($getsdtrs->sdate))
                   {
                       $msdt = $getsdtrs->sdate;
                   }
                   /*$joiningdy = $afmstrdata2->addnl_lst_wrking_dt;
                   if($joiningdy > $msdt && $joiningdy < $mldt)
                   {
                       $msdt = $joiningdy;
                   }*/
                   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'");
                   //echo "SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'";
                   
                   //ftchloc_tprs = mysqli_fetch_object($ftchattend_exist);
                   $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                   
                 if($ftchattend_existrws>0)
                 {
                       $l_type = $ftchloc_tprs->loc_type;
                       $l_id = $ftchloc_tprs->loc_id;
                       $year = date('Y', strtotime($msdt)); 
                       $month = date('m',strtotime($msdt));
                       $unique_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;
                    //echo $unique_id;
                       //Checking for attendance processed record.
                        $attdata = checkattendance($con,$unique_id,$mstr_id);
                         if($attdata[0] > 0)
                         {
                           echo '<td>'.$attdata[1].'</td>';
                           echo '<td>'.$attdata[2].'</td>';
                           echo '<td>'.$attdata[3].'</td>';
                           echo '<td>'.$attdata[4].'</td>';
                           echo '<td>'.$attdata[5].'</td>';
                           echo '<td>'.$attdata[6].'</td>';
                           echo '<td>'.$attdata[7].'</td>';
                           echo '<td>'.$attdata[8].'</td>';
                           echo '<td>'.$attdata[9].'</td>';
                           echo '<td>'.$attdata[10].'</td>';
                           echo '<td>'.$attdata[11].'</td>';
                           echo '<td>'.$attdata[12].'</td>';
                           echo '<td>'.$attdata[13].'</td>';
                           echo '<td>'.$attdata[14].'</td>';
                           echo '<td>'.$attdata[15].'</td>';
                           echo '<td>'.$attdata[16].'</td>';
                           echo '<td>'.$attdata[17].'</td>';
                           echo '<td>'.$attdata[18].'</td>';
                           echo '<td>'.$attdata[19].'</td>';
                           echo '<td>'.$attdata[20].'</td>';
                           echo '<td>'.$attdata[21].'</td>';
                           $lcbs = $attdata[18] - $attdata[19];
                           
                           echo '<td>'.$lcbs.'</td>';
                           echo '<td>'.$attdata[22].'</td>';
                         }
                    else{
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
                      
                       echo '<td>0</td>';
                   }
                         }
                     else//For site employee.
                     {
                       
                         echo '<td>0</td>';
                     }
                 
                                    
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
                      
                       echo '<td>0</td>';
                   }
                       }
                     else//For site employee.
                     {
                        
                         echo '<td>0</td>';
                     } 
               
                    
               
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
                      
                       echo '<td>0</td>';
                   }
                       }
                   
                     else//For site employee.
                     {
                       
                         echo '<td>0</td>';
                     }
                     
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
                      
                       echo '<td>0</td>';
                   }
                       }
                  
                     else//For site employee.
                     {
                         
                         echo '<td>0</td>';
                     }
                    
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
                   //-------------------------------------------Total Present.
                  
                   //Total Present as per approval status.
                     $year = date('Y', strtotime($msdt));
                   $ttlprsnt = mysqli_query($con,"SELECT COUNT(*) as ttlpresent FROM hr_attendance_mstr WHERE in_app_status IN ('1','2') AND pdate BETWEEN '$msdt' AND '$mldt' AND DAYNAME(pdate) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated = hr_attendance_mstr.pdate) AND NOT EXISTS(SELECT j.* FROM hr_addional_holidays j, hr_holidays k  WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year' AND j.dated = hr_attendance_mstr.pdate)AND mstr_emp_id = '$mstr_id'");
                   //echo "SELECT COUNT(*) as ttlpresent FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate BETWEEN '$msdt' AND '$mldt' and mstr_emp_id = '$mstr_id'";
                  
                    $ttlprsntrs = mysqli_fetch_array($ttlprsnt);
                   
               $present = $ttlprsntrs['ttlpresent'];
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
                     
                   //-------------------------------------------Total off days.
                  
                  
                   //For office employee.
                   if($l_type == 'office')
                   {
                  
                   $ttlhldy = mysqli_query($con,"SELECT COUNT(*) as holidays FROM hr_common_holidays WHERE dated BETWEEN '$msdt' AND '$mldt'");
                  
                   $ttlhldyrs = mysqli_fetch_array($ttlhldy);
               $ttlholidy = $ttlhldyrs['holidays'];
                   $ttladhldy = mysqli_query($con,"SELECT COUNT(*) as addholiday FROM hr_addional_holidays WHERE dated BETWEEN '$msdt' AND '$mldt'");
                   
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
                  
                   }
                   
                   //For site employee
                   else{
                       $offday = 0;
                        echo '<td>'.$offday.'</td>';
                   }
                     
                     //------------------------------------------OD.
                    
                    
                   
                   //OD For office employee.
                   if($ftchloc_tprs->loc_type == 'office')
                   {
                     
                       echo '<td>'.$od.'</td>';
                   
                    
                   }
                   
                   //OD FOR SITE EMPLOYEE.
                   else{
                       $od=0;
                        echo '<td>'.$od.'</td>';
                   }
                   //------------------------------------------TOTAL FOR REPORT.
                   if($ttlpresent>0){
                       //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                   $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
                  
                       echo '<td>'.$totalrpt.'</td>';
                   }else{
                       $totalrpt=0;
                        echo '<td>0</td>';
                   }
                  
                       
                   //------------------------------------------Full Leave(FL).
                  $ftchfl = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date BETWEEN '$msdt' AND '$mldt' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$msdt' AND '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                   $ftchflrs = mysqli_fetch_object($ftchfl);
                   if($ftchflrs->num>0)
                   {
                       $fl=$ftchflrs->num;
                       echo '<td>'.$fl.'</td>';
                   }
                   else{
                       $fl=0;
                       echo '<td>'.$fl.'</td>';
                   }
                   //------------------------------------------Half Leave(HL).
                   $ftchhl = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date BETWEEN '$msdt' AND '$mldt' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$msdt' AND '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                   $ftchhlrs = mysqli_fetch_object($ftchhl);
                   if($ftchhlrs->num>0)
                   {
                       $hl=$ftchhlrs->num*0.5;
                       echo '<td>'.$hl.'</td>';
                   }
                   else{
                       $hl=0;
                       echo '<td>'.$hl.'</td>';
                   }
                    //------------------------------------------Actual Present.
                   $ap= ($ttlpresent+$offday+$od)-$hl;
                   echo '<td>'.$ap.'</td>';
                   //------------------------------------------Actual Absent(AB).
                   $ab= $totalrpt-$ap;
                   echo '<td>'.$ab.'</td>';
                   //------------------------------------------leave Balance(LB).
                    //Late Come and early go deduction count......
                         if(($latecome[6] - 1) < 0)
                         {
                             $lc = 0;
                         }
                         else{
                             $lc = $latecome[6] - 1;
                         }
               
                         if(($earlygo[6] - 1) < 0)
                         {
                             $rrlygo = 0;
                         }
                         else{
                             $rrlygo = $earlygo[6] - 1;
                         }
                         $ldc =($lc + $rrlygo);
                         if($ldc > 0)
                         {
                             $ld=$ldc * 0.5;
                         }
                         else{
                             $ld=0;
                         }
                         //Fetching ao if present in draft..
                         
                           $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$mstr_id'");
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
               
               
                         $srvc_reg = $ftchloc_tprs->srvc_reg_id;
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
                                   $lvopblf = $lvblncactal + $ao - $ld;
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
                              $lvopblf = $lvblncactal + $ao - $ld;
                                      if($lvopblf < 0)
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
               
                         echo '<td class="lbalancea'.$sl.'">'.$lvbldata[0].'</td>';
                   //------------------------------------------leave Adjustment(LA).
                     echo '<td class="ladjustmentc'.$sl.'">'.$lvadjust.'</td>';
                   //------------------------------------------Additional off(AO).
                   //$ao=0;
                   echo '<td>'.$ao.'</td>';
                  //------------------------------------------Late Come & Early Go Deduction.
                       echo '<td class="ld'.$sl.'">'.$ld.'</td>';
                  //------------------------------------------Leave Closing Balance.
                        $lvcb =$lb-$lvadjust;
                       echo '<td class="lvcb'.$sl.'">'.$lvclbl.'</td>';
                 //------------------------------------------Present Days.
                  $pd=$ap+$la;
                   echo '<td>'.$pd.'</td>';
                 }//Ending of else......
                   //------------------------------------------Details.
                   ?>
            <td>
               <button class="btn btn-warning btn-xs" style="font-weight: bold;"><strong><a onclick="myPopup ('hr_my_attreport_view.php?view_id=<?php echo $mstr_id?>&sdt=<?php echo $msdt?>&edt=<?php echo $mldt?>', 'web', 1050, 550)" style="text-decoration:none; color:white;" class=""><b>Details</b></a>
               </strong></button>
            </td>
            <?php 
               }else{
                   echo '<td colspan="22"><center>No Records Found</center></td>';
               }
                     echo '</tr>';    
               $sl++;
               }
               ?>
      </tbody>
   </table>
</div>
</div>