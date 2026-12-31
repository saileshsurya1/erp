<?php
require_once('../../auth.php');
require_once('../../config.php');

/** @var mysqli $con */

require_once('../../authadmin.php');
require_once '../../new_header.php';
include('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
$page = "mng_crdtr_vendor.php";
include('mng_function.php');
// start sailesh
$id = mysqli_real_escape_string($con, intval($_GET['id']));
//  end sailesh 23-12-26
$sql_fetch = mysqli_query($con, "SELECT x.`id` AS crdtrId, x.`contact_name`, x.`vendor_name`, x.`vendor_contact`, x.`created_by`, x.`group_subtype`, x.`status`, x.`gsttreat`, x.`created_on`, x.`stage_no`, x.`vendor_status`, x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`vendor_mail`, x.`desgn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`tin_no`, x.`vendor_pan`, x.vendor_tan, x.`bilattn`, x.`bilcntry`, x.`vendor_address`, x.`bilcity`, x.`pin`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, x.unique_id, x.login_id, y.`typenm`, z.id AS sbtypeid, z.`subtypenm`, a.`sname`, x.vendor_type FROM `prj_vendor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Vendor Details: Suryam Group</title>

<div id="page-wrapper">
  <section class="top-sec">
    <div class="panel tabbed-panel panel-success">
      <div class="clearfix panel-heading px-2">
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left mt-1">
          <h4 class="fw-bolder m-0 pt-1 text-center">Vendor Details</h4>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="float:right;">
          <div class="list_icon text-right mt-1">
            <a href="<?php echo SITE_URL; ?>/basic/master/creditor/pdfs/mng_crdtr_vendor_pdf_view.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
            <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
          </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
      </div>
      <!-- /.col-lg-12 -->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="col-lg-12">
            <h5 class="fw-bolder border-bottom">Details</b></h5>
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
                  <?php echo $fetch->contact_name; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Company Name: </label>
                  <?php echo $fetch->vendor_name; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Email ID: </label>
                  <?php echo $fetch->vendor_mail; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Work Phone: </label>
                  <?php echo $fetch->vendor_contact; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Mobile Number: </label>
                  <?php echo $fetch->vendor_altno; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Designation: </label>
                  <?php echo $fetch->desgn; ?>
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
                  <?php
                  if ($fetch->website == '') {
                    echo 'Not Available';
                  } else {
                    echo $fetch->website;
                  }
                  ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="preby">Created By:</label>
                  <?php
                  echo getAllemployeedetails($con, $fetch->created_by, true);
                  ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="pdt">Created On:</label>
                  <?php echo formatDateTime($fetch->created_on, getdateformat($con));  ?>
                  <?php
                  // $dt = $fetch->created_on;
                  // $datefomat = getdateformat($con); //D-M-Y
                  // $dts = date($datefomat, strtotime($dt));
                  // echo $dts; 
                  ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="pdt">Login ID:</label>
                  <?php echo $fetch->login_id; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="pdt">Channel Partner:</label>
                  <?php echo (!empty($fetch->vendor_type)) ? 'Yes' : 'No'; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12">
            <h5 class="fw-bolder border-bottom">Other Details</h5>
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
                  <?php
                  if ($fetch->tin_no == '') {
                    echo 'Not Available';
                  } else {
                    echo $fetch->tin_no;
                  }
                  ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>PAN: </label>
                  <?php if ($fetch->vendor_pan == '') {
                    echo 'Not available';
                  } else {
                    echo $fetch->vendor_pan;
                  }
                  ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>TAN: </label>
                  <?php if ($fetch->vendor_tan == '') {
                    echo 'Not available';
                  } else {
                    echo $fetch->vendor_tan;
                  }
                  ?>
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
                  <?php
                  if ($fetch->exmrsn == '') {
                    echo 'Not Available';
                  } else {
                    echo $fetch->exmrsn;
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label>GSTIN Attach: </label>
                <div class="form-group mb-0" id="imgDiv">
                  <?php
                  $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                  $src_file_name = $fetch->gstin_attach;
                  $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                  if (in_array($ext, $supported_image)) {
                    echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/gst_attach/' . $fetch->gstin_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                  } else {
                    echo '<a href="../customer_attach/gst_attach/' . $fetch->gstin_attach . '" target="_blank" style="color:blue">' . basename($fetch->gstin_attach) . '</a>';
                  }
                  ?>
                </div>

              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
              <div class="form-group">
                <label>Pan/TAN Attach: </label>
                <div class="form-group mb-0" id="imgDiv">
                  <?php
                  $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                  $src_file_name = $fetch->pan_attach;
                  $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                  if (in_array($ext, $supported_image)) {
                    echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/pan_attach/' . $fetch->pan_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                  } else {
                    echo '<a href="../customer_attach/pan_attach/' . $fetch->pan_attach . '" target="_blank" style="color:blue">' . basename($fetch->pan_attach) . '</a>';
                  }
                  ?>
                </div>
              </div>
            </div>

            <?php
            $attachother = mysqli_query($con, "SELECT `unique_id`,`document_name`,`doc_attach` FROM `prj_vendor_otherdocs` WHERE `unique_id`=" . $fetch->unique_id);
            while ($fthother = mysqli_fetch_object($attachother)) {
            ?>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Other Attachment: <?php echo $fthother->document_name; ?></label>
                  <div class="form-group mb-0" id="imgDiv">
                    <?php
                    $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                    $src_file_name = $fthother->doc_attach;
                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                    if (in_array($ext, $supported_image)) {
                      echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/other_attach/' . $fthother->doc_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                    } else {
                      echo '<a href="../customer_attach/other_attach/' . $fthother->doc_attach . '" target="_blank" style="color:blue">' . basename($fthother->doc_attach) . '</a>';
                    }
                    ?>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>

          <!--Beneficiary details Added By Rakesh dt:18/07/2025-->
          <!--Beneficiary details Added By santosh dt:18/09/2025-->
          <?php
          if ($fetch->vendor_status != 1) {
            $show_bank_details = mysqli_query($con, "SELECT * FROM `creditor_bank_details` where parent_id='$id' and subtype_name='$fetch->subtypenm'");
            $bank = mysqli_fetch_object($show_bank_details);
          } else {
            $sql_bankfetch = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `subtype` = " . $fetch->sbtypeid . " AND `beneficiary_nm` = " . $fetch->crdtrId);
            $bank = mysqli_fetch_object($sql_bankfetch);
          }
          ?>
          <div class="col-lg-12">
            <h5 class="fw-bolder border-bottom"><?= ($fetch->vendor_status != 1) ? 'Bank Details' : 'Beneficiary Details:'; ?></h5>
            <div class="form-row">
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Beneficiary Sub-type: </label><?= ($fetch->subtypenm ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Beneficiary Name: </label><?= ($fetch->vendor_name ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Account Type: </label><?= ($bank->accunt_type ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Account Number: </label><?= ($bank->account_no ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Bank Name: </label><?= ($bank->banknm ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Branch Name: </label><?= ($bank->branchnam ?? 'Not Available'); ?>
                </div>
              </div>
              <?php if ($bank->domtic_ifsc != '') { ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label>Domestic IFSC Code: </label><?= ($bank->domtic_ifsc ?? 'Not Available'); ?>
                  </div>
                </div><?php } else { ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label>Swift Code: </label><?= ($bank->swift_code ?? 'Not Available'); ?>
                  </div>
                </div>
                <?php }
                    if ($fetch->vendor_status == 1) {
                      $sql_account = mysqli_query($con, "SELECT account_no FROM `creditor_bank_details` where `account_no` = '$bank->account_no'");
                      if (mysqli_num_rows($sql_account) == 0) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label>Bank Details Attachment:</label>
                      <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <?php
                        $attachment = $bank->bnkdtls_attch;
                        $paths = explode("#", $attachment);
                        $images = [];
                        $pdfs = [];
                        $otherDocs = [];

                        foreach ($paths as $path) {
                          $path = trim($path);
                          if (!empty($path)) {
                            $fileInfo = pathinfo($path);
                            $extension = strtolower($fileInfo['extension']);

                            if (in_array($extension, ['jpeg', 'jpg', 'png', 'gif'])) {
                              $images[] = $path;
                            } elseif ($extension === 'pdf') {
                              $pdfs[] = $path;
                            } elseif (in_array($extension, ['xls', 'xlsx', 'doc', 'docx'])) {
                              $otherDocs[] = $path;
                            }
                          }
                        }

                        // Display images
                        foreach ($images as $path) {
                          echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;">';
                          echo '<img src="../../master_fin/beneficiary/images/bnkdtls_attch/' . $bank->bnkdtls_attch . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                          echo '</div>';
                        }

                        echo '</div><div class="mt-1">';

                        // Display PDFs
                        if (!empty($pdfs)) {
                          echo '<label><strong>PDFs:</strong></label><br>';
                          foreach ($pdfs as $path) {
                            echo '<a href="../../master_fin/beneficiary/images/bnkdtls_attch/' . $bank->bnkdtls_attch . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                          }
                        }

                        // Display other docs
                        if (!empty($otherDocs)) {
                          echo '<label><strong>Other Documents:</strong></label><br>';
                          foreach ($otherDocs as $path) {
                            echo '<a href="../../master_fin/beneficiary/images/bnkdtls_attch/' . $bank->bnkdtls_attch . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                          }
                        }
                        if (empty($images) && empty($pdfs) && empty($otherDocs)) {
                          echo 'Not Available';
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                      <label>UPI Attachment: </label>
                      <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <?php
                        $attachment = $bank->bhimscrnshot_attch;
                        $paths = explode("#", $attachment);
                        $images = [];
                        $pdfs = [];
                        $otherDocs = [];

                        foreach ($paths as $path) {
                          $path = trim($path);
                          if (!empty($path)) {
                            $fileInfo = pathinfo($path);
                            $extension = strtolower($fileInfo['extension']);

                            if (in_array($extension, ['jpeg', 'jpg', 'png', 'gif'])) {
                              $images[] = $path;
                            } elseif ($extension === 'pdf') {
                              $pdfs[] = $path;
                            } elseif (in_array($extension, ['xls', 'xlsx', 'doc', 'docx'])) {
                              $otherDocs[] = $path;
                            }
                          }
                        }

                        // Display images
                        foreach ($images as $path) {
                          echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;">';
                          echo '<img src="../../master_fin/beneficiary/images/bhimscreenshot_attch/' . $bank->bhimscrnshot_attch . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                          echo '</div>';
                        }

                        echo '</div><div class="mt-1">';

                        // Display PDFs
                        if (!empty($pdfs)) {
                          echo '<label><strong>PDFs:</strong></label><br>';
                          foreach ($pdfs as $path) {
                            echo '<a href="../../master_fin/beneficiary/images/bhimscreenshot_attch/' . $bank->bhimscrnshot_attch . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                          }
                        }

                        // Display other docs
                        if (!empty($otherDocs)) {
                          echo '<label><strong>Other Documents:</strong></label><br>';
                          foreach ($otherDocs as $path) {
                            echo '<a href="../../master_fin/beneficiary/images/bhimscreenshot_attch/' . $bank->bhimscrnshot_attch . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                          }
                        }
                        if (empty($images) && empty($pdfs) && empty($otherDocs)) {
                          echo 'Not Available';
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                <?php } else { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                      <label class="mb-0">Bank Details Attach:</label>
                      <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/bank_attach/' . $bank->bnkdtls_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                      <label class="mb-0">Bhim Screenshot:</label>
                      <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/bank_attach/' . $bank->bhimscrnshot_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                    </div>
                  </div>
                <?php }
                    } else { ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group d-flex align-items-center" style="gap:10px;">
                    <label class="mb-0">Bank Details Attach:</label>
                    <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/bank_attach/' . $bank->bnkdtls_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group d-flex align-items-center" style="gap:10px;">
                    <label class="mb-0">Bhim Screenshot:</label>
                    <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/bank_attach/' . $bank->bhimscrnshot_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                  </div>
                </div>
              <?php } ?>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Message: </label><?= ($bank->reqmsg ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Created By: </label><?= (getAllemployeedetails($con, $bank->created_by) ?? 'Not Available'); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Created On: </label>
                  <?php echo formatDateTime($bank->creation_on, getdateformat($con));  ?>
                  <?php // (date('d-m-Y', strtotime($bank->creation_on)) ?? 'Not Available'); 
                  ?>
                </div>
              </div>
            </div>
          </div>
          <!--Beneficiary details End dt:18/07/2025-->

          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="fw-bolder border-bottom">Address</b></h5>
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
                  <?php echo $fetch->vendor_address; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>City: </label>
                </div>
                <div class="col-lg-9">
                  <?php echo $fetch->bilcity; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>State: </label>
                </div>
                <div class="col-lg-9">
                  <?php echo getStateName($con, $fetch->bilstate); ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Zip Code: </label>
                </div>
                <div class="col-lg-9">
                  <?php echo $fetch->pin; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Phone: </label>
                </div>
                <div class="col-lg-9">
                  <?php echo $fetch->bilphone; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <label>Fax: </label>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <?php
                  if ($fetch->bilfax == '') {
                    echo 'Not Available';
                  } else {
                    echo $fetch->bilfax;
                  }
                  ?>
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
                  <?php
                  if ($fetch->shpfax == '') {
                    echo 'Not Available';
                  } else {
                    echo $fetch->shpfax;
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <!-- //Body Ends Here -->

          <!-- check buttons starts -->
          <?php
          // start sailesh
          $created_by = $fetch->created_by;
          $url = "master/creditor/mngcreditor.php";
          $menuid = getMenuById($con, $url);
          $deptid = getdeptid($con, $created_by); // to get dept id
          $stage_no = $fetch->stage_no;
          $status = $fetch->vendor_status;
          $gettable = 'prj_creditor_history_details'; //reference table
          $colfield1 = 'parent_id'; //reference table ref_id column name
          $refdata1 = $fetch->crdtrId; //main table id
          $colfield2 = 'created_by'; //reference table approver column name
          $colfield3 = 'act_status'; //reference table status column name
          $stageColumnHistory = 'stage_no'; //reference table stage column name
          $project_id = '';
          $subproj_id = '';
          $org_id     = '';
          $request_amount = '';


          $group_id_nm = 'group_id';
          $group_id = '1';
          $where = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
          $db_group_id = getDbResult($con, $group_id_nm, $gettable, $where);
          if (!empty($db_group_id)) {
            $group_id = $db_group_id;
          }

          $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_nm, $group_id);
          $approvers_array = array();
          if (!empty($approver)) {
            $tmp_approvers = explode(",", $approver);
            foreach ($tmp_approvers as $tmp_id) {
              $tmp_id = trim($tmp_id);
              if ($tmp_id != '') {
                $approvers_array[] = $tmp_id;
              }
            }
          }
          $cntapprvrs = count($approvers_array);
          $sessionid = $_SESSION['ERP_SESS_ID'];

          // Only the approver who placed the record on hold can release it
          $HoldByid = '';
          if ($status == 4) {
            $hld_q = mysqli_query($con, "SELECT `created_by` AS HoldByid FROM `$gettable` WHERE `$colfield1` = '$refdata1' AND `$colfield3` = '4' ORDER BY `id` DESC LIMIT 1");
            if ($hld_q && mysqli_num_rows($hld_q) > 0) {
              $hld_row = mysqli_fetch_assoc($hld_q);
              $HoldByid = $hld_row['HoldByid'];
            }
          }

          $approval_type_remark = getapprovalremark($con, $menuid, $gettable, $refdata1, $stage_no, $colfield1, $stageColumnHistory, $colfield3, $request_amount);
          //  end sailesh 23-12-26
          ?>
          <!-- check buttons -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php // start sailesh ?>
            <?php if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2 || ($status == 4 && $HoldByid == $sessionid))) { ?>
              <div class="panel-heading clearfix p-1 bg-dark">
                <div class="nav nav-pills">
                  <?php
                  if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                  ?>
                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                    <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                    <a class="btn btn-warning" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                  <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $HoldByid == $sessionid && $status != 6 && $cntapprvrs != 0) { ?>
                    <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                  <?php } ?>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                  <?php if (!empty($approval_type_remark)) { ?>
                    <span class="pull-right text-white" style="padding: 6px 10px; font-size: 12px;"><?php echo htmlspecialchars($approval_type_remark); ?></span>
                  <?php } ?>
                </div>
              </div>
            <?php //  end sailesh 23-12-26 ?>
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
                              <label for="appr_msg">
                                <h5 class="fw-bolder m-0">Approve Message</h5>
                              </label>
                              <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                            </div>
                            <div class="col-md-12" id="errorappr_msg" style="display:none;" align="center">
                              <strong style="color:red;font-size: 10px;" id="appr_msgmsg"></strong>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                            <!-- Santosh Code -->
                            <input type="hidden" name="subtype_id" value="<?php echo $fetch->sbtypeid; ?>" id="subtype_id">
                            <input type="hidden" name="subtype_name" value="<?php echo $fetch->subtypenm; ?>" id="subtype_name">
                            <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                            <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                            <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                            <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                            <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                            <?php // start sailesh ?>
                            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                            <input type="hidden" name="subproj_id" value="<?php echo $subproj_id; ?>">
                            <input type="hidden" name="orgn_id" value="<?php echo $org_id; ?>">
                            <input type="hidden" name="request_amount" value="<?php echo $request_amount; ?>">
                            <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                            <?php //  end sailesh 23-12-26 ?>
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
                            <div class="col-md-12" id="errorhold_days" style="display:none;" align="center">
                              <?php // start sailesh ?>
                              <strong style="color:red;font-size: 10px;" id="hold_daysmsg"></strong>
                              <?php //  end sailesh 23-12-26 ?>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                              <label for="hold_msg">
                                <h5 class="fw-bolder m-0">Hold Message</h5>
                              </label>
                              <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                            </div>
                            <?php // start sailesh ?>
                            <div class="col-md-12" id="errorhold_msg" style="display:none;" align="center">
                              <strong style="color:red;font-size: 10px;" id="hold_msgmsg"></strong>
                            </div>
                            <?php //  end sailesh 23-12-26 ?>
                          </div>
                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <input type="hidden" name="prj_vend_id" value="<?php echo $id; ?>" id="prj_vend_id">
                            <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                            <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                            <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                            <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                            <?php // start sailesh ?>
                            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                            <input type="hidden" name="subproj_id" value="<?php echo $subproj_id; ?>">
                            <input type="hidden" name="orgn_id" value="<?php echo $org_id; ?>">
                            <input type="hidden" name="request_amount" value="<?php echo $request_amount; ?>">
                            <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                            <?php //  end sailesh 23-12-26 ?>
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
                              <label for="rechk_msg">
                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                              </label>
                              <textarea class="form-control" name="rechk_msg" id="rechk_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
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
                            <?php // start sailesh ?>
                            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                            <input type="hidden" name="subproj_id" value="<?php echo $subproj_id; ?>">
                            <input type="hidden" name="orgn_id" value="<?php echo $org_id; ?>">
                            <input type="hidden" name="request_amount" value="<?php echo $request_amount; ?>">
                            <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                            <?php //  end sailesh 23-12-26 ?>
                            <button type="button" name="recheck_Submit" id="recheck_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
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
                              <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Release it"></textarea>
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
                            <?php // start sailesh ?>
                            <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                            <input type="hidden" name="subproj_id" value="<?php echo $subproj_id; ?>">
                            <input type="hidden" name="orgn_id" value="<?php echo $org_id; ?>">
                            <input type="hidden" name="request_amount" value="<?php echo $request_amount; ?>">
                            <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                            <?php //  end sailesh 23-12-26 ?>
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
                            <label for="rejct_msg">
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
                          <?php // start sailesh ?>
                          <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
                          <input type="hidden" name="subproj_id" value="<?php echo $subproj_id; ?>">
                          <input type="hidden" name="orgn_id" value="<?php echo $org_id; ?>">
                          <input type="hidden" name="request_amount" value="<?php echo $request_amount; ?>">
                          <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                          <?php //  end sailesh 23-12-26 ?>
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
          <!-- check buttons ends -->

          <!-- Approved Trail Starts Here -->
          <?php
          $vendorhistry = mysqli_query($con, "SELECT `id`,`parent_id`,`remarks`,`created_by`,`message`,`created_at`,`ip_address` FROM `prj_creditor_history_details` WHERE `parent_id` = $id AND LOWER(`type`) = 'vendor' ORDER BY `id` ASC");

          if (mysqli_num_rows($vendorhistry) > 0) {
          ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="panel tabbed-panel panel-info">
                <div class="panel-heading clearfix p-0">
                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                    <h4 class="fw-bolder text-center">Approved Trail:</h4>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-striped table-bordered">
                    <thead>
                      <tr class="bg-dark">
                        <th class="text-center">Sl.NO</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Approval Action By</th>
                        <th class="text-center">Message</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Ip Address</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      while ($row = mysqli_fetch_object($vendorhistry)) {
                        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                        $employee = mysqli_fetch_object($employeeQuery);
                        // $dt = $row->created_at;
                        // $datefomat = getdateformat($con); //D-M-Y
                        // $dts = date($datefomat, strtotime($dt));
                        // $dtntm = explode(" ", $dt);
                      ?>
                        <tr>
                          <td class="text-center"><?php echo $i ?></td>
                          <td class="text-center"><?php echo $row->remarks; ?></td>
                          <td class="text-center"><?php echo $employee->fullname; ?></td>
                          <td class="text-center"><?php echo $row->message; ?></td>
                          <td class="text-center"><?php echo formatDateTime($row->created_at, getdateformat($con) . ' H:i:s'); //echo $dts . " " . $dtntm[1]; 
                                                  ?></td>
                          <td class="text-center"><?php echo $row->ip_address; ?></td>
                        </tr>
                      <?php $i++;
                      } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          <?php } ?>
          <!-- Approved Trail ends -->
        </div>
      </div>
    </div>
    <!-- /#page-wrapper -->
  </section>
</div>
<!-- /#wrapper -->
<?php require_once('../../new_footer.php');

function getStateName($con, $stid)
{
  $splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
  $fthst = mysqli_fetch_object($splyqr);
  return $fthst->sname;
}
?>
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
        url: "ajax_mngcrdtr_vendor_status_updt.php",
        data: aprform.serialize() + "&action=approve",
        type: 'POST',
        success: function(data) {
          if (
            (typeof data === 'object' && data.status == 'session_expired') ||
            (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
          ) {
            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
            return;
          }
          if (data == 1) {
            swal({
              title: 'Vendor approved',
              text: 'Successfully Approved !',
              type: 'success',
              confirmButtonColor: '#27934b'
            }, function() {
              history.back();
            });
          } else {
            swal({
              title: 'Error',
              text: data,
              type: 'error',
              confirmButtonColor: '#d33'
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
          url: "ajax_mngcrdtr_vendor_status_updt.php",
          data: aprform.serialize() + "&action=hold",
          type: 'POST',
          success: function(data) {
            if (
              (typeof data === 'object' && data.status == 'session_expired') ||
              (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
            ) {
              window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
              return;
            }
            if (data == 1) {
              swal({
                title: 'Vendor Holded',
                text: 'Successfully Holded !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            } else {
              // start sailesh
              swal({
                title: 'Error',
                text: data,
                type: 'error',
                confirmButtonColor: '#d33'
              });
              //  end sailesh 23-12-26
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
        url: "ajax_mngcrdtr_vendor_status_updt.php",
        data: aprform.serialize() + "&action=recheck",
        type: 'POST',
        success: function(data) {
          if (
            (typeof data === 'object' && data.status == 'session_expired') ||
            (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
          ) {
            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
            return;
          }
          if (data == 1) {
            swal({
              title: 'Vendor Rechecked',
              text: 'Successfully Rechecked !',
              type: 'success',
              confirmButtonColor: '#27934b'
            }, function() {
              window.location = "<?php echo $page; ?>";
            });
          } else {
            // start sailesh
            swal({
              title: 'Error',
              text: data,
              type: 'error',
              confirmButtonColor: '#d33'
            });
            //  end sailesh 23-12-26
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
          url: "ajax_mngcrdtr_vendor_status_updt.php",
          data: aprform.serialize() + "&action=reject",
          type: 'POST',
          success: function(data) {
            if (
              (typeof data === 'object' && data.status == 'session_expired') ||
              (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
            ) {
              window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
              return;
            }
            if (data == 1) {
              swal({
                title: 'Vendor rejected',
                text: 'Successfully rejected !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            } else {
              // start sailesh
              $(".approvalbtn").removeAttr('disabled');
              swal({
                title: 'Error',
                text: data,
                type: 'error',
                confirmButtonColor: '#d33'
              });
              //  end sailesh 23-12-26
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
          url: "ajax_mngcrdtr_vendor_status_updt.php",
          data: aprform.serialize() + "&action=release",
          type: 'POST',
          success: function(data) {
            if (
              (typeof data === 'object' && data.status == 'session_expired') ||
              (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
            ) {
              window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
              return;
            }
            if (data == 1) {
              swal({
                title: 'Vendor Released',
                text: 'Successfully Released !',
                type: 'success',
                confirmButtonColor: '#27934b'
              }, function() {
                window.location = "<?php echo $page; ?>";
              });
            } else {
              // start sailesh
              $(".approvalbtn").removeAttr('disabled');
              swal({
                title: 'Error',
                text: data,
                type: 'error',
                confirmButtonColor: '#d33'
              });
              //  end sailesh 23-12-26
            }
          }
        });
      }
    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function(fetch) {
        console.log(fetch);
      },
      onRotate: function(fetch) {
        console.log(fetch);
      },
    });
  });
</script>