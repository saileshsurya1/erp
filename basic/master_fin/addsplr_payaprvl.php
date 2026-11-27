<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['payaprvlsbmt'])) // Add query
  { 
   // print_r($_POST);exit();
    $minamt = mysqli_real_escape_string($con, $_POST['minamt']);
    $maxamt = mysqli_real_escape_string($con, $_POST['maxamt']);

    $total_stage = count($_POST['stgnm']);

    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_payaprv_amount_supplier` (`minamt`, `maxamt`, `total_stage`, `created_by`, `created_on`, `status`) VALUES ('$minamt', '$maxamt', '$total_stage', '$created_by', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    $amtid = mysqli_insert_id($con); // Getting the id of last inserted record

    if($sql) {

      for ($i=0; $i < $total_stage; $i++) { 
        $stgid = mysqli_real_escape_string($con, $_POST['stgnm'][$i]);

        $stcntemp = $i+1;
        $apprvemp = 'aprvlemp'.$stcntemp;
        $cntemp = count($_POST[$apprvemp]); // Total employee counts per stage

        for ($j=0; $j < $cntemp; $j++) { 
          $empnm = mysqli_real_escape_string($con, $_POST[$apprvemp][$j]);
          $insemp = mysqli_query($con, "INSERT INTO `fin_payaprv_emp_supplier` (`amtid`, `stage`, `stageid`, `empnm`) VALUES ('$amtid', '$stcntemp', '$stgid', '$empnm')");
        }
      }

      $msg="Supplier Payment Approval Stages and Details Added Successfully";
    }
  }
?>

<?php 
  if(isset($_POST['uppayaprvlsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $minamt = mysqli_real_escape_string($con, $_POST['minamt']);
    $maxamt = mysqli_real_escape_string($con, $_POST['maxamt']);

    $ttl_stg = count($_POST['stgnm']);

    $up="UPDATE `fin_payaprv_amount_supplier` SET `minamt`='$minamt', `maxamt`='$maxamt', `total_stage`='$ttl_stg' WHERE `id`='$id'";

    $upsql = mysqli_query($con, $up);

    if($upsql) { 
      $dltqr = mysqli_query($con, "DELETE FROM `fin_payaprv_emp_supplier` WHERE `amtid`='$id'");

      for ($t=0; $t < $ttl_stg; $t++) { 
        $stgid = mysqli_real_escape_string($con, $_POST['stgnm'][$t]);

        $inc = $t+1;
        $aprvemp = 'aprvlemp'.$inc;
        $ttlemp = count($_POST[$aprvemp]);

        for ($q=0; $q < $ttlemp; $q++) { 
          $empnm = mysqli_real_escape_string($con, $_POST[$aprvemp][$q]);
          $inqr = mysqli_query($con, "INSERT INTO `fin_payaprv_emp_supplier` (`amtid`, `stage`, `stageid`, `empnm`) VALUES ('$id', '$inc', '$stgid', '$empnm')");
        }
      }

      // Updation of the Minimum Amount of The Next Record
      $nxtminamt = $maxamt + 0.01;

      $rcdexstqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `id`>'$id' ORDER BY `id` LIMIT 1");
      if (mysqli_num_rows($rcdexstqr) > 0) {
        $updminamt = mysqli_query($con, "UPDATE `fin_payaprv_amount_supplier` SET `minamt`='$nxtminamt' WHERE `id`>'$id' ORDER BY `id` LIMIT 1");
      }

      $msg="Supplier Payment Approval Stages and Details Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_payaprv_amount_supplier` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Supplier Payment Approval Details"; } else { echo "Add Supplier Payment Approval Details"; } ?> : Suryam Group</title>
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
        <script src="../js/bootstrap.min.js"></script>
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
              
              $("#payaprvlsbmt").click(function(){
                
                var minamt = $("#minamt").val();
                var maxamt = $("#maxamt").val();
                var stgnm = $("#stgnm").val();
                var aprvlemp = $("#aprvlemp").val();
            
                // Checking for Blank Fields.
                var numbers = /^[0-9]+\.?[0-9]*$/;
            
                // if(minamt ==''){
                //   $('#minamt').css("border","2px solid #ec1313");
                //   alert("Provide The Maximum Amount of The Previous Amount Range First");
                //   $('#minamt').focus();
                //   return false;
                // }
            
                if (maxamt == '' || !maxamt.match(numbers)) {
                  // $('#minamt').css("border","1px solid #D3D3D3");
            
                  $('#maxamt').css("border","2px solid #ec1313");
                  alert("Provide The Maximum Amount in Proper Format");
                  $('#maxamt').focus();
                  return false;
                }
            
                else if (parseFloat(maxamt) <= parseFloat(minamt)) {
                  // $('#minamt').css("border","1px solid #D3D3D3");
            
                  $('#maxamt').css("border","2px solid #ec1313");
                  alert("Maximum Amount should be greater than Minimum Amount");
                  $('#maxamt').focus();
                  return false;
                }
            
                else if (stgnm == '') {
                  $('#maxamt').css("border","1px solid #D3D3D3");
            
                  $('#stgnm').css("border","2px solid #ec1313");
                  alert("Select The Appropriate Stage Name");
                  $('#stgnm').focus();
                  return false;
                }
            
                else if (aprvlemp == '') {
                  $('#maxamt, #stgnm').css("border","1px solid #D3D3D3");
            
                  $('#aprvlemp').css("border","2px solid #ec1313");
                  alert("Pick Employee Who Can Approve This Amount");
                  $('#aprvlemp').focus();
                  return false;
                }
            
                else {
                  return true;
                }
              });
            });
        </script>
        <!-- Append of Employee List -->
        <script type="text/javascript">
            $(document).ready(function() {
              var max_fields = 5; //Maximum input boxes allowed
              var wrapper = $("#newEmp"); //Fields wrapper
              var add_button = $("#addEmp"); //Add button ID
              
              var x = 1; //initlal text box count
              $(add_button).click(function(e){ //on add input button click
                if(x < max_fields){ //max input box allowed
                  x++; //text box increment
                  
                  $(wrapper).append('<div class="row" id="append"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="aprvlemp1[]" id="aprvlemp" required><option vaue="">--- Select Employee ---</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_list" style="margin-left: 15px;"><strong>X</strong></button></div>');
                }
              });
            
              $(wrapper).on("click","#rmv_list", function(e){ //user click on remove text
                $(this).parent('#append').remove(); x--;
              });
            });
        </script>
        <!-- End of Append of Employee List -->
        <?php if (!isset($_GET['id'])) { ?>
        <!-- Append of Approval Stage -->
        <script type="text/javascript">
            $(document).ready(function() {
              var max_stages      = 10;
              var wrapper         = $("#newStage");
              var add_button      = $("#addStg");
            
              var x = 1;
              var a = 80;
            
              $(add_button).click(function(e){ 
                if(x < max_stages){ 
                  x++;
            
                  $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;"><div class="row" style="margin-top: 10px;"><div class="col-lg-4"><div class="form-group"> <label for="stgnm">Select Stage</label> <select class="form-control" name="stgnm[]" id="stgnm" required><option value="">--- Select ---</option> <?php $stgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage_supplier` WHERE `status`='1'"); while ($gtstg = mysqli_fetch_object($stgqr)) { echo '<option value="'.$gtstg->id.'">'.$gtstg->stagenm.'</option>'; } ?> </select></div></div><div class="col-lg-8"><div id="newEmp'+a+'"><div class="row"><div class="col-lg-9"><div class="form-group"> <label for="aprvlemp">Approval Employee</label> <select class="form-control" name="aprvlemp'+x+'[]" id="aprvlemp" required><option value="">--- Select Employee ---</option> <?php $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while ($getemp = mysqli_fetch_object($empqr)) { echo '<option value="'.$getemp->id.'">'.$getemp->fullname.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label>Add</label><div> <button type="button" class="btn btn-primary btn-xs" id="addEmp'+a+'"><strong>+</strong></button></div></div></div></div></div></div></div></div><button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button></div>');
            
                      /* Append of Employees */
                      var max_fields = 5;
                      var wrap = $("#newEmp"+a);
                      var add_btn = $("#addEmp"+a);
            
                      var y = 1;
            
                      $(add_btn).click(function(e){ //on add input button click
                        if(y < max_fields){ //max input box allowed
                          y++; //text box increment
            
                          $(wrap).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="aprvlemp'+x+'[]" id="aprvlemp" required><option value="">--- Select Employee ---</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
                        }
                      });
            
                      $(wrap).on("click","#rmv_emp", function(e){
                        $(this).parent('#append3').remove(); 
                        y--;
                      });
                      /* End of Append of Employees */
            
                  a++;
                }
              });
            
            
              $(wrapper).on("click","#rmv_stg", function(e){ //user click on remove text
                $(this).parent('#append2').remove(); 
                x--;
              });
            });
        </script>
        <!-- End of Append of Approval Stage -->
        <?php 
            } else { 
            
              $amntid = $_GET['id'];
              $gtstgqr = mysqli_query($con, "SELECT DISTINCT `stage` FROM `fin_payaprv_emp_supplier` WHERE `amtid`='$amntid'");
            
              $cnt_rows = mysqli_num_rows($gtstgqr);
            ?>
        <script>
            $(document).ready(function() {
              var max_stages      = 10;
              var wrapper         = $("#newStage");
              var add_button      = $("#addStg");
            
              var x = <?php echo $cnt_rows; ?>;
              var a = 80;
            
              $(add_button).click(function(e){ 
                if(x < max_stages){ 
                  x++;
            
                  $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;"><div class="row" style="margin-top: 10px;"><div class="col-lg-4"><div class="form-group"> <label for="stgnm">Select Stage</label> <select class="form-control" name="stgnm[]" id="stgnm" required><option value="">--- Select ---</option> <?php $stgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage_supplier` WHERE `status`='1'"); while ($gtstg = mysqli_fetch_object($stgqr)) { echo '<option value="'.$gtstg->id.'">'.$gtstg->stagenm.'</option>'; } ?> </select></div></div><div class="col-lg-8"><div id="newEmp'+a+'"><div class="row"><div class="col-lg-9"><div class="form-group"> <label for="aprvlemp">Approval Employee</label> <select class="form-control" name="aprvlemp'+x+'[]" id="aprvlemp" required><option value="">--- Select Employee ---</option> <?php $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while ($getemp = mysqli_fetch_object($empqr)) { echo '<option value="'.$getemp->id.'">'.$getemp->fullname.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label>Add</label><div> <button type="button" class="btn btn-primary btn-xs" id="addEmp'+a+'" data-id="'+x+'"><strong>+</strong></button></div></div></div></div></div></div></div></div><button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button></div>');
            
                  /* Append of Employees */
                  var max_fields = 5;
                  var wrap = $("#newEmp"+a);
                  var add_btn = $("#addEmp"+a);
            
                  var y = 1;
            
                  $(add_btn).click(function(e){ //on add input button click
                    if(y < max_fields){ //max input box allowed
                      y++; //text box increment
                      var di=$(this).data('id');
            
                      $(wrap).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="aprvlemp'+di+'[]" id="aprvlemp" required><option value="">--- Select Employee ---</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
                    }
                  });
            
                  $(wrap).on("click","#rmv_emp", function(e){
                    $(this).parent('#append3').remove(); 
                    y--;
                  });
                  /* End of Append of Employees */
            
                  a++;
                }
              });
            
            
              $(wrapper).on("click","#rmv_stg", function(e){ //user click on remove text
                $(this).parent('#append2').remove(); 
                x--;
              });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
              /* Append of Employees */
              var a = 60;
              var as = 1;
            
              $('.asd').click(function(e){ //on add input button click
                  var addid=$(this).attr('id');
                  var ds=$(this).data('id');
                  var wrp='#newEmp'+addid.substr(6);
            
                  $(wrp).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="aprvlemp'+ds+'[]" id="aprvlemp" required><option value="">--- Select Employee ---</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button type="button" class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
            
                   as++; //text box increment
              });
              
              var maxstg = <?php echo $cnt_rows; ?>;
              for (var x=1; x<=maxstg; x++) {
               
                var wrap = $("#newEmp"+a);
                $(wrap).on("click","#rmv_emp", function(e){
                  $(this).parent('#append3').remove(); 
                  y--;
                });
                a++;
              }
              /* End of Append of Employees */
            });
        </script>
        <?php } ?>
        <script>
            $(function () {
              $('#datetimepicker1').datetimepicker({
                format:'YYYY-MM-DD',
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Supplier Payment Approval Details"; } else { echo "Add Supplier Payment Approval Details";} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->  
                    <span style="float:right;">
                    <button onClick='javascript:location.href="mngaprvl_splr.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                    </span>
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                        <fieldset>
                            <legend style="margin-left: 15px;">
                                <h5 style="color: #18a0a0;"><strong>Approval Amount</strong></h5>
                            </legend>
                            <div class="row" style="margin-left: 10px;">
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="minamt">Minimum Amount</label><br>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <?php
                                                $amtqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `status`='1' ORDER BY `id` DESC limit 1");
                                                $ttlamtrng = mysqli_num_rows($amtqr);
                                                if ($ttlamtrng == 0) {
                                                  $new_min_amt = 0.00;
                                                }
                                                else {
                                                  $fthamt = mysqli_fetch_object($amtqr);
                                                  $lastmaxamt = $fthamt->maxamt;
                                                  if ($lastmaxamt != '') {
                                                    $new_min_amt = $lastmaxamt + 0.01;
                                                  }
                                                  else {
                                                    $new_min_amt = '';
                                                  }
                                                }
                                                ?>
                                            <input type="text" class="form-control" name="minamt" id="minamt" value="<?php if (isset($_GET['id'])) { echo $row->minamt; } else { echo $new_min_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="maxamt">Maximum Amount</label><br>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="number" step="0.01" class="form-control" name="maxamt" id="maxamt" value="<?php if (isset($_GET['id'])) { echo $row->maxamt; } ?>" placeholder="9999.99" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <legend style="margin-left: 15px;">
                                <h5 style="color: #18a0a0;"><strong>Approval Stages</strong></h5>
                            </legend>
                            <div class="col-lg-12">
                                <div id="newStage">
                                    <div class="col-lg-12">
                                        <?php if (!isset($_GET['id'])) { ?>
                                        <div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                                            <div class="row" style="margin-top: 10px;">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="stgnm">Select Stage</label>
                                                        <select class="form-control" name="stgnm[]" id="stgnm">
                                                            <option value="">--- Select ---</option>
                                                            <?php
                                                                $stgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage_supplier` WHERE `status`='1'");
                                                                while ($gtstg = mysqli_fetch_object($stgqr)) {
                                                                  echo "<option value='".$gtstg->id."'>".$gtstg->stagenm."</option>";
                                                                }
                                                                ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div id="newEmp">
                                                        <div class="row">
                                                            <div class="col-lg-9">
                                                                <div class="form-group">
                                                                    <label for="aprvlemp">Approval Employee</label>
                                                                    <select class="form-control" name="aprvlemp1[]" id="aprvlemp">
                                                                        <option value="">--- Select Employee ---</option>
                                                                        <?php
                                                                            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                                                                            while ($getemp = mysqli_fetch_object($empqr)) {
                                                                              echo "<option value='".$getemp->id."'>".$getemp->fullname."</option>";
                                                                            }
                                                                            ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3">
                                                                <div class="form-group">
                                                                    <label>Add</label>
                                                                    <div>
                                                                        <button type="button" class="btn btn-primary btn-xs" id="addEmp"><strong>+</strong></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                        <div class="col-lg-2" style="padding-left: 40px; padding-top: 15px;">
                                            <div class="form-group">
                                                <label>Add Stage</label>
                                                <div>
                                                    <button type="button" class="btn btn-primary" id="addStg"><strong>+</strong></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Start of Stage & Employee Edit -->
                                    <?php
                                        if (isset($_GET['id'])) {
                                          $amntid = $_GET['id'];
                                          $gtstgqr = mysqli_query($con, "SELECT DISTINCT `stage` FROM `fin_payaprv_emp_supplier` WHERE `amtid`='$amntid' ORDER BY `id` ASC");
                                        
                                          $cnt_rows = mysqli_num_rows($gtstgqr);
                                        
                                          if ($cnt_rows > 0) {
                                            $x = 1;
                                            $z = 60;
                                            while ($fthstg = mysqli_fetch_object($gtstgqr)) {
                                        ?>
                                    <div class="col-lg-12" id="append2">
                                        <div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                                            <div class="row" style="margin-top: 10px;">
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <label for="stgnm">Stage Name</label>
                                                        <select class="form-control" name="stgnm[]" id="stgnm">
                                                            <?php
                                                                if (isset($_GET['id'])) {
                                                                  $stgid = $fthstg->stage;
                                                                  $stgnmqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage_supplier` WHERE `id`='$stgid'");
                                                                  $stgnm = mysqli_fetch_object($stgnmqr);
                                                                  echo "<option value='".$stgnm->id."'>".$stgnm->stagenm."</option>";
                                                                }
                                                                ?>
                                                            <!-- <option value="">--- Select ---</option> -->
                                                            <?php
                                                                // $stgqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_stage_supplier` WHERE `status`='1'");
                                                                // while ($gtstg = mysqli_fetch_object($stgqr)) {
                                                                //   echo "<option value='".$gtstg->id."'>".$gtstg->stagenm."</option>";
                                                                // }
                                                                ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div id="newEmp<?php echo $z; ?>">
                                                        <div class="row">
                                                            <div class="col-lg-9">
                                                                <div class="form-group">
                                                                    <label for="aprvlemp">Approval Employee</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3">
                                                                <div class="form-group">
                                                                    <label>Add</label>
                                                                    <div>
                                                                        <button type="button" class="btn btn-primary btn-xs asd" id="addEmp<?php echo $z; ?>" data-id="<?php echo $x; ?>"><strong>+</strong></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                            if (isset($_GET['id'])) {
                                                              $aid = $_GET['id'];
                                                              $stg = $fthstg->stage;
                                                              $eqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_emp_supplier` WHERE `amtid`='$aid' AND `stage`='$stg'");
                                                              $ttlemp = mysqli_num_rows($eqr);
                                                              if ($ttlemp > 0) {
                                                                while ($emps = mysqli_fetch_object($eqr)) {
                                                            ?>
                                                        <div class="row" id="append3">
                                                            <div class="col-lg-9">
                                                                <div class="form-group">
                                                                    <select class="form-control" name="aprvlemp<?php echo $x; ?>[]" id="aprvlemp">
                                                                        <?php
                                                                            $eid = $emps->empnm;
                                                                            $enmqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$eid'");
                                                                            $getenm = mysqli_fetch_object($enmqr);
                                                                            
                                                                            echo "<option value='".$getenm->id."'>".$getenm->fullname."</option>";
                                                                            ?>
                                                                        <option value="">--- Select Employee ---</option>
                                                                        <?php
                                                                            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                                                                            while ($getemp = mysqli_fetch_object($empqr)) {
                                                                              echo "<option value='".$getemp->id."'>".$getemp->fullname."</option>";
                                                                            }
                                                                            ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <button type="button" class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;">X</button>
                                                        </div>
                                                        <?php } } } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($x > 1) { ?>
                                        <button type="button" class="btn btn-danger" id="rmv_stg" style="margin-top:22px; margin-left: 15px;">X</button>
                                        <?php } ?>
                                    </div>
                                    <?php $z++; $x++; } } } ?>
                                    <!-- End of Edit -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group">
                                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppayaprvlsbmt"; } else { echo "payaprvlsbmt"; } ?>" id="payaprvlsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD"; } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
