<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
include_once('../../workflownotif.php');

 $id=$_GET['id'];
 $sql_fetch = mysqli_query($con,"SELECT x.*, x.`unit_cost` as untc ,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = $id AND x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' ");
 $fetch = mysqli_fetch_object($sql_fetch);

  $project_name=$fetch->pname;
  $sp_name=$fetch->spname;
  $created_by=$fetch->created_by;


$prsnid = $_SESSION['ERP_SESS_ID'];
$data =count($_GET);      

if(isset($_POST['approve'])){

     $getid = $_GET['id'];
   
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE  prj_order SET first_stage_aprrove='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con,"INSERT INTO `prj_orderdetail_aprrove`(`prod_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");

    //WF Notification added

        $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is pending for Second  stage approval";
        sendWfnotification($con,$notmsg,$getid,"Order receipt",'','',"624,53,16,288,1,895","project/panel/view_orders.php",$prsnid);

if($data == '1')
 {
echo '<script>location.href="view_orders.php"</script>';
}else{
  echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}
  

  } 

 if(isset($_POST['sec_approve'])){

     $getid = $_GET['id'];

    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
     mysqli_query($con,"UPDATE prj_order SET sec_stage_approve ='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_orderdetail_aprrove`(`prod_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");

     //WF Notification added

        $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is Approved   by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"Order receipt",'','',"$created_by","project/panel/view_orders.php",$prsnid);

 if($data == '1')
 {
echo '<script>location.href="view_orders.php"</script>';
}else{
  echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}
  
 }


if(isset($_POST['reject']))
{
  $getid = $_GET['id'];

 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

  if($_SESSION['ERP_SESS_ID'] == '90') {   


  mysqli_query($con,"UPDATE prj_order SET first_stage_aprrove='3' WHERE id='$getid'");

   //WF Notification added

        $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is Rejected  by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"Order receipt",'','',"$created_by","project/panel/view_orders.php",$prsnid);

    }elseif($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '53' || $_SESSION['ERP_SESS_ID'] == '16'|| $_SESSION['ERP_SESS_ID'] == '288'|| $_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12'|| $_SESSION['ERP_SESS_ID'] == '895') {

       $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is Rejected  by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"Order receipt",'','',"$created_by","project/panel/view_orders.php",$prsnid);

    mysqli_query($con,"UPDATE prj_order SET sec_stage_approve='3' WHERE id='$getid'");
    } 

  $squeryl = mysqli_query($con,"INSERT INTO `prj_orderdetail_aprrove`(`prod_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
   if($data == '1')
   {
 echo '<script>location.href="view_orders.php"</script>';
}else{
   echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
 }
}


if(isset($_POST['recheck']))
{

  $getid = $_GET['id'];

  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);


    if($_SESSION['ERP_SESS_ID'] == '90') {   

      $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is Recheck  by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"",'','',"$created_by","project/panel/view_orders.php",$prsnid);

  mysqli_query($con,"UPDATE prj_order SET first_stage_aprrove='2' WHERE id='$getid'");

     }elseif($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '53' || $_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '288' || $_SESSION['ERP_SESS_ID'] == '1' ||$_SESSION['ERP_SESS_ID'] == '12'|| $_SESSION['ERP_SESS_ID'] == '895'){

          $notmsg = "Order receipt  for  Project: ".$project_name. " ,Sub project: ".$sp_name."  is Recheck  by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"Order receipt",'','',"$created_by","project/panel/view_orders.php",$prsnid);

    mysqli_query($con,"UPDATE prj_order SET sec_stage_approve='2' WHERE id='$getid'");
    }

$squeryl = mysqli_query($con,"INSERT INTO `prj_orderdetail_aprrove`(`prod_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
  if($data == '1')
 {
echo '<script>location.href="view_orders.php"</script>';
}else{
  echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}
} 
 ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Order Details: Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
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

<!-- <script>
    $(document).ready(function() {
      $("#site_name").change(function() { 
        var site_id = $(this).val();
        var p_id = '<?php //echo $_GET['id'] ?>';
        if(site_id != "") {
          $.ajax({
            url:"view_material.php",
            data:{s_id:site_id, pid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vwmat").html(resp);
            }
          });
        } else {
          $("#vwmat").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->
<script>
    $(document).ready(function() {
      $("#site_named").change(function() { 
        var site_idm = $(this).val();
        var prj_id = '<?php echo $_GET['id'] ?>';
        if(site_idm != "") {
          $.ajax({
            url:"view_manpower.php",
            data:{s_id:site_idm, pid:prj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vwman").html(resp);
            }
          });
        } else {
          $("#vwman").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<!-- <script>
    $(document).ready(function() {
      $("#site_idc").change(function() { 
        var site_ide = $(this).val();
        var pr_id = '<?php //echo $_GET['id'] ?>';
        if(site_ide != "") {
          $.ajax({
            url:"view_consumption.php",
            data:{s_id:site_ide, pid:pr_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#consume").html(resp);
            }
          });
        } else {
          $("#consume").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->

<!-- To Fix table header -->
<style>
  th {
    background: white;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }
  
  .fxtbl thead tr {
    background: aliceblue;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }

  .focus:focus
    {
        background:black;
        color: white;
    }
    .focus{
      color: brown;
      text-decoration: none;
      font-size: 10px;
      font-weight: bolder;
      border-radius: 15px 50px;
      box-shadow: 3px 3px;
    }
    
    a:focus{
        color:green;
        font-size:11px;
        font-weight:bolder;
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
                         <center><h4 class="page-header" style="color: brown;">ORDER RECEIPT APPROVAL</h4></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
       		   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 
   
				<fieldset>
                    <legend>
                     
                      <h5>
                        <b>Order info:-</b>
                      </h5>
                      
                    </legend>	
				        <div class="container">
                            <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="pono">LOA/PO No: </label>
                                           <?php echo $fetch->pono; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="loa_date">LOA Date: </label>
                                        <?php 
                                          $loa = $fetch->loa_date;
                                          echo date('d-m-Y', strtotime($fetch->loa_date));
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="loa_date">Unit Cost: </label>
                                        <?php 
                                          $untc = $fetch->untc;
                                           echo"<b>Rs. " .number_format($untc)."</b>";
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                  <div class="form-group">
                                      <label for="award_value">Award Value: </label>
                                      <?php echo"<b>Rs. " .number_format($fetch->award_value)."</b>"; ?>
                                  </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="received_date">Received Date: </label>
                                    <?php
                                      $date = $fetch->received_date; 
                                      echo date('d-m-Y', strtotime($fetch->received_date));  
                                    ?>
                                  </div>
                                </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="close_date">Closure Date: </label>
                                  <?php
                                    $cdate = $fetch->close_date;
                                    echo date('d-m-Y', strtotime($fetch->close_date)); 
                                  ?>
                                </div>
                              </div>
                              
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="project_name">Project Name: </label>
                                    <b><?php echo $fetch->pname; ?></b>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="subprj">Sub Project: </label>
                                  <?php echo $fetch->spname; ?>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_name">Client Name: </label>
                                  <?php 
                                    $ntq = mysqli_query($con,"SELECT * FROM fin_customers WHERE id = '$fetch->client_name' ");
                                    $ft_qt = mysqli_fetch_object($ntq);
                                    if(isset($ft_qt->companynm)){
                                      echo $ft_qt->companynm; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_mail">Client Mail-ID: </label>
                                  <?php
                                    if(isset($ft_qt->cusmail)){
                                      echo $ft_qt->cusmail; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_contact">Client Phone No: </label>
                                  <?php
                                    if(isset($ft_qt->mobileno)){
                                      echo $ft_qt->mobileno; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_gst">Client GSTIN No: </label>
                                  <?php
                                    if(isset($ft_qt->gstin)){
                                      echo $ft_qt->gstin; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_pan">Client PAN No: </label>
                                  <?php
                                    if(isset($ft_qt->pan)){
                                      echo $ft_qt->pan;
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="client_address">Client Address: </label>
                                  <?php
                                    if(isset($ft_qt->biladd)){
                                      echo $ft_qt->biladd; 
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <label for="billing_details">Billing Details  : </label>
                                  <?php
                                    if(isset($ft_qt->biladd)){
                                      echo $ft_qt->biladd;
                                    }else{
                                      echo '';
                                    }
                                  ?>
                                </div>
                              </div>
                            </div>            
                        </div>
				</fieldset>


       
        <div class="accordion">
     
            <fieldset>
                    <legend><h5><b>Order Details info:-</b></h5></legend>

                    <!-- <div id="wrap"> -->
                      <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th>Sub Project Name</th>
                          <th>District</th>
                          <th>Block</th>
                          <th>Gramapanchayat</th>
                          <th>Village</th>
                          <th>Habitat</th>
                          <th>Quantity</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.* FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1' ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->spname; ?></td>
                                <td><?php echo $fetchs->distname; ?></td>
                                <td><?php echo $fetchs->blockname; ?></td>
                                <td><?php echo $fetchs->gpname; ?></td>
                                <td><?php echo $fetchs->villagename; ?></td>
                                <td><?php echo $fetchs->habitatname; ?></td>
                                <td><?php echo $fetchs->qty; ?></td>
                              </tr>
                            </tbody>
                        <?php
                          $i++; 
                          } ?>

                                <tr>
                                  <td colspan="7"><b>Total Quantity</b></td>
                                  <td colspan="1">
                                    <?php
                                    $prj = $_GET['id'];
                                      $results= mysqli_query($con,"SELECT SUM(x.qty) AS totalqty FROM prj_order_add x, `prj_order` y WHERE y.`id` = $prj AND x.`unique_id` = y.`unique_id`");
                                      $rowbase = mysqli_fetch_assoc($results); 
                                      $sums = $rowbase['totalqty'];
                                    ?>
                                      <h5><b></b><?php echo $sums." Nos"; ?></h5>
                                  </td>
                                  
                                </tr>
                    
                    </table>
                    <!-- </div> -->
        </fieldset>
         
        </div>
				
				<br><br>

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

               $get_appv = mysqli_query($con,"SELECT * FROM  prj_order where id='$id'");

               $appvstatus = mysqli_fetch_object($get_appv);
                $app_first  = $appvstatus->first_stage_aprrove;
              
            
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
      
         <table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from prj_orderdetail_aprrove where prod_id='$id'");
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
                           echo "<b style='color:red;'>Rejected</b>";
                      }
                  ?>    
                </td>
                <td><?=getEmpName($con,$ftchappv->approve_by)?></td>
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
        
                        
              
            </div>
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
