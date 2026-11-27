<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['project_id'])) {
  $id = $_POST['project_id']; ?>

  <label for="sub_project">Sub Project</label>
  <select name="sub_project" id="sub_project" class="form-control">

    <option value="">--Select-Sub-Project--</option>
    <?php
    $sub_project = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `pid` = '$id' AND `status`='1'");
    while ($sub_project_name = mysqli_fetch_object($sub_project)) {
      echo "<option value='" . $sub_project_name->id . "'>" . $sub_project_name->spname . "</option>";
    }
    ?>
  </select>
<?php
}
?>
<!-- Edit -->

<?php
if (isset($_POST['proj_id'])) {
  $project_id = $_POST['proj_id']; ?>
  <label for="sub_project">Sub Project</label>
  <select name="sub_project" id="sub_project" class="form-control">
    <option value="">--Select-Sub-Project--</option>
  <?php
  $query = "SELECT id, spname FROM prj_subproject WHERE  `pid` = '$project_id' AND `status`='1'";
  $result = mysqli_query($con, $query);

  while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['id'] . '">' . $row['spname'] . '</option>';
  }
   ?>
  </select>
<?php
}
?>