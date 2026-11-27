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
    $id =$_GET['fetch_id'];
    $sql = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
   $fetch = mysqli_fetch_object($sql);

  }
   
?>
<?php
if (isset($_POST['po'])) {
    //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $url = "crmwtp/do_details/approval_do_details.php?lo_type=pending";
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

    $last_id_qry = mysqli_query($con, "SELECT so_no FROM crmwtp_solist WHERE so_no != '' ORDER BY id DESC LIMIT 1;");
    $count = mysqli_num_rows($last_id_qry);

    if ($count >= 1) {
        $get_last_id = mysqli_fetch_object($last_id_qry);
        $q_no = $get_last_id->so_no;
        $get_last = explode("/", $q_no);
        $inc_id = $get_last[3] + 1;
    } else {
        $inc_id = 1;
    }

    $year = (date('m') > 3) ? date('Y') . "-" . (date('y') + 1) : (date('Y') - 1) . "-" . date('y');

    $cmpny_nme = mysqli_real_escape_string($con, $_POST['cmpny_nme']);
    $compny_addrss = mysqli_real_escape_string($con, $_POST['compny_addrss']);
    $customer_id = mysqli_real_escape_string($con, $_POST['customer_id']);
    $date = date('Y-m-d');
    $po_no = mysqli_real_escape_string($con, $_POST['po_no']);
    $so_date = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['so_date'])));
    $factory = mysqli_real_escape_string($con, $_POST['factory']);
    $factory_contact = mysqli_real_escape_string($con, $_POST['factory_contact']);
    $factory_cell = mysqli_real_escape_string($con, $_POST['factory_cell']);
    $delivery_schedule = mysqli_real_escape_string($con, $_POST['delivery_schedule']);
    $status = '1';
    $so_no = 'SI/' . $year . '/DO/' . $inc_id;
    $po_id = mysqli_real_escape_string($con, $_POST['po_id']);
    $created_on = date("Y-m-d H:i:s");
    $createdby = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $remark = mysqli_real_escape_string($con, $_POST['itemmsg']);

    $notificationmsg = "DO " . $so_no . " is created by " . $created_by . " and is waiting for 1st stage approval on your side."; //notification msg

    // Start transaction
    mysqli_begin_transaction($con);

    try {
        $sql_insert = mysqli_query($con, "INSERT INTO crmwtp_solist(date, po_id, so_no, so_date, customer_id, po_no, factory, factory_contact, factory_cell, delivery_schdl, created_by, created_on, so_status, stage, status) VALUES ('$date', '$po_id', '$so_no', '$so_date', '$customer_id', '$po_no', '$factory', '$factory_contact', '$factory_cell', '$delivery_schedule', '$createdby', '$created_on', '0', '0', '$status')");

        if (!$sql_insert) {
            throw new Exception("Failed to insert into crmwtp_solist.");
        }

        $last_id = mysqli_insert_id($con);

        $nm = count($_POST['material']);

        for ($i = 0; $i < $nm; $i++) {
            $material = mysqli_real_escape_string($con, $_POST['material'][$i]);
            $qty_appv = mysqli_real_escape_string($con, $_POST["qty_appv"][$i]);
            $qty_ord = mysqli_real_escape_string($con, $_POST["qty_ord"][$i]);
            $qty_issue = mysqli_real_escape_string($con, $_POST["qty_issue"][$i]);
            $qty_pend = mysqli_real_escape_string($con, $_POST["qty_pend"][$i]);
            $balance = $qty_pend - $qty_appv;

            if ($qty_appv != '') {
                $quote_qry = mysqli_query($con, "INSERT INTO crmwtp_soitems(so_id, po_no, material_id, qty_ord, so_issue, qty_pend, qty_apprv, qty_balance)VALUES ('$last_id', '$po_no', '$material', '$qty_ord', '$qty_issue', '$qty_pend', '$qty_appv', '$balance')");
                
                if (!$quote_qry) {
                    throw new Exception("Failed to insert into crmwtp_soitems.");
                }
            }

            $sql2 = mysqli_query($con, "INSERT INTO `crmwtp_solist_history`(`do_id`, `action_by`, `status`, `app_status`, `created_on`, `ip_add`, `msg`, `stage_remark`) VALUES ('$last_id', '$createdby', '1', '0', '$created_on', '$ip_address', '$remark', 'Request Raised')");

            if (!$sql2) {
                throw new Exception("Failed to insert into crmwtp_solist_history.");
            }

            saveNotice($con, $last_id, "DO Details", '', "crmwtp/do_details/approval_do_details.php?lo_type=pending", '', $notificationmsg, $reciever, $sessionid, $created_on);
        }

        // Commit transaction
        mysqli_commit($con);

        echo "<script>alert('DO Added and notification sent Successfully.');window.location.replace('user_do_details.php?lo_type=user_all');</script>";

    } catch (Exception $e) {
        // Rollback transaction in case of an error
        mysqli_rollback($con);
        echo "<script>alert('Failed to add DO. Please try again.');window.location.replace('add_do_details.php');</script>";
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
            <h4 class="alert-success p-3 fw-bolder text-center">ADD DO
               <span class="float-right list_icon mt-1">
                 <a href="user_do_details.php?lo_type=user_all"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                             <label for="dprd">DO Date</label>
                             <div class="input-group date">
                                <input type="text" name="so_date" id="datetimepicker1" class="form-control " value="<?php echo date('d-m-Y', strtotime($fetch->so_date)); ?>" placeholder="DO Date" onblur="punchin()">
                                <span class="input-group-addon" id="dprd1"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                             </div>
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
                               <label for="po_no">SO No</label>
                                <select name="po_no" id="po_no" class="form-control select2">
                                  <option value="">--Select--</option>
                                </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="factory">Factory</label>
                                <select name="factory" id="factory" class="form-control select2">
                                  <option value="">--Select--</option> 
                                  <?php
                                     $orgn = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `status` = '1'");
                                    while ($rowadd = mysqli_fetch_object($orgn)) {
                                      echo "<option value='" .$rowadd->id."'>".$rowadd->factory_name ."</option>";
                                    }
                                  ?>
                                </select>
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_contact">SO Contact</label>
                               <input type="text" name="po_contact" id="po_contact" placeholder="Contact Number" value="" class="form-control" autocomplete="off" readonly="">
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="factory_contact">Factory Contact</label>
                               <input type="text" name="factory_contact" id="factory_contact" placeholder="Contact Number" value="" class="form-control" autocomplete="off" readonly="">
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_cell">SO Cell</label>
                               <input type="text" name="po_cell" id="po_cell" placeholder="Cell Number" value="" class="form-control" autocomplete="off" readonly="">
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="factory_cell">factory Cell</label>
                               <input type="text" name="factory_cell" id="factory_cell" value="" placeholder="Cell Number" class="form-control" autocomplete="off" readonly="">
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="organisation">Organisation</label>
                                <input type="text" name="organisation" id="organisation" placeholder="Organisation" value="" class="form-control" autocomplete="off" readonly="">
                                <input type="hidden" name="po_id" id="po_id" value="" class="form-control">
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
                          <h4 class="border-bottom fw-bolder">Material Details:</h4>
                          <div class="table-responsive">
                            <table class="table table-bordered">
                              <thead> 
                                <tr class="bg-dark"> 
                                  <th>
                                    <input type="checkbox" name="selectall" class="checkall cursor" value="all">
                                  </th>
                                  <th>SlNo</th>
                                  <th>Material</th>
                                  <th>UOM</th>
                                  <th>HSN</th>
                                  <th>Qty Ord</th>
                                  <th>DO Issued</th>
                                  <th>Qty Pend</th>
                                  <th>Qty Required</th>
                                  <th>Balance</th>
                                </tr>
                              </thead> 
                              <tbody id="poitem_list"></tbody>
                            </table>
                          </div>
                         <div class="form-row">
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="customer_id">DELIVERY SCHEDULE </label>
                              </div>
                            </div>
                            <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule">
                              </div>
                            </div>
                          </div>
                          <div class="pull-right">
                             <input type="submit" name="po" id="po" class="btn btn-success">   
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
          var factory = $("#factory").val();
          var customer_id = $("#customer_id").val();
          var po_no = $("#po_no").val();
          var so_date = $("#datetimepicker1").val();
          var delivery_schedule = $("#delivery_schedule").val();
          var organisation = $("#organisation").val();
          if (customer_id == '') {
            $('#customer_id').css("border", "2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
          } else if (po_no == '') {
            $('#customer_id').css("border", "1px solid #D3D3D3");
            $('#po_no').css("border", "2px solid #ec1313");
            alert("Select PO Number.");
            $('#po_no').focus();
            return false;
          } else if (factory == '') {
            $('#customer_id,#po_no').css("border", "1px solid #D3D3D3");
            $('#factory').css("border", "2px solid #ec1313");
            alert("Select Factory Name.");
            $('#factory').focus();
            return false;
          } else if (so_date == '') {
            $('#customer_id,#factory,#po_no').css("border", "1px solid #D3D3D3");
            $('#datetimepicker1').css("border", "2px solid #ec1313");
            alert("Enter SO Date.");
            $('#datetimepicker1').focus();
            return false;
          } else if (organisation == '') {
            $('#customer_id,#factory,#po_no,#datetimepicker1').css("border", "1px solid #D3D3D3");
            $('#organisation').css("border", "2px solid #ec1313");
            alert("Enter Organisation.");
            $('#organisation').focus();
            return false;
          } else if (delivery_schedule == '') {
            $('#customer_id,#factory,#po_no,#so_date,#organisation').css("border", "1px solid #D3D3D3");
            $('#delivery_schedule').css("border", "2px solid #ec1313");
            alert("Enter Delivery Schedule.");
            $('#delivery_schedule').focus();
            return false;
          } else if ($('input[type=checkbox]:checked').length == 0) {
            alert("Please select at least one  Material");
            return false;
          } else {
            return true;
          }
        });
      });
    </script>
    <script>
      $(document).ready(function() {
        getcollection_po();
        // getPoItems();
        
        $("#customer_id").change(function() {

          getcollection_po();
        });
        $(".checkall").click(function() {
          $(".checkbtntt").prop('checked', $(this).prop('checked'));
          //$('.qtt').attr('readonly', false);
        });

      function abc(){
        var po_no = $('#po_no').val();
        var customer = $('#customer_id').val();
        alert(po_no);
        if (po_no != "") {
          $.ajax({
            url: "searching_data.php",
            data: {
              po_no: po_no,
              customer: customer
            },
            type: 'POST',
            success: function(response) {
              var resp = JSON.parse($.trim(response));
              $('#po_contact').val(resp['po_contact']);
              $('#po_cell').val(resp['po_cell']);
              $('#organisation').val(resp['po_org']);
              $('#po_id').val(resp['po_id']);
              getPoItems();
            }
          });
        } else if (po_no == '') {
          getPoItems();
          $('#po_contact').val('');
          $('#po_cell').val('');
          $('#organisation').val('');
          $('#po_id').val('');
        }
      }
        $("#po_no11").change(function() {
          var po_no = $(this).val();
          var customer = $('#customer_id').val();
          if (po_no != "") {
            $.ajax({
              url: "searching_data.php",
              data: {
                po_no: po_no,
                customer: customer
              },
              type: 'POST',
              success: function(response) {
                var resp = JSON.parse($.trim(response));
                $('#po_contact').val(resp['po_contact']);
                $('#po_cell').val(resp['po_cell']);
                $('#organisation').val(resp['po_org']);
                $('#po_id').val(resp['po_id']);
                getPoItems();
              }
            });
          } else if (po_no == '') {
            getPoItems();
            $('#po_contact').val('');
            $('#po_cell').val('');
            $('#organisation').val('');
            $('#po_id').val('');
          }
        });
        $("#factory").change(function() {
          var factory = $(this).val();
          if (factory != "") {
            $.ajax({
              url: "searching_data.php",
              data: {
                factory: factory
              },
              type: 'POST',
              success: function(response) {
                var resp = JSON.parse($.trim(response));
                $('#factory_contact').val(resp['factory_contact']);
                $('#factory_cell').val(resp['factory_cell']);
              }
            });
          } else if (factory == '') {
            $('#factory_contact').val('');
            $('#factory_cell').val('');
          }
        });
      });

      function getPoItems() {
        var po_no = $('#po_no').val();
        alert(po_no);
        var customer = $('#customer_id').val();
        if (po_no != "") {
          $.ajax({
            url: "get_poitems.php",
            data: {
              po_no: po_no,
              customer: customer
            },
            type: 'POST',
            success: function(response) {
              var resp = $.trim(response);
              $('#poitem_list').html(resp);
            }
          });
        } else if (po_no == '') {
          $('#poitem_list').html('');
        }
      }
    </script>

    <!-- ////? -->
  <script type="text/javascript">
      function getcollection_po() {
        abc();
        var customer = $('#customer_id').val();
        var id ="<?php echo $id; ?>";
        if (customer != "") {
          $.ajax({
            url: "searching_data.php",
            data: {
              socustmr_id: customer,id
            },
            type: 'POST',
            success: function(response) {
              var resp = $.trim(response);
              $('#po_no').html(resp);
              
            }
          });
        } else if (customer == '') {
          $('#po_no').html('');
        }
      }

      function getbalance(str) {
        var qty = $('#qty_appv' + str).val();
        var qty_pend = $('#qty_pend' + str).val();
        if (Number(qty) > Number(qty_pend)) {
          alert('Qty Approve should not grater than qty pending ');
          $('#qty_appv' + str).val('');
          $('#bal' + str).html('');
        } else {
          var bal = qty_pend - qty;
          $('#bal' + str).html(bal);
        }
      }

      function ValidateNumberOnly() {
        if ((event.keyCode < 48 || event.keyCode > 57)) {
          event.returnValue = false;
        }
      }
  </script>



