<?php
print_r($_POST);exit;
if($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0){

    $pdate =$_POST['pdate'];
    $uniquecd = date("YmdHmis");

    $total =count($_POST['project']);

      for($i=0 ; $i<$total ; $i++)

        {

      $project =$_POST['project'][$i];

      $sub_project =$_POST['sub_proj'][$i];

      $sid = mysqli_real_escape_string($con, $_POST['sid'][$i]);

      $did = mysqli_real_escape_string($con, $_POST['did'][$i]);

      $bid = mysqli_real_escape_string($con, $_POST['bid'][$i]);

      $gid = mysqli_real_escape_string($con, $_POST['gid'][$i]);

      $vid = mysqli_real_escape_string($con, $_POST['vid'][$i]);

      $workdtls = mysqli_real_escape_string($con, $_POST['workdtls'][$i]);

      $prjproblemss = mysqli_real_escape_string($con, $_POST['prjproblemss'][$i]);

      $empid = $_SESSION['ERP_SESS_ID'];

      $created_on = date('Y-m-d H:i:s');

      if ($_FILES['bfrwrkpic']['name'] != '') {

        $bflnm = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention

        $bextn = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename

        $bdocs = $_FILES['bfrwrkpic']['name'][$i];
        $newFileName = $uniquecd . '.' . $bdocs;
        $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"][$i], 'images/dpr/'.$newFileName);

      }

      if ($_FILES['aftrwrkpic']['name'] != '') {

        $aflnm = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention

        $aextn = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename

        $adocs = $_FILES['aftrwrkpic']['name'][$i];
        $newFileNamess = $uniquecd . '.' . $adocs;
        $moveafl = move_uploaded_file($_FILES["aftrwrkpic"]["tmp_name"][$i], 'images/dpr/'.$newFileNamess);

      }    
        $asset_no = $_POST['asset_no'];
        $asset_name = $_POST['vechilename'];
        $vechileno = $_POST['vechileno'];
        $project_site = $_POST['projectst'];
        $date = $_POST['date'];
        $preading = $_POST['pr_reading'];
        $reading = $_POST['reading'];
        $id = $_POST['asset_id'];
        $updated_by = $_SESSION['ERP_SESS_ID'];
        $created_time = date('Y-m-d H:i:s');
        
        $insquery = "INSERT INTO `main_dpr` (`pdate`,`projectID`,`subprojectID`,`sid`, `did`, `bid`, `gid`, `vid`, `workdtls`,`prjproblemss`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$pdate','$project','$sub_project','$sid', '$did', '$bid', '$gid', '$vid', '$workdtls','$prjproblemss', '$newFileName', '$newFileNamess', '$empid', '$created_on')";
          $sql = mysqli_query($con, $insquery);
                 if($prjproblemss!= '')
                                {
                  $last_id = mysqli_insert_id($con);
                  $created_date=date('Y-m-d H:i:s');
                  $raised_by = $_SESSION['ERP_SESS_ID'];
                   $sql3="INSERT INTO main_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_id','$raised_by', '$created_date', '0')";
                  $sql4 = mysqli_query($con, $sql3);  
                                }
                  if($_POST['pr_reading']!=''){                                      
              $sql3="INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`) VALUES ('$asset_no', '$asset_name','$vechileno', '$date', '$project_site', '$preading', '$reading','$updated_by','$id', '1','$created_time')";
              $sql4 = mysqli_query($con, $sql3); 
                          }
                                  }
      if ($sql) {
        $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
         echo '<script>location.href="alldpr.php"</script>';
      }
      else {
        $msg = "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
      }
           $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
           $efq=mysqli_fetch_object($eq);
           $prj_name=$efq->pname;
     $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");
     while($rows = mysqli_fetch_object($ftchmstrdata))
      {
         $get_data[] = $rows->empID;
      }
     $frstapprvr= implode(",",$get_data);
     $status_type = "Added";
     $notmsg = "New DPR ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name;
     sendWfnotification($con,$notmsg,$last_id,"CMC Add DPR",$project ,"",$frstapprvr,"maintenance/alldpr.php",$empid);
     if($prjproblemss!= ''){
         $notmsg = "A new DPR Problem ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name;
         sendWfnotification($con,$notmsg,$last_id,"MAINTENANCE DPR PROBLEMS",$project ,"",$frstapprvr,"maintenance/view_problem_dpr.php",$empid);
     }
    }
    else{
     echo '<script>location.href="adddpr.php"
              alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
           </script>'; 
      }
  //}
?>
