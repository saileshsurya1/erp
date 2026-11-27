 <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0);?>
<?php if(isset($_GET['unique']) )
{
    $unique = $_GET['unique'];
    // $s_id = $_GET['sub_id'];
    // $habitat = $_GET['habitat'];
    $id = $_GET['id'];
       $p_id = $_GET['p_id'];
    $sp_id = $_GET['sp_id'];
    $assignee = $_GET['assignee'];
    $habitat = $_GET['habitat'];

    if(isset($_POST['unitsbmt']))
    {
       
        $empid = $_SESSION['ERP_SESS_ID'];
    $issue_date = $_GET['issue_date'];
     $issue = $_GET['issue'];
      $date = $_POST['d1'];
      $action_taken = $_POST['action'];
      $status = $_POST['i_status'];
      $unit = $_POST['unit'];
     
      if($status == 'closed')
      {
      	
      	$update = mysqli_query($con,"UPDATE main_issue SET `status` = '0' WHERE `unique_id`='$unique' AND `id`='$id'");
      	$update = mysqli_query($con,"UPDATE  main_test_report SET `testing_status` = 'OK' WHERE `unique_id`='$unique'");
      }
     
     
 $issue_update = mysqli_query($con,"INSERT INTO `main_issue_solve` (`issue_id`,`unique_id`,`action_taken`,`unit`,`i_status` ,`status`, `present_date`) VALUES ('$id','$unique','$action_taken','$unit','$status','1','$date')");
      if($status == 'closed')

if($issue_update){
      $msg="Issue Update is success";
      header("Location: testissue_followuo.php?msg=$msg&unique=$unique&id=$id&issue_date=$issue_date&issue=$issue");

  }
  else {
       $msgel="Unsuccessfull in handover...retry again";
}
         $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$p_id);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
          $eqs =mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`=".$sp_id);
         $efqs=mysqli_fetch_object($eqs);
         $sprj_name=$efqs->spname;
         $eqst =mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`=".$assignee);
         $efqst=mysqli_fetch_object($eqst);
         // $fullname=$efqst->fullname;

   $frstapprvr =$assignee;
   // $status_type = "Added";
   $notmsg = "Issue ". $issue . " is ". $status . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ." , Subproject ". $sprj_name ." and Habitat ". $habitat ." on ". $date ;
     sendWfnotification($con,$notmsg,$last_id,"CMC Test Issue and Followup",$habitat,"",$frstapprvr,"maintenance/cmc_panel/testingissue_followup.php",$empid);
      }
    
    ?>
    
    
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Issue Update : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <link href="../../css/startmin.css" rel="stylesheet">
        <!-- // -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
  $(document).ready(function() {
    $('#maintaintable').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>  


    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>
      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Update Issue</h4>
                <span><button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                  </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
          <?php
         
         if(isset($_GET['follow']))
           {
            ?>
          <div class="row">
          	<div class="col-lg-12">
          		

           	 <h5><?php echo "<b>ISSUE:</b>".$_GET['issue']; ?></h5>
         	
           	</div>
            <?php
          }
            ?>
           <?php
           if(isset($_GET['follow']))
           {

           
           ?>
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

                    <div class="col-lg-12">

                      <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="date">Date:</label>

                  <input type="text" name="d1" id="d1" class= "form-control" value="<?php echo date('Y-m-d'); ?>">
                      
                            </div>

                        </div>
                         <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="action">Action Taken:</label>

                 <textarea id="action" name="action" rows="2" class="form-control"></textarea>
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="i_status">Issue Status:</label>

                 	<select id="i_status" name="i_status" class="form-control">
                 		<option value="">--SELECT--</option>
                 		<option value="open">OPEN</option>
                 		<option value="closed">CLOSED</option>
                 		
                 	</select>
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="unit">Unit No:</label>

                 <input type="text" name= "unit" id="unit" name="unit"  class="form-control" readonly="" value="<?php echo $_GET['unit'];?>"></textarea>
                      
                            </div>

                        </div>
      


        </div>
            
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
            </div>
            
         </form>
         <?php
     }
     ?>
         <div class="col-lg-12">
          <div class="table-responsive">
          <table class="table table-striped" id="maintaintable">
              <thead> 
                  <tr> 
                      <th>SlNO</th>
                      <th>Date</th>
                      <th>Action Taken</th>
                      <th>Unit</th>
                      <th>Status</th>
                     
                     
                      
                  </tr> 
              </thead> 
              <tbody>
                <?php
                 $present_update = mysqli_query($con,"SELECT * FROM `main_issue_solve` WHERE `unique_id`='$unique' AND `issue_id`='$id' AND `status`='1'");
                 $i=1;
                 while($fetch_data = mysqli_fetch_object($present_update))
            {
              ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $fetch_data->present_date; ?></td>
                  
                  <td><?php echo $fetch_data->action_taken; ?></td>
                  <td><?php echo $fetch_data->unit; ?></td>
   
                  <td><?php echo $fetch_data->i_status; ?></td>
                  
                </tr>
                <?php
                $i++;
              }

              ?>
           </tbody>
          </table>
          </div>
          </div>
         </div> 
         
     
        
         
           

        

      
    </div>
  </div>

      
  
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
      
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
     
      
        </html>
<?php
}
?>
        
