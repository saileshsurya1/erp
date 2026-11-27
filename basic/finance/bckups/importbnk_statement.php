<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['imprtsbmt'])) // Add query
  { 

    if ($_FILES['importdoc']['size'] > 0) {

      $file = $_FILES['importdoc']['tmp_name'];
      $handle = fopen($file,"r");

      //loop through the csv file and insert into database
      do {
        if (isset($data[0])) {

          // $transac_code = "TXN".rand(100,999)."CA".rand(100,999);
          $orgpdfrm = mysqli_real_escape_string($con, $_POST['orgpdfrm']);
          $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']);

          // Get The Running Amount
          $gtrunamt = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `id`='$bnkaccnt' AND `status`='1'");
          $fthrunamt = mysqli_fetch_object($gtrunamt);
          $runamt = $fthrunamt->update_amt;

          $transac_dt = date("Y-m-d", strtotime($data[0]));
          $pr_num = mysqli_real_escape_string($con, $data[1]);
          $account_num = mysqli_real_escape_string($con, $data[2]);

          $transactyp = mysqli_real_escape_string($con, $data[3]);
          $tramt = mysqli_real_escape_string($con, $data[4]);
          $transac_amt = str_replace(",", "", $tramt);

          if ($transactyp == "Credit") { 
            $running_amt = $runamt + $transac_amt;
            $transac_type = "Money In";
          }

          else if ($transactyp == "Debit") { 
            $running_amt = $runamt - $transac_amt;
            $transac_type = "Money Out";
          }

          $payee_name = mysqli_real_escape_string($con, $data[5]);
          $dscrptn = mysqli_real_escape_string($con, $data[6]);
          $reference = mysqli_real_escape_string($con, $data[7]);
          $unique_code = "P".rand(100,999)."A".rand(100,999)."Y";
          $empid = $_SESSION['ERP_SESS_ID'];
          $created_on = date('Y-m-d H:i:s');

          if (is_numeric($transac_amt)) {

            $imprtqr = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`unique_code`, `orgnstn_id`, `bnkaccid`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `running_amt`, `payee_name`, `dscrptn`, `reference`, `created_by`, `created_on`, `status`) VALUES ('$unique_code', '$orgpdfrm', '$bnkaccnt', '$transac_dt', '$pr_num', '$account_num', '$transactyp', '$transac_amt', '$running_amt', '$payee_name', '$dscrptn', '$reference', '$empid', '$created_on', '1')");

            if ($imprtqr) {
              // Final Amount Update Against The Respected Bank Account/ID
              $updrunamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$running_amt' WHERE `id`='$bnkaccnt'");

              // Transaction Record Insertion
              // $imprtransacqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code', '$bnkaccnt', '$transac_type', 'Manually Added', '$transac_dt', '$transac_amt', '$running_amt', '$empid', '$created_on', '$status')");
            }

            if ($imprtqr) {
              $msg = "<strong>"."File Uploaded Successfully"."</strong>";
            }
          }

          // else {
          //   break;
          // }
        }
      
      } while ($data = fgetcsv($handle));
    }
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
            $("#bnkaccnt").html('');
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
              <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning btn-xs page-header" style="font-weight: bold;">Back</button>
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
              <li>Import/Upload CSV file only (File having .csv extension).</li>
              <li>Put the transaction date in "YYYY-MM-DD" format only.</li>
              <li style="color: red;">Do not enter any kind of strings (like Rs) in the Amount fields.</li>
              <li>Always mention the transaction type as "Credit" Or "Debit"(Types such as credit/debit/CREDIT/DEBIT etc are not acceptable).</li>
              <li style="color: red;">Remove the <span style="font-size: 14px;">headings</span> before you import/upload the file.</li>
              <li>Download a <a href="sample_bank_statement.csv" style="text-decoration: underline;">sample file</a> and compare it to your import file to ensure you have the file perfect for the import.</li>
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
                      <?php
                        // $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `status`='1'");
                        // while ($fthacc = mysqli_fetch_object($accqr)) {
                        //   echo "<option value='".$fthacc->id."'>".$fthacc->accnm."</option>";
                        // }
                      ?>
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
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <input type="submit" name="imprtsbmt" id="imprtsbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; margin-right: 20px; float: right;">
                  </div>
                </div>
              </div>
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
