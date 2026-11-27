
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['m_id']))
{
$p_id = $_POST['m_id'];
$s_id = $_POST['m_d'];
$ide = $_POST['ide'];
 ?>

 <select name="mat_name[]" id="mat_name<?php echo $ide;?>" class="form-control sub_project" >

<option value="">--Select-Material--</option>

<?php

// foreach($arr as $key => $value)
// {
//  echo "<option>".$value."</option>";

// }
  $result = mysqli_query($con,"SELECT x.id as xid,y.material_name,z.*  FROM prj_order x,prj_material_info y,prj_material z WHERE x.project_name = '$p_id' AND  x.id = y.project_id AND y.sub_id = '$s_id' AND y.material_name = z.id"); 
   
                $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_material_add x,prj_material y WHERE x.project_id ='$p_id' AND x.subproject_id = '$s_id' AND x.material = y.id");
  // echo "<option>".print_r($arr)."</option>";

if($result > 0)
{
while($sub_project_name = mysqli_fetch_object($result))
{
  
  
  echo "<option value='".$sub_project_name->id."'>".$sub_project_name->material_name."</option>";

}
}
if($result1>0)
{
  while($material = mysqli_fetch_object($result1))
  {
  echo "<option value='".$material->id."'>".$material->material_name."</option>";
}
}

?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#mat_name<?php echo $ide;?>').selectize({
          sortField: 'text'
      });
  });
</script>



