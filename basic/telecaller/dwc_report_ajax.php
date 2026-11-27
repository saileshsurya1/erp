<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  
  $todate = $_POST['todate'];
  $fr_date = $_POST['fr_date'];
  $name_s = $_POST['name_s'];
   ?>
  <?php
  if($name_s == '' && $fr_date != '' && $todate != ''){
  
  for (($x = ($fr_date)); $x <= ($todate); $x++) {

?>

<tr> 
                                     
									 <td><?php echo $x; ?></td> 
<td>
	<?php
						
						$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` < '$x' AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o
	?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$x'  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND nxt_date = '$x'");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND nxt_date = '$x'");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o
?>
</td>
<td>
<a href="dwc_person_report.php?date=<?php echo $x;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
</td>
									
										</tr> 			  


								<?php } }?>

                                <?php
                            if($name_s != '' && $fr_date != '' && $todate != ''){
                                
                                for (($x = ($fr_date)); $x <= ($todate); $x++) {

                                ?>

<tr> 
                                     
									 <td><?php echo $x; ?></td> 
<td>
	<?php
						
						$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
						nxt_date < '$x' AND follow_up_by = '$name_s' AND status_update != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
						nxt_date < '$x' AND follow_up_by = '$name_s' AND status_update != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
nxt_date = '$x' AND follow_up_by = '$name_s' AND `status_update` != 1");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
nxt_date = '$x' AND follow_up_by = '$name_s' AND `status_update` != 1");
 $f_prj_of = mysqli_num_rows($prj_of);
 $t_o = ($f_prj_bn + $f_prj_of);
 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
status_update = 1 AND follow_up_by = '$name_s' AND nxt_date = '$x'");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
status_update = 1 AND follow_up_by = '$name_s' AND nxt_date = '$x'");
 $f_prj_of = mysqli_num_rows($prj_of);
 $t_o = ($f_prj_bn + $f_prj_of);
 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
nxt_date = '$x' AND follow_up_by = '$name_s' AND status_update != 1");
 $f_prj_bn = mysqli_num_rows($prj_bn);
 $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
nxt_date = '$x' AND follow_up_by = '$name_s' AND status_update != 1");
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



<?php } }?>

  
                                