<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
include('../workflownotif.php');
?>

<?php
	if (isset($_POST['hid'])) // Add query
{
    $hid = mysqli_real_escape_string($con, $_POST['hid']);
    if (!empty($_POST['hi_desc'])) {
        $hi_desc = mysqli_real_escape_string($con,$_POST['hi_desc']);
    } else {
        $hi_desc = 'N/A';
    }

    $hi_tools = $_POST['hi_tools'];
    $hi_pid = $_POST['hi_pid'];
    $hi_spid = $_POST['hi_spid'];
    $hi_raname = $_POST['hi_raname'];

    $eq = "SELECT * FROM `mstr_emp` WHERE `id`=".$hi_raname."";
    $efq = mysqli_query($con, $eq);
    $egq = mysqli_fetch_object($efq);
    $raisername = $egq->fullname;
    if($egq->mstr_ref_id == 0){
    $resultp = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`   where emp_name = '$hi_raname'");
    }elseif($egq->mstr_ref_id != 0){
    $name = $egq->fullname;
    $resultp = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`   where emp_name = '$name'");
    }
    $fetchp = mysqli_fetch_object($resultp);
    $hi_radept = $fetchp->department_id;
    $hi_ravhead = $fetchp->vertical_head;

    $hi_priority = $_POST['hi_priority'];
    $hi_duedate = $_POST['hi_duedate'];
    $hi_srcofhitomi = $_POST['hi_srcofhitomi'];
    $empid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $query = "INSERT INTO `hi_tomi_details` (`hi_parentid`,`hi_key`,`hi_tools`, `hi_desc`, `hi_comment`, `hi_pid`, `hi_spid`, `hi_raname`, `hi_radept`, `hi_ravhead`, `hi_rpname`, `hi_rpdept`, `hi_rpvhead`, `hi_priority`, `hi_duedate`,`hi_lastupdatedt`,`hi_file`,`hi_srcofhitomi`,`hi_status`, `hi_created_on`, `hi_created_by`)VALUES ('$hid','','$hi_tools','$hi_desc', '','$hi_pid','$hi_spid', '$hi_raname','$hi_radept','$hi_ravhead', '','','', '$hi_priority','$hi_duedate','$created_on','','$hi_srcofhitomi','0','$created_on', '$empid')";
    $sql = mysqli_query($con, $query);
    $id = $con->insert_id;
    $resultpv = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$empid'");
    $fetchpv = mysqli_fetch_object($resultpv);
    $ename = $fetchpv->fullname;

    $resultd = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_id = '$hid' ");
    $fetchd = mysqli_fetch_object($resultd);
    $hikey = $fetchd->hi_key;

    $msg = $ename . "Created a HI TOMI  Under - " . $hikey . "";
    $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`) VALUES (NULL,'$id','$msg','0',' $created_on','$empid')";
    $sqls = mysqli_query($con, $querys);
    $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`) VALUES (NULL,'$hid','$msg','0',' $created_on','$empid')";
    $sqls = mysqli_query($con, $querys);
    $num = rand(000, 999);
    $key = "HI_" . $id . "_" . $num;
    $querys = "UPDATE `hi_tomi_details` SET `hi_key`= '$key'  WHERE hi_id = '$id'";
    $sqls = mysqli_query($con, $querys);
    $attachment = array();
    foreach($_FILES['hi_file']['name'] as $i => $file ){
    $file_name1 = $_FILES['hi_file']['name'][$i];
    $file_size1 = $_FILES['hi_file']['size'][$i];
    $file_tmp1 = $_FILES['hi_file']['tmp_name'][$i];
    $file_type1 = $_FILES['hi_file']['type'][$i];
    $file_ext1 = strtolower(end(explode('.', $_FILES['hi_file']['name'][$i])));
    $extensions = array("jpeg", "jpg", "png", "pdf", "docx", "xlsx");
   if ((in_array($file_ext1, $extensions) === true) && ($file_size1 < 20971520)) {
    move_uploaded_file($file_tmp1, "uploads/" . $file_name1);
    $attachment[] = $file_name1;
    }
}
    $nfile = implode(",", $attachment);
    $queryf = "UPDATE `hi_tomi_details` SET `hi_file`= '$nfile'  WHERE hi_id = '$id'";
    $sqlf = mysqli_query($con, $queryf);
    foreach($_POST['hi_rpname'] as  $resperson){
        $queryr = "INSERT INTO `hi_tomi_resperson_data`(`hir_parentid`, `hir_key`, `hir_respersonid`, `hir_status`, `hir_created_on`, `hir_created_by`) VALUES ('$id','$key','$resperson',0,'$created_on', '$empid')";
        $sqlr = mysqli_query($con, $queryr);
    }

    if ($sql) {
         /* sub task notification */
         $recvempid = array();
         $recvempname = array();
         foreach($_POST['hi_rpname'] as  $respersonid){
         $respval = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$respersonid'");
         $fetchresp = mysqli_fetch_object($respval);
         $respempname = $fetchresp->fullname;

       if($fetchresp->mstr_ref_id == 0){
         $resultdpt = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`  where  emp_name = '$respersonid'");
        }elseif($fetchresp->mstr_ref_id != 0){
         $resultdpt = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`  where   emp_name = '$respempname'");
        }
         $fetchdpt = mysqli_fetch_object($resultdpt);
         $recvempid[] = $fetchdpt->dept_head;

         $recvempname[] = $respempname;
         $recvempid[] = $respersonid;
         }
         $recvempid[] =$hi_raname;
         $resppersonname = implode(",", $recvempname);
         $fstemployeeid = implode(",", ($recvempid));
         $fstnotificationmsg = "Sub Task :".$key." created  under task :".$hikey." ,  raised by :  ".$raisername." ,created by ".$ename." and responsible persons are: ".$resppersonname."";//notification msg .
     sendWfnotification($con, $fstnotificationmsg, $id, "HITOMI", '', '', $fstemployeeid, "hitomi/view-hitomi.php?id=".$id."&tab=all_assigned_tome", $empid);
         /* notification End */
    //    header("Location:all_hitomi.php?msg=" . $msg);

        $msg = 0;
    }else{
        $msg = 1;
    }
}
	echo $msg;
?>