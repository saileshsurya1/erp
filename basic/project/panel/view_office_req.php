<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
$prsnid = $_SESSION['ERP_SESS_ID'];
if(isset($_POST['approve'])){
     $uid = $_GET['uni_id'];
    $approve_date = date('Y-m-d H:i:s');
    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
// $appupd = mysqli_query($con,"INSERT INTO prj_req_approval(unique_id,reqno,approve,approved_by,approval_date,created_on,status,reason) VALUES ('$uid','$r_no', '1', '$prsnid','$approve_date','$approve_date','1','$dtls_msg')");

     $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '1', `approved_by` = $prsnid, `approval_date` = '$approve_date',`reason`='$dtls_msg' WHERE `unique_id` =".$uid);
    if(($_GET['ex']=='1'))
            { 
              echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';   
            }
   else{
    echo '<script>location.href="ofc_req_approve.php"
     </script>'; 
   }
  }
  if(isset($_POST['reject']))
{
  $getid = $_GET['uni_id'];
 $approve_date = date('Y-m-d H:i:s');

        $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
        //$appupd = mysqli_query($con,"INSERT INTO prj_req_approval(unique_id,reqno,approve,approved_by,approval_date,created_on,status,reason) VALUES ('$uid','$r_no', '2', '$prsnid', '$approve_date','$approve_date','1','$dtls_msg')");

        $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '2', `approved_by` = $prsnid,`approval_date` = '$approve_date' ,`reason`='$dtls_msg' WHERE `unique_id` =".$getid);
        $delsite = mysqli_query($con,"UPDATE FROM `prj_requisition_sites` SET `status` = '1' WHERE `unique_id` = '$getid'");
        $delsite1 = mysqli_query($con,"UPDATE FROM `prj_requisition` SET `status` = '2' WHERE `unique_id` = '$getid'");
        $delsite2 = mysqli_query($con,"UPDATE FROM `prj_requisition_bom` SET `status` = '2' WHERE `unique_id` = '$getid'");
if(($_GET['ex']=='1'))
            { 
              echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';   
            }
   else{
    echo '<script>location.href="ofc_req_approve.php"
     </script>'; 
   }

} 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Requisition Approval Details: Suryam Group</title>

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
                        <center><h4 class="page-header" style="color: brown;"> OFFICE REQUISITION DETAILS</h4></center>
                    </div>
                    <!-- /.col-lg-12 -->
                    <span style="float:right;">
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                      <!--<button onClick='javascript:location.href = "req_approve.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>-->
                    </span>
                </div>
                <?php 
                $id=$_GET['id'];
                $uniqueid=$_GET['uni_id'];
                $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,b.`sub_bms`, c.`fullname` FROM `prj_requisition` x , `prj_project` y, `prj_subproject` z, `prj_sub_bms` b, `mstr_emp` c WHERE x.id = $id AND x.sp_id = z.id AND x.sub_work = b.id AND x.req_person = c.id AND x.status='1' ");
                $fetch = mysqli_fetch_object($sql_fetch);
              ?>
            <fieldset>
                      <legend><h5><b>Requisition Details:-</b></h5></legend>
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
                                <label for="sub_work">Sub Work: </label>
                                   <?php echo $fetch->sub_bms; ?>
                            </div>
                        </div>
                        
                        <div class="col-lg-3">
                          <div class="form-group">
                              <label for="billing">Billing Address: </label>
                                <?php echo $fetch->billing_address; ?>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                              <label for="shipping">Shipping Adress: </label>
                                <?php echo $fetch->shipping_address; ?>
                          </div>
                        </div>            
                      </div>

                      <div class="col-lg-12">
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
                      <?php
                        $rqid = $_GET['id'];
                        $rqf = mysqli_query($con,"SELECT project_type FROM prj_requisition WHERE id = $rqid ");
                        $ftrq = mysqli_fetch_object($rqf);
                        if($ftrq->project_type == 'EPC'){ 
                      ?>
                      <h6><b>Site Name:</b> </h6><br>
                      <?php
                        $gid = $_GET['id'];
                        $st = mysqli_query($con,"SELECT y.`site_name` FROM `prj_requisition` x, `prj_requisition_sites` y WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` ");
                        $ko = 1;
                        while($ftcst = mysqli_fetch_object($st)){
                          echo $ko.") " . $ftcst->site_name;echo "<br>";
                          $ko++;
                        }
                      ?>

                    <?php } ?>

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
                          $sql_fetchm = mysqli_query($con,"SELECT x.*,y.*,z.sub_bms,b.fullname, c.material_name as mname,SUM(y.final_qty) as fnl, SUM(y.total_amnt) as tlamt, SUM(y.total_gst) as tlgst, SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.id= $id AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND d.approve = '0' AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1' GROUP BY(mname)");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr id="vwreq">
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->mname)){ 
                                        echo $fetchm->mname; 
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
                                  $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.id= $id AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
                                  $fct = mysqli_fetch_object($sql_fetchm);
                                  echo $fct->tlvlu;
                                ?>
                              </b>
                              </td>

                            </tr>
                          </table>
                        </fieldset>
                        <?php
                      $get_appv = mysqli_query($con,"SELECT x.*,y.*,z.* FROM prj_requisition x,prj_requisition_bom y,prj_req_approval z where x.id='$id' AND x.unique_id=y.unique_id AND x.unique_id=z.unique_id");
                      $appvstatus = mysqli_fetch_object($get_appv);
                      $app_first  = $appvstatus->approve;
                       if($app_first==0)
                            {
                              $appfirstid=array('1','12','42');
                            }
                                if((in_array($prsnid,$appfirstid) && $app_first==0) ){
                                  ?>
                        <div class="col-sm-12">
                            <div class="row">
                              <div class="col-sm-7">
                                  <ul class="nav nav-tabs tabtop">
                                      <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>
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
                                       <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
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
  <?php
                                }



                      ?>
                        <table class="table table-bordered table-hover table-responsive">
                                  <tbody>
                                   <tr id="disp1">
                                        <th>Sl. No</th>
                                        <th>Status</th>
                                        <th>By</th>
                                        <th>Date</th>
                                        <th>Messgae</th>  
                                   </tr>
                                <?php 
                                    $resultapp = mysqli_query($con,"SELECT x.*,y.*,z.*,z.approve FROM prj_requisition x,prj_requisition_bom y,prj_req_approval z where x.id='$id' AND x.unique_id=y.unique_id AND x.unique_id=z.unique_id GROUP BY x.id");
                                    $a=1;
                                    while($ftchappv = mysqli_fetch_object($resultapp)){
                                ?>
                                      <tr>
                                           <td><?=$a;?></td>
                                           <td> 
                                              <?php 
                                                      if($ftchappv->approve == '0'){
                                                           echo "<b style='color:orange;'>Raised</b>";
                                                           }
                                                      if($ftchappv->approve == '1'){
                                                             echo "<b style='color:green;'>Approved</b>";
                                                             }
                                                            if($ftchappv->approve == '2'){
                                                            echo "<b style='color:orange;'>Reject</b>";
                                                            }
                                                          
                                                ?>    
                                           </td>
                                        <?php
                                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftchappv->approved_by."' ");
                                                  $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                                        ?>
                                            <td><?=$fetch_dpr_by->fullname;?></td>
                                            <td><?=$ftchappv->approval_date;?></td>
                                            <td><?=$ftchappv->reason;?></td>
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
