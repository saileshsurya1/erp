<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$page = "mng_crdtr_other.php";

$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_creditor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
?>

<div id="wrapper">
  <section class="top-sec">
    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
          <h4 class="fw-bolder m-0 pt-1">Other Details</h4>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1" style="float:right;">
          <div class="list_icon text-right mt-1">
            <a href="mng_crdtr_other_pdf_view.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
            <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->

      <div class="row">
        <!-- Body Starts Here -->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <h5 class="fw-bolder border-bottom">Details</h5>
          <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Type: </label>
                  <?php echo $fetch->typenm; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Sub Type: </label>
                  <?php echo $fetch->subtypenm; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Type: </label>
                  <?php echo $fetch->cstmrtype; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Primary Contact Name: </label>
                  <?php echo $fetch->prmcontact; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Company Name: </label>
                  <?php echo $fetch->companynm; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Email ID: </label>
                  <?php echo $fetch->cusmail; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Work Phone: </label>
                  <?php echo $fetch->workph; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Mobile Number: </label>
                  <?php echo $fetch->mobileno; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Designation: </label>
                  <?php echo $fetch->dsgntn; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Department: </label>
                  <?php echo $fetch->dprtmnt; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Website: </label>
                  <?php echo $fetch->website; ?>
                </div>
              </div>
            </div>
          </div>

          <h5 class="fw-bolder border-bottom">Other Details</h5>
          <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>GST Treatment: </label>
                  <?php echo $fetch->gsttreat; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>GSTIN / UIN: </label>
                  <?php echo $fetch->gstin; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>PAN: </label>
                  <?php echo $fetch->pan; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Place Of Supply: </label>
                  <?php echo $fetch->sname; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Tax Preference: </label>
                  <?php echo $fetch->taxprefer; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Exemption Reason (if mentioned): </label>
                  <?php echo $fetch->exmrsn; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>GSTIN Attach: </label>
                  <a href="customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach; ?></a>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Pan Attach: </label>
                  <a href="customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"> <?php echo $fetch->pan_attach; ?></a>
                </div>
              </div>
            </div>
          </div>

          <h5 class="fw-bolder border-bottom">Other Attachment</h5>
          <div class="col-lg-12">
            <div class="row">
              <?php
              $attachother = mysqli_query($con, "SELECT * FROM `prj_creditor_otherdocs` WHERE `unique_id`=" . $fetch->unique_id);
              while ($fthother = mysqli_fetch_object($attachother)) {
              ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label><?php echo $fthother->document_name; ?>:</label>
                    <a href="customer_attach/other_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"> <?php echo $fthother->doc_attach; ?></a>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>

          <h5 class="fw-bolder border-bottom">Address</h5>
          <div class="col-lg-12">
            <div class="col-lg-6">
              <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Attention: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilattn; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Country: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilcntry; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Address: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->biladd; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>City: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilcity; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>State: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo getStateName($con, $fetch->bilstate); ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Zip Code: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilzip; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Phone: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilphone; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Fax: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->bilfax; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Attention: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpattn; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Country: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpcntry; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Address: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpadd; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>City: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpcity; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>State: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo getStateName($con, $fetch->shpstate);  ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Zip Code: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpzip; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Phone: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpphone; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Fax: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php echo $fetch->shpfax; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
      <!-- check buttons starts -->
      <?php
      $created_by = $fetch->created_by;
      $url = "master/creditor/view_crdtr_other.php";
      $menuid = getMenuById($con, $url);
      $deptid = getdeptid($con, $created_by); // to get dept id
      $stage_no = $fetch->stage_no;
      $status = $fetch->cred_status;
      $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', $deptid, '', $created_by);
      $approvers_array = explode(",", $approver);
      $cntapprvrs = count($approvers_array);
      $sessionid = $_SESSION['ERP_SESS_ID'];
      ?>
      <!-- check buttons -->
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="nav nav-pills">
                <?php
                if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                ?>
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                  <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>
                  <a class="btn btn-warning" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                <?php } ?>
                <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
              </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1">
              <div class="tab-content p-0">
                <?php if ($status != 4) {
                ?>
                  <div class="tab-pane fade active in" id="approvel-pills">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="approveformdata">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Approve Message</h5>
                            </label>
                            <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                          </div>
                          <div class="col-md-12" id="errorappr_msg" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="appr_msgmsg"></strong>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                          <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                          <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                          <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                          <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                          <button type="button" name="approve_Submit" id="approve_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane fade" id="hold-pills">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="holdformdata">
                      <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                          <div class="form-group">
                            <label>Hold Days</label>
                            <input type="number" class="form-control" name="hold_days" id="hold_days">
                          </div>
                          <div class="col-md-3" id="errorhold_days" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="hold_daysmsg"></strong>
                          </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Hold Message</h5>
                            </label>
                            <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                          </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                          <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                          <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                          <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                          <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                          <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                          <button type="button" name="hold_Submit" id="hold_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane fade " id="recheck-pills">
                    <form name="form" method="post" enctype="multipart/form-data" id="recheckformdata">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Recheck Reason</h5>
                            </label>
                            <textarea class="form-control" name="rechk_msg" id="rechk_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                          </div>
                          <div class="col-md-12" id="errorrechk_msg" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="rechk_msgmsg"></strong>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                          <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                          <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                          <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                          <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                          <button type="button" name="recheck_Submit" id="recheck_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane fade " id="reject-pills">
                    <form name="form" method="post" enctype="multipart/form-data" id="rejectformdata">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Reject Reason</h5>
                            </label>
                            <textarea class="form-control" name="rejct_msg" id="rejct_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                          </div>
                          <div class="col-md-12" id="errorrejct_msg" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="rejct_msgmsg"></strong>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                          <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                          <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                          <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                          <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                          <button type="button" name="reject_Submit" id="reject_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php } else if ($status == 4) { ?>
                  <div class="tab-pane fade active in" id="release-pills">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="releaseformdata">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Release Message</h5>
                            </label>
                            <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                          </div>
                          <div class="col-md-12" id="errorrelease_msg" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="release_msgmsg"></strong>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                          <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                          <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                          <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                          <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                          <button type="button" name="release_Submit" id="release_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                        </div>
                      </div>
                    </form>
                  </div>
                <?php } ?>
                <div class="tab-pane fade " id="reject-pills">
                  <form name="form" method="post" enctype="multipart/form-data" id="rejectformdata">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="cancel_rf">
                            <h5 class="fw-bolder m-0">Reject Reason</h5>
                          </label>
                          <textarea class="form-control" name="rejct_msg" id="rejct_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                        </div>
                        <div class="col-md-12" id="errorrejct_msg" style="display:none;" align="center">
                          <strong style="color:red;font-size: 10px;" id="rejct_msgmsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                        <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                        <button type="button" name="reject_Submit" id="reject_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php } ?>
          <!-- /.panel-body -->
        </div>
      </div>
      <!-- check buttons ends -->

      <!-- Approved Trail Starts Here -->
      <?php
      $other_histry = mysqli_query($con, "SELECT x.*,y.fullname FROM `prj_creditor_other_history_details` x, `mstr_emp` y  WHERE `prj_creditor_other_id` = " . $id . " AND x.`created_by`=y.`id`  ORDER BY `id` DESC");
      if (mysqli_num_rows($other_histry) > 0) {
      ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="chat-panel panel panel-default">
            <div class="panel-heading bg-dark">
              <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover">
                    <thead>
                      <tr class="bg-dark">
                        <th style="width: 73px;">Sl.NO</th>
                        <th>Stage Remark</th>
                        <th>Status</th>
                        <th>Approved By</th>
                        <th>Message/instructions</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      while ($row = mysqli_fetch_object($vendorhistry)) {
                        $dt = $row->created_at;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        if ($row->act_status == '2') {
                          $status = 'Pending';
                        } else if ($row->act_status == '4') {
                          $status = 'Hold';
                        } else if ($row->act_status == '1') {
                          $status = 'Approved';
                        } else if ($row->act_status == '6') {
                          $status = 'Reject';
                        } else if ($row->act_status == '3') {
                          $status = 'Recheck';
                        }
                      ?>
                        <tr>
                          <td><?php echo $i ?></td>
                          <td><?php echo $row->remarks; ?></td>
                          <td><?php echo $status; ?></td>
                          <td><?php echo $row->fullname; ?></td>
                          <td><?php echo $row->message; ?></td>
                          <td><?php echo $dts; ?></td>
                          <td><?php echo $row->created_time; ?></td>
                        </tr>
                      <?php $i++;
                      } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
      <!-- Approved Trail ends -->
    </div>
    <!-- /#page-wrapper -->
  </section>
</div>
<!-- /#wrapper -->
<?php require_once('../../new_footer.php');
function getStateName($con, $stid)
{
  $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
  $fthst = mysqli_fetch_object($splyqr);
  return $fthst->sname;
}
?>

<!-- Metis Menu Plugin JavaScript -->
<script src="../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>

<script>
  //view page check button
  $(document).ready(function() {
    $('#approve_Submit').on('click', function(event) {
      var msg = $('#appr_msg').val();
      var aprform = $('#approveformdata');

      if (msg == '') {
        $("#appr_msgmsg").html("! Enter Message!");
        $("#errorappr_msg").show().delay(6000).fadeOut();
        $('#appr_msg').css("border", "1px solid #ec1313");
        $('#appr_msg').focus();
        return false;
      }
      $.ajax({
        url: "ajax_mngcrdtr_other_status_updt.php",
        data: aprform.serialize() + "&action=approve",
        type: 'POST',
        success: function(data) {
          if (data == 1) {
            swal({
              title: 'Other creditor approved',
              text: 'Successfully Approved !',
              type: 'success',
              confirmButtonColor: '#27934b'
            }, function() {
              window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
    });
    $('#hold_Submit').on('click', function(event) {
      var msg = $('#hold_msg').val();
      var hold_days = $('#hold_days').val();
      var aprform = $('#holdformdata');

      if (hold_days == '') {
        $("#hold_daysmsg").html("! Enter Hold days!");
        $("#errorhold_days").show().delay(6000).fadeOut();
        $('#hold_days').css("border", "1px solid #ec1313");
        $('#hold_days').focus();
        return false;
      } else if (msg == '') {
        $("#hold_msgmsg").html("! Enter Message!");
        $("#errorhold_msg").show().delay(6000).fadeOut();
        $('#hold_msg').css("border", "1px solid #ec1313");
        $('#hold_msg').focus();
        return false;
      } else {
        $.ajax({
          url: "ajax_mngcrdtr_other_status_updt.php",
          data: aprform.serialize() + "&action=hold",
          type: 'POST',
          success: function(data) {
            if (data == 1) {
              swal({
                title: 'Other creditor Holded',
                text: 'Successfully Holded !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            }
          }
        });
      }
    });
    $('#recheck_Submit').on('click', function(event) {
      var msg = $('#rechk_msg').val();
      var aprform = $('#recheckformdata');
      if (msg == '') {
        $('#rechk_msg').css("border", "2px solid #ec1313");
        $('#rechk_msg').focus();
        return false;
      }
      $.ajax({
        url: "ajax_mngcrdtr_other_status_updt.php",
        data: aprform.serialize() + "&action=recheck",
        type: 'POST',
        success: function(data) {
          if (data == 1) {
            swal({
              title: 'Other creditor Rechecked',
              text: 'Successfully Rechecked !',
              type: 'success',
              confirmButtonColor: '#27934b'
            }, function() {
              window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
    });
    $('#reject_Submit').on('click', function(event) {
      var msg = $('#rejct_msg').val();
      var aprform = $('#rejectformdata');
      if (msg == '') {
        $("#rejct_msgmsg").html("! Enter Message!");
        $("#errorrejct_msg").show().delay(6000).fadeOut();
        $('#rejct_msg').css("border", "1px solid #ec1313");
        $('#rejct_msg').focus();
        return false;
      } else {
        $(".approvalbtn").attr('disabled', 'disabled');
        $.ajax({
          url: "ajax_mngcrdtr_other_status_updt.php",
          data: aprform.serialize() + "&action=reject",
          type: 'POST',
          success: function(data) {
            if (data == 1) {
              swal({
                title: 'Other creditor rejected',
                text: 'Successfully rejected !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            }
          }
        });
      }
    });
    $('#release_Submit').on('click', function(event) {
      var msg = $('#release_msg').val();
      var aprform = $('#releaseformdata');
      if (msg == '') {
        $("#release_msgmsg").html("! Enter Message!");
        $("#errorrelease_msg").show().delay(6000).fadeOut();
        $('#release_msg').css("border", "1px solid #ec1313");
        $('#release_msg').focus();
        return false;
      } else {
        $(".approvalbtn").attr('disabled', 'disabled');
        $.ajax({
          url: "ajax_mngcrdtr_other_status_updt.php",
          data: aprform.serialize() + "&action=release",
          type: 'POST',
          success: function(data) {
            if (data == 1) {
              swal({
                title: 'Other creditor Released',
                text: 'Successfully Released !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            }
          }
        });
      }
    });
  });
</script>