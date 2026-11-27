<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['assign_task'])){

$task_by = $_SESSION['ERP_SESS_ID'];
$task_to = $_POST['task_to'];

$ft_qry = mysqli_query($con,"SELECT * FROM  `task_tmln_apprvl_mtrx` WHERE `emp_id`='$task_to' ");
$ft = mysqli_fetch_object($ft_qry);

$apprvl_id = $ft->apprvl_id;
$task_nme = mysqli_real_escape_string($con,$_POST['task_nme']);
$strt_dt = $_POST['strt_dt'];
$end_dt = $_POST['end_dt'];
$created_on =  date('Y-m-d H:i:s');

$insqry = mysqli_query($con,"INSERT INTO `task_tmln_task_assign`( `task_by`, `task_to`, `apprvl_id`, `task_nme`, `strt_dt`, `end_dt`,`initl_end_dt` ,`created_on`, `status`) VALUES ( '$task_by', '$task_to', '$apprvl_id', '$task_nme', '$strt_dt', '$end_dt','$end_dt' ,'$created_on', '1')");

if($insqry){
    $msg = "Task Successfully Assigned.";
}

}

 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Task Assign : Suryam Group</title>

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

          <script>

             $(function () {

              $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

            });

          </script>

<script type="text/javascript">
  
$(document).ready(function(){
 $("#assign_task").click(function(){

var task_to = $("#task_to").val();
var task_nme = $("#task_nme").val();
var strt_dt = $("#strt_dt").val();
var end_dt = $("#end_dt").val();

    

    if( task_to ==''){
            $('#task_to').css("border","2px solid #ec1313");
            alert("Select Employee.");
            $('#task_to').focus();
            return false;
            }
    else if( task_nme ==''){
           $('#task_to').css("border","1px solid #D3D3D3");

            $('#task_nme').css("border","2px solid #ec1313");
            alert("Enter Task Name.");
            $('#task_nme').focus();
            return false;
            }

    else if( strt_dt ==''){
           $('#task_to,#task_nme').css("border","1px solid #D3D3D3");

            $('#strt_dt').css("border","2px solid #ec1313");
            alert("Select Start Date.");
            $('#strt_dt').focus();
            return false;
            }
    else if( end_dt ==''){
           $('#task_to,#task_nme,#strt_dt').css("border","1px solid #D3D3D3");

            $('#end_dt').css("border","2px solid #ec1313");
            alert("Select End Date.");
            $('#end_dt').focus();
            return false;
            }

    else{

        return true;
        }            

 })

})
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
                        <h4 class="page-header">Task Assign </h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_task_assign.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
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
                                        <label for="task_by">Task By</label>
                                          <input type="text" class="form-control" readonly="" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>">
                                         
                                         </div>
                                </div>
                                <div class="col-lg-6">              
                                   <div class="form-group">
                                        <label for="task_to">Task To </label>
                                          <select name="task_to" id="task_to"  class="form-control" required>

                                            <option value="">--Select--</option>
                                           <?php
                                                $empqry = "SELECT x.* FROM `mstr_emp` x,`task_tmln_apprvl_mtrx` y WHERE x.`status`='1' AND x.`id`=y.`emp_id` ";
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
                        <div class="col-lg-12">

                                <div class="col-lg-6">              
                                   <div class="form-group">
                                        <label for="task_nme">Task Name</label>
                                    <textarea name="task_nme" id="task_nme" class="form-control" placeholder="Task Name"></textarea>
                                         
                                         </div>
                                </div>
                                     <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>Start Date</label>
                                              <div class='input-group date' id='datetimepicker1'>
                                                    <input type="text" class="form-control" name="strt_dt" id="strt_dt" value="" placeholder="YYYY-MM-DD">
                                                        <span class="input-group-addon">
                                                          <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                              </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>End Date</label>
                                              <div class='input-group date' id='datetimepicker1'>
                                                    <input type="text" class="form-control" name="end_dt" id="end_dt" value="" placeholder="YYYY-MM-DD">
                                                        <span class="input-group-addon">
                                                          <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                              </div>
                                        </div>
                                    </div>
                            </div>


        </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "up_assign_task";} else{echo "assign_task";}?>" id="assign_task" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
