<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
// require_once('function.php')
error_reporting(0);
 ?>


<?php
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){

     $getid = $_GET['id'];
   
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE main_valuation_add SET first_stage_approve='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con,"INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");

echo '<script>location.href="valueevaluation.php"</script>';
  

  } 

 if(isset($_POST['sec_approve'])){

     $getid = $_GET['id'];

    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE main_valuation_add SET second_stage_approve='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
   echo '<script>location.href="valueevaluation.php"</script>';
  
 }


if(isset($_POST['reject']))
{
  $getid = $_GET['id'];

 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

  if($_SESSION['ERP_SESS_ID'] == '16') {   


  mysqli_query($con,"UPDATE main_valuation_add SET first_stage_approve='3' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '202') {

    mysqli_query($con,"UPDATE main_valuation_add SET second_stage_approve='3' WHERE id='$getid'");
    } 

  $squeryl = mysqli_query($con,"INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
   echo '<script>location.href="valueevaluation.php"</script>';
}


if(isset($_POST['recheck']))
{

  $getid = $_GET['id'];

  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);


    if($_SESSION['ERP_SESS_ID'] == '16') {   

  mysqli_query($con,"UPDATE main_valuation_add SET first_stage_approve='2' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '202') {

    mysqli_query($con,"UPDATE main_valuation_add SET second_stage_approve='2' WHERE id='$getid'");
    }

$squeryl = mysqli_query($con,"INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
   echo '<script>location.href="valueevaluation.php"</script>';
} 
 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Valuation Details: Suryam Group</title>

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
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<!-- To Fix table header -->
<style>
  th {
    background: white;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }
</style>
<!-- To Fix table header -->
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
                        <center><h2 class="page-header" style="color: brown;"><b>CMC VALUE EVALUATION DETAILS</b></h2></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
          $id=$_GET['id'];

          $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`id` = $id AND x.`status` = '1' ORDER BY x.`id` DESC");
          $fetch = mysqli_fetch_object($sql_fetch);

          $sid=$_GET['idp'];
           $sql_fetch1 = mysqli_query($con,"SELECT x.*, z.`pname`,a.`spname` FROM `prj_valuation` x , `prj_project` z, `prj_subproject` a WHERE x.`id` = $sid AND x.`project_id` = z.`id` AND x.`subprj_id` = a.`id` AND x.`status` = '1' ");
          $fetch1 = mysqli_fetch_object($sql_fetch1);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 	
				<fieldset>
          <legend><h4 style="color: brown;"><b>Valuation Details:-</b></h4></legend>	
	        <div class="container" style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                        <label for="pono">Project Name: </label>
                           <?php if(isset($fetch->pname)){ echo $fetch->pname;}?>
                    </div>
                </div>
                <div class="col-lg-3">  
                    <div class="form-group">
                        <label for="loa_date">Sub Project Name: </label>
                        <?php if(isset($fetch->spname)){ echo $fetch->spname;}?>
                    </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Bill Name: </label>
                      <?php if(isset($fetch->billing_name)){ echo $fetch->billing_name; }?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Unit Cost: </label>
                      <?php if(isset($fetch->unit_value)){ echo"<b>Rs. " .number_format($fetch->unit_value)."</b>"; } ?>
                  </div>
                </div>
                 <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">GST: </label>
                      <?php if(isset($fetch1->main_gst)){ echo $fetch1->main_gst." %"; }else { echo $fetch->gst." %"; } ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Basic Value: </label>
                      <?php if(isset($fetch->basic_amount)){ echo "Rs. ". $fetch->basic_amount; }?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">GST Value: </label>
                      <?php if(isset($fetch->gst_amount)){ echo "Rs. ". $fetch->gst_amount; }?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Period: </label>
                      <?php if(isset($fetch->cmc_per)){ echo $fetch->cmc_per." Yrs"; }?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Mode: </label>
                      <?php if(isset($fetch->mode)){ echo $fetch->mode; } ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">No Of Person: </label>
                      <?php  if($fetch->mode == 'Monthly')
                           {
                           $val = ($fetch->cmc_per*12)/1;
                            echo $val;
                           }
                            if($fetch->mode == 'Quarterly' )
                             {
                             $val = ($fetch->cmc_per*12)/3;
                             echo $val;
                           }
                           if($fetch->mode == 'Half Yearly')
                             {
                             $val = ($fetch->cmc_per*12)/6;
                             echo $val;
                           }
                            if($fetch->mode == 'Yearly')
                             {
                             $val = ($fetch->cmc_per*12)/12;
                             echo $val;
                           }
                           ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Status: </label>
                      <?php

           if($fetch->first_stage_approve == '1' && $fetch->second_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->first_stage_approve == '2' || $fetch->second_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->first_stage_approve == '0' && $fetch->second_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch->first_stage_approve == '1' && $fetch->second_stage_approve == '0'){
                      echo "<b style='color:blue;'>Passed</b>";
                    }
                    if($fetch->first_stage_approve == '3' || $fetch->second_stage_approve == '3'){
                      echo "<b style='color:#5b6eb7;'>Rejected </b>";
                    }
                          
                            ?>
                  </div>
                </div>
            </div>
				</fieldset>
    </div>
            <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM main_valuation_add where id='$id'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->first_stage_approve;
        $app_second  = $appvstatus->second_stage_approve;
        if($app_first==0)
        {
          $appfirstid=array('16');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('16');
          $appsecondid=array('202');
        }

    if((in_array($prsnid,$appfirstid) && $app_first==0) || (in_array($prsnid,$appsecondid) && $app_second==0)){
     ?>
    <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-7">

          <ul class="nav nav-tabs tabtop">
          <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>
          <li> <a href="#tab_default2" style="font-weight: bold;" data-toggle="tab">RECHECK </a></li>
          <li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>
        </ul>

          </div>
          </div>
          </div>
         
           <div class="tab-content margin-tops">
          <div class="tab-pane fade in active" id="tab_default1">
            <div class="col-lg-12">
            <form method="post"> 
              <div class="col-lg-6">
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                
                 <textarea  class="form-control" name="reas" required> </textarea>
                      


                </div> 
               
               <?php 
               
               if($app_first  == '1'){ 
                          ?>
                       
           <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>
                     <?php }else{ ?>
          <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
                     <?php 
                      }
                    ?> 
             

              </div>
           </form>
            </div>
        </div>

         <div class="tab-pane fade in" id="tab_default2">
          <div class="col-lg-12">
            <form method="post" action=""> 
              <div class="col-lg-6">
                
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                 <textarea  class="form-control" name="reas"> </textarea>
                </div>
                <button class="btn btn-success btn-xs" style="font-weight: bold;" name="recheck" type="submit">RECHECK</button>
              </div>
            </form>
            </div>
         </div>


         <div class="tab-pane fade in" id="tab_default3">
          <div class="col-lg-12">
             <form method="post" action="">
              <div class="col-lg-6">
               
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                
                 <textarea  class="form-control" name="reas"> </textarea>

                </div>
                <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="reject" type="submit">REJECT</button>
              </div>
            </form>
            </div>
         </div>
       </div> 
   <?php } ?>
        
      <table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from main_valuation_aprrove where prjm_id='$id'");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){

          ?>
                          
              <tr>
                <td><?=$a;?></td>
                <td> 
                  <?php 
                  if($ftchappv->status == '0'){
                       echo "<b style='color:orange;'>Raised</b>";
                       }
                  if($ftchappv->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                        if($ftchappv->status == '3'){
                        echo "<b style='color:orange;'>Recheck</b>";
                        }
                       if($ftchappv->status == '1'){
                       echo "<b style='color:blue;'>Passed</b>";
                       }
                    if($ftchappv->status == '4'){
                           echo "<b style='color:#5b6eb7;'>Rejected</b>";
                      }
                  ?>    
                </td>
                <?php
                 $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftchappv->approve_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            // echo $fetch_dpr_by->fullname;
                            ?>
                <td><?=$fetch_dpr_by->fullname;?></td>
                <td><?=$ftchappv->approve_date;?></td>
                <td><?=$ftchappv->dtlmsg;?></td>
        </tr>
<?php 
$a++;
}
?>
</tbody>


  </table>
          </div>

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
</html>
