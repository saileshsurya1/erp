<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
// include_once('../attendance_function.php');
require_once('attendance_function_new.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();
    $response6=array();
    $empid = $data->emp_id;
    $loc_type = $data->loctyp;
    $session = $data->session_year;
    $arr= explode('-',$session);
    $sessionsyr=$arr[0];

  //-----SANJAY
  $crnts_month = date('m');
  $crnts_year = date('Y');
  $fltrQryStmnt = "SELECT * FROM  hr_attendance_appr_details as y WHERE y.fyear='$crnts_year' AND y.fmonth='$crnts_month'";
  $fltrQry = mysqli_query($con,$fltrQryStmnt);
  $fltrQryVls = mysqli_num_rows($fltrQry);
  if($fltrQryVls>0){
      $crnts_month = $crnts_month;
  }else{
      $crnts_month = $crnts_month-1;
  }
  $day_count = cal_days_in_month(CAL_GREGORIAN,$crnts_month,$crnts_year);
  //-----SANJAY




    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                $details =  Mydetails($user_id,$con);
                
                //$detailsList = array_merge($detailsList,$fetch_listat);
                    $result6['emp_id']= $details[0];
                    $result6['fullname']= $details[1];
                    $result6['Designation']= $details[3];
                    $result6['Department']= $details[4];
                    $result6['Location']= $details[5];
                    $result6['DOJ']= $details[2];
                    $result6['loctyp']= $details[6];
                    array_push($response6,$result6);
                    
                $a1 = mysqli_query($con,"SELECT x.`year`, x.`strated_from` FROM hr_leave_master x WHERE x.type='$details[6]' ORDER BY `year` DESC");
            while($res1 = mysqli_fetch_object($a1)){
              $yr= $res1->year;
              $dt = $res1->strated_from;
               $gt_year = date('Y', strtotime($dt));
                if(($gt_year)/4==0){
                $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                 } else {
                 $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year   
                 }
                  //$effectiveDate = strtotime("+364 days", strtotime($dt));
                  $date_format = date("Y-m-d", $effectiveDate);
               $newyr = date('Y', $effectiveDate);
               $session_year= $gt_year.'-'.$newyr;
               array_push($response3,$session_year);
            }

                   $a2sql="SELECT x.`year` ,x.`strated_from` FROM hr_leave_master x WHERE x.type='$details[6]' ORDER BY `strated_from` DESC LIMIT 1;";
                  $a2 = mysqli_query($con,$a2sql);
                  $res2 = mysqli_fetch_object($a2);
                    $sessionsyr= $res2->year;
                    $sessionsd = $res2->strated_from;


                    $sdate = date('d-m-Y', strtotime($sessionsd));
                    if(($sessionsyr)/4==0){
                    $sessionldfrmt = strtotime("+365 days", strtotime($sdate));
                    } else {
                    $sessionldfrmt = strtotime("+364 days", strtotime($sdate));
                    }
                    $sessionld = date("Y-m-d", $sessionldfrmt);
                    $sessionlyr = date("Y", $sessionldfrmt);

            //******* like web page start */
            $start = new DateTime($sessionsd);
            $start->modify('first day of this month');
            $currentdt=date('Y-m-d');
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

            $sl =1;
            $len = count($period);
            foreach ($period as $dt) {
                 //$sl++;
              
              $result4['slno']= $sl;
              $result4['session_year']= $sessionsyr.'-'.$sessionlyr;
              $result4['datefomat']= $dt->format("F");

            if($sl == 1)//Month Start date.
            { $msdt1 = $sessionsd; }
            else
            {
            $mnth=$dt->format("Y-m-d");
            $msdt1=date('Y-m-01',strtotime($mnth));
            }

            if($sl == $len-1)//Month last date.
            {$mldt1=$enddt;}
            else
            {
            $mnth=$dt->format("Y-m-d");
            $mldt1=date('Y-m-t',strtotime($mnth));
            }

            $cdate = date('Y-m-d');
            if($cdate<$mldt1)
            {
            $mldt2 = $cdate;
            }
            else{
            $mldt2 = $mldt1;
            }
            
            //Here we get employee id;
            if(isset($user_id))//Employee ID.
            {
            $mstr_id = $user_id;
            }
            else
            {
            $mstr_id = $user_id;
            }
            $emp_id = $user_id;

            
            $details =  Mydetails( $emp_id,$con);
            $lstwrkdy = $details[7];
            $Joiningdy = $details[3];

            if($lstwrkdy < $mldt2 && $lstwrkdy != '0000-00-00')
            {
            $mldt = $lstwrkdy;
            }
            if($Joiningdy > $msdt1 && $Joiningdy < $mldt2 && $Joiningdy != '0000-00-00')
            {
            $msdt =  $Joiningdy;
            }
            else{
            $msdt=$msdt1;
            }
            if($lstwrkdy > $msdt && $lstwrkdy < $mldt2 && $lstwrkdy != '0000-00-00')
            {
            $mldt =  $lstwrkdy;
            }
            else{
            $mldt=$mldt2;
            }

            $ftchloc_tpsql="SELECT loc_type,loc_id, srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'";
            $ftchloc_tp = mysqli_query($con,$ftchloc_tpsql);
            $ftchloc_tprs = mysqli_fetch_object($ftchloc_tp);
            $ftchlocnmrws = mysqli_num_rows($ftchloc_tp);
            $joiningdy = $details[2];
            if($joiningdy > $msdt && $joiningdy < $mldt)
            {
            $msdt = $joiningdy;
            }
            $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$msdt'");
            $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
            if($ftchattend_existrws>0)// IF EMPLOYEE'S ATTENDANCE EXIST FOR THE MONTH OR NOT
            {

            $l_type=$ftchloc_tprs->loc_type;
            //----------SANJAYA
            $otQry = "SELECT c.otornot FROM mstr_emp a, hr_employee_service_register b, hr_assignment_promotion_archive_new c WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id)) AND b.id=c.row_id AND c.from_dt<='$msdt' AND c.status_action='1' ORDER BY c.id DESC LIMIT 1";
            $otQry = mysqli_query($con, $otQry);
            $otQry = mysqli_fetch_object($otQry);
            $otornot = $otQry->otornot;
            if($otornot=='0' && $l_type=='fact'){
                $l_type = 'office';
            }
            //----------SANJAYA
            $l_id=$ftchloc_tprs->loc_id;
            $year = date('Y',strtotime($msdt));
            $month = date('m',strtotime($msdt));
            $unique_id = $l_id.'-'.$l_type.'-'.$year.'-'.$month;

            //Checking for attendance processed record.
            // $attdata = checkattendance($con,$unique_id,$mstr_id);
            $attdata = checkattendance($con,$year,$month,$mstr_id);
            if($attdata[0] > 0)
            {
              $result4['ltefrst']=$attdata[1];
              $result4['ltescnd']=$attdata[2];
              $result4['ltethrd']=$attdata[3];
              $result4['ltefrth']=$attdata[4];
              $result4['earfrst']=$attdata[5];
              $result4['earscnd']=$attdata[6];
              $result4['earthrd']=$attdata[7];
              $result4['earfrth']=$attdata[8];
              $result4['present']=$attdata[9];
              $result4['absent']=$attdata[10];
              $result4['offdays']=$attdata[11];
              $result4['od']=$attdata[12];
              $result4['total']=$attdata[13];
              $result4['fl']=$attdata[14];
              $result4['hl']=$attdata[15];
              $result4['ap']=$attdata[16];
              $result4['ab']=$attdata[17];
              $result4['lvbal']=$attdata[18];
              $result4['la']=$attdata[19];
              $result4['ao']=$attdata[20];
              $result4['ld']=$attdata[21];
              // $lcbs = $attdata[18] - $attdata[19];
              $lcbs = ($attdata[18] - $attdata[19] + ($attdata[20]));
              if($lcbs < 0){
                $lcbs = '0';
              }
              $result4['lcb']=$lcbs;
              $result4['presentdays']=$attdata[22];
              $result4['sdt']=$msdt;
              $result4['edt']=$mldt;
              $result4['view_id']=$mstr_id;
              $result4['Record_status']="Result Found";
            }
            else
            {
              //$abc = $l_id;
              $latecome = Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year);
              //$abc= print_r($latecome[0]);
              if($l_type=='office')
              {
                if($latecome[0] > '0'){
                  $result4['ltefrst']=$latecome[1];
                }else{
                  $result4['ltefrst']="0";
                }
              }else//For site employee.
              {
                $result4['ltefrst']="0";
              }
            //-------------------------------------------Late 2nd attempt.
              if($l_type=='office')
                  {
                   if($latecome[2] > '0')
                     {
                       $result4['ltescnd']=$latecome[3];
                     }
                   else{
                       $result4['ltescnd']="0";
                      }
                  }
                else//For site employee.
                {
                      $result4['ltescnd']="0";
                } 
             //-------------------------------------------Late 3rd attempt.
              if($l_type=='office')
                  {
                   if($latecome[4] > '0')
                    {
                     $result4['ltethrd']=$latecome[5];
                    }
                   else{
                     $result4['ltethrd']="0";
                       }
                  }
               else//For site employee.
                {
                 $result4['ltethrd']="0";
                }
            //-------------------------------------------Late 4th attempt.
              if($l_type=='office')
              {
                if($latecome[6] > '0'){
                  $result4['ltefrth']=$latecome[6];
                }else{
                  $result4['ltefrth']="0";
                }
              }else//For site employee.
              {
                $result4['ltefrth']="0";
              }
             
              
          $earlygo = Totalearlygo($con,$l_id,$mstr_id,$msdt,$mldt,$year);
           //-------------------------------------------Early 1st attempt.
              if($l_type=='office')
              {
                if($earlygo[0] > '0'){
                  $result4['earfrst']=$earlygo[1];
                }else{
                  $fsteleave = 0;
                  $result4['earfrst']=$fsteleave;
                }
              }else//For site employee.
              {
                $fsteleave = 0;
                $result4['earfrst']=$fsteleave;
              }
          
            //-------------------------------------------Early 2nd attempt.
              if($l_type=='office')
              {
              if($earlygo[2] > '0')
                {
                  $scndeleave = $earlygo[3];
                  $result4['earscnd']=$scndeleave;
                }else{
                  $scndeleave = 0;
                  $result4['earscnd']=$scndeleave;
                }
              }else//For site employee.
              {
                $scndeleave = 0;
                $result4['earscnd']=$scndeleave;
              }
          
              //-------------------------------------------Early 3rd attempt.
              if($l_type=='office')
              {
                if($earlygo[4])
                {
                  $trdeleave = $earlygo[5];
                  $result4['earthrd']=$trdeleave;
                }else{
                  $trdeleave = 0;
                  $result4['earthrd']=$trdeleave;
                }
              }
              else//For site employee.
              {
                $trdeleave = 0;
                $result4['earthrd']=$trdeleave;
              }
          
              //-------------------------------------------Early 4th attempt.
          
              if($l_type=='office')
              {
                if($earlygo[6])
                {
                  $frtheleave = $earlygo[6];
                  $result4['earfrth']=$frtheleave;
                }else{
                  $frtheleave =0;
                  $result4['earfrth']=$frtheleave;
                }
              }
              else//For site employee.
              {
                $frtheleave =0;
                $result4['earfrth']=$frtheleave;
              }
              //-------------------------------------------Total Present.
              //Calling Attendance Component Function........
                $present= [];
                $present = attendanceComponents($con,$msdt,$mldt,$mstr_id,$year);


                //----New modification
                $ftchloc_tp_a = mysqli_query($con,"SELECT pdate,loc_type,loc_id,srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate='$mldt'");
                $ftchloc_tprs_a = mysqli_fetch_object($ftchloc_tp_a);
                $l_id=$ftchloc_tprs_a->loc_id;
                $l_type=$ftchloc_tprs_a->loc_type;
                //-------SANJAYA
                $otQry = "SELECT c.otornot FROM mstr_emp a, hr_employee_service_register b, hr_assignment_promotion_archive_new c WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id)) AND b.id=c.row_id AND c.from_dt<='$msdt' AND c.status_action='1' ORDER BY c.id DESC LIMIT 1";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $l_type=='fact'){
                      $l_type = 'office';
                }
                //----
                $monthLastDay = date($mldt,strtotime(date($msdt)));
                $days = date("d", strtotime($monthLastDay));

                $od = ODPresentorNot($con, $msdt, $mldt, $l_id, $mstr_id, $year);
                $offDaysCalc = offDaysCalc($con,$msdt,$mldt,$l_id,$year,$mstr_id);
                $ttlpsnt = $days-($od+$offDaysCalc);
                //-------SANJAYA
                
              //-------------------------------------------Total Present.
                $ttlpresent1 = $present[0];
                //-------SANJAYA
                $ttlpresent = $ttlpresent1;
                if($l_type == 'fact'){
                  $mpresents = TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                  $ttlPrsnts = $ttlpresent;
                  if($days < $ttlPrsnts){
                    $extraDays = $ttlPrsnts - $days;
                  }else{
                    // $ttlpresent = $ttlPrsnts;
                  }
                }
                $ap = $ttlpresent+$offDaysCalc;
                //-------SANJAYA
                $result4['present']=$ttlpresent;
                    
              //-------------------------------------------Total Absent.

                $ttlabsent1 = $present[1];
                //-------SANJAYA
                $ttlabsent = $ttlabsent1; // new modification
                if($l_type == 'fact'){ // manufacture
                  $afqry = TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id,$l_type);
                  $afqry_a = mysqli_query($con, $afqry);
                  $ttlabsent = mysqli_num_rows($afqry_a);
                }
                //-------SANJAYA
                $result4['absent']=$ttlabsent;
              //-------------------------------------------Total off days.
                //echo $present[2];
                $offday = $present[2];
                $result4['offdays']=$offDaysCalc;

              //------------------------------------------OD.
                // $od = $present[3];
                $result4['od']=$od;
          
            
            if($l_type == 'office'){
              // if($offday>0 && ($ttlpresent>0 || $present[4] == $od || ($present[4] != $od && $od > 20))){ // original
              if($offday>0 || $ttlpresent>0){
              //---------Here we calculate total in repot phase by dding total present,total absent and total off days.
                // $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
                $totalrpt=$ttlpresent+$ttlabsent+$offDaysCalc;
                if($day_count<$totalrpt){
                  $totalrpt=$day_count;
                }
                $result4['total']=$totalrpt;
              }else{
                $totalrpt=0;
                $result4['total']=$totalrpt;
              }
            }else if($l_type == 'project'){
              $totalrpt=$ttlpresent+$ttlabsent+$offday+$od;
              $result4['total']=$totalrpt;
            }else{
              $totalrpt=$ttlpresent+$ttlabsent+$offday;
              $result4['total']=$totalrpt;
            }
              // $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt);
              $ftchflrw = TotalFullLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
              if($ftchflrw > 0)
              {
                $fl = ($ftchflrw * 1);
                $result4['fl']=$fl;
              }
              else{
                $fl=0;
                $result4['fl']=$fl;
              }
           //------------------------------------------Half Leave(HL).
              // $ftchhlrw = TotalHalfLeave($con,$mstr_id,$msdt,$mldt);
              $ftchhlrw = TotalHalfLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year); // Just modification
              if($ftchhlrw > 0)
              {
                $hl = ($ftchhlrw * 0.5);
                $result4['hl']=$hl;
              }
              else{
                  $hl=0;
                  $result4['hl']=$hl;
              }
              // $ftchhlv = xyz($con, $msdt, $mldt, $mstr_id, $year);
              // $hll= ($ftchhlv*0.5);
              // $hlddct = $hl-$hll;
              // $ap= ($ttlpresent+$offday+$od)-$hlddct;
              $ftchhlv = xyz($con, $msdt, $mldt, $mstr_id, $year);
              $hll= ($ftchhlv*0.5);
              $hlddct = $hl-$hll;
              $ttllv = $ftchflrw + $ftchhlrw;
              // $ap= ($ttlpresent+$offday+$od)-$hlddct;
              $result4['ap']=$ap;
           //------------------------------------------Actual Absent(AB).
              $ab= $totalrpt-$ap;
              $result4['ab']=$ab;
          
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
                
                  // $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$mstr_id'");
                  $ftchdrftao = mysqli_query($con,"SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$mstr_id' ORDER BY id DESC LIMIT 1");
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
                $a = date("Y-m-d", strtotime ($doj->date_of_joining ."+90 days"));

                $lvbldata = lvdetails($con,$srvc_reg,$mstr_id,$msdt,$mldt,$a,$fl,$hl);
                 
                 $ttlfsthlflv=$lvbldata[1];
                //Leave for rest 2ndhalf days....
                 $lvfrrestdy=$lvbldata[2];
                //Leave for 3 months....
                 $lvfrthermnth=$lvbldata[3];
                 $ttllvshhlf=$lvbldata[4];
                 $msdt=$msdt;
                 $mldt=$mldt;
                 $a=$a;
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
                          $lvopblf = $lvblncactal + $ao;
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
                          }else if($lvadjustfsthlf > 0)
                          {
                            $restcl = $lvadjustfsthlf;
                            $lvadjustfsthlf = $lvbldata[1];
                            $lvnotadjust = 0; 
                          }else if($lvadjustfsthlf < 0)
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
                     $lvopblf = $lvblncactal + $ao;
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
          
                $result4['lvbal']=$lvbldata[0];
                $result4['la']=$lvadjust;
                $result4['ao']=$ao;
                $result4['ld']=$ld;

                //**********New Added Start
                $qrys = "SELECT over_time as otDays, pdate FROM hr_attendance_mstr WHERE `pdate`>='$msdt' AND `pdate`<='$mldt' AND `mstr_emp_id`='$mstr_id' AND `over_time`<>''";
                $qryRow = mysqli_query($con, $qrys);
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
                $tlPst = $ap + $lvadjust;
                if($days < $tlPst){
                  $ttlpresent2a = $days;
                  $extraDays = $tlPst - $days;
                  $ots = ($extraDays * 8);
                  $totalOT = $ots + $otDays;
                }else{
                  $totalOT = $otDays;
                  $ttlpresent2a = $tlPst;
                }
                if($l_type != 'fact'){/******/
                  $totalOT='0';
                }
                $result4['ot']=$totalOT;
                //**********New Added End

                $lvcb =$lb-$lvadjust;
                $result4['lcb']=$lvclbl;
                // $pd = $ap + $lvadjust - $ld;
                //**********New Added Start
                if($ttlpresent==0 && $ttllv==0 && $od==0){ 
                  $pd = 0;
                }else{
                  $pd = $ap + $lvadjust;
                  if($l_type == 'fact'){ // manufacture
                    $pdss = $tlPst;
                    if($days < $pdss){
                      $pd = $days;
                    }else{
                      $pd = $pdss;
                    }
                  }
                }
                $lvadjust = '0';
                if($days < $pd){
                  $pd=$days;
                }
                //**********New Added End
                $result4['presentdays']=$pd;
                 $result4['sdt']=$msdt;
                 $result4['edt']=$mldt;
                 $result4['view_id']=$mstr_id;
                $result4['Record_status']="Result Found";
            }
            
          }
          else {
            $result4['Record_status']="Result Not Found";
            } 
            $sl++;
            array_push($response4,$result4);
            
        }
        


         

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response6;
        $result['session_year'] = $response3;
        $result['session_yeaer_data'] = $response4;
        //$result['abc'] = $abc;

        //$result['query'] = $a2sql;
      }
      else{
                http_response_code(401);
                $result['status'] = "401";
                $result['message'] = "Credential mis Matched.";    
            } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>