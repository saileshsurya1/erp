<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>
<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>



<?php if(($_SESSION['ERP_SESS_ID']) == '272'){?>

<div class="table-responsive">
  <table class="table table-striped table-bordered" id="telecaller_table">
    <thead>
    <tr style="background:#e6f04ed1"> 

<th>Sl No</th>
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

<th>Created On</th>

<th>Operations</th>

</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
		
								$query = mysqli_query($con , "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname
								FROM
								(((((((`main_add_official_contacts`
								LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
								LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
								LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
								LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
								LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
								LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) WHERE main_add_official_contacts.status = 2 ORDER BY main_add_official_contacts.id DESC");
								 
										  
										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
										<tr> 

												<td><?php echo $i; ?></td> 

											

												

                                                <td><?php echo $fetch1->name;  ?></td> 

												<td><?php echo $fetch1->email;  ?></td> 
                                            
                                                <td><?php echo $fetch1->contact;  ?></td>

												<td><?php if(($fetch1->alt_contact) != ''){ echo $fetch1->alt_contact;}else{ echo "No Record";}?></td>
                                            
                                                <!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->
                                            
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

												<td>
												<?php if(($_SESSION['ERP_SESS_ID']) == 272){?>
                                                    <button class='btn btn-success btn-xs' id='approve_data' data-type="<?php echo $fetch1->id; ?>" onclick='approve_data(this)'>Approve</button>
                                                    <?php }?>
                                                <br>
												<?php if(($_SESSION['ERP_SESS_ID']) == 272){?>
                                                    <button class='btn btn-danger btn-xs' id='reject_data' data-type="<?php echo $fetch1->id; ?>" onclick='reject_data(this)'>Reject</button>
                                                    <?php }?>
											</td>

										
                                                                              
										</tr> 
                                        <?php $i++; } ?>

			
                                        </tbody>

                                        </table>
                                        <?php }else{?>
                                            <!-- <center><h3><b style="color:red">No Permission</b></h3></center> -->
                                            <?php }?>
                                        <input type="hidden" id="user_id" value="<?php echo $_SESSION['ERP_SESS_ID'] ?>">
                                        <script>    

function approve_data(id)

{
    
    if (confirm('Are you sure you want to Approve this Contact?')) {
var approve_data = id.getAttribute('data-type');
var user_id = $('#user_id').val();
console.log(approve_data);
$.ajax({

url:"telecaller/aprove.php",

data:{approve_data : approve_data,user_id:user_id},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>
<script>    

function reject_data(id)

{

if (confirm('Are you sure you want to Reject this Contact?')) {
var reject_data = id.getAttribute('data-type');
var user_id = $('#user_id').val();
$.ajax({
url:"telecaller/aprove.php",
data:{reject_data : reject_data,user_id:user_id},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}           

} 

</script>								