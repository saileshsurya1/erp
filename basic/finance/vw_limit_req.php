<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
include_once('../workflownotif.php');
error_reporting(0); ?>

  <?php
 $prsnid = $_SESSION['ERP_SESS_ID'];
  $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr` WHERE id = $id AND status='1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
          $credit_type=$fetch->credit_type;
if(isset($_POST['approve'])){
     // $clientid = $_GET['client'];
    // $bms_id = $_POST["bms_id"];

     $getid = $_GET['id'];
    $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
$sqls = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr`  WHERE status = '1' AND id='$getid' ");
 $data=mysqli_fetch_object($sqls);
   // $mypro = $data->pname;
   //  $mypros = $data->spname;
  // echo "UPDATE `prj_credit_lmt_vndr` SET `is_approve`='1' WHERE id='$getid'";exit;
    mysqli_query($con,"UPDATE `prj_credit_lmt_vndr` SET `is_approve`='1' WHERE id='$getid'");
    $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
       
         $amount = "";
         $apprv_id =  $data->created_by;
         $created_id =$prsnid ;

         $msg = "This Employee Credit Limit Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." " ;
         $msggs = "This Employee Credit Limit Request Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ."  And Pending For 2nd Stage Approval "  ;

         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "finance/vw_credit_limit_req.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
         sendWfnotification($con,$msggs,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
       if(isset($_GET['ex']))
      {
       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
      }
       else if($credit_type=='Joborder'){
             echo '<script>location.href="vw_credit_limit_req.php"</script>';

      }
      else{
     echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';

  }
  } 

 if(isset($_POST['sec_approve'])){

 // $clientid = $_GET['client'];

     $getid = $_GET['id'];    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 $sqls = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr`  WHERE status = '1'  AND id='$getid'");
  $data=mysqli_fetch_object($sqls);
   // $mypro = $data->pname;
   //  $mypros = $data->spname;

    mysqli_query($con,"UPDATE `prj_credit_lmt_vndr` SET `second_is_approve`='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This Employee Credit Limit Request is 2nd Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." ";
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "finance/vw_credit_limit_req.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
      }
      else if($credit_type=='Joborder'){
             echo '<script>location.href="vw_credit_limit_req.php"</script>';

      }
      else{
     echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';

  }  
 }


if(isset($_POST['reject']))
{
 // $clientid = $_GET['client'];

     $getid = $_GET['id'];
 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 
  if($_SESSION['ERP_SESS_ID'] == '82' ||$_SESSION['ERP_SESS_ID'] == '288') {   
// echo "UPDATE prj_credit_lmt_vndr SET is_approve ='3' WHERE id='$getid'";exit;
  mysqli_query($con,"UPDATE prj_credit_lmt_vndr SET is_approve ='3' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '1' ||$_SESSION['ERP_SESS_ID'] == '12') {

    mysqli_query($con,"UPDATE prj_credit_lmt_vndr SET second_is_approve='3' WHERE id='$getid'");
    } 
 $sqls = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr`  WHERE status = '1'  AND id='$getid'");
  $data=mysqli_fetch_object($sqls);
   // $mypro = $data->pname;
   //  $mypros = $data->spname;

  $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
  
         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This  Employee Credit Limit Request is Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'] ." " ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "finance/vw_credit_limit_req.php";
         sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
      } else if($credit_type=='Joborder'){
             echo '<script>location.href="vw_credit_limit_req.php"</script>';

      }
      else{
     echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';

  }
}


if(isset($_POST['recheck']))
{
 $getid = $_GET['id'];
 $approve_date = date('Y-m-d H:i:s');
$dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 if($_SESSION['ERP_SESS_ID'] == '82' || $_SESSION['ERP_SESS_ID'] == '288') {   
    // echo "UPDATE prj_credit_lmt_vndr SET is_approve ='2' WHERE id='$getid'";exit;
mysqli_query($con,"UPDATE prj_credit_lmt_vndr SET is_approve ='2' WHERE id='$getid'");
}elseif ($_SESSION['ERP_SESS_ID'] == '1' ||$_SESSION['ERP_SESS_ID'] == '12') {

    mysqli_query($con,"UPDATE `prj_credit_lmt_vndr` SET `second_is_approve`='2' WHERE id='$getid'");
    }
 $sqls = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr`  WHERE status = '1'  AND id='$getid'");
  $data=mysqli_fetch_object($sqls);
   // $mypro = $data->pname;
   //  $mypros = $data->spname;
 
$squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");

         $amount = "";
         $apprv_id = $data->created_by;
         $created_id = $prsnid ;
         $msg = "This Employee Credit Limit Request is Rechecked by  ".$_SESSION['ERP_SESS_FULLNAME'] ."" ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "finance/vw_credit_limit_req.php";
         sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
      } else if($credit_type=='Joborder'){
             echo '<script>location.href="vw_credit_limit_req.php"</script>';

      }
      else{
     echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';

  }
} 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Credit Limit Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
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
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="color: brown;"><b>VENDOR CREDIT LIMIT DETAILS</b></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

       <?php 
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr` WHERE id = $id AND status='1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
          $credit_type=$fetch->credit_type;
                  ?>        
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
        <span style="float:right;">
           <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
        </span>   
        <fieldset>

                    <legend><h4><b>Details:-</b></h4></legend>
 
                    <table class="table table-bordered table-hover">

                      <thead>
<?php
      if($credit_type=='Joborder'){
         ?>
          <div class="col-lg-12">
                <div class="col-lg-6">              
                  <div class="form-group">
                      <label for="spid">VENDOR NAME: </label>
                        <?php 
                      
                          $sql_fetchss = mysqli_query($con," SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.unique_id='$fetch->unique_id'  AND x.status ='1' ORDER BY x.`id` DESC ");
                         
                            while($fetchss = mysqli_fetch_object($sql_fetchss)){
                              $pid=$fetchss->id;
                              
                              echo" ".$fetchss->vendor_name. "</br>";
                             
                            }
                        ?>
                  </div>
              </div> 
            </div>
                        <tr id="disp">
                           <th>Sl. No</th>
                            <th>JOB ORDER NUMBER</th>
                            <th>JOB ORDER VALUE</th>
                            <th>CREDIT(%)</th>
                            <th>CREDIT AMOUNT</th>
                            
                            <!-- <th>Action</th> -->
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                        $sql_fetchwrk = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.unique_id='$fetch->unique_id' AND x.`credit_type`='Joborder' AND x.status ='1' ORDER BY x.`id` DESC");

                        $i = 1;
                        while ($fetchwrk = mysqli_fetch_object($sql_fetchwrk)) { ?>                            
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchwrk->jo_no; ?></td>
                                <td><?php echo $fetchwrk->job_value; ?></td>
                                <td><?php echo $fetchwrk->vendor_credit_prcnt; ?></td>
                                <td><?php echo $fetchwrk->gst_amount; ?></td>
                            
                              </tr>
 <?php
        $i++; 
        }
        } else{ ?>
             <div class="col-lg-12">
                <div class="col-lg-6">              
                  <div class="form-group">
                      <label for="spid">VENDOR NAME: </label>
                        <?php 
                      
                          $sql_fetchss = mysqli_query($con," SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.unique_id='$fetch->unique_id'  AND x.status ='1' ORDER BY x.`id` DESC ");
                         
                            while($fetchss = mysqli_fetch_object($sql_fetchss)){
                              $pid=$fetchss->id;
                              
                              echo" ".$fetchss->vendor_name. "</br>";
                             
                            }
                        ?>
                  </div>
              </div> 
           
                     <?php 
                        $sql_fetchwrk = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.unique_id='$fetch->unique_id' AND x.`credit_type`='Overalllimt' AND x.status ='1' ORDER BY x.`id` DESC");

                        $fetchwrk = mysqli_fetch_object($sql_fetchwrk); ?> 
                                 <div class="col-lg-3">
                            <div class="form-group">
                                <label for="name">TOTAL AMOUNT:</label>
                                <?php echo $fetchwrk->vendor_amount; ?>

                            </div>
                        </div>   
                         </div>                
         <?php  
        }
       ?>
     
</tbody>
</table>
        </fieldset><br><br>
  <?php if(isset($_GET['id'])){ ?>
            <div class="col-lg-12" style="border: 3px double #9d4242;padding: 15px;border-radius: 5px 30px;">
            <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr` where id='$id'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->is_approve;
        $app_second  = $appvstatus->second_is_approve;
        $created_by=$appvstatus->created_by ;
        if($app_first==0)
        {
          $appfirstid=array('82','288');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('82','288');
          $appsecondid=array('1','12');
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
                <th>Approved By</th>
                <th>Date</th>
                <th>Message</th>  
              </tr>
          <?php 
          // echo "SELECT * from `prj_credit_lmt_vndr_approve` where prjm_id='$id'";exit;
            $resultapp = mysqli_query($con,"SELECT * from `prj_credit_lmt_vndr_approve` where prjm_id='$id'");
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>

