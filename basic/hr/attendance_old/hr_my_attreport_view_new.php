<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
   require_once('attendance_function_new.php');
  
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Monthly Attendance Report: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <style>
         td { height:55px;}
      </style>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php //require_once('../../header.php'); // include Header Portion ?>
            <?php //require_once('../../menu.php'); // include Menu Portion ?>         
           
            <h3 class="text-center fw-bolder" style="color:#fff;">ERP [Suryam]</h3>
         </nav>
         <div id="page-wrapper" style="margin: 0 auto;">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <?php 
                        $sdt=$_GET['sdt'];
                        $mnthno = date('m',strtotime($sdt));
                        $val3 = DateTime::createFromFormat('!m', $mnthno);
                        $monthfname = $val3->format('F');
                        ?>

                     <h4 class="p-3">Monthly Attendance Report For (<?php  echo $monthfname; ?>)</h4>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-info">
                        <div class="clearfix panel-heading">
                           <?php    
                              $id=$_GET['view_id'];
                              $sdt=$_GET['sdt'];
                              $edt=$_GET['edt'];
                              // First day of the month.
                              //$monthsday= date('Y-m-01', strtotime($month));
                              
                              // Last day of the month.
                              //$montheday= date('Y-m-t', strtotime($month));
                              $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate BETWEEN '$sdt' AND '$edt' AND status='1' GROUP BY pdate");
                              $ftchrw=mysqli_num_rows($ftch);
                            //   echo 'ftchrw :- '.$ftchrw;
                              //$ftchrs=mysqli_fetch_assoc($ftch);
                              
                              $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$id'");
                              $res = mysqli_fetch_object($empdtl);
                              $m_ref = $res->mstr_ref_id;
                              if($m_ref == 0){
                               $ftchempdtl = mysqli_query($con,"SELECT x.fullname,y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.id=y.emp_name AND x.id='$id'");
                               } else {
                                $ftchempdtl = mysqli_query($con,"SELECT x.fullname, y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref'");
                                }
                               $fetchnamers=mysqli_fetch_object($ftchempdtl);
                              ?>
                           <div class="form-row">
                              <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                                 <p><span><b>Name:</b></span><span><?php echo $fetchnamers->fullname; ?></span>&nbsp;&nbsp;<span><b>Emp.Id:</b></span><span><?php echo $fetchnamers->employee_id; ?></span></p>

                                  <form method="post" class="form-inline" action="download_monthly_attreport_new.php"> 
                                    <input type="hidden" name="emp_id" value="<?php echo $id; ?>">
                                    <input type="hidden" name="sdate" value="<?php echo $sdt; ?>">
                                    <input type="hidden" name="edate" value="<?php echo $edt; ?>">
                                    <input type="submit" name="attendance_rptpdf" value="Download As PDF" class="btn btn-warning btn-xs"> 
                                    <span>
                                       <input type="hidden" name="emp_id" value="<?php echo $id; ?>">
                                       <input type="hidden" name="sdate" value="<?php echo $sdt; ?>">
                                       <input type="hidden" name="edate" value="<?php echo $edt; ?>">
                                       <input type="submit" name="attendance_rptcsv" value="Download As CSV" class="btn btn-warning btn-xs">
                                    </span>
                                 </form>
                               
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <p>
                                    <span style="background-color:orange;"><b>OD:-</b></span>&nbsp;<b><span id="department">Out Station Duty.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:red;"><b>FL:-</b></span>&nbsp;<b><span id="department">Full Leave.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:red;"><b>FHL:-</b></span>&nbsp;<b><span id="department">1st Half Leave.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:red;"><b>SHL:-</b></span>&nbsp;<b><span id="department">2nd Half Leave.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:green;"><b>P:-</b></span>&nbsp;<b><span id="department">Present.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:red;"><b>A:-</b></span>&nbsp;<b><span id="department">Absent.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:pink;"><b>H:-</b></span>&nbsp;<b><span id="department">Holiday.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:white;"><b>AH:-</b></span>&nbsp;<b><span id="department">Additional Holiday.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:pink;"><b>S:-</b></span>&nbsp;<b><span id="department">Sunday.</span></b>&nbsp;&nbsp;
                                    <span style="background-color:pink;"><b>HD:-</b></span>&nbsp;<b><span id="department">Half Day.</span></b>&nbsp;&nbsp;
                                 </p>
                              </div>
                           </div>

                        </div>
                        <div class="panel-body">
                           <div class="table-responsive">
                              <table>
                                 <?php
                                    $lcdcnt = 0;
                                    $egdcnt = 0;
                                    $i=0;
                                    $days=1;
                                    $oLIR='0';
                                    $oLIR_a='0';
                                    while($row=mysqli_fetch_array($ftch))// Here this loop is used to iterate All dates in a month.
                                    { $newDate = $row['pdate']; 
                                      $emp_id = $row['mstr_emp_id']; 
                                      $srvc_id = $row['srvc_reg_id']; 
                                      $loc_id = $row['loc_id'];
                                      $loc_type = $row['loc_type']; 
                                      $j=$i;// Here this $j is used for analyze tr and td.
                                      //echo $j;
                                      if($j==0)
                                      {
                                       echo"<tr>";
                                      }
                                    ?>
                                 <td>
                                     
                                    <table class="table table_striped table-bordered">
                                       <!--This table is used for creating table head-->
                                       <thead>
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                 echo '<th class="bg-info border-0"></th>';
                                                 } 
                                                ?>
                                             <th scope="col" id="dateheader" class="bg-info border-0"> <?php echo $newDate; ?></th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <!--TR FOR IN TIME-->
                                          <tr style="background:#eeebeb;">
                                             <?php if($j==0)
                                                {
                                                echo '<td style="background:#eeebeb; font-weight: 700;">In Time</td>';
                                                } ?>
                                             <td><?php 

// ******************* New Code (SANJAY 29-07-2024)
if($newDate >= '2024-08-01'){
   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_in_time,m_in_time,od_in_time,od_in_type FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
   $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
   $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
   $p_in_times = $ftchattend_vls->p_in_time;
   $m_in_times = $ftchattend_vls->m_in_time;
   $od_in_times = $ftchattend_vls->od_in_time;
   $inTms = explode(' ', $od_in_times);
   $od_in_times = $inTms[1];
   $in_app_statuss = $ftchattend_vls->in_app_status;
   if($ftchattend_existrws>0)
   {
      $l_type = $ftchattend_vls->loc_type;
      $l_ids = $ftchattend_vls->loc_id;
      $years = date('Y', strtotime($newDate)); 
      $months = date('m',strtotime($newDate));
      $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
      // echo 'unique_ids :- '.$unique_ids.'---'.$id;
      //Checking for attendance processed record.
      
      $attdata = checkattendance($con,$unique_ids,$id);
      //  echo '<pre>';
      //  print_r($attdata);
      if($attdata[0] > 0)
      {
         $inTimeQry_a = "SELECT att_in_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
         $inTimeQry = mysqli_query($con, $inTimeQry_a);
         echo $att_in_time = $inTimeQry->att_in_time;
      }else{
         if($p_in_times!='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
            $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
         }
         if($p_in_times!='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = $p_in_times;
         }
         if($p_in_times!='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = MIN($p_in_times, $m_in_times);
         }
         if($p_in_times!='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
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
         // will add corrent month time...
         echo $inTimes;
      }
   }
}else{



// ******************* New Code (SANJAY 29-07-2024)

                                                if($loc_type == 'office')
                                                {
                                                $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1");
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
                                 
                                 // New Added
                                 else if($row['od_in_time'] != '0000-00-00 00:00:00')
                                 {
                                    $ptm=$row['od_in_time'];
                                    $join=date('H:i:s',strtotime($ptm));
                                    echo $join;
                                 }
                                 // New Added

                                                     else if($row['f_in_time'] == '0000-00-00 00:00:00' && $row['p_in_time'] == '00:00:00' && $row['m_in_time'] == '00:00:00')
                                                             {
                                   $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$newDate' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' 
                                   AND DAYNAME(`intime`) not in ('Sunday') 
                                   AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
                                   AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year')");
                                  
                                  $onodexist2 = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime)='$newDate' AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$emp_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')");
                               
                               
                                   $onodexistrw = mysqli_num_rows($onodexist);
                                   $onodexist2rw = mysqli_num_rows($onodexist2);
                                   if($onodexistrw > 0 || $onodexist2rw >0)
                                   {
                                       $oin=$mstrin2;
                                       echo $oin;
                                   }
                                   else{ $oin='00:00:00';
                                         echo $oin; }
                                 }

                                 



                                                     else{
                                                              $oin='00:00:00';
                                                              echo $oin;
                                                            }
                                                }
                                                else
                                                {
                                                    $oin='00:00:00';
                                                    echo $oin;
                                                }
}
                                                ?>
                                             </td>
                                          </tr>

                                          
                     <!-- biometric, manual & OD in-time rows added start -->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">Biometric<br/> In-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                if($newDate >= '2024-08-01'){
                                                   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_in_time,m_in_time,od_in_time FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
                                                   $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                                                   $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                                                   $p_in_times = $ftchattend_vls->p_in_time;
                                                   $m_in_times = $ftchattend_vls->m_in_time;
                                                   $od_in_times = $ftchattend_vls->od_in_time;
                                                   $inTms = explode(' ', $od_in_times);
                                                   $od_in_times = $inTms[1];
                                                }else{
                                                   $p_in_times = "00:00:00";
                                                   $m_in_times = "00:00:00";
                                                   $od_in_times = "00:00:00";
                                                }
                                                echo $p_in_times;
                                             ?>
                                             </td>
                                          </tr>
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">Manual<br/> In-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                echo $m_in_times;
                                             ?>
                                             </td>
                                          </tr>
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">OD<br/> In-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                echo $od_in_times;
                                             ?>
                                             </td>
                                          </tr>
                        <!-- biometric, manual & OD in-time rows added end -->
                                          <!--TR FOR OUT TIME-->
                                          <tr style="background:#eeebeb;">
                                             <?php if($j==0)
                                                {
                                                echo '<td style="background:#eeebeb; font-weight: 700;">Out Time</td>';
                                                } ?>
                                             <td><?php 

// ******************* New Code (SANJAY 29-07-2024)
if($newDate >= '2024-08-01'){
   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_out_time,m_out_time,od_out_time,od_out_type FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
   $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
   $p_out_times = $ftchattend_vls->p_out_time;
   $m_out_times = $ftchattend_vls->m_out_time;
   $mOutTms = explode(' ', $m_out_times);
   $m_out_times = $mOutTms[1];
   $od_out_times = $ftchattend_vls->od_out_time;
   $outTms = explode(' ', $od_out_times);
   $od_out_times = $outTms[1];
   $out_app_statuss = $ftchattend_vls->out_app_status;

    // echo ''.$p_out_times.'---'.$m_out_times.'---'.$m_out_times.'---'.$od_out_times.'---'.$out_app_statuss.'---'.$newDate;

   $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
   if($ftchattend_existrws>0)
   {
      $l_type = $ftchattend_vls->loc_type;
      $l_ids = $ftchattend_vls->loc_id;
      $years = date('Y', strtotime($newDate)); 
      $months = date('m',strtotime($newDate));
      $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
      // echo 'unique_ids :- '.$unique_ids.'---'.$id;
      //Checking for attendance processed record.
      $attdata = checkattendance($con,$unique_ids,$id);
      //  echo '<pre>';
      //  print_r($attdata);
      if($attdata[0] > 0)
      {
         $inTimeQry_a = "SELECT att_out_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
         $inTimeQry = mysqli_query($con, $inTimeQry_a);
         echo $att_out_time = $inTimeQry->att_out_time;
      }else{
         if($p_out_times!='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
            $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
         }
         if($p_out_times!='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
               $outTimes = $p_out_times;
         }
         if($p_out_times!='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
               $outTimes = MAX($p_out_times, $m_out_times);
         }
         if($p_out_times!='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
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
         echo $outTimes;
      }
   }
}else{  
                                                if($loc_type == 'office')
                                                  {
                                                      $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id' ORDER BY id DESC LIMIT 1");
                                                      $ftchotmrs = mysqli_fetch_object($ftchotm);
                                                      $mstrout=$ftchotmrs->out_time;
                                                      $mstrout2 =date('H:i:s',strtotime($mstrout));
                                                  if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
                                                     {
                                                   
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

                                 
                                                    else{
                                                        $oout='00:00:00';
                                                       echo $oout;
                                                      }
                                                
                                                }
                                                
                                 // New Added
                                 else if($row['od_out_time'] != '0000-00-00 00:00:00')
                                 {
                                    $ptm=$row['od_out_time'];
                                    $join=date('H:i:s',strtotime($ptm));
                                    echo $join;
                                 }
                                 // New Added

                                                  else
                                                     {
                                                   
                                                      if($row['f_out_time'] == '0000-00-00 00:00:00' && $row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                                                        {
                                   $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$newDate' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' 
                                   AND DAYNAME(`intime`) not in ('Sunday') 
                                   AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
                                   AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year')");
                               
                                   $onodexistrw = mysqli_num_rows($onodexist);
                                    if($onodexistrw > 0)
                                    {
                                       $oout=$mstrout2;
                                       echo $oout;
                                    }
                                    else{ $oout='00:00:00';
                                       echo $oout;
                                    }
                                 }
                                                      else{
                           $oout='00:00:00';
                           echo $oout;
                       }
                     
                                                   }
                                                }
                                                else
                                                  {
                                                  echo '00:00:00';   
                                                }
}
                                                ?>
                                             </td>
                                          </tr>

                        <!-- biometric, manual & OD in-time rows added start -->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">Biometric<br/> Out-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                if($newDate >= '2024-08-01'){
                                                   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_out_time,m_out_time,od_out_time FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
                                                   $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                                                   $p_out_times = $ftchattend_vls->p_out_time;
                                                   $m_out_times = $ftchattend_vls->m_out_time;
                                                   $mOutTms = explode(' ', $m_out_times);
                                                   $m_out_times = $mOutTms[1];
                                                   $od_out_times = $ftchattend_vls->od_out_time;
                                                   $outTms = explode(' ', $od_out_times);
                                                   $od_out_times = $outTms[1];
                                                }else{
                                                   $p_out_times = "00:00:00";
                                                   $m_out_times = "00:00:00";
                                                   $od_out_times = "00:00:00";
                                                }
                                                echo $p_out_times;
                                             ?>
                                             </td>
                                          </tr>
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">Manual<br/> Out-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                echo $m_out_times;
                                             ?>
                                             </td>
                                          </tr>
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                   echo '<td class="bg-info">OD<br/> Out-Time</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php
                                                echo $od_out_times;
                                             ?>
                                             </td>
                                          </tr>
                        <!-- biometric, manual & OD in-time rows added end -->
                                          <!--TR FOR LATE BY-->
                                          <tr style="background:#fffdce;">
                                             <?php if($j==0)
                                                {
                                                echo '<td style="background:#fffdce; font-weight: 700;">Late By</td>';
                                                } ?>
                                             <td><?php 
                                                if($loc_type == 'office')
                                                 {
                                                   echo $row['latecome'];
                                                 }
                                                else
                                                 {
                                                    echo '00:00:00';
                                                 }
                                                ?>
                                             </td>
                                          </tr>
                                          <!--TR FOR EARLY BY-->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                echo '<td class="bg-info">Early By</td>';
                                                } ?>
                                             <td><?php 
                                                if($loc_type == 'office')
                                                {
                                                  echo $row['earlyleave'];
                                                }
                                                else{
                                                    echo '00:00:00';
                                                }
                                                ?>
                                             </td>
                                          </tr>
                                          <!--TR FOR DURATION-->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                echo '<td class="bg-info">Duration</td>';
                                                } ?>
                                             <td><?php  
                                                if($loc_type == 'office')
                                                {
                                                   if($row['duration'] == '')
                                                    {
                                                      echo '0Hrs 0Min';
                                                    }else{
                                                      echo $row['duration'];
                                                    }
                                                }
                                                else
                                                {
                                                   echo '0Hrs 0Min';
                                                }
                                                ?>
                                             </td>
                                          </tr>

                                          <!--TR FOR DURATION WITH  OD-->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                echo '<td class="bg-info">With OD Duration</td>';
                                                } ?>
                                             <td><?php  
                                                if($loc_type == 'office')
                                                {
                                                   if($row['duration'] == '')
                                                    {
                                                     echo '0Hrs 0Min';
                                                    }else{   
                                                      if($newDate >= '2024-08-01'){
                                                         //Fetching OD in time...
                                                         $odin = mysqli_query($con,"SELECT TIME(od_in_time) AS od_in_time from hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND od_in_type='Onduty' AND TIME(od_in_time)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(od_in_time)='$newDate'");
                                                         //echo "SELECT TIME(intime) from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(intime)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(intinme)='$newDate'";
                                                         $odinrw = mysqli_num_rows($odin);
                                                         $odinrs = mysqli_fetch_object($odin);
                                                         $odout = mysqli_query($con,"SELECT TIME(od_out_time) AS od_out_time from hr_attendance_mstr WHERE p_name='$emp_id' AND od_out_type='Onduty' AND TIME(od_out_time) > (SELECT STR_TO_DATE(out_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(od_out_time)='$newDate'");
                                                         $odoutrw = mysqli_num_rows($odout);
                                                         $odoutrs = mysqli_fetch_object($odout);
                                                      }else{
                                                         //Fetching OD in time...
                                                         $odin = mysqli_query($con,"SELECT TIME(intime) AS intime from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(intime)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(intime)='$newDate'");
                                                         //echo "SELECT TIME(intime) from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(intime)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(intinme)='$newDate'";
                                                         $odinrw = mysqli_num_rows($odin);
                                                         $odinrs = mysqli_fetch_object($odin);
                                                         $odout = mysqli_query($con,"SELECT TIME(outtime) AS outtime from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(outtime) > (SELECT STR_TO_DATE(out_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(outtime)='$newDate'");
                                                         $odoutrw = mysqli_num_rows($odout);
                                                         $odoutrs = mysqli_fetch_object($odout);
                                                      }
                                                    //IN TIME
                                                    if($odinrw>0)
                                                     {
                                                      //echo 'hi';
                                                      $in = $odinrs->od_in_time;
                                                     }
                                                   else{
                                                      $in = $oin;
                                                      }
                                                   //OUT TIME
                                                   if($odoutrw>0)
                                                    {
                                                      $out = $odoutrs->od_out_time;
                                                    }
                                                   else{
                                                      $out = $oout;
                                                    }
                                                  //Duration Calculation..
                                                  if($odinrw>0 || $odoutrw>0)
                                                   {
                                                     $outtmr = new DateTime($in);
                                                     $intmr = new DateTime($out);
                                                     $duration = $intmr ->diff($outtmr);
                                                     $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
                                                     echo $durationr;
                                                   }
                                                  else
                                                   {
                                                    echo ' 0Hrs 0Min';
                                                   }
                                                
                                                } 
                                                }
                                                else{
                                                    echo '0Hrs 0Min';
                                                }
                                                
                                                ?>
                                             </td>
                                          </tr>
                                          <!--TR FOR LEAVE-->

                                          
                                          <!-- TR FOR DURATION WITH Over Time (OT) -->
                                          <tr>
                                             <?php
                                                if($j==0)
                                                {
                                                   echo '<td class="bg-info">OverTime</td>';
                                                }
                                             ?>
                                             <td>
                                             <?php // Sanjay 18-07-2024
                                                if($newDate < '2024-08-01'){
                                                   echo '0';
                                                }else{
                                                   $dateWithEmpID = "SELECT over_time as otVls FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id' ";

                                                   // type = manufacture, and not in Holiday
                                                   $notHoliday = " AND loc_type = 'fact'
                                                   AND DAYNAME(pdate) not in ('Sunday')
                                                   AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
                                                   AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')";

                                                   // No Leave
                                                   $noLeave = "  AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))";

                                                   // OT
                                                   $ot_qry = mysqli_query($con, "$dateWithEmpID AND over_time!='' $notHoliday $noLeave");
                                                   $otRows = mysqli_fetch_object($ot_qry);
                                                   $otData = $otRows->otVls;
                                                   if($otData==''){
                                                      $otData='0';
                                                   }
                                                   echo '<b>'.$otData.'</b>';
                                                }
                                             ?>
                                             </td>
                                          </tr>
                                          <!-- / TR FOR DURATION WITH Over Time (OT) -->

                                          <!--<tr>
                                             <?php /*if($j==0)
                                                {
                                                echo '<td style="background-color:gray;">Leave</td>';
                                                }*/ ?>
                                             <td><?php //echo 'Leave'; ?></td>
                                             </tr>-->
                                          <!--TR FOR OD LEAVE-->
                                          <!--<tr>
                                             <?php /*if($j==0)
                                                {
                                                echo '<td style="background-color:gray;">OD Leave</td>';
                                                }*/ ?>
                                             <td><?php //echo 'OD Leave'; ?></td>
                                             </tr>-->
                                          <!--TR FOR DAY STATUS-->
                                          <tr>
                                             <?php if($j==0)
                                                {
                                                echo '<td class="bg-info">STATUS</td>';
                                                } ?>
                                             <td>  <?php
                                             
            // New Modification
               // Attendance processed data
               // echo "SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'";
               if($newDate >= '2024-08-01'){
                  $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
               
                  $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                  if($ftchattend_existrws>0)
                  {
                     $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                     $l_type = $ftchattend_vls->loc_type;
                     $l_ids = $ftchattend_vls->loc_id;
                     $years = date('Y', strtotime($newDate)); 
                     $months = date('m',strtotime($newDate));
                     $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
                     // echo 'unique_ids :- '.$unique_ids.'---'.$id;
                     //Checking for attendance processed record.
                     $attdata = checkattendance($con,$unique_ids,$id);
                     //  echo '<pre>';
                     //  print_r($attdata);
                     if($attdata[0] > 0)
                     {
                        $qrystmnt = mysqli_query($con,"SELECT att_status FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate' AND unique_id='$unique_ids'");
                        $qrystmnt_vls = mysqli_fetch_object($qrystmnt);
                        $attStatus = $qrystmnt_vls->att_status;
                        if($attStatus=='P' || $attStatus=='P.'){
                           $stsClr = "green";
                        }
                        if($attStatus=='A' || $attStatus=='A.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='SHL' || $attStatus=='SHL.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='H' || $attStatus=='H.'){
                           $stsClr = "pink";
                        }
                        if($attStatus=='FL' || $attStatus=='FL.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='FHL,SHA' || $attStatus=='FHL,SHA.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='P. FHL' || $attStatus=='P. FHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">FHL.</b>';
                        }
                        if($attStatus=='SHL,FHA' || $attStatus=='SHL,FHA.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='FHA,SHL' || $attStatus=='FHA,SHL.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='P,SHL' || $attStatus=='P,SHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                        }
                        if($attStatus=='P. SHL' || $attStatus=='P. SHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                        }
                        if($attStatus=='S' || $attStatus=='S.'){
                           $stsClr = "Fuchsia";
                        }
                        if($attStatus=='OFF OD' || $attStatus=='OFF OD.' || $attStatus=='ON OD.' || $attStatus=='OSD.'){
                           $stsClr = "orange";
                        }
                        echo '<span style="color:'.$stsClr.'"><b>'.$attStatus.'</b></span>';
                     }else{
                        include('new_attendance_status.php');
                     }
                  }
               }else{
                  // ************************* old attendance status start
                  if(isset($loc_type) && ($loc_type == 'office' || $loc_type == 'fact'))
                  {
                   $year = date('Y',strtotime($newDate));
                   //Checking wheather the day is holiday or not.
                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                   //if($ftchhldyrs>0){echo $holiday = 'H'; }
                   //Checking wheather the day is sunday or not.
                    $ConverDateTomatch = checkSunday($newDate);
                   //Checking wheather the day is Additional holiday or not.
                   $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                   //Checking wheather the day is absent or present.
                   //Checking wheather full leave exist or not
                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                    //Checking On Duty OD..
                     $chkondutyod = mysqli_query($con,"SELECT COUNT(id) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND od_status='Approved' AND outtime_status='Approved' ");
                     $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                     $pod = $chkondutyodrs->pod;
                     //Checking wheather 1st half leave exist or not
                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(y.id) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                     $fhl = $ftch1sthlrw->fsthlf;
                     //Checking wheather 2nd half leave exist or not
                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(y.id) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                     $shl = $ftch2ndhlrw->scndhlf;
                     $oddtl = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` = '$newDate' AND `in_status`='0' AND `out_status`='0'
                           AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`)= '$newDate' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$emp_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ))
                           AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$emp_id' AND  y.dated = hr_attendance_mstr.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");  
                           $oddtlrw = mysqli_num_rows($oddtl);
                           
                    $oddtl2 = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$newDate' AND `in_status`='0' AND `out_status`='0' AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`)='$newDate' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$emp_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 )) AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$emp_id' AND y.dated = hr_attendance_mstr.pdate AND (y.first_half='1st_half' OR y.first_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");
                           $oddtl2rw = mysqli_num_rows($oddtl2);
                    $halfdydctnoutrw = 0;
                    $ttlhlfabsntpinrw = 0;
                    $halfdydctninrw = 0;
                    $onoddductrw = 0;
                    if($row['in_app_status'] == '0'){
                      //Checking On Duty OD..
                       $chkondutyod = mysqli_query($con,"SELECT COUNT(id) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND ofc_intime='Before' AND ofc_outtime='After' AND od_status='Approved' AND outtime_status='Approved'");
                       $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                       $pod = $chkondutyodrs->pod;
                        if($newDate >='2024-08-01'){
                            $od = ODPresentorNot($con,$newDate,$emp_id);
                        }else{
                            $od = ODPresentorNot_original($con,$newDate,$emp_id);
                        }
                        
                      }
                    else if($row['in_app_status'] == '0' || $row['in_app_status'] == '2' || $row['in_app_status'] == '4' || $row['in_app_status'] == '5'){
                       //Checking wheather Out Station Duty exist or not
                     
                    //   $od = ODPresentorNot($con,$newDate,$emp_id);
                       if($newDate >='2024-08-01'){
                            $od = ODPresentorNot($con,$newDate,$emp_id);
                        }else{
                            $od = ODPresentorNot_original($con,$newDate,$emp_id);
                        }
                       }
                    else{ 
                     // Second deduction for punch out missing
                     $ftchouttime = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                AND (x.out_app_status='0' || x.out_app_status='2' || x.out_app_status='4' || x.out_app_status='5') AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
                AND NOT EXISTS(SELECT k.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0' AND k.fullday='fullday') AND DAYNAME(x.pdate) not in ('Sunday') 
                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$loc_id' AND n.year='$year' AND m.dated = x.pdate)
                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01') GROUP BY x.`pdate`");
                     $ftchouttimerw = mysqli_num_rows($ftchouttime);
                     $outnull = $ftchouttimerw;
                
                     // First deduction for befor lunch time punch out
                     $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
                AND DAYNAME(pdate) not in ('Sunday') 
                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                     
                     $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
                
                //Total halfday deduction as per punch in after break time but not taken any first half leave
                $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                AND x.out_app_status IN ('1','3') 
                AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.second_half='0.5'))
                AND DAYNAME(pdate) NOT IN ('Sunday') 
                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved') AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
                     $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);

                      //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
        if($newDate < '2024-08-01'){
                $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') 
                AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')
                AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
        }else{
            $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') 
                AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(ADDTIME(SEC_TO_TIME(y.late_cm4*60), '00:05:00'), '%H:%i:%s') AS fl 
FROM hr_late y 
WHERE y.office='$loc_id' AND y.dated < x.pdate 
ORDER BY y.dated DESC 
LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(ADDTIME(SEC_TO_TIME(y.late_cm4*60), '00:05:00'), '%H:%i:%s') AS fl 
FROM hr_late y 
WHERE y.office='$l_id' AND y.dated < x.pdate 
ORDER BY y.dated DESC 
LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')
                AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
        }
                     $halfdydctninrw = mysqli_num_rows($halfdydctnin);
                
                if($newDate >'2023-02-28'){
                //Due to changes in query result may vary, thats why here two types of queries are used with date condition .  
                //Half day deduction for out time between 1.30 pm to early 45 minutes..
                $halfdydctnout1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                AND x.out_app_status IN ('1','3') 
                AND (
                (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
                ) 
                OR 
                (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
                )
                ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
                AND DAYNAME(pdate) NOT IN ('Sunday') 
                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='Before' OR p.ofc_intime='After') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
                AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
                   $halfdydctnoutrw = mysqli_num_rows($halfdydctnout1);
                }else{
                $halfdydctnout1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                AND (
                (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
                ) 
                OR 
                (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
                )
                ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
                AND DAYNAME(pdate) NOT IN ('Sunday') 
                AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='Before' OR p.ofc_intime='After') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved') AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01') GROUP BY x.pdate ");
                
                 $halfdydctnoutrw = mysqli_num_rows($halfdydctnout1);

                }
                    
                     }
                      $onoddduct = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_attendance_mstr q, hr_outstation_duty p WHERE q.mstr_emp_id=p.p_name AND q.pdate=DATE(p.intime) AND q.in_status='0' AND q.out_status='0' AND date(p.intime) ='$newDate' AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$emp_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND q.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=q.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))
AND DAYNAME(intime) not in ('Sunday') 
AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year') GROUP BY q.pdate");
$onoddductrw = mysqli_num_rows($onoddduct);

//Fullday deduction after office time punch in
$flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `out_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate`='$newDate' AND `mstr_emp_id`='$emp_id'
AND DAYNAME(`pdate`) not in ('Sunday') 
AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year') 
AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$emp_id' )
AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$emp_id' )
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01') GROUP BY x.pdate");
$flddctinaoutrw = mysqli_num_rows($flddctinaout);
                
                 //Checking for off duty.
                  if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                  {
                      //Checking wheather Out Station Duty exist or not...
                     $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$newDate' AND outtime='0000-00-00 00:00:00') OR ('$newDate' BETWEEN date(intime) AND date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
                     $offoddtlrs = mysqli_fetch_object($offoddtl);
                     $offod=$offoddtlrs->offod;
                  }
                //Late Come Early Go deduction status
                
                
                //Late Come Count
                if($newDate < '2024-07-01'){
                $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)");
                }else if($newDate >= '2024-07-01' && $newDate < '2024-08-01'){
                     $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5' OR y.fullday ='fullday')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
               
                }
                else{
                    $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(SEC_TO_TIME(y.late_cm3*60), '%H:%i:%s') AS fl FROM hr_late y WHERE y.office='$loc_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(ADDTIME(SEC_TO_TIME(y.late_cm4*60), '00:05:00'), '%H:%i:%s') AS fl FROM hr_late y WHERE y.office='$loc_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(SEC_TO_TIME(y.late_cm3*60), '%H:%i:%s') AS fl FROM hr_late y WHERE y.office='$loc_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), (SELECT TIME_FORMAT(ADDTIME(SEC_TO_TIME(y.late_cm4*60), '00:05:00'), '%H:%i:%s') AS fl FROM hr_late y WHERE y.office='$loc_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1)) FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5' OR k.fullday ='fullday') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)");
                }
                $latecmrw = mysqli_num_rows($ttlqry4);
                
                //Early Go Count
                if($newDate < '2024-07-01'){
                $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                }else{
                    $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5' OR y.fullday ='fullday')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                }
                $earlygorw = mysqli_num_rows($ttlfrtherly);
                
                //Sunday or not
                //Holiday or not
                //Additional Holiday
                if($ConverDateTomatch == "sunday"){ echo '<span style="color:Fuchsia"><b>S.</b></span>'; 
                if($offod>0){ echo '<span style="color:orange"><b>OFF OD.</b></span>'; }} 
                else if($holi>0){ echo '<span style="color:pink"><b>H.</b></span>'; 
                if($offod>0){  echo '<span style="color:orange"><b>OFF OD.</b></span>'; } }
                else if($adhldy>0){ echo '<span style=""><b>AH.</b></span>'; if($offod>0){ echo '<span style="color:orange"><b>OFF OD.</b></span>'; }}
                //Absent or not
                if($row['in_app_status'] == '0' || $row['in_app_status'] == '2' || $row['in_app_status'] == '4' || $row['in_app_status'] == '5'){
                        if($pod > 0)
                          {
                          echo '<span style="color:orange"><b>ON OD.</b></span>';
                          }
                        else if($ftchflrs > 0)
                           {
                          echo '<span style="color:red"><b>FL.</b></span>';
                          }
                        else if($fhl>0)
                          {
                            if($oddtl2rw>0)
                              {
                              echo '<span style="color:red"><b>FHL.</b></span>';
                              echo '<span style="color:orange"><b>ON OD.</b></span>';
                              }
                              else if($od>0)
                              {
                              echo '<span style="color:red"><b>FHL.</b></span>';
                              echo '<span style="color:orange"><b>OSD.</b></span>';
                              }
                            else{
                             echo '<span style="color:red"><b>FHL.</b></span>';
                             }
                         }
                        else if($shl>0)
                          {
                           if($oddtlrw>0)
                             {
                             echo '<span style="color:red"><b>SHL.</b></span>';
                             echo '<span style="color:orange"><b>OnOD1.</b></span>';
                             }
                             else if($od>0)
                              {
                              echo '<span style="color:red"><b>SHL.</b></span>';
                              echo '<span style="color:orange"><b>OSD.</b></span>';
                              }
                          else{
                              echo '<span style="color:red"><b>SHL.</b></span>';
                            }
                          }
                        else if($od>0)
                          {
                          echo '<span style="color:orange"><b>OSD.</b></span>';
                          }
                        else if($ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0 || $onoddductrw > 0)
                           {
                             $sum = $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw + $onoddductrw;
                             // $sum = 22;
                            if($sum > 1)
                             {   
                               echo '<span style="color:red"><b>A.</b></span>';
                             }
                            else{
                               echo '<span style="color:red"><b>HD</b></span>';
                               //   '.$sum.'
                              }
                           }
                        else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                         {
                         echo '<span style="color:red"><b>A.</b></span>';
                         }
                
                }
                else{
                    
                            if($ftchflrs>0)
                            {
                            echo '<span style="color:red"><b>FL.</b></span>';
                            }
                            else if($ttlfulabsntrw > 0 || $outnull>0 || $flddctinaoutrw)
                            {
                            echo '<span style="color:red"><b>A.</b></p></span>';
                            }
                            else if($ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0 || $onoddductrw > 0)
                            {
                            $sum = $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw + $onoddductrw;
                            if($sum > 1)
                             {   
                              echo '<span style="color:red"><b>A</b></span>';  
                             }
                            else{
                              echo '<span style="color:red"><b>HD</b></span>';
                            
                            }
                            }
                            else if($ttlfulabsntrw > 0)
                            {
                            
                            echo '<span style="color:red"><b>A.</b></p></span>';
                            
                            }
                            else{
                            echo '<span style="color:green"><b>P.</b></span>';
                            }
                            //echo $latecmrw;
                            //echo $earlygorw;
                            //Late Come deduction
                            
                            if($latecmrw > 0 && $lcdcnt == 0)
                            {
                            
                            $lcdcnt ++;
                            }
                            else if($latecmrw > 0 && $lcdcnt != 0)
                            {
                            echo '<span style="color:red"><b>FHD.</b></span>';
                            }
                            
                            //Early Go deduction
                            if($earlygorw > 0 && $egdcnt == 0)
                            {
                            
                            $egdcnt ++;
                            }
                            else if($earlygorw > 0 && $egdcnt != 0)
                            {
                            echo '<span style="color:red"><b>SHD.</b></span>';
                            }
                            
                            
                            if($pod >0)
                            {
                            echo '<span style="color:orange"><b>ON OD1.</b></span>';
                            }
                            else if($fhl>0)
                            {
                            echo '<span style="color:red"><b>FHL.</b></span>';
                            }
                            else if($shl>0)
                            {
                            echo '<span style="color:red"><b>SHL.</b></span>';
                            }
                            
                
                  }
                }
                else //Condition for Site Employee
                  { 
                      $year = date('Y',strtotime($newDate));
                   //Checking wheather the day is holiday or not.
                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                    
                   //Checking wheather the day is sunday or not
                    $ConverDateTomatch = checkSunday($newDate);
                   
                   //Checking wheather the day is Additional holiday or not.
                    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                
                   //Checking wheather the day is absent or present.
                   //Checking wheather full leave exist or not
                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                
                  //Checking wheather 1st half leave exist or not
                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                     $fhl = $ftch1sthlrw->fsthlf;
                     
                     //Checking wheather 2nd half leave exist or not
                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                     
                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                     $shl = $ftch2ndhlrw->scndhlf;
                   
                //Deductionssss
                    //Total fullday deduction as per fullday leave WITH punch in and out present
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
                
                //Total halfday deduction as per fullday leave WITH punch in present
                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
                
                //Total fullday deduction as per fullday leave WITH punch in present
                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
                
                //Half day deduction as per punch in status 0.
                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
                
                //Half day deduction as per punch out status 0.
                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
                
                
                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
                     
                  
                   if($ConverDateTomatch == "sunday"){ echo '<span style="color:Fuchsia"><b>S.</b></span>'; } 
                   else if($holi>0){ echo '<span style="color:pink"><b>H.</b></span>'; }
                   else if($adhldy>0){ echo '<span style=""><b>AH.</b></span>'; }
                   else if($ftchflrs >0){ echo '<span style="color:red"><b>FL.</b></span>'; }
                   else if($fhl>0){ echo '<span style="color:red"><b>FHL.</b></span>'; }
                   else if($shl>0){ echo '<span style="color:red"><b>SHL.</b></span>'; }
                
                
                    if($row['in_app_status'] == '1' && $row['out_app_status'] != '1')
                    {
                         
                        if($fhl >0)
                         {
                             echo '<span style="color:red"><b>A.</b></span>';
                         }
                        else if($ftchflrs <= 0){
                        
                         echo '<span style="color:red"><b>FHP.</b></span>';
                        }
                    }
                    else if($row['in_app_status'] != '1' && $row['out_app_status'] == '1')
                    {
                        if($shl >0)
                         {
                           echo '<span style="color:red"><b>A.</b></span>';
                         }
                        else if($ftchflrs <= 0){
                             echo '<span style="color:red"><b>SHP.</b></span>';
                        }
                    }
                    else if($row['in_app_status'] == '1' && $row['out_app_status'] == '1' && $ftchflrs <= 0)
                    {
                        echo '<span style="color:green"><b>P.</b></span>';
                        
                    }
                    else
                    {
                         if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $ftchflrs <= 0)
                         {
                           echo '<span style="color:red"><b>A.</b></span>';
                         }
                
                    }
                    
                }
// ************************* old attendance status end
               }
               
            // New Modification



                                                
                                                
                                                ?>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </td>
                                 <?php
                                    if($j==$ftchrw)
                                    {
                                     echo"</tr>";
                                    }
                                     $i++;
                                     $days++;
                                    }
                                    ?>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php //require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>
<?php 

 /*
   ::Page Nomenclature::
   
         # Module Name: HR
         # Page Name: hr_my_attreport_view.php
         # About Page: This page is used to fetch employee attendance details .
     
         # Creation By: Sradha Suman Behera
         # Creation Date: 2021-12-29 
   
         # Modification By: sradha suman behera
         # Modification Date: 2023-01-12
   
         # Linked Page(s): hr_my_attreport.php,hr_my_attreport_viewajax.php
                           hr_employee_attreport_view.php,hr_employee_attreport_viewajax.php
         # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                            hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                            hr_addional_holidays,hr_outstation_duty
   */
?>