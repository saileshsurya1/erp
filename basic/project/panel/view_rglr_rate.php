<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../workflownotif.php');
error_reporting(0); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: view_rate.php <self page name>
# About Page: This page is used to view the raised Vendor rate request.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Snigdha Surachita Tripathy
# Modification Date: 2022-11-28

# Linked Page(s): 
# Database Tables: prj_rglr_rqst_archive

-->

<?php

  $prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){
     // $clientid = $_GET['client'];
    $bms_id = $_POST["bms_id"];
    $getid = $_GET['id'];
    $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
   $sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.`prj_id` = a.`id` AND y.`subprj_id`=b.`id`");
  $data=mysqli_fetch_object($sqls);
   $mypro = $data->pname;
    $mypros = $data->spname;

    mysqli_query($con,"UPDATE prj_rate_rqst_regular SET `stg1_approve`='1',`stg1_approved_by`=$prsnid WHERE id='$getid'");
    $squeryl = mysqli_query($con,"INSERT INTO `prj_rglrraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
       
         $amount = "";
         $apprv_id =  $data->created_by;
         $created_id =$prsnid ;
         $main_apprv_id ='1';

         $msg = "This Regular Vendor Rate Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $mypro  ." and Subproject ". $mypros  ;
                  $msggs = "This Vendor Rate Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ."  And Pending For 2nd Stage Approval for Project ". $mypro  ." and Subproject ". $mypros  ;

         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "project/panel/vw_regular_vendor_request.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
                  sendWfnotification($con,$msggs,$getid,"Approve Message","",$amount,$main_apprv_id,$page_url,$created_id);

if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="vw_regular_vendor_request.php"</script>';

  }    

  } 

 if(isset($_POST['sec_approve'])){

 // $clientid = $_GET['client'];

     $getid = $_GET['id'];    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 $sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.`prj_id` = a.`id` AND y.`subprj_id`=b.`id`");
  $data=mysqli_fetch_object($sqls);
   $mypro = $data->pname;
    $mypros = $data->spname;

    mysqli_query($con,"UPDATE prj_rate_rqst_regular SET `stg2_approve`='1',`stg2_approved_by`=$prsnid WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_rglrraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This Regular Vendor Rate Request is 2nd Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro ." and Subproject ". $mypros  ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "project/panel/vw_regular_vendor_request.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="vw_regular_vendor_request.php"</script>';

  }    
 }


if(isset($_POST['reject']))
{
 // $clientid = $_GET['client'];

     $getid = $_GET['id'];
 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 
  if($_SESSION['ERP_SESS_ID'] == '82') {   
// echo "UPDATE prj_rate_rqst_regular SET stg1_approve='3',`stg1_approved_by`=$prsnid WHERE id='$getid'";exit;
  mysqli_query($con,"UPDATE prj_rate_rqst_regular SET stg1_approve='3',`stg1_approved_by`=$prsnid WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '1') {

    mysqli_query($con,"UPDATE prj_rate_rqst_regular SET stg2_approve='3',`stg2_approved_by`=$prsnid WHERE id='$getid'");
    } 
 $sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.prj_id = a.id AND y.subprj_id=b.id");
  $data=mysqli_fetch_object($sqls);
   $mypro = $data->pname;
    $mypros = $data->spname;

  $squeryl = mysqli_query($con,"INSERT INTO `prj_rglrraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
  
         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This Regular Vendor Rate Request is Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro ." and Subproject ". $mypros ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "project/panel/vw_regular_vendor_request.php";
         sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="vw_regular_vendor_request.php"</script>';

  }  }


if(isset($_POST['recheck']))
{
 $getid = $_GET['id'];
 $approve_date = date('Y-m-d H:i:s');
$dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 if($_SESSION['ERP_SESS_ID'] == '82') {   
mysqli_query($con,"UPDATE prj_rate_rqst_regular SET stg1_approve='2',`stg1_approved_by`=$prsnid WHERE id='$getid'");
}elseif ($_SESSION['ERP_SESS_ID'] == '1') {

    mysqli_query($con,"UPDATE prj_rate_rqst_regular SET `stg2_approve`='2',`stg2_approved_by`='$prsnid' WHERE id='$getid'");
    }
 $sqls = mysqli_query($con,"SELECT y.*,z.*,a.`pname`,b.`spname` FROM `prj_rate_rqst_regular` y, `prj_rglr_rqst` z,`prj_subproject` b ,`prj_project` a WHERE  z.`unique_id`=y.`unique_id` AND y.`prj_id` = a.`id` AND y.`subprj_id`=b.`id`");
  $data=mysqli_fetch_object($sqls);
   $mypro = $data->pname;
    $mypros = $data->spname;
 
$squeryl = mysqli_query($con,"INSERT INTO `prj_rglrraterqst_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");

         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This Regular Vendor Rate Request is Rechecked by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro ." and Subproject ". $mypros ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "project/panel/vw_regular_vendor_request.php";
         sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="vw_regular_vendor_request.php"</script>';

  }  }   
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Rate Request Details: Suryam Group</title>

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
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>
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
                        <h4 class="page-header" style="color: brown;"><b>VENDORWISE RATE REQUEST DETAILS</b></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

       <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_regular` WHERE id = $id AND status='1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>        
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
        <span style="float:right;">
           <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
        </span> 
        <fieldset>
          <legend>
            <h5>
              <b>Vendor Rate Request Details:-</b>
            </h5><br>
          </legend> 
            <div class="col-lg-12">
                <div class="col-lg-4">              
                  <div class="form-group">
                      <label for="spid">Project Name: </label>
                        <?php 
                        // echo "SELECT z.`pname` FROM `prj_rate_rqst_regular` y, `prj_project` z WHERE y.`unique_id` = $fetch->unique_id AND y.prj_id = z.id AND z.status='1'";exit;
                          $sql_fetchss = mysqli_query($con,"SELECT z.`pname`,z.`id` FROM `prj_rate_rqst_regular` y, `prj_project` z WHERE y.`unique_id` = $fetch->unique_id AND y.prj_id = z.id AND z.status='1' GROUP BY y.`unique_id`");
                          $l = 1;
                            while($fetchss = mysqli_fetch_object($sql_fetchss)){
                              $pid=$fetchss->id;
                              
                              echo $l.") ".$fetchss->pname. "</br>";
                              $l++;
                            }
                        ?>
                  </div>
              </div> 
              <div class="col-lg-4">              
                  <div class="form-group">
                      <label for="spid">Sub Project Name: </label>
                        <?php 
                          $sql_fetchs = mysqli_query($con,"SELECT z.`spname` FROM `prj_rate_rqst_regular` y, `prj_subproject` z WHERE y.`unique_id` = $fetch->unique_id AND y.subprj_id = z.id AND z.status='1' GROUP BY y.`unique_id` ");
                          $k = 1;
                            while($fetchs = mysqli_fetch_object($sql_fetchs)){
                                $spide=$fetchs->id;
                              echo $k.") ".$fetchs->spname. "</br>";
                              $k++;
                            }
                        ?>
                  </div>
              </div> 
              <div class="col-lg-4">              
                  <div class="form-group">
                      <label for="spid">Vendor Name: </label>
                        <?php 
                        // echo "SELECT z.`pname` FROM `prj_rate_rqst_regular` y, `prj_project` z WHERE y.`unique_id` = $fetch->unique_id AND y.prj_id = z.id AND z.status='1'";exit;
                          $vsql_fetchss = mysqli_query($con,"SELECT z.`vendor_name`,z.`id` FROM `prj_rate_rqst_regular` y, `prj_vendor` z WHERE y.`unique_id` = $fetch->unique_id AND y.`v_name` = z.`id` AND z.vendor_status='1' GROUP BY y.`unique_id`");
                          $l = 1;
                            while($vfetchss = mysqli_fetch_object($vsql_fetchss)){
                              $vid=$vfetchss->id;
                              
                              echo $l.") ".$vfetchss->vendor_name. "</br>";
                              $l++;
                            }
                        ?>
                  </div>
              </div> 
              </div>
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Work Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                           <th>Sl. No</th>
                            <th>BMS</th>
                            <th>SUBBMS</th>
                            <th>Work Desc</th>
                            <th>UOM</th>
                            <th>Unit Quantity</th>
                            <th>Unit Rate</th>
                            <th>GST %</th>
                            <th>GST Value</th>
                            <th>Total Value</th>
                            <th>BOM Rate</th>
                            <th>BOM Amount</th>
                            <th>Profit&Loss</th>
                            <th>Regular Rate</th>
                            <th>Regular Amount</th>
                            <th>Regular P&L</th>
                            
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                        $sql_fetchwrk = mysqli_query($con,"SELECT x.* ,x.id as sbms_id,y.* ,a.*,b.* FROM `prj_sub_bms` x,`prj_bms_work_mstr` y,`prj_rate_rqst_regular` a,`prj_rglr_rqst` b WHERE  x.`bms_type` = 'Work' AND y.`id`=x.`main_bms_id` AND a.`unique_id`=b.`unique_id` AND a.`unique_id`='$fetch->unique_id' AND x.`id`=b.`subbms_id` AND y.`id`=b.`bms_id` AND a.`id`='$id'  ORDER BY x.`id`");

                        $i = 1;

                        while ($fetchwrk = mysqli_fetch_object($sql_fetchwrk)) { 
                              $sbms=$fetchwrk->sbms_id;
                            ?>
                           
                            
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchwrk->bms_work; ?></td>
                                <td><?php echo $fetchwrk->sub_bms; ?></td>
                                <td><?php echo $fetchwrk->wrk_desc; ?></td>
                                <td><?php echo $fetchwrk->uom; ?></td>
                                <td><?php echo $fetchwrk->qty; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->unit_rate; ?></td>
                                <td><?php echo $fetchwrk->cgst." %"; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->gst_value; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->total_value; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->bom_rate; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->bom_amt; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->prolo; ?></td> 
                                <td><?php echo "Rs. ".$fetchwrk->rglr_rate; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->rglr_amt; ?></td>
                                <td><?php echo "Rs. ".$fetchwrk->rglrpl; ?></td> 
                              </tr>
                            

<script>
  // This Script is Dynamic Hide/Show for "Revise" Table.
  $(document).ready(function(){
    $("#showdetail<?php echo $fetchwrk->id; ?>").hide();

    $("#revise<?php echo $fetchwrk->id; ?>").click(function(){
      $("#showdetail<?php echo $fetchwrk->id; ?>").toggle();
    });

    // $("#closediv<?php echo $fetchwrk->id; ?>").click(function(){
    //   $("#showdetail<?php echo $fetchwrk->id; ?>").hide();
    // });
  });
</script>
      <?php
        $i++; 
        } ?>
</tbody>
</table>
        </fieldset><br><br>
        <fieldset>
            <div class="col-lg-12"> 
              <div class="col-lg-6">
                <div class="form-group">
                    <label for="spname"><b>TERMS AND CONDITIONS: </b></label>
                      <?php echo $fetch->terms; ?>
                </div>
              </div>  
                       
            </div>
        </fieldset><br>

  <?php if(isset($_GET['id'])){ ?>


                      <div class="col-lg-12" style="border: 3px double #9d4242;padding: 15px;border-radius: 5px 30px;">

            <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_regular` where id='$id'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->stg1_approve;
        $app_second  = $appvstatus->stg2_approve;
        $created_by  = $appvstatus->created_by;

        if($app_first==0)
        {
          $appfirstid=array('82');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('82');
          $appsecondid=array('1');
        }

    if((in_array($prsnid,$appfirstid) && $app_first==0) || (in_array($prsnid,$appsecondid) && $app_second==0 && $app_first==1)){
     ?>
    <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-7">

          <ul class="nav nav-tabs tabtop">
          <li class="active"><a href="#tab_default1" style="font-weight: bold;color:green;" data-toggle="tab">APPROVE</a></li>
          <li> <a href="#tab_default2" style="font-weight: bold;color:orange;" data-toggle="tab">RECHECK </a></li>
          <li> <a href="#tab_default3" style="font-weight: bold; color:red;" data-toggle="tab">REJECT </a></li>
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
                 <textarea  class="form-control" name="reas" required> </textarea>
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
                
                 <textarea  class="form-control" name="reas" required> </textarea>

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
                <th>Message</th>  
              </tr>
          <?php 
          // echo "SELECT * from `prj_rglrraterqst_approve` where prjm_id='$id'";exit;
            $resultapp = mysqli_query($con,"SELECT * from `prj_rglrraterqst_approve` where prjm_id='$id'");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){

          ?>
                          
              <tr>
                <td><?=$a;?></td>

                
                <td> 
                  <?php 
                  if($ftchappv->status == '0'){
                       echo "<b style='color: #19d9c7eb;'>Raised</b>";
                       }
                  if($ftchappv->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                        if($ftchappv->status == '3'){
                        echo "<b style='color:orange;'>Recheck</b>";
                        }
                       if($ftchappv->status == '1'){
                       echo "<b style='color:#19c2d3;'>Passed</b>";
                       }
                    if($ftchappv->status == '4'){
                           echo "<b style='color:#4112b3;'>Rejected</b>";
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
}
?>
</tbody>


  </table>
<script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
              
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

