<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php');
    include('../../../approvalmatrixfunction.php');
    include_once('../../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../../new_header.php' ;
   //  include_once('appr_url.php');
 

   //error_reporting(E_ALL);
   //ini_set('display_errors', 1);
   
   $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
   if(isset($_GET['id'])){
        $id=$_GET['id'];
        $ex_id = $_GET['ex'];
        $query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");
        $ftch = mysqli_fetch_object($query);
        //echo "<pre>";print_r($ftch);
        $status = $ftch->status;
        $pr_no  =$ftch->aset_pr_no;
         
   }
?>
  <title>PROCUREMENT REQUEST DETAILS</title>
  <style>
      #hist {
          display: none;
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
                <h4 class="alert-success p-3 fw-bolder text-center position-relative">Procurement Request Details
                    <span class="float-right list_icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);">
                        <a href="download_view_procurement_request_pdf.php?id=<?php echo $id;?>" 
                            class="btn btn-light btn-sm me-2" 
                            data-toggle="tooltip" 
                            data-placement="bottom" 
                            title="Download Extension PDF" 
                            target="_blank"
                            style="margin-right: 10px;">
                            <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                        </a>
                        <a href="download_view_procurement_request_excel.php?id=<?php echo $id;?>" 
                            class="btn btn-light btn-sm me-2" 
                            data-toggle="tooltip" 
                            data-placement="bottom" 
                            title="Download Excel" 
                            style="margin-right: 10px;">
                            <i class="fa-solid fa-file-excel fa-xl" style="color: #107c41;"></i>
                        </a>
                        <a href="" 
                            onclick="location.href = document.referrer; return false;" 
                            class="btn btn-light btn-sm" 
                            data-toggle="tooltip" 
                            data-placement="bottom" 
                            title="Go Back">
                            <i class="fa-duotone fa-square-left fa-2xl"></i>
                        </a>
                    </span>
                </h4>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Basic Details</h5>
                    <form name="form" method="post" class="forms-sample">
                    <div class="form-row">
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <input type="hidden" name="hid_no" id="hid_no" value="<?php echo $ftch->req_by;?>"> 
                                <label>Asset PR No : </label>
                                <?php echo $ftch->aset_pr_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">  
                            <div class="form-group">
                            <label for="Loan Id">Date: </label>
                                    <?php echo $date = date('d-m-Y',strtotime($ftch->created_on)); ?>
                                                        
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">  
                            <div class="form-group">
                            <label for="Loan Id">Requested By: </label>
                                    <?php echo $ftch->fullname; ?>                          
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label>Project: </label>
                                <?php echo  $ftch->pname; ?>                       
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label>Sub Project: </label>
                                <?php echo $ftch->spname; ?>                        
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label>Location:</label>
                                <?php echo $ftch->godown; ?>                        
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label>Purpose:</label>
                                <?php echo $ftch->purpose; ?>                        
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label>Message:</label>
                                    <?php 
                                        $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id AND y.pr_id='$id' GROUP BY y.pr_id");
                                        $fetch=mysqli_fetch_object($qry);
                                        echo $fetch->message ; 
                                    ?>                        
                            </div>
                        </div>
                    <div class="clearfix"></div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Required For:</h5>
                        <form name="form" method="post" class="forms-sample">
                            <div class="form-row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                            <th>Slno</th>
                                            <th>Required For</th>
                                            <th>Department</th>
                                            </tr> 
                                        </thead>
                                        <tbody>
                                            <?php
                                                $query1 = mysqli_query($con,"SELECT x.last_id,x.req_for,x.dept,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' 
                                                AND x.req_for = y.id AND x.dept = z.id");
                                                $i=1;
                                                while ($ftch_req = mysqli_fetch_object($query1)) {
                                            ?>
                                            <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $ftch_req->fullname ." (".$ftch_req->designation.")"; ?></td>
                                            <td><?php echo $ftch_req->dept_name; ?></td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </form>
                </div>
            </div>


            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Asset Details:</h5>
                    <form method="post" class="forms-sample">
                        <div class="form-row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <table class="table table-striped" id="quantity">
                                    <thead> 
                                        <tr> 
                                        <th>Slno</th>
                                        <th>Name</th>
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
                                        ?>
                                        <tr>
                                        <td>
                                            <?php echo $i; ?>
                                            <input type="hidden" name="detail_id[]" id="detail_id" value="<?php echo $ftch_dtl->id; ?>">
                                        </td>
                                        <td>
                                            <input type="hidden" name="ass_name[]" id="ass_name" class="form-control w-50" autocomplete="off" value="<?php echo $ftch_dtl->qty; ?>" required>
                                            <?php echo $ftch_dtl->name; ?>
                                        </td>
                                        <td><?php echo $ftch_dtl->uom; ?></td>
                                        <td>
                                            <input type="text" name="qty[]" id="qty" class="form-control w-50" onkeyup="return getTotal()" autocomplete="off" value="<?php echo $ftch_dtl->qty; ?>" readonly>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control w-50" name="rate[]" id="rate" onkeyup="return getTotal()" value="<?php echo $ftch_dtl->rate; ?>">
                                            <input type="hidden" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" readonly onkeyup="getTotal()" value="0">
                                        </td>
                                        <td><?php echo $ftch_dtl->lpp_amount; ?></td>
                                        <td><?php echo $ftch_dtl->description; ?></td>
                                        </tr>
                                        <?php  
                                        $i++;
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

                            <?php
                                $puy = "SELECT x.id,x.req_to,x.pr_id,x.amount,x.total_lpp_amount, y.fullname,y.designation  
                                        FROM aset_pr_req_to x, mstr_emp y 
                                        WHERE x.req_to = y.id 
                                        AND x.pr_id = '$id' 
                                        AND y.fullname != 'Others' 
                                        ORDER BY x.id DESC 
                                        LIMIT 1";

                                $puyconn = mysqli_query($con,$puy);
                                $i = 1;
                                $ftch_req_rate = mysqli_fetch_object($puyconn);

                                if ($ftch_req_rate->amount != null) {
                            ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Total Cost:</h5>
                    <form method="post" class="forms-sample">
                        <div class="form-row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <table class="table table-striped">
                                    <thead> 
                                        <tr> 
                                        <th>Slno</th>
                                        <th>Amount</th>
                                        <th>LPP Amount</th>
                                        </tr> 
                                    </thead>
                                    <tbody>
                                        <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $ftch_req_rate->amount; ?></td>
                                        <td><?php echo $ftch_req_rate->total_lpp_amount; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
                            <?php } ?>

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Total Cost:</h5>
                    <form method="post" class="forms-sample">
                        <div class="form-row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <?php
                                        $query = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");

                                        $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                                        $new_qry_data = mysqli_fetch_object($new_qry);
                                        $new_rate_amount = mysqli_fetch_object($new_qry);
                                    ?>
                                    <input type="text" 
                                            name="amount[]" 
                                            id="amount" 
                                            class="form-control w-25"  
                                            placeholder="Enter Total Amount" 
                                            readonly 
                                            onkeyup="getTotal()" 
                                            value="<?php 
                                                if (isset($new_rate_amount->amount)) {
                                                echo $new_rate_amount->amount;
                                                } elseif (isset($new_qry_data->amount)) {
                                                echo $new_qry_data->amount;
                                                } 
                                            ?>">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <div class="row">
                <?php
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    $created_by = $ftch->req_by;
                    $url = 'asset/asset_panel/procurement_new/procurement_list.php';
                    $menuid = getMenuById($con,$url);
                    $deptid = getdeptid($con,$created_by);
                    $stage = $ftch->stage_no;
                    $status = $ftch->status;
                    $project_id = $ftch->project;
                    $subproj_id = $ftch->sub_prj;
                    $request_amount = "amount";
                    $table = "aset_pr_req_to";
                    $refidcol = "pr_id";
                    $main_tbl_id = $ftch->id;
                    $approvercol   = "req_to";
                    $hist_status = "status";
                    $hist_stage = "stage_no";
                    $orgn_id = $ftch->organization_id;


                    $action_button_show = checkbutton($con,$menuid,$stage,$status,$project_id,$subproj_id,$deptid,$request_amount,$table,$refidcol,$main_tbl_id,$approvercol,$hist_status,$approvercol,$hist_stage,$orgn_id);
                    
                    $empdtls = explode(',',$action_button_show);
                    //  print_r($empdtls);
                    //  exit;
                    //   print_r($action_button_show);

                    $hold_check = mysqli_query($con, "SELECT req_to FROM aset_pr_req_to WHERE pr_id='$id' AND status='4' ORDER BY id DESC LIMIT 1");
                    $hold_row = mysqli_fetch_object($hold_check);
                    $hold_exists = $hold_row ? true : false;
                    if ($status != '3' && in_array($sessionid, $empdtls) && (!$hold_exists || ($hold_exists && $hold_row->req_to == $sessionid)) ) {
                ?> 
            
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">
                            <?php 
                            // echo 'deshihf';
                            // exit;
                                if (in_array($sessionid, $empdtls)) {
                                    // print_r($empdtls);
                                    // exit;
                                    //  If notice is on Hold and current user placed the Hold
                                    if ($status == '4' && $hold_row && $hold_row->req_to == $sessionid) {
                                        //  Only show Release button
                                        ?>
                                        <a class="btn btn-primary" href="javascript:void(0);" aria-expanded="true" name="release" id="<?= $id; ?>">Release</a>

                                        <?php
                                    } else {
                                        //  Show all other buttons for non-Hold cases
                                        ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approve</a>
                                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                                        <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                                        <?php
                                        // Show Hold button if not already on Hold or Cancelled
                                        if ($status != '4' && $status != '3') {
                                            ?>
                                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold" id="<?= $id; ?>">Hold</a>
                                            <?php
                                        }
                                    }
                                }
                                ?>


                            </div>
                        </div>
                        <div class="panel-title pull-right p-0">
                            <div class="list_icon text-right">
                            <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                            </div>
                        </div>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->req_to == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                            <div class="row" id="approveform">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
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
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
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
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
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
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <!-- Hold Reason -->
                                        <div class="form-group">
                                            <label for="holdmessage"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                            <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                        </div>
                                        </div>

                                        <!-- Hold Days -->
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <div class="form-group">
                                            <label for="hold_days"><h5 class="fw-bolder m-0">Hold Days</h5></label>
                                            <input type="number" class="form-control" name="hold_days" id="hold_days" placeholder="Enter no. of days" min="1" required>
                                        </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                        </div>

                                        <!-- Error Message -->
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                        <div style="padding-top: 20px;text-align: left;"> 
                                            <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                        </div>
                                        </div>
                                </form>
                            </div>
                            </div>
                            <?php if ($status == '4' && $hold_row && $hold_row->req_to == $sessionid) { ?>
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                        <textarea class="form-control" name="release_rf" id="releasemessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" name="releasesubmit" class="releasesubmit btn btn-warning mr-2 fw-bolder" value="SUBMIT">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                                        <div class="" style="padding-top: 20px;text-align: left;">
                                        <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <?php } ?>

                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                </div>

            <?php }?>       
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Action Message:</h5>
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
                                        <div class="panel-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Date</th>
                                                        <th>Message</th>
                                                        <th>IP Address</th>
                                                        <!-- <th>Device ID</th> -->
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                    <h5 class="fw-bolder border-bottom">Procurement Request History</h5>
                    <form method="post" class="forms-sample">
                        <div class="form-row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                            <div class="form-group">
                                <input type="button" 
                                        name="history" 
                                        id="history" 
                                        value="Procurement Request History" 
                                        class="btn btn-success mb-2">
                            </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div id="procurement_history"></div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>     
        </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'asset/asset_panel/procurement_new/procurement_list.php';
    $menuid = getMenuById($con,$url);// provide menu id   
    $id=$_GET['id'];
    $ex_id = $_GET['ex'];
    $sql = mysqli_query($con, "SELECT * FROM `aset_pr` WHERE `id`=".$id );
    $fetch = mysqli_fetch_object($sql);
    $status = $fetch->status;
?>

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
<script type="text/javascript">
   $(document).ready(function () {
       $("#history").click(function(){
           var asset_name = $("#hid_no").val();
           $.ajax({
               url: "histry_procurement.php",
               data: { s_d: asset_name },
               type: 'POST',
               success: function(data) { 
                   var sd = $.trim(data);
                   $('#procurement_history').html(sd);
               }
           });
       });
   }); 
</script>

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
         // alert(unique);
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "procurement_function.php",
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
               type: 'POST',
               success: function(data) {
                   swal({
                   title: 'Procurement Request Approved',
                   text: 'Successfully Approved !',
                   type: 'success',
                   confirmButtonColor: '#449d44'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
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
         //alert(msg);
         if (msg == '') {            
            $('#recheckemessage').html(" Enter Message !");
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
                // console.log(data);
                // return false;
                  swal({
                   title: 'Procurement Request Recheck',
                   text: 'Successfully Rechecked !',
                   type: 'success',
                   confirmButtonColor: '#31b0d5'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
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
         //alert(stageno);
         if (msg == '') {
            $('#cancelemessage').html(" Enter Message !");
            $('#cancelerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "procurement_function.php",
               data: {
                    msg:msg,
                    pr_id:pr_id,
                    menu_id:menu_id,
                    actioncancel:actioncancel,
                    status:status,
                    stageno:stageno,
                    amount:amount,
                    lpp_amount:lpp_amount,
                    pr_no:pr_no
                },
               type: 'POST',
               success: function(data) {
                swal({
                   title: 'Procurement Request Rejected',
                   text: 'Successfully Rejected !',
                   type: 'success',
                   confirmButtonColor: '#c9302c'
                  }, function() {
                    document.location.href=document.referrer; return false;
                });
                  // console.log(data);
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
            var hold_days = $('#hold_days').val();
            var actionhold = 'hold';
           // alert(menu_id);
            if (msg == '') {
               $('#holdemessage').html(" Enter Message !");
               $('#holderrormessage').show().delay(6000).fadeOut();
               return false;
            }else if (hold_days == '' || hold_days <= 0) {
               $('#holdemessage').html(" Enter valid Hold Days !");
               $('#holderrormessage').show().delay(6000).fadeOut();
               return false;
            } else {
               $.ajax({
                  url: "procurement_function.php",
                  data: {
                        msg:msg,
                        pr_id:pr_id,
                        menu_id:menu_id,
                        actionhold:actionhold,
                        status:status,
                        stageno:stageno,
                        amount:amount,
                        lpp_amount:lpp_amount,
                        pr_no:pr_no,
                        hold_days:hold_days
                    },
                  type: 'POST',
                  success: function(data) {
                    swal({
                       title: 'Procurement Request Hold',
                       text: 'Successfully Hold !',
                       type: 'success',
                       confirmButtonColor: '#ec971f'
                      }, function() {
                        document.location.href=document.referrer; return false;
                    });
                  }
               });
            }
         });
    });

   $(document).on('click', '.releasesubmit', function() {
        var msg = $(this).closest('form').find('textarea[name="release_rf"]').val();
        var pr_id = $('#pr_id').val();
        var menu_id = $('#menu_id').val();
        var status  = $('#status').val();
        var stageno = $('#stage').val();
        var amount = $('#amount').val();
        var lpp_amount = $('#lpp_amount').val();
        var pr_no      = $('#pr_no').val();
        var actionrelease = 'release';

      if (msg == '') {
         $(this).closest('form').find('#releaseemessage').html(" Enter Message !");
         $(this).closest('form').find('#releaseerrormessage').show().delay(6000).fadeOut();
         return false;
      } else {
         $.ajax({
               url: "procurement_function.php",
               type: 'POST',
               data: {
                  msg: msg,
                  pr_id: pr_id,
                  menu_id: menu_id,
                  status: status,
                  stageno: stageno,
                  amount: amount,
                  lpp_amount: lpp_amount,
                  pr_no: pr_no,
                  actionrelease: actionrelease
               },
               success: function(data) {
                  swal({
                     title: 'Procurement Request Released',
                     text: 'Successfully Released !',
                     type: 'success',
                     confirmButtonColor: '#337ab7'
                  }, function() {
                     document.location.href=document.referrer; return false;
                  });
               }
         });
      }
   });

</script>