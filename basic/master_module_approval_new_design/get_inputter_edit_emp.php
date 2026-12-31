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
    <label for="add_dept">Department</label>
    <select class="form-control add_dept1" name="add_dept[]" id="add_dept<?= $cnt_ad; ?>" onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add')" required>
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
    $('#add_dept<?= $cnt_ad; ?>').select2();
  </script>
<?php
}else if($add_cat_val=="Employee"){
?>
<div class="form-group">
  <label for="add_emp_type<?= $cnt_ad; ?>">Employee Type</label>
  <select class="form-control add_emp_type" name="add_emp_type[]" id="add_emp_type<?= $cnt_ad; ?>" required onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add')">
      <option value="">--- Select Employee Type ---</option>
      <option value="Office">OFFICE</option>
      <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_add_emp_type<?= $cnt_ad; ?>" style="display:none;" align="center">
      <strong class="text-danger" id="eadd_emp_type<?= $cnt_ad; ?>"></strong>
  </div>
</div>

<?php
}}

?>
<?php
if(isset($_POST['edit_cat_val'])) {
$edit_cat_val = $_POST['edit_cat_val'];
$cnt_ed = $_POST['get_hid'];
if($edit_cat_val=="Department"){
?>
  <div class="form-group">
    <label for="add_dept">Department</label>
    <select class="form-control edit_dept<?= $cnt_ed; ?>" name="edit_dept[]" id="edit_dept<?= $cnt_ed; ?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit')" required>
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
    $('#edit_dept<?= $cnt_ed; ?>').select2();
  </script>
<?php
}else if($edit_cat_val=="Employee"){
?>
<div class="form-group">
  <label for="add_emp_type<?= $cnt_ed; ?>">Employee Type</label>
  <select class="form-control edit_emp_type<?= $cnt_ed; ?>" name="edit_emp_type[]" id="edit_emp_type<?= $cnt_ed; ?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit')" required>
      <option value="">--- Select Employee Type ---</option>
      <option value="Office">OFFICE</option>
      <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_edit_emp_type<?= $cnt_ed; ?>" style="display:none;" align="center">
        <strong class="text-danger" id="eedit_emp_type<?= $cnt_ed; ?>"></strong>
  </div>
</div>

<?php
}}

?>
<?php
if(isset($_POST['view_cat_val'])) {
$view_cat_val = $_POST['view_cat_val'];
$cnt_vw = $_POST['get_hid'];
if($view_cat_val=="Department"){
?>
  <div class="form-group">
    <label for="view_dept">Department</label>
    <select class="form-control view_dept<?= $cnt_vw; ?>" name="view_dept[]" id="view_dept<?= $cnt_vw; ?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view')" required>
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
    $('#view_dept<?= $cnt_vw; ?>').select2();
  </script>
<?php
}else if($view_cat_val=="Employee"){
?>
<div class="form-group">
  <label for="view_emp_type<?= $cnt_vw; ?>">Employee Type</label>
  <select class="form-control view_emp_type<?= $cnt_vw; ?>" name="view_emp_type[]" id="view_emp_type<?= $cnt_vw; ?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view')" required>
      <option value="">--- Select Employee Type ---</option>
      <option value="Office">OFFICE</option>
      <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_view_emp_type<?= $cnt_vw; ?>" style="display:none;" align="center">
        <strong class="text-danger" id="eview_emp_type<?= $cnt_vw; ?>"></strong>
  </div>
</div>

<?php
}}

?>
<?php
if(isset($_POST['dwnld_cat_val'])) {
$dwnld_cat_val = $_POST['dwnld_cat_val'];
$cnt_dwn = $_POST['get_hid'];
if($dwnld_cat_val=="Department"){
?>
  <div class="form-group">
    <label for="dwnld_dept">Department</label>
    <select class="form-control dwnld_dept<?= $cnt_dwn; ?>" name="dwnld_dept[]" id="dwnld_dept<?= $cnt_dwn; ?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld')" required>
    <option value="">-- Select --</option>
    <?php
    $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
    while ($rowmodule1 = mysqli_fetch_object($module11)) {
      echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
    }
    ?>
    </select>
    <div class="col-md-12" id="err_dwnld_dept<?= $cnt_dwn; ?>" style="display:none;" align="center">
        <strong class="text-danger" id="edwnld_dept<?= $cnt_dwn; ?>"></strong>
    </div>
  </div>
  <script type="text/javascript">
    $('#dwnld_dept<?= $cnt_dwn; ?>').select2();
  </script>
<?php
}else if($dwnld_cat_val=="Employee"){
?>
<div class="form-group">
  <label for="dwnld_emp_type<?= $cnt_dwn; ?>">Employee Type</label>
  <select class="form-control dwnld_emp_type<?= $cnt_dwn; ?>" name="dwnld_emp_type[]" id="dwnld_emp_type<?= $cnt_dwn; ?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld')" required>
      <option value="">--- Select Employee Type ---</option>
      <option value="Office">OFFICE</option>
      <option value="Site">SITE</option>
  </select>
  <div class="col-md-12" id="err_dwnld_emp_type<?= $cnt_dwn; ?>" style="display:none;" align="center">
      <strong class="text-danger" id="edwnld_emp_type<?= $cnt_dwn; ?>"></strong>
  </div>
</div>

<?php
}}

?>
<?php
  if(isset($_POST['s_id'])) {
    $dept = $_POST['s_id'];
    $selectedEmployees = $_POST['selectedEmployees'];

    $sql = "SELECT x.*, y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y 
    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
    UNION (SELECT x.*, y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y 
    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";

    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) {
      echo "<option value='all'>Select All</option>";
      while($row = mysqli_fetch_object($res)) {
        $employeeId = $row->empID;
        $employeeName = $row->name;
        echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
      }      
    }
  }

  if(isset($_POST['office'])) { 
    $ofcemp = 'office';  
    $ofcqry = "SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
    UNION (SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";

    $ofc = mysqli_query($con,$ofcqry);
    if(mysqli_num_rows($ofc) > 0) {
      echo "<option value='all'>Select All</option>";
      while($row = mysqli_fetch_object($ofc)) {
        $employeeId = $row->empID;
        $employeeName = $row->name;
        echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
      }
    }
  }else if(isset($_POST['site'])) {  
    $siteemp = 'project';
    $siteqry = "SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
    UNION (SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";

    $site = mysqli_query($con, $siteqry);
    if(mysqli_num_rows($site) > 0) {
      echo "<option value='all'>Select All</option>";
      while ($row = mysqli_fetch_object($site)) {
         $employeeId = $row->empID;
        $employeeName = $row->name;
        echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
      }
    }
  }


// PHP file handling the AJAX request
if(isset($_POST['departmentId'])){
$departmentId = $_POST['departmentId'];
$employeeTypeId = $_POST['employeeTypeId'];
$isEmployeeSelected = checkEmployeeSelection($_POST['employeeId']);   // Check if the employee has already been selected
if ($isEmployeeSelected) {
    echo json_encode(['error' => 'This employee has already been selected.']);
} else {
    $employees = fetchEmployees($departmentId, $employeeTypeId);    // Fetch the list of employees based on the department and employee type
    echo json_encode(['employees' => $employees]);
}

function checkEmployeeSelection($departmentId, $employeeTypeId, $employeeId)
{
    // Perform a database query to check if the employee has already been selected
    // Return true if a record exists, false otherwise
}

function fetchEmployees($departmentId, $employeeTypeId)
{
    // Perform a database query to fetch the employees based on department and employee type
    // Return the list of employees
}
}

?>

<!-- <script>
  $(document).ready(function() { 
    $('[name^="add_emp"],[name^="edit_emp"],[name^="view_emp"],[name^="dwnld_emp"]').multiselect({ // corrected the concatenation
      allSelectedText: 'All',
      maxHeight: 300,
      includeSelectAllOption: true
    });
  });
</script> -->

<!--  -->
<!-- <script>
  $(document).ready(function() {    
    var selectedValues = [];                                 // Initialize an array to store the selected values
    $('.select-field').change(function() {    
      var currentValue = $(this).val();
      $('.select-field option').prop('disabled', false);  // Enable previously disabled options
      $('.select-field').not(this).find('option[value="' + currentValue + '"]').prop('disabled', true);   // Disable the selected value in all select fields
      selectedValues.push(currentValue);                // Add the selected value to the array
      $('.select-field').val(selectedValues);          // Update the selected values in all select fields
      $('.selectpicker').selectpicker('refresh');     // Refresh the selectpicker (if you're using Bootstrap Select)
    });
  });
</script> -->




