<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once '../../new_header.php' ;
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
    $id=$_GET['id'];            
    $query = mysqli_query($con,"SELECT * FROM `fin_payment_access` WHERE id='".$id."'");
    $fetch = mysqli_fetch_object($query); 
    // Fetch employee names assigned to the payment access
    $sql = "SELECT x.*, m.fullname FROM `fin_payment_access` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`";
    $result = mysqli_query($con, $sql);
    $employee_ids = explode(', ', $fetch->employees);
    $employee_names = array();
    foreach ($employee_ids as $employee_id) {
        $emp_query = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE  `id` = '$employee_id'");
        if ($emp_row = mysqli_fetch_assoc($emp_query)) {
            $employee_names[] = $emp_row['fullname'];
        }
    }
?>
      <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center fw-bolder" style="color:#900c09;">PAYMENT REQUEST ACCESS</h4>
              </div>
            </div>        
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="text-right">
                  <button onClick='javascript:location.href="mngpaymentdtls.php"' class="btn btn-primary mr-2">Back to List</button>
                </div>
              </div>
            </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="fw-bolder border-bottom" style="color: #148c98;"><strong>Payment Request Access:</strong></h4>
              <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
                  <div class="form-group">
                    <label class="fw-bolder border-bottom" style="color: black;"><strong>Payment Request Type:</strong></label>
                    <?php echo $fetch->payment; ?>
                  </div>
                  <div class="form-group">
                    <label class="fw-bolder border-bottom" style="color: black;"><strong>Type:</strong></label>
                    <?php if($fetch->type == 0) { ?>
                      <span>Normal</span>
                    <?php }else{ ?>
                      <span style="color:red">Urgent</span>
                    <?php } ?>
                  </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="prepared_by">Created By:- </label>
                    <?php echo ($fetch->created_by != '' && ($result = $con->query("SELECT fullname FROM mstr_emp WHERE id = '".$fetch->created_by."'")->fetch_assoc())) ? $result['fullname'] : "Not Available"; ?>
                  </div>
                  <div class="form-group">
                    <label for="prepared_on">Created On:-</label>
                    <?php echo $fetch->created_on; ?>
                  </div>
                  <div class="form-group">
                    <label for="code">Employee Assigned:-</label>
                    <?php echo implode(', ', $employee_names);?>
                  </div>
                </div>
              </div>      
            </div>      
          </div>
          </div>        
        </section>
      </div>  
    <?php require_once('../../new_footer.php');?>

