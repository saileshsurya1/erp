<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['approve'])) // Add query      
{ 
  $id = $_GET['id'];
  $dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $msge= mysqli_real_escape_string($con, $_POST['msg']);
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  if($apsts=='hold')
  {
    if($modify_by=='43')
    {                           // Sambit ID
       $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','0','1','$modify_by','$msge','$dt')");
    }
    if($modify_by=='43')
    {                           // Ashutosh Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','1','1','$modify_by','$msge','$dt');");
    }
    if($modify_by=='43')
    {                            // Lalit Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','2','1','$modify_by','$msge','$dt');");
    }
    $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET holdstatus='1',aprvrnm='$modify_by' WHERE  id='$id'");
    $msg="Dollar Expense on Hold ...";
  }
  if($apsts=='cancel')
  {
    $status='0';
    $updatesql=mysqli_query($con,"UPDATE dolr_expense_entry SET status='$status' WHERE id='$id'");
    //echo "UPDATE dolr_paymnt_rqst SET status='$status' WHERE id='$id'";
    header("Location: dolrexplist.php");
  }
  if($apsts=='approve')
  {
    if($modify_by=='43')
    {                           // Sambit ID
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','1','0','$modify_by','$msge','$dt')");
      $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET  holdstatus='0' , aprvrnm='43' , aprvl_status='1' WHERE id='$id'");

      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='1' WHERE refid='$id' and amnttype='credit'");

      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='1' WHERE entered_id='$id' and typ='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET aprv_status='1' WHERE enterid='$id' ");
    }
    if($modify_by=='43')
    {                           // Ashutosh Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','2','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET  holdstatus='0' , aprvrnm='43' , aprvl_status='2' WHERE id='$id'");

      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='2' WHERE refid='$id' and amnttype='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='2' WHERE entered_id='$id' and typ='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET aprv_status='2' WHERE enterid='$id' ");
    }
    if($modify_by=='43')
    {                            // Lalit Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','3','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET  holdstatus='0' , aprvrnm='0' , aprvl_status='3' WHERE id='$id'");

      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='3' WHERE refid='$id' and amnttype='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='3' WHERE entered_id='$id' and typ='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET aprv_status='3' WHERE enterid='$id' ");
    }
    $msg=" Approval done ...";
  }
  if($apsts=='recheck')
  { 
    if($modify_by=='43')
    {                           // Ashutosh Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','1','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET holdstatus='0' , aprvrnm='43' , aprvl_status='0' WHERE  id='$id' ");
      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='0' WHERE refid='$id' and amnttype='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='0' WHERE entered_id='$id' and typ='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET aprv_status='0' WHERE enterid='$id' ");
    }
    if($modify_by=='43')
    {                            // Lalit Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_expense_aprvl (dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','2','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_expense_entry  SET holdstatus='0' , aprvrnm='43' , aprvl_status='1' WHERE  id='$id' ");

      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='1' WHERE refid='$id' and amnttype='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='1' WHERE entered_id='$id' and typ='credit'");
      $datamove=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET aprv_status='1' WHERE enterid='$id' ");
    }
    $msg="Dollar Expense sent for recheck ...";
  }
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dollar Expense Entry View: Suryam Group</title>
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
  <!-- JS CHECK on submit starts ###### -->
  <!-- JS CHECK on submit ends ##### -->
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
          <h4 class="page-header">View Details</h4>
          </div>
        </div>
      <?php
      $id=$_GET['id'];
      $chkagnt = mysqli_query($con,"SELECT dolrtyp FROM `dolr_expense_entry` WHERE status='1' AND id='$id'");
      $ftchfragnst = mysqli_fetch_object($chkagnt);
      if($ftchfragnst->dolrtyp=='collection')
      {
        $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname`,z.`ordr_no`,a.`fullname`,b.`totlamnt` FROM `dolr_expense_entry` x,`dolr_head` y,`dolr_pymnt_entry` z,`mstr_emp` a,`dolr_expense_coltn` b WHERE x.`dolrhead` = y.`id` and x.`orderno` = z.`id` and x.`created_by`=a.`id` and x.`status`='1' AND x.`id`='$id' and x.`id`=b.`dolr_exp_id` order by id desc");
        $fetch = mysqli_fetch_object($query);
      }else{
      $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname`,z.`ordr_no`,a.`fullname`,b.`ordervalue` FROM `dolr_expense_entry` x,`dolr_head` y,`dolr_pymnt_entry` z,`mstr_emp` a,`dolr_expense_order` b WHERE x.`dolrhead` = y.`id` and x.`orderno` = z.`id` and x.`created_by`=a.`id` and x.`status`='1' AND x.`id`='$id' and x.`id`=b.`dolr_exp_id` order by id desc");
        $fetch = mysqli_fetch_object($query);
      }
      ?>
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
                <?php echo $fetch->entrydt; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Request By : </label>
                <?php echo $fetch->fullname; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Dollar Head : </label>
                <?php
                echo $fetch->name." ".$fetch->secname; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Order Number : </label>
                <?php // echo $fetch->ordr_no;
              $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'" );
              $data=mysqli_fetch_object($sqlcmd);
              echo "$data->ordr_no";   ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Dollar Type:  </label>
                <?php echo $fetch->dolrtyp; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Credit Debit Balance: </label>
               <?php echo $fetch->crdrbalnc; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Code: </label>
               <?php echo $fetch->headcode; ?>
                </div>
                </div>

          <div class="col-lg-12">
          <?php
          if($ftchfragnst->dolrtyp=='collection'){ ?>
<div class="col-lg-6">
                    <table class="table table-bordered" width="100%"> 
                      <thead>
                        <tr>
                          <th class="text-center">Position</th>
                          <th class="text-center">Amount</th>
                          <th class="text-center">Date</th>
                        </tr>
                      </thead>
                      <tbody>
<?php
  $sqlquery=mysqli_query($con,"SELECT x.*,y.`postn` FROM `dolr_expense_coltn_apnd` x,`dolr_postn` y WHERE x.`postn`=y.`id` and x.`dolr_exp_id`='$id'");
  $i=1;
  $t=200;
  $z=1;
  while($data=mysqli_fetch_object($sqlquery)){ ?>  
                        <tr>
                          <td><?php echo "$data->postn"; ?></td>
                          <td align="center">&#x20B9;<?php echo "$data->amount"; ?></td>
                          <td><?php echo "$data->date"; ?></td>
                        </tr>
<?php } ?>
                      </tbody>
                      <tfoot>
                        <tr>
                          <th class="text-center">Total</th>
                          <th class="text-center">&#x20B9;<?php echo "$fetch->totlamnt"; ?></th>
                          <th></th>
                        </tr>
                      </tfoot>
                    </table>
                  <?php
                  }else{  ?>
<div class="form-group">
                <label>Order Value: </label>
               <?php echo $fetch->ordervalue; ?>
                </div>
        <?php        }  ?>                  
                </div>
              </div>
            </div><!-- input here -->
          <legend><h5><b>Dollar Expense Approval Status Info:-</b></h5></legend>
                    <table class="table table-bordered" width="100%">
                        <tr>
                          <th width="25%" style="background-color: #85929E;color: white;">Date :</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Approved By:</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                        </tr>
                        <?php                     
                        $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from dolr_expense_aprvl x,mstr_emp y WHERE x.`dolr_exp_id`='$id' and y.`id`=x.`aprvr_id` order by id desc");
                        $cnt=mysqli_num_rows($sqlquery);
                        if($cnt>0){
                          while($data=mysqli_fetch_object($sqlquery)){ ?>
                      <tr>
                        <td><?php  echo $data->updated_on; ?></td>
                        <td><?php if($data->holdonstatus==1)
                        {
                          echo "On Hold";
                        }else
                        {
                          if($data->aprvr_stg==0 ){ echo "Raised"; } if($data->aprvr_stg==1){ echo "Passed"; } if($data->aprvr_stg==2){ echo "Released"; } if($data->aprvr_stg==3){ echo "Approved"; }
                        }
                         ?>
                        </td>
                        <td> <?php  echo $data->fullname;   ?></td>
                        <td><?php echo $data->msg; ?></td><!-- new -->
                      </tr>
                      <?php  }
                        }else{ ?>
                      <tr><th colspan="4"  class="text-center"> No Records Found...</th></tr>
                 <?php     } ?>
                      </table>
                      <div>
        <?php 
        $sql=mysqli_query($con,"SELECT * FROM `dolr_expense_entry` WHERE `id`='$id' ORDER BY id DESC LIMIT 1");
        $cnt=mysqli_num_rows($sql);
        if($cnt>0){ 
          $data=mysqli_fetch_object($sql); 
          $aprvlstg=$data->aprvl_status;
          $sessionid=$_SESSION['ERP_SESS_ID'];
          if(($sessionid==43 && $aprvlstg=='0') || ($sessionid==43 && $aprvlstg=='1') || ($sessionid==43 && $aprvlstg=='2')){ ?>
            <form name="form" method="POST" class="forms-sample">
          <fieldset>
                    <legend><h5><b>Update Dollar Expense Entry Status:</b></h5></legend> 
                      <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Update Status :</label>
                              <select class="form-control"  name="apsts" id="apsts">
                                <option value="approve">Approve</option>
                                <option value="hold">Hold</option>
                                <option value="cancel">Cancel</option>
                        <?php if(($sessionid!=43 && $aprvlstg!='0')){  ?>
                                <option value="recheck">recheck</option>
                        <?php  }  ?>
                              </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Add Message :</label>
                              <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder=" description of expenses" style="resize:none" required></textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">              
                          <div class="form-group">
                            <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">
                          </div>
                        </div>
                  </div>
          </fieldset>
        </form>

<?php }  }   ?>
                        

                      </div>
          </div>
        <!-- /.panel -->
        </div>
               
      <!--// Body Ends Here -->    	
      </div>
    <!-- /.row -->
    </div>
  <!-- /#page-wrapper -->
  <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- ############################################### -->
  <script type="text/javascript">
  </script>
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>
  </body>
</html>
