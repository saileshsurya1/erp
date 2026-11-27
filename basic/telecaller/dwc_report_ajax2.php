<?php require_once('../config.php'); ?>

<?php
$filename = "Date_wise_Calling_Report.csv";

$file = fopen($filename,"w");
    $lineData = array("Date","Overdue","Scheduled","Comp,Pending");
    fputcsv($file,$lineData);

    $todate = $_POST['todate'];
    $fr_date = $_POST['fr_date'];
    $name_s = $_POST['name_s'];
    
    if($name_s == '' && $fr_date != '' && $todate != ''){
  
        for (($x = ($fr_date)); $x <= ($todate); $x++) {

            $x;

            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
            `nxt_date` < '$x' AND `status_update` != 1");
             $f_prj_bn = mysqli_num_rows($prj_bn);
             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
            `nxt_date` < '$x' AND `status_update` != 1");
             $f_prj_of = mysqli_num_rows($prj_of);
             $t_o = ($f_prj_bn + $f_prj_of);
             $od = $t_o;

             $prj_bn_s = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_bn_s = mysqli_num_rows($prj_bn_s);
						 $prj_of_s = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_of_s = mysqli_num_rows($prj_of_s);
						 $t_o_s = ($f_prj_bn_s + $f_prj_of_s);
						 $sc = $t_o_s;

                         $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                         `status_update` = 1 AND nxt_date = '$x'");
                          $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                          $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                         `status_update` = 1 AND nxt_date = '$x'");
                          $f_prj_of_c = mysqli_num_rows($prj_of_c);
                          $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                          $comp = $t_o_c;

                          $prj_bn_p = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                          `nxt_date` = '$x' AND `status_update` != 1");
                           $f_prj_bn_p = mysqli_num_rows($prj_bn_p);
                           $prj_of_p = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                          `nxt_date` = '$x' AND `status_update` != 1");
                           $f_prj_of_p = mysqli_num_rows($prj_of_p);
                           $t_o_p = ($f_prj_bn_p + $f_prj_of_p);
                           $pn = $t_o_p;

                          $lineData = array($x,$od,$sc,$comp,$pn);
                          fputcsv($file,$lineData);                                   
        }
       
        
    }
   else if($name_s != '' && $fr_date != '' && $todate != ''){
                                
        for (($x = ($fr_date)); $x <= ($todate); $x++) {

 $x;

 $prj_bn = mysqli_query($con,"SELECT x.* FROM main_project_flow_ben_history x WHERE
						x.nxt_date < '$x' AND x.follow_up_by = '$name_s' AND x.status_update != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT x.*,y.* FROM main_project_flow_contact_history x WHERE
						x.nxt_date < '$x' AND x.follow_up_by = '$name_s' AND x.status_update != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 $od = $t_o;

                            $prj_bn_s = mysqli_query($con,"SELECT x.* FROM main_project_flow_ben_history x WHERE
                            x.nxt_date = '$x' AND x.follow_up_by = '$name_s' AND `status_update` != 1");
                            $f_prj_bn_s = mysqli_num_rows($prj_bn_s);
                            $prj_of_s = mysqli_query($con,"SELECT x.* FROM main_project_flow_contact_history x WHERE
                            x.nxt_date = '$x' AND x.follow_up_by = '$name_s' AND `status_update` != 1");
                            $f_prj_of_s = mysqli_num_rows($prj_of_s);
                            $t_o_s = ($f_prj_bn_s + $f_prj_of_s);
                            $sc = $t_o_s;

                            $prj_bn_c = mysqli_query($con,"SELECT x.* FROM main_project_flow_ben_history x WHERE
                            x.status_update = 1 AND x.follow_up_by = '$name_s' AND nxt_date = '$x'");
                            $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                            $prj_of_c = mysqli_query($con,"SELECT x.* FROM main_project_flow_contact_history x WHERE
                            x.status_update = 1 AND x.follow_up_by = '$name_s' AND nxt_date = '$x'");
                            $f_prj_of_c = mysqli_num_rows($prj_of_c);
                            $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                            $comp = $t_o_c;

                            $prj_bn_p = mysqli_query($con,"SELECT x.* FROM main_project_flow_ben_history x WHERE
                            x.nxt_date = '$x' AND x.follow_up_by = '$name_s' AND x.status_update != 1");
                            $f_prj_bn_p = mysqli_num_rows($prj_bn_p);
                            $prj_of_p = mysqli_query($con,"SELECT x.* FROM main_project_flow_contact_history x WHERE
                            x.nxt_date = '$x' AND x.follow_up_by = '$name_s' AND x.status_update != 1");
                            $f_prj_of_s = mysqli_num_rows($prj_of_p);
                            $t_o_p = ($f_prj_bn_p + $f_prj_of_p);
                            $pn = $t_o_p;

                            $lineData = array($x,$od,$sc,$comp,$pn);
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