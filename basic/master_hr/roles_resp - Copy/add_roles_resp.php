<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>

<?php
if (isset($_POST['itemsbmt'])) {

    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');

    $notificationmsg = "Role and Responsibility is created by " . $created_by . "is waiting for 1st stage approval in your side."; //notification msg
    //=========Work Flow Notification============

    $emp_name = mysqli_real_escape_string($con, $_POST['resp']);
    $dep = mysqli_real_escape_string($con, $_POST['dept']);
    $prj = mysqli_real_escape_string($con, $_POST['project']);
    $sub_prj = mysqli_real_escape_string($con, $_POST['subproject']);
    $org = mysqli_real_escape_string($con, $_POST['organization']);
    $bu_unit = mysqli_real_escape_string($con, $_POST['business']);
    $remark = mysqli_real_escape_string($con, $_POST['itemmsg']);
    $edit_id= 0;
    $created_on = date("Y-m-d H:i:s");
    $createdby = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

        $countId = mysqli_query($con, "SELECT unique_id FROM hr_emp_role WHERE unique_id LIKE 'ROLE%' ORDER BY id DESC LIMIT 1");
        $getunique_id = mysqli_fetch_object($countId);

        if (mysqli_num_rows($countId) > 0) {
            $unique_id = $getunique_id->unique_id;
            $idd = str_replace("ROLE", "", $unique_id);
            $id = str_pad($idd + 1, 7, "0", STR_PAD_LEFT); // Adjust padding to match the required length
            $auto_task_id = 'ROLE' . $id;
        } else {
            $auto_task_id = "ROLE0000001";
        }

    $unique = $auto_task_id;
    // echo $unique;exit();
  $fetchchk = mysqli_query($con, "SELECT id FROM `hr_emp_role` WHERE `emp_id` = '$emp_name' AND app_status!=6");
    $empchck = mysqli_num_rows($fetchchk);
    if ($empchck >0) {
     echo "<script>
            alert('This ID is Already exist.');
            window.location.href = 'add_roles_resp.php';
          </script>";
    } else {
        $sql_insert = mysqli_query($con, "INSERT INTO hr_emp_role(unique_id,edit_id,emp_id,dep_id,prj_id,sub_prj,org_id,bu_name,created_on,created_by,app_status,stage,status) VALUES('$unique','$edit_id','$emp_name','$dep','$prj','$sub_prj','$org','$bu_unit','$created_on','$createdby','0','0','0')");
            $last_id = mysqli_insert_id($con);  

        if ($sql_insert) {
            $des = $_POST['des'];

            foreach ($des as $key => $value) {
                $desp = mysqli_real_escape_string($con, $_POST['des'][$key]);
                $qty = mysqli_real_escape_string($con, $_POST['qty'][$key]);
                $per = mysqli_real_escape_string($con, $_POST['per'][$key]);
                $role = mysqli_real_escape_string($con, $_POST['role'][$key]);

                  $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_role_details(`work`,`qty`,`percentage`,`role`,`unique_id`,`edit_id`) VALUES('$desp','$qty','$per','$role','$unique','$edit_id')");
            }

            $sql2 = mysqli_query($con, "INSERT INTO `hr_emp_role_history`(`role_id`,`unique_id`,`edit_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`)VALUES ('$last_id','$unique','$edit_id','$createdby','1','0','$created_on','$ip_address','$remark')");

            $sql_insert2 = mysqli_query($con, "INSERT INTO hr_emp_role_editted(unique_id,edit_id,emp_id,dep_id,prj_id,sub_prj,org_id,bu_name,created_on,created_by,status) VALUES('$unique','$edit_id','$emp_name','$dep','$prj','$sub_prj','$org','$bu_unit','$created_on','$createdby','0')");

            saveNotice($con, $last_id, "role Details", '', "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);
        }


    echo "<script>alert('Role and Responsibility Added and notification sent Successfully.');window.location.replace('user_roles_resp.php?lo_type=user_all');</script>";
  }
}
?>
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
   .error {
    border: 2px solid red;
    }

</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">ADD Roles And Responsibility
               <span class="float-right list_icon mt-1">
                 <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="POST" class="forms-sample">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group" id="emp_id_err">
                           <label for="resp">EMP Name</label>
                           <select name="resp" class="form-control select2" id="resp" required="">
                              <option value="">--SELECT NAME--</option>
                              <?php
                                 $pq = "SELECT id,fullname FROM `mstr_emp` ORDER BY `fullname` ASC"; 
                                 $pfq=mysqli_query($con,$pq);
                                 while ($pgq = mysqli_fetch_object($pfq)) { 
                                   echo '<option value="'. $pgq->id . '">' . $pgq->fullname .'</option>';
                                 } 
                                 ?>
                           </select>
                        </div>
                        <div class="col-lg-10">
                           <h5 class="respdiv " id="respstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="dept">Department</label>
                           <select name="dept" id="dept" class="form-control" value="" readonly >
                              <option value="">--DEPARTMENT--</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="project">Project</label>
                           <select name="project" class="form-control select2" id="project" required="">
                              <option value="">--SELECT PROJECT--</option>
                              <?php
                                 $pq = "SELECT id,pname,status FROM `prj_project` GROUP BY pname ORDER BY `id` DESC"; 
                                 $pfq=mysqli_query($con,$pq);
                                 while ($pgq = mysqli_fetch_object($pfq)) { 
                                   echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
                                 } 
                                 ?>
                           </select>
                        </div>
                        <div class="col-lg-10">
                          <h5 class="projectdiv " id="projectstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="subproject">Sub project:</label>
                           <select name="subproject" id="subproject" class="form-control-select_subproject select2" >
                              <option value="">SELECT SUB_PROJECT</option>
                           </select>
                        </div>
                        <div class="col-lg-10">
                           <h5 class="subprojectdiv " id="subprojectstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                          </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="organization">Organization</label>
                           <select name="organization" id="org" class="form-control prjctorg select2">
                              <option value="">--SELECT ORGANIZATION--</option>
                           </select>
                        </div>
                        <div class="col-lg-10">
                           <h5 class="orgdiv " id="orgstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="business">Business Unit</label>
                           <select name="business" id="business" class="form-control" value="" readonly >
                              <option value="">--BUSINESS UNIT--</option>
                           </select>
                        </div>
                     </div>

                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemmsg">Remarks :</label>
                           <textarea name="itemmsg" id="itemmsg" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-lg-10">
                           <h5 class="msgdiv " id="msgstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                          </div>
                     </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                        <h4 class="border-bottom fw-bolder">Roles And Responsibility :</h4>
                        <div class="table-responsive">
                          <table class="table table-bordered">
                            <thead> 
                              <tr class="bg-dark"> 
                                <th>Work Description</th>
                                <th>No of Qty</th>
                                <th>Percentage %</th>
                                <th>Role</th>
                                <th>ADD</th>
                              </tr>
                            </thead> 
                            <tbody class="input_fields_wrap">
                              <tr>
                                <td>  
                                  <input type="text" class="form-control" name="des[]" id="des" autocomplete="off" placeholder="Enter Work Description" required>
                                </td>
                                <td>
                                    <input type="number" name="qty[]" placeholder="Enter qty" min="0" id="qty" class="form-control" required>
                                </td>
                                <td><input type="number" name="per[]" id="per" class="form-control" required autocomplete="off" min="0" placeholder="Enter Percentage"></td>
                                <td>  
                                  <input type="text" class="form-control" name="role[]" id="role" autocomplete="off" placeholder="Enter Role" required>
                                </td>
                                <td><button type="button" id="add_field_button" class="btn btn-primary btn-xs add_field_button">+</button></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                     </div>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">    
                        <div class="float-right form-group m-0">
                           <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">   
                        </div>
                      </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!--------------select form-------->
 <script type="text/javascript">
   $(function(){    
    $('.select2').select2();
      });
</script>
<!-------------End select form-------->
<script>
   // Form Validation
   $(document).ready(function() {

      $("#organization").html('<input type="text" class="form-control" readonly="readonly">');
       $("#reset").on("click", function() {
           window.location.href = "general_form.php";
       });
   
     $("#itemsbmt").click(function() {
       var project = $("#project").val();
       var subproject = $("#subproject").val();
       var org = $('select[name="organization"]').val();
       var resp = $("#resp").val();
       var purpose = $('#purpose').val();
       var desc = $("#desc").val();
       var attach = $("#attach").val();
       var msg = $("#itemmsg").val();
       // Checking for Blank Fields.
       if (project == "") {
          $('#project').css("border", "1px solid #ec1313");
          $('#project').focus();
          $("#projectstr").text("! Select project ");
          $(".projectdiv").show().delay(3000).fadeOut();
          return false;
       }
       // if (subproject == '') {
       //   $('#subproject').css("border", "1px solid #D3D3D3");
       //   $('#project').css("border", "2px solid #ec1313");
       //   $('#project').focus();
       //   $("#projectstr").text("! Select Subproject ");
       //   $(".projectdiv").show().delay(4000).fadeOut();
       //   return false;
       // }
       if (org == '') {
          $('#org').css("border", "1px solid #ec1313");
          $('#org').focus();
          $("#orgstr").text("! Select Organisation ");
          $(".orgdiv").show().delay(3000).fadeOut();
          return false;
       }
       if (resp == '') {
         $('#resp').css("border", "1px solid #ec1313");
          $('#resp').focus();
          $("#respstr").text("! Select Responsible person ");
          $(".respdiv").show().delay(3000).fadeOut();
          return false;
       }

       if (msg == '' ) {
         $('#itemmsg').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc,#usertype,#asetcode').css("border", "1px solid #D3D3D3");
         $('#asetcode').css("border", "2px solid #ec1313");
         $('#asetcode').focus();
         $("#msgstr").text("! Write your message here... ");
         $(".msgdiv").show().delay(4000).fadeOut();
         return false;
       } else {
         return true;
       }
     });

         $("#project").on('change', function() {
           var prjName = $("#project").val();
           $.ajax({
               url: "searching_field_ajax.php",
               data: {
                   prjName: prjName
               },
               type:'POST',
                  success:function(data) {
                    var sd = $.trim(data);
                    $("#org").html(sd);
                  }
           });
       });
   });
</script>
<script type="text/javascript">
   $("#project").change(function(){
        get_subproject();
        // get_businessunit();
    });

    function get_subproject() {
      var pname = $('#project').val();
        if(pname != '') {
          $.ajax({
            url:"searching_field_ajax.php",
            data:{a_t:pname},
            type:'POST',
              success:function(data) {
                var sd = $.trim(data);
                $("#subproject").html(sd);
              }
           });
        }
    }



   $("#project,#subproject").change(function(){
      //get_subproject();
      get_businessunit();
   });

  function get_businessunit() {
      var pname = $("#project").val();
      var spname = $("#subproject").val();
      
        if (pname != '' ) {
            $.ajax({
                url: "searching_field_ajax.php",
                data: { p_d: pname, s_d: spname },
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#business").html(sd);
                },
            });
        } 
  }


  $("#resp").change(function(){
      get_name();
      department_id();
   });

  function department_id() {
      var emp_name = $("#resp").val();
        if (emp_name != '' ) {
            $.ajax({
                url: "searching_field_ajax.php",
                data: { emp: emp_name},
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#dept").html(sd);
                },
            });
        } 
  }

   function get_name() {
    var emp_name = $("#resp").val();
    $("#resp").removeClass("error"); // Remove error class initially
    $("#respstr").text(""); // Clear any existing error message initially

    if (emp_name != '') {
        $.ajax({
            url: "searching_field_ajax.php",
            data: { emp_id: emp_name },
            type: 'POST',
            success: function(data) {
                var all_ids = JSON.parse(data);
                if (all_ids.includes(emp_name)) {
                    $("#respstr").text("Employee ID already exists.");
                    $("#resp").addClass("error").focus(); // Add error class and focus on the input field
                } else {
                    $("#respstr").text(""); // Clear error message if ID does not exist
                    $("#resp").removeClass("error"); // Ensure error class is removed
                }
            },
        });
    }
}

</script>

<script>
    $(document).ready(function(){
        var wrapper = $('.input_fields_wrap');
        var add_button = $('.add_field_button');
        var y = 1;

        $('#add_field_button').click(function(a){
            a.preventDefault();
            $(wrapper).append('<tr id="append"><td><input type="text" class="form-control" name="des[]" id="des'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Work Description" required></td><td><input type="number" name="qty[]" placeholder="Enter qty" id="qty'+y+'" class="form-control" required></td><td><input type="number" name="per[]" placeholder="Enter Percentage" id="per'+y+'" class="form-control" required></td><td><input type="text" name="role[]" id="role'+y+'" class="form-control" autocomplete="off" placeholder="Enter Role" required></td><td><button class="btn btn-danger btn-xs remove_field">X</button></td></tr>');
            y++;

            $(wrapper).on('click','.remove_field',function(e){
                e.preventDefault();
                $(this).closest('#append').remove();
            });  
        });

       
    });
</script>
