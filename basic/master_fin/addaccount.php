<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['accntsbmt'])) // Add query
{
  $accntyp = mysqli_real_escape_string($con, $_POST['accntyp']);
  $unique_code = "A".rand(10,99)."C".rand(10,99)."T".rand(10,99);
  $empid = $_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');

  $query="INSERT INTO `fin_account` (`unique_code`, `accntyp`, `created_by`, `created_on`, `status`) VALUES ('$unique_code', '$accntyp', '$empid', '$created_on', '1')";

  $sql = mysqli_query($con , $query);

  if($sql) {
    $num = count($_POST['accntnm']);

    for($i = 0; $i < $num; $i++) {

      if($_POST['accntnm'][0]!="") {

        $accntnm =  mysqli_real_escape_string($con, $_POST['accntnm'][$i]);

        $insqry = mysqli_query($con, "INSERT INTO `fin_account_name` (`unq_code`, `accntnm`, `status`) VALUES ('$unique_code', '$accntnm', '1')");

        if ($insqry) {
          $msg = "Account Details Added Successfully";
        }
      }
    }
  }
}
?>

<?php 
  if(isset($_POST['upaccntsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $accntyp = mysqli_real_escape_string($con, $_POST['accntyp']);

    $up="UPDATE `fin_account` SET `accntyp`='$accntyp' WHERE `id`=".$id;

    $upsql = mysqli_query($con, $up);
    if($upsql) {

      $dltnms = mysqli_query($con , "DELETE FROM `fin_account_name` WHERE `unq_code`='$_POST[unique_code]'");
        
      $cntnms = count($_POST['accntnm']);

      for($i = 0; $i < $cntnms;  $i++) {

        if($_POST['accntnm'][0]!="") {

          $unqcd = $_POST['unique_code'];
          $accntnm = mysqli_real_escape_string($con, $_POST['accntnm'][$i]);
      
          $inspt = mysqli_query($con, "INSERT INTO `fin_account_name` (`unq_code`, `accntnm`, `status`) VALUES ('$unqcd','$accntnm', '1')");

          if ($inspt) {
            $msg = "Account Details Updated Successfully";
          }
        }
      }
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_account` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Account"; } else { echo "Add Account" ;} ?> : Suryam Group</title>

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
    	
        $("#accntsbmt").click(function(){
        	
          var accntyp = $("#accntyp").val();

          // Checking for Blank Fields.
          if(accntyp ==''){
            $('#accntyp').css("border","2px solid #ec1313");
            alert("Enter The Account Type");
            $('#accntyp').focus();
            return false;
          }
          else {
          	return true;
          }
        });
      });
    </script>

    <!-- Append of Account Name -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addAccountName"); //Fields wrapper
        var add_button      = $("#AddAN"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append"><div class="col-lg-10"><div class="form-group"><input type="text" name="accntnm[]" id="accntnm" class="form-control" placeholder="Mention Account Name" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_an" style="margin-left: 15px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_an", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Account Name -->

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
              <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Account"; } else { echo "Add Account";} ?></h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->  
				  <span style="float:right;">
					 <button onClick='javascript:location.href="mngaccount.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
    				<fieldset>
              <legend><h5><b>&nbsp;</b></h5></legend>
				      <div class="col-lg-12">
                <div class="col-lg-6">				
				          <div class="form-group">
                    <label for="accntyp">Account Type</label>
                    <input type="text" class="form-control" name="accntyp" id="accntyp" value="<?php if(isset($_GET['id'])) { echo $row->accntyp; } ?>" placeholder="Add Account Type" autocomplete='off'>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="addAccountName" style="margin-top: 10px; margin-bottom: 10px;">
                    <div class="row">
                      <div class="col-lg-10">
                        <div class="form-group">
                          <label for="accntnm">Account Name</label>
                        <?php if(!isset($_GET['id'])) { ?>
                          <input type="text" name="accntnm[]" id="accntnm" class="form-control" autocomplete="off" placeholder="Mention Account Name" required>
                        <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddAN">
                            <button class="btn btn-primary" id="AddAN"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                      if (isset($_GET['id'])) {
                        $nmqry=mysqli_query($con, "SELECT x.*,y.* FROM `fin_account` x, `fin_account_name` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                        
                        $count_nms = mysqli_num_rows($nmqry);
                        
                        if($count_nms > 0) {
                          $x = 1;
                          while($gtnms = mysqli_fetch_object($nmqry)) {
                    ?>
                    <div id="append" class="row">
                      <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                      <div class="col-lg-10 ">
                        <div class="form-group">
                          <input type="text" class="form-control" name="accntnm[]" id="accntnm" value="<?php echo $gtnms->accntnm; ?>">
                        </div>
                      </div>
                      <button class="btn btn-danger" id="remove_an" style="margin-left: 15px;"><strong>X</strong></button>
                    </div>
                    <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-12">	
                  <div class="form-group">
						        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upaccntsbmt"; } else { echo "accntsbmt" ;} ?>" id="accntsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float: right; margin-top: 24px;">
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
