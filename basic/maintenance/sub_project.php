
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['s_id']))
{
$id = $_POST['s_id']; ?>

<label for="sub_project">Sub Project</label>
 <select name="sub_project" id="sub_project" class="form-control sub_project">

<option value="">--Select-Sub-Project--</option>

<?php
$join = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$id'AND status='1' ");
while($fetch_subproject = mysqli_fetch_object($join))
{
$arr[]=$fetch_subproject->subprj_id;
} 


$join2 = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE status='1' AND(`first_stage_approve`!='3' && `second_stage_approve`!='3' ) AND `project_id`=$id");
while($fetch_subproject2 = mysqli_fetch_object($join2))
{
$arr2[]=$fetch_subproject2->subproject_id;
}
// foreach($arr as $key => $value)
// {
//  echo "<option>".$value."</option>";

// }
$sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$id' AND `id`  NOT IN ( '" . implode( "', '" , $arr ) . "' ) AND `id`  NOT IN ( '" . implode( "', '" , $arr2 ) . "' ) AND status='1'");
  // echo "<option>".print_r($arr)."</option>";


while($sub_project_name = mysqli_fetch_object($sub_project))
{
  
  
  echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";

}


?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#sub_project').selectize({
          sortField: 'text'
      });
  });
</script>



