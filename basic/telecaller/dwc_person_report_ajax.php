<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  $gdate = $_POST['fr_date'];
  $name_s = $_POST['name_s'];
   ?>
   <?php
   if($gdate != '' && $name_s != ''){
    $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date = '$gdate' AND follow_up_by = $name_s
        UNION 
        SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date = '$gdate' AND follow_up_by = $name_s"); 
  ?>
  <?php
  $i =1;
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
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
                                        </td> 
                                        <td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
						 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_of_c = mysqli_num_rows($prj_of_c);
						 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
						 echo $t_o_c;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
<a href="dwc_project_report.php?date=<?php echo $gdate;?>&u_id=<?php echo $fetch->follow_up_by;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
</td>                
										</tr> 
<?php $i++; } } else if($gdate != '' && $name_s == ''){?>

	<?php
	$result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' 
        UNION 
        SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate'"); 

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
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
                                        </td>
                                        <td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
						 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_of_c = mysqli_num_rows($prj_of_c);
						 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
						 echo $t_o_c;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
<a href="dwc_project_report.php?date=<?php echo $gdate;?>&u_id=<?php echo $fetch->follow_up_by;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
</td>                
										</tr> 
<?php } }?>