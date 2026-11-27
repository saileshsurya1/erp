<?php
  require_once('../config.php');
  require_once('../auth.php');
  //$selectedEmployees = $_POST['selectedEmployees'];

if(isset($_POST['add_cat_val'])) {
$add_cat_val = $_POST['add_cat_val'];
$cnt_ad = $_POST['get_hid'];
if($add_cat_val=="Department"){
?>
<div class="form-group">
  <label for="add_dept">Select Department</label>
  <select class="form-control add_dept<?php echo $cnt_ad;?>" name="add_dept[]" id="add_dept<?php echo $cnt_ad;?>" onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add_emp')" required>
      <option value="">-- Select --</option>
      <?php
        $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
        while ($rowmodule1 = mysqli_fetch_object($module11)) {
          echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
        }
        ?>
  </select>
  <div class="col-md-12" id="err_add_dept<?= $cnt_ad; ?>" style="display:none;" align="center">
      <strong class="text-danger" id="eadd_dept<?= $cnt_ad; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#add_dept<?php echo $cnt_ad;?>').select2();
</script>
<?php
}else{
?>
<div class="form-group">
  <label for="ad_emp_type">Employee Type</label>
  <select class="form-control ad_emp_type<?php echo $cnt_ad;?>" name="ad_emp_type[]" id="ad_emp_type<?php echo $cnt_ad;?>" onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add_emp')" required>
    <option value="">--- Select Employee Type ---</option>
    <option value="Office">OFFICE</option>
    <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_add_emp_type<?= $cnt_ad; ?>" style="display:none;" align="center">
  <strong class="text-danger" id="eadd_emp_type<?= $cnt_ad; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#ad_emp_type<?php echo $cnt_ad;?>').select2();
</script>
<?php
}
}

if(isset($_POST['edit_cat_val'])) {
$edit_cat_val = $_POST['edit_cat_val'];
$cnt_ed = $_POST['get_hid'];
if($edit_cat_val=="Department"){
?>
<div class="form-group">
  <label for="edit_dept">Select Department</label>
  <select class="form-control edit_dept<?php echo $cnt_ed;?>" name="edit_dept[]" id="edit_dept<?php echo $cnt_ed;?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit_emp')" required>
      <option value="">-- Select --</option>
      <?php
        $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
        while ($rowmodule1 = mysqli_fetch_object($module11)) {
          echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
        }
        ?>
  </select>
  <div class="col-md-12" id="err_edit_dept<?= $cnt_ed; ?>" style="display:none;" align="center">
      <strong class="text-danger" id="eedit_dept<?= $cnt_ed; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#edit_dept<?php echo $cnt_ed;?>').select2();
</script>
<?php
}else{
?>
<div class="form-group">
  <label for="edt_emp_type">Employee Type</label>
  <select class="form-control edt_emp_type<?php echo $cnt_ed;?>" name="edt_emp_type[]" id="edt_emp_type<?php echo $cnt_ed;?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit_emp')" required>
    <option value="">--- Select Employee Type ---</option>
    <option value="Office">OFFICE</option>
    <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_edit_emp_type<?= $cnt_ed; ?>" style="display:none;" align="center">
  <strong class="text-danger" id="eedit_emp_type<?= $cnt_ed; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#edit_emp_type<?php echo $cnt_ed;?>').select2();
</script>
<?php
}
}

if(isset($_POST['view_cat_val'])) {
$view_cat_val = $_POST['view_cat_val'];
$cnt_vw = $_POST['get_hid'];
if($view_cat_val=="Department"){
?>
<div class="form-group">
  <label for="view_dept">Select Department</label>
  <select class="form-control view_dept<?php echo $cnt_vw;?>" name="view_dept[]" id="view_dept<?php echo $cnt_vw;?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view_emp')" required>
      <option value="">-- Select --</option>
      <?php
        $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
        while ($rowmodule1 = mysqli_fetch_object($module11)) {
          echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
        }
        ?>
  </select>
  <div class="col-md-12" id="err_view_dept<?= $cnt_vw; ?>" style="display:none;" align="center">
      <strong class="text-danger" id="eview_dept<?= $cnt_vw; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#view_dept<?php echo $cnt_vw;?>').select2();
</script>
<?php
}else{
?>
<div class="form-group">
  <label for="viw_emp_type">Employee Type</label>
  <select class="form-control viw_emp_type<?php echo $cnt_vw;?>" name="viw_emp_type[]" id="viw_emp_type<?php echo $cnt_vw;?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view_emp')" required>
    <option value="">--- Select Employee Type ---</option>
    <option value="Office">OFFICE</option>
    <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_view_emp_type<?= $cnt_vw; ?>" style="display:none;" align="center">
  <strong class="text-danger" id="eview_emp_type<?= $cnt_vw; ?>"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#viw_emp_type<?php echo $cnt_vw;?>').select2();
</script>
<?php
}
}

if(isset($_POST['dwnld_cat_val'])) {
$dwnld_cat_val = $_POST['dwnld_cat_val'];
$cnt_dwn = $_POST['get_hid'];
if($dwnld_cat_val=="Department"){
?>
<div class="form-group">
  <label for="dwnld_dept">Select Department</label>
  <select class="form-control dwnld_dept<?php echo $cnt_dwn;?>" name="dwnld_dept[]" id="dwnld_dept<?php echo $cnt_dwn;?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld_emp')" required>
      <option value="">-- Select --</option>
      <?php
        $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
        while ($rowmodule1 = mysqli_fetch_object($module11)) {
          echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
        }
        ?>
  </select>
  <div class="col-md-12" id="err_dwnld_dept1" style="display:none;" align="center">
      <strong class="text-danger" id="edwnld_dept1"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#dwnld_dept<?php echo $cnt_dwn;?>').select2();
</script>
<?php
}else{
?>
<div class="form-group">
  <label for="dwld_emp_type">Employee Type</label>
  <select class="form-control dwld_emp_type<?php echo $cnt_dwn;?>" name="dwld_emp_type[]" id="dwld_emp_type<?php echo $cnt_dwn;?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld_emp')" required>
    <option value="">--- Select Employee Type ---</option>
    <option value="Office">OFFICE</option>
    <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_dwnld_emp_type1" style="display:none;" align="center">
  <strong class="text-danger" id="eview_dwnld_type1"></strong>
  </div>
</div>
<script type="text/javascript">
  $('#dwld_emp_type<?php echo $cnt_dwn;?>').select2();
</script>
<?php
}
}
?>
