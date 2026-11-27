<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>

<?php
  $emp_id = $_SESSION['ERP_SESS_ID'];
   $sql = mysqli_query($con,"SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`emp_id`='$emp_id' AND x.`app_status`='1'");
   $fetch = mysqli_fetch_object($sql);

  $sql2 = mysqli_query($con, "
    SELECT x.ref_id, x.employee_id, y.id, y.fullname as name 
    FROM hr_employee_service_register x 
    JOIN mstr_emp y ON x.emp_name = y.id 
    WHERE x.ref_id = 0 AND x.emp_name = '$emp_id'
    UNION
    SELECT x.ref_id, x.employee_id, y.id, x.emp_name as name 
    FROM hr_employee_service_register x 
    JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
    WHERE x.ref_id <> 0 AND y.id = '$emp_id'
");

   $fetch1 = mysqli_fetch_object($sql2);
?>
<?php
  if(isset($_GET['fetch_id'])){
    $id =$_GET['fetch_id'];
    $unique_id = $_GET['unique']; 

    $sql3 = mysqli_query($con, "SELECT * FROM hr_emp_dpr WHERE unique_id= '$unique_id'");
    $fetch_data = mysqli_fetch_object($sql3);

  }
   
?>
<?php
if (isset($_POST['itemsbmt'])) {
  // echo "<pre>"; print_r($_POST);exit();
    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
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

    $dpr_date = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['dprd'])));
    $emp_name = mysqli_real_escape_string($con, $_POST['empn']);
    $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
    $punin = mysqli_real_escape_string($con, $_POST['punin']);
    $punout = mysqli_real_escape_string($con, $_POST['punout']);
    $remark = mysqli_real_escape_string($con, $_POST['itemmsg']);
    $loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
    $role_id = $fetch->unique_id;
    $created_on = date("Y-m-d H:i:s");
    $createdby = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

     // echo $emp_name."---".$emp_id."---".$punin."---".$punout."---".$loc_type;exit();

     $notificationmsg = "DPR ".$unique_id. "is Update by " . $created_by . "is waiting for 1st stage approval in your side."; //notification msg
    //=========Work Flow Notification============
  $fetchchk = mysqli_query($con, "SELECT dpr_date FROM `hr_emp_dpr` WHERE `emp_id` = '$emp_name' AND `dpr_date` = '$dpr_date' AND app_status!=6 AND unique_id!='$unique_id'");
 
    $empchck = mysqli_num_rows($fetchchk);
    if ($empchck >0 OR $loc_type!='office') {

        if ($loc_type!='office') {
          echo "<script>
            alert('You are not an office employee on This date');
            window.location.href = 'edit_dpr.php?fetch_id={$id}&unique={$unique_id}';
          </script>";
        } else {
          echo "<script>
            alert('You are Already applied on This Date.');
            window.location.href = 'edit_dpr.php?fetch_id={$id}&unique={$unique_id}';
          </script>";
        }
      
    } else {

        $sql_update = mysqli_query($con,"UPDATE hr_emp_dpr SET dpr_date = '$dpr_date',punch_in = '$punin',punch_out = '$punout',app_status = '0',stage = '0' WHERE id = '$id'"); 

        if ($sql_update) {

          $delete_query = mysqli_query($con, "DELETE FROM `hr_emp_dpr_details` WHERE `unique_id` = '$unique_id'");

            $des = $_POST['des'];
            foreach ($des as $key => $value) {
                $desp = mysqli_real_escape_string($con, $_POST['des'][$key]);
                $qty = mysqli_real_escape_string($con, $_POST['qty'][$key]);
                $actqty = mysqli_real_escape_string($con, $_POST['actqty'][$key]);
                $per = mysqli_real_escape_string($con, $_POST['per'][$key]);
                $actper = mysqli_real_escape_string($con, $_POST['actper'][$key]);
                $role = mysqli_real_escape_string($con, $_POST['role'][$key]);

                  $sql_insert1 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_details(`work`,`qty`,`act_qty`,`percentage`,`act_percentage`,`role`,`unique_id`) VALUES('$desp','$qty','$actqty','$per','$actper','$role','$unique_id')");
            }


          $delete_query1 = mysqli_query($con, "DELETE FROM `hr_emp_dpr_extra_work` WHERE `unique_id` = '$unique_id'");

            $exdes = $_POST['exdes'];
            foreach ($exdes as $key => $value) {
                $exdesp = mysqli_real_escape_string($con, $_POST['exdes'][$key]);

                $file = ($_FILES['attach_po']['name'][$key])?time().$_FILES['attach_po']['name'][$key]:'';
                $file1 = mysqli_real_escape_string($con, $_POST['attach_po1'][$key]);
                if ($file=='') {
                  $attach_po=$file1;
                } else {
                  $attach_po=$file;
                }
                move_uploaded_file($_FILES['attach_po']['tmp_name'][$key], 'upload/dpr_attachment/'.$attach_po);

                $sql_insert2 =  mysqli_query($con, "INSERT INTO hr_emp_dpr_extra_work(`work`,`attch`,`unique_id`) VALUES('$exdesp','$attach_po','$unique_id')");
            }


            $sql2 = mysqli_query($con, "INSERT INTO `hr_emp_dpr_history`(`dpr_id`,`unique_id`,`action_by`,`status`,`app_status`,`created_on`,`ip_add`,`msg`,`stage_remark`)VALUES ('$id','$unique_id','$createdby','1','0','$created_on','$ip_address','$remark','Updated')");

            saveNotice($con, $id, "DPR Details", '', "hr/dpr_all/approval_dpr.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);


            echo "<script>alert('DPR Updated Successfully.');window.location.replace('user_dpr.php?lo_type=user_all');</script>";
        }
  }
}
?>

 <style type="text/css">
   #page-wrapper {
      overflow: hidden;
  }
  .error {
      border: 2px solid red;
      }
  .size_td{
      width: 10% !important;
    }
  .size_table{
      width: 50% !important;
    }
</style>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Update DPR
               <span class="float-right list_icon mt-1">
                 <a href="user_dpr.php?lo_type=user_all"><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
            </h4>
         </div>
      </div>
      <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="panel panel-default">
                 <div class="panel-body p-1">
                    <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                             <label for="dprd">DPR DATE</label>
                             <div class="input-group date">
                                <input type="text" name="dprd" class="form-control " id="dprd" placeholder="DPR Date" value="<?php echo date('d-m-Y', strtotime($fetch_data->dpr_date));?>" onblur="punchin()">
                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                             </div>
                          </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group" id="emp_id_err">
                               <label for="resp">EMP Name</label>
                               <select name="resp" class="form-control" id="resp" disabled>
                                  <option value="<?php echo $fetch->emp_id; ?>"><?php echo $fetch->emp_name;?></option>
                               </select>
                               <input type="hidden" class="form-control" name="empn" id="empn" value="<?php echo $fetch->emp_id; ?>">
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="emp_id">EMP ID</label>
                               <input type="text" class="form-control" name="emp_id" id="emp_id" autocomplete="off" value="<?php echo $fetch1->employee_id; ?>" readonly>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="dept">Department</label>
                               <select name="dept" id="dept" class="form-control" value="" disabled>
                                  <option value="<?php echo $fetch->dep_id; ?>"><?php echo $fetch->dept_name; ?></option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="project">Project</label>
                               <select name="project" class="form-control " id="project" disabled>
                                  <option value="<?php echo $fetch->prj_id; ?>"><?php echo $fetch->pname; ?></option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="subproject">Sub project:</label>
                               <select name="subproject" id="subproject" class="form-control" disabled>
                                  <option value="<?php echo $fetch->sub_prj; ?>"><?php echo $fetch->spname; ?></option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="organization">Organization</label>
                               <select name="organization" id="org" class="form-control prjctorg " disabled>
                                  <option value="<?php echo $fetch->org_id; ?>"><?php echo $fetch->organisation; ?></option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="business">Business Unit</label>
                               <select name="business" id="business" class="form-control" value="<?php echo $fetch->bu_name; ?>" disabled>
                                  <option value="">
                                    <?php  
                                      if ($fetch->bu_name == 0) {
                                        $bu_unit ="N/A" ;
                                      } else {
                                        $bu_unit = $fetch->unit_name;
                                      } 
                                      echo $bu_unit; 
                                    ?> 
                                  </option>
                               </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="punin">Punch IN</label>
                               <input type="text" class="form-control" name="punin" id="punin" autocomplete="off" placeholder="Punch IN" value="<?php echo $fetch_data->punch_in;?>" readonly>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="punout">Punch OUT</label>
                              <input type="text" class="form-control" name="punout" id="punout" autocomplete="off" placeholder="Punch OUT" value="<?php echo $fetch_data->punch_out;?>" readonly>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="itemmsg">Remarks :</label>
                               <textarea name="itemmsg" id="itemmsg" class="form-control" rows="2"></textarea>
                               <input type="hidden" class="form-control" name="loc_type" id="loc_type">
                            </div>
                         </div>
                         
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4 class="border-bottom fw-bolder">Extra Work:</h4>
                          <div class="table-responsive">
                            <table class="table table-bordered size_table">
                              <thead> 
                                <tr class="bg-dark"> 
                                  <th>Work Description</th>
                                  <th>Attachement</th>
                                  <th><button type="button" id="add_field_button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-plus fa-fw"></i>
                                    </button></th>
                                </tr>
                              </thead> 
                              <tbody class="input_fields_wrap">

                                <?php
                                  $sql_role_exwork = mysqli_query($con,"SELECT * FROM hr_emp_dpr_extra_work WHERE unique_id='$unique_id' ORDER BY id");
                                  $j=1;
                                  while($fetch_exwork = mysqli_fetch_object($sql_role_exwork)){
                                ?>
                                <tr>
                                  <td>  
                                    <input type="text" class="form-control" name="exdes[]" id="exdes" autocomplete="off" placeholder="Enter Work Description" value="<?php echo $fetch_exwork->work;?>" >
                                  </td>
                                  <td>
                                      <input type="file" class="form-control" name="attach_po[]" id="attach_po" value="<?php echo $fetch_exwork->attch;?>" >

                                      <input type="hidden" class="form-control" name="attach_po1[]" id="attach_po1" value="<?php echo $fetch_exwork->attch;?>" >
                                      <a href="upload/dpr_attachment/<?php echo $fetch_exwork->attch; ?>" id="file_link" target="_blank"><?php echo $fetch_exwork->attch; ?></a>
                                  </td>
                                  <td>
                                    <button type="button" class="btn btn-danger btn-xs remove_field" id="remove_field" style="margin-top:3px;">X</button>
                                  </td>
                                </tr>
                                <?php $j++; } ?>
                              </tbody>
                            </table>
                          </div>
                       </div>
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4 class="border-bottom fw-bolder">Roles And Responsibility :</h4>
                          <div class="table-responsive">
                            <table class="table table-bordered">
                              <thead> 
                                <tr class="bg-dark"> 
                                  <th>Work Description</th>
                                  <th class="size_td">Tgt No of Qty</th>
                                  <th class="size_td">Act No of Qty</th>
                                  <th class="size_td">TGT Percentage %</th>
                                  <th class="size_td">Act Percentage %</th>
                                  <th>Role</th>
                                </tr>
                              </thead> 
                              <tbody class="input_fields_wrap1">
                                <?php

                                  $sql_role = mysqli_query($con,"SELECT * FROM hr_emp_dpr_details WHERE unique_id='$unique_id' ORDER BY id");
                                  $i=1;
                                  while($fetch_role = mysqli_fetch_object($sql_role)){
                                ?>
                                <tr>
                                  <td>  
                                    <input type="text" class="form-control" name="des[]" id="des" autocomplete="off" placeholder="Enter Work Description" value="<?php echo $fetch_role->work;?>" readonly>
                                  </td>
                                  <td>
                                      <input type="number" name="qty[]" placeholder="Enter qty" min="0" id="qty" class="form-control" value="<?php echo $fetch_role->qty;?>" readonly>
                                  </td>
                                  <td>
                                      <input type="number" name="actqty[]" placeholder="Enter qty" min="0" id="actqty" class="form-control" value="<?php echo $fetch_role->act_qty;?>" required>
                                  </td>
                                  <td><input type="number" name="per[]" id="per" class="form-control" required autocomplete="off" min="0" placeholder="Enter Percentage" value="<?php echo $fetch_role->percentage;?>" readonly></td>

                                  <td><input type="number" name="actper[]" id="actper" class="form-control" required autocomplete="off" min="0" placeholder="Enter Percentage" value="<?php echo $fetch_role->act_percentage;?>"></td>
                                  <td>  
                                    <input type="text" class="form-control" name="role[]" id="role" autocomplete="off" placeholder="Enter Role" value="<?php echo $fetch_role->role;?>" readonly>
                                  </td>
                                </tr>
                                <?php $i++; } ?>
                              </tbody>
                            </table>
                          </div>
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                               <h5 class="error_msg " id="error_msg" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                               <h5 class="respstr " id="respstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                            </div>
                         </div>
                          <div class="pull-right">
                             <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success">   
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

<script>
    $(document).ready(function(){
        punchin();
        //extra work
        var wrapper = $('.input_fields_wrap');
            var add_button = $('#add_field_button');
            var y = 1;

            // Function to add new fields
            $(add_button).click(function(e){
                e.preventDefault();
                $(wrapper).append('<tr id="append"><td><input type="text" class="form-control" name="exdes[]" id="exdes'+y+'" data-id='+y+' autocomplete="off" placeholder="Enter Work Description" required></td><td><input type="file" name="attach_po[]" id="attach_po'+y+'" class="form-control" required></td><td><button class="btn btn-danger btn-xs remove_field">X</button></td></tr>');
                y++;
            });

            // Event delegation for dynamically added remove buttons
            $(wrapper).on('click', '.remove_field', function(e){
                e.preventDefault();
                $(this).closest('tr').remove();
            });

        //error msg
        $("#itemsbmt").click(function() {
        
           var msg = $("#itemmsg").val();
           if (msg == '') {
              $('#itemmsg').css("border", "1px solid #ec1313");
              $('#itemmsg').focus();
              $("#error_msg").text("! Enter message.. ");
              $(".error_msg").show().delay(3000).fadeOut();
              return false;
           }
       });
     
    });
</script>
<script type="text/javascript">
    function punchin() {
        var fetchId = '<?php echo $id; ?>';
        var uniqueId = '<?php echo $unique_id; ?>';
        var punchin = $("#dprd").val();
        if (punchin != '') {
          $.ajax({
            url: "searching_field_ajax.php",
            data: { punchin : punchin },
            type: 'POST',
            success: function(responseData) {
              var jsonData = JSON.parse(responseData);
              $("#punin").val(jsonData[0].p_in_time);
              $("#punout").val(jsonData[0].p_out_time);
              $("#loc_type").val(jsonData[0].loc_type);

              if (jsonData[0].loc_type !== "office") {
                   // && jsonData[0].loc_type !==''
                  alert("Not eligible because You are not an office employee on this Date");
                  window.location.href = 'edit_dpr.php?fetch_id=' + fetchId + '&unique=' + uniqueId;
              }
            },
          });
        }
    }

  $('.date').datetimepicker({
       allowInputToggle: true,
       showClose: true,
       showClear: true,
       showTodayButton: true,
       format:'DD-MM-YYYY',
       icons: {
        time:'fa-sharp fa-solid fa-alarm-clock',
        date:'fa-duotone fa-trash-can',
        up:'fa fa-chevron-up',
        down:'fa fa-chevron-down',
        previous:'fa fa-chevron-left',
        next:'fa fa-chevron-right',
        today:'fa fa-chevron-up',
        clear:'fa fa-trash',
        close:'fa fa-close'
      },
   });
</script>

