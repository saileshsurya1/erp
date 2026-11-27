<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'asset/asset_panel/procurement/procurement_list.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$ex_id = $_GET['ex'];
$query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");
$ftch = mysqli_fetch_object($query);
 //echo "<pre>";print_r($ftch);
$status = $ftch->status;
$pr_no  =$ftch->aset_pr_no;
?>

<style type="text/css">
   .w-72 {
    width: 38%!important;
}
.w-25 {
    width: 15% !important;
}
</style>
<script>
$(document).ready(function() {
$('#approvesubmit').click(function() {
    var det_ids = [];
    var rates = [];

    $('input[name="detail_id[]"]').each(function() {
        det_ids.push($(this).val());
    });

    $('input[name="rate[]"]').each(function() {
        rates.push($(this).val());
    });

    var msg = $('#message').val();
    var pr_id = $('#pr_id').val();
    var menu_id = $('#menu_id').val();
    var status = $('#status').val();
    var stageno = $('#stage').val();
    var amount = $('#amount').val();
    var lpp_amount = $('#lpp_amount').val();
    var pr_no = $('#pr_no').val();
    var action = 'approve';

    if (msg === '') {
        $('#emessage').html("Enter Message!");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
    } else {
        $.ajax({
    url: 'procurement_function.php', // The PHP file that handles the request
    type: 'POST',
    data: {
        msg: msg,
        pr_id: pr_id,
        menu_id: menu_id,
        action: action,
        status: status,
        stageno: stageno,
        amount: amount,
        lpp_amount: lpp_amount,
        pr_no: pr_no,
        det_id: det_ids,
        rate: rates
    },
    success: function(data) {
                if (data.trim() === '1') {
                    alert('Approved successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? json_encode($ex_id) : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.replace("<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php");
                    } else {
                        window.location.replace('procurement_appr.php');
                    }
                } else {
                    alert('Try Again Later');
                    window.location.replace('procurement_view.php?id=' + pr_id);
                }
            },
            error: function() {
                alert('Error while processing request. Please try again later.');
            }
        });
    }
});
$('#rechecksubmit').click(function() {
    var msg = $('#recheckmessage').val();
    var pr_id = $('#pr_id').val();
    var menu_id = $('#menu_id').val();
    var status = $('#status').val();
    var stageno = $('#stage').val();
    var amount = $('#amount').val();
    var lpp_amount = $('#lpp_amount').val();
    var pr_no = $('#pr_no').val();
    var actionrecheck = 'recheck';

    // Input validation
    if (msg === '') {
        $('#recheckemessage').html("Enter Message!");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
    } else {
        $.ajax({
            url: "procurement_function.php",
            data: {
                msg: msg,
                pr_id: pr_id,
                menu_id: menu_id,
                actionrecheck: actionrecheck,
                status: status,
                stageno: stageno,
                amount: amount,
                lpp_amount: lpp_amount,
                pr_no: pr_no
            },
            type: 'POST',
            success: function(data) {
                if (data.trim() === '1') {
                    alert('Rechecked successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? json_encode($ex_id) : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.replace("<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php");
                    } else {
                        window.location.replace('procurement_appr.php');
                    }
                } else {
                    alert('Try Again Later');
                    window.location.replace('procurement_view.php?id=' + pr_id);
                }
            },
            error: function() {
                alert('Error while processing request. Please try again later.');
            }
        });
    }
});

$('#cancelsubmit').click(function() {
   var msg     = $('#cancelmessage').val();
   var pr_id = $('#pr_id').val();
   var menu_id = $('#menu_id').val();
   var status  = $('#status').val();
   var stageno = $('#stage').val();
   var amount = $('#amount').val();
   var lpp_amount = $('#lpp_amount').val();
   var pr_no      = $('#pr_no').val();
   var actioncancel = 'cancel';
   //alert(msg);
   if (msg == '') {
      $('#cancelemessage').html(" Enter Message !");
      $('#cancelerrormessage').show().delay(6000).fadeOut();
      return false;
   } else {
      $.ajax({
         url: "procurement_function.php",
         data: {msg:msg,pr_id:pr_id,menu_id:menu_id,actioncancel:actioncancel,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
         type: 'POST',
         success: function(data) {
                if (data.trim() === '1') {
                    alert('Cancel successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? json_encode($ex_id) : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.replace("<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php");
                    } else {
                        window.location.replace('procurement_appr.php');
                    }
                } else {
                    alert('Try Again Later');
                    window.location.replace('procurement_view.php?id=' + pr_id);
                }
            },
            error: function() {
                alert('Error while processing request. Please try again later.');
            }
        });
    }
});
$('#holdsubmit').click(function() {
      var msg = $('#holdmessage').val();
      var pr_id = $('#pr_id').val();
       var menu_id = $('#menu_id').val();
       var status  = $('#status').val();
       var stageno = $('#stage').val();
       var amount = $('#amount').val();
       var lpp_amount = $('#lpp_amount').val();
       var pr_no      = $('#pr_no').val();
      var actionhold = 'hold';
     // alert(menu_id);
      if (msg == '') {
         $('#holdemessage').html(" Enter Message !");
         $('#holderrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
            url: "procurement_function.php",
            data: {msg:msg,pr_id:pr_id,menu_id:menu_id,actionhold:actionhold,status:status,stageno:stageno,amount:amount,lpp_amount:lpp_amount,pr_no:pr_no},
            type: 'POST',
            success: function(data) {
                if (data.trim() === '1') {
                    alert('Hold successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? json_encode($ex_id) : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.replace("<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php");
                    } else {
                        window.location.replace('procurement_appr.php');
                    }
                } else {
                    alert('Try Again Later');
                    window.location.replace('procurement_view.php?id=' + pr_id);
                }
            },
            error: function() {
                alert('Error while processing request. Please try again later.');
            }
        });
    }
});
});
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Procurement Request Details
                     <span class="float-right list_icon mt-1">
                         <a href="procurement_appr.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                      </span>
                  </h4>
               </div>
           </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Asset PR No:</label>
                             <?php echo $ftch->aset_pr_no; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Date:</label>
                              <?php echo $date = date('d-m-Y',strtotime($ftch->created_on)); ?>                     
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Requested By:</label>
                             <?php echo $ftch->fullname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Project:</label>
                             <?php echo $ftch->pname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Sub Project:</label>
                             <?php echo $ftch->spname; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Location:</label>
                           <?php echo $ftch->godown; ?>               
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Purpose:</label>
                        <?php echo $ftch->purpose ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Message:</label>
                        <?php 
                        $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id AND y.pr_id='$id' GROUP BY y.pr_id");
                        $fetch=mysqli_fetch_object($qry);
                        echo $fetch->message ; ?>                           
                         </div>
                      </div>
                  </div>
                  <h5 class="fw-bolder border-bottom">Required For:</h5>
                  <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> Required For</th>
                      <th>Department</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                      $query1 = mysqli_query($con,"SELECT x.last_id,x.req_for,x.dept,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND  x.req_for = y.id AND x.dept = z.id");
                      $i=1;
                      while ($ftch_req = mysqli_fetch_object($query1)) {
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td> <?php echo $ftch_req->fullname ."(".$ftch_req->designation.")"; ?></td>
                      <td><?php echo $ftch_req->dept_name; ?></td>
                    </tr>
                    <?php $i++; } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <h5 class="fw-bolder border-bottom">Asset Details:</h5>
            <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-12">
                <!-- <form method="post" class="forms-sample"> -->
                <table class="table table-striped" id="quantity">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th> Name</th>
                      <th>UOM</th>
                      <th>QTY</th>
                      <th>Rate</th>
                      <th>LPP</th>
                      <th>Specification</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <?php
                      $query1 = mysqli_query($con,"SELECT x.*,y.name 
                                                    FROM aset_pr_detail as x
                                                    LEFT JOIN aset_item_creation as y on x.aset_name = y.id
                                                    WHERE x.last_id = '$id' GROUP BY x.id");
                      $i=1;
                      while ($ftch_dtl = mysqli_fetch_object($query1)) {
                        // $qty   = $_POST['qty'][$i];
                        // $rate  = $_POST['rate'][$i]; 
                        // $qry = "UPDATE `aset_pr_detail` SET `qty`='$qty',`rate`='$rate' WHERE last_id = '$id'";
                    ?>
                    <tr>
                      <td><?php echo $i; ?><input type="hidden" name="detail_id[]" id="detail_id" value="<?php echo $ftch_dtl->id; ?>"></td>
                      <td><input type="hidden" name="ass_name[]" id="ass_name" class="form-control w-50" autocomplete="off" value="<?php echo $ftch_dtl->qty; ?>" required><?php echo $ftch_dtl->name; ?></td>
                      <td><?php echo $ftch_dtl->uom; ?></td>
                      <td><input type="text" name="qty[]" id="qty" class="form-control w-50" onkeyup="return getTotal()" autocomplete="off" value="<?php echo $ftch_dtl->qty; ?>" readonly></td>
                      <td ><input type="text" class="form-control w-50" name="rate[]" id="rate" onkeyup="return getTotal()" value="<?php echo $ftch_dtl->rate; ?>">
                        <input type="hidden" name="total_amount[]" id="total_amount" class="form-control"  placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="0">

                      </td>
                      <td><?php echo $ftch_dtl->lpp_amount; ?></td>
                      <td><?php echo $ftch_dtl->description; ?></td>
                    </tr>
                    <?php  
                    $i++;
                  //   $ass_name=$_POST['ass_name'];
                  //   $m=count($ass_name);
                  //   for($i=0;$i<$m;$i++){
                  //     $qty           = $_POST['qty'][$i];
                  //     echo "$qty";exit;
                  //     $rate          = $_POST['rate'][$i];
                  //     $sql1=mysqli_query($con,"UPDATE `aset_pr_detail` SET `qty`='$qty',`rate`='$rate' WHERE last_id = '$id'");
                  // }
                } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                 <table class="table table-striped">
                    <thead>
                       <tr> 
                       </tr>
                    </thead>
                    <tbody>
                       <?php
                            $query = mysqli_query($con, "SELECT * FROM  aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");

                            $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                            $new_qry_data = mysqli_fetch_object($new_qry);
                              $new_rate_amount = mysqli_fetch_object($new_qry);
                          ?>
                       <tr  style="color: red;">
                          <td class="w-72">
                             <h5>Total Cost:</h5>
                          </td>
                          <td>
                             <h5>
                                <input type="text" name="amount[]" id="amount" class="form-control menu-close-wrapper w-25"  placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="<?php if (isset($new_rate_amount->amount)) {
                                        echo $new_rate_amount->amount;
                                      }elseif (isset($new_qry_data->amount)) {
                                        echo $new_qry_data->amount;
                                      } ?>">
                             </h5>
                          </td>
                       </tr>
                    </tbody>
                 </table>
              </div>
           </div>
           
            <?php
              $created_by = $ftch->req_by;
              $url = 'asset/asset_panel/procurement/procurement_list.php';
              $menuid = getMenuById($con,$url);
              $deptid = getdeptid($con,$created_by);
              $stage = $ftch->stage_no;
              $status = $ftch->status;
              $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
              $empdtls = explode(',',$action_button_show);
              if( $status != '3' && in_array($sessionid, $empdtls)){
              ?> 
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
             <div class="panel panel-default">

               <div class="panel-heading clearfix p-1 bg-dark">
                   <div class="pull-left">
                        <div class="nav nav-pills">
                           <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                           <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                           <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>

                           <?php  if( $status != '4' && $status != '3' && in_array($sessionid, $empdtls)){ ?>
                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold "id="<?= $id; ?>">Hold</a>
                          <?php } ?>
                           
                        </div>
                  </div>
                   <div class="panel-title pull-right p-0">
                     <div class="list_icon text-right">
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                         </div>
                   </div>
               </div>
               
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row" id="approveform">
                                <!-- <form method="post" class="forms-sample"> -->
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <input type="hidden" name="pr_id" id="pr_id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                    <input type="hidden" name="amount" id="amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->amount; ?>">
                                    <input type="hidden" name="lpp_amount" id="lpp_amount" value="<?php 
                                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message,y.total_lpp_amount FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id GROUP BY y.pr_id");
                                    $fetch=mysqli_fetch_object($qry);
                                    echo $fetch->total_lpp_amount; ?>">
                                    <input type="hidden" name="pr_no" id="pr_no" value="<?php echo $pr_no; ?>">

                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                 <div class="" style="padding-top: 20px;text-align: left;">
                                       <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                 </div>
                              </div>
                            </form>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">

                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                    <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                  <div class="" style="padding-top: 20px;text-align: left;"> 
                                   <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                </div>
                              </div>
                           </form>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                    <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                      <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                    </div>
                              </div>
                           </form>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="hold-pills">
                        <div class="row">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                               <div class="form-group">
                                 <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                  <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                 <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                  <div class="" style="padding-top: 20px;text-align: left;"> 
                                       <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                    </div>
                                 </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- /.panel-body -->
            </div>
         </div>
         <?php }?>
        
      <!-----------------Collapsible Panel: ------------->
                    
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body">
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                         <div class="table-responsive">
                                             <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                   <tr class="bg-success">
                                                      <th style="width: 73px;">Sl.NO</th>
                                                      <th>Status</th>
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_pr_req_to WHERE pr_id = '$id' ORDER BY `id` DESC");
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->status == 4){ echo "Hold";
                                                            }else if($fatch->status == 6){ echo "Reject";
                                                            }else if($fatch->status == 3){ echo "Recheck Request";
                                                         }else if($fatch->status == 0){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->req_to'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                     <td><?php echo $date = date('d-m-Y H:i:s',strtotime($fatch->time));;?> 
                                                         </td>
                                                      <td><?php echo $fatch->message;?></td>
                                                      <td><?php echo $fatch->ip_addrs;?></td>
                                                   </tr>
                                                   <?php $i++; } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
<!--------------------------------------- /Collapsible Panel: ------------------------------->
              </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
 $(document).ready(function(){
   ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function (result) {
         console.log(result);
      },
      onRotate: function (result) {
         console.log(result);
      },
   });

});

 function getTotal() {
    var obj = document.getElementsByTagName("*");
    var sumVal = 0;
    var tot_rate = 0;
    var tot_lpp_rate = 0;
    var lpp_amount = 0;
    var inputs = document.getElementsByName('total_amount[]');
    var inputslpp = document.getElementsByName('lpp_amount[]');
    var inputstlpp = document.getElementsByName('total_lpp_amount[]');
    var lppid = this.data
    for (var i = 0; i < obj.length; i++) {
        if (obj[i].name == "qty[]") {
            var qty = obj[i].value;
        }
        if (obj[i].name == "rate[]") {
            var rate = obj[i].value;
        }
        if (obj[i].name == "lpp_amount[]") {
            var lpp_amount = obj[i].value;
        }
        
        if (obj[i].name == "total_amount[]") {
            if (qty > 0 && rate > 0) {
                obj[i].value = ((qty * rate)).toFixed(2);
            } else {
                obj[i].value = 0;
            }
        }
        if (obj[i].name == "total_lpp_amount[]") {
            if (qty > 0 && lpp_amount > 0) {
                obj[i].value = ((qty * lpp_amount)).toFixed(2);
            } else {
                obj[i].value = 0;
            }
        }
      }
      for (var j = 0; j < inputs.length; j++) {
          var ip = inputs[j];
          tot_rate += parseFloat(ip.value);
      }
      $('#amount').val(tot_rate);

      for (var l = 0; l < inputstlpp.length; l++) {
          var lpp = inputstlpp[l];
          tot_lpp_rate += parseFloat(lpp.value);
      }
      $('#totallpp_amount').val(tot_lpp_rate);
  }
</script>