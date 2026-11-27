<?php require_once('../config.php'); ?>

<?php
$filename = "Person_wise_Calling_Report1.csv";

$file = fopen($filename,"w");
    $lineData = array("Sl_no","Person","Overdue","Scheduled","Comp","Pending");
    fputcsv($file,$lineData);

    $too_date = $_POST['todate'];
    $from_date = $_POST['fr_date'];
    $u_id = $_POST['name_s'];
    
  
                                
    if($from_date != '' && $too_date != '' && $u_id == ''){


        $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' 
        UNION 
        SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date'"); 
                
    $i=1;
    while($fetch=mysqli_fetch_object($result))
        {
    
                                        $i;

                                     
    $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
    $c_name = mysqli_fetch_object($c_name);
    $name = $c_name->fullname;
    
                                     
                                  
                        
                        $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                         $f_prj_bn = mysqli_num_rows($prj_bn);
                         $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                         $f_prj_of = mysqli_num_rows($prj_of);
                         $t_o = ($f_prj_bn + $f_prj_of);
                         $ov = $t_o;
    
                                     
    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                         $f_prj_bn = mysqli_num_rows($prj_bn);
                         $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                         $f_prj_of = mysqli_num_rows($prj_of);
                         $t_o = ($f_prj_bn + $f_prj_of);
                         $sc = $t_o;
    
    $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                        `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                         $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                         $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                        `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                         $f_prj_of_c = mysqli_num_rows($prj_of_c);
                         $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                         $co = $t_o_c;
    
    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                         $f_prj_bn = mysqli_num_rows($prj_bn);
                         $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                        nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                         $f_prj_of = mysqli_num_rows($prj_of);
                         $t_o = ($f_prj_bn + $f_prj_of);
                         $pe = $t_o;
    
                         $lineData = array($i,$name,$ov,$sc,$co,$pe);
                         fputcsv($file,$lineData);         
    
       } 
       

    }else if($from_date != '' && $too_date != '' && $u_id != ''){
    
    
    $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $u_id
    UNION 
    SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $u_id"); 
            
    $i=1;
    while($fetch=mysqli_fetch_object($result))
    {
   
                                   $i;

                                
    $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
    $c_name = mysqli_fetch_object($c_name);
    $name = $c_name->fullname;
    
                                
                    
                    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     $ov = $t_o;
    

    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     $sc = $t_o;
   

    $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                     $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                     $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                     $f_prj_of_c = mysqli_num_rows($prj_of_c);
                     $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                     $co = $t_o_c;
    
    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     $pe = $t_o;

                     $lineData = array($i,$name,$ov,$sc,$co,$pe);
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
            # Page Name: prs_report1_ajax2.php
            # About Page: Person wish Telecaller report download.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-29 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->