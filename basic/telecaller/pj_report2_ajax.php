<?php require_once('../config.php'); ?>

<?php
$filename = "Project_wise_Calling_Report2.csv";

$file = fopen($filename,"w");
$lineData = array("Date","Clint_Total","Clint_Scheduled","Clint_Comp","Clint_Overdue","Officers_Total","Officers_Scheduled","Officers_Comp","Officers_Overdue");
    fputcsv($file,$lineData);

    $p_id = $_POST['p_id'];
    $sub_id = $_POST['sub_id'];
    
    $from_date =  date('Y-m-01');
    $too_date =  date('Y-m-t'); 
                                
    for ($x = (date('Y-m-01')); $x <= (date('Y-m-t')); $x++) {


$x;

$result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1"); 					
$fetch1=mysqli_num_rows($result1);
$ct = $fetch1;

$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                     nxt_date = '$x' AND `status_update` != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      $cs = $f_prj_bn;

                                      $prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                     status_update = 1 AND nxt_date <= '$x' AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      $cc = $f_prj_bn;

                                      $prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                      nxt_date < '$x' AND status_update != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                       $f_prj_bn = mysqli_num_rows($prj_bn);
                                       $co = $f_prj_bn;

                                       $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       $ot = $fetch1;

                                       $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                      nxt_date = '$x' AND `status_update` != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                       $f_prj_of = mysqli_num_rows($prj_of);
                                       $os = $f_prj_of;

                                       $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                       status_update = 1 AND nxt_date <= '$x' AND project_id = $p_id AND sub_project_id = $sub_id");
                                        $f_prj_of = mysqli_num_rows($prj_of);
                                        $oc = $f_prj_of;

                                        $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                        nxt_date < '$x' AND status_update != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                         $f_prj_of = mysqli_num_rows($prj_of);
                                         $ov = $f_prj_of;

                              $lineData = array($x,$ct,$cs,$cc,$co,$ot,$os,$oc,$ov);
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