<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('functions.php'); //function for global access

 ?>
<?php
if (isset($_POST['smtdown_treport']))
{
	 
    $date=date('Y-m-d'); 
// pagination
    $emparrID = array("1", "2","215","216","272","273","42","219","19","74","6","323","16","175","70","13","316","33","352","14","397","315","90","346","392","393","227","415","337","174","84");
    $chkcond='';
    $cond='';
    $search='';

    if (!in_array($_SESSION['ERP_SESS_ID'], $emparrID)) {
      $chkcond="AND x.`id`='".$_SESSION['ERP_SESS_ID']."'";
    }

    if(isset($_GET['empid']) and $_GET['empid']!='' and $_GET['empid']!='ALL')
    {
      $cond="AND z.`user_id`='".$_GET['empid']."'";
      $search='&empid='.$_GET['empid'];
    }
    if(isset($_GET['from_date']) && isset($_GET['to_date']))
    {
      $cond.="AND z.`date` between '".$_GET['from_date']."' and '".$_GET['to_date']."'";
      $search.='&from_date='.$_GET['from_date'].'&to_date='.$_GET['to_date'];
    }
    else{
      $cond.="and z.date= '$date'";
    }
$filename = "employee_attendance_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Emp. Code","Name","Report To","Office Location","Punch-In Date","Punch-In Time","Punch-In Location","Punch-Out Date","Punch-Out Time","Punch-Out Location","Time Out","Worked For","Total KM","No of Visit");
    fputcsv($file,$lineData);


 if (in_array($_SESSION['ERP_SESS_ID'], $emparrID)){  // For Super Admin
    $result = mysqli_query($con,"SELECT x.*,z.date as pdate FROM `mstr_emp` x,api_user_punchin z WHERE  x.`status`='1'  and z.user_id=x.id $cond ORDER BY x.`id` DESC  ");

      } 

      else {

            $id = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con,"SELECT x.*,z.date as pdate FROM `mstr_emp` x,api_user_punchin z WHERE   x.`status`='1' AND x.`id`=".$id."  and z.user_id=x.id $cond ORDER BY x.`id` DESC ");

      }

while($fetch=mysqli_fetch_object($result)){ 

$punchdate=$fetch->pdate;
 $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE   x.`date`='$punchdate'  and x.`user_id`='".$fetch->id."'");
 $fetch2= mysqli_fetch_object($result2);

 $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_profile_details` x WHERE   x.`emp_id`='".$fetch->id."'");
  $fetch3= mysqli_fetch_object($result3);

        $punchin_date=date('d-M-y',strtotime($fetch2->punch_in));
        $punch_intime=date('h:i A',strtotime($fetch2->punch_in));

	if($fetch2->punch_out!='0000-00-00 00:00:00'){ 
        $punchout_date=date('d-M-y',strtotime($fetch2->punch_out));
        $punch_outtime=date('h:i A',strtotime($fetch2->punch_out));
    }
    if($fetch2->punch_out!='0000-00-00 00:00:00' and $fetch2->punch_in!=''){
    $worktime= DateDiffInterval($fetch2->punch_in,$fetch2->punch_out, 'M');
     $workedfor= convertToHoursMins($worktime, '%02d hr %02d min'); 
    }
$lineData = array($fetch->id,$fetch->fullname,getEmployeeName($con,$fetch3->report_to),'',$punchin_date,$punch_intime,$fetch2->punchin_address,$punchout_date,$punch_outtime,$fetch2->punchout_address,'',$workedfor,getTotalDistancePointwise($con,$fetch->id,$punchdate), getVisitNoDatewise($con,'3',$punchdate,$fetch->id));//,$totalcompleted,$totalquotation,$totalso,$orderamot,$collectionamt
fputcsv($file,$lineData);

}


fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
										
} 

?>