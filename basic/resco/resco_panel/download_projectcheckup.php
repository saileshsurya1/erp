<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 

if(isset($_POST['smtdown_report']))
{
  $arr_admin = array("330","74","2","215","574");
  $unique = $_POST['unique'];
  $emp_id = $_POST['emp_id'];
  $filename = "project_checkup_operator_report.csv";

  $file = fopen($filename,"w");
  $lineData = array("Sl No.","Project","Sub-Project","Habitat","Unit/BMS");
  fputcsv($file,$lineData);
  if(isset($_POST['spname']) && isset($_POST['select_search'])) // For Search
  {
    $search = $_POST['select_search'];
    if($search == 1)
    {
      $spname = mysqli_real_escape_string($con,$_POST['spname']);
      if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
      {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.pname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
      }
      else
      {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND  w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.pname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
      }
      
    }
    else if($search == 2)
    {
      $spname = mysqli_real_escape_string($con,$_POST['spname']);
      if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
      {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id  AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND y.spname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
      }
      else
      {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND y.spname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
      }
      
    }
  }
  else
  {
    if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
    {
      $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1'GROUP BY yid ORDER BY x.id ASC"); 
    }
    else
    {
      $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' GROUP BY yid ORDER BY x.id ASC"); 
    }
    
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
    $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    $project_name = $f_prj_name->pname;

    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
    $f_subprj_name = mysqli_fetch_object($sub_prj_name);
    $subproject_name = $f_subprj_name->spname;

    $unit_total = mysqli_query($con,"SELECT COUNT(*) as `num`FROM`resco_prjdetails` WHERE `prj_id` = '$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid' AND `status` ='1'");
    $total_unit = mysqli_fetch_object($unit_total);
    $unit = $total_unit->num;

    $lineData = array($slno,$project_name,$subproject_name,$unit,$unit);
  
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
}
?>