<?php require_once('../auth.php');?>
<?php require_once('../config.php'); ?>
<script>
$(document).ready(function(){
    $('table tr.point').click(function(){
        window.location = $(this).attr('src');
        return false;
    });
});
</script>
<?php
  
  $lavel = $_POST['lavel'];
  $state = $_POST['state'];
  $dist = $_POST['dist'];
  $name = $_POST['name_search'];
  $block = $_POST['block'];
  $gp = $_POST['gp'];
  $village = $_POST['village'];
  $habi = $_POST['habi'];
  $name = $_POST['name_search'];
  $project = $_POST['project'];
  $sub_project = $_POST['sub_project'];
  ?>
   <table class="table table-striped">
    <tr> 

<th>Sl No</th>

<th>Name
<th>
Project
</th>

<th>
Sub-Project
</th>

<th>
Level
</th>

<th>
State
</th>

<th>
District
</th>

<th>
Block
</th>

<th>
GP
</th>

<th>
Village
</th>

<th>
Habitat
</th>

<th>ASSIGNED DATE</th>

<th>NO OF Follow up</th>

</tr> 
  <?php
  $query = "SELECT x.* FROM main_officer_contact x";
  if($project)
  {
  $query.=" WHERE x.project_id =".$project." AND x.assign_status = 1 GROUP BY x.id";
  print_r($query);
  $data = mysqli_query($con,$query);
  }
  else if($state){
     $query.=" WHERE x.state_id =".$state." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
  }
  else if($lavel)
  {
  $query.=" WHERE x.position_id =".$lavel." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($dist)
  {
  $query.=" WHERE x.dist_id =".$dist." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($block)
  {
  $query.=" WHERE x.block_id =".$block." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($gp)
  {
  $query.=" WHERE x.gp_id =".$gp." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($village)
  {
  $query.=" WHERE x.vill_id =".$village." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($habi)
  {
  $query.=" WHERE x.habi_id =".$habi." AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($name)
  {
  $query.=" WHERE x.name LIKE '%$name%' AND x.assign_status = 1 GROUP BY x.id";
   $data = mysqli_query($con,$query);
  }
  else if($sub_project)
  {
    $query.=" WHERE x.sub_project_id =".$sub_project." AND x.assign_status = 1 GROUP BY x.id";
    $data = mysqli_query($con,$query);
  }
  else if($lavel or $state or $dist or $block or $gp or $village or $habi
  or $name or $project or $sub_project)
  {
    $query.="WHERE x.position =".$lavel."or x.state_id =".$state."or x.dist_id =".$dist.
    "or x.block_id =".$block."or x.gp_id =".$gp."or x.vill_id =".$village.
    "or x.habi_id =".$habi."x.name LIKE '%$name%'";
   $data = mysqli_query($con,$query);
  }
  ?>
  <?php
  $i =1;
  while($fetchc=mysqli_fetch_object($data))
   

{
?>
									<tr class="point" src="co_o_report2.php?off_id=<?php echo $fetchc->id;?>"> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetchc->name ;?></td>
<td>
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetchc->project_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                               
												
                                                </td> 
                                              
                                              <td>
                                              <?php 
                          $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetchc->sub_project_id."'AND status='1'");

                           $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                           echo $f_subprj_name->spname;
                           ?>
                                              </td>

<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM main_position_master WHERE id=$fetchc->position_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->position_name ;?>  
</td> 

<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_state WHERE id=$fetchc->state_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->sname ;?> 
</td>

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_district WHERE id=$fetchc->dist_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->distname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_block WHERE id=$fetchc->block_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->blockname;

?></td>
<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id=$fetchc->gp_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->gpname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_village WHERE id=$fetchc->vill_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->villagename;  ?></td> 
<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_habitat WHERE id=$fetchc->habi_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->habitatname;  ?>   
</td>

<td>
    <?php echo $fetchc->created_on ;?>
</td>

<td>
    <?php  $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE off_id = $fetchc->id");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;?>
</td>
							  
</tr> 

								<?php $i++; } ?>
                </tbody>

</table>