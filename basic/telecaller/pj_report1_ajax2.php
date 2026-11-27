<?php require_once('../config.php'); ?>

<?php
$filename = "Project_wise_Calling_Report1.csv";

$file = fopen($filename,"w");
$lineData = array("Sl_no","Project","Sub_Project","Clint_Total","Clint_Scheduled","Clint_Comp","Clint_Overdue","Officers_Total","Officers_Scheduled","Officers_Comp","Officers_Overdue");
    fputcsv($file,$lineData);

    $from_date = $_POST['fr_date'];
    $u_id = $_POST['name_s'];
    $too_date = $_POST['todate'];
    
  
                                
    if($from_date != '' && $too_date != '' && $u_id == ''){


        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
        WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.id"); 
                
    $i=1;
    while($fetch=mysqli_fetch_object($result))
        {

 $i;

 $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
 $f_prj_name = mysqli_fetch_object($prj_name);
 $pname = $f_prj_name->pname;

                            

 $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

 $f_subprj_name = mysqli_fetch_object($sub_prj_name);
 $sub_pname = $f_subprj_name->spname;

 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     $ct = $fetch1;

                                     $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             $cs = $f_prj_bn;

                             $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                           `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                           AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                            $cc = $f_prj_bn_c;

                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             $co = $f_prj_bn;

                             $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       $ot = $fetch1;

                                       $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                                       nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date = '$too_date'
                                       AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                                        $f_prj_of = mysqli_num_rows($prj_of);
                                        $os = $f_prj_of;

                                        $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                                        `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                                        AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                                         $f_prj_of_c = mysqli_num_rows($prj_of_c);
                                         $oc = $f_prj_of_c;

                                         $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                                         nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                                         AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                                          $f_prj_of = mysqli_num_rows($prj_of);
                                          $ov = $f_prj_of;

                            $lineData = array($i,$pname,$sub_pname,$ct,$cs,$cc,$co,$ot,$os,$oc,$ov);
                            fputcsv($file,$lineData); 
        }    
        }else if($from_date != '' && $too_date != '' && $u_id != ''){

            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND x.id = $u_id ORDER BY x.id"); 
        
$i=1;
while($fetch=mysqli_fetch_object($result))
{


$i;

$prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             $pname = $f_prj_name->pname;

                             $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             $sub_pname = $f_subprj_name->spname;

                             $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     $ct = $fetch1;

                                     $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                                     nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                                     AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      $cs = $f_prj_bn;

                                      $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                                      `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                                      AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                                       $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                                       $cc = $f_prj_bn_c;


                                       $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             $co = $f_prj_bn;

                             $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                             $fetch1=mysqli_num_rows($result1);
                             $ot = $fetch1;

                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              $os = $f_prj_of;

                              $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                              `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date <= '$too_date'
                              AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                               $f_prj_of_c = mysqli_num_rows($prj_of_c);
                               $oc = $f_prj_of_c;

                               $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND nxt_date <= '$too_date'
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              $ov = $f_prj_of;

                              $lineData = array($i,$pname,$sub_pname,$ct,$cs,$cc,$co,$ot,$os,$oc,$ov);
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
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: pj_report1_ajax2.php
            # About Page: Project wish Telecaller report download.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-10-08 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->