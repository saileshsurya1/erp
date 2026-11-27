<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>View Beneficiary Account Details: Suryam Group</title>
<?php
$history = "-1";
?>
<?php
$id = $_GET['id'];
$menu_id = $_GET['menu_id'];  //=menu id
$totalstage = getTotalapprovalstage($con, $menu_id);  //= get total stage

$query = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id LEFT JOIN `mstr_emp` z ON x.created_by=z.id 
    WHERE x.`id`='$id' ");
$fetch = $query->fetch_object();
$main_id = $fetch->id;
$bnkdtls_attch = $fetch->bnkdtls_attch;
$bhimscrnshot_attch = $fetch->bhimscrnshot_attch;
$chqbook_attch      = $fetch->chqbook_attch;
$subtypenm = $fetch->subtypenm;
$subtype_id = $fetch->subtype;
$beneficiary_nmid = $fetch->beneficiary_nm;
//== benificiary name
$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
$res = mysqli_fetch_object($sql);
$lnkwith = $res->lnkwith;
$col_nm = $res->col_nm;
$gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
$fthbnficiary = mysqli_fetch_object($gtbnficiary);
$benificiary_name = $fthbnficiary->$col_nm;
$account_type = $fetch->accunt_type;
$account_no = $fetch->account_no;
$banknm = $fetch->banknm;
$branchnam = $fetch->branchnam;
if ($fetch->accunt_type == 'Domestic') $code = $fetch->domtic_ifsc;
if ($fetch->accunt_type == 'International') $code = $fetch->swift_code;
if ($fetch->accunt_type == 'Domestic') $code_name = "IFSC Code";
if ($fetch->accunt_type == 'International') $code_name = "SWIFT Code";

$raised_by = $fetch->fullname;
$created_by = $fetch->created_by;
$deptid = getdeptid($con, $created_by); //= department id
$stage_no = $fetch->stage_no;
$apvl_status = $fetch->apvl_status;
$reqmsg = $fetch->reqmsg;
?>

<div id="page-wrapper">
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4>View Beneficiary Account Details</h4>
        <div class="list_icon text-right mb-2">
          <?php
          if (isset($_GET['types'])) {
          ?>
            <a href="../../approvals/pendingapprovals.php" onClick='javascript:void(0)'><i class="fa-duotone fa-square-left fa-2xl"></i></a>
          <?php
          } else {
          ?>
            <a onclick="javascript:location.href='beneficiary_acuntlist.php'"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
          <?php
          }
          ?>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend>
          <h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5>
        </legend>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bank Details: </label>
            <a data-toggle="modal" data-target="#bnkExampleModal"> <?php echo $bnkdtls_attch; ?> </a>
          </div>
        </div>
        <!-- Modal start for bank -->
        <div class="modal fade" id="bnkExampleModal" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title"><b style="text-align: center;">Bank Attachment</b></h5>
              </div>
              <div class="modal-body">
                <div class="text-center imgDiv">
                  <img src="<?php echo 'images/bnkdtls_attch/' . $bnkdtls_attch; ?>" class="rounded mx-auto d-block" height="220" width="220">
                </div>
              </div>
              <div class="modal-footer">
                <a href="download_beneficry_img.php?id=<?php echo $main_id; ?>&&download_fil_id=images/bnkdtls_attch/<?php echo $bnkdtls_attch; ?>">
                  <span class="btn btn-primary">Download</span></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal end-->
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bhim Screenshot: </label>
            <a data-toggle="modal" data-target="#bhimExampleModal"> <?php echo $bhimscrnshot_attch; ?> </a>
          </div>
        </div>
        <!-- Modal start bhimscreenshot-->
        <div class="modal fade" id="bhimExampleModal" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title"><b style="text-align: center;">Bhim Screenshot Attachment</b></h5>
              </div>
              <div class="modal-body">
                <div class="text-center imgDiv">
                  <img src="<?php echo 'images/bhimscreenshot_attch/' . $bhimscrnshot_attch; ?>" class="rounded mx-auto d-block" height="220" width="220">
                </div>
              </div>
              <div class="modal-footer">
                <a href="download_beneficry_img.php?id=<?php echo $main_id; ?>&&download_fil_id=images/bhimscreenshot_attch/<?php echo $bhimscrnshot_attch; ?>">
                  <span class="btn btn-primary">Download</span></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal end-->
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>SubType: </label>
            <?php echo $subtypenm; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Beneficiary : </label>
            <?php echo $benificiary_name; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Account Type: </label>
            <?php echo $account_type; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Account Number : </label>
            <?php echo $account_no; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Bank Name: </label>
            <?php echo $banknm; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Branch Name : </label>
            <?php echo $branchnam; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label><?php echo $code_name; ?>: </label>
            <?php echo $code; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Raised By : </label>
            <?php echo $raised_by; ?>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
          <div class="form-group">
            <label>Message/Remarks : </label>
            <?php echo $reqmsg; ?>
          </div>
        </div>
        <?php 
        if(!empty($chqbook_attch)){
            ?>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label>Cheque Book Attachment: </label>
                <a data-toggle="modal" data-target="#chqbookModal"> <?php echo $chqbook_attch; ?> </a>
              </div>
            </div>
            <!-- Modal start Cheque Book -->
            <div class="modal fade" id="chqbookModal" tabindex="-1" role="dialog">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title"><b style="text-align: center;">Cheque Book Attachment</b></h5>
                  </div>
                  <div class="modal-body">
                    <div class="text-center imgDiv">
                      <img src="<?php echo 'images/chqbook_attachmnt/' . $chqbook_attch; ?>" class="rounded mx-auto d-block" height="220" width="220">
                    </div>
                  </div>
                  <div class="modal-footer">
                    <a href="download_beneficry_img.php?id=<?php echo $main_id; ?>&&download_fil_id=images/chqbook_attachmnt/<?php echo $chqbook_attch; ?>">
                      <span class="btn btn-primary">Download</span></a>
                  </div>
                </div>
              </div>
            </div>
            <?php
        }
        ?>
            <!-- Modal end-->
        <?php if ($fetch->import_type == '1') {
          $sqlImp = mysqli_query($con, "SELECT file_name FROM fin_bulk_bene_files WHERE id = '$fetch->import_id'");
          $ftcsqlImp = mysqli_fetch_object($sqlImp);
          $required_f = 'required';
        ?>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
              <label>Imported File : </label>
              <a href="<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/excel_upload/<?php echo $ftcsqlImp->file_name; ?>" download><?php echo $ftcsqlImp->file_name; ?></a>
            </div>
          </div>
        <?php } ?>

      </div>
      <?php
      $gettable = 'fin_beneficiary_accunt_apvl'; //refference table
      $colfield1 = 'benficary_acunt_id'; //refference table  ref_id column name
      $refdata1 = $main_id; //main table id
      $colfield2 = 'created_by'; //reffernece tbale column name
      $colfield3 = 'act_status'; //reffernce table status column name

      $approver =  checkbutton($con, $menu_id, $stage_no, $apvl_status, "", "", $deptid, "", $gettable = '', $colfield1 = '', $refdata1 = '', $colfield2 = '', $colfield3 = '', $created_by);

      $approvers_array = explode(",", $approver);
      $cntapprvrs = count($approvers_array);
      if (in_array($sessionid, $approvers_array) && ($apvl_status == 0 || $apvl_status == 2)) {
      ?>
        <!----approval start---->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                <div class="nav nav-pills">
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                  <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                </div>
              </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1">
              <div class="tab-content p-0">
                <div class="tab-pane fade active in" id="approvel-pills">
                  <div class="row">
                    <form method="post" enctype="multipart/form-data" id="approveformdata" name="approveformdata">
                      <input type="hidden" name="main_id" value="<?php echo $main_id; ?>" id="main_id">
                      <input type="hidden" name="apvl_status" value="<?php echo $apvl_status; ?>" id="apvl_status">
                      <input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>" id="menu_id">
                      <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                      <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                      <input type="hidden" name="action" value="approval_btn" id="action">
                      <!--For Bulk Import  -->
                      <!-- <?php if ($fetch->import_type == '1' && $stage_no == '0' && $apvl_status == '0' && $bnkdtls_attch == '' && $bhimscrnshot_attch == '') { ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="apvl_attch">Bank Details For Bulk</label>
                            <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                          </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="apvl_attch">Bhim Screenshot For Bulk</label>
                            <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                          </div>
                        </div>
                      <?php } ?> -->
                      <!--End for bulk import  -->
                      <?php
                      if ($totalstage == $stage_no + 1) {
                        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none">';
                        $required = '';
                      } else {
                        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
                        $required = 'required';
                      }
                      ?>
                      <!-- <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"> -->

                      <div class="form-group">
                        <label for="apvl_attch">Bank Details</label>
                        <input type="file" name="apvl_attch" id="apvl_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" <?= $required ?>>
                        <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                      </div>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="apvl_msg">Approver Reason</label>
                      <textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                    <input type="submit" value="Submit" id="approve_Submit" name="approve_Submit" class="btn btn-success mr-2 mt-4">
                  </div>
                  </form>
                </div>
              </div>
              <div class="tab-pane fade" id="recheck-pills">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="rechek_msg">Recheck Reason</label>
                      <textarea class="form-control" name="rechek_msg" id="rechek_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                    <!--  <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('recheck_btn','<?php //echo $main_id;
                                                                                                                                                                      ?>','<?php //echo $stage_no;
                                                                                                                                                                            ?>','<?php //echo $apvl_status;
                                                                                                                                                                                                      ?>','<?php //echo $menu_id;
                                                                                                                                                                                                                                  ?>','<?php //echo $created_by ;
                                                                                                                                                                                                                                                                  ?>')"> -->
                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function1('recheck_btn','<?php echo $main_id; ?>','<?php echo $stage_no; ?>','<?php echo $apvl_status; ?>','<?php echo $menu_id; ?>','<?php echo $created_by; ?>')">
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="reject-pills">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label for="cancel_msg">Reject Reason</label>
                      <textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                    <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('reject_btn','<?php echo $main_id; ?>','<?php echo $stage_no; ?>','<?php echo $apvl_status; ?>','<?php echo $menu_id; ?>','<?php echo $created_by; ?>')">
                  </div>
                </div>
              </div>
              <strong style="color:red;" class="reqaprvlmsgmsg"></strong>
            </div>
          </div>
          <!-- /.panel-body -->
        </div>
    </div>
    <!----approval end---->
  <?php
      }
  ?>
</div>
<div class="row">
  <!--action history-->
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="panel panel-default">
      <div class="panel-heading bg-dark">
        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
      </div>
      <!-- /.panel-heading -->
      <div class="panel-body scrollable-msg">
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover">
            <thead>
              <tr class="bg-success">
                <th style="width: 73px;">Sl.NO</th>
                <th>Approval Remark</th>
                <th>Action By</th>
                <th>Date</th>
                <th>IP Address</th>
                <th>Message</th>
                <th>Attachment</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sqlquery = mysqli_query($con, "SELECT x.*,y.`fullname` from fin_beneficiary_accunt_apvl x LEFT JOIN mstr_emp y ON x.`aprvl_id`=y.`id` 
                    WHERE x.`benficary_acunt_id`='$main_id' ORDER BY x.id DESC");
              $i = 0;
              while ($row = $sqlquery->fetch_object()) {
                $i++;
                $message = $row->msg;
                $ip_address = $row->ip_address;
                $hisry_id = $row->id;
                $histry_img = $row->apvl_attch;
                if ($row->created_at != '0000-00-00 00:00:00') $created_at = $row->created_at;
                else $created_at = $row->updated_on;
                $aprvl_by =  $row->fullname;

                /*if($row->act_status ==0)$remarks = 'Raised';
                    else if($row->act_status ==7)$remarks = 'Updated';
                    else{
                      if($row->remarks!='')$remarks = $row->remarks;
                      else $remarks = '';
                    }*/
                if ($row->remarks == '0') {
                  $remarks = 'Raised';
                } else {
                  $remarks = $row->remarks;
                }
              ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $remarks; ?></td>
                  <td><?php echo $aprvl_by; ?></td>
                  <td><?php echo $created_at; ?></td>
                  <td><?php echo $ip_address; ?></td>
                  <td><?php echo $message; ?></td>
                  <td>
                    <?php
                    if ($histry_img != '') {
                    ?>
                      <a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $hisry_id; ?>"> <?php echo $histry_img; ?> </a>
                    <?php
                    }
                    ?>
                    <!-- Modal start Approval-->
                    <div class="modal fade" id="fstapvlExampleModal<?php echo $hisry_id; ?>" tabindex="-1" role="dialog">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                            <h5 class="modal-title"><b style="text-align: center;">Approval Attachment</b></h5>
                          </div>
                          <div class="modal-body">
                            <div class="text-center imgDiv">
                              <img src="<?php echo 'images/approval_attch/' . $histry_img; ?>" class="rounded mx-auto d-block" height="220" width="220">
                            </div>
                          </div>
                          <div class="modal-footer">
                            <a href="download_beneficry_img.php?id=<?php echo $hisry_id; ?>&&download_fil_id=images/approval_attch/<?php echo $histry_img; ?>">
                              <span class="btn btn-primary">Download</span></a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Modal end-->
                  </td>
                </tr>
              <?php
              }
              ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!--action history-->
</div>
</section>
</div>
<?php require_once('../../new_footer.php'); ?>


<script type="text/javascript">
  $(document).ready(function() {
    ezoom.onInit($('.imgDiv img'), {
      hideControlBtn: false,
      onClose: function(result) {
        console.log(result);
      },
      onRotate: function(result) {
        console.log(result);
      },
    });

  });
</script>
<script>
  /*if(responese==1){
    swal({
      title: 'Beneficiary Account!',
      text: 'Successfully Approved !',
      type: 'success',
      confirmButtonColor: '#27934b',
      confirmButtonText: 'Ok'
    }).then((result) => {
      if (result.value == true) {
        <?php if (isset($_GET['types'])) { ?>
        window.location.href = '../../approvals/pendingapprovals.php';
           <?php } else { ?>
        window.location.href = 'beneficiary_acuntlist.php';
        <?php } ?>
      }
    });
</script>
<script>
  document.getElementById('approveformdata').addEventListener('submit', function(e) {
    e.preventDefault();
    <?php if ($fetch->import_type == '1' && $stage_no == '0' && $apvl_status == '0') { ?>
    // First call Axis API
    var beneficiaryId = "<?php echo $fetch->beneficiary_nm; ?>";
    var beneficiaryaccountno = "<?php echo $fetch->account_no; ?>";
    <?php if($fetch->accunt_type == 'Domestic'){ ?> 
      var beneficiaryifsc = "<?php echo $fetch->domtic_ifsc; ?>";
    <?php }else{ ?>
      var beneficiaryifsc = "<?php echo $fetch->swift_code; ?>";
    <?php } ?>
    var bankname = "<?php echo $fetch->banknm; ?>";

    $.ajax({
      url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
      type: 'POST',
      data: {
        beneficiaryId: beneficiaryId,
        beneficiaryaccountno: beneficiaryaccountno,
        beneficiaryifsc: beneficiaryifsc,
        bankname: bankname
      },
      success: function(firstResponse) {
        if (firstResponse == 1) {
          // If Axis API success, then call approval AJAX
          var formData = new FormData(document.getElementById('approveformdata'));
          $.ajax({
            url: "beneficiary_aprovalajx.php",
            data: formData,
            type: 'POST',
            contentType: false,
            processData: false,
            success: function(data) {
              if (data == 1) {
                swal({
                  title: 'Beneficiary Account',
                  text: 'Successfully Approved !',
                  type: 'success',
                  confirmButtonColor: '#27934b'
                }, function() {
                  //window.history.back();
                  window.location = "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
                });
              }
            },
            error: function(xhr, status, error) {
              $('#responseerror').append('<br>Approval AJAX error: ' + error);
              $('#submit').prop('disabled', false).text('Submit');
            }
          });
        } else if (firstResponse == 2) {
          alert('Please Try Again! Record is not updated');
        }
      },
      error: function(xhr, status, error) {
        $('#responseerror').append('<br>Axis API call error: ' + error);
        $('#submit').prop('disabled', false).text('Submit');
      }
    });
   <?php } else { ?>
    var formData = new FormData(this);
    $.ajax({
      url: "beneficiary_aprovalajx.php",
      data: formData,
      type: 'POST',
      contentType: false,
      processData: false,
      success: function(data) {
        if (data == 1) {
          
          swal({
            title: 'Beneficiary Account',
            text: 'Successfully Approved !',
            type: 'success',
            confirmButtonColor: '#27934b'
          }, function() {
            window.location = "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
            //window.history.back();
          });
        }
      }
    });
  <?php } ?>
  });
  //-- rechecked 
  function actionbtn_function1(action, main_id, stage_no, apvl_status, menu_id, creator) {
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menu_id+','+creator);

    if (action == 'recheck_btn') {
      var rechek_msg = $("#rechek_msg").val();
      if (rechek_msg == '') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#rechek_msg').css("border", "1px solid #ec1313");
        $('#rechek_msg').focus();
        return false;
      } else {
        $.ajax({
          url: 'beneficiary_aprovalajx.php',
          data: {
            action: action,
            main_id: main_id,
            stage_no: stage_no,
            apvl_status: apvl_status,
            menu_id: menu_id,
            creator: creator,
            rechek_msg: rechek_msg
          },
          type: 'POST',
          success: function(responese) {
            //console.log(responese);
            if (responese == 1) {
              swal({
                title: 'Beneficiary Account!',
                text: 'Successfully Rechecked !',
                type: 'success',
                confirmButtonColor: '#27934b',
                confirmButtonText: 'Ok'
              }, function() {
                //window.location = "beneficiary_acuntlist.php";
                window.history.back();
              });
            }
          }
        })
      }
    }
  }
  //-- Reject
  function actionbtn_function(action, main_id, stage_no, apvl_status, menu_id, creator) {
    //alert(action+','+main_id+','+stage_no+','+apvl_status+','+menu_id+','+creator);
    if (action == 'reject_btn') {
      var cancel_msg = $("#cancel_msg").val();
      if (cancel_msg == '') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#cancel_msg').css("border", "1px solid #ec1313");
        $('#cancel_msg').focus();
        return false;
      } else {
        $.ajax({
          url: 'beneficiary_aprovalajx.php',
          data: {
            action: action,
            main_id: main_id,
            stage_no: stage_no,
            apvl_status: apvl_status,
            menu_id: menu_id,
            creator: creator,
            cancel_msg: cancel_msg
          },
          type: 'POST',
          success: function(responese) {
            //console.log(responese);
            if (responese == 1) {
              swal({
                title: 'Beneficiary Account!',
                text: 'Successfully Rejected !',
                type: 'success',
                confirmButtonColor: '#f12525',
                confirmButtonText: 'Ok'
              }, function() {
                //window.location = "beneficiary_acuntlist.php";
                window.history.back();
              });
            }
          }
        })
      }
    }
  }
</script>