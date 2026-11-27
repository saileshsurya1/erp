<?php require_once('../config.php'); ?>

<?php
$filename = "Date_wise_Person_Calling_Report.csv";

$file = fopen($filename,"w");
    $lineData = array("Persons","Overdue","Scheduled","Comp","Pending");
    fputcsv($file,$lineData);

    
    $name_s = $_POST['name_s'];
    $gdate = $_POST['fr_date'];
   if($name_s != '' && $gdate != ''){
    $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' AND follow_up_by = $name_s 
    UNION 
    SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate' AND follow_up_by = $name_s"); 
         
         while($fetch=mysqli_fetch_object($result))
       {

        
        $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
                                         $c_name = mysqli_fetch_object($c_name);
                                         $name = $c_name->fullname;

                                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $ov = $t_o;

                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $sc = $t_o;

                         $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
						 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_of_c = mysqli_num_rows($prj_of_c);
						 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
						 $co = $t_o_c;

                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $pen = $t_o;

                         $lineData = array($name,$ov,$sc,$co,$pen);
                            fputcsv($file,$lineData);   
       }
    }else if($name_s == '' && $gdate != ''){

        $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' 
    UNION 
    SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate'"); 
         
         while($fetch=mysqli_fetch_object($result))
       {

        
        $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
                                         $c_name = mysqli_fetch_object($c_name);
                                         $name = $c_name->fullname;

                                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $ov = $t_o;

                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $sc = $t_o;

                         $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
						 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_of_c = mysqli_num_rows($prj_of_c);
						 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
						 $co = $t_o_c;

                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $pen = $t_o;

                         $lineData = array($name,$ov,$sc,$co,$pen);
                            fputcsv($file,$lineData); 

    }
}
 
fclose($file); 

	


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
?>