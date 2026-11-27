<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
  
  $contact_hv = $_POST['contact_hv'];
   ?>
  <?php
  $data = mysqli_query($con,"SELECT a.*  FROM main_officer_contact a 
  WHERE a.status = 1 AND a.caller_id = '$contact_hv'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr>

<td><input type="checkbox" name="update[<?php echo $fetch1->id; ?>]" class="form-check-input new" value="<?php echo $fetch1->id; ?>"></td>
<td><?php echo $i; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td> 

<td><?php if(($fetch1->alt_contact) != ''){
if(($fetch1->alt_contact) == 'Select')
{ echo "No Record";}else{ echo $fetch1->alt_contact;} }?></td>
<!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->

			</tr>				  


								<?php $i++; }?>



  
                                