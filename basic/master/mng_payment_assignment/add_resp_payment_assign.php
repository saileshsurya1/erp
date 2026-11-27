<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>
<?php
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $fetch_query = mysqli_query($con, "SELECT * FROM `coll_collection_assignment_resp` WHERE `id`=" . $edit_id);
    if ($fetch_query && $fetch = mysqli_fetch_object($fetch_query)) {
        $resp_name = $fetch->resp_name;
        $payment_type = $fetch->payment_type;
        $buffer_days = $fetch->buffer_days;
        $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
        $created_by = $fetch->created_by;
    }
}
?>

<?php
    if (isset($_POST['adtsbmt'])) {
    
        $resp_name = mysqli_real_escape_string($con, $_POST['resp_name']);
        $payment_type = mysqli_real_escape_string($con, $_POST['payment_type']);
        $buffer_days = mysqli_real_escape_string($con, $_POST['buffer_days']);
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];

        // Duplicate check
        $splyqr = mysqli_query($con, "SELECT id FROM coll_collection_assignment_resp 
            WHERE payment_type ='$payment_type' AND resp_name='$resp_name'");

        if (mysqli_num_rows($splyqr) > 0) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                  <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                title: 'warning',
                                html: 'Employee is already exist.!!',
                                text: 'Duplicate Employee.',
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            }).then(function() {
                                // window.history.back();
                                exit();
                            });
                        });
                    </script>";
        }else{
            try {
    
                mysqli_begin_transaction($con);
                // Insert main
                mysqli_query($con, "INSERT INTO coll_collection_assignment_resp
                    (resp_name, payment_type, buffer_days, created_by, created_on, status)
                    VALUES ('$resp_name','$payment_type','$buffer_days','$created_by','$created_on','1')");
        
                $last_id = mysqli_insert_id($con);
        
                // Insert history
                mysqli_query($con,"INSERT INTO coll_collection_assignment_resp_hsty
                    (coll_id, action_by, status, remarks, msg, created_on, ip_add)
                    VALUES
                    ('$last_id', '$created_by', '1', 'Raised','Successfully Created', '$created_on', '$ip_address')");
        
                mysqli_commit($con);
        
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'RESP PERSON FOR PAYMENT ASSIGNMENT',
                                    text: 'Successfully Added!',
                                    icon: 'success',
                                    confirmButtonColor: '#449d44'
                                }).then(function() {
                                    window.location.replace('resp_payment_assign_list.php?lo_type=all_req');
                                });
                            });
                        </script>";
        
            } catch (Exception $e) {
        
                mysqli_rollback($con);
        
                // Error handling
                  echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Error creating records. Please try again.',
                                    icon: 'error',
                                    confirmButtonColor: '#d33'
                                }).then(function() {
                                    // window.history.back();
                                    exit();
                                });
                            });
                        </script>";
            }
        }
    }
?>

<?php
    if (isset($_POST['upadtsbmt'])) {
    
        $resp_name = mysqli_real_escape_string($con, $_POST['resp_name']);
        $payment_type = mysqli_real_escape_string($con, $_POST['payment_type']);
        $buffer_days = mysqli_real_escape_string($con, $_POST['buffer_days']);
        $updated_by = $_SESSION['ERP_SESS_ID'];
        $updated_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $edit_id = intval($_GET['edit_id']);

        // Duplicate check
        $check = mysqli_query($con, "SELECT id FROM coll_collection_assignment_resp 
            WHERE payment_type='$payment_type' 
            AND resp_name='$resp_name' 
            AND id != '$edit_id'");
    
            if (mysqli_num_rows($check) > 0) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                      <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'warning',
                                    html: 'Employee is already exist.!!',
                                    text: 'Duplicate Employee.',
                                    icon: 'warning',
                                    confirmButtonText: 'OK'
                                }).then(function() {
                                    // window.history.back();
                                    exit();
                                });
                            });
                        </script>";
            }else{
                try {
    
                    mysqli_begin_transaction($con);
    
                    // Update
                    mysqli_query($con, "UPDATE coll_collection_assignment_resp 
                        SET payment_type='$payment_type',
                            buffer_days='$buffer_days',
                            status='1'
                        WHERE id='$edit_id'");
            
                    // History
                    mysqli_query($con,"INSERT INTO coll_collection_assignment_resp_hsty 
                        (coll_id, action_by, status, remarks, msg, created_on, ip_add) 
                        VALUES 
                        ('$edit_id', '$updated_by', '1', 'Updated', 'Successfully Updated', '$updated_on', '$ip_address')");
            
                    mysqli_commit($con);
            
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({
                                        title: 'RESP PERSON FOR PAYMENT ASSIGNMENT',
                                        text: 'Successfully Updated!',
                                        icon: 'success',
                                        confirmButtonColor: '#449d44'
                                    }).then(function() {
                                        window.location.replace('resp_payment_assign_list.php?lo_type=all_req');
                                    });
                                });
                            </script>";
    
                } catch (Exception $e) {
            
                    mysqli_rollback($con);
            
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'Error creating records. Please try again.',
                                        icon: 'error',
                                        confirmButtonColor: '#d33'
                                    }).then(function() {
                                        // window.history.back();
                                        exit();
                                    });
                                });
                            </script>";
                }
            }
    }
?>




<title><?php if(isset($_GET['edit_id'])) { echo "UPDATE RESP PERSON FOR PAYMENT ASSIGNMENT"; } else { echo "ADD RESP PERSON FOR PAYMENT ASSIGNMENT" ;} ?></title>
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
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function () {
    $("#adtsbmt").click(function (e) {
      let resp_name = $("#resp_name").val().trim();
      let payment_type = $("#payment_type").val().trim();
      let buffer_days = $("#buffer_days").val().trim();
      
      if (resp_name === '') {
        showValidationAlert("#resp_name", "EMP Name", "Please Select the EMP Name.");
        return false;
      }
      if (payment_type === '') {
        showValidationAlert("#payment_type", "Missing Payment Type", "Please Select the Payment Type.");
        return false;
      }

      if (buffer_days === '') {
        showValidationAlert("#buffer_days", "Missing Buffer Days", "Please enter the Buffer Days.");
        return false;
      }

      if (parseInt(buffer_days) < 0) {
        showValidationAlert("#buffer_days", "Invalid Buffer Days", "Buffer Days must be Positive number.");
        return false;
      }

      return true; // Allow form submission
    });
  });

  function showValidationAlert(selector, title, message) {
    $(selector).css("border", "1px solid #ec1313");
    Swal.fire({
      icon: 'warning',
      title: title,
      text: message,
      confirmButtonColor: '#3085d6'
    }).then(() => {
      $(selector).focus();
    });
  }
</script>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center"><?php if (isset($_GET['edit_id'])){ echo "UPDATE"; }else{echo "ADD";} ?> RESP PERSON FOR PAYMENT ASSIGNMENT
               <span class="float-right list_icon mt-1">
                <?php //if (!isset($_GET['points_no'])) { ?>
                 <a href="" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                <?php //} ?>
              </span>
            </h4>
         </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
             <div class="panel-body p-1">
                <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                             <label for="resp_name">EMP Name</label>
                             <?php if (isset($_GET['edit_id'])){ ?>
                                 <select name="resp_name" class="form-control" id="resp_name" readonly>
                                    <option value="<?php echo $resp_name; ?>"><?php echo getAllemployeedetails($con,$resp_name);?></option>
                                 </select>
                             <?php }else{ ?>
                                 <select name="resp_name" class="form-control select2" id="resp_name">
                                    <option value="">--- SELECT EMP NAME ---</option>
                                    <?php echo getEmployeeselectOption($con); ?>
                                 </select>
                             <?php } ?>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="buffer_days">Payment Type</label>
                          <select name="payment_type" id="payment_type" class="form-control select2">
                            <option value="">--SELECT PAYMENT TYPE--</option>
                            <option value="EPC" <?php if($payment_type=='EPC') echo 'selected'; ?>>EPC</option>
                            <option value="RESCO" <?php if($payment_type=='RESCO') echo 'selected'; ?>>RESCO</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="buffer_days">Buffer Days</label>
                          <input type="number" id="buffer_days" name="buffer_days" class="form-control" min="0" placeholder="Enter Buffer days" value="<?php echo $buffer_days; ?>" required>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="margin-top:22px;">
                        <input type="submit" name="<?php if (isset($_GET['edit_id'])){ echo "upadtsbmt"; }else{echo "adtsbmt";} ?>" value="<?php if (isset($_GET['edit_id'])){ echo "UPDATE"; }else{echo "ADD";} ?>" id="adtsbmt" class="btn btn-success">   
                      </div>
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
