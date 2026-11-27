<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php
// if(isset($_GET['search_sbmt']))
// {
  $filename = "checkup_operator_report.csv";

  $file = fopen($filename,"w");
  $lineData = array("Slno.","Assigned Operator","Assigned Site","Total Unit");
  fputcsv($file,$lineData);
  if(isset($_GET['spname']))
  {
    $spname = mysqli_real_escape_string($con,$_GET['spname']);
    $result =  mysqli_query($con,"SELECT x.* FROM resco_assignment x,mstr_emp y WHERE x.checkup_cleaning ='yes' AND x.status ='1' AND x.person_assigned = y.id AND y.fullname LIKE '%$spname%' GROUP BY x.person_assigned");
  }
  else{
    $result = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `status` ='1' GROUP BY `person_assigned`"); 
  }
  $total_results = mysqli_num_rows($result);
  if($total_results == 0) // Set For Record Not Found 
  {
      $Error_message="NO RECORDS FOUND.";
  }
     
  $i=1; 
  while($fetch_prj =mysqli_fetch_object($result))
  {
    $slno =  $i;
    $emp_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_prj->person_assigned' AND `status` = '1'");
    $fetch_emp_name = mysqli_fetch_object($emp_name);
    $full_name = $fetch_emp_name->fullname;
    $total_site = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `person_assigned` = '$fetch_prj->person_assigned' AND `status` ='1'");
    $total_count = mysqli_num_rows($total_site);
    $lineData = array($slno,$full_name,$total_count,$total_count);
    fputcsv($file,$lineData);
    $i++;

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
//}
?>