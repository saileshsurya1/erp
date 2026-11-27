<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['approve'])) // Add query 
{  
  $id = $_GET['id'];
  $dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date('Y-m-d');
  $msge= mysqli_real_escape_string($con, $_POST['msg']);
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  if($apsts=='hold')
  { 
     $insertsql=mysqli_query($con,"INSERT INTO dolr_p_ent_aprvl (aprvdt,dolr_p_ent_id,aprvrid,aprvsts,holdsts,msg) VALUES ('$dt','$id','89','0','1','$msge')");
    $updatesql=mysqli_query($con,"UPDATE  dolr_p_ent  SET holdstatus='1' WHERE  id='$id'");
    $msg="Payment Request on Hold ...";
  }
  if($apsts=='cancel')
  { 
    $status='0';
    $updatesql=mysqli_query($con,"UPDATE dolr_p_ent SET status='$status' WHERE id='$id'");
    header("Location: dolrpyentrylist.php");
  }
  if($apsts=='approve')
  {
    $insertsql=mysqli_query($con,"INSERT INTO dolr_p_ent_aprvl (aprvdt,dolr_p_ent_id,aprvrid,aprvsts,holdsts,msg) VALUES ('$dt','$id','89','1','0','$msge')");
    $updatesql=mysqli_query($con,"UPDATE  dolr_p_ent  SET holdstatus='0', aprvlstg='1' WHERE id='$id'");


    $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET aprov_status='5' WHERE refid='$id' and amnttype='debit'");

    $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET aprv_status='5' WHERE entered_id='$id' and typ='debit'");
    $msg=" Approval done ... ";


  }
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dollar Payment Entry View: Suryam Group</title>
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
      $query = mysqli_query($con,"SELECT x.*,y.`reqno`,z.`name`,z.`secname`,a.`ordr_no`,b.`fullname` FROM `dolr_p_ent` x,`dolr_paymnt_rqst` y,`dolr_head` z,`dolr_pymnt_entry` a,`mstr_emp` b WHERE x.`status`='1' and x.`reqno`=y.`id`  and x.`person`=z.`id` and x.`ordrno`=a.`id` and x.`created_by`=b.`id` and x.`id`='$id' ");
      $fetch = mysqli_fetch_object($query);  ?>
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
                <?php echo $fetch->entdate; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Reference Number : </label>
                <?php echo $fetch->refno; ?>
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
                <label>Order Number : </label>
                <?php  
                  $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'");
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->ordr_no";
                ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>Dollar Head(Person):  </label>
                <?php echo $fetch->name." ".$fetch->secname; ?>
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
                <label>Amount:  </label>
                &#x20B9;<?php echo $fetch->amount; ?>
                </div>
                </div>
                <div class="col-lg-6">
                <div class="form-group">
                <label>UTR:</label>
                <?php
                echo $fetch->utr; ?>
                </div>
                </div>
                
                  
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
                        $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from dolr_p_ent_aprvl x,mstr_emp y WHERE x.`dolr_p_ent_id`='$id' and y.`id`=x.`aprvrid` order by id desc");
                        $cnt=mysqli_num_rows($sqlquery);
                        if($cnt>0){
                          while($data=mysqli_fetch_object($sqlquery)){ ?>
                      <tr>
                        <td><?php  echo $data->aprvdt; ?></td>
                        <td><?php if($data->holdsts==1)
                        {
                          echo "On Hold";
                        }else
                        {
                          if($data->aprvsts==0 ){ echo "Raised"; } if($data->aprvsts==1){ echo "Approved"; } 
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
        $sql=mysqli_query($con,"SELECT * FROM dolr_p_ent_aprvl  WHERE dolr_p_ent_id='$id' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sql)>0){
        $data=mysqli_fetch_object($sql);
        $aprvlstg=$data->aprvsts;
        if(($enteredid==89 && $aprvlstg=='0')){ ?>
        <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Dollar Payment Request Status:</b></h5></legend> 
                 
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
