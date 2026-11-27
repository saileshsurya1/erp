
<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>
<?php
  $ben_hv = $_POST['beneficiary_hv'];
  $data1 = mysqli_query($con,"SELECT a.*  FROM main_ben_project_subject_wish a 
  WHERE a.status = 1 AND a.caller_id = '$ben_hv'");
  
  $i=1;

  while($fetch=mysqli_fetch_object($data1))

      {
?>




<tr>

<td><input type="checkbox" name="ben_update[<?php echo $fetch->id; ?>]" class="form-check-input old" value="<?php echo $fetch->id; ?>"></td>
<td><?php echo $i; ?></td> 



<td><?php echo $fetch->name;  ?></td> 

<td><?php echo $fetch->contact;  ?></td> 

<td><?php echo $fetch->alt_contact;  ?></td> 						  
      </tr>

								<?php $i++; } ?>