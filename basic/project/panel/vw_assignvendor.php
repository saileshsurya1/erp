<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');
     $id = $_GET['id'];

      $vend = $_GET['assignid'];
 ?>
 <?php include_once('../../workflownotif.php');  // Workflow Notification ?>

<?php
$data =count($_GET);
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){

     $getid = $_GET['assignid'];
   
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

   mysqli_query($con,"UPDATE prj_vendor_assign SET first_stage_aprrove='1' WHERE id='$getid'");

  $squeryl = mysqli_query($con,"INSERT INTO `prj_vendor_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");

//Notification added

    $get_project = mysqli_query($con,"select x.`project_name`,pname from  prj_order x, prj_project y where x.`id` ='$id' and x.`project_name`=y.`id`");
    $getpn = mysqli_fetch_object($get_project);
      $project_name = $getpn->pname;

        $sql_fetchs = mysqli_query($con,"SELECT b.`vendor_id`,b.`spj_id`,b.`created_by`,a.`spname`,c.`vendor_name` FROM  `prj_vendor_assign` b ,`prj_subproject` a,`prj_vendor` c  WHERE b.`id`= '$getid' and b.`spj_id`= a.`id` and b.`vendor_id`=c.`id`");
        $getven = mysqli_fetch_object($sql_fetchs);
        $vendor_name = $getven->vendor_name;
        $spnam = $getven->spname;


        $notmsg = "Vendor Assign  for  Project: ". $project_name. " ,Sub project: ".$spnam." ,Vendor Name:".$vendor_name." is pending for second  stage approval";
        sendWfnotification($con,$notmsg,$getid,'Vendor Assign','','',"624,53,16,288","project/panel/view_assignvendor.php",$prsnid);

  

if($data == '3')
 {
echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}else{
  echo '<script>location.href="view_vendorassign.php"</script>';  
}

  

  } 

 if(isset($_POST['sec_approve'])){

     $getid = $_GET['assignid'];

    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE prj_vendor_assign SET second_stage_aprrove='1' WHERE id='$getid'");

   $get_project = mysqli_query($con,"select x.`project_name`,pname from  prj_order x, prj_project y where x.`id` ='$id' and x.`project_name`=y.`id`");
    $getpn = mysqli_fetch_object($get_project);

    $project_name = $getpn->pname;
        $sql_fetchs = mysqli_query($con,"SELECT b.`vendor_id`,b.`spj_id`,b.`created_by`,a.`spname`,c.`vendor_name` FROM  `prj_vendor_assign` b ,`prj_subproject` a,`prj_vendor` c  WHERE b.`id`= '$getid' and b.`spj_id`= a.`id` and b.`vendor_id`=c.`id`");
        $getven = mysqli_fetch_object($sql_fetchs);
        $vendor_name = $getven->vendor_name;
        $spnam = $getven->spname;
        $getnot =  $getven->created_by;

    //Notification added
 
        
    $notmsg = "Vendor Assign  for  Project: ". $project_name." ,Sub project: ".$spj_id.",Vendor Name:".$vendor_name." is Approved  by:".$_SESSION['ERP_SESS_FULLNAME'] ."";
        sendWfnotification($con,$notmsg,$getid,"Vendor Assign",'','',"$getnot","project/panel/view_assignvendor.php",$prsnid);
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_vendor_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
 if($data == '3')
 {
echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}else{
  echo '<script>location.href="view_vendorassign.php"</script>';  
}

  
 }


if(isset($_POST['reject']))
{
  $getid = $_GET['assignid'];

 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
   $get_project = mysqli_query($con,"select x.`project_name`,pname from  prj_order x, prj_project y where x.`id` ='$id' and x.`project_name`=y.`id`");
    $getpn = mysqli_fetch_object($get_project);
    $project_name = $getpn->pname;

    $sql_fetchs = mysqli_query($con,"SELECT b.`vendor_id`,b.`spj_id`,b.`created_by`,a.`spname`,c.`vendor_name` FROM  `prj_vendor_assign` b ,`prj_subproject` a,`prj_vendor` c  WHERE b.`id`= '$getid' and b.`spj_id`= a.`id` and b.`vendor_id`=c.`id`");
        $getven = mysqli_fetch_object($sql_fetchs);
        $vendor_name = $getven->vendor_name;
        $spnam = $getven->spname;
        $getnot =  $getven->created_by;

  if($_SESSION['ERP_SESS_ID'] == '90') {   

//Notification added
   
        $notmsg = "Vendor Assign  for  Project: ". $project_name. " ,Sub project: ".$spnam." ,Vendor Name:".$vendor_name." is Rejected By  first stage approver: ".$_SESSION['ERP_SESS_FULLNAME'] ." ";

        sendWfnotification($con,$notmsg,$getid,"Vendor Assign",'','',"$getnot","project/panel/view_assignvendor.php",$prsnid);

  mysqli_query($con,"UPDATE prj_vendor_assign SET first_stage_aprrove='3' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '53' || $_SESSION['ERP_SESS_ID'] == '16'|| $_SESSION['ERP_SESS_ID'] == '288') {

      $notmsg = "Vendor Assign  for  Project: ". $project_name. " ,Sub project: ".$spnam.",Vendor Name:".$vendor_name." is Rejected By  Second stage approver: ".$_SESSION['ERP_SESS_FULLNAME'] ." ";

        sendWfnotification($con,$notmsg,$getid,"Vendor Assign",'','',"$getnot","project/panel/view_assignvendor.php",$prsnid);

    mysqli_query($con,"UPDATE prj_vendor_assign SET second_stage_aprrove='3' WHERE id='$getid'");
    } 

  $squeryl = mysqli_query($con,"INSERT INTO `prj_vendor_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");



if($data == '3')
 {
echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}else{
  echo '<script>location.href="view_vendorassign.php"</script>';  
}

}


if(isset($_POST['recheck']))
{

  $getid = $_GET['assignid'];

  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    $get_project = mysqli_query("select x.`project_name`,pname from  prj_order x, prj_project y where x.`id` ='$id' and x.`project_name`=y.`id`");
    $getpn = mysqli_fetch_object($get_project);
    $project_name = $getpn->pname;

$sql_fetchs = mysqli_query($con,"SELECT b.`vendor_id`,b.`spj_id`,b.`created_by`,a.`spname`,c.`vendor_name` FROM  `prj_vendor_assign` b ,`prj_subproject` a,`prj_vendor` c  WHERE b.`id`= '$getid' and b.`spj_id`= a.`id` and b.`vendor_id`=c.`id`");
        $getven = mysqli_fetch_object($sql_fetchs);
        $vendor_name = $getven->vendor_name;
        $spnam = $getven->spname;
        $getnot =  $getven->created_by;
    if($_SESSION['ERP_SESS_ID'] == '90') {   

      $notmsg = "Vendor Assign  for  Project: ". $project_name. " ,Sub project: ".$spnam.",Vendor Name:".$vendor_name."  is Recheck By  first stage approver: ".$_SESSION['ERP_SESS_FULLNAME'] ." ";

        sendWfnotification($con,$notmsg,$getid,"",'','',"$getnot","project/panel/view_assignvendor.php",$prsnid);


  mysqli_query($con,"UPDATE prj_vendor_assign SET first_stage_aprrove='2' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '53' || $_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '288') {

  $notmsg = "Vendor Assign  for  Project: ". $project_name. " ,Sub project: ".$spnam.",Vendor Name:".$vendor_name."  is Recheck By  Second stage approver: ".$_SESSION['ERP_SESS_FULLNAME'] ." ";

        sendWfnotification($con,$notmsg,$getid,"",'','',"$getnot","project/panel/view_assignvendor.php",$prsnid);

    mysqli_query($con,"UPDATE prj_vendor_assign SET second_stage_aprrove='2' WHERE id='$getid'");
    }

$squeryl = mysqli_query($con,"INSERT INTO `prj_vendor_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
if($data == '3')
 {
echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}else{
  echo '<script>location.href="view_vendorassign.php"</script>';  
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
                        <center><h4 class="page-header" style="color: brown;">Assigned Vendor Details:-</h4></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
           <fieldset>
                    
                   <div><span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span> </div></br></br>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Vendor Name</th>
                            <th>Joborder No.</th>
                           <!--  <th>Quantity</th> -->
                            <th>Assigned No of Sites</th>
                            <th>All Details Of a Vendor</th>
                        
                          </tr>
                        </thead>

                        <?php   

                          $sql_fetchs = mysqli_query($con,"SELECT   b.`vendor_name` as `v_name`,a.`id`,a.`spj_id`,a.`vendor_jo`,a.`vendor_id`,a.`unique_id` FROM `prj_vendor_assign` a, `prj_vendor` b WHERE a.`vendor_id`=b.`id` AND a.`project_id`= $id  and a.`id`= $vend");

                          $i = 1;

                          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                            $vendor_id = $fetchs->vendor_id;
                            $spj_id = $fetchs->spj_id;
                            $vendor_jo = $fetchs->vendor_jo;

                
                           // echo $vendor_id;
                            ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td><?php if (isset($fetchs->v_name)) { echo $fetchs->v_name; } ?></td>
                                  <td><?php echo $fetchs->vendor_jo;  ?></td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse13-<?php echo $i;?>" style="text-decoration: none;">Click Here</a>
                                    </div>
                                  </td>
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse3-<?php echo $i;?>" style="text-decoration: none;">Click For Vendor Details</a>
                                    </div>
                                  </td>
                                    <!-- <td>
                                    a href="assigntovendor.php?ven_id=<?php echo $vendor_id; ?>&project_id=<?php echo $_GET['id']; ?>&spj_id=<?php echo $spj_id; ?>&vendor_jo=<?php echo $vendor_jo; ?>&assign=<?=$vend; ?>" style="text-decoration:none; float: right;" class="btn btn-warning btn-xs"><b>EDIT VENDOR ASSIGN</b></a>
                                  </td>-->
                                </tr>
                              </tbody>

              
              <tr>
                <td colspan='5'>
                  <div id="collapse13-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      
                      <div class="col-lg-6">
                        <b style="text-decoration: underline;">Assigned Sites: </b>
                        </div>
                      
                        <table class="table table-bordered fxtbl" style="margin-top: 15px;">
                            <thead> 
                                <tr>  
                                  <td>Sl.No</td>
                                  <td>District</td>
                                  <td>Block</td>
                                  <td>Gramapanchayat</td>
                                  <td>Village</td>
                                  <td>Site name</td>
                                  <td>Billing Milestone</td>
                                  <td>No of Units assigned</td>
                                </tr>
                            </thead> 

                            
                        <?php
                          
                          $sitev = mysqli_query($con, "SELECT x.`distname`, y.`blockname`,z.`gpname`,a.`villagename`,b.`habitat`,b.`unique_id` FROM `prj_vndr_all_assign` b, `prj_district` x, `prj_block` y, `prj_gpanchayat` z, `prj_village` a, `prj_vendor_assign` c WHERE c.`project_id` = $id AND c.`vendor_id` = $vendor_id  AND b.unique_id = '$fetchs->unique_id' AND c.`unique_id`= b.`unique_id` AND b.`did` = x.`id` AND b.`bid` = y.`id` AND b.`gid` = z.`id` AND b.`vid` = a.`id` ");
                          $k = 1;
                          while($fetsite = mysqli_fetch_object($sitev)){
                        ?>
                              <tr>
                                <td><?php echo $k; ?></td>
                                <td><?php echo $fetsite->distname; ?></td>
                                <td><?php echo $fetsite->blockname; ?></td>
                                <td><?php echo $fetsite->gpname; ?></td>
                                <td><?php echo $fetsite->villagename; ?></td>
                                <td><?php echo $fetsite->habitat; ?></td>
                                <td>
                                  <?php
                                    $srt_qry = mysqli_query($con,"SELECT y.`sub_bms`,y.`alias_name` FROM `prj_vndr_bms_assign` x, `prj_sub_bms` y WHERE x.`unique_id` = '$fetsite->unique_id' AND x.`habitat` = '$fetsite->habitat' AND x.`bms` = y.`id`  AND x.unique_id = '$fetchs->unique_id'  ");
                                    while($ftch_srt = mysqli_fetch_object($srt_qry)){
                                      echo "<li>".$ftch_srt->sub_bms."</li>";
                                      echo($ftch_srt->alias_name);
                                    }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $srt_qry1 = mysqli_query($con,"SELECT qty FROM prj_vndr_bms_assign WHERE unique_id = '$fetsite->unique_id' AND habitat = '$fetsite->habitat' ");
                                    while($ftch_srt1 = mysqli_fetch_object($srt_qry1)){
                                      echo "<li>" .$ftch_srt1->qty."</li>";
                                    }
                                  ?>
                                </td>
                              </tr>

                        <?php $k++; }  ?>
                            
                        </table>
                        
                      
                  </div>
                </td>
              </tr>

              <?php
                $col = "SELECT * FROM `prj_vendor` WHERE `id`= $vendor_id AND status = '1'";
               
                //echo "SELECT * FROM `prj_vendor` WHERE `id`= $vendor_id AND status = '1'";
                $newcol = mysqli_query($con,$col);
                $fetchv = mysqli_fetch_object($newcol);
              ?>
              <tr>
                <td colspan='5'>
                  <div id="collapse3-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p><b>Name: </b> <?php echo $fetchv->vendor_name;?></p>
                        <p><b>Contact No: </b> <?php echo $fetchv->vendor_contact;?></p>
                        <p><b>Alt Contact No: </b> <?php echo $fetchv->vendor_altno;?></p>
                        <p><b>Address: </b> <?php echo $fetchv->vendor_address;?></p>
                        <p><b>PAN No: </b> <?php echo $fetchv->vendor_pan;?></p>
                        <p><b>Bank Name, Branch: </b> <?php echo $fetchv->vendor_bank;?></p>
                        <p><b>Account No: </b> <?php echo $fetchv->vendor_account;?></p>
                        <p><b>IFSC Code: </b> <?php echo $fetchv->vendor_ifsc;?></p>
                      </div>
                      <div class="col-lg-6">
                        <p><b>No of Skilled Labour: </b> <?php echo $fetchv->skilled_labour;?> Nos</p>
                        <p><b>No of Unskilled Labour: </b> <?php echo $fetchv->unskilled_labour;?> Nos</p>
                        <p><b>No of Electrician: </b> <?php echo $fetchv->electrician;?> Nos</p>
                        <p><b>No of Plumber: </b> <?php echo $fetchv->plumber;?> Nos</p>
                        <p><b>No of Mason: </b> <?php echo $fetchv->mason;?> Nos</p>
                        <p><b>Vendor Engaged in: </b> <?php echo $fetchv->vendor_engaged;?></p>
                        <p><b>Vendor Distance from Site: </b> <?php echo $fetchv->vendor_distance;?> Kms</p>
                        <p><b>Terms and Conditions: </b> <?php echo $fetchv->vendor_tnc;?></p>
                      </div>
                  </div>
                </td>
              </tr>


              <?php
                $i++; 
                          } ?>
                          </table>
                        </fieldset>
            <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM  prj_vendor_assign where id='$vend'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->first_stage_aprrove;
        $app_second  = $appvstatus->second_stage_aprrove;
        if($app_first==0)
        {
          $appfirstid=array('90');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('90');
          $appsecondid=array('624','53','16','288');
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
                <th>Message</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from  prj_vendor_aprrove where prjm_id='$vend'");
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
