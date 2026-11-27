<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>

<?php
  
  $lavel = $_POST['lavel'];
  $state = $_POST['state'];
  $dist = $_POST['dist'];
  $name = $_POST['name'];
  if($lavel != '' && $state == '' && $dist == '' && $name == ''){ ?>
  <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_position_master.id = $lavel");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel == '' && $state != '' && $dist == '' && $name == ''){ ?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE prj_state.id = $state");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel == '' && $state == '' && $dist != '' && $name == ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE prj_district.id = $dist");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel == '' && $state == '' && $dist == '' && $name != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_add_official_contacts.name LIKE '%$name%'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state != '' && $dist != '' && $name != ''){?> 
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE prj_district.id = $dist
   AND main_position_master.id = $lavel AND  prj_state.id = $state AND main_add_official_contacts.name LIKE '%$name%'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state != '' && $dist == '' && $name == ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_position_master.id = $lavel
   AND  prj_state.id = $state");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state != '' && $dist != '' && $name == ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_position_master.id = $lavel
   AND  prj_state.id = $state AND prj_district.id = $dist");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
<?php }else if($lavel == '' && $state == '' && $dist == '' && $name == ''){?>

<?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0)");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state != '' && $dist == '' && $name != ''){?>  
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE  main_position_master.id = $lavel 
   AND  prj_state.id = $state AND main_add_official_contacts.name LIKE '%$name%'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state != '' && $dist != '' && $name == ''){?> 
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE  main_position_master.id = $lavel 
   AND  prj_state.id = $state AND prj_district.id = $dist");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel == '' && $state != '' && $dist != '' && $name == ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE prj_state.id = $state AND prj_district.id = $dist");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state == '' && $dist != '' && $name == ''){?> 
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_position_master.id = $lavel AND prj_district.id = $dist");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel != '' && $state == '' && $dist == '' && $name != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE main_position_master.id = $lavel AND main_add_official_contacts.name LIKE '%$name%'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }else if($lavel == '' && $state == '' && $dist != '' && $name != ''){?>
                                    <?php
  $data = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
  prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
  main_add_official_contacts_history.email AS new_email,
  main_add_official_contacts_history.contact AS new_contact,
  main_add_official_contacts_history.alt_contact AS new_alt_contact
  FROM
  ((((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
  LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
   main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
   AND main_add_official_contacts_history.status_list = 0) WHERE prj_district.id = $dist AND main_add_official_contacts.name LIKE '%$name%'");
  
  $i=1;

  while($fetch1=mysqli_fetch_object($data))

      {
?>



<tr> 

<!-- <td><?php echo $i; ?></td>  -->

<td><?php echo $fetch1->id; ?></td> 



<!-- <td><?php echo $fetch1->new_name;  ?></td>  -->
<td><?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_email;  ?></td>  -->
<td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_contact;  ?></td> -->
<td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "<b style='color:#0ea784'>Pending</b>";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<?php if(($_SESSION['ERP_SESS_ID'])== 577){echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</a>";}else{;}?>
</td>


							  
</tr> 

								<?php $i++; } ?>
                                <?php }?>