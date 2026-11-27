<?php require_once('../config.php'); ?>

<?php
$filename = "Project_Report.csv";

$file = fopen($filename,"w");
    $lineData = array("Project","Sub_Project","Clint_Total","Clint_Scheduled","Clint_Comp","Clint_Overdue","Officers_Total","Officers_Scheduled","Officers_Comp","Officers_Overdue");
    fputcsv($file,$lineData);

    
    $gdate= $_POST['todate'];
    $u_id = $_POST['u_id'];
 

    $result = mysqli_query($con,"SELECT project_id,sub_project_id FROM main_project_flow_ben_history WHERE EXISTS 
    (SELECT id FROM main_project_flow_ben_history WHERE nxt_date = '$gdate' AND follow_up_by = $u_id) 
    UNION 
    SELECT project_id,sub_project_id FROM main_project_flow_contact_history WHERE EXISTS
     (SELECT id FROM main_project_flow_contact_history WHERE nxt_date = '$gdate' AND follow_up_by = $u_id)"); 
         
         while($fetch=mysqli_fetch_object($result))
       {

        
        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             $p = $f_prj_name->pname;

                             $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sub_project_id."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             $sp = $f_subprj_name->spname;

                         
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1);
                            $ct = $fetch1;
                        
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1); 
                            $cs = $fetch1;

//                               $resultqx= mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
//                               WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND nxt_date <= '$gdate' AND follow_up_by = $u_id GROUP BY ben_id;");
// $fetchx=mysqli_num_rows($resultqx);
// if($fetchx > 0){

//                                  $resultq = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
//                                  WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND nxt_date <= '$gdate' AND follow_up_by = $u_id GROUP BY ben_id;");
// $fetchq=mysqli_fetch_object($resultq);
          
//             if(($fetchq->unik_id) != ''){
//              $prj_bn = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish 
//              WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND assign_status = 1
//              AND oder_add_u_id = '$fetchq->unik_id';");
//               $f_prj_bn = mysqli_num_rows($prj_bn);
//                $cs = $f_prj_bn;  
//             }else{

//             }
//          }else{
//              $cs = 0;
//          }

                               $prj_bn_com = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                               WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                               AND sub_project_id = $fetch->sub_project_id AND status_update = 1;");
                                $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                                $cc = $f_prj_bn_com;

                                $prj_bn_ovr = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                                WHERE nxt_date > '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                                AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                                 $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                                 $co = $f_prj_bn_ovr;

                                //  $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                                //  WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id;");
                                //   $f_prj_of = mysqli_num_rows($prj_of);
                                //   $ot = $f_prj_of;
                                $prj_of = mysqli_query($con,"SELECT * FROM main_officer_contact 
                            WHERE  project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id;");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             $ot = $f_prj_of;

                                  $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                                  WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                                  AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                                   $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                                   $os = $f_prj_bn_sc;

                                   $prj_bn_com = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 1;");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             $oc = $f_prj_bn_com;

                             $prj_bn_ovr = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                             WHERE nxt_date > '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                             AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                              $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                              $ov = $f_prj_bn_ovr;

                         $lineData = array($p,$sp,$ct,$cs,$cc,$co,$ot,$os,$oc,$ov);
                            fputcsv($file,$lineData);   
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