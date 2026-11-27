<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  $from_date = $_POST['fr_date'];
  $u_id = $_POST['name_s'];
  $too_date = $_POST['todate'];
   ?>
   <?php
   if($from_date != '' && $too_date != '' && $u_id == ''){


    $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' 
    UNION 
    SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date'"); 
            
$i=1;
while($fetch=mysqli_fetch_object($result))
    {
?>
                                    <tr> 
                                    <td><?php echo $i;?></td>		
                                 <td><?php
$c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
$c_name = mysqli_fetch_object($c_name);
echo $c_name->fullname;

                                 ?></td>
                                 <td>

                                 <?php
                    
                    $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     echo $t_o;
?>
                                 </td>
                                 <td>
                                 <?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     echo $t_o;
?>
                                 </td>
                                 <td>
                                 <?php
$prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                     $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                     $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                     $f_prj_of_c = mysqli_num_rows($prj_of_c);
                     $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                     echo $t_o_c;
?>
                                 </td>
                                 <td>
                                 <?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_bn = mysqli_num_rows($prj_bn);
                     $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                    nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                     $f_prj_of = mysqli_num_rows($prj_of);
                     $t_o = ($f_prj_bn + $f_prj_of);
                     echo $t_o;
?>
                                 </td>
                                 <td>
                                 <a href="prs_report2.php?u_id=<?php echo $fetch->follow_up_by;?>"
style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
                                 </td>
                                 
                                    </tr> 
<?php $i++; } ?>



   <?php }else if($from_date != '' && $too_date != '' && $u_id != ''){


$result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $u_id
UNION 
SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $u_id"); 
        
$i=1;
while($fetch=mysqli_fetch_object($result))
{
?>
                                <tr> 
                                <td><?php echo $i;?></td>		
                             <td><?php
$c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
$c_name = mysqli_fetch_object($c_name);
echo $c_name->fullname;

                             ?></td>
                             <td>

                             <?php
                
                $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                 $f_prj_bn = mysqli_num_rows($prj_bn);
                 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                 $f_prj_of = mysqli_num_rows($prj_of);
                 $t_o = ($f_prj_bn + $f_prj_of);
                 echo $t_o;
?>
                             </td>
                             <td>
                             <?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                 $f_prj_bn = mysqli_num_rows($prj_bn);
                 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
                 $f_prj_of = mysqli_num_rows($prj_of);
                 $t_o = ($f_prj_bn + $f_prj_of);
                 echo $t_o;
?>
                             </td>
                             <td>
                             <?php
$prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                `status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND nxt_date BETWEEN '$from_date' AND '$too_date'");
                 $f_prj_of_c = mysqli_num_rows($prj_of_c);
                 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
                 echo $t_o_c;
?>
                             </td>
                             <td>
                             <?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                 $f_prj_bn = mysqli_num_rows($prj_bn);
                 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
                 $f_prj_of = mysqli_num_rows($prj_of);
                 $t_o = ($f_prj_bn + $f_prj_of);
                 echo $t_o;
?>
                             </td>
                             <td>
                             <a href="prs_report2.php?u_id=<?php echo $fetch->follow_up_by;?>"
style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
                             </td>
                             
                                </tr> 
<?php $i++; } ?>


 <?php  }
   ?>
   <!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: prs_report1_ajax.php
            # About Page: Person wish Telecaller report search.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-29 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->