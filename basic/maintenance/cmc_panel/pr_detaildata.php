<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php'); 
error_reporting(0);

 // Workflow Notification ?>


<?php
      if(isset($_GET['p_id'])){
        $id = $_GET['p_id'];
        ?>
        <?php if(isset($_POST['approve']))
        {
             $id = $_GET['p_id'];
             $msge = $_POST['message_level'];
              $updated_by= $_SESSION['ERP_SESS_ID'];
          $created_on = date('Y-m-d ');
          if($_SESSION['ERP_SESS_ID'] == '89')
              {
                $sel=mysqli_query($con,"SELECT * FROM main_pr_req WHERE id='$id'");
                $mys=mysqli_fetch_object($sel);
                $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$mys->project_id."'  ");
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
          $update = mysqli_query($con,"UPDATE main_pr_req SET approval = '1',update_date = '$created_on', reject_by = '$updated_by' WHERE `id`='$id' AND status='1'");
           $insert = mysqli_query($con,"INSERT INTO main_approval_accept (`rel_id`,`status`,`approve_by`,`approve_dt`,`rej_message`) VALUES ('$id','1','89','$created_on','$msge')");
                   $last_id = mysqli_insert_id($con);
         $amount = "";
         $apprv_id =  $mys->placed_by;
         $created_id = "89" ;
         $msg = "This Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/cmc_procrument_details.php";
         sendWfnotification($con,$msg,$last_id,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);

        }
         else if($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12' || $_SESSION['ERP_SESS_ID'] == '42')
              {
                 $sel=mysqli_query($con,"SELECT * FROM main_pr_req WHERE id='$id'");
                $mys=mysqli_fetch_object($sel);
                 $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$mys->project_id."'  ");
          $efq=mysqli_fetch_object($eq);
          $prj_name=$efq->pname;
          $msge = $_POST['message_level'];
          $approve_id = $_SESSION['ERP_SESS_ID'];               
          $update_fnl = mysqli_query($con,"UPDATE `main_pr_req` SET `approval` = '2',`update_date` = '$created_on',`reject_by` = ' $approve_id' WHERE `id`='$id'AND `status`='1'");
          $inserti = mysqli_query($con,"INSERT INTO `main_approval_accept` (`rel_id`,`status`,`approve_by`,`approve_dt`,`rej_message`) VALUES ('$id','2','$approve_id','$created_on','$msge')");
         $amount = "";
         $apprv_id =  $mys->placed_by;
         $created_id = "1";
         $msg = "This Request is Final Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/cmc_procrument_details.php";
         sendWfnotification($con,$msg,$last_id,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);

        }
         

      if($update && $insert){
        $msg="Procurement request approved successfully";
       if(isset($_GET['ex']))
        {
           echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
        }
        else{
          echo '<script>location.href="cmc_procrument_details.php"</script>';
        }
      }
      else {
       $msgel="Unsuccessfull in approving procurement request...retry again";
      }
      
      if($update_fnl && $inserti){
            $msg="Procurement request approved successfully";
            // include_once('../../project/panel/Telegram/server/MainReqApvTlgrm.php'); // Telegram Notification
            if(isset($_GET['ex']))
            {
           echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
            }
            else{
                echo '<script>location.href="cmc_procrument_details.php"</script>';
            }
          }
          else {
           $msgel="Unsuccessfull in approving procurement request...retry again";
          }
      }
        if(isset($_POST['rjct']))
        {
              $id = $_GET['p_id'];
          $msge = $_POST['message_level'];
           $created_on = date('Y-m-d ');
           $updated_by = $_SESSION['ERP_SESS_ID'];
           $sel=mysqli_query($con,"SELECT * FROM main_pr_req WHERE id='$id'");
                $mys=mysqli_fetch_object($sel);
                  $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$mys->project_id."'  ");
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
           $update = mysqli_query($con,"UPDATE main_pr_req SET approval = '3',update_date = '$created_on',reject_by = '$updated_by' WHERE `id`='$id'AND status='1'");
           $insert = mysqli_query($con,"INSERT INTO main_approval_accept (`rel_id`,`status`,`approve_by`,`approve_dt`,`rej_message`) VALUES ('$id','3','$updated_by','$created_on','$msge')");
           if($update && $insert){
      $msgel="Procurement request rejected successfully";
      if(isset($_GET['ex']))
      {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
                echo '<script>location.href="cmc_procrument_details.php"</script>';
}
  }
  else {
       $msgel="Unsuccessfull in rejecting procurement request...retry again";
}
         $amount = "";
         $apprv_id =  $mys->placed_by;
         $created_id = "89,1,12,42";
         $msg = "This Request is Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/cmc_procrument_details.php";
         sendWfnotification($con,$msg,$last_id,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);

        }
        ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Procurement Form: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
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
                        <center><h4 class="page-header"> Maintenance Procurement Request Details</h4></center>
           
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                         
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
        <span style="float:right;">
          <?php
          if(!isset($_GET['ex']))
          {
          ?>
          <button onClick='javascript:location.href="cmc_procrument_details.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To Previous Page</button>
          <?php
        }
        else{
          ?>
            <button onClick='javascript:location.href="../../approvals/pendingapprovals.php"' class="btn btn-warning btn-xs" style="font-weight: bold; ">Back To Previous Page</button>
          <?php
        }
        ?>
        </span> 
      <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                   <!-- <?php if(isset($_GET['msger'])) { 
                   $msg = $_GET['msger'];
                  echo "<i style=color:#D71313;>".$msg."</i>";
                   } ?> -->
                 </div>
                 <?php
                    $query = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE  id ='$id'");
                   //echo "SELECT * FROM `main_pr_req` WHERE  id ='$id'";
                    $fetch = mysqli_fetch_object($query);
                    ?>
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
           
              <fieldset>
                    <legend>Information:</legend>
                    <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Organisation:</label>
                         <?php if(mysqli_num_rows($query) > 0)
                          {
                             $org = mysqli_query($con,"SELECT organisation FROM `prj_organisation` WHERE `id`= '$fetch->org'AND status='1'");
                         $fetch_orj = mysqli_fetch_object($org);
                         echo $fetch_orj->organisation; 
                         } ?>
                      </div>
                  </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Request No:</label>
                         <?php if(mysqli_num_rows($query) > 0) {echo $fetch->cmcpr_no;} ?>
                      </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Project:</label>
                         <?php if(mysqli_num_rows($query) > 0) {
                           $project = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`= '$fetch->project_id'AND status='1'");
                         $fetch_prj = mysqli_fetch_object($project);
                         echo $fetch_prj->pname;
                         } ?>
                      </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Sub Project:</label>
                         <?php if(mysqli_num_rows($query) > 0) {
                          $sub_project = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`= '$fetch->subprj_id'AND status='1'");
                           $fetch_subprj = mysqli_fetch_object($sub_project);
                           echo $fetch_subprj->spname;
                         } ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Placed By:</label>
                         <?php if(mysqli_num_rows($query) > 0) {
                          $name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`= '$fetch->placed_by'AND status='1'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                         } ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Request Date:</label>
                         <?php if(mysqli_num_rows($query) > 0) {echo $fetch->present_date;} ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Shipping Address:</label>
                         <?php if(mysqli_num_rows($query) > 0) {echo $fetch->shipping;} ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Contact Person:</label>
                         <?php if(mysqli_num_rows($query) > 0) { $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->contact_person'AND status='1'");
                           $fetch_name = mysqli_fetch_object($name);
                           echo $fetch_name->fullname;
                           //echo md5("surya@123");
                         } ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Contact Number:</label>
                         <?php if(mysqli_num_rows($query) > 0) {echo $fetch->contact_no;} ?>
                      </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">CMC Request Message:</label>
                         <?php if(mysqli_num_rows($query) > 0) {echo $fetch->message;} ?>
                      </div>
                  </div>
                </fieldset>
  <fieldset>
               <legend><h5><b>Materials:</b></h5></legend>
               
                <div class="border-bottom col-lg-12">
               <table class="table table-striped">
                    <thead> 
                        <tr> 
                           <th >Slno</th>
                            <th >Material</th>
                            <th>Description</th>
                            <th>UOM</th>
                            <th>HSN</th>
                            <th>QTY</th>
                            <th>LPP Rate</th>
                            <th>Amount</th>
                            
                        </tr> 
                    </thead>
                <tbody>
            <?php
                $query1 = mysqli_query($con,"SELECT * FROM `main_pr_req_detail` WHERE `rel_id` = '$id'");
                 $i=1;
                 $sum=0;
                 $ttl_amt=0;
                  while ($ftch_req = mysqli_fetch_object($query1))
                  {
                    ?>
                   <tr>
                    <td  ><?php echo $i; ?></td>
                    <td >
                     <?php 
                     if(mysqli_num_rows($query1)>0)
                     {
                     $material = mysqli_query($con,"SELECT material_name FROM `prj_material` WHERE `id` = '$ftch_req->material'AND status='1'");
                     $fetch_mat = mysqli_fetch_object($material);
                     echo $fetch_mat->material_name;
                     }
                     ?>
                       
                     </td>
                    <td><?php if(mysqli_num_rows($query1)>0){
                      echo $ftch_req->description ;
                    } ?></td>
                    <td><?php if(mysqli_num_rows($query1)>0){
                      echo $ftch_req->uom ;
                    } ?></td>
                    <td><?php if(mysqli_num_rows($query1)>0){
                      echo $ftch_req->hsn ;
                    } ?></td>
                    <td><?php if(mysqli_num_rows($query1)>0){
                      echo $qty=$ftch_req->qty ;
                    } ?></td>
                    <td>
                        <?php
                        $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftch_req->material' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftch_req->material' ) as L  ORDER BY L.created_on DESC ");  
                        if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                           $fetchp2=mysqli_fetch_object($mtrl_fetch);
                           $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftch_req->material' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftch_req->material'");
                        if($rww = mysqli_num_rows($rate_ft) > 0){
                           $rt=mysqli_fetch_object($rate_ft);
                            $rat=$rt->rate;
                           echo " " .number_format($rat,2);
                            $sum=$sum+$rt->rate;

                        }else{
                            $rat=0;
                            echo"NA";
                        }
                        }
                        ?>
                        
                </td>
                <td>
                    <?php $amt=$qty*$rat;
                     echo " " .number_format($amt,2);
                          $ttl_amt=$ttl_amt+($qty*$rat)

                    ?>
                </td>

                  </tr>
                    
                  
                 <?php
                 $i++;
                }

                  ?>

                  </tbody>
                </table>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-8"></div>
                <div class="col-lg-2">

                     <p class="float-right mt-1" style=" #aaa8a8; width: 65%;"><b>Total LPP:</b><?php  echo " Rs." .number_format($sum,2); ?></p>
                </div>
                <div class="col-lg-2">

                     <p class="float-right mt-1" style=" #aaa8a8; width: 65%;"><b>Total Amount:</b><?php  echo " Rs." .number_format($ttl_amt,2); ?></p>
                </div>
              </div>
              
                
            </fieldset>
             <fieldset>
             <div class="col-lg-12">
                  <div id="msg_box"></div>
                </div>
            <?php
            if(mysqli_num_rows($query) > 0)
            {
  if($fetch->approval == '0' && $_SESSION['ERP_SESS_ID'] == '89')
            
            {
            ?>
           <div class="col-lg-12">
              <form method="post" action="">
                
          <textarea name="message_level" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>
              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
              <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="rjct" type="submit">REJECT</button>

          </form>
    
            </div>
             <?php
           }
           else if($fetch->approval == '1' && ($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12' || $_SESSION['ERP_SESS_ID'] == '42'))
           {
            ?>
            <div class="col-lg-12">
              <form method="post" action="">
                
          <textarea name="message_level" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>
              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
              <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="rjct" type="submit">REJECT</button>

          </form>
    
            </div>
             <?php
           }

           }
               
            ?>
             
</fieldset>
             <fieldset>
               
               <legend><h5><b>Status Details:</b></h5></legend>
               
                <div class="col-lg-12">
               <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                               <th >Slno</th>
                                                <th >Status</th>
                                                <th>Approved By</th>
                                                <th>Approved Date</th>
                                                <th>Message</th>

                                            </tr> 
                                        </thead>
                                        <tbody>
                                          <?php
                         $approve = mysqli_query($con,"SELECT * FROM `main_approval_accept` WHERE  rel_id ='$id'");
                                            $k=1;
                                         while($fetch_approval_data = mysqli_fetch_object($approve))
                                         {
                                            ?>
                                            <tr>
                                            <td><?php echo $k;?></td>
                                            <td>
 <?php 
                  if($fetch_approval_data->status == '0'){
                       echo "<b style='color:orange;'>Raised</b>";
                       }
                  if($fetch_approval_data->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                       if($fetch_approval_data->status == '1'){
                       echo "<b style='color:#19c2d3;'>Passed</b>";
                       }
                    if($fetch_approval_data->status == '3'){
                           echo "<b style='color:#4112b3;'>Rejected</b>";
                      }
                  ?>    

                                </td>
                                         
                                                <?php
                                                // echo "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch_approval_data->approve_by."'";exit;
                 $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch_approval_data->approve_by."'");
                            $fetch_approve=mysqli_fetch_object($dpr_by);
                            // echo $fetch_dpr_by->fullname;
                            ?>
                <td><?php echo $fetch_approve->fullname;?></td>
                                           
                                             <td><?php echo $fetch_approval_data->approve_dt ; ?></td>
                                         <td><?php echo $fetch_approval_data->rej_message;?></td>

                                          </tr>
                                            <?php
                                            $k++;
                                            } 
                                          
                                         
                                        
                                          ?>

                  </tbody>
                </table>
              </div>
              
                
                
            </fieldset>
        
                     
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
<?php
      }
      ?>