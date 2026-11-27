<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['app_id'])) // Delete query
{
$id = $_GET['app_id'];
$del = "UPDATE `task_tmln_task_assign` SET `tsk_status` = '1',`rqst_stats`='1' WHERE `id`=".$id;
$msg = mysqli_query($con , $del);

if($msg) { $msg="Task Approved Successfully."; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'mng_task_apprv.php';
    }, 2000); 
  
  </script>

<?php }
}
?>


<?php
if(isset($_POST['sbmtflwp'])){

$task_id = $_POST['task_id'];
$rqst_dt = $_POST['rqst_dt'];
$nw_id = $_POST['nw_id'];
$dt =  date('Y-m-d');

$up_qry = mysqli_query($con,"UPDATE `task_tmln_task_assign` SET `end_dt`='$rqst_dt',`tsk_status`='1',`rqst_stats`='1' WHERE `id`=".$task_id);
if($up_qry){

$nw_up = mysqli_query($con,"UPDATE `task_tmln_task_assign_updates` SET `apprv_date`='$dt' WHERE `id`=".$nw_id);

    $msg="Date Extension Request Accepted Successfully.";
}



}


 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Task Approve : Suryam Group</title>
  <!-- Bootstrap Core CSS -->

    
    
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

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

          <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->


<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

             <script>
$(document).ready(function() {
   
   
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>

<script>
  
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
                        <h4 class="page-header">Manage Task Approve</h4>
                      
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
  <p id="msging"><?php if(isset($msg)) { ?>
  <script>
$(document).ready(function(){
    $("#msging").fadeOut(3000);
});
</script>
<?php echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }?></p>
                              
                 <span><button onClick='javascript:location.href="add_task_assign.php"' class="btn btn-success btn-xs" style="font-weight: bold;visibility: hidden;">ADD TASK</button></span>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl. No.</th>
                                               <th>Task By</th>
                                                <th>Task To</th>
                                                  <th>Task Name</th>
                                                  <th>Start Date</th>
                                                  <th>End Date</th>
                                                  <th>Status</th>
                                                  <th>Operation</th>

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>


                              <?php

$qry = mysqli_query($con,"SELECT x.*,y.`fullname` ,(select y.`fullname` from mstr_emp y WHERE y.`id` = x.`task_to`) as `task_to_nm`  FROM `task_tmln_task_assign` x,`mstr_emp` y  WHERE x.`task_by`=y.`id` AND x.`apprvl_id`=".$_SESSION['ERP_SESS_ID']." AND x.`tsk_status`= '0' ");
$i=1;
while($fetch=mysqli_fetch_object($qry)){
                               ?>              


                                        <tr style="background-color:#f5f0f4;"> 
                                        
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $fetch->fullname; ?></td>
                                        <td><?php echo $fetch->task_to_nm; ?></td>
                                        <td><?php echo $fetch->task_nme; ?></td>
                                        <td><?php echo $fetch->strt_dt; ?></td>
                                        <td><?php echo $fetch->end_dt; ?></td>
                                        <td><?php $stats = $fetch->rqst_stats; 
                                        if($stats == 0){ echo 'Pending For Approval'; }else if($stats == 2){echo 'Request For Date Extension'; }?></td>
                                        <td>   
                                           <!--   <button type="button" class="btn btn-primary" data-toggle="modal" data-id="<?php //echo $i; ?>"  data-target="#modalfollowup<?php //echo $i; ?>">Follow Up</button> -->
<?php 
$rqst = $fetch->rqst_stats; 

if($rqst == 0) { ?>
                                           <a href="mng_task_apprv.php?app_id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b> </a>
<?php } else if ($rqst == 2) { ?>
    <button type="button" class="btn btn-success btn-xs" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalfollowup<?php echo $i; ?>">Approve beta</button> 
<?php } ?>


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Approval</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">

       <form name="myflwp" method="post">
        <div class="row">
        <div class="form-group col-lg-6 col-md-6">
                    <label for="prv_end_dt">Initial End Date</label>
<input type="text" name="prv_end_dt" id="prv_end_dt<?php echo $i; ?>" value="<?php echo $fetch->initl_end_dt; ?>" readonly class="form-control" >
<input type="hidden" name="task_id" value="<?php echo $fetch->id; ?>">

 
        </div>

        <div class="form-group col-lg-6 col-md-6"  >
          <label for="rqst_dt">Requested Extension Date</label>
<?php 
$qr = mysqli_query($con,"SELECT * FROM `task_tmln_task_assign_updates` WHERE `task_id`=".$fetch->id." ORDER BY `id` DESC ");
$ft = mysqli_fetch_object($qr);

 ?>

<input type="text" name="rqst_dt" id="rqst_dt<?php echo $i; ?>" value="<?php echo $ft->extnsn_dt; ?>" readonly class="form-control" >

<input type="hidden" name="nw_id" value="<?php echo $ft->id; ?>">
 
        </div>

    </div>

    <div class="row">

                                <div class="form-group col-lg-6 col-md-6">
          <label for="follow_msg">Message</label>

<textarea name="follow_msg" id="follow_msg" class="form-control" placeholder="Message" readonly=""><?php echo $ft->follow_msg; ?></textarea>
        </div>


    </div>
    <div class="row">
            <div class="form-group col-lg-6 col-md-6">
          
                
                <input type="submit" name="sbmtflwp" value="Approve" class="btn btn-info" id="sbmtflwp">

  </div>
</div>
 </form>

        </div>
<!--  <p style="padding-top: 160px;">&nbsp;</p>  -->    
        <div class="modal-footer">
       
      <!-- only for reference, not in use -->

  </div>

</div>
</div>
</div>     
<!-- Modal -->

                                        </td>

                                        </tr> 


<?php $i++; } ?>
                                        </tbody>

                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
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
}
</html>
