<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['add_aprvl'])){

    $emp_id = $_POST['emp_id'];
    $apprvl_id = $_POST['apprvl_id'];
    $created_on =  date('Y-m-d H:i:s');

 $qry = mysqli_query($con,"INSERT INTO `task_tmln_apprvl_mtrx`(`emp_id`, `apprvl_id`, `created_on`, `status`) VALUES ('$emp_id', '$apprvl_id', '$created_on', '1')") ;
 
 if($qry){
$msg = "Approval Matrix Added Successfully.";

 }  

 
}
?>


<?php

if(isset($_POST['up_aprvl'])){

$id = $_GET['id'];
    $emp_id = $_POST['emp_id'];
    $apprvl_id = $_POST['apprvl_id'];

$upqry = mysqli_query($con,"UPDATE `task_tmln_apprvl_mtrx` SET `emp_id` = '$emp_id',`apprvl_id`='$apprvl_id' WHERE `id`=".$id);

if($upqry){

  $msg = "Approval Matrix Updated Successfully.";
}    



}

 ?>



<?php

if(isset($_GET['id'])){

$id = $_GET['id'];
$up_ftch= mysqli_query($con,"SELECT x.*,y.`fullname` ,(select y.`fullname` from mstr_emp y WHERE y.`id` = x.`apprvl_id`) as `aprvl_nm`  FROM `task_tmln_apprvl_mtrx` x,`mstr_emp` y  WHERE x.`emp_id`=y.`id` AND x.`id`=".$id);

$fetch=mysqli_fetch_object($up_ftch);



}

 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Approval Details "; } else { echo "Approval Matrix " ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet"> 

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>




   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Approval Details "; } else { echo "Approval Matrix " ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_apprvl_mtrx.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>
                         <div class="col-lg-12">

                                <div class="col-lg-6">              
                                   <div class="form-group">
                                        <label for="emp_id">Employee Name </label>
                                          <select name="emp_id" id="emp_id"  class="form-control" required>

                                         <?php 

                                            if (isset($_GET['id'])) {
                                                echo '<option value="'. $fetch->emp_id .'">'. $fetch->fullname .'</option> ';
                                            }
                                            ?>
                                            <option value="">--Select--</option>
                                           <?php
                                                $empqry = "SELECT * FROM mstr_emp WHERE status='1' ";
                                                $req = mysqli_query($con,$empqry );
                                                while ($ret = mysqli_fetch_object($req))
                                                {

                                                    echo '<option value="'. $ret->id .'">'. $ret->fullname .'</option> ';
                                                }
                                            ?>
                                            </select> 
                                         </div>
                                </div>
                                <div class="col-lg-6">              
                                   <div class="form-group">
                                        <label for="apprvl_id">Approval Person</label>
                                          <select name="apprvl_id" id="apprvl_id"  class="form-control" required>
                                                   <?php 

                                            if (isset($_GET['id'])) {
                                                echo '<option value="'. $fetch->apprvl_id .'">'. $fetch->aprvl_nm .'</option> ';
                                            }
                                            ?>

                                            <option value="">--Select--</option>
                                           <?php
                                                $empqry = "SELECT * FROM mstr_emp WHERE status='1' ";
                                                $req = mysqli_query($con,$empqry );
                                                while ($ret = mysqli_fetch_object($req))
                                                {

                                                    echo '<option value="'. $ret->id .'">'. $ret->fullname .'</option> ';
                                                }
                                           ?>
                                            </select> 
                                         </div>
                                </div>
                        </div>
       
            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "up_aprvl";} else{echo "add_aprvl";}?>" id="add_aprvl" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    

    </body>
</html>
