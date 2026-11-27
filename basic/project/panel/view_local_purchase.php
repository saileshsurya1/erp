<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('function.php');
?>
 <?php require_once('../../workflownotif.php'); ?>


<?php
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){

     $getid = $_GET['id'];
   
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE prj_local_purchase SET first_stage_aprrove='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
     //Notification added
        $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_local_purchase` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
          $fetch = mysqli_fetch_object($sql_fetch);

        $reqno=$fetch->reqno;
        $req_date=$fetch->req_date;
        $placed_by=$fetch->placed_by;

        $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
        $ress = mysqli_query($con,$new);
        $rows = mysqli_fetch_assoc($ress);
        $proj_nm =$rows['pname'];
        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is pending for Second stage approval & First stage approval by :".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'','1',"project/panel/local_purchase_list.php",$apv_id);

echo '<script>location.href="local_purchase_list.php"</script>';
  

  } 

 if(isset($_POST['sec_approve'])){

     $getid = $_GET['id'];

    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE prj_local_purchase SET second_stage_aprrove='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
     //Notification added
        $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_local_purchase` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
          $fetch = mysqli_fetch_object($sql_fetch);

        $reqno=$fetch->reqno;
        $req_date=$fetch->req_date;
        $placed_by=$fetch->placed_by;

        $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
        $ress = mysqli_query($con,$new);
        $rows = mysqli_fetch_assoc($ress);
        $proj_nm =$rows['pname'];
        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/local_purchase_list.php",$apv_id);
   echo '<script>location.href="local_purchase_list.php"</script>';
  
 }


if(isset($_POST['reject']))
{
  $getid = $_GET['id'];

 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

     $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_local_purchase` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
      $fetch = mysqli_fetch_object($sql_fetch);
      $reqno=$fetch->reqno;
      $req_date=$fetch->req_date;
      $placed_by=$fetch->placed_by;
      $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
        $ress = mysqli_query($con,$new);
        $rows = mysqli_fetch_assoc($ress);
        $proj_nm =$rows['pname'];
        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);


  if($_SESSION['ERP_SESS_ID'] == '90' || $_SESSION['ERP_SESS_ID'] == '615' || $_SESSION['ERP_SESS_ID'] == '624') {   


  mysqli_query($con,"UPDATE prj_local_purchase SET first_stage_aprrove='3' WHERE id='$getid'");
  //Notification

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Rejected at First stage Rejected by:".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/local_purchase_list.php",$apv_id);

     }elseif ($_SESSION['ERP_SESS_ID'] == '1') {

    mysqli_query($con,"UPDATE prj_local_purchase SET second_stage_aprrove='3' WHERE id='$getid'");

    //Notification

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Rejected at Second stage Rejected by:".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/local_purchase_list.php",$apv_id);
    } 

  $squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
   echo '<script>location.href="local_purchase_list.php"</script>';
}


if(isset($_POST['recheck']))
{

  $getid = $_GET['id'];

  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

     $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_local_purchase` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
      $fetch = mysqli_fetch_object($sql_fetch);
      $reqno=$fetch->reqno;
      $req_date=$fetch->req_date;
      $placed_by=$fetch->placed_by;
      $new = "SELECT x.*, y.`pname`,y.`ptype` FROM `prj_order` x, `prj_project` y WHERE x.`id` = '$fetch->project_name' AND x.`project_name` = y.`id` AND x.`status` ='1' ";
        $ress = mysqli_query($con,$new);
        $rows = mysqli_fetch_assoc($ress);
        $proj_nm =$rows['pname'];
        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$fetch->sp_id);


    if($_SESSION['ERP_SESS_ID'] == '90' || $_SESSION['ERP_SESS_ID'] == '615' || $_SESSION['ERP_SESS_ID'] == '624') {   

  mysqli_query($con,"UPDATE prj_local_purchase SET first_stage_aprrove='2' WHERE id='$getid'");

  //Notification

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Recheck at First stage Recheck by:".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/local_purchase_list.php",$apv_id);

     }elseif ($_SESSION['ERP_SESS_ID'] == '1') {

    mysqli_query($con,"UPDATE prj_local_purchase SET second_stage_aprrove='2' WHERE id='$getid'");

    //Notification

        $notmsg = "Local Purchase For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $reqno. " and Req date:".$req_date." is Recheck at Second stage Recheck by:".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/local_purchase_list.php",$apv_id);
    }

$squeryl = mysqli_query($con,"INSERT INTO `prj_local_purchase_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
   echo '<script>location.href="local_purchase_list.php"</script>';
} 
 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Local Purchase Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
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
                        <h5 class="page-header" style="color: brown;">LOCAL PURCHASE DETAILS
                          <!-- /.col-lg-12 -->
                        <span style="float:right;">
                          <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                        </span>
                        </h5>
                    </div>
                    <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`, c.`fullname` FROM `prj_local_purchase` x , `prj_project` y, `prj_subproject` z, `mstr_emp` c WHERE x.id = $id AND x.sp_id = z.id  AND x.req_person = c.id AND x.status='1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?> 
                    
                    <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="pono">Req No: </label>
                                           <?php echo $fetch->reqno; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="req_date">Req Date: </label>
                                        <?php echo $fetch->req_date; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="pname">Project: </label>
                                        <?php
                                          if($fetch->project_type == 'EPC'){
                                            $prj = mysqli_query($con,"SELECT y.pname FROM prj_order x, prj_project y WHERE x.id = '$fetch->project_name' AND x.`project_name` = y.id ");
                                            $ftpr = mysqli_fetch_object($prj);

                                          }else{
                                            $prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id = '$fetch->project_name' ");
                                            $ftpr = mysqli_fetch_object($prj);
                                          }

                                          echo $ftpr->pname; 
                                
                                        ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="spname">Sub Project: </label>
                                        <?php echo $fetch->spname; ?>
                                  </div>
                                </div>            
                              </div>

                              

                              <div class="col-lg-12">
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="spname">Organisation: </label>
                                        <?php echo getOrgName($con,$fetch->org_id); ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="contactp">Contact Person: </label>
                                           <?php echo $fetch->fullname; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="contactn">Contact No: </label>
                                        <?php echo $fetch->req_phone; ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="reqadd">Contact Address: </label>
                                        <?php echo $fetch->req_address; ?>
                                  </div>
                                </div>            
                              </div>
                               <div class="col-lg-12">
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="spname">Attachment: </label>
                                        <a href="uploads/local_pur/<?php echo $fetch->loc_attach; ?>"><?php echo $fetch->loc_attach; ?></a>
                                  </div>
                                </div>
                              </div>
                    
                </div>

            <fieldset>
                      <legend><h5><b> Material Details:-</b></h5></legend>
                      
                      <?php
                        $rqid = $_GET['id'];
                        $rqf = mysqli_query($con,"SELECT project_type FROM prj_local_purchase WHERE id = $rqid ");
                        $ftrq = mysqli_fetch_object($rqf);
                        ?>

                      <table class="table table-bordered table-hover" style="margin-top: 10px;">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Specs</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>GST %</th>
                            <th>Total GST</th>
                            <th>Total Value</th>
                          </tr>
                        </thead>

                        <?php   
                          $id = $_GET['id'];
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,b.fullname, SUM(y.final_qty) as fnl, SUM(y.total_amnt) as tlamt, SUM(y.total_gst) as tlgst, SUM(y.total_value) as tlvlu FROM `prj_local_purchase` x, `prj_local_purchase_matrl` y, `mstr_emp` b WHERE x.id= $id AND x.unique_id = y.unique_id  AND x.req_person = b.id  AND x.status='1' GROUP BY(material_name)");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr id="show_sitelist<?php echo $i; ?>">
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->material_name)){ 
                                        echo $fetchm->material_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->uom)){ 
                                        echo $fetchm->uom; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->specs)){ 
                                        echo $fetchm->specs; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->fnl)) { 
                                      echo $fetchm->fnl." ".$fetchm->uom; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->unit_price)) { 
                                      echo $fetchm->unit_price; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->tlamt)) { 
                                      echo $fetchm->tlamt; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->gst)) { 
                                      echo $fetchm->gst. " %"; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->tlgst)) { 
                                      echo $fetchm->tlgst; } 
                                    ?>
                                  </td>
                                  <td id="vlu">
                                    <?php 
                                      if (isset($fetchm->tlvlu)) { 
                                        echo $fetchm->tlvlu; 



                                    } 
                                    ?>
                                  </td>
                                </tr>
                                

                              </tbody>
                              
                            <?php
                              $i++; 
                            } ?>

                            

                            <tr>
                              <td><b>Total</b></td>
                              <td colspan="8"></td>
                              <td>
                                <b>
                                <?php
                                  $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_local_purchase` x, `prj_local_purchase_matrl` y, `mstr_emp` b WHERE x.id= $id AND x.unique_id = y.unique_id  AND x.req_person = b.id  AND x.status='1'");
                                  $fct = mysqli_fetch_object($sql_fetchm);
                                  echo $fct->tlvlu;
                                ?>
                              </b>
                              </td>

                            </tr>
                          </table>
                        </fieldset>
          

        
        
        <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM prj_local_purchase where id='$id'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->first_stage_aprrove;
        $app_second  = $appvstatus->second_stage_aprrove;
        if($app_first==0)
        {
          $appfirstid=array('90','615','624');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('90','615','624');
          $appsecondid=array('1');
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
                 <textarea  class="form-control" name="reas" required=""> </textarea>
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
                
                 <textarea  class="form-control" name="reas" required=""> </textarea>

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
            $resultapp = mysqli_query($con,"SELECT * from prj_local_purchase_aprrove where prjm_id='$id'");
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
                   if($ftchappv->status == '5'){
                           echo "<b style='color:orange;'>Updated</b>";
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
