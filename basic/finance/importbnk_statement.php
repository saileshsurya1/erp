<?php 
require_once('../auth.php');
require_once('../config.php');

$empid = $_SESSION['ERP_SESS_ID'];
?>

<?php
  if(isset($_POST['imprtsbmt'])) // Add query
  {
    // Other field values from the form
      $orgpdfrm = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
      $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']);
      
      $created_on = date('Y-m-d H:i:s');

    // Excel Import Section
      include_once("excelwriter.inc.php"); // excelwriter class, use to write on an excel file.

      $file = $_FILES["importdoc"]["name"];
      move_uploaded_file($_FILES["importdoc"]["tmp_name"],"excel_upload/" . $_FILES["importdoc"]["name"]);

      include_once('excelreader.php'); // excelreader class, use to read datas from an excel file.
      $data = new Spreadsheet_Excel_Reader("excel_upload/".$file);

      $sheet_index = 0;
      $rows = $data->rowcount($sheet_index = 0); // Total Rows Count
      $cols = $data->colcount($sheet_index = 0); // Total Columns Count
      // echo "total rows count is ".$rows;

      // Checking of Invalid Request Numbers
      $i = 2;
      $invalid = 0;
      $err = 0;
      while ($i < $rows) {
        $reqnum = $data->val($i, 2, $sheet_index);
        $req_str = preg_replace('/[^a-z-\/ ]/i', '', $reqnum);

        if ($reqnum != '') {

          //$prnumqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pr_num` LIKE '%$reqnum%' AND `payreq_status`='3'");
          if ($req_str=="E/PR") {
            $prnumqr = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `req_no` LIKE '%$reqnum%' AND `is_approve_show`='3'");
          }else{
          $prnumqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pr_num` LIKE '%$reqnum%'");
          }
          if (mysqli_num_rows($prnumqr) == 0) {
            $invalid += 1;

            // echo $invalid." request Number is not valid.";
          }

          else {
            $import_chk = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `pr_num`='$reqnum'");

            if (mysqli_num_rows($import_chk) != 0) {
              $getstat = mysqli_fetch_object($import_chk);
              $stat = $getstat->is_pay_aprvd;

              if ($stat != 2) {
                $invalid += 1;

                // echo "payment rejected/cancelled - ".$invalid."<br/>";
              }
            }

            // $import_chk = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `pr_num`='$reqnum' AND `is_pay_aprvd`='2'");

            // if (mysqli_num_rows($import_chk) == 0) {
            //   $invalid += 1;

            //   echo "payment rejected/cancelled - ".$invalid."<br/>";
            // }

            else {
              // echo $reqnum." is valid"."<br/>";

              $nmbr = preg_replace('/[^0-9]/', '', $reqnum); // Extracts Interger Numbers From A String // 23
              $req_str = preg_replace('/[^a-z-\/ ]/i', '', $reqnum); // Extracts String From Another String Contained With Integer Numbers // SP/R
              echo "number = ".$nmbr."<br/>"; echo "format = ".$req_str."<br/>";

              if ($nmbr == '' || $nmbr == '0') {
                $err += 1;
                // echo $err."in numbers"."<br/>";
              }

              else {
                $req_format = array("S/PR", "ST/PR", "V/PR", "T/PR", "G/PR", "W/PR", "C/PR", "R/PR", "O/PR", "OP/PR", "E/PR");

                if (!in_array($req_str, $req_format)) {
                  $err += 1;
                  // echo $err."in format";
                }
              }
            }
          }
        }elseif ($reqnum == '') {
          $invalid = 0;
        }

        $i++;
      }


      if ($invalid > 0) {
        unset($invalid);
        echo "<script>alert('Request Number Does Not Exist Or Not Yet Approved. Sheet Can Not Be Uploaded.');</script>";
      }

      else if ($err > 0) {
        // $msg = $err." number of errors found in payment request numbers.";
        unset($err);
        echo "<script>alert('Incorrect Payment Request Found. Sheet Can Not Be Uploaded.');</script>";
      }

      else if ($invalid == 0 && $err == 0) {

        // Insert Into Preview Table
        $prvwqr = mysqli_query($con, "INSERT INTO `fin_statement_preview` (`orgnstn_id`, `bnkacc_id`, `upload_by`, `upload_dt`, `is_approved`, `status`) VALUES ('$orgpdfrm', '$bnkaccnt', '$empid', '$created_on', '0', '1')");

        $prvw_last_id = mysqli_insert_id($con);

        for($r = 2; $r <= $rows; $r++)
        {
          // echo $r."<br/>";

          $transac_dt = date("Y-m-d", strtotime($data->val($r,1,$sheet_index)));
          $tmp_pr = $data->val($r,2,$sheet_index);
          if ($tmp_pr != '') {
            $pr_num = str_replace(" ", "", $tmp_pr);
          }
          else {
            $pr_num = $tmp_pr;
          }
          $account_num = $data->val($r,3,$sheet_index);
          $transactyp = ucfirst(strtolower($data->val($r,4,$sheet_index)));
          $tramt = $data->val($r,5,$sheet_index);
          // $transac_amt = str_replace(",","",$tramt);
          $transac_amt = preg_replace("/[^0-9.\s]/", "", $tramt);

          if ($transactyp == "Credit") { 
            // $running_amt = $runamt + $transac_amt;
            $transac_type = "Money In";
          }

          else if ($transactyp == "Debit") { 
            // $running_amt = $runamt - $transac_amt;
            $transac_type = "Money Out";
          }

          $payee_name = $data->val($r,6,$sheet_index);
          $dscrptn = $data->val($r,7,$sheet_index);
          $reference = $data->val($r,8,$sheet_index);

          $preview_id = mysqli_real_escape_string($con, addslashes($prvw_last_id));
          $trans_dt = mysqli_real_escape_string($con, addslashes($transac_dt));
          $prnum = mysqli_real_escape_string($con, addslashes($pr_num));
          $accnum = mysqli_real_escape_string($con, addslashes($account_num));
          $trns_typ = mysqli_real_escape_string($con, addslashes($transactyp));
          $trns_amt = mysqli_real_escape_string($con, addslashes($transac_amt));
          $payeenm = mysqli_real_escape_string($con, addslashes($payee_name));
          $desc = mysqli_real_escape_string($con, addslashes($dscrptn));
          $refer = mysqli_real_escape_string($con, addslashes($reference));
          if(!empty($trans_dt) && isset($trans_dt) && $trans_dt != "1970-01-01" && $trans_dt !='' && $trns_typ !='' &&  $trns_amt !='') {
            $imprtqr = mysqli_query($con, "INSERT INTO `fin_statement_details` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`, `dscrptn`, `reference`) VALUES ('$preview_id','$trans_dt','$prnum', '$accnum', '$trns_typ', '$trns_amt', '$payeenm', '$desc', '$refer')");
          }
          if ($imprtqr) {
            $msg = "<strong>"."File Uploaded Successfully"."</strong>";
          }else{
            $msg = "<strong>"."Something Went Wrong Please Try again"."</strong>";
          }
        }
      }
      
      unlink ("excel_upload/".$file);
  }
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Import Bank Statement : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      // Form Validation
      $(document).ready(function(){
      	
        $("#imprtsbmt").click(function(){
          
          var orgpdfrm = $("#orgpdfrm").val();
          var bnkaccnt = $("#bnkaccnt").val();
          var importdoc = $("#importdoc").val();

          // Checking for Blank Fields

          if (orgpdfrm == '') {
            $("#orgpdfrm").css("border","2px solid #ec1313");
            alert("Select The Organisation Name Under Which The Payment Have Been Done");
            $("#orgpdfrm").focus();
            return false;
          }

          else if(bnkaccnt =='') {
            $('#orgpdfrm').css("border","1px solid #D3D3D3")

            $('#bnkaccnt').css("border","2px solid #ec1313");
            alert("Pick The Bank Account Name");
            $('#bnkaccnt').focus();
            return false;
          }

          else if (importdoc =='') {
            $('#orgpdfrm, #bnkaccnt').css("border","1px solid #D3D3D3");

            $('#importdoc').css("border","2px solid #ec1313");
            alert("Select The Bank Statement You Want To Import");
            $('#importdoc').focus();
            return false;
          }

          else {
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

  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		  <?php require_once('../header.php'); // include Header Portion ?>
		  <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
			  <div class="row">
          <div class="col-lg-10">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Import Bank Statement</h3>
          </div>
          <div class="col-lg-2">
            <span style="float:right;">
              <button onClick='javascript:location.href="mngimprtstmnt.php"' class="btn btn-warning btn-xs page-header" style="font-weight: bold;">Back to List</button>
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
            <ol style="font-weight: bold;">
              <li>Download the <a href="sample_bank_statement.xls" style="text-decoration: underline;">sample excel file</a> first. Delete the demo data & enter the details as per the headings/columns in the file before importing it.</li>
              <li>Transaction Date,Amount Type,Amount are Mandatory Feild. And Amount type Should be Credit or Debit.</li>
              <li>Do not change the extension of the downloaded excel file which means the file should have the extension as '.xls' only.</li>
              <li style="color: #b30707;">Do not enter any kind of strings (like Rs) in the amount fields. The amount field should contains only number/decimals.</li>
              <li>Always mention the transaction type as "Credit" Or "Debit"(Types such as Cr/Dr are not acceptable).</li>
              <li style="color: #b30707;">Do not remove the headings before you import/upload that excel file.</li>
            </ol>
          </div>

    			<form method="post" class="forms-sample" enctype="multipart/form-data">
            <fieldset>
              <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="orgpdfrm">Payment Made From The Organisation</label>
                    <select class="form-control" name="orgpdfrm" id="orgpdfrm">
                      <option value="">--- Select Organisation ---</option>
                      <?php
                        $orgnsnqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorgnsn = mysqli_fetch_object($orgnsnqr)) {
                          echo "<option value='".$fthorgnsn->id."'>".$fthorgnsn->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="bnkaccnt">Select Respected Bank Account</label>
                    <select class="form-control" name="bnkaccnt" id="bnkaccnt">
                      <option value="">--- Select Bank Account ---</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="importdoc">Upload File</label>
                    <input type="file" class="form-control" name="importdoc" id="importdoc">
                  </div>
                </div>
              </div>
              <?php if($empid==20 || $empid==520){ //rohit, umesh ?>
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
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
