<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<?php
$referrer=basename($_SERVER['HTTP_REFERER']);
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{    
  $id=$_GET['id'];
      $query = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum  FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z  WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`id`='$id'");
  $fetch = mysqli_fetch_object($query);
  if (isset($_POST['apvl_btn']))
  {    
    $referrer=base64_decode($_POST['referrer']); 
    $apvl_rsn = $_POST['apvl_rsn'];
    $aprovalby = $_SESSION['ERP_SESS_FULLNAME'];
    $apvl_date = date("Y-m-d");
    $upqry = mysqli_query($con, "UPDATE `chq_rejectdtls` SET `apvlstatus`='1', `reason_for`='$apvl_rsn', `aprovalby`='$aprovalby', `apvl_date`='$apvl_date' WHERE `id`='$id'");
    $get_dtl = mysqli_query($con, "SELECT * FROM `chq_rejectdtls` WHERE `id`='$id'");
    $ftch_chqno = mysqli_fetch_object($get_dtl);

      $upckqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='2', `create_date`='$apvl_date' WHERE `id`='$ftch_chqno->chq_no'");
    if($upqry)
       {
         $msg = "Approval Successfully."; 
         $notmsg = "Cheque number ".$fetch->no_ofchq. " of ". $fetch->bankname. " A/C No. ". $fetch->accnum ." has been rejected by ".$_SESSION['ERP_SESS_FULLNAME'];
         sendWfnotification($con,$notmsg,$id,"Reject Cheque Book","","",$fetch->createdby,"finance/cheqrejctlist.php",$createdby);
       }
       if($referrer=="pendingapprovals.php"){
         echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
       }else{
         echo '<script>alert("'.$msg.'"); window.location.replace("cheqrejctlist.php");</script>';
       }
  }
  
  //////////Approval end///////////
 
  ////////////Cancel start///////
  if (isset($_POST['cncl_btn']))
  {  
    $referrer=base64_decode($_POST['referrer']);
    $cncl_rsn = $_POST['cncl_rsn'];
    $aprovalby = $_SESSION['ERP_SESS_FULLNAME'];
    $apvl_date = date("Y-m-d");
    $upqry = mysqli_query($con, "UPDATE `chq_rejectdtls` SET `apvlstatus`='2', `reason_for`='$cncl_rsn', `aprovalby`='$aprovalby', `apvl_date`='$apvl_date' WHERE `id`='$id'");
     if($upqry)
       {
         $msg = "Cancel Successfully.";
         $notmsg = "Reject request of cheque number ".$fetch->no_ofchq. " of ". $fetch->bankname. " A/C No. ". $fetch->accnum ." has been cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
         sendWfnotification($con,$notmsg,$id,"Reject Cheque Book","","",$fetch->createdby,"finance/cheqrejctlist.php",$createdby);
       }
       if($referrer=="pendingapprovals.php"){
         echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
       }else{
         echo '<script>alert("'.$msg.'"); window.location.replace("cheqrejctlist.php");</script>';
       }
  }
  
  //////////Cancel///////////
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Reject Cheque View: Suryam Group</title>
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
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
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
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"> Reject Cheque View Details</h4>
            </div>
          </div>
          <div class="row">
            <span style="float:right;">
              <button onClick='javascript:location.href="cheqrejctlist.php"' class="btn btn-warning" style="font-weight: bold;">Back To List</button>
            </span>    
            <div class="col-lg-12">
              <legend><h5><b>Basic Info:-</b></h5></legend>          
              <div class="panel-body">
                <div class="table-responsive">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Organization : </label>
                      <?php echo $fetch->orgstn; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Date Of Issue :</label>
                      <?php echo $fetch->issudate; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank Name : </label>
                      <?php echo $fetch->bankname; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Number Of Leafs:</label>
                      <?php echo $fetch->leaf_no; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank A/C Number :</label>
                      <?php echo $fetch->accnum; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>1st Cheque Number : </label>
                      <?php echo $fstchqno = $fetch->chqkno_1st; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Cheque Book Number :</label>
                      <?php echo $fetch->chkbk_no; ?>
                    </div>
                  </div>
                
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Last Cheque Number :</label>
                      <?php echo $lstchqno = $fetch->lstchqno; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Cheque Number  :</label>
                      <?php echo $lstchqno = $fetch->no_ofchq; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Reason For Reject :</label>
                      <?php echo $lstchqno = $fetch->rson_rejct; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Entered By :</label>
                      <?php echo $fetch->fullname; ?>
                    </div>
                  </div>
                  <?php 
                  if($fetch->apvlstatus=='0'){?>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Approval Status :</label>
                      <?php 
                      echo "<span style=color:blue>Pending</span>";
                      ?>
                    </div>
                  </div>
                  <?php }?>
                </div><!-- input here -->
                
              </div>
            <!-- /.panel -->
            </div>
            <!--// col-12 -->
            <?php if($fetch->apvlstatus=='1' || $fetch->apvlstatus=='2') {?>
            <div class="col-lg-12">
              <legend><h5><b>Approval Details:-</b></h5></legend> 
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Status</th>
                    <th>Message</th>
                    <th>Enquiry</th>
                    <th>Create On</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><?php echo $s=1;?></td>
                    <td><?php 
                      if($fetch->apvlstatus=='1'){
                        echo "<span style=color:green>Approved</span>";
                       }
                      if($fetch->apvlstatus=='2'){
                        echo "<span style=color:red>Cancel</span>";
                      } ?>
                    </td>
                    <td><?php echo $fetch->reason_for; ?></td>
                    <td><?php echo $fetch->aprovalby; ?></td>
                    <td><?php echo $fetch->apvl_date; ?></td>
                  </tr>
                </tbody>
              </table>
            </div> 
            <?php }?>
            <div class="col-lg-12" style="padding-top: 50px;">
              <?php
                if($fetch->apvlstatus =='0' && $_SESSION['ERP_SESS_ID']=='43')
                {
                ?>
                  <button type="button" class="btn btn-danger" style="margin-right:15px;float: right;" name="fstcancel" id="fstcancel<?php echo $fetch->id;?>">Cancel</button>
                  <button type="button" class="btn btn-success" style="margin-right:15px;float: right;" name="fstapvl" id="fstapvl<?php echo $fetch->id;?>">Approve</a>
                <?php
                }
                ?>
                <script>
                  $(document).ready(function(){
                    $('#fstcancel<?php echo $fetch->id;?>').on('click', function(){
                       $('#fstcancel1<?php echo $fetch->id;?>').toggle('show');
                    });
                     $('#fstapvl<?php echo $fetch->id;?>').on('click', function(){
                       $('#fstapvl1<?php echo $fetch->id;?>').toggle('show');
                    });
                    
                  });
                </script>
            </div>
            <!------------///col-12--------------->
            <?php
              if($fetch->apvlstatus =='0' && $_SESSION['ERP_SESS_ID']=='43')
              {
              ?>
                <div id="fstcancel1<?php echo $fetch->id;?>" style="display: none;">
                  <form method="post" class="forms-sample">
                    <div class="row">
                      <div class="col-lg-2" style="float: right;">
                        <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer)?>">
                        <input type="submit" name="cncl_btn" id="cncl_btn" value="Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
                      </div>
                      <div class="col-lg-5" style="float: right;">
                        <div class="form-group">
                          <label for="cncl_rsn" style="color: #de140e;">Reason Cancel</label>
                          <textarea class="form-control" style="resize: none;" name="cncl_rsn" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
                <div id="fstapvl1<?php echo $fetch->id;?>" style="display: none;">
                  <form method="post" class="forms-sample">
                    <div class="row">
                      <div class="col-lg-2" style="float: right;">
                       <input type="hidden" name="referrer" id="referrer" value="<?php echo base64_encode($referrer)?>">
                        <input type="submit" name="apvl_btn" id="apvl_btn" value="Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
                      </div>
                      <div class="col-lg-5" style="float: right;">
                        <div class="form-group">
                          <label for="apvl_rsn" style="color: #de140e;">Reason Approve</label>
                          <textarea class="form-control" style="resize: none;" name="apvl_rsn" required placeholder="Mention briefly why you want to Approve it"></textarea>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              <?php
              }
              ?>   
          </div>
        <!-- /.row -->
        </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- ############################################### -->
      <script type="text/javascript">
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>
<?php
}
?>