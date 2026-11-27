<?php require_once('../auth.php'); ?>
<?php require_once('authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
    if(isset($_POST['sbmt'])) // Add query
    {   
        $fldr = mysqli_escape_string($con, $_POST['fldr_id']);
        $created_on = date('Y-m-d H:i:s');

        $fth = mysqli_query($con, "SELECT `fldrname` FROM `tend_lib_folders` WHERE `id`='$fldr'");
        // echo "SELECT `fldrname` FROM `tend_lib_folders` WHERE `id`='$fldr'";
        $fval = mysqli_fetch_object($fth);
        $fldrnm = $fval->fldrname;

        $num = count($_FILES['flname']['name']);

        for($i = 0; $i < $num; $i++) {

            $flnm = pathinfo($_FILES['flname']['name'][$i], PATHINFO_FILENAME);
            $exn = pathinfo($_FILES['flname']['name'][$i], PATHINFO_EXTENSION);
            $docs = $flnm.'-'.time().'.'.$exn;
            $intd = move_uploaded_file($_FILES["flname"]["tmp_name"][$i], 'uploads/'.$fldrnm.'/'.$docs);          

            $instd = mysqli_query($con, "INSERT INTO `tend_lib_files` (`fldr_id`, `flname`, `created_on`, `status`) VALUES ('$fldr', '$docs', '$created_on', '1')");

            if ($instd) {
                $msg = "<p style='font-weight: bold; color: #33D15B;'>File Successfully Inserted Into ".$fldrnm." Folder</p>";
            }
            else {
                $msg = "<p style='font-weight: bold; color: #ab0000;'>File Can't be Inserted</p>";
            }
        }
    }
?>

<?php
    if(isset($_POST['updsbmt'])) // Update query
    {   
        $id = $_GET['id'];
        $fldr_id = $_GET['fdr'];
        $created_on = date('Y-m-d H:i:s');

        $fth = mysqli_query($con, "SELECT `fldrname` FROM `tend_lib_folders` WHERE `id`='$fldr_id'");
        $fval = mysqli_fetch_object($fth);
        $fldrnm = $fval->fldrname;
        

        // First Delete all the records from the database before any action
        $delqry = mysqli_query($con , "DELETE FROM `tend_lib_files` WHERE `fldr_id`='$fldr_id'");

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['flname'][0])!='' && empty($_FILES['flname']['name']))
        {
            $cnt = count($_POST['flname']);
            
            for ($x=0; $x < $cnt; $x++)
            { // start loop

                $filenm = $_POST['flname'][$x];

                $flsins = mysqli_query($con, "INSERT INTO `tend_lib_files` (`fldr_id`, `flname`, `created_on`, `status`) VALUES ('$fldr_id','$filenm','$created_on','1')");
            }
        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['flname'][0])!='' && $_FILES['flname']['name']== TRUE)
        {

        $cnt = count($_POST['flname']);

        for ($x=0; $x < $cnt; $x++) 
        { // start loop

            $filenm = $_POST['flname'][$x];

            $flsins = mysqli_query($con, "INSERT INTO `tend_lib_files` (`fldr_id`, `flname`, `created_on`, `status`) VALUES ('$fldr_id','$filenm','$created_on','1')");
        }


        $fl_files = count($_FILES['flname']['name']);

        for ($x=0; $x < $fl_files; $x++) 
        { // start loop
            
            $fl = pathinfo($_FILES['flname']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
            $ext = pathinfo($_FILES['flname']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
            $filenm = $fl.time().'.'.$ext;
            $movefl = move_uploaded_file($_FILES["flname"]["tmp_name"][$x], 'uploads/'.$fldrnm.'/'.$filenm);

            $flsins = mysqli_query($con, "INSERT INTO `tend_lib_files` (`fldr_id`, `flname`, `created_on`, `status`) VALUES ('$fldr_id','$filenm','$created_on','1')");
            }
        }


        // When fetched all Previous Inserted data deleted and only New Files added
        else {

          $fl_files = count($_FILES['flname']['name']);

          for ($x=0; $x < $fl_files; $x++) 
          { // start loop

            $fl = pathinfo($_FILES['flname']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
            $ext = pathinfo($_FILES['flname']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
            $filenm = $fl.time().'.'.$ext;
            $movefl = move_uploaded_file($_FILES["flname"]["tmp_name"][$x], 'uploads/'.$fldrnm.'/'.$filenm);
         
            $flsins = mysqli_query($con, "INSERT INTO `tend_lib_files` (`fldr_id`, `flname`, `created_on`, `status`) VALUES ('$fldr_id','$filenm','$created_on','1')");
          }
        }

        if ($flsins) {
            $msg = "<p style='font-weight: bold; color: #33D15B;'>Files Updated Successfully</p>";
        }

        else {
            $msg = "<p style='font-weight: bold; color: #c7281a;'>Updation Failed</p>";
        }
    }
?>


<?php
    if(isset($_GET['id'])) // Fetch query
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `tend_lib_files` WHERE `id`='$id'");
        $row = mysqli_fetch_object($fetch);
    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update File :"; } else { echo "Add File :" ;} ?> : Suryam Group</title>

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
    	
        $("#sbmt").click(function() {    	
            var fldr_id = $("#fldr_id").val();
            var flname = $("#flname").val();

            // Checking for Blank Fields

            if(fldr_id ==''){
                $('#fldr_id').css("border","2px solid #ec1313");
                alert("Enter The Folder Name");
                $('#fldr_id').focus();
                return false;
            }

            else if (flname =='') {
                $('#fldr_id').css("border","1px solid #D3D3D3");

                $('#flname').css("border","2px solid #ec1313");
                alert("Enter The File Name");
                $('#flname').focus();
                return false;
            }
            else {
            	return true;
            }

        });
    });

</script>

<!-- Append of File Names -->
<script type="text/javascript">
  $(document).ready(function() {
    var wrapper         = $(".addFiles"); //Fields wrapper
    var add_button      = $(".Add"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-6"><div class="form-group"><input type="file" name="flname[]" id="flname" class="form-control" required></div></div><button class="btn btn-danger btn-xs remove_fl" style="margin-left: 15px;"><strong>X</strong></button></div>');
    });

    $(wrapper).on("click",".remove_fl", function(e){ //user click on remove text
        e.preventDefault();
        $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of File Names -->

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update File :"; } else { echo "Add File :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
				<span style="float:right;">
					<a href="mngfiles.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span>
                <?php
                  if (isset($_GET['success'])) {
                    echo "<i style=color:#33D15B;><strong>File Name Updated Successfully</strong></i>";
                  }
                ?>
				<?php if(isset($msg)) { echo "<i>".$msg."</i>"; } ?>
				<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-8">			
				    <div class="form-group">
                        <label for="fldr_id">Folder Name</label>
                        <select class="form-control" name="fldr_id" id="fldr_id">
                            <?php
                                if(isset($_GET['id']) && isset($_GET['fdr'])) { // Only for Update

                                    $fldqry=mysqli_query($con,"SELECT * FROM `tend_lib_folders` WHERE `id` = ".$_GET['fdr']." AND `status`='1'");
                                    $getfld = mysqli_fetch_object($fldqry);

                                    echo '<option value="'. $getfld->id . '">' . $getfld->fldrname .'</option>';
                                }
                            ?>
                            <?php if(!isset($_GET['id']) && !isset($_GET['fdr'])) { ?>
                            <option value="">--- Select ---</option>
                            <?php
                                $fldrqry = mysqli_query($con, "SELECT * FROM `tend_lib_folders` WHERE `status`='1' ORDER BY `fldrname`");
                                while ($fthfnm = mysqli_fetch_object($fldrqry)) {
                                    echo '<option value="'. $fthfnm->id . '">' . $fthfnm->fldrname .'</option>';
                                } }
                            ?>
                      </select>
                    </div>
				</div>
                <div class="col-lg-12">
                    <div class="addFiles" style="margin-top: 10px; margin-bottom: 20px;">
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="flname">File Name</label>
                                    <?php if (!isset($_GET['id']) && !isset($_GET['fdr'])) { ?>
                                    <input type="file" class="form-control" name="flname[]" id="flname">
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Add</label>
                                    <div id="Add">
                                        <a href="javascript:void(0)" class="btn btn-primary btn-xs Add"><strong>+</strong></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Division for EDIT -->
                        <?php 
                        if (isset($_GET['id']) && isset($_GET['fdr'])) {
                          $flsqry=mysqli_query($con, "SELECT * FROM `tend_lib_files` WHERE `status`='1' AND `fldr_id`=".$_GET['fdr']);
                          
                          $count_fls = mysqli_num_rows($flsqry);
                          
                          if($count_fls > 0) {
                          $a = 1;
                          while($getfl=mysqli_fetch_object($flsqry)) {
                        ?>
                        <div id="append" class="col-lg-12">
                        <div class="col-lg-6 col-md-8">
                          <div class="form-group">
                            <input type="text" class="form-control" name="flname[]" id="flname" value="<?php echo $getfl->flname; ?>" readonly>
                          </div>
                        </div>
                        <button class="btn btn-danger btn-xs remove_fl" style="margin-top:3px; margin-left: 15px;"><strong>X</strong></button>
                        </div>
                        <!-- // -->
                        <?php $a++; } } } ?>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updsbmt"; } else { echo "sbmt" ;} ?>" id="sbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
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
