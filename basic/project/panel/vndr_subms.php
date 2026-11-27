

<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['bms']))
{
$id = $_POST['bms']; ?>

<label for="subbms">SUB BMS</label>
<option value="">--Select--</option>
<?php
 // echo "SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' AND y.`id`='$id'";exit;
$sub_project = mysqli_query($con,"SELECT x.`unique_id`,y.*,z.* ,y.`id` as yid,z.`id` as zid FROM `prj_manpower_tow_rate` x,`prj_bms_work_mstr_rate` y,`prj_sub_bms_rate` z WHERE x.`unique_id`=y.`unique_id` AND y.`id`= z.`main_bms_id` AND z.`bms_type`='Work' AND y.`id`='$id'");
while($sub_project_name = mysqli_fetch_object($sub_project))
{
  echo "<option value='".$sub_project_name->zid."'>".$sub_project_name->sub_bms."</option>";
}
?>
<?php
}

?>
  <script type="text/javascript">
  $(document).ready(function () {
      $('#subbms').selectize({
          sortField: 'text'
      });
  });
</script>