<?php
   require_once('../config.php');
   require_once('../auth.php');
   error_reporting(0);
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update-Module-Approval-Matrix"; } else { echo "Module-Approval-Matrix"; } ?> : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="<?php echo SITE_URL;?>/basic/js/jquery.min.js"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">
      <!-- SELECT 2 link -->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="shortcut icon" href="../images/favicon.png"/>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>

    <!-- Form Validation -->
      <script type="text/javascript">
        function validate(){
          var mainmodule = $("#module").val();
          var sub_module = $("#sub_module").val();
          var s_sub_module = $("#s_sub_module").val();
          var s_sub_length = document.getElementById('s_sub_module').options.length;
          var iiis_sub_module = $("#3s_sub_module").val();
          var iiis_sub_length = document.getElementById('3s_sub_module').options.length;
          var ivs_sub_module = $("#4s_sub_module").val();
          var ivs_sub_length = document.getElementById('4s_sub_module').options.length;
          var category_add = $("#add_cat").val();
          var dept_add = $("#add_dept").val();
          var dept_emp_add = $("#add_dept_emp").val();
          var emp_type_add = $("#add_emp_type").val();
          var emp_add = $("#add_emp").val();

          if (mainmodule == '') {
            $("#module").css("border", "2px solid #ec1313");
            $("#module").focus();
            $('#emodule').html(" Select Any Module !");
            $('#errormodule').show().delay(6000).fadeOut();
            return false;
          }else if (sub_module == '') {
            $("#sub_module").css("border", "2px solid #ec1313");
            $("#sub_module").focus();
            $('#sub_modulemsg').html(" Select Any Sub-Module !");
            $('#errorsub_module').show().delay(6000).fadeOut();
            return false;
          }
          else if (s_sub_module == '' && s_sub_length > 1) {
            $("#s_sub_module").css("border", "2px solid #ec1313");
            $("#s_sub_module").focus();
            $('#ssubmodulemsg').html(" Select Any Sub-Module !");
            $('#errorssubmodule').show().delay(6000).fadeOut();
            return false;
          }
          else if (iiis_sub_module == '' && iiis_sub_length > 1) {
            $("#3s_sub_module").css("border", "2px solid #ec1313");
            $("#3s_sub_module").focus();
            $('#3submodulemsg').html(" Select Any Sub-Module !");
            $('#error3submodule').show().delay(6000).fadeOut();
            return false;
          }
          else if (ivs_sub_module == '' && ivs_sub_length > 1) {
            $("#4s_sub_module").css("border", "2px solid #ec1313");
            $("#4s_sub_module").focus();
            $('#4submodulemsg').html(" Select Any Sub-Module !");
            $('#error4submodule').show().delay(6000).fadeOut();
            return false;
          }
          else if (category_add == '') {
            $("#add_cat").css("border", "2px solid #ec1313");
            $("#add_cat").focus();
            $('#eadd_cat').html(" Select Any Category !");
            $('#err_add_cat').show().delay(6000).fadeOut();
            return false;
          }
          else if (dept_add == '') {
            $("#add_dept").css("border", "2px solid #ec1313");
            $("#add_dept").focus();
            $('#eadd_dept').html(" Select Any Department !");
            $('#err_add_dept').show().delay(6000).fadeOut();
            return false;
          }
          else if (dept_emp_add == '') {
            $("#add_dept_emp").css("border", "2px solid #ec1313");
            $("#add_dept_emp").focus();
            $('#eadd_dept_emp').html(" Select Any Employee !");
            $('#err_add_dept_emp').show().delay(6000).fadeOut();
            return false;
          }
          else if (emp_type_add == '') {
            $("#add_emp_type").css("border", "2px solid #ec1313");
            $("#add_emp_type").focus();
            $('#eadd_emp_type').html(" Select Employee Type !");
            $('#err_add_emp_type').show().delay(6000).fadeOut();
            return false;
          }
          else if (emp_add == '') {
            $("#add_emp").css("border", "2px solid #ec1313");
            $("#add_emp").focus();
            $('#eadd_emp').html(" Select Any Employee !");
            $('#err_add_emp').show().delay(6000).fadeOut();
            return false;
          }
        }
      </script>

    <!-- Module Get sub -->
      <script type="text/javascript">
        $(document).ready(function(){
          startclock ();
          $('#module,#sub_module,#s_sub_module,#3s_sub_module,#4s_sub_module').select2();
          $("#module").on('change', function() {      // Using Module name get <<  sub-menu_name  >>
            var module = $(this).val();
            $.ajax({
              url: "apprsub_module_data.php",
              data: {
                module: module,parameter:"module"
              },
              type: 'POST',
              success: function(data) {
                if(data == 1){
                  $("#sub_module").html("<option value=''>---Sub Module Not Available---</option>");
                }else{
                  $('#sub_module').html(data);
                }
              }
            });
          });

        // Using Module name get <<  sub-sub-menu_name  >>
          $("#sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $(this).val();
            if (submodule != '0') {
              $.ajax({
                url: "apprsub_module_data.php",
                data: { module : module,submodule: submodule,parameter:"submodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#ssubmodule").hide();
                  }else{
                    $("#ssubmodule").show();
                    $('#s_sub_module').html(data);
                  }
                }
              });
            } else {
              $("#s_sub_module").hide();
            }
          });
        // Using Module name get <<  sub-sub-sub-menu_name  >>
          $("#s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $(this).val();
            if (s_sub_module != '0') {
              $.ajax({
                url: "apprsub_module_data.php",
                data: { s_sub_module: s_sub_module,module : module,submodule: submodule,parameter:"subsubmodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#3submodule").hide();
                  }else{
                    $("#3submodule").show();
                    $('#3s_sub_module').html(data);
                  }
                }
              });
            }else {
              $("#3s_sub_module").hide();
            }
          });
        // Using Module name get <<  sub-sub-sub-sub-menu_name  >>
          $("#3s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $("#3s_sub_module").val();
            var sss_sub_module = $(this).val();
            if (sss_sub_module != '0') {
              $.ajax({
                url: "sub_module_data.php",
                data: {sss_sub_module: sss_sub_module,s_sub_module: s_sub_module,module : module,submodule: submodule,parameter:"subsubsubmodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#4submodule").hide();
                  }else{
                    $("#4submodule").show();
                    $('#4s_sub_module').html(data);
                    $("#others_name").hide();
                  }
                }
              });
            } else {
              $("#4submodule").hide();
            }
          });
        });
      </script>
    <!-- Get Emp -->
      <script type="text/javascript">
        $(document).ready(function(){
          $("#add_cat").change(function(){
            var add_cat_val = $(this).val();
            if(add_cat_val=="Department"){
              $("#add_emp_type1").hide();
              $("#add_dept1").show();
              $("#add_dept").change(function(){
                var add_dept = $("#add_dept").val();
                if(add_dept != ''){
                  $.ajax({
                    url:"get_inputter_emp.php",
                    data:{s_id:add_dept},
                    type:'POST',
                    success:function(data) {
                      var sd = $.trim(data);
                      $("#add_dept_emp1").show();
                      $("#add_dept_emp").html(sd);
                      $('#add_dept_emp').multiselect('rebuild');
                    }
                  });
                }
              });
            }
          });
        });
      </script>
      <script>
        $(document).ready(function(){
          $("#add_cat").change(function(){
            var add_cat_val = $(this).val();
            if (add_cat_val == "Employee") {
              $("#add_emp_type1").show();
              $("#add_dept1").hide();
              $("#add_dept_emp1").hide();
            } else {
              $("#add_emp_type1").hide();
              $("#add_emp1").hide();
              
            }
          });

          $("#add_emp_type").change(function(){
            var add_emp_type = $(this).val();
            if (add_emp_type != '' && add_emp_type == 'Site') {
              $.ajax({
                url:"get_inputter_emp.php",
                data:{site:add_emp_type},
                type: 'POST',
                success: function (data) {
                  var sd = $.trim(data);
                  $("#add_emp1").show();
                  $("#add_emp").html(sd);
                  $('#add_emp').multiselect('rebuild');
                }
              });
            } else if(add_emp_type != '' && add_emp_type == 'Office'){
              $.ajax({
                url:"get_inputter_emp.php",
                data:{office:add_emp_type},
                type: 'POST',
                success: function (data) {
                  var sd = $.trim(data);
                  $("#add_emp1").show();
                  $("#add_emp").html(sd);
                  $('#add_emp').multiselect('rebuild');
                }
              });

            }else{$("#add_emp1").hide();}
          });
        });
      </script>



  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php');  // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder">Implementation of Module Inputer Matrix</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
              <button onClick='javascript:location.href="approval_matrix.php"' class="btn btn-warning btn-xs">Back</button>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <center>
                <span>
                  <?php if (isset($_GET['existmsg'])){ ?>
                  <script>
                    swal.fire({
                      title: "Saved Successfully",
                      text: "You clicked the button!",
                      icon: "success"
                    });
                  </script>
                  <?php } ?>
                </span>
              </center>
              <form name="form" method="post" class="forms-sample" id="form">
                <h5 style="color: #18a0a0;" class="fw-bolder border-bottom">Module Details</h5>
                <div class="form-row">
                <!-- module -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="module">Select Module</label>
                        <select class="form-control" name="module" id="module">
                          <option value="">--Select--</option>
                          <?php
                              $module1 = mysqli_query($con,"SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' AND is_approval = '1' ORDER BY menu_nme");
                              while ($rowmodule = mysqli_fetch_object($module1)) {
                                echo "<option value='" . $rowmodule->id ."'>" .$rowmodule->menu_nme."</option>";
                              }
                              ?>
                        </select>
                        <div class="col-md-12" id="errormodule" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="emodule"></strong>
                        </div>
                    </div>
                  </div>
                <!-- sub_module -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="sub_module">Select Next Module</label>
                        <select class="form-control" name="sub_module" id="sub_module">
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-md-12" id="errorsub_module" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="sub_modulemsg"></strong>
                        </div>
                    </div>
                  </div>
                <!-- 2s_sub_module -->
                  <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="display:none;" id="ssubmodule">
                    <div class="form-group">
                        <label for="s_sub_module">Select Sub Sub Module</label>
                        <select class="form-control" name="s_sub_module" id="s_sub_module">
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-md-12" id="errorssubmodule" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="ssubmodulemsg"></strong>
                        </div>
                    </div>
                  </div>
                <!-- 3s_sub_module -->
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="3submodule">
                    <div class="form-group">
                        <label for="pname">Select Next Sub Module</label>
                        <select class="form-control" name="3s_sub_module" id="3s_sub_module" >
                          <option value="">---Select---</option>
                        </select>
                        <div class="col-md-12" id="error3submodule" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="3submodulemsg"></strong>
                        </div>
                    </div>
                  </div>
                <!-- 4s_sub_module -->
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="4submodule">
                    <div class="form-group">
                        <label for="pname">Select Next Sub Module</label>
                        <select class="form-control" name="4s_sub_module" id="4s_sub_module" >
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-md-12" id="error4submodule" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="4submodulemsg"></strong>
                        </div>
                    </div>
                  </div>
                </div>

                <div id="approval_stages">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-row">
                          <!-- Label Name -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="aproval_stage">Label Name</label>
                                <input type="hidden" name="incid" id="incid" value="1">
                                <input type="hidden" name="is_fixed" id="is_fixed1" value="1">
                                <input type="hidden" name="status" id="status" value="1">
                                <input type="text" name="aproval_stage" value="ADD" id="stage_name1" class="form-control aproval_stage" placeholder="Stage Name" autocomplete="off" readonly>
                                <div class="col-md-12" id="err_stage" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="estage"></strong>
                                </div>
                              </div>
                            </div>
                          <!-- Category -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" >
                              <div class="form-group">
                                <label for="add_cat">Category</label>
                                <select class="form-control add_cat" name="add_cat" id="add_cat">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department">Department</option>
                                  <option value="Employee">Employee</option>
                                </select>
                                <div class="col-md-12" id="err_add_cat" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="eadd_cat"></strong>
                                </div>
                              </div>
                            </div>
                          <!-- Department -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="add_dept1" style="display:none;">
                              <div class="form-group">
                                <label for="add_dept">Select Department</label>
                                <select class="form-control" name="add_dept" id="add_dept">
                                  <option value="">--Select--</option>
                                  <?php
                                    $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                    while ($rowmodule1 = mysqli_fetch_object($module11)) {
                                      echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
                                    }
                                    ?>
                                </select>
                                <div class="col-md-12" id="err_add_dept" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="eadd_dept"></strong>
                                </div>
                              </div>
                            </div>
                          <!-- Dept. add_emp_type -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="add_dept_emp1" style="display:none;">
                              <div class="form-group">
                                <label for="add_dept_emp">Select Employee</label>
                                <select class="form-control" name="add_dept_emp[]" id="add_dept_emp" multiple>
                                  <option value="">--Select--</option>
                                </select>
                                <div class="col-md-12" id="err_add_dept_emp" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="eadd_dept_emp"></strong>
                                </div>
                              </div>
                            </div>
                          <!-- Employee Type -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="add_emp_type1" style="display:none;">
                              <div class="form-group">
                                <label for="add_emp_type">Employee Type</label>
                                <select class="form-control add_emp_type" name="add_emp_type" id="add_emp_type">
                                  <option value="">--- Select Employee Type ---</option>
                                  <option value="Office">OFFICE</option>
                                  <option value="Site">SITE</option>
                                </select>
                                <div class="col-md-12" id="err_add_emp_type" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="eadd_emp_type"></strong>
                                </div>
                              </div>
                            </div>

                          <!-- Employee -->
                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" id="add_emp1" style="display:none;">
                              <div class="form-group">
                                <label for="add_emp">Select Employee</label>
                                <select class="form-control" name="add_emp[]" id="add_emp" multiple>
                                  <option value="">--Select--</option>
                                </select>
                                <div class="col-md-12" id="err_add_emp" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="eadd_emp"></strong>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                    <button type="button" id="submit_button" class="btn btn-success btn-sm" onclick="validate()">SUBMIT</button>
                    <a href="inputer_matrix_form.php" class="btn btn-info btn-sm">RESET</a>
                  </div>
                </div>

              </form>
            </div> <!-- //.Col -->
          </div>  <!-- //.Row -->
        </section>
      </div>  <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>  <!-- //.wrapper -->
    <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
  </body>
</html>