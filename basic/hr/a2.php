<?php 
require_once('../config.php');
error_reporting(E_ALL);
$date1 = '2023-05-10';
//Fetching data for the date from attendance table.
$fetchdata = mysqli_query($con,"SELECT x.* FROM `hr_attendance_mstr` x WHERE x.pdate='$date1' AND x.in_status IN('0','1') AND x.loc_type='office'");

$fetchdatarw = mysqli_num_rows($fetchdata);
if($fetchdatarw >0)
{
    while($fetchdatars = mysqli_fetch_object($fetchdata))
    {
        $id = $fetchdatars->mstr_emp_id;
        $checkdatainbio = mysqli_query($con,"SELECT MIN(TIME(`attend_time`)) AS x, MAX(TIME(`attend_time`)) AS y FROM `hr_attend_bio` WHERE userid='$id' AND DATE(`attend_time`)='$date1'");
        //echo "SELECT MIN(TIME(attdttm)) AS in, MAX(TIME(attdttm)) AS out FROM atable1 WHERE userid='$id' AND DATE(attdttm)='$date'";
        $checkdatainbiorw = mysqli_num_rows($checkdatainbio);
        $checkdatainbiors = mysqli_fetch_object($checkdatainbio);
        $bin = date('H:i:s', strtotime($checkdatainbiors->x));
        $bout = date('H:i:s', strtotime($checkdatainbiors->y));
        if($checkdatainbiorw >0 && isset($checkdatainbiors->x) && isset($checkdatainbiors->y))
        {
            $fetchoinout = mysqli_query($con,"SELECT y.in_time, y.out_time, y.dated FROM hr_timing y WHERE y.office='$fetchdatars->loc_id' AND y.dated<'$date1' ORDER BY id DESC LIMIT 1");
            
            $fetchoinoutrw = mysqli_num_rows($fetchoinout);
            $fetchoinoutrs = mysqli_fetch_object($fetchoinout);
            
            $ftchodout = mysqli_query($con ,"SELECT `out_time` FROM `hr_od` WHERE `office`='$fetchdatars->loc_id' AND `dated`='$date1' ORDER BY `dated` DESC LIMIT 1");
            $ftchodoutrw = mysqli_num_rows($ftchodout);
            $ftchodoutrs = mysqli_fetch_object($ftchodout);
            if($ftchodoutrw>0)
            {
                $ooutdtdtm = $ftchodoutrs->out_time;
                $oout = date('H:i:s', strtotime($ooutdtdtm));
                
                $oindtdtm = $fetchoinoutrs->in_time;
                $oin = date('H:i:s', strtotime($oindtdtm));
            }
            else{
                $ooutdtdtm = $fetchoinoutrs->out_time;
                $oout = date('H:i:s', strtotime($ooutdtdtm));
                          
                $oindtdtm = $fetchoinoutrs->in_time;
                $oin = date('H:i:s', strtotime($oindtdtm));
            }
            //Late come count
                      if($bin > $oin && isset($bin)){
               
                           $ointime2 = new DateTime($oin);
                           $manual_in2 = new DateTime($bin);
                           $difference = $manual_in2 ->diff($ointime2 );
                           $lateby = $difference ->format('%H:%I:%S');
        
                         }
                       else{
                            $lateby='00:00:00';
                        }
            //Early go count
                     if($bin != $bout && $bout < $oout){
               
                          $oouttime = new DateTime($oout);
                          $manual_out2 = new DateTime($bout);
                          $difference2 = $manual_out2 ->diff($oouttime );
                          $earlyby = $difference2 ->format('%H:%I:%S');
                        }
                      else{
                          $earlyby='00:00:00';
                        }
            //Duration Count
                     $outtmr = new DateTime($bout);
                     
                     $intmr = new DateTime($bin);
                     
                     $duration = $intmr ->diff($outtmr);
                     $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
                   if($bin == $bout)
                   {
                      $updtatt = "UPDATE `hr_attendance_mstr` SET `p_in_time`='$bin',`in_status`='1',`in_app_status`='1',`latecome`='$lateby' WHERE `mstr_emp_id`= '$id' AND pdate ='$date1' ";
                       $con->query($updtatt);
                       echo mysqli_error($con);
                   }else{
                       if($fetchdatars->in_status == '1' && ($fetchdatars->out_status == '2' OR $fetchdatars->out_status == '3' OR $fetchdatars->out_status == '4' OR $fetchdatars->out_status == '5'))
                       {
                           $updtatt = "UPDATE `hr_attendance_mstr` SET `p_in_time`='$bin',`in_status`='1',`in_app_status`='1',`latecome`='$lateby' WHERE `mstr_emp_id`= '$id' AND pdate ='$date1' ";
                            $con->query($updtatt);
                            echo mysqli_error($con);
                       }
                       else{
                            $updtatt = "UPDATE `hr_attendance_mstr` SET `p_in_time`='$bin',`in_status`='1',`in_app_status`='1',`p_out_time`='$bout',`out_status`='1',`out_app_status`='1', `latecome`='$lateby', `earlyleave`='$earlyby',`duration`='$durationr' WHERE `mstr_emp_id`= '$id' AND pdate ='$date1' ";
                            $con->query($updtatt);
                            echo mysqli_error($con);
                       }
                   }
                     
                    
         }
            
            
        }
        
}
else
{ echo 'No data for this day'; }

?>
<?php 
$msdt='2023-09-01';
$mldt='2023-09-23';
$mstr_id='88';

                $startDate = new DateTime($msdt);
                $endDate = new DateTime($mldt);
                $sundaysc = array();

                while ($startDate <= $endDate) {
                if ($startDate->format('w') == 0) {
                     $sundaysc[] = $startDate->format('Y-m-d');
                     }
                  $startDate->modify('+1 day');
                }
                //Checking wheather the array is empty or not...
                if (empty($sundaysc)) {
                    $sundays=0;
                }else{
                //$xy='2023-04-01';
                $date1 = date('Y-m-d', strtotime($msdt.'+5 days'));
                end($sundaysc);         // move the internal pointer to the end of the array
                $lkey = key($sundaysc);
                $sundays=0;
              
                 for($x=0;$x<=$lkey;$x++)
                   {     
                     if($sundaysc[0] == $startDate)
                       {
                          
                         $qry = mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL 1 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL 5 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') 
                         AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT x.`pdate` FROM `hr_attendance_mstr` x, `hr_outstation_duty` y WHERE x.`mstr_emp_id`=y.`p_name` AND x.`pdate` BETWEEN date(`intime`) AND date(`outtime`) AND `od_status`='Approved')");
                         $qryrs = mysqli_fetch_object($qry);
                         if($qryrs->num != '5')
                          { $sundays=$sundays+1; }
                         
                       }
                     else if($msdt < $sundaysc[$x] && $sundaysc[$x] < $date1)
                       {
                         echo $sundy=$sundaysc[$x];  
                        $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) AND `in_app_status` IN ('1','3') UNION (SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') ) UNION (SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`mstr_emp_id`='$mstr_id' AND x.`pdate` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) 
                             AND EXISTS(SELECT x.`pdate` FROM `hr_outstation_duty` y WHERE y.`p_name`='$mstr_id' AND x.`pdate` BETWEEN date(y.`intime`) AND date(y.`outtime`) AND y.`od_status`='Approved'))");
                        
                         $qryrs = mysqli_fetch_object($qry);
                         if($qryrs->num > '0')
                         { $sundays=$sundays+1; }
                         echo $sundays;
                         
                         
                         //SELECT `pdate` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND ((`pdate`>= '$msdt' AND `pdate`<= '$sundy') OR (`pdate`>= '$sundy' AND `pdate`<= DATE_ADD('$msdt', INTERVAL 5 DAY))) AND `in_app_status` IN ('1','3') UNION (SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND ((`pdate`>= '$msdt' AND `pdate`<= '$sundy') OR (`pdate`>= '$sundy' AND `pdate`<= DATE_ADD('$msdt', INTERVAL 5 DAY))) AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') ) UNION (SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`mstr_emp_id`='$mstr_id' AND ((`pdate`>= '$msdt' AND `pdate`<= '$sundy') OR (`pdate`>= '$sundy' AND `pdate`<= DATE_ADD('$msdt', INTERVAL 5 DAY))) AND EXISTS(SELECT x.`pdate` FROM `hr_outstation_duty` y WHERE y.`p_name`='$mstr_id' AND x.`pdate` BETWEEN date(y.`intime`) AND date(y.`outtime`) AND y.`od_status`='Approved'))
                      }
                    else{
                      
                        $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL -5 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') 
                             AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                             AND `pdate` NOT IN(SELECT a.`pdate` FROM `hr_attendance_mstr` a, `hr_outstation_duty` b WHERE b.`p_name`=a.`mstr_emp_id` AND a.`pdate` BETWEEN date(b.`intime`) AND date(b.`outtime`) AND b.`od_status`='Approved')");
                             
                        $qryrs = mysqli_fetch_object($qry);
                         
                       if($qryrs->num != 0 && $qryrs->num != '5')
                         {
                           $sundays=$sundays+1; }
                        }
                       
                      }
             
                    $sundays;
                }
    
    $ttlhldy = mysqli_query($con, "SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
    $ttlhldyrs = mysqli_fetch_array($ttlhldy);
    $ttlholidy = $ttlhldyrs['holidays'];
    $ttladhldy = mysqli_query($con, "SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
    $ttladhldyrs = mysqli_fetch_array($ttladhldy);
    $ttladholidy = $ttladhldyrs['addholiday'];
    
    if ($ttlholidy) {
        $ttlholidy = $ttlholidy;
    } else {
        $ttlholidy = 0;
    }
    if ($ttladholidy) {
        $ttladholidy = $ttladholidy;
    } else {
        $ttladholidy = 0;
    }
    // Off days=total holidays+total_additional_holidays_sundays
    $offdays = $ttlholidy + $ttladholidy + $sundays;
    if ($l_type == 'office') {
        if ($offdays > 0 && ($ttlpresent > 0 || $tabsent == $od || ($tabsent != $od && $od > 2))) {
            $offday = $offdays;
        } else {
            $offday = 0;
        }
    } else {
        if ($offdays > 0 && ($ttlpresent > 0 || $tabsent == $od || ($tabsent != $od && $od > 2))) {
            $offday = $offdays;
        } else {
            $offday = 0;
        }
    }
?>