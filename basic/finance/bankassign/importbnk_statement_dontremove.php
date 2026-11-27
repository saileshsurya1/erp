<?php 
error_reporting(E_ALL);
require_once('../../auth.php');
require_once('../../config.php');
require_once ('../../new_header.php');
$empid = $_SESSION['ERP_SESS_ID'];
?>

<?php
  if (isset($_POST['imprtsbmt'])) {
    $orgpdfrm = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
    $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']);
    $created_on = date('Y-m-d H:i:s');

    // Excel Import Section
    include_once("../excelwriter.inc.php");
    $file = $_FILES["importdoc"]["name"];
    $file_tmp = $_FILES["importdoc"]["tmp_name"];
    $file_ext = pathinfo($file, PATHINFO_EXTENSION);
    $allowed_ext = ['xls', 'xlsx'];

    if (!in_array($file_ext, $allowed_ext)) {
        echo "<script>alert('Invalid file type. Only .xls and .xlsx files are allowed.');</script>";
    } else {
        $sanitized_file = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file);
        $upload_path = "../excel_upload/" . $sanitized_file;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            include_once('../excelreader.php');
            $data = new Spreadsheet_Excel_Reader($upload_path);
            $rows = $data->rowcount($sheet_index=0);  // Assuming you are reading from the first sheet
            $cols = $data->colcount($sheet_index=0);
            $i = 2;
            $invalid = 0;
            $err = 0;
            $error_details = [];
            while ($i <= $rows) {
              $reqnum = $data->val($i, 2, $sheet_index);
              $req_str = preg_replace('/[^a-z-\/ ]/i', '', $reqnum);
              if ($reqnum != '') {
                  if ($req_str == "E/PR") {
                      $prnumqr = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `req_no` LIKE '%$reqnum%' AND `is_approve_show`='3'");
                  } elseif ($req_str == "SASHP/") {
                      $prnumqr = mysqli_query($con, "SELECT hr_employee_salary_processing.`f_appr`, hr_employee_salary_report.`unique_id`, hr_employee_salary_report.`req_id` FROM hr_employee_salary_processing JOIN hr_employee_salary_report ON hr_employee_salary_processing.`id` = hr_employee_salary_report.`unique_id` WHERE hr_employee_salary_processing.`f_appr` = '3' AND hr_employee_salary_report.`req_id` LIKE '%$reqnum%'");
                  } elseif ($req_str == "CHQREQ-") {
                      $prnumqr = mysqli_query($con, "SELECT * FROM `chq_rqentry` x WHERE `chquniqnm` LIKE '%$reqnum%' AND x.`aprvl_status`='3'");
                  } elseif ($req_str == "V/PR" || $req_str == "S/PR" || $req_str == "ST/PR" || $req_str == "T/PR" || $req_str == "G/PR" || $req_str == "W/PR" || $req_str == "R/PR" || $req_str == "C/PR" || $req_str == "O/PR" || $req_str == "OP/PR" || $req_str == "CH/PR") {
                      $prnumqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pr_num` LIKE '%$reqnum%'");
                  }else{
                    $invalid += 1;
                    $error_details[] = "Row $i: Request number '$reqnum' Is Invalid.";
                  }
                  if (mysqli_num_rows($prnumqr) == 0) {
                      $invalid += 1;
                      $error_details[] = "Row $i: Request number '$reqnum' does not exist or is not yet approved.";
                  } else {
                      $import_chk = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `pr_num`='$reqnum'");
                      if (mysqli_num_rows($import_chk) != 0) {
                          $getstat = mysqli_fetch_object($import_chk);
                          $stat = $getstat->is_pay_aprvd;
                          if ($stat != 2) {
                              $invalid += 1;
                              $error_details[] = "Row $i: Request number '$reqnum' is already imported or not approved.";
                          }
                      } else {
                          $nmbr = preg_replace('/[^0-9]/', '', $reqnum); // Extracts integer numbers from a string
                          $req_str = preg_replace('/[^a-z-\/ ]/i', '', $reqnum); // Extracts string from another string contained with integer numbers

                          if ($nmbr == '' || $nmbr == '0') {
                              $err += 1;
                              $error_details[] = "Row $i: Request number '$reqnum' contains invalid numeric part.";
                          } else {
                              $req_format = array("S/PR", "ST/PR", "V/PR", "T/PR", "G/PR", "W/PR", "C/PR", "R/PR", "O/PR", "OP/PR", "E/PR", "SASHP/", "CHQREQ-");
                              if (!in_array($req_str, $req_format)) {
                                  $err += 1;
                                  $error_details[] = "Row $i: Request number '$reqnum' has an invalid format.";
                              }
                          }
                      }
                  }
              } elseif ($reqnum == '') {
                  $invalid = 0;
              }
              $i++;
            }
            if ($invalid > 0 || $err > 0) {
              $first_error_message = isset($error_details[0]) ? $error_details[0] : '';
              $escaped_error_message = htmlspecialchars($first_error_message, ENT_QUOTES, 'UTF-8');
              echo "<script>alert('Sheet cannot be uploaded due to the following error:\\n$escaped_error_message');</script>";
            }else {
              $prvwqr = mysqli_query($con, "INSERT INTO `fin_statement_preview` (`orgnstn_id`, `bnkacc_id`, `upload_by`, `upload_dt`, `is_approved`, `status`,`upload_file`) VALUES ('$orgpdfrm', '$bnkaccnt', '$empid', '$created_on', '0', '1','$sanitized_file')");
              $prvw_last_id = mysqli_insert_id($con);
              for ($r = 2; $r <= $rows; $r++) {
                  $transac_dt = date("Y-m-d", strtotime($data->val($r, 1, $sheet_index)));
                  $tmp_pr = $data->val($r, 2, $sheet_index);
                  $pr_num = ($tmp_pr != '') ? str_replace(" ", "", $tmp_pr) : $tmp_pr;
                  $account_num = $data->val($r, 3, $sheet_index);
                  $transactyp = ucfirst(strtolower($data->val($r, 4, $sheet_index)));
                  $tramt = $data->val($r, 5, $sheet_index);
                  $transac_amt = preg_replace("/[^0-9.\s]/", "", $tramt);

                  if ($transactyp == "Credit") {
                      $transac_type = "Money In";
                  } elseif ($transactyp == "Debit") {
                      $transac_type = "Money Out";
                  }

                  $payee_name = $data->val($r, 6, $sheet_index);
                  $dscrptn = $data->val($r, 7, $sheet_index);
                  $reference = $data->val($r, 8, $sheet_index);
                  $preview_id = mysqli_real_escape_string($con, addslashes($prvw_last_id));
                  $trans_dt = mysqli_real_escape_string($con, addslashes($transac_dt));
                  $prnum = mysqli_real_escape_string($con, addslashes($pr_num));
                  $accnum = mysqli_real_escape_string($con, addslashes($account_num));
                  $trns_typ = mysqli_real_escape_string($con, addslashes($transactyp));
                  $trns_amt = mysqli_real_escape_string($con, addslashes($transac_amt));
                  $payeenm = mysqli_real_escape_string($con, addslashes($payee_name));
                  $desc = mysqli_real_escape_string($con, addslashes($dscrptn));
                  $refer = mysqli_real_escape_string($con, addslashes($reference));

                  if (!empty($trans_dt) && isset($trans_dt) && $trans_dt != "1970-01-01" && $trans_dt != '' && $trns_typ != '' && $trns_amt != '') {
                      $imprtqr = mysqli_query($con, "INSERT INTO `fin_statement_details` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`, `dscrptn`, `reference`) VALUES ('$preview_id','$trans_dt','$prnum', '$accnum', '$trns_typ', '$trns_amt', '$payeenm', '$desc', '$refer')");
                  }

                  if ($imprtqr) {
                      $msg = "<strong>File Uploaded Successfully</strong>";
                  } else {
                      $msg = "<strong>Something Went Wrong. Please Try Again.</strong>";
                  }
              }
            }
        } else {
            echo "<script>alert('File upload failed.');</script>";
        }
    }
}

?>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-10">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Import Bank Statement</h3>
          </div>
          <div class="col-lg-2">
            <span style="float:right;">
              <button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngimprtstmnt.php"' class="btn btn-warning btn-xs page-header" style="font-weight: bold;">Back to List</button>
              <!-- <button onClick='<?php // if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning btn-xs page-header" style="font-weight: bold;">Back</button> -->
            </span>
          </div>
        </div>

        <!-- /.row -->
        <div class="row" style="margin: auto;">
        <!-- Body Starts Here -->
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <div class="jumbotron">
            <h5><strong style="color: #08a932; text-decoration: underline;">Things To Follow Before Importing/Uploading A File:</strong></h5>
            <ol style="font-weight: bold;font-size:20px;">
                <li>Download the <a href="sample_bank_statement.xls" style="text-decoration: underline;">sample Excel file</a> first. Delete the demo data and enter your details according to the headings/columns in the file before importing it.</li>
                <li>Transaction Date, Amount Type, and Amount are mandatory fields. The Amount Type should be either "Credit" or "Debit".</li>
                <li style="color: #b30707;">Always mention the transaction type as "Credit" or "Debit" (types such as Cr/Dr are not acceptable).</li>
                <li>Do not change the file extension; it should remain as '.xls'.</li>
                <li style="color: #b30707;">Do not enter any strings (such as Rs) in the Amount fields. The Amount field should only contain numbers or decimals.</li>
                <li style="color: #b30707;">Do not remove or alter the headings before importing/uploading the Excel file.</li>
                <li style="color: #b30707;">The Transaction Date should be in date format. In Excel, use Short Date or Custom Date Format.(dd-mm-yyyy)</li>

            </ol>
          </div>

          <form method="post" class="forms-sample" enctype="multipart/form-data">
            <fieldset>
              <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="orgpdfrm">Payment Made From The Organisation</label>
                    <select class="form-control select2" name="orgpdfrm" id="orgpdfrm">
                      <option value="">--- Select Organisation ---</option>
                      <?php
                        $orgnsnqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorgnsn = mysqli_fetch_object($orgnsnqr)) {
                          echo "<option value='".$fthorgnsn->id."'>".$fthorgnsn->organisation."</option>";
                        }
                      ?>
                    </select>
                    <div class="col-md-12" id="errororgpdfrm" style="display:none;" align="center">
                        <span style="color:red;font-size: 10px;" id="orgpdfrmmsg"></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="bnkaccnt">Select Respected Bank Account</label>
                    <select class="form-control select2" name="bnkaccnt" id="bnkaccnt">
                      <option value="">--- Select Bank Account ---</option>
                    </select>
                    <div class="col-md-12" id="errorbnkaccnt" style="display:none;" align="center">
                        <span style="color:red;font-size: 10px;" id="bnkaccntmsg"></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="importdoc">Upload File</label>
                    <input type="file" class="form-control" name="importdoc" id="importdoc">
                    <div class="col-md-12" id="errorimportdoc" style="display:none;" align="center">
                        <span style="color:red;font-size: 10px;" id="importdocmsg"></span>
                    </div>
                  </div>
                </div>
              </div>
              <?php if($empid==520 || $empid==910){ //rohit sharma, umesh ?>
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <input type="submit" name="imprtsbmt" id="imprtsbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; margin-right: 20px; float: right;">
                    </div>
                  </div>
                </div>
              <?php } ?>
            </fieldset>
          </form>
        <!-- //Body Ends Here -->     
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../new_footer.php'); ?>
      <script>
        // Form Validation
        $(document).ready(function(){
          
          $("#imprtsbmt").click(function(){
            
            var orgpdfrm = $("#orgpdfrm").val();
            var bnkaccnt = $("#bnkaccnt").val();
            var importdoc = $("#importdoc").val();

            // Checking for Blank Fields

            if (orgpdfrm == '') {
              $("#orgpdfrmmsg").html("!Select The Organisation Name Under Which The Payment Have Been Done");
              $("#errororgpdfrm").show().delay(6000).fadeOut();
              $('#orgpdfrm').css("border", "1px solid #ec1313");
              $("#orgpdfrm").delay(5000).css("border", "1px solid #ccc");
              $('#orgpdfrm').focus();
              return false;
            }else if(bnkaccnt =='') {
              $("#bnkaccntmsg").html("!Pick The Bank Account Name");
              $("#errorbnkaccnt").show().delay(6000).fadeOut();
              $('#bnkaccnt').css("border", "1px solid #ec1313");
              $("#bnkaccnt").delay(5000).css("border", "1px solid #ccc");
              $('#bnkaccnt').focus();
              return false;
            }else if (importdoc =='') {
              $("#importdocmsg").html("!Please Upload Statement");
              $("#errorimportdoc").show().delay(6000).fadeOut();
              $('#importdoc').css("border", "1px solid #ec1313");
              $("#importdoc").delay(5000).css("border", "1px solid #ccc");
              $('#importdoc').focus();
              return false;
            }else {
              return true;
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() {
          $("#orgpdfrm").change(function() {
            var orgnstn = $(this).val();
            
            if(orgnstn != "") {
              $.ajax({
                url:"get_bankacc.php",
                data:{orgpdfrm:orgnstn},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  $("#bnkaccnt").html(resp);
                }
              });
            }
            else {
              $("#bnkaccnt").html('<option value="">Pick A Valid Organisation</option>');
            }
          });
        });
      </script>
