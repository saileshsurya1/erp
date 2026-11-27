<?php require_once('../config.php'); 
      require_once('attendance_function.php'); ?>
<?php
if (isset($_POST['attendance_report2']))
{

$filename = "daily_attendance_report.csv";

$file = fopen($filename,"w");


    $lineData = array("SL. NO","Employee id","Employee Name","Location","Department","Fstlt","2nd late","3rd late","4TH late","1st early","2nd early","3rd early","4th early","Present","Absent","Off Days","OD","Total","FL","HL","AP","AB","LV Blnc","LA", "AO","LV CB","LD","Present Days");
    fputcsv($file,$lineData);
    

   
          $year = $_POST['year'];
          $month = $_POST['month'];
         $locationid = $_POST['locationid'];
          $loc_type =$_POST['loc_type'];
           
        if($loc_type == 'office')
         {
           $qry = "x.loc_id='$loc_dept_id'";
         }
        else if($loc_type == 'project'){
           $qry = "x.dept='$loc_dept_id'";
         }
        else{
           $qry = '1=1';
         }
    
    //echo $qry;
    //exit();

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
      $ftchttlemp = mysqli_query($con,"SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id, a.lname, b.dept_name FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k, `hr_location` a, `hr_department` b WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.loc_id=a.id AND x.dept=b.id AND ($qry) AND x.loc_type='$loc_type' AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id , a.lname, b.dept_name FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k, `hr_location` a, `hr_department` b WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.loc_id=a.id AND x.dept=b.id AND ($qry) AND x.loc_type='$loc_type' AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND k.status='0'");
      //echo "SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, mstr_emp k WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND x.pdate='$mldtin' AND k.status='1' UNION SELECT x.mstr_emp_id, x.srvc_reg_id, k.fullname,y.employee_id FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND x.loc_id='$locationid' AND x.loc_type='$loc_type' AND y.addnl_lst_wrking_dt BETWEEN '$msdtin' AND '$mldtin' AND k.status='0'";
      //echo "SELECT DISTINCT x.mstr_emp_id,k.fullname FROM hr_attendance_mstr x, hr_employee_service_register y, hr_location z, mstr_emp k WHERE x.srvc_reg_id=y.id AND y.id AND y.location_id=z.id AND x.mstr_emp_id=k.id AND y.location_id='$locationid' AND z.loc_type='$loc_type' AND x.pdate BETWEEN '$msdt' AND '$mldt'";
      $ftchttlemprw = mysqli_num_rows($ftchttlemp);//total no of employees
      //$ftchttlemprs = mysqli_fetch_assoc($ftchttlemp);
   //echo $ftchttlemprw;
    
          $sl =1;//count for each row
        
      
          $len = count($ftchttlemprw);
          foreach ($ftchttlemp as $prsn) {
             
              //SERIAL NO.
            $slno = $sl;
              
    
              //Employee Id.
           $emp_id = $prsn["mstr_emp_id"];
              
              //Employee Name
            $emp_name = $prsn["fullname"];
            $lname = $prsn["lname"];
            $dept_name = $prsn["dept_name"];
             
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
                  
                  
                  
                  
                   $fstlt = $fstlentry;
                  
              }
              else{
                 $fstlt =0;
                 
              }
                    }
                else//For site employee.
                {
                    $fstlt=0;
                   
                }
              /*echo '<input type="hidden" name="fstlentry['.$prsn["mstr_emp_id"].']" value="'.$fstlentry.'">';
               
                echo '<input type="hidden" name="emp_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["employee_id"].'">';
                
                echo '<input type="hidden"  name="mstr_emp_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["mstr_emp_id"].'">';
                echo '<input type="hidden" name="srvc_reg_id['.$prsn["mstr_emp_id"].']" value="'.$prsn["srvc_reg_id"].'">';
                echo '<input type="hidden" name="emp_name['.$prsn["mstr_emp_id"].']" value="'.$prsn["fullname"].'">';
                echo '<input type="hidden" name="l_id" value="'.$locationid.'">';
                echo '<input type="hidden" name="l_type" value="'.$loc_type.'">';
                echo '<input type="hidden" name="year" value="'.$year.'">';*/
               
                 $mnth = date('m' ,strtotime($msdt));
               // echo '<input type="hidden" name="month" value="'.$mnth.'">';
               
                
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
                  
                  
                  
                  
                  $sndlt = $scndlentry;
              }
              else{
                  $sndlt = 0;
                  //echo '<td>0</td>';
              }
                  }
                else//For site employee.
                {
                    $sndlt = 0;
                    //echo '<td>0</td>';
                } 
              //echo '<input type="hidden" name="scndlentry['.$prsn["mstr_emp_id"].']" value="'.$scndlentry.'">';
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
                  
                  
                  
                  
                  $trdlt = $trdlentry;
              }
              else{
                  $trdlt = 0;
                  //echo '<td>0</td>';
              }
                  }
               else//For site employee.
                {
                    $trdlt = 0;
                   // echo '<td>0</td>';
                }
              //-------------------------------------------Late 4th attempt.
              if($l_type=='office')
                  {
              $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR ((x.in_app_status='2' OR x.in_app_status='3') AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')");
                      
              //$ttllvqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              //$ttlodqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate BETWEEN '$msdt' AND '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
                 
                 
                 
             
              $ttlqry4rs = mysqli_num_rows($ttlqry4);
              
			   
              if($ttlqry4rs > 0)
              {
                  $fthlt = $ttlqry4rs;
                 
              }
              else{
                  $fthlt = 0;
                 
              }
                  }
                 else//For site employee.
                {
                     $fthlt = 0;
                    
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
                  $fsterly = $fsteleave;
              }
              else{
                  $fsteleave = 0;
                  $fsterly = $fsteleave;
              }
                  }
                else//For site employee.
                {
                     $fsteleave = 0;
                  $fsterly = $fsteleave;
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
                  $snderly = $scndeleave;
              }
              else{
                  $scndeleave = 0;
                  $snderly = $scndeleave;
              }
              }
                else//For site employee.
                {
                    $scndeleave = 0;
                    $snderly = $scndeleave;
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
                  $trderly = $trdeleave;
              }
              else{
                  $trdeleave = 0;
                  $trderly=$trdeleave;
              }
                  }
                else//For site employee.
                {
                   $trdeleave = 0;
                  $trderly = $trdeleave;
                }
                
                
                //-------------------------------------------Early 4th attempt.
             
              if($l_type=='office')
                  {
                  
                  
                  
               $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','2','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate Between '$msdt' AND '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$l_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                  
                  
             
             $ttlerly4rs = mysqli_num_rows($ttlfrtherly);   
              
              
              if($ttlerly4rs > 0 && $l_type == 'office')
              {
                  $ftherly = $ttlerly4rs;
                 
              }
              else{
                  $ftherly =0;
                  
              }
                  }
                else//For site employee.
                {
                   $ftherly =0;
                 
                }
                
//---------------------------------------------Calling Attendance Calculations Functions 
                 $present = attendanceComponents($con,$msdt,$mldt,$mstr_id,$year);
                
//---------------------------------------------Total Present as per approval status.
             
                 $ttlprsnt = $present[0];
                //-------------------------------------------Total Absent as per status.
                 
                 $ttlabsnt = $present[1];
                
                //-------------------------------------------Total off days.
                 $offdy = $present[2];
             
                //------------------------------------------OD.
               
                  $tod = $present[3];
                
                //------------------------------------------TOTAL FOR REPORT.
             if($l_type == 'office'){
                  if($offdy>0 && ($ttlprsnt>0 || $present[4] == $tod || ($present[4] != $tod && $tod > 20))){
                  //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                  $trprt=$ttlprsnt+$ttlabsnt+$offdy+$tod;
             
                  }
                  else{
                  $trprt=0;
                  
                   }
             }else{
                  $trprt=$ttlprsnt+$ttlabsnt+$offdy+$tod;
             
             }
                
//------------------------------------------Full Leave(FL).
              
               
               $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt);
              if($ftchflrw > 0)
              {
                  
                  $fl = ($ftchflrw * 1);
                  $tfl = $fl;
              }
              else{
                  $fl=0;
                  $tfl = $fl;
              }
                
                
//------------------------------------------Half Leave(HL).
              
              $ftchhlrs = TotalHalfLeave($con,$mstr_id,$msdt,$mldt);
              
             if($ftchhlrs > 0)
              {
                 
                  $hl = ($ftchhlrs * 0.5);
                  $thl = $hl;
              }
              else{
                  $hl=0;
                  $thl = $hl;
              }
//------------------------------------------Actual Present.
              $tap= $ttlprsnt+$offdy+$tod-$thl;
              
                
 //------------------------------------------Actual Absent(AB).
              $tab= $trprt-$tap;
             
                 //echo '<input type="hidden" name="ab['.$prsn["mstr_emp_id"].']" value="'.$ab.'">';
//------------------------------------------leave Balance(LB).
               //------------------------------------------leave Balance(LB).
                if(($ttlqry4rs - 1) < 0)
                {
                    $lc = 0;
                }
                else{
                    $lc = $ttlqry4rs - 1;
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
                  $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$uniqueid' AND `emp_id`='$mstr_id'");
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
                
                
                //Condition for leave start date.....
                if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
                {
                          $lvopblf = $lvbldata[0] + $ao;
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
                     $lvopblf = $lvbldata[0] + $ao;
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
               
                $tlb = $lb;
               
              //------------------------------------------Leave adjustment Calculation......
             
                $tla = $lvadjust;
               
              //------------------------------------------Additional off(AO).
             
                $tao = $ao;
              
                //------------------------------------------Leave Closing Balance.
               $tlvcb =$tlb-$tla;
               
             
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
                $pd = $tap + $lvadjust - $ld;
                $tpd = $pd;
             
              //------------------------------------------Details.
                
                }//main if close.
            else{
                $def = 'No Records Found';
            }
                 // echo '</tr>'; 
           
   $sl++;
$lineData = array($slno,$emp_id,$emp_name,$lname,$dept_name,$fstlt,$sndlt,$trdlt,$fthlt,$fsterly,$snderly,$trderly,$ftherly,$ttlprsnt,$ttlabsnt,$offdy,$tod,$trprt,$tfl,$thl,$tap,$tab,$tlb,$tla,$tao,$tlvcb, $ld,$tpd);
fputcsv($file,$lineData);
    }

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 
?>