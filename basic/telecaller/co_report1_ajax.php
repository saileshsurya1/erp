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
  <table class="table table-striped" id="all_request_table">
								

                <thead> 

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

<th>Unit</th>

<th>ASSIGNED DATE</th>

<th>NO OF FOLLOW UP</th>

</tr> 


</thead> 
<tbody>
  <?php
  $query = "SELECT x.* FROM main_ben_project_subject_wish x";
  if($project)
  {
  $query.=" WHERE x.project_id =".$project." AND x.assign_status = 1 GROUP BY x.id";
  $data = mysqli_query($con,$query);
  }
  else if($state){
     $query.=" WHERE x.state_id =".$state." AND x.assign_status = 1 GROUP BY x.id";
     $data = mysqli_query($con,$query);
  }
  else if($lavel)
  {
  $query.=" WHERE x.position LIKE '%$lavel%' AND x.assign_status = 1 GROUP BY x.id";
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
  while($fetch=mysqli_fetch_object($data))
   

{
?>
								<tr class="point" src="co_b_report2.php?ben_id=<?php echo $fetch->id;?>">

<td><?php echo $i; ?></td> 
<td><?php echo $fetch->name ;?></td>
<td>
<?php 
$prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
$f_prj_name = mysqli_fetch_object($prj_name);
echo $f_prj_name->pname;
?>
</td> 


</td> 

<td>
<?php 
$sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sub_project_id."'AND status='1'");

$f_subprj_name = mysqli_fetch_object($sub_prj_name);
echo $f_subprj_name->spname;
?>
</td>

<td><?php echo $fetch->position ;?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_state WHERE id=$fetch->state_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->sname ;?></td>

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_district WHERE id=$fetch->dist_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->distname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_block WHERE id=$fetch->block_id"); 					
$fetch1=mysqli_fetch_object($result1);

echo $fetch1->blockname;

?></td>
<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id=$fetch->gp_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->gpname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_village WHERE id=$fetch->vill_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->villagename;  ?></td> 
<td><?php echo $fetch->habi_id ;?></td>
<td>
<?php echo $fetch->units ;?>
</td>
<td>
<?php echo $fetch->created_on ;?>
</td>
<td>
<?php  $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
WHERE ben_id = $fetch->id");
$f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
echo $f_prj_bn_sc;?>
</td>
</tr>

<?php $i++; } ?>
</tbody>
</table>