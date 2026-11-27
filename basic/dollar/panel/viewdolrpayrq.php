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
    if($modify_by=='338')
    {                           // Sambit ID    //soumyajit jena - 338    nagmani singh - 395    ajeet kumar singh - 89
       $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','0','1','$modify_by','$msge','$dt')");
    }
    if($modify_by=='395')
    {                           // Ashutosh Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','1','1','$modify_by','$msge','$dt');");
    }
    if($modify_by=='89')
    {                            // Lalit Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','2','1','$modify_by','$msge','$dt');");
    }
    $updatesql=mysqli_query($con,"UPDATE  dolr_paymnt_rqst  SET holdstatus='1' WHERE  id='$id' ");
    $msg="Payment Request on Hold ...";
  }
  if($apsts=='cancel')
  { 
    $status='0';
    $updatesql=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET status='$status' WHERE id='$id'");
    //echo "UPDATE dolr_paymnt_rqst SET status='$status' WHERE id='$id'";
    header("Location: dolrpaylist.php");
  }
  if($apsts=='approve')
  {
    if($modify_by=='338')
    {                           // Sambit ID
       $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','1','0','$modify_by','$msge','$dt')");
       $updatesql=mysqli_query($con,"UPDATE  dolr_paymnt_rqst  SET holdstatus='0', aprvrnm='395' , aprvstg='1' WHERE  id='$id' ");
    }
    if($modify_by=='395')
    {                           // Ashutosh Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','2','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_paymnt_rqst  SET holdstatus='0', aprvrnm='89' , aprvstg='2' WHERE  id='$id' ");
    }
    if($modify_by=='89')
    {                            // Lalit Sir
      $insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','3','0','$modify_by','$msge','$dt');");
      $updatesql=mysqli_query($con,"UPDATE  dolr_paymnt_rqst  SET holdstatus='0', aprvrnm='0' , aprvstg='3' WHERE  id='$id' ");
    }
    $msg="Approval done ...";
  }
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dollar Payment Request View: Suryam Group</title>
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
      $chkagnt = mysqli_query($con,"SELECT agnst FROM `dolr_paymnt_rqst` WHERE status='1' AND id='$id'");
      $ftchfragnst = mysqli_fetch_object($chkagnt);
      if($ftchfragnst->agnst=='collection')
      {
        $query = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`coltnbilamnt` , a.`coltndednprcnt` , a.`id` as coltnid  , a.`coltndednamnt` ,a.`colnexptd`,a.`prcntg`,a.`amnt`,b.`ordr_no`,a.`totlprcntcolamnt`,a.`totlamnt`,a.`totladlamnt`,a.`totlsum` FROM `dolr_paymnt_rqst` x , `dolr_head` y,`mstr_emp` z , `dolr_paymnt_rqst_coltndtl` a , `dolr_pymnt_entry` b WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` AND x.`status`='1' AND x.`id`=a.`dolr_py_rqid` AND b.`id`=x.`odrno` AND x.`id`='$id' order by id desc");
        $fetch = mysqli_fetch_object($query);
      }else{
      $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname`,z.`fullname`,a.`ordrprcnt`,a.`ordramnt`,a.`ordrpaid`,a.`ordrblnc`,a.`ordrrqst`,b.`ordr_no` FROM `dolr_paymnt_rqst` x , `dolr_head` y,`mstr_emp` z,`dolr_paymnt_rqst_orderdtl` a,`dolr_pymnt_entry` b WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` AND x.`status`='1' AND x.`id`=a.`dolr_py_rqid` AND b.`id`=x.`odrno` AND x.`id`='$id' order by id desc");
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
                <div class="col-lg-12">
                <div class="col-lg-6">
                <div class="form-group">
                <label>Date : </label>
                <?php echo $fetch->entrydate; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Request Number : </label>
                <?php echo $fetch->reqno; ?>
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
                <label>Recieve Person : </label>
                <?php
                echo $fetch->name." ".$fetch->secname; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Order Number : </label>
                <?php  // echo $fetch->ordr_no;
                      $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'" );
                      $data=mysqli_fetch_object($sqlcmd);
                      echo "$data->ordr_no"; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Work Type:  </label>
                <?php echo $fetch->wrktp; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Against: </label>
               <?php echo $fetch->agnst; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Mode of Payment :  </label>
                <?php echo $fetch->mop; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Order Amount:  </label>
                &#x20B9;<?php echo $fetch->ordr_loa_amnt; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Deduction %:</label>
                <?php
                echo $fetch->dednprcnt."%"; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Deduction Amount: </label>
                 &#x20B9;<?php echo $fetch->dednamnt; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Collection: </label>
                 &#x20B9;<?php 
                echo $fetch->coltn;
                ?>
                </div>
                </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                    <label>Dollar Amount: </label>
                     &#x20B9;<?php echo $fetch->dolramnt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                    <label>Dollar Paid:  </label>
                    &#x20B9;<?php echo $fetch->dolrpaid; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                    <label>Dollar Balance: </label>
                    &#x20B9;<?php echo $fetch->dolrblnc; ?>
                    </div>
                  </div>
                <?php 
                if($ftchfragnst->agnst!='collection'){  ?>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Percenage : </label>
                      <?php echo $fetch->ordrprcnt."%"; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label> Amount : </label>
                      &#x20B9;<?php echo $fetch->ordramnt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Paid : </label>
                      &#x20B9;<?php echo $fetch->ordrpaid; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Balance : </label>
                      &#x20B9;<?php echo $fetch->ordrblnc; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Request : </label>
                      &#x20B9;<?php echo $fetch->ordrrqst; ?>
                      </div>
                    </div>
          <!-- order ends here -->
                  <?php }else{   ?>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Billing Amount : </label>
                      &#x20B9;<?php echo $fetch->coltnbilamnt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Deduction % :</label>
                      <?php echo $fetch->coltndednprcnt."%"; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Deduction Amount :</label>
                      &#x20B9;<?php echo $fetch->coltndednamnt; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Collection Expected : </label>
                      &#x20B9;<?php echo $fetch->colnexptd; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Percentage : </label>
                      <?php echo $fetch->prcntg."%"; ?>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                      <label>Amount : </label>
                      &#x20B9;<?php echo $fetch->amnt; ?>
                      </div>
                    </div>

                    <table class="table table-bordered" width="100%"> 
                      <thead>
                        <tr>
                          <th class="text-center">Position</th>
                          <th class="text-center">Allowed</th>
                          <th class="text-center">Paid</th>
                          <th class="text-center">% on CV</th>
                          <th class="text-center">Amount</th>
                          <th class="text-center">Additional Amount</th>
                          <th class="text-center">Total Amount</th>
                        </tr>
                      </thead> 
                      <tbody>
<?php

  $sqlquery=mysqli_query($con,"SELECT x.`postn`,y.* FROM `dolr_postn` x,`dolr_paymnt_rqst_coltndtl_otherdtl` y  WHERE  y.`position`=x.`id` AND y.`dolr_py_rqid`='$fetch->id'");


  $i=1;
  $t=200;
  $z=1;
  while($data=mysqli_fetch_object($sqlquery)){ ?>  
                        <tr>
                          <td align="center"><?php echo "$data->postn"; ?></td>
                          <td align="center">&#x20B9; <?php echo "$data->allowed"; ?></td>
                          <td align="center">&#x20B9; <?php echo "$data->paid"; ?></td>
                          <td align="center"><?php echo "$data->prcnt_coltn"; ?> %</td>
                          <td align="center">&#x20B9; <?php echo "$data->amount"; ?></td>
                          <td align="center">&#x20B9; <?php echo "$data->adl_amnt"; ?></td>
                          <td align="center">&#x20B9; <?php echo "$data->totl_amnt"; ?></td>
                        </tr>
<?php } ?>
                      </tbody>
                      <tfoot>
                        <tr>
                          <th colspan="3" class="text-center">Total</th>
                          <th class="text-center"><?php echo "$fetch->totlprcntcolamnt"; ?> %</th>
                          <th class="text-center">&#x20B9; <?php echo "$fetch->totlamnt"; ?></th>
                          <th class="text-center">&#x20B9; <?php echo "$fetch->totladlamnt"; ?></th>
                          <th class="text-center">&#x20B9; <?php echo "$fetch->totlsum"; ?></th>
                        </tr>
                      </tfoot>
                    </table>
                  <?php
                  }
                  ?><br>
                  
                </div>
              </div>
            </div><!-- input here -->
          <legend><h5><b>Dollar Payment Request Status Info:-</b></h5></legend>
                    <table class="table table-bordered" width="100%">
                        <tr>
                          <th width="25%" style="background-color: #85929E;color: white;">Date :</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status:</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Approved By:</th>
                          <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                        </tr>
                        <?php
                        $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from dolr_paymnt_rqst_aprvl x,mstr_emp y WHERE x.`dolr_py_rqid`='$id' and y.`id`=x.`aprvr_id` order by id desc");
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
                          if($data->aprvr_stg==0 ){ echo "Raised"; } if($data->aprvr_stg==1){ echo "Passed"; } 
                          if($data->aprvr_stg==2){ echo "Released"; } if($data->aprvr_stg==3){ echo "Approved"; }
                        }
                         ?>
                        </td>
                        <td> <?php  echo $data->fullname;   ?></td>
                        <td><?php echo $data->msg; ?></td><!-- new -->
                      </tr>
                      <?php  }
                        }else{ ?>
                      <tr><th colspan="4" align="center"> No Records Found...</th></tr>
                 <?php     } ?>
                      </table>
          </div>
        <!-- /.panel -->
        </div>
        <?php
        $enteredid=$_SESSION['ERP_SESS_ID'];
        $sql=mysqli_query($con,"SELECT * FROM dolr_paymnt_rqst_aprvl WHERE dolr_py_rqid='$id' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sql)>0){
        $data=mysqli_fetch_object($sql);
        $aprvlstg=$data->aprvr_stg;
        if(($enteredid==338 && $aprvlstg=='0') || ($enteredid==395 && $aprvlstg=='1') || ($enteredid==89 && $aprvlstg=='2')){ ?>
        <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Dollar Payment Request Status:</b></h5></legend> 
                      <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Update Status :</label>
                              <select class="form-control"  name="apsts" id="apsts">
                                <option value="approve">Approve</option>
                                <option value="hold">Hold</option>
                                <option value="cancel">Cancel</option>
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
            <?php  }  
                 } ?>
        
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
