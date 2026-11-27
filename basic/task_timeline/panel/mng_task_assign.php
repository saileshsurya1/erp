<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['sbmtflwp'])){

$flwp_type = $_POST['flwp_type'];
$task_id = $_POST['task_id'];
$actl_end_dt = $_POST['actl_end_dt'];
if($flwp_type =='Completed'){

  $extnsn_dt = '';  

 $upqry = mysqli_query($con,"UPDATE `task_tmln_task_assign` SET `tsk_status`='2' WHERE `id`=".$task_id); 
                            }
    else {
$extnsn_dt = $_POST['extnsn_dt'];
$upqry = mysqli_query($con,"UPDATE `task_tmln_task_assign` SET `tsk_status`='0',`rqst_stats`='2' WHERE `id`=".$task_id); 

         }

$follow_msg = mysqli_real_escape_string($con,$_POST['follow_msg']);
$created_on =  date('Y-m-d H:i:s');

   $sql = mysqli_query($con,"INSERT INTO `task_tmln_task_assign_updates`(`flwp_type`, `task_id`, `actl_end_dt`, `extnsn_dt`, `follow_msg`, `created_on`, `status`) VALUES ('$flwp_type', '$task_id', '$actl_end_dt', '$extnsn_dt', '$follow_msg', '$created_on', '1')") ;

if($sql){

    $msg="Task Status Updated Successfully.";
}


}


 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Task Assign : Suryam Group</title>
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
                        <h4 class="page-header">Manage Task Assign</h4>
                      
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
                              
                 <span><button onClick='javascript:location.href="add_task_assign.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD TASK</button></span>
                                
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

$qry = mysqli_query($con,"SELECT x.*,y.`fullname` ,(select y.`fullname` from mstr_emp y WHERE y.`id` = x.`task_to`) as `task_to_nm`  FROM `task_tmln_task_assign` x,`mstr_emp` y  WHERE x.`task_by`=y.`id` ");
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
                                        <td><?php $stats = $fetch->tsk_status; 
                                        if($stats == 0){ echo 'Pending For Approval.'; }else if($stats == 1){ echo 'In Progress.';}else if($stats == 2){ echo 'Completed.';}?></td>
                                        <td>   
                                             <button type="button" class="btn btn-primary" data-toggle="modal" data-id="<?php echo $i; ?>"  data-target="#modalfollowup<?php echo $i; ?>">Follow Up</button>
<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $i; ?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Follow Up</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">
<?php if($fetch->tsk_status == 1 && $_SESSION['ERP_SESS_ID'] == $fetch->task_to  ) {?>
       <form name="myflwp" method="post">
        <div class="row">
        <div class="form-group col-lg-6 col-md-6">
                    <label for="flwp_type">Type</label>
         <select id="flwp_type<?php echo $i; ?>" class="form-control" name="flwp_type" required>
            <option value="">--Select--</option>
            <option value="Completed">Completed</option>
            <option value="Request For Extension">Request For Extension</option>
          
          </select>
<input type="hidden" name="task_id" value="<?php echo $fetch->id; ?>">
<script>
    $(document).ready(function(){
$("#flwp_type<?php echo $i; ?>").change(function(){
var fl_typ = $(this).val();
if(fl_typ == 'Request For Extension'){

   
    $("#ext_nw<?php echo $i; ?>").show();
     $("#extnsn_dt<?php echo $i; ?>").prop('required',true);
}


})

    })

</script>
 
        </div>

        <div class="form-group col-lg-6 col-md-6"  >
          <label for="actl_end_dt">Actual End Date</label>
<input type="text" name="actl_end_dt" id="actl_end_dt<?php echo $i; ?>" value="<?php echo $fetch->end_dt; ?>" readonly class="form-control" >


 
        </div>

    </div>
    <div class="row">

        <div class="form-group col-lg-6 col-md-6" id="ext_nw<?php echo $i; ?>" style="display: none;">
          <label for="extnsn_dt">Extension Date</label>
            <div class='input-group date' id='datetimepicker<?php echo $i; ?>'>
                  <input type="text" class="form-control" name="extnsn_dt" id="extnsn_dt<?php echo $i; ?>" autocomplete="off"  placeholder="YYYY-MM-DD" value="">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
     <script>

   $(function () {

    $('#datetimepicker<?php echo $i; ?>').datetimepicker({

      format:'YYYY-MM-DD',
      
      widgetPositioning:{
       autoclose: 1,
    weekStart: 1,
    startView: 2,
    todayBtn: 1,
    todayHighlight: 1,
    forceParse: 0,
    minView: 2,
    pickerPosition: "top-left"
       
    }
      

    });

  });

</script>

 
        </div>

                        <div class="form-group col-lg-6 col-md-6">
          <label for="follow_msg">Message</label>

<textarea name="follow_msg" id="follow_msg" class="form-control" placeholder="Message" required></textarea>
        </div>
    </div>

<div class="row">
<div class="form-group col-lg-6 col-md-6">
          
                
                <input type="submit" name="sbmtflwp" value="ADD" class="btn btn-success" id="sbmtflwp">

  </div>
</div>
 </form>
<?php } else if($fetch->tsk_status == 0){?>

  <p style="font-size: 20px;color: #fc8403;"> Pending For Approval</p>
<?php } else if($fetch->tsk_status == 2){?>
    <p style="font-size: 20px;color: #fc8403;"> Task Completed</p>
<?php } ?>
        </div>
<!--  <p style="padding-top: 160px;">&nbsp;</p>  -->    
        <div class="modal-footer">
       
      <!-- only for reference, not in use -->

  </div>
  <div class="modal-body">

     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr style="background-color:#ed7b88;"> 

                                      <th>Sl.No</th>
                                     
                                      <th>Date</th>
                                      <th>Message</th>
                                      <th>Extension Date</th>
                                       <th>Approve Date</th>  
                                      <th>Status</th>
                                    
                 
                                           </tr> 

                                        </thead> 
                                        <tbody>
<?php $ft_qry = mysqli_query($con,"SELECT * FROM `task_tmln_task_assign_updates`  WHERE `task_id`=".$fetch->id." ORDER BY `id` DESC");

$k =1;
while($ftch = mysqli_fetch_object($ft_qry)) {?>
                                          <tr>
                                            
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo $ftch->created_on; ?></td>
                                            <td><?php $str = $ftch->follow_msg; 
                                            echo wordwrap($str,50,"<br>\n");?></td>                                          
                                            <td><?php if($ftch->extnsn_dt == '0000-00-00'){
                                                echo 'N/A';  }  else{

                                                    echo $ftch->extnsn_dt;
                                                } ?>
                                                    

                                                </td>
                                            <td><?php if($ftch->apprv_date == '0000-00-00'){
                                                echo 'N/A';  }  else{

                                                    echo $ftch->apprv_date;
                                                } ?></td>
                                            <td> <?php echo $ftch->flwp_type; ?></td>
                                          </tr>
                  <?php $k++;}?>                        
                                    
                                         </tbody>

                                       </table>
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
