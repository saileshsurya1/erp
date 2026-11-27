<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('attendance_function_new.php');
 ?>

		
                 <div class="table-responsive xyz" id="">

                                         <?php 
    //-----------------------------------------fetching current session and its starting date.
                                     $empid = $_POST['varr'];
                                     $loc_type = $_POST['loctyp'];
                                     
                                     $session = $_POST['varrd'];
                                     $arr= explode('-',$session);
                                     $sessionsyr=$arr[0];
                                                     $a2 = mysqli_query($con,"SELECT x.`year`, x.`strated_from` FROM `hr_session_master` x WHERE x.`year`='$sessionsyr' ORDER BY `strated_from` DESC LIMIT 1");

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



       <table class="table table-striped table-bordered table-hover" style="margin-left:5px;margin-right:5px;margin-top:10px;">
        <caption style="background-color:#BDC3C7;text-align:center;"><b><span style="color:black;">EMPLOYEE ATTENDANCE DETAILS</span></b></caption>
      <thead>
        <tr>
            <th scope="col" colspan="3">EMPLOYEE DETAILS</th>
            <th scope="col" colspan="4">LATE</th>
            <th scope="col" colspan="4">EARLY</th>
            <th scope="col" colspan="5">REPORT</th>
            <th scope="col" colspan="8">ADJUSTMNET</th>
            <th scope="col" colspan="3">FINAL RPT</th>
        </tr>
      </thead>
      <tbody>
        <tr>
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
            <th scope="col">OT</th>
            <th scope="col">LV CB</th>
            <th scope="col">PRESENT DAYS</th>
            <th scope="col">DETAILS</th>

        </tr>
          <?php 
    //here we calculates total month in a period.
    $start = new DateTime($sessionsd);
    $start->modify('first day of this month');

    //If current date is smaller than last date of selected period then the last date of month count should be current date.
    $currentdt=date('Y-m-d');
    //$currentdt='2021-05-03';
    if($currentdt <= $sessionld)
    {
      // echo $currentdt .'<='. $sessionld;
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
                  //SESSION(IN YEAR).
                  echo '<td>'.$sessionsyr.'-'.$sessionlyr.'</td>';
                  //MONTHS
                  echo '<td>'.$dt->format("F").'</td>';

                  //here we calculate month start date.
                  if($sl == 1)//Month Start date.
                  { $msdt1 = $sessionsd; }
                  else
                  {
                      $mnth=$dt->format("Y-m-d");
                      $msdt1=date('Y-m-01',strtotime($mnth));
                  }

                  //here we calculate month end date.
                  if($sl == $len-1)//Month last date.
                  {$mldt1=$enddt;}
                  else
                  {
                      $mnth=$dt->format("Y-m-d");
                      $mldt1=date('Y-m-t',strtotime($mnth));
                  }
                  //Checking current date with last working date...
                  $cdate = date('Y-m-d');
                  if($cdate<$mldt1)
                  {
                      $mldt2 = $cdate;
                  }
                  else{
                    $mldt2 = $mldt1;
                  }



                  //Here we get employee id;
                   if(isset($_POST['emp_id']))//Employee ID.
                     {
                      $mstr_id = $_POST['emp_id'];
                     }
                   else
                      {
                      $mstr_id = $_SESSION['ERP_SESS_ID'];
                      }

                  //LOCATION OF EMPLOYEE ON MONTH END DATE.
                    $emp_id = $_SESSION['ERP_SESS_ID'];

                    $details =  Mydetails( $emp_id,$con);
                    $lstwrkdy = $details[7];
                    $Joiningdy = $details[3];

                  if($lstwrkdy < $mldt2 && $lstwrkdy != '0000-00-00')
                  {
                      $mldt = $lstwrkdy;
                  }


                  //Here we get month start date as per joining date.......
                  if($Joiningdy > $msdt1 && $Joiningdy < $mldt2 && $Joiningdy != '0000-00-00')
                  {
                     $msdt =  $Joiningdy;
                  }
                  else{
                      $msdt=$msdt1;
                  }


                  //Here we get month last date as per last-working date.......
                  if($lstwrkdy > $msdt && $lstwrkdy < $mldt2 && $lstwrkdy != '0000-00-00')
                  {
                     $mldt =  $lstwrkdy;
                      //echo $mldt;
                  }
                  else{
                      $mldt=$mldt2;
                  }


                   //Fetching location details from last date of the month.
                   $ftchloc_tp = mysqli_query($con,"SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'");

                  // echo "SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'";
                   $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
                  //  echo "<pre>";
                  //   print_r($ftchloc_tprs);
                   $ftchlocnmrws = mysqli_num_rows($ftchloc_tp);

                  //Fetching attendance exist or not in starting date.
                  //Getting start date of an employee.
                 /* $getsdt = mysqli_query($con,"SELECT MIN(pdate) AS sdate FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate BETWEEN '$msdt' AND '$mldt'");
                  $getsdtrs = mysqli_fetch_object($getsdt);
                  if(!empty($getsdtrs->sdate))
                  {
                      $msdt = $getsdtrs->sdate;
                  }*/
                  $joiningdy = $details[2];
                  if($joiningdy > $msdt && $joiningdy < $mldt)
                  {
                      $msdt = $joiningdy;
                  }
                  $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'");
                  //echo "SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'";

                  //ftchloc_tprs = mysqli_fetch_object($ftchattend_exist);
                  $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                  if($ftchattend_existrws>0)// IF EMPLOYEE'S ATTENDANCE EXIST FOR THE MONTH OR NOT
                  {
                   
                  $l_type=$ftchloc_tprs->loc_type;

                  $l_id=$ftchloc_tprs->loc_id;
                  $year = date('Y',strtotime($msdt));
                  $month = date('m',strtotime($msdt));
                  $unique_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;

                  //Checking for attendance processed record.
                   //$attdata = checkattendance($con,$unique_id,$mstr_id);
                   $attdata = checkattendance($con,$year,$month,$mstr_id);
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
                      echo '<td>00</td>';
                      echo '<td>'.$attdata[23].'</td>';
                      //$lcbs = $attdata[18] - $attdata[19];
                      $lcbs = ($attdata[18] - $attdata[19] +($attdata[20]));
                      if($lcbs < 0){
                          $lcbs = '0';
                      }
                      echo '<td>'.$lcbs.'</td>';
                      echo '<td>'.$attdata[22].'</td>';
                    }
                    else
                    {

                  $latecome = Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year);
                 //-------------------------------------------Late 1st attempt.
                  if($l_type=='office')
                    {
                       if($latecome[0] > '0')
                         {
                           echo '<td>'.$latecome[1].'</td>';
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
                       if($latecome[2] > '0')
                         {
                         echo '<td>'.$latecome[3].'</td>';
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
                       if($latecome[4] > '0')
                        {
                         echo '<td>'.$latecome[5].'</td>';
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
                         if($latecome[6] > '0')
                           {
                             echo '<td>'.$latecome[6].'</td>';
                           }
                         else{
                             echo '<td>0</td>';
                            }
                      }
                 else//For site employee.
                    {
                       echo '<td>0</td>';
                    }
                      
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
                  //Calling Attendance Calculation Function....
                      
                    $present = attendanceComponents($con,$msdt,$mldt,$mstr_id,$year);
                  //-------------------------------------------Total Present.
                    // new modification
                    $ftchloc_tp_a = mysqli_query($con,"SELECT pdate,loc_type,loc_id,srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'");
                    $ftchloc_tprs_a = mysqli_fetch_object($ftchloc_tp_a);
                    $l_id=$ftchloc_tprs_a->loc_id;
                    $l_type=$ftchloc_tprs_a->loc_type;
                    $srvc_reg=$ftchloc_tprs_a->srvc_reg_id;
                    //----
                         $monthLastDay = date($mldt,strtotime(date($msdt)));
                         $days = date("d", strtotime($monthLastDay));

                         $ttlprsentsss = TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type);
                         $od = ODPresentorNot($con, $msdt, $mldt, $l_id, $mstr_id, $year);
                         $offDaysCalc = offDaysCalc($con,$msdt,$mldt,$l_id,$year,$mstr_id);
                        //  $absntVls = $days-($ttlpresent+$od+$offDaysCalc);
                          $ttlpsnt = $days-($od+$offDaysCalc);
                        

                          $ttlpresent1 = $present[0];
                          // $ttlpresent = $ttlpresent1 + ($onod * 0.5);
                          $ttlpresent = $ttlpresent1; // new modification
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
                          echo '<td>'.$ttlpresent.'</td>';
                  //-------------------------------------------Total Absent as per status.


                  $ftch = mysqli_query($con,"SELECT `srvc_reg_id`,`pdate`, `loc_id`, `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt'");
                  $num=mysqli_num_rows($ftch);
                  $i=1;
                  while($ftchrs = mysqli_fetch_object($ftch)){
                     if($i == $num)
                     {  
                        $enddtsss = date('Y-m-d',  strtotime($ftchrs->pdate));
                     }
                     $i++;
                  }
                  //----
                  $monthLastDay = date($mldt,strtotime(date($msdt)));
                  $days = date("d", strtotime($monthLastDay));
                  // echo '------'.$msdt.', '.$mldt.', '.$l_id.', '.$year.', '.$mstr_id.', '. $l_type.'------';
                  /*
                  $ttlabsentss = TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id, $l_type);
                  // echo 'ttlabsentss :- '.$ttlabsentss;
                  $ttlabsent = mysqli_query($con, "$ttlabsentss"); //total absent count.
                  $absentss = mysqli_num_rows($ttlabsent);
                  echo 'ttlabsentss :- '.$absentss;
                  */
                  // ttlpresent
                //   $ap = $ttlpresent+$od+$offDaysCalc;
                  $ap = $ttlpresent+$offDaysCalc;
                //   echo '<BR>---->Absent Days :- '.$absntVls;
                  // echo '<br><br>offDaysCalc :- '.$offDaysCalc;

                  //----New modification
                      $ttlabsent =$present[1];
                      if($l_type == 'fact'){ // manufacture
                        $afqry = TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                        $afqry_a = mysqli_query($con, $afqry);
                        $ttlabsent = mysqli_num_rows($afqry_a);
                      }
                      
                      echo '<td>'.$ttlabsent.'</td>';
                 //-------------------------------------------Total off days.
                  
                      $offday = $present[2];
                      echo '<td>'.$offDaysCalc.'</td>';
                //------------------------------------------OD.
                      // $od = $present[3];
                      echo '<td>'.$od.'</td>';
                //------------------------------------------TOTAL FOR REPORT.
                 if($l_type == 'office'){
                    
                     if($offday>0 && ($ttlpresent>0 || $present[4] == $od || ($present[4] != $od && $od > 20))){
                     //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                     $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
             
                       echo '<td>'.$totalrpt.'</td>';
                     }
                     else{
                      $totalrpt=0;
                      echo '<td>'.$totalrpt.'</td>';
                     }
                 }else if($l_type == 'project'){
                  $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
             
                      echo '<td>'.$totalrpt.'</td>';
                  }else{ // Manufacture -- New added
                      $totalrpt=$ttlpresent+$ttlabsent+$offday;
                      echo '<td>'.$totalrpt.'</td>';
                  }
                  echo '<input type="hidden" name="totalrpt['.$prsn["mstr_emp_id"].']" value="'.$totalrpt.'">';
                //------------------------------------------Full Leave(FL).
                $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
                // echo '<BR>---->TotalFullLeave :- '.$ftchflrw;
                  if($ftchflrw > 0)
                  {
                    $fl = ($ftchflrw * 1);
                      echo '<td >'.$fl.'</td>';
                  }
                  else{
                      $fl=0;
                      echo '<td >'.$fl.'</td>';
                  }
               //------------------------------------------Half Leave(HL).
               $ftchhlrw = TotalHalfLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
            //   echo '<BR>---->TotalHalfLeave :- '.$ftchhlrw;
                  if($ftchhlrw > 0)
                  {
                    $hl = ($ftchhlrw * 0.5);
                      echo '<td>'.$hl.'</td>';
                  }
                  else{
                      $hl=0;
                      echo '<td>'.$hl.'</td>';
                  }
                  $ttllv = $ftchflrw + $ftchhlrw;
               //------------------------------------------Actual Present.
                  // $ap= $ttlpresent+$offday+$od-$hl;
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


                    // $srvc_reg = $ftchloc_tprs->srvc_reg_id; // original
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
                    
                    //-------New Modification
                    include_once('lv_adjust_cls.php');
                    //-------New Modification

                    echo '<td class="lbalancea'.$sl.'">'.$lvbldata[0].'</td>';

                  //------------------------------------------Leave adjustment Calculation......

                    echo '<td class="ladjustmentc'.$sl.'">'.$lvadjust.'</td>';

                  //------------------------------------------Additional off(AO).

                  echo '<td>'.$ao.'</td>';
                    //------------------------------------------Late Come & Early Go Deduction.


                  echo '<td class="ld'.$sl.'">'.$ld.'</td>';

                  //------------------------------------------Over Time Deduction.
                  if($l_type == 'fact'){ // manufacture
                    
                    // $ttlpsnt = $days-($od+$offDaysCalc);
                    // , sum(over_time) as otDays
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

                    //------------------------------------------Leave Closing Balance.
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
                  echo '<td class="pdaysc'.$sl.'">'.$pd.'</td>';
                 
                  //------------------------------------------Details.
                    }
                  ?>
                <td>

                  <button class="btn btn-warning btn-xs" style="font-weight: bold;"><strong><a onclick="myPopup ('hr_my_attreport_view_new.php?view_id=<?php echo $mstr_id?>&sdt=<?php echo $msdt?>&edt=<?php echo $mldt?>', 'web', 1050, 550)" style="text-decoration:none; color:white;" class=""><b>Details</b></a>

                                                            </strong></button></td>
              <?php  }//Closing of if.
                  else {
                  echo '<td colspan="22" style="text-align:center;">Record Not Found</td>';
                  } echo '</tr>'; 

       $sl++;
        }
    ?>

      </tbody>
    </table>     
          </div>    
          <?php
          /*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_my_attreport_viewajax.php
            # About Page: This page is used to fetch employee attendance details for AJAX link .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-01-08 

            # Modification By: 
            # Modification Date: 2022-06-13

            # Linked Page(s): hr_yearly_attreport_view.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty
*/
          ?>