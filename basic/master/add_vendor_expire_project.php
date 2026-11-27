<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['durationsbmt'])) // Add query
{
    
$dname = $_POST['dname'];
$created_on = date('Y-m-d H:i:s');
$created_by = $_SESSION['ERP_SESS_ID'];

$query="INSERT INTO `prj_vendor_rate_duration_mstr` SET `duration` = '$dname', `created_on` = '$created_on', `created_by` = '$created_by', `status` ='1'";

$sql = mysqli_query($con , $query);
if($sql) {
$msg="Duration is Set Successfully."; 
header( 'Location: add_po_term_rate_lpp_duration.php?msg ='.$msg );

}
}

?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Set Duration for LPP Rate of PO Term : Suryam Group</title>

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
    
$("#durationsbmt").click(function(){
    
var dname = $("#dname").val();

// Checking for Blank Fields.

if(dname ==''){
$('#dname').css("border","2px solid #ec1313");
alert("Enter the Duration");
$('#dname').focus();
return false;
}
else {
    return true;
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
                    <div class="col-lg-12">
                        <h4 class="page-header">Set Duration in Days :</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                                
                <?php if(isset($msg)) { echo '<div class="alert alert-info" id="massage_view">'.$msg.'</div>'; } ?>
                
                

                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>  
                <div class="col-lg-12">
                    <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="pname">Duration (In Days)</label>
                       <input type="number" class="form-control"  name="dname" id="dname" value="<?php if(isset($_GET['id'])) { echo $row['duration']; } ?>" placeholder="Duration" autocomplete='off'>
                    </div>
                    
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                        <input type="submit" name="durationsbmt" id="durationsbmt"
                        value="ADD" class="btn btn-success mr-2" style="margin-top: 24px;">
                    </div>
                    </div>
                </div>
                </fieldset> 
                    </form>
                
                <p style="padding-top:20px;">&nbsp;</p>

                <div class="table-responsive">
                                    <table class="table table-striped" id="proid">
                                        <thead> 
                                            <tr> 
                                                <th>Slno</th>
                                                <th>Duration</th>
                                                
                                                <th>Created On</th>
                                                <th>Created By</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php

                
                $result = mysqli_query($con,"SELECT * FROM `prj_vendor_rate_duration_mstr` WHERE `status`='1' ORDER BY `id` DESC "); // Modified later
                
               
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                        <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $fetch->duration; ?></td>
                                                <td><?php echo $fetch->created_on; ?></td>
                                               
                                                <td><?php echo getEmployeeName($con,$fetch->created_by); ?></td>
                                                
                                        </tr> 
<?php $i++; } ?>

                                        </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php');
        function getEmployeeName($con,$empid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->fullname;
          } ?>
        </div>

        <!-- /#wrapper -->
<!-- msg time manage -->
       <script>

window.onload = function()
    {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script>


        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>