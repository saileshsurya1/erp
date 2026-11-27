<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $emp = $_POST['emp'];
    $joindt = date("Y-m-d", strtotime($_POST['joindt']));
    $regndt = date("Y-m-d", strtotime($_POST['regndt']));
    $lastdt = date("Y-m-d", strtotime($_POST['lastdt']));
    $totalamt = $_POST['totalamt'];
    $noticeprd = $_POST['noticeprd'];
    $totalprd = $_POST['totalprd'];
    $dsgntn = $_POST['dsgntn'];
    $docsub = $_POST['docsub'];
    $leaversn = $_POST['leaversn'];
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    
    $insquery = "INSERT INTO `fin_fnf` (`emp`, `joindt`, `regndt`, `lastdt`, `totalamt`, `noticeprd`, `totalprd`, `dsgntn`, `docsub`, `leaversn`, `created_by`, `created_on`, `status`) VALUES ('$emp', '$joindt', '$regndt', '$lastdt', '$totalamt', '$noticeprd', '$totalprd', '$dsgntn', '$docsub', '$leaversn', '$empid','$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      $msg = "<p style='color:#1578a5;'><strong>FnF details have been registered successfully</strong></p>";
    }

    else {
      $msg = "<p style='color:#1578a5;'><strong>Unable register the fnf details</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upusrsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $emp = $_POST['emp'];
    $joindt = date("Y-m-d", strtotime($_POST['joindt']));
    $regndt = date("Y-m-d", strtotime($_POST['regndt']));
    $lastdt = date("Y-m-d", strtotime($_POST['lastdt']));
    $totalamt = $_POST['totalamt'];
    $noticeprd = $_POST['noticeprd'];
    $totalprd = $_POST['totalprd'];
    $dsgntn = $_POST['dsgntn'];
    $docsub = $_POST['docsub'];
    $leaversn = $_POST['leaversn'];

    $upd="UPDATE `fin_fnf` SET `emp`='$emp',`joindt`='$joindt',`regndt`='$regndt', `lastdt`='$lastdt',`totalamt`='$totalamt',`noticeprd`='$noticeprd', `totalprd`='$totalprd', `dsgntn`='$dsgntn', `docsub`='$docsub', `leaversn`='$leaversn' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $upd);
    if($updsql) { 
      $msg="FnF Details Updated Successfully.";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_fnf` WHERE `id`=".$id);
    $row = mysqli_fetch_array($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add FnF : Suryam Group</title>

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
     
        <script src="js/test.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <!-- moment.js CDNs -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!-- moment.js CDNs -->
    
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
  	
    $("#usrsbmt").click(function(){
      
      var emp = $("#emp").val();
      var joindt = $("#joindt").val();
      var regndt = $("#regndt").val();
      var lastdt = $("#lastdt").val();
      var totalamt = $("#totalamt").val();
      // var noticeprd = $("#noticeprd").val();
      var dsgntn = $("#dsgntn").val();
      var docsub = $("#docsub").val();
      var leaversn = $("#leaversn").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( emp ==''){
        $('#emp').css("border","2px solid #ec1313");
        alert("Select the Employee name");
        $('#emp').focus();
        return false;
      }

      else if( joindt ==''){
        $('#emp').css("border","1px solid #D3D3D3");

        $('#joindt').css("border","2px solid #ec1313");
        alert("Provide The Joining Date of The Employee");
        $('#joindt').focus();
        return false;
      }

      else if( regndt ==''){
        $('#bnkname, #joindt').css("border","1px solid #D3D3D3");

        $('#regndt').css("border","2px solid #ec1313");
        alert("Provide The Resignation Date of The Employee");
        $('#regndt').focus();
        return false;
      }

      else if( lastdt ==''){
        $('#emp, #joindt, #regndt').css("border","1px solid #D3D3D3");

        $('#lastdt').css("border","2px solid #ec1313");
        alert("Provide The Last Working Date of The Employee");
        $('#lastdt').focus();
        return false;
      }

      else if( totalamt ==''){
        $('#emp, #joindt, #regndt, #lastdt').css("border","1px solid #D3D3D3");

        $('#totalamt').css("border","2px solid #ec1313");
        alert("Provide Total Amount To Be Paid To The Employee");
        $('#totalamt').focus();
        return false;
      }

      else if( !totalamt.match(numbers)){
        $('#totalamt').css("border","2px solid #ec1313");
        alert("Provide Total Amount In Numbers or Decimals");
        $('#totalamt').focus();
        return false;
      }

      // else if( noticeprd ==''){
      //   $('#emp, #joindt, #regndt, #lastdt, #totalamt').css("border","1px solid #D3D3D3");

      //   $('#noticeprd').css("border","2px solid #ec1313");
      //   alert("Provide The Notice Period of The Employee");
      //   $('#noticeprd').focus();
      //   return false;
      // }

      else if( dsgntn ==''){
        $('#emp, #joindt, #regndt, #lastdt, #totalamt').css("border","1px solid #D3D3D3");

        $('#dsgntn').css("border","2px solid #ec1313");
        alert("Mention The Designation of The Employee");
        $('#dsgntn').focus();
        return false;
      }

      else if( docsub ==''){
        $('#emp, #joindt, #regndt, #lastdt, #totalamt, #dsgntn').css("border","1px solid #D3D3D3");

        $('#docsub').css("border","2px solid #ec1313");
        alert("Select Whether All The Documents Have Been Submitted Or Not");
        $('#docsub').focus();
        return false;
      }

      else if( leaversn ==''){
        $('#emp, #joindt, #regndt, #lastdt, #totalamt, #dsgntn, #docsub').css("border","1px solid #D3D3D3");

        $('#leaversn').css("border","2px solid #ec1313");
        alert("Briefly Explain The Reason of Employee's Resignation");
        $('#leaversn').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>

<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
      format:'DD-MM-YYYY',
    });
  });
</script>

<script type="text/javascript">

  function dfrnc()
  {
  
  var jnDate = document.getElementById('joindt').value;
  var rsgnDate = document.getElementById('regndt').value;
  var lstDate = document.getElementById('lastdt').value;

  let joindt = moment(jnDate, 'DD-MM-YYYY');
  let regndt = moment(rsgnDate, 'DD-MM-YYYY');
  let lastdt = moment(lstDate, 'DD-MM-YYYY');

  let ntcPeriod = moment.duration(lastdt.diff(regndt));
  let duration = moment.duration(lastdt.diff(joindt));

  let ntctime = ntcPeriod.format("d");
  let durtime = duration.format("y [Years] M [Months] d [Days]");

  document.getElementById('noticeprd').value = ntctime;
  document.getElementById('totalprd').value = durtime;

  }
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
                    <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update FnF Details :"; } else { echo "Add FnF Details" ;} ?></h4>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
        					<a href="mngfnf.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
        				</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <!-- START OF BANK DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Employee Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                      <label for="emp">Employee Name</label>
                      <select name="emp" id="emp" class="form-control">
                        <?php
                          if(isset($_GET['id'])) { // Only for Update Purpose

                            $enameqry=mysqli_query($con,"SELECT x.*,y.emp FROM `mstr_emp` x, `fin_fnf` y WHERE x.`id`= y.`emp` AND y.`id`=".$_GET['id']." AND x.`id`!= ".$_SESSION['ERP_SESS_ID']);

                            $getename = mysqli_fetch_object($enameqry);

                            echo '<option value="'. $getename->id . '">' . $getename->fullname .'</option>';
                          }
                        ?>
                        <option value="">-- Select Employee Name --</option>
                        <?php

                          $qry = "SELECT * FROM `mstr_emp` WHERE `id`!= ".$_SESSION['ERP_SESS_ID']." ORDER BY `fullname` ASC";

                          $fqry = mysqli_query($con, $qry);

                          while ($getqry = mysqli_fetch_object($fqry)) {
                            echo '<option value="'. $getqry->id . '">' . $getqry->fullname .'</option>';
                          }
                        ?>
                      </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                      <label for="joindt">Date of Joining</label>
                      <div class='input-group date' id='datetimepicker1'>
                        <input type="text" name="joindt" id="joindt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['joindt'])); } ?>" onblur="return dfrnc();">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div> 
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                      <label for="regndt">Date of Resignation</label>
                      <div class='input-group date' id='datetimepicker2'>
                        <input type="text" name="regndt" id="regndt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['regndt'])); } ?>" onblur="return dfrnc();">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div> 
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                      <label for="lastdt">Last Date of Working</label>
                      <div class='input-group date' id='datetimepicker3'>
                        <input type="text" name="lastdt" id="lastdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row['lastdt'])); } ?>" onblur="return dfrnc();">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div> 
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF BANK DETAILS -->

            <!-- START OF OFFICIAL DETAILS -->
    				<fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Official Details:</b></h5></legend>
    				  <div class="col-lg-12">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="totalamt">Total Amount For Payment</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="totalamt" id="totalamt" class="form-control" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row['totalamt']; } ?>">
                      </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="noticeprd">Notice Period</label>
                      <div class="input-group">
                        <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['noticeprd']; } ?>" readonly>
                        <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                      </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="totalprd">Total Working Period</label>
                      <input type="text" name="totalprd" id="totalprd" class="form-control" value="<?php if(isset($_GET['id'])) { echo $row['totalprd']; } ?>" readonly>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="dsgntn">Designation</label>
                      <input type="text" name="dsgntn" id="dsgntn" class="form-control" placeholder="Job Position" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row['dsgntn']; } ?>">
                  </div>
                </div>
                <div class="col-lg-3 col-md-4">
                  <div class="form-group">
                      <label for="docsub">Document Submitted?</label>
                      <select name="docsub" id="docsub" class="form-control">
                        <?php
                          if(isset($_GET['id'])) { // Only for Update Purpose

                            $yesnoqry=mysqli_query($con,"SELECT * FROM `fin_fnf` WHERE `status`='1' AND `id`=".$_GET['id']);
                            $getyesno = mysqli_fetch_object($yesnoqry);

                            echo '<option value="'. $getyesno->docsub . '">' . $getyesno->docsub .'</option>';
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-5 col-md-8">
                  <div class="form-group">
                    <label for="leaversn">Reason of Leave</label>
                    <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['leaversn']; } ?></textarea>
                  </div>
                </div>
              </div>              
    				</fieldset>
            <!-- END OF OFFICIAL DETAILS -->

            <div class="col-lg-12">
    				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
    				</div>                   
                    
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
