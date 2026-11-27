<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['approvedata'])){
	$approve_id = $_POST['approve_id'];
	$approve_by = $_SESSION['ERP_SESS_ID'];

$data_approve = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
			while($row1=mysqli_fetch_array($data_approve)){
				$name_old = $row1['name'];
				$email_old = $row1['email'];
				$contact_old = $row1['contact'];
				$alt_contact_old = $row1['alt_contact'];
				$created_on = $row1['created_on']; 
			}
			

 $query2_update_list="UPDATE `main_add_official_contacts_history` SET `status_list` = '1'  WHERE `contact_h_id`='$approve_id'";

 $sql2 = mysqli_query($con , $query2_update_list);

 $query2_update="UPDATE `main_add_official_contacts_history` SET `status` = '1',`status_list` = 0 WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
			AND `contact_h_id`='$approve_id'";

 $sql2 = mysqli_query($con , $query2_update);

$query3="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 1 WHERE `id`='$approve_id'";

$sql3 = mysqli_query($con , $query3);
if($sql3) {
  $msg="Approved Successfully.";
  
  }
}
?>

<?php
if(isset($_POST['rejectdata'])){
	$approve_id = $_POST['reject_id'];
	$approve_by = $_SESSION['ERP_SESS_ID'];
    $update_on = date('Y-m-d H:i:s');
	$data_reject = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
	while($row1=mysqli_fetch_array($data_reject)){
		$name_old = $row1['name'];
		$email_old = $row1['email'];
		$contact_old = $row1['contact'];
		$alt_contact_old = $row1['alt_contact'];
		$created_on = $row1['created_on']; 
	}
	$query2_reject="UPDATE `main_add_official_contacts_history` SET `status` = '3',`end_date` = '$update_on'  WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
	AND `contact_h_id`='$approve_id'";

$sql2 = mysqli_query($con , $query2_reject);


// $query2_reject1="UPDATE `main_add_official_contacts_history` SET `status` = '1',`status_list` = 0 WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
// 			AND `contact_h_id`='$approve_id'";

//  $sql6 = mysqli_query($con , $query2_reject1);

	$query4="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 3 WHERE `id`='$approve_id'";
$sql4 = mysqli_query($con , $query4);
if($sql4) {
  $msg="Reject Successfully."; 
  
  }
}
?>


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
  <?php
  $query = ("SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname
  FROM
  (((((((`main_add_official_contacts`
  LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
  LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
  LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
  LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
  LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
  LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
  LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id)");
  if($state){
     $query.='WHERE prj_state.id ='.$state;
     $data = mysqli_query($con,$query);
  }
  else if($lavel)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND main_position_master.id ='.$lavel;
   $data = mysqli_query($con,$query);
  }
  else if($dist)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND prj_district.id ='.$dist;
   $data = mysqli_query($con,$query);
  }
  else if($block)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND prj_block.id ='.$block;
   $data = mysqli_query($con,$query);
  }
  else if($gp)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND prj_gpanchayat.id ='.$gp;
   $data = mysqli_query($con,$query);
  }
  else if($village)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND prj_village.id ='.$village;
   $data = mysqli_query($con,$query);
  }
  else if($habi)
  {
  $query.='WHERE main_add_official_contacts.status = 2 AND prj_habitat.id ='.$habi;
   $data = mysqli_query($con,$query);
  }
  else if($name)
  {
  $query.="WHERE main_add_official_contacts.status = 2 AND main_add_official_contacts.name LIKE '%$name%'";
   $data = mysqli_query($con,$query);
  }
  else if($contact)
  {
  $query.="WHERE main_add_official_contacts.status = 2 AND main_add_official_contacts.contact LIKE '%$contact%'";
   $data = mysqli_query($con,$query);
  }
  else if($alt_number)
  {
  $query.="WHERE main_add_official_contacts.status = 2 AND main_add_official_contacts.alt_contact LIKE '%$alt_number%'";
   $data = mysqli_query($con,$query);
  }
  else if($email)
  {
  $query.="WHERE main_add_official_contacts.status = 2 AND main_add_official_contacts.email LIKE '%$email%'";
   $data = mysqli_query($con,$query);
  }
  else if($lavel or $state or $dist or $block or $gp or $village or $habi
  or $name or $contact or $contact or $alt_number or $email)
  {
  $query.="WHERE main_add_official_contacts.status = 2 AND main_position_master.id =".$lavel."or prj_state.id =".$state."or prj_district.id =".$dist.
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

<td><?php echo $i; ?></td> 

<td style="visibility:hidden;"><?php echo $fetch1->id; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<td><?php if(($fetch1->alt_contact) != ''){ echo $fetch1->alt_contact;}else{ echo "No Record";}?></td>

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<form name='search' method='post'>
<input type="hidden" id="approve_id" name="approve_id" value="<?php echo $fetch1->id; ?>">
<button class='btn btn-success btn-xs' type="submit" name="approvedata">Approve</button>
</form>
<button class='btn btn-danger btn-xs reject' value="<?php echo $fetch1->id; ?>">Reject</button>
</td>


                              
</tr> 



								<?php $i++; } ?>




                                <!-- Reject POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="rejectmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST" action = "ac_view_ajax_pending.php">

                    <div class="modal-body">

                        <input type="hidden" name="reject_id" id="reject_id">
                      <b>Do You Want To Reject This Contact?</b>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reject').on('click', function () {

                $('#rejectmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#reject_id').val(data[1]);
                
            });
        });
    </script>		
 <!-- Approve POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approvemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST" action ="ac_view_ajax_pending.php">

                    <div class="modal-body">

                        <input type="hidden" name="approve_id" id="approve_id">
                      <b>Do You Want To Approve This Contact?</b>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve').on('click', function () {

                $('#approvemodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#approve_id').val(data[1]);
                
            });
        });
    </script>				
