<?php require_once('../config.php'); ?>
<?php 
                  /*$start = new DateTime('2023-04-01');
                  $end = new DateTime('2023-04-30');
                  $days = $start->diff($end, true)->days;

                  $sundays = intval($days / 7) + ($start->format('N') + $days % 7 >= 7);
    
    
           echo $sundays;
*/



$startDate = new DateTime('2023-04-01');

$endDate = new DateTime('2023-04-30');

$sundays = array();

while ($startDate <= $endDate) {
    if ($startDate->format('w') == 0) {
        $sundays[] = $startDate->format('Y-m-d');
    }
    
    $startDate->modify('+1 day');
    
}
$xy='2023-04-01';
$date1 = date('Y-m-d', strtotime($xy.'+5 days'));
end($sundays);         // move the internal pointer to the end of the array
$lkey = key($sundays);
$a=0;


for($x=0;$x<=$lkey;$x++)
{     
    if($sundays[0] == $startDate)
    {
        $qry = mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN DATE_ADD(day, 1, '$sundays[$x]') AND DATE_ADD(day, 5, '$sundays[$x]') AND `in_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )");
        $qryrs = mysqli_fetch_object($qry);
        if($qryrs->num != '5')
        { $a=$a+1; }
    
    }
    else if($xy < $sundays[$x] && $sundays[$x] < $date1)
    {
        $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN '$xy' AND '$sundays[$x]' AND `in_app_status` IN ('1','3') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )");
        $qryrs = mysqli_fetch_object($qry);
         if($qryrs->num > '0')
        { $a=$a+1; }
    echo "SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN '$xy' AND '$sundays[$x]' AND `in_app_status` IN ('1','3') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )";
    }
    else{
    $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN DATE_ADD('$sundays[$x]', INTERVAL -5 DAY) AND DATE_ADD('$sundays[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )");
        $qryrs = mysqli_fetch_object($qry);
        if($qryrs->num != '5')
        { $a=$a+1; }
    }
}
echo $a;
      
      ?>