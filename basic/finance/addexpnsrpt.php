<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['expnsbmt'])) // Add query
  {   
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $year = mysqli_real_escape_string($con, $_POST['year']);
    $unique_code = "EX".rand(100,999)."PEN".rand(100,999)."SE";

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_monthly_expense_report` (`unique_code`, `month`, `year`, `created_on`,`status`) VALUES ('$unique_code', '$month', '$year', '$created_on', '1')");

    if ($insqry) {

      $num = count($_POST['expnsnm']);

      for($i = 0; $i < $num; $i++) {

        $expnsnm = mysqli_real_escape_string($con, $_POST['expnsnm'][$i]);
        $expamt = mysqli_real_escape_string($con, $_POST['expamt'][$i]);

        $ins = mysqli_query($con, "INSERT INTO `fin_monthly_expenses` (`unq_code`, `expnsnm`, `expamt`, `status`) VALUES ('$unique_code', '$expnsnm', '$expamt', '1')");

        if($ins) {
          $msg="Expense Report Added Successfully";
        }

        else {
          $msg="Expense Report Can Not Be Added";
        }
      }
    }
  }
?>

<?php 
  if(isset($_POST['upexpnsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $year = mysqli_real_escape_string($con, $_POST['year']);

    $up = mysqli_query($con, "UPDATE `fin_monthly_expense_report` SET `month`='$month', `year`='$year' WHERE `id`='$id'");

    if ($up) {
      $dltexp = mysqli_query($con , "DELETE FROM `fin_monthly_expenses` WHERE `unq_code`='$_POST[unqcd]'");

      $cnt_exps = count($_POST['expnsnm']);

      for ($i=0; $i < $cnt_exps; $i++) {

        $uqcode = $_POST['unqcd'];
        $expnsnm = mysqli_real_escape_string($con, $_POST['expnsnm'][$i]);
        $expamt = mysqli_real_escape_string($con, $_POST['expamt'][$i]);

        $insexp = mysqli_query($con, "INSERT INTO `fin_monthly_expenses` (`unq_code`, `expnsnm`, `expamt`, `status`) VALUES ('$uqcode', '$expnsnm', '$expamt', '1')");

        if($insexp) { $msg = "Expense Report Updated Successfully."; }
      }
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_monthly_expense_report` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Monthly Expenses"; } else { echo "Add Monthly Expenses" ;} ?> : Suryam Group</title>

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
	
  $("#expnsbmt").click(function(){
    	
    var month = $("#month").val();
    var year = $("#year").val();
    var expnsnm = $("#expnsnm").val();
    var expamt = $("#expamt").val();

    // Checking for Blank Fields.

    if(month ==''){
      $('#month').css("border","2px solid #ec1313");
      alert("Select The Month of Expense");
      $('#month').focus();
      return false;
    }

    else if (year == '') {
      $('#month').css("border","1px solid #D3D3D3");

      $('#year').css("border","2px solid #ec1313");
      alert("Pick The Year of Expense");
      $('#year').focus();
      return false;
    }

    else if (expnsnm == '') {
      $('#month, #year').css("border","1px solid #D3D3D3");

      $('#expnsnm').css("border","2px solid #ec1313");
      alert("Select The Expense Name");
      $('#expnsnm').focus();
      return false;
    }

    else if (expamt == '') {
      $('#month, #year, #expnsnm').css("border","1px solid #D3D3D3");

      $('#expamt').css("border","2px solid #ec1313");
      alert("Provide The Expense Amount");
      $('#expamt').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>

<!-- Append of Expenses & Amounts -->
<script type="text/javascript">
  $(document).ready(function() {
    var wrapper         = $(".expnsAmt"); //Fields wrapper
    var add_button      = $("#AddE"); //Add button ID
   
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
    
      $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4"><label for="expnsnm">Expense Name</label><div class="form-group"><select name="expnsnm[]" id="expnsnm" class="form-control" required><option value="">--- Select --- </option><?php $qry = "SELECT * FROM `fin_expense` WHERE `status`='1'"; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->expense .'</option>'; }?></select></div> </div><div class="col-lg-4"><label for="expamt">Amount </label><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="expamt[]" id="expamt" class="form-control" placeholder="9999.99" autocomplete="off" required></div></div></div><button class="btn btn-danger" id="remove_expns" style="margin-left: 15px; margin-top: 22px;">X</button></div>');
    });

    $(wrapper).on("click","#remove_expns", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Expenses & Amounts -->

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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Monthly Expenses"; } else { echo "Add Monthly Expenses" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngexpnsrpt.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-4" style="margin-left: 15px;">
                  <div class="form-group">
                    <label for="month">Month</label>
                    <select class="form-control" name="month" id="month">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->month."'>".$row->month."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="April">April</option>
                      <option value="May">May</option>
                      <option value="June">June</option>
                      <option value="July">July</option>
                      <option value="August">August</option>
                      <option value="September">September</option>
                      <option value="October">October</option>
                      <option value="November">November</option>
                      <option value="December">December</option>
                      <option value="January">January</option>
                      <option value="February">February</option>
                      <option value="March">March</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="year">Year</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="year" id="year" class="form-control" minlength="4" maxlength="4" placeholder="yyyy" value="<?php if (isset($_GET['id'])) { echo $row->year; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="expnsAmt">
                  <div class="col-lg-12">
                    <?php if (!isset($_GET['id'])) { ?>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="expnsnm">Expense Name</label>
                        <select class="form-control" name="expnsnm[]" id="expnsnm">
                          <option value="">--- Select ---</option>
                          <?php
                            $gtexpns = mysqli_query($con, "SELECT * FROM `fin_expense` WHERE `status`='1'");
                            while ($fthexpns = mysqli_fetch_object($gtexpns)) {
                              echo "<option value='".$fthexpns->id."'>".$fthexpns->expense."</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="expamt">Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="expamt[]" id="expamt" class="form-control" placeholder="9999.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Add</label>
                        <div id="AddE">
                          <button class="btn btn-primary" id="AddE"><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Division for add Payment Terms in EDIT -->
                  <?php 
                    if (isset($_GET['id'])) {
                      $expqry = mysqli_query($con, "SELECT x.*, y.expense FROM `fin_monthly_expenses` x, `fin_expense` y WHERE x.`unq_code`='$row->unique_code' AND x.`expnsnm`=y.`id` AND x.`status`='1'");
                      
                      $count_exps = mysqli_num_rows($expqry);
                      
                      if($count_exps > 0) {
                      $x = 1;
                      while ($ftchexp = mysqli_fetch_object($expqry)) {
                  ?>
                  <div id="append" class="col-lg-12">
                    <input type="hidden" name="unqcd" id="unqcd" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="expnsnm">Expense Name</label>
                        <select class="form-control" name="expnsnm[]" id="expnsnm">
                          <?php
                            echo "<option value='".$ftchexp->expnsnm."'>".$ftchexp->expense."</option>";
                          ?>
                          <option value="">--- Select ---</option>
                          <?php
                            $gtexpns = mysqli_query($con, "SELECT * FROM `fin_expense` WHERE `status`='1'");
                            while ($fthexpns = mysqli_fetch_object($gtexpns)) {
                              echo "<option value='".$fthexpns->id."'>".$fthexpns->expense."</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="expamt">Amount</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="expamt[]" id="expamt" class="form-control" placeholder="9999.99" value="<?php echo $ftchexp->expamt; ?>" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <?php if ($x > 1) { ?>
                    <button class="btn btn-danger" id="remove_expns" style="margin-top:22px; margin-left: 15px;">X</button>
                    <?php } ?>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                </div>    
              </div>
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upexpnsbmt"; } else { echo "expnsbmt" ;} ?>" id="expnsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
      				    </div>
                </div>
				      </div>
				    </fieldset>
					</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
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
