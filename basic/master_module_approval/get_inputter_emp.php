<?php
  require_once('../config.php');
  require_once('../auth.php');
  //$selectedEmployees = $_POST['selectedEmployees'];
  
if(isset($_POST['s_id'])) {
    $dept = $_POST['s_id'];
    $cnt_ad = $_POST['get_hid'];
    $form_type=$_POST['form_type'];
    if($form_type=="add_emp"){
      $f_cls="emp_add_c";
      $fnc="Chkadd_duplicate_emp";
      $err_cls="err_add_emp";
      $err_str="eadd_emp";
    }else if($form_type=="edit_emp"){
      $f_cls="emp_edit_c";
      $fnc="Chkedit_duplicate_emp";
      $err_cls="err_edit_emp";
      $err_str="eedit_emp";
    }else if($form_type=="view_emp"){
      $f_cls="view_edit_c";
      $fnc="Chkview_duplicate_emp";
      $err_cls="err_view_emp";
      $err_str="eview_emp";
    }else{
      $f_cls="dwnld_edit_c";
      $fnc="Chkdwnld_duplicate_emp";
      $err_cls="err_dwnld_emp";
      $err_str="edwnld_emp";
    }
?>
<div class="form-group">
  <label for="<?php echo $form_type;?>">Select Employee</label>
  <select class="parent_filter_select2 selectpicker form-control select-field <?php echo $f_cls;?>" required name="<?php echo $form_type;?><?php echo $cnt_ad;?>[]" id="<?php echo $form_type;?><?php echo $cnt_ad;?>" multiple="multiple" onchange="<?php echo $fnc;?>(this.value,<?php echo $cnt_ad;?>)" >
    <?php 
    $sql = "SELECT x.*, y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y 
    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
    UNION (SELECT x.*, y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y 
    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";

    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) {
      if(isset($_POST['val1']) && in_array("all",$_POST['val1'])){
      echo "<option value='all' selected>Select All</option>";
      }else{
      echo "<option value='all'>Select All</option>"; 
      }
      while($row = mysqli_fetch_object($res)) {
        $employeeId = $row->empID;
        $employeeName = $row->name;
      if(isset($_POST['dis_or_en']) && $_POST['dis_or_en']=='disable') {
        echo "<option class='emp-option' value='".$employeeId."' disabled>".$employeeName."</option>";
      }else {
        echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
      }
      }       
    }
    ?>
  </select>
  <div class="col-md-12" id="<?php echo $err_cls;?><?php echo $cnt_ad;?>" style="display:none;" align="center">
    <strong class="text-danger" id="<?php echo $err_str;?><?php echo $cnt_ad;?>"></strong>
  </div>
</div>
<script>
  $('#<?php echo $form_type;?><?php echo $cnt_ad;?>').select2();
</script>
<?php 
}
?>
<?php
  if(isset($_POST['office'])) { 
    $ofcemp = 'office';
    $cnt_ad = $_POST['get_hid'];
    $form_type=$_POST['form_type'];
    if($form_type=="add_emp"){
      $f_cls="emp_add_c";
      $fnc="Chkadd_duplicate_emp";
      $err_cls="err_add_emp";
      $err_str="eadd_emp";
    }else if($form_type=="edit_emp"){
      $f_cls="emp_edit_c";
      $fnc="Chkedit_duplicate_emp";
      $err_cls="err_edit_emp";
      $err_str="eedit_emp";
    }else if($form_type=="view_emp"){
      $f_cls="view_edit_c";
      $fnc="Chkview_duplicate_emp";
      $err_cls="err_view_emp";
      $err_str="eview_emp";
    }else{
      $f_cls="dwnld_edit_c";
      $fnc="Chkdwnld_duplicate_emp";
      $err_cls="err_dwnld_emp";
      $err_str="edwnld_emp";
    }
  ?> 
<div class="form-group">
  <label for="<?php echo $form_type;?>">Select Employee</label>
  <select class="parent_filter_select2 selectpicker form-control select-field <?php echo $f_cls;?>" required name="<?php echo $form_type;?><?php echo $cnt_ad;?>[]" id="<?php echo $form_type;?><?php echo $cnt_ad;?>" multiple="multiple" onchange="<?php echo $fnc;?>(this.value,<?php echo $cnt_ad;?>)" >
    <?php 
    $ofcqry = "SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
    UNION (SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";

    $ofc = mysqli_query($con,$ofcqry);
    if(mysqli_num_rows($ofc) > 0) {
      if(isset($_POST['val1']) && in_array("all",$_POST['val1'])){
      echo "<option value='all' selected>Select All</option>";
      }else{
      echo "<option value='all'>Select All</option>"; 
      }
      while($row = mysqli_fetch_object($ofc)) {
        $employeeId = $row->empID;
        $employeeName = $row->name;
        
        if(isset($_POST['dis_or_en']) && $_POST['dis_or_en']=='disable') {
        echo "<option class='emp-option' value='".$employeeId."' disabled>".$employeeName."</option>";
        }else {
          echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
        }
      }
    }
    ?>
  </select>
  <div class="col-md-12" id="<?php echo $err_cls;?><?php echo $cnt_ad;?>" style="display:none;" align="center">
    <strong class="text-danger" id="<?php echo $err_str;?><?php echo $cnt_ad;?>"></strong>
  </div>
</div>
<script>
  $('#<?php echo $form_type;?><?php echo $cnt_ad;?>').select2();
</script>
<?php 
}
?>
<?php
if(isset($_POST['site'])) {
    $siteemp = 'project';
    $cnt_ad = $_POST['get_hid'];
    $form_type=$_POST['form_type'];
    if($form_type=="add_emp"){
      $f_cls="emp_add_c";
      $fnc="Chkadd_duplicate_emp";
      $err_cls="err_add_emp";
      $err_str="eadd_emp";
    }else if($form_type=="edit_emp"){
      $f_cls="emp_edit_c";
      $fnc="Chkedit_duplicate_emp";
      $err_cls="err_edit_emp";
      $err_str="eedit_emp";
    }else if($form_type=="view_emp"){
      $f_cls="view_edit_c";
      $fnc="Chkview_duplicate_emp";
      $err_cls="err_view_emp";
      $err_str="eview_emp";
    }else{
      $f_cls="dwnld_edit_c";
      $fnc="Chkdwnld_duplicate_emp";
      $err_cls="err_dwnld_emp";
      $err_str="edwnld_emp";
    }
?>
<div class="form-group">
  <label for="<?php echo $form_type;?>">Select Employee</label>
  <select class="parent_filter_select2 selectpicker form-control select-field <?php echo $f_cls;?>" required name="<?php echo $form_type;?><?php echo $cnt_ad;?>[]" id="<?php echo $form_type;?><?php echo $cnt_ad;?>" multiple="multiple" onchange="<?php echo $fnc;?>(this.value,<?php echo $cnt_ad;?>)" >
    <?php
    $siteqry = "SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
    UNION (SELECT y.id as empID, y.fullname as name 
    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";

    $site = mysqli_query($con, $siteqry);
    if(mysqli_num_rows($site) > 0) {
      if(isset($_POST['val1']) && in_array("all",$_POST['val1'])){
      echo "<option value='all' selected>Select All</option>";
      }else{
      echo "<option value='all'>Select All</option>"; 
      }
      while ($row = mysqli_fetch_object($site)) {
        $employeeId = $row->empID;
        $employeeName = $row->name;
        
        if(isset($_POST['dis_or_en']) && $_POST['dis_or_en']=='disable') {
        echo "<option class='emp-option' value='".$employeeId."' disabled>".$employeeName."</option>";
        }else {
          echo "<option class='emp-option' value='".$employeeId."'>".$employeeName."</option>";
        }
      }
    }
  ?>
</select>
  <div class="col-md-12" id="<?php echo $err_cls;?><?php echo $cnt_ad;?>" style="display:none;" align="center">
    <strong class="text-danger" id="<?php echo $err_str;?><?php echo $cnt_ad;?>"></strong>
  </div>
</div>
<script>
  $('#<?php echo $form_type;?><?php echo $cnt_ad;?>').select2();
</script>
<?php
}
?>






