<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  $fr_data = $_POST['fr_date'];
  $u_id = $_POST['name_s'];
  $todata = $_POST['todate'];
   ?>
   										<?php
for (($x = $fr_data); $x <= $todata ; $x++) {
	?>		

<tr> 
                                     
									 <td><?php echo $x; ?></td> 
<td>
	<?php
						
						$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
						nxt_date < '$x' AND follow_up_by = '$u_id' AND status_update != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
						nxt_date < '$x' AND follow_up_by = '$u_id' AND status_update != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
nxt_date = '$x' AND follow_up_by = '$u_id' AND `status_update` != 1");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
nxt_date = '$x' AND follow_up_by = '$u_id' AND `status_update` != 1");
 $f_prj_of = mysqli_num_rows($prj_of);
 $t_o = ($f_prj_bn + $f_prj_of);
 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
status_update = 1 AND follow_up_by = '$u_id' AND nxt_date = '$x'");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
status_update = 1 AND follow_up_by = '$u_id' AND nxt_date = '$x'");
 $f_prj_of = mysqli_num_rows($prj_of);
 $t_o = ($f_prj_bn + $f_prj_of);
 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
nxt_date = '$x' AND follow_up_by = '$u_id' AND status_update != 1");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
nxt_date = '$x' AND follow_up_by = '$u_id' AND status_update != 1");
 $f_prj_of = mysqli_num_rows($prj_of);
 $t_o = ($f_prj_bn + $f_prj_of);
 echo $t_o;
?>
</td>
<td>
<a href="dwc_person_report.php?date=<?php echo $x;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
</td>
									
										</tr> 
										<?php }?>
										<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: prs_report2_ajax.php
            # About Page: Person wish Telecaller report search.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-28 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->