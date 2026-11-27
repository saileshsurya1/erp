<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
error_reporting(0);

    $output='';
    $header = ""."\t".""."\t".""."\t"."NO  DPR REPORT DETAILS";

    $i=0;

                            if($_GET['empnm'] != ''){
                              $empnm = "y.id = '".$_GET['empnm']."'";
                            }
                            else
                            {
                              $empnm = '1=1';
                            }
                           
                         
                            if($_GET['lname'] != ''){
                              $lname = "a.id = '".$_GET['lname']."'";
                            }
                            else
                            {
                              $lname = '1=1';
                            }
                         
                            if($_GET['dept_name'] != ''){
                              $dept_name= "z.id = '".$_GET['dept_name']."'";
                            }
                            else
                            {
                              $dept_name = '1=1';
                            }
                            function checkdates1($con,$fromdate,$todate,$created_by){
                                                $sql = "SELECT dpr_date,created_by FROM prj_dpr WHERE created_by = '$created_by'AND dpr_date  BETWEEN '$fromdate' AND '$todate'
                                                      UNION
                                                      SELECT pdate,created_by FROM main_dpr WHERE created_by = '$created_by' AND pdate BETWEEN '$fromdate' AND '$todate'
                                                       UNION
                                                      SELECT rdate,adminId FROM resco_dpr WHERE adminId = '$created_by' AND rdate BETWEEN '$fromdate' AND '$todate'
                                                     UNION
                                                      SELECT dpr_date,created_by FROM coll_dpr WHERE created_by = '$created_by' AND dpr_date BETWEEN '$fromdate' AND '$todate'
                                                       UNION
                                                      SELECT pdate,created_by FROM additional_dpr WHERE created_by = '$created_by' AND pdate BETWEEN '$fromdate' AND '$todate'
                                                     ";
                                                $searchEmp=mysqli_query($con,$sql);
                                                
                                                $num_row=mysqli_num_rows($searchEmp);
                                               return $num_row;
                                             }
                   function checkdates($con,$mydate,$created_by){
                                  $searchEmp=mysqli_query($con,"SELECT dpr_date,created_by FROM prj_dpr WHERE created_by = '$created_by'AND dpr_date='$mydate'
                                  UNION
                                  SELECT pdate,created_by FROM main_dpr WHERE created_by = '$created_by' AND pdate='$mydate'
                                   UNION
                                  SELECT rdate,adminId FROM resco_dpr WHERE adminId = '$created_by' AND rdate='$mydate'
                                 UNION
                                  SELECT dpr_date,created_by FROM coll_dpr WHERE created_by = '$created_by' AND dpr_date='$mydate'
                                   UNION
                                  SELECT pdate,created_by FROM additional_dpr WHERE created_by = '$created_by' AND pdate='$mydate'
                                 ");
                                 $num_row=mysqli_num_rows($searchEmp);
                                 if($num_row>0){
                                  return "YES";
                                 }else{
                                    return "NO";
                                 }
                                } 
   
if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){
$month = date('m'); // Get current month in two digits format
$year = date('Y'); // Get current year in four digits format
  $num_days = date('t', strtotime("$year-$month-01"));
  $pdate1= date('Y-m-d', strtotime("$year-$month-01")); // Get number of days in the current month
  $pdate2= date('Y-m-d', strtotime("$year-$month-$num_days"));
}
else{
  $date1=date_create($_GET['date1']);
$date2=date_create($_GET['date2']);
$pdate1= $_GET['date1'];
$pdate2= $_GET['date2'];
$diff=date_diff($date1,$date2);
  $num_days =  1+$diff->format("%a");
  $i = 0;
}
     if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){  
      $mydate=date('Y-m-d', strtotime("$year-$month-$day"));
    } else{   
      $givenDate = $_GET['date1'];
      $timestampForGivenDate = strtotime ( $givenDate );
      $englishText = '+'.$i.' day';
      $requireDateFormat = "Y-m-d";
       $mydate=date($requireDateFormat,strtotime ( $englishText , $timestampForGivenDate )) ;
      $i = $i+1;
     }
      $output.=
        '<table border=1>
            <thead>
                <tr>
                        <th>SL NO</th>
                        <th>Employee Name</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Reporting Authority</th>
                        <th>Total Days</th>';
                        for ($day = 1; $day <= $num_days; $day++) { 
   $output.= '<th>'; 
    if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){  
      $mydate=date('Y-m-d', strtotime("$year-$month-$day"));
    } else{   
      $givenDate = $_GET['date1'];
      $timestampForGivenDate = strtotime ( $givenDate );
      $englishText = '+'.$i.' day';
      $requireDateFormat = "Y-m-d";
     $mydate=date($requireDateFormat,strtotime ( $englishText , $timestampForGivenDate )) ;
      $i = $i+1;
     }
     $output.= $mydate;
       $output.='</th>';
     } 
    $output.='</tr>';                               
   $result = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id=z.id AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name) UNION (SELECT y.id as empID, x.emp_name as name ,x.department_id,x.reporting_person , z.dept_name,a.lname FROM hr_employee_service_register x, mstr_emp y,hr_department z,hr_location a WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND  x.department_id=z.id  AND x.location_id=a.id AND a.loc_type='project' AND ($empnm AND $lname AND $dept_name))");

    if ($result->num_rows >0) 
    {
       
        while ( $fetch = $result->fetch_object() ) 
        {
            $i++;
                                       $created_by=$fetch->empID;
                                        $rpersonid=$fetch->reporting_person;
                                        $ftchhdname=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rpersonid'");
                                        $ftchhdnamers=mysqli_fetch_object($ftchhdname);
                                        $ftchhdnamers->fullname;
            
            $output.=
            '<tr>
                <td>'.$i.'</td>
                <td>'.$fetch->name.'</td>
                <td>'.$fetch->dept_name.'</td>
                <td>'. $fetch->lname.'</td>
                <td>'. $ftchhdnamers->fullname.'</td>
                <td>'. checkdates1($con,$pdate1,$pdate2,$created_by).'</td>';

                     if(isset($_GET['search'])){
                                      $j = 0;
                                    }
                                    for ($day = 1; $day <= $num_days; $day++) { 
                                       $output.= '<td>';
                                      if(!isset($_GET['search']) ||($_GET['date1'] == '' && $_GET['date2'] == '')){ 
                                     $mydate=date('Y-m-d', strtotime("$year-$month-$day"));
                                     }else{
                                      $givenDate = $_GET['date1'];
                                      $timestampForGivenDate = strtotime ( $givenDate );
                                      $englishText = '+'.$j.' day';
                                      $requireDateFormat = "Y-m-d";
                                      $mydate = date($requireDateFormat,strtotime ( $englishText , $timestampForGivenDate )) ;
                                      $j = $j+1;
                                     } 
                                          $output.=checkdates($con,$mydate,$created_by);
                                            $output.='</td>';
                                           }
                 
             $output.='</tr>';
        // }
    }
        $output.='</table>';
    }
// echo $output;

    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=nodpr dpr list.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;

?>