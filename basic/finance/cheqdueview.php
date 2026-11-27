<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

  $sessionid=$_SESSION['ERP_SESS_ID']; 
  $pdate = date('Y-m-d');
  $id=$_GET['id'];
  $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,d.accnum,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
    LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
    LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
    LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
    LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
    LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
    LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
    LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
    LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id` 
    WHERE x.`status`='1' AND x.id= '$id' ");
  $fetch = mysqli_fetch_object($query);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Due View: Suryam Group</title>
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
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
      
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>    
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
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
          <h4 class="page-header">View Details</h4>
          </div>
        </div>
        <div class="row">
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <span style="float:right;">
          <?php if(isset($msg)){ ?>
          <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
          <?php }else{ ?>
          <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
          <?php } ?>
          </span>    
          <div class="col-lg-12">
          <legend><h5><b>Basic Info:-</b></h5></legend>          
            <div class="panel-body">
              <div class="table-responsive">
                <div class="col-lg-6">
                  <div class="form-group">
                  <label>Date : </label>
                  <?php echo $fetch->entrydate; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Entered By :</label>
                    <?php echo $fetch->fullname; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Cheque Number : </label>
                    <?php echo $fetch->no_ofchq; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                  <label>Request Number :</label>
                  <?php echo $fetch->chquniqnm; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Department :</label>
                    <?php echo $fetch->dept_name; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Cheque Type : </label>
                    <?php echo $fetch->chqtyp; ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Purpose :</label>
                    <?php 
                    if($fetch->prps_rl_nm==0) {
                      echo "OTHERS(SPECIFY DETAILS)";
                    }else if($fetch->prps_rl_nm==2){  
                      echo "Insurance";
                    }else if($fetch->prps_rl_nm==3){  
                      echo "Finance";                       
                    }else if($fetch->prps_rl_nm==4){  
                      echo "New account Opening";                       
                    }else if($fetch->prps_rl_nm==5){  
                      echo "For Unsecured Loan";                     
                    }else if($fetch->prps_rl_nm==6){  
                      echo "DD";                       
                    }else if($fetch->prps_rl_nm==7){  
                      echo "FD";                       
                    }else if($fetch->prps_rl_nm==8){  
                      echo "Vendor";                       
                    }else if($fetch->prps_rl_nm==9){  
                      echo "Transporter";                       
                    }else if($fetch->prps_rl_nm==10){ 
                      echo "Employee";                      
                    }else if($fetch->prps_rl_nm==1){
                      echo "SUPPLY";
                    } ?>
                  </div>
                </div>

                <?php if($fetch->prps_other_nm!='' ){ ?> 
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Other Purpose if any :</label>
                    <?php echo $fetch->fullname; ?>
                  </div>
                </div>
                <?php } ?>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Party Name :</label>
                    <?php
                    if($fetch->prps_typ=='0' ){
                      echo $fetch->party_other_nm;
                    }
                    else{
                      $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                      $res = mysqli_query($con, $sql);
                      $fthsplr = mysqli_fetch_object($res);
                      echo $fthsplr->supplier_name;
                    }
                     ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label> Organisation : </label>
                    <?php  
                    $orgisatn=$fetch->organisation;
                    if($orgisatn=='' || $orgisatn==0){
                      echo "NA";
                    }else{
                      $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
                      $orgdetl=mysqli_fetch_object($orgnm);
                      echo $orgdetl->organisation;
                    } ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Issuing Bank :</label>
                    <?php echo $fetch->bankname; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Bank A/C No:</label>
                    <?php echo $fetch->accnum; ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Cheque Request Amount :</label>
                    <?php echo $fetch->chqrqamnt; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Previous Cheque Amount :</label>
                    <?php echo $fetch->prvchqisuamnt; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Amount :</label>
                    <?php echo $fetch->amount; ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Issuing Date : </label>
                    <?php echo $fetch->issuedate; ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Valid From : </label>
                    <?php if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Valid Upto :</label>
                    <?php if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Received By: </label>
                    <?php //echo $fetch->rcvdby;
                    if($fetch->rcvdby==0){
                      echo "Not Given";
                    }else{
                      $res = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status='1' and id='$fetch->rcvdby'");   //chquniqnm
                      $data=mysqli_fetch_object($res);
                      echo $data->fullname;
                    } ?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Cheque status: </label>
                    <?php
                    if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; } 
                    if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; }  
                    if($fetch->approvestatus=='1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat!='2'){ echo "<span style='color:green'>Live</span>"; } 
                    if($fetch->approvestatus=='1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat!='2') { echo "<span style='color:red'>Expired</span>"; }
                    if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; }
                    if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; } 
                    if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; }
                    if($fetch->approvestatus=='6'){ echo "<span style='color:orange'>Pending Return</span>"; }
                    if($fetch->approvestatus=='7'){ echo "<span style='color:orange'>Pending Cancel</span>"; }?>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Received Status: </label>
                    <?php //echo $fetch->rcvdby;
                    if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted</span>"; }?>
                  </div>
                </div>
              </div><!-- input here -->
              <?php 
              if($fetch->approvestatus!='0'){
              ?>
              <frameset>
                <legend><h5><b>Cheque Entry Approval Status Info:-</b></h5></legend>
                <table class="table table-bordered" width="100%">
                  <tr>
                    <th width="25%" style="background-color: #85929E;color: white;">Date :</th>
                    <th width="25%" style="background-color: #85929E;color: white;">
                    Approval Stage Status :
                    </th>
                    <th width="25%" style="background-color: #85929E;color: white;">Approved By:</th>
                    <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                  </tr>
                  <?php                     
                  $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from chq_issue_aprvl x,mstr_emp y WHERE x.`chq_issue_id`='$id' and y.`id`=x.`aprvr_id` order by x.id desc");
                  $cnt=mysqli_num_rows($sqlquery);
                  if($cnt>0){
                    while($data=mysqli_fetch_object($sqlquery)){ ?>
                      <tr>
                        <td><?php echo $data->updated_on; ?></td>
                        <td>
                          <?php
                          if($data->aprvr_stg=='0' ){ echo "Pending"; } if($data->aprvr_stg=='1' ){ echo "Live"; } if($data->aprvr_stg=='2'){ echo "Cancelled"; } if($data->aprvr_stg=='3'){ echo "Returned"; } if($data->aprvr_stg=='5'){ echo "Recheck"; }
                          if($data->aprvr_stg=='6'){ echo "Pending Return"; }
                          if($data->aprvr_stg=='7'){ echo "Pending Cancel"; }
                          if($data->aprvr_stg=='8'){ echo "Cancel Approval Rejected"; }
                          if($data->aprvr_stg=='9'){ echo "Return Approval Rejected"; }  ?>
                        </td>
                        <td> <?php  echo $data->fullname; ?></td>
                        <td><?php echo $data->msg; ?></td><!-- new -->
                      </tr>
                    <?php 
                    }
                  }else{ ?>
                  <tr><th colspan="4"  class="text-center"> No Records Found...</th></tr>
                  <?php } ?>
                </table>
              </frameset>
              <?php }?>
            </div>
            <!-- /.panel -->
          </div>
        <!--// Body Ends Here -->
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