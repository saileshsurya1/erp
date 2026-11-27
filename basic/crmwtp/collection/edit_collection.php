<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>
<?php
  if(isset($_GET['fetch_id'])){
    $id=$_GET['fetch_id'];
    $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_collection_list` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` and x.`id`='$id' ");
    $fetch=mysqli_fetch_object($result);

  }
   
?>
<?php
if (isset($_POST['po'])) {
    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "crmwtp/collection/pending_collection.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $deptid = getdeptid($con, $sessionid);
    $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');

    $customer_id = mysqli_real_escape_string($con, $_POST['customer_id']);
    $date=mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['date'])));
    $utr_no = mysqli_real_escape_string($con, $_POST['utr_no']);
    $coll_date = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['coll_date'])));
    $factory = mysqli_real_escape_string($con, $_POST['factory']);
    $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
    $unique_code=date('YmdHis');
    $file = $_FILES['collattachment']['name'];
    $file1 =$fetch->attachment;
    if ($file=='') {
      $attach_coll=$file1;
    } else {
      $attach_coll=$file;
    }

    $created_on = date("Y-m-d H:i:s");
    $createdby = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $remark = mysqli_real_escape_string($con, $_POST['itemmsg']);

    $notificationmsg = "Collection " . $unique_code . " is updated by " . $created_by . " and is waiting for 1st stage approval on your side."; //notification msg
    
    // Start transaction
    mysqli_begin_transaction($con);

    try {
        // Update `crmwtp_collection_list`
        $sql_update = mysqli_query($con, "UPDATE `crmwtp_collection_list` SET  
          `utr_no` = '$utr_no', 
          `coll_date` = '$coll_date', 
          `customer_id` = '$customer_id', 
          `collected_amount` = '$total_amount',
          `attachment` = '$attach_coll', 
          `factory` = '$factory', 
          `stage` = '0', 
          `finance_status` = '0' 
        WHERE `id` = '$id'");

        if (!$sql_update) {
            throw new Exception("Failed to update crmwtp_collection_list: " . mysqli_error($con));
        }

        // Check if a new file was uploaded and move it
        if (!empty($_FILES['collattachment']['name'])) {
            if (!move_uploaded_file($_FILES['collattachment']['tmp_name'], 'upload/coll_attachment/'.$attach_coll)) {
                throw new Exception("Failed to move uploaded file.");
            }
        }

        // Insert into `crmwtp_collection_list_history`
        $sql2 = mysqli_query($con, "INSERT INTO `crmwtp_collection_list_history`(`co_id`, `action_by`, `status`, `app_status`, `created_on`, `ip_add`, `msg`, `stage_remark`) 
        VALUES ('$id', '$createdby', '1', '0', '$created_on', '$ip_address', '$remark', 'Updated')");

        if (!$sql2) {
            throw new Exception("Failed to insert into crmwtp_collection_list_history: " . mysqli_error($con));
        }

        // Save the notice
        saveNotice($con, $id, "Collection Details", '', "crmwtp/collection/pending_collection.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);

        // Commit transaction
        mysqli_commit($con);

        echo "<script>alert('Collection Updated Successfully.');window.location.replace('user_collection.php?lo_type=user_all');</script>";

    } catch (Exception $e) {
        // Rollback transaction in case of an error
        mysqli_rollback($con);
        echo "<script>alert('Failed to update Collection. Please try again.');window.location.replace('edit_collection.php');</script>";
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
  .cursor {
      pointer-events: none;
      opacity: 0.4;
    }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">UPDATE COLLECTION DETAILS
               <span class="float-right list_icon mt-1">
                 <a href="user_collection.php?lo_type=user_all"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                        <div class="form-group">
                          <label for="enter_by">Enter By:</label>
                            <select name="enter_by" id="enter_by" class="form-control" readonly>
                              <?php
                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                                $efq=mysqli_query($con,$eq);  
                                while ($egq = mysqli_fetch_object($efq)){ 
                                  echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                }
                              ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="date">Date:</label>
                          <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('d-m-Y', strtotime($fetch->date)); ?>"  class="form-control datepicker" autocomplete="off" readonly>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group" id="emp_id_err">
                          <label for="customer_id">Customer Name:</label>
                            <select name="customer_id" id="customer_id" class="form-control select2">
                              <option value="">--Select--</option> 
                              <?php
                                $selected_customer_id = $fetch->customer_id; 
                                $res = mysqli_query($con,"SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1'");
                                  if (mysqli_num_rows($res) > 0) {
                                    while ($row = mysqli_fetch_object($res)) {
                                      $selected = ($row->id == $selected_customer_id) ? 'selected' : '';
                                      echo "<option value='" . $row->id . "' $selected>" . $row->companynm . "</option>";
                                    }
                                  }
                              ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="factory">Factory</label>
                          <select name="factory" id="factory" class="form-control select2">
                            <option value="">--Select--</option> 
                            <?php
                               $selected_factory = $fetch->factory;
                               $orgn = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `status` = '1'");
                              while ($rowadd = mysqli_fetch_object($orgn)) {
                                $selected = ($rowadd->id == $selected_factory) ? 'selected' : '';
                                echo "<option value='" .$rowadd->id."' $selected>".$rowadd->factory_name ."</option>";
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="dprd">Collection Date:</label>
                           <div class="input-group date">
                              <input type="text" name="coll_date" id="datetimepicker1" class="form-control "  value="<?php echo date('d-m-Y', strtotime($fetch->coll_date)); ?>" placeholder="Collection Date">
                              <span class="input-group-addon" id="dprd1"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                           </div>
                        </div>
                      </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="total_amount">Total Amount:</label>
                           <input type="text" name="total_amount" id="total_amount" value="<?php echo $fetch->collected_amount; ?>" class="form-control" placeholder="Enter Amount" autocomplete="off" >
                        </div>
                       </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="utr_no">UTR No:</label>
                            <input type="text" name="utr_no" id="utr_no" value="<?php echo $fetch->utr_no; ?>"  class="form-control" placeholder="Enter UTR no" autocomplete="off" >
                          </div>
                       </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="collattachment">Attach:</label>
                            <input type="file" class="form-control" name="collattachment" id="collattachment">
                            <?php if (!empty($fetch->attachment)): ?>
                              <br>
                              <a href="upload/coll_attachment/<?php echo $fetch->attachment; ?>" target="_blank">
                                <?php echo $fetch->attachment; ?>
                              </a>
                            <?php else: ?>
                              <small id="fileName" class="form-text text-muted">No file selected</small>
                            <?php endif; ?>
                          </div>
                       </div>
                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                             <label for="itemmsg">Remarks :</label>
                             <textarea name="itemmsg" id="itemmsg" placeholder="Enter Remarks" class="form-control" rows="2"></textarea>
                             <input type="hidden" class="form-control" name="loc_type" id="loc_type">
                          </div>
                       </div>
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="pull-right">
                            <input type="submit" value="UPDATE" name="po" id="po" class="btn btn-success">   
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
      $(function() {
        $('#datetimepicker1,#datetimepicker2').datetimepicker({
          format: 'DD-MM-YYYY',
          widgetPositioning: {
            horizontal: 'auto',
            vertical: 'bottom'
          }
        });
      });
    </script>
    
<script>
  $(document).ready(function() {
    $("#po").click(function() {

      var customer_id = $("#customer_id").val();
      var factory = $("#factory").val();
      var coll_date = $("#datetimepicker1").val();
      var total_amount = $("#total_amount").val();
      var utr_no = $("#utr_no").val();
      var collattachment = $("#collattachment").val();
      var itemmsg = $("#itemmsg").val();

      if (customer_id == '') {
        $('#customer_id').css("border", "2px solid #ec1313");
        alert("Please select a Customer Name.");
        $('#customer_id').focus();
        return false;
      } else if (factory == '') {
        $('#customer_id').css("border", "1px solid #D3D3D3");
        $('#factory').css("border", "2px solid #ec1313");
        alert("Please select a Factory.");
        $('#factory').focus();
        return false;
      } else if (coll_date == '') {
        $('#customer_id,#factory').css("border", "1px solid #D3D3D3");
        $('#datetimepicker1').css("border", "2px solid #ec1313");
        alert("Please enter a Collection Date.");
        $('#datetimepicker1').focus();
        return false;
      } else if (total_amount == '' || isNaN(total_amount)) {
        $('#customer_id,#factory,#datetimepicker1').css("border", "1px solid #D3D3D3");
        $('#total_amount').css("border", "2px solid #ec1313");
        alert("Please enter a valid Total Amount.");
        $('#total_amount').focus();
        return false;
      } else if (utr_no == '') {
        $('#customer_id,#factory,#datetimepicker1,#total_amount').css("border", "1px solid #D3D3D3");
        $('#utr_no').css("border", "2px solid #ec1313");
        alert("Please enter the UTR No.");
        $('#utr_no').focus();
        return false;
      } else if (itemmsg == '') {
        $('#customer_id,#factory,#datetimepicker1,#total_amount,#utr_no').css("border", "1px solid #D3D3D3");
        $('#itemmsg').css("border", "2px solid #ec1313");
        alert("Please enter Remarks.");
        $('#itemmsg').focus();
        return false;
      } else {
        return true;
      }
    });
  });


 document.getElementById('collattachment').addEventListener('change', function() {
    var fileName = this.files[0] ? this.files[0].name : 'No file selected';
    var fileLink = document.getElementById('fileNameLink');
    
    if (fileLink) {
        fileLink.textContent = fileName;
        fileLink.href = 'upload/coll_attachment';  
    } else {
        document.getElementById('fileName').textContent = fileName;
    }
});


</script>

