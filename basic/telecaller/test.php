<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>
<?php
  
  $lavel = $_POST['lavel'];
  $state = $_POST['state'];
  $dist = $_POST['dist'];
  $name = $_POST['name'];
  $block = $_POST['block'];
  $gp = $_POST['gp'];
  $village = $_POST['village'];
  $habi = $_POST['habi'];
  $contact = $_POST['c_number'];
  $alt_number = $_POST['alt_cn'];
  $email = $_POST['email_search'];
  ?>
  
<table class="table table-striped" id="all_request_table">
								

								 		<thead> 

										 <tr> 

<th>Sl no.</th>

<!-- <th>Contact ID</th> -->



<th>Name</th>

<th>Email</th>

<th>Contact No</th>

<th>Alternative Contact No</th>

<th>Position</th>

<th>Level</th>

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<!-- <th>Created On</th>

<th>Status</th> -->

<th>Operations</th>

</tr> 

</thead> 
<tbody>
    <?php
  $query = ("SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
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
  if($state){
     $query.='WHERE prj_state.id ='.$state;
     $data = mysqli_query($con,$query);
  }
  else if($lavel)
  {
  $query.='WHERE main_position_master.id ='.$lavel;
   $data = mysqli_query($con,$query);
  }
  else if($dist)
  {
  $query.='WHERE prj_district.id ='.$dist;
   $data = mysqli_query($con,$query);
  }
  else if($block)
  {
  $query.='WHERE prj_block.id ='.$block;
   $data = mysqli_query($con,$query);
  }
  else if($gp)
  {
  $query.='WHERE prj_gpanchayat.id ='.$gp;
   $data = mysqli_query($con,$query);
  }
  else if($village)
  {
  $query.='WHERE prj_village.id ='.$village;
   $data = mysqli_query($con,$query);
  }
  else if($habi)
  {
  $query.='WHERE prj_habitat.id ='.$habi;
   $data = mysqli_query($con,$query);
  }
  else if($name)
  {
  $query.="WHERE main_add_official_contacts.name LIKE '%$name%'";
   $data = mysqli_query($con,$query);
  }
  else if($contact)
  {
  $query.="WHERE main_add_official_contacts.contact LIKE '%$contact%'";
   $data = mysqli_query($con,$query);
  }
  else if($alt_number)
  {
  $query.="WHERE main_add_official_contacts.alt_contact LIKE '%$alt_number%'";
   $data = mysqli_query($con,$query);
  }
  else if($email)
  {
  $query.="WHERE main_add_official_contacts.email LIKE '%$email%'";
   $data = mysqli_query($con,$query);
  }
  else if($lavel or $state or $dist or $block or $gp or $village or $habi
  or $name or $contact or $contact or $alt_number or $email)
  {
  $query.="WHERE main_position_master.id =".$lavel."or prj_state.id =".$state."or prj_district.id =".$dist.
  "or prj_block.id =".$block."or prj_gpanchayat.id =".$gp."or prj_village.id =".$village.
  "or prj_habitat.id =".$habi."main_add_official_contacts.name LIKE '%$name%' or 
  main_add_official_contacts.contact LIKE '%$contact%' or main_add_official_contacts.alt_contact LIKE '%$alt_number%'
  or main_add_official_contacts.email LIKE '%$email%'";
   $data = mysqli_query($con,$query);
  }
  else
  {
   $data = mysqli_query($con,$query);
  }
  ?>
  <?php
  $i =1;
  while($fetch1=mysqli_fetch_object($data))
   

{
?>



<tr>
<?php if(($fetch1->new_name) != ''){  ?>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){ echo $i;}else{ echo "";}?> -->
	<?php echo $i; ?>
</td> 

<!-- <td><?php echo $fetch1->id; ?></td>  -->



<td><?php echo $fetch1->new_name;  ?></td> 
<!-- <td>
	<?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "";}?>
</td> -->

<td><?php echo $fetch1->new_email;  ?></td> 
<!-- <td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "";}?></td> -->

<td><?php echo $fetch1->new_contact;  ?></td>
<!-- <td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "";}?></td> -->

<td><?php echo $fetch1->new_alt_contact;  ?></td> 
<!-- <td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "";}?></td> -->

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->position_name;}else{}?> -->
	<?php echo $fetch1->position_name;  ?>
</td> 

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->level;}else{}?> -->
	<?php echo $fetch1->level;  ?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->sname;}else{}?> -->
	<?php echo $fetch1->sname; ?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->distname;}else{}?> -->
	<?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "NA";}?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->blockname;}else{}?> -->
	<?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "NA";}?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->gpname;}else{}?> -->
	<?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "NA";}?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->villagename;}else{}?> -->
	<?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "NA";}?>
</td>

<td>
  <!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->habitatname;}else{}?> -->
	<?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "NA";}?>
</td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td>
	<?php 
	if(($fetch1->new_name) != ''){echo "<a href='view_contact.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>";}
	
	?>
<?php if(($_SESSION['ERP_SESS_ID'])== 34){?>
	<?php
	$data1 = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_add_official_contacts_history WHERE `contact_h_id`='$fetch1->id'
	AND `status` = 2");
			while($row1=mysqli_fetch_array($data1)){
				$number = $row1['number'];
				
			}
			?>
<?php if($number == 0){ echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</button>";}else{;}?>
<?php };?>
</td>


		<?php }?>					  
</tr> 

								<?php $i++; } ?>
    </tbody>
</table>
