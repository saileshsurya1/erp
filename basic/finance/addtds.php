<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['tdssbmt'])) // Add query
  {
    $unique_code = "T".rand(100,999)."D".rand(100,999)."S";
    $vendor_id = mysqli_real_escape_string($con, $_POST['vendor_id']);
    $vstatus = mysqli_real_escape_string($con, $_POST['vstatus']);
    $finyear = mysqli_real_escape_string($con, $_POST['finyear']);
    $created_by = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_tds_vendor` (`unique_code`, `vendor_id`, `vstatus`, `finyear`, `created_by`, `created_on`,`status`) VALUES ('$unique_code', '$vendor_id', '$vstatus', '$finyear', '$created_by', '$created_on', '1')");

    if ($insqry) {

      $num = count($_POST['finmonth']);

      for($i = 0; $i < $num; $i++) {

        $finmonth = mysqli_real_escape_string($con, $_POST['finmonth'][$i]);

        if ($finmonth >= 4) {
          $financialyr = $finyear;
        }
        else {
          $financialyr = $finyear + 1;
        }

        $tds_date = date_format(date_create("$financialyr-$finmonth-01"), "Y-m-d");
        $billvalue = mysqli_real_escape_string($con, $_POST['billvalue'][$i]);
        $tdsrate = mysqli_real_escape_string($con, $_POST['tdsrate'][$i]);
        $tdsamt = mysqli_real_escape_string($con, $_POST['tdsamt'][$i]);
        $interest = mysqli_real_escape_string($con, $_POST['interest'][$i]);

        $ins = mysqli_query($con, "INSERT INTO `fin_tds_details` (`unq_code`, `tds_date`, `billvalue`, `tdsrate`, `tdsamt`, `interest`, `status`) VALUES ('$unique_code', '$tds_date', '$billvalue', '$tdsrate', '$tdsamt', '$interest', '1')");

        if($ins) {
          $msg="TDS Added Successfully";
        }
        else {
          $msg="TDS Can Not Be Added";
        }
      }
    }
  }
?>

<?php 
  if(isset($_POST['uptdssbmt'])) // Update query
  {
    $id = $_GET['id'];

    $vendor_id = mysqli_real_escape_string($con, $_POST['vendor_id']);
    $vstatus = mysqli_real_escape_string($con, $_POST['vstatus']);
    $finyear = mysqli_real_escape_string($con, $_POST['finyear']);

    $up = mysqli_query($con, "UPDATE `fin_tds_vendor` SET `vendor_id`='$vendor_id', `vstatus`='$vstatus', `finyear`='$finyear' WHERE `id`='$id'");

    if ($up) {
      $dlttds = mysqli_query($con , "DELETE FROM `fin_tds_details` WHERE `unq_code`='$_POST[unqcd]'");

      $cnts = count($_POST['finmonth']);

      for ($j=0; $j < $cnts; $j++) {

        $uqcode = $_POST['unqcd'];
        $finmonth = mysqli_real_escape_string($con, $_POST['finmonth'][$j]);

        if ($finmonth >= 4) {
          $financialyr = $finyear;
        }
        else {
          $financialyr = $finyear + 1;
        }

        $tds_date = date_format(date_create("$financialyr-$finmonth-01"), "Y-m-d");
        $billvalue = mysqli_real_escape_string($con, $_POST['billvalue'][$j]);
        $tdsrate = mysqli_real_escape_string($con, $_POST['tdsrate'][$j]);
        $tdsamt = mysqli_real_escape_string($con, $_POST['tdsamt'][$j]);
        $interest = mysqli_real_escape_string($con, $_POST['interest'][$j]);

        $instds = mysqli_query($con, "INSERT INTO `fin_tds_details` (`unq_code`, `tds_date`, `billvalue`, `tdsrate`, `tdsamt`, `interest`, `status`) VALUES ('$uqcode', '$tds_date', '$billvalue', '$tdsrate', '$tdsamt', '$interest', '1')");

        if($instds) { 
          $msg = "Expense Report Updated Successfully.";
        }
      }
    }
  }
?>


<?php
  if(isset($_GET['id'])) // Fetch query
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_tds_vendor` WHERE `id`='$id' AND `status`='1'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update TDS"; } else { echo "Add TDS";} ?> : Suryam Group</title>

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
	
  $("#tdssbmt").click(function(){
    
    var vendor_id = $("#vendor_id").val();
    var vstatus = $("#vstatus").val();
    var finyear = $("#finyear").val();
    var finmonth = $("#finmonth").val();
    var billvalue = $("#billvalue").val();
    var tdsrate = $("#tdsrate").val();
    var interest = $("#interest").val();

    // Checking for Blank Fields.
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(vendor_id ==''){
      $('#vendor_id').css("border","2px solid #ec1313");
      alert("Choose The Vendor Name");
      $('#vendor_id').focus();
      return false;
    }

    else if (vstatus == '') {
      $('#vendor_id').css("border","1px solid #D3D3D3");

      $('#vstatus').css("border","2px solid #ec1313");
      alert("Choose The Status of The Vendor");
      $('#vstatus').focus();
      return false;
    }

    else if (finyear == '') {
      $('#vendor_id, #vstatus').css("border","1px solid #D3D3D3");

      $('#finyear').css("border","2px solid #ec1313");
      alert("Pick The Year of The TDS You Want To Enter");
      $('#finyear').focus();
      return false;
    }

    else if (finmonth == '') {
      $('#vendor_id, #vstatus, #finyear').css("border","1px solid #D3D3D3");

      $('#finmonth').css("border","2px solid #ec1313");
      alert("Pick The Respected Month");
      $('#finmonth').focus();
      return false;
    }

    else if (billvalue == '') {
      $('#vendor_id, #vstatus, #finyear, #finmonth').css("border","1px solid #D3D3D3");

      $('#billvalue').css("border","2px solid #ec1313");
      alert("Mention The Bill Value");
      $('#billvalue').focus();
      return false;
    }

    else if (!billvalue.match(numbers)) {
      $('#billvalue').css("border","2px solid #ec1313");
      alert("Provide The Bill Value In Numbers Or Decimals");
      $('#billvalue').focus();
      return false;
    }

    else if (tdsrate == '') {
      $('#vendor_id, #vstatus, #finyear, #finmonth, #billvalue').css("border","1px solid #D3D3D3");

      $('#tdsrate').css("border","2px solid #ec1313");
      alert("Provide TDS Rate In Percentage");
      $('#tdsrate').focus();
      return false;
    }

    else if (!tdsrate.match(numbers)) {
      $('#tdsrate').css("border","2px solid #ec1313");
      alert("Provide TDS Rate In Numbers Or Decimals");
      $('#tdsrate').focus();
      return false;
    }

    else if (interest == '') {
      $('#vendor_id, #vstatus, #finyear, #finmonth, #billvalue, #tdsrate').css("border","1px solid #D3D3D3");

      $('#interest').css("border","2px solid #ec1313");
      alert("Provide Input IGST Amount");
      $('#interest').focus();
      return false;
    }

    else if (!interest.match(numbers)) {
      $('#interest').css("border","2px solid #ec1313");
      alert("Provide The Amount In Numbers Or Decimals");
      $('#interest').focus();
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
    $("#vendor_id").change(function() { 
      var vndr = $(this).val();
      
      if(vndr != "") {
        $.ajax({
          url:"vendor_pan.php",
          data:{vendor_id:vndr},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            document.getElementById("vpan").value = resp;
          }
        });
      }
    });
  });
</script>

<!-- Append of TDS -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 12; //Maximum input boxes allowed
    var wrapper         = $(".addTDS"); //Fields wrapper
    var add_button      = $("#AddT"); //Add button ID
    
    var x = 1;
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment

        $(wrapper).append('<div class="col-lg-12" id="append" style="margin-top: 10px;"><div class="col-lg-2 col-md-4 col-sm-6"><div class="form-group"> <label for="month">Month</label> <select class="form-control" name="finmonth[]" id="finmonth" required><option value="">--- Select ---</option><option value="04">April</option><option value="05">May</option><option value="06">June</option><option value="07">July</option><option value="08">August</option><option value="09">September</option><option value="10">October</option><option value="11">November</option><option value="12">December</option><option value="01">January</option><option value="02">February</option><option value="03">March</option> </select></div></div><div class="col-lg-2 col-md-4 col-sm-6"><div class="form-group"> <label for="billvalue">Bill Value</label><div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="billvalue[]" id="billvalue" class="form-control" placeholder="9999.99" value="0" autocomplete="off" onkeyup="getValues()"></div></div></div> <div class="col-lg-2 col-md-4 col-sm-6"><div class="form-group"> <label for="tdsrate">TDS Rate</label><div class="input-group"> <input type="text" name="tdsrate[]" id="tdsrate" class="form-control" value="0" placeholder="99.9" autocomplete="off" onkeyup="getValues()"> <span class="input-group-addon"><i class="fa fa-percent"></i></span></div></div></div><div class="col-lg-2 col-md-4 col-sm-6"><div class="form-group"> <label for="tdsamt">TDS Amount</label><div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="tdsamt[]" id="tdsamt" class="form-control" value="0" readonly></div></div></div><div class="col-lg-2 col-md-4 col-sm-6"><div class="form-group"> <label for="interest">Interest Amount</label><div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span> <input type="text" name="interest[]" id="interest" class="form-control" placeholder="9999.99" autocomplete="off" required></div></div></div><button class="btn btn-danger btn-xs" id="remove_tds" style="margin-top: 23px; margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_tds", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove();
    });
  });
</script>
<!-- End of Append of TDS -->


<!-- Calculation -->
<script type="text/javascript">

  function getValues() {

    var billvalue = 0;
    var tdsrate = 0;
    var obj = document.getElementsByTagName("input");

    for(var i=0; i < obj.length; i++) {

      if(obj[i].name == "billvalue[]") {
        var billvalue = obj[i].value;
      }

      if(obj[i].name == "tdsrate[]") {
        var tdsrate = obj[i].value;
      }

      if(obj[i].name == "tdsamt[]") {
        if(billvalue > 0 && tdsrate > 0){
          obj[i].value = ((billvalue * tdsrate)/100).toFixed(2);
        }
        else{
          obj[i].value = 0;
        }
      }
    }
  }  
</script>

<script>
  $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'YYYY',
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
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update TDS"; } else { echo "Add TDS" ;} ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			   
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngtds.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample" style="margin-left: 5px;">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Vendor Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="vendor_id">Vendor Name</label>
                    <select class="form-control" name="vendor_id" id="vendor_id">
                      <?php
                        if (isset($_GET['id'])) {
                          $vndrid = $row->vendor_id;
                          $vndr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid' AND `status`='1'");
                          $vname = mysqli_fetch_object($vndr);

                          echo "<option value='".$vname->id."'>".$vname->vendor_name."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $vndrqry = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` ASC");
                        while ($fthvndr = mysqli_fetch_object($vndrqry)) {
                          echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="form-group">
                    <label for="vpan">PAN</label>
                    <input type="text" class="form-control" name="vpan" id="vpan" value="<?php if (isset($_GET['id'])) { echo $vname->vendor_pan; } ?>" placeholder="PAN of The Vendor" readonly>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="form-group">
                    <label for="vstatus">Status</label>
                    <select class="form-control" name="vstatus" id="vstatus">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->vstatus."'>".$row->vstatus."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Company">Company</option>
                      <option value="Indivisual">Indivisual</option>
                    </select>
                  </div>
                </div>
              </div>
            </fieldset>

            <fieldset>
              <legend><h5><b style="color: #752c2c;">TDS Details:</b></h5></legend>
              <div class="row">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="finyear">Financial Year (Ex: 2019 = April 2019 - March 2020)</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="finyear" id="finyear" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->finyear; } ?>" placeholder="yyyy" autocomplete="off" <?php if (isset($_GET['id'])) { echo "readonly"; } ?>>
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px; margin: auto;">
                <div class="addTDS" style="margin-top: 10px;">
                  <div class="col-lg-12">
                    <?php if (!isset($_GET['id'])) { ?>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="finmonth">Month</label>
                        <select class="form-control" name="finmonth[]" id="finmonth">
                          <option value="">--- Select ---</option>
                          <option value="04">April</option>
                          <option value="05">May</option>
                          <option value="06">June</option>
                          <option value="07">July</option>
                          <option value="08">August</option>
                          <option value="09">September</option>
                          <option value="10">October</option>
                          <option value="11">November</option>
                          <option value="12">December</option>
                          <option value="01">January</option>
                          <option value="02">February</option>
                          <option value="03">March</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="billvalue">Bill Value</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="billvalue[]" id="billvalue" class="form-control" placeholder="9999.99" value="0" autocomplete="off" onkeyup="getValues()">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="tdsrate">TDS Rate</label>
                        <div class="input-group"> 
                          <input type="text" name="tdsrate[]" id="tdsrate" class="form-control" value="0" placeholder="99.9" autocomplete="off" onkeyup="getValues()">
                          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="tdsamt">TDS Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="tdsamt[]" id="tdsamt" class="form-control" value="0" readonly>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="interest">Interest Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="interest[]" id="interest" class="form-control" placeholder="9999.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label>Add</label>
                        <div id="AddT">
                          <button class="btn btn-primary btn-xs" id="AddT"><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Edit Section -->
                  <?php 
                    if (isset($_GET['id'])) {
                      $finyr = $row->finyear;
                      $nxtfinyr = $finyr + 1;

                      $tdtlsqry=mysqli_query($con, "SELECT * FROM `fin_tds_details` WHERE `unq_code` = '$row->unique_code' AND `tds_date` BETWEEN '$finyr-04-01' AND '$nxtfinyr-03-31'");
                      
                      $count_tdtls = mysqli_num_rows($tdtlsqry);
                      
                      if($count_tdtls > 0) {
                        $x = 1;
                        while($gtdtls=mysqli_fetch_object($tdtlsqry)) {
                          $tdsdt = explode("-", $gtdtls->tds_date);
                  ?>
                  <div id="append" class="col-lg-12" style="margin-top: 10px;">
                    <input type="hidden" name="unqcd" id="unqcd" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="finmonth">Month</label>
                        <select class="form-control" name="finmonth[]" id="finmonth">
                          <?php
                            switch ($tdsdt[1]) {
                              case 01:
                                $tmnth = "January";
                                break;

                              case 02:
                                $tmnth = "February";
                                break;

                              case 03:
                                $tmnth = "March";
                                break;

                              case 04:
                                $tmnth = "April";
                                break;

                              case 05:
                                $tmnth = "May";
                                break;

                              case 06:
                                $tmnth = "June";
                                break;

                              case 07:
                                $tmnth = "July";
                                break;

                              case 08:
                                $tmnth = "August";
                                break;

                              case 09:
                                $tmnth = "September";
                                break;

                              case 10:
                                $tmnth = "October";
                                break;

                              case 11:
                                $tmnth = "November";
                                break;

                              case 12:
                                $tmnth = "December";
                                break;
                              
                              default:
                                $tmnth = "NA";
                            }
                            echo "<option value='".$tdsdt[1]."'>".$tmnth."</option>";
                          ?>
                          <option value="">--- Select ---</option>
                          <option value="04">April</option>
                          <option value="05">May</option>
                          <option value="06">June</option>
                          <option value="07">July</option>
                          <option value="08">August</option>
                          <option value="09">September</option>
                          <option value="10">October</option>
                          <option value="11">November</option>
                          <option value="12">December</option>
                          <option value="01">January</option>
                          <option value="02">February</option>
                          <option value="03">March</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="billvalue">Bill Value</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="billvalue[]" id="billvalue" class="form-control" placeholder="9999.99" value="<?php echo $gtdtls->billvalue; ?>" autocomplete="off" onkeyup="getValues()">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="tdsrate">TDS Rate</label>
                        <div class="input-group"> 
                          <input type="text" name="tdsrate[]" id="tdsrate" class="form-control" value="<?php echo $gtdtls->tdsrate; ?>" placeholder="12.5" autocomplete="off" onkeyup="getValues()">
                          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="tdsamt">TDS Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="tdsamt[]" id="tdsamt" class="form-control" value="<?php echo $gtdtls->tdsamt; ?>" readonly>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                      <div class="form-group">
                        <label for="interest">Interest Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="interest[]" id="interest" class="form-control" placeholder="9999.99" value="<?php echo $gtdtls->interest; ?>" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <button class="btn btn-danger btn-xs" id="remove_tds" style="margin-top: 23px; margin-left: 15px;">X</button>
                  </div>
                  <?php $x++; } } } ?>
                </div>
              </div>
            
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uptdssbmt"; } else { echo "tdssbmt" ;} ?>" id="tdssbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 20px; float: right;">
      				    </div>
                </div>
				      </div>
				    </fieldset>
					</form>
				<!-- <p style="padding-top:20px;">&nbsp;</p> -->
							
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
