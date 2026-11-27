<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0);?>
<?php
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){
     $clientid = $_GET['client'];

     $getid = $_GET['id'];
   $pid=$_GET['p_id'];
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
  $sqls=mysqli_query($con,"SELECT * FROM main_client_add where id=$getid ");
    $data=mysqli_fetch_object($sqls);
 $sqlis=mysqli_query($con,"SELECT pname FROM prj_project where id=$pid");
    $datas=mysqli_fetch_object($sqlis);
    $mypro = $datas->pname;

    $fetch1 = mysqli_query($con,"SELECT prmcontnm FROM `fin_customers` where `id`=".$clientid);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->prmcontnm;
    mysqli_query($con,"UPDATE main_client_add SET first_stage_approve='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con,"INSERT INTO `main_client_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
         // $created_by = $_SESSION['ERP_SESS_ID'];
        // $req_no = $tnd_numm;
         $amount = "";
         $apprv_id =  $data->create_by;
         $created_id =$prsnid ;

         $msg = "This Client  ". $res . " 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro  ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/client.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);  
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="client.php"</script>';

  }
  } 

 if(isset($_POST['sec_approve'])){

 $clientid = $_GET['client'];

     $getid = $_GET['id'];
   $pid=$_GET['p_id'];
    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 $sqls=mysqli_query($con,"SELECT * FROM main_client_add where id=$getid");
    $data=mysqli_fetch_object($sqls);
    $sqlis=mysqli_query($con,"SELECT pname FROM prj_project where id=$pid");
    $datas=mysqli_fetch_object($sqlis);
    $mypro = $datas->pname;
    $fetch1 = mysqli_query($con,"SELECT prmcontnm FROM `fin_customers` where `id`=".$clientid);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->prmcontnm;
    mysqli_query($con,"UPDATE main_client_add SET second_stage_approve='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `main_client_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
         $amount = "";
         $apprv_id = $data->create_by;
         $created_id = $prsnid ;
         $msg = "This Client  ". $res . " 2nd Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro  ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/client.php";
         sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="client.php"</script>';

  }  
 }


if(isset($_POST['reject']))
{
 $clientid = $_GET['client'];

     $getid = $_GET['id'];
   $pid=$_GET['p_id'];
 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 $sqls=mysqli_query($con,"SELECT * FROM main_client_add where id=$getid");
    $data=mysqli_fetch_object($sqls);
  if($_SESSION['ERP_SESS_ID'] == '544') {   


  mysqli_query($con,"UPDATE main_client_add SET first_stage_approve='3' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '615') {

    mysqli_query($con,"UPDATE main_client_add SET second_stage_approve='3' WHERE id='$getid'");
    } 
$sqlis=mysqli_query($con,"SELECT pname FROM prj_project where id=$pid");
    $datas=mysqli_fetch_object($sqlis);
    $mypro = $datas->pname;
    $fetch1 = mysqli_query($con,"SELECT prmcontnm FROM `fin_customers` where `id`=".$clientid);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->prmcontnm;
  $squeryl = mysqli_query($con,"INSERT INTO `main_client_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
  // $created_by = $_SESSION['ERP_SESS_ID'];
        // $req_no = $tnd_numm;
         $amount = "";
         $apprv_id = $data->create_by;
         $created_id = $prsnid ;
         $msg = "This Client  ". $res . " Rejected by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro  ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/client.php";
         sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="client.php"</script>';

  }
}


if(isset($_POST['recheck']))
{

 $clientid = $_GET['client'];

     $getid = $_GET['id'];
   $pid=$_GET['p_id'];
  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
 $sqls=mysqli_query($con,"SELECT * FROM main_client_add where id=$getid");
    $data=mysqli_fetch_object($sqls);

    if($_SESSION['ERP_SESS_ID'] == '544') {   

  mysqli_query($con,"UPDATE main_client_add SET first_stage_approve='2' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '615') {

    mysqli_query($con,"UPDATE main_client_add SET second_stage_approve='2' WHERE id='$getid'");
    }
$sqlis=mysqli_query($con,"SELECT pname FROM prj_project where id=$pid");
    $datas=mysqli_fetch_object($sqlis);
    $mypro = $datas->pname;
    $fetch1 = mysqli_query($con,"SELECT prmcontnm FROM `fin_customers` where `id`=".$clientid);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->prmcontnm;
$squeryl = mysqli_query($con,"INSERT INTO `main_client_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
// $created_by = $_SESSION['ERP_SESS_ID'];
        // $req_no = $tnd_numm;
         $amount = "";
         $apprv_id = $data->create_by;
         $created_id = $prsnid ;
         $msg = "This Client  ". $res . " Rechecked by  ".$_SESSION['ERP_SESS_FULLNAME'] ." for ". $mypro  ;
         $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "maintenance/cmc_panel/client.php";
         sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
if(isset($_GET['ex']))
      {
       echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
      }
      else{
     echo '<script>location.href="client.php"</script>';

  }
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
                        <center><h2 class="page-header" style="color: brown;"><b>CMC CLIENT DETAILS</b></h2></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php   
          $p_id = $_GET['p_id'];
  $s_id = $_GET['sub_id'];

          $sql_fetch = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,x.id as zid,w.*,w.id as wid,u.* from prj_project x,prj_order y,prj_order_details z,prj_subproject w,fin_customers u WHERE x.id = y.project_name AND y.project_name=$p_id AND y.unique_id = z.unique_id AND z.sp_name = w.id AND z.sp_name =  $s_id AND y.client_name = u.id AND x.ptype = 'EPC'");
          $fetch = mysqli_fetch_object($sql_fetch);

          $id = $_GET['id'];
           $sql_fetch1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* , z.*,a.*FROM main_client_add x,fin_customers y,prj_subproject z ,prj_project a WHERE x.client_id = y.id AND x.project_id= a.id AND x.subprj_id=z.id AND x.id=$id ");
          $fetch1 = mysqli_fetch_object($sql_fetch1);
        ?>             
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
        <span style="float:right;">
        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
        </span>     
                <fieldset>
          <legend><h4 style="color: brown;"><b>CMC Client Details:-</b></h4></legend>    
            <div class="container-fluid" style="text-align: center;">
            <div class="col-lg-12">
                  <div class="col-lg-12" style="border: 3px double #9d4242;padding: 5px;border-radius: 5px 30px;">

                      <div class="col-lg-4">
                        <label for='Project'>Project:</label>
                         <?php if(isset($fetch->pname)){ echo $fetch->pname;} else { echo $fetch1->pname;}?>

                      </div>
                      <div class="col-lg-4">
                       <label for='Subproject'>Sub-project:</label>
                      <?php if(isset($fetch->spname)){ echo $fetch->spname;} else { echo $fetch1->spname;}?>
                      </div>
      
                   
                <!-- Body Starts Here -->    
                   <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Name: </label>
                      <?php if(isset($fetch->prmcontnm)){ echo $fetch->prmcontnm; }else { echo $fetch1->prmcontnm; }?>
                  </div>
                </div>  
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Address: </label>
                      <?php if(isset($fetch->client_address)){ echo $fetch->client_address; }else { echo $fetch1->biladd; }?>
                  </div>
                </div>  
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client GST: </label>
                      <?php if(isset($fetch->client_gst)){ echo $fetch->client_gst; }else { echo $fetch1->gstin; }?>
                  </div>
                </div>  
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Contact Number: </label>
                      <?php if(isset($fetch->client_contact)){ echo $fetch->client_contact; }else { echo $fetch1->mobileno; }?>
                  </div>
                </div>  
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Email: </label>
                      <?php if(isset($fetch->client_mail)){ echo $fetch->client_mail; }else { echo $fetch1->cusmail; }?>
                  </div>
                </div> 
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Designation: </label>
                      <?php if(isset($fetch->dsgntn)){ echo $fetch->dsgntn; }else { echo $fetch1->dsgntn; }?>
                  </div>
                </div>  
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Client Department: </label>
                      <?php if(isset($fetch->dprtmnt)){ echo $fetch->dprtmnt; }else { echo $fetch1->dprtmnt; }?>
                  </div>
                </div> 
                <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Status: </label>
                      <?php
if(isset($fetch1->first_stage_approve)&& isset($fetch1->second_stage_approve)){
           if($fetch1->first_stage_approve == '1' && $fetch1->second_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch1->first_stage_approve == '2' || $fetch1->second_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch1->first_stage_approve == '0' && $fetch1->second_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch1->first_stage_approve == '1' && $fetch1->second_stage_approve == '0'){
                      echo "<b style='color:#19c2d3;'>Passed</b>";
                    }
                    if($fetch1->first_stage_approve == '3' || $fetch1->second_stage_approve == '3'){
                      echo "<b style='color:#4112b3;'>Rejected </b>";
                    }
                }
                    else{
                        echo"<b style='color:green;'>Approved</b>";
                    }
                          
                            ?>
                  </div>
                </div>

                 <div class="col-lg-4">  
                  <div class="form-group">
                      <label for="unit_value">Raised By: </label>
            <?php if(isset($_GET['id'])){ ?>

<?php 
 $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch1->create_by."' ");
  $fetch_dpr_by=mysqli_fetch_object($dpr_by);
    echo $fetch_dpr_by->fullname; } 
                       else {
$dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->created_by."' ");
   $fetch_dpr_by=mysqli_fetch_object($dpr_by);
  echo $fetch_dpr_by->fullname; 
                            } ?>                
 </div>
                </div> 
            </div>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

            <?php if(isset($_GET['id'])){ ?>


                      <div class="col-lg-12" style="border: 3px double #9d4242;padding: 15px;border-radius: 5px 30px;">

            <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM `main_client_add` where id='$id'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->first_stage_approve;
        $app_second  = $appvstatus->second_stage_approve;
        if($app_first==0)
        {
          $appfirstid=array('544');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('544');
          $appsecondid=array('615');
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
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from `main_client_aprrove` where prjm_id='$id'");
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
</div></div>
                </fieldset>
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
