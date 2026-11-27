<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
  ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>View Payment Details: Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
 <script type="text/javascript">
      $(document).ready(function() {
        getTotald();
      });
      function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".tol" ).each(function() {

               diftol += Number($( this ).text());
               //alert ('diftol');
            });
        $('#sumval').val(diftol.toFixed(2));
      }
    </script>
    
 
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
      <?php require_once('../header.php'); // include Header Portion ?>
             
      <?php require_once('../menu.php'); // include Menu Portion ?>
          
      </nav>
                 <?php   
            $id=$_GET['t_id'];
            $sql_fetch = mysqli_query($con,"SELECT x.* FROM `tend_techbid` x  WHERE x.`status`='1' AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
            $sqlreq= mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `tenderno`='$fetch->tndrnum' AND `bid_id`='$fetch->id'");  
             $fetchreq= mysqli_fetch_object($sqlreq);
          ?>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Payment Details</h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
           <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        </span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
       
        <form name="form" method="post" id="main-form" class="forms-sample" enctype="multipart/form-data">
         
     
          <!-- START OF TENDER DETAILS -->
          <fieldset style="margin-left: 10px;">
            
             
         <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-12">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label>Request No</label>
                         <input type="text" name="requno" id="requno" class="form-control" placeholder="Request No" value="<?php if(isset($fetchreq->request_no)){ echo $fetchreq->request_no;} else{  echo 'RQNO000'. $fetch->id ;} ?>"  autocomplete="off" readonly>
                      </div>
                    </div>
                  <div class="col-lg-4 col-md-6">
                     <div class="form-group">
                     <label for="tdate">Date</label>
                     <input type="text" name="tdate" id="tdate" class="form-control" placeholder="YYYY-MM-DD" value="<?php if(isset($fetchreq->tdate)){ echo $fetchreq->tdate;} else{echo date('Y-m-d');}  ?>"  autocomplete="off" readonly>
                   </div>
                </div>
                    <div class="col-lg-4 col-md-6">
                     <div class="form-group">
                     <label for="tndno">Tender Number</label>
                     <input type="text" name="tndno" id="tndno" class="form-control" placeholder="Tender Number" value="<?php echo $fetch->tndrnum; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
               </div>
               <div class="col-lg-12">
                 <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="tdept">Department</label>
                     <input type="text" name="tdept" id="tdept" class="form-control" placeholder="Department"
                      autocomplete="off" value="<?php 
                                         $dept=$fetch->tndorg;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department; ?>" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ttstate">State</label>
                     <input type="text" name="ttstate" id="ttstate" class="form-control" placeholder="State"  value="<?php  $serstate= $fetch->state;
                                          $slstate= mysqli_query($con, "SELECT * FROM tend_state WHERE id=$serstate");
                                          $ftchstate= mysqli_fetch_object($slstate);
                                          echo $ftchstate->sname; ?>" autocomplete="off" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ldateo">Last Date Online</label>
                     <input type="text" name="ldateo" id="ldateo" class="form-control" placeholder="YYYY-MM-DD" value="<?php echo $fetch->onlstdt; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6">
                     <div class="form-group">
                     <label for="ldateof">Last Date Offline</label>
                     <input type="text" name="ldateof" id="ldateof" class="form-control" placeholder="YYYY-MM-DD" value="<?php echo $fetch->offlstdt; ?>"  autocomplete="off" readonly>
                   </div>
                </div>
               </div>
               <table class="table table-bordered">
                 <thead>
                  <tr style="color: #900c09;">
                   <th>Type Of Fee</th>
                   <th>Amount</th>
                   <th>Shape</th>
                   <th>Details</th>
                   <th>Status</th>
                 </tr>
                 </thead>
                 <tbody>
                  <tr>
                   <td><b>EMD</b></td>
                   <td><span class="tol" name="emdv" id="emdv"><?php echo $fetch->emdvle; ?></span></td>
                   <td><?php echo $fetch->emdshp; ?></td>
                   <td><button type="button" id="abc<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   
                   </td>
                   <td>
                   <?php 
                    if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?>
                       
                     </td>
                  
                 </tr>
                      <tr>
                      <td colspan="7">
                        <div id="msgemd<?php echo $fetch->id; ?>"  style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="1">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                             <div class="col-lg-8">
                              <div class="form-group"> 
                                <label style="text-decoration: underline;"></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                        <th>#</th>
                                                        <th>Tender Number</th>
                                                        <th>Message</th>
                                                        <th>Message By</th>
                                                        <th>Create On</th>
                                                        
                                                </tr>
                                            </thead>
                                            <?php
                                                    $sl = 1;
                            
                                               $sqlemd= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='1' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             

                                                    $count_emd = mysqli_num_rows($sqlemd);

                                                    if ($count_emd > 0) {
                                                       while ($fetchemd = mysqli_fetch_object($sqlemd)) {
                                            ?>
                                            <tbody>
                                             
                                                <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td><?php echo $fetchemd->t_tendernum; ?></td>
                                                      <td><?php echo $fetchemd->p_message; ?></td>
                                                      <td><?php
                                                      $cdnm= $fetchemd->pmsg_by;
                                                       $cdqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$cdnm'");
                                                    $fthcdnm = mysqli_fetch_object($cdqr);
                                                    echo $fthcdnm->fullname;
                                                       ?></td>
                                                       <td><?php echo $fetchemd->created_on; ?></td>
                                                </tr>
                                           
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                </div> 
                              </div> 
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                 
                  <tr>
                   <td><b>Document Fee</b></td>
                   <td><span class="tol" name="docv" id="docv"><?php echo $fetch->docfee; ?></span></td>
                   <td><?php echo $fetch->docshp; ?></td>
                   <td><button type="button" id="docb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                </td>
                   <td><?php 
                    if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?></td>
                   
                 </tr>
                    <tr>
                      <td colspan="7">
                        <div id="msgdoc<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="2">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                             <div class="col-lg-8">
                                <div class="form-group">
                                  <label for="msgone" style="color: #de140e;">Message</label>
                                  <?php
                             $sqldoc= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='2' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             $fetchdoc= mysqli_fetch_object($sqldoc);

                             ?>
                                   <label style="text-decoration: underline;"></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                        <th>#</th>
                                                        <th>Tender Number</th>
                                                        <th>Message</th>
                                                        <th>Message By</th>
                                                        <th>Create On</th>
                                                        
                                                </tr>
                                            </thead>
                                            <?php
                                                    $sl = 1;
                                              $sqldoc= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='2' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                                                $count_doc = mysqli_num_rows($sqldoc);

                                                    if ($count_doc > 0) {
                                                       while ($fetchdoc= mysqli_fetch_object($sqldoc)) {
                                            ?>
                                            <tbody>
                                             
                                                <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td><?php echo $fetchdoc->t_tendernum; ?></td>
                                                      <td><?php echo $fetchdoc->p_message; ?></td>
                                                      <td><?php
                                                      $cdnm= $fetchdoc->pmsg_by;
                                                       $cdqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$cdnm'");
                                                    $fthcdnm = mysqli_fetch_object($cdqr);
                                                    echo $fthcdnm->fullname;
                                                       ?></td>
                                                       <td><?php echo $fetchdoc->created_on; ?></td>
                                                </tr>
                                           
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                  
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                 
         
               <tr>
                   <td><b>Processing Fee</b></td>
                   <td><span class="tol" name="prcv" id="prcv"><?php echo $fetch->prcsfee; ?></span></td>
                   <td><?php echo $fetch->prcshp; ?></td>
                   <td><button type="button" id="prcb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   </td>
                   <td><?php 
                    if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?></td>
                 </tr>
                  <tr>
                      <td colspan="7">
                        <div id="msgprc<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                           
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="3">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                              <div class="col-lg-8">
                                <div class="form-group">
                                 <label style="text-decoration: underline;"></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                        <th>#</th>
                                                        <th>Tender Number</th>
                                                        <th>Message</th>
                                                        <th>Message By</th>
                                                        <th>Create On</th>
                                                        
                        
                                                </tr>
                                            </thead>
                                            <?php
                                                    $sl = 1;
                            
                                                 $sqlprc= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='3' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             

                                                    $count_prc = mysqli_num_rows($sqlprc);

                                                    if ($count_prc > 0) {
                                                       while ($td = mysqli_fetch_object($sqlprc)) {
                                            ?>
                                            <tbody>
                                             
                                                <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td><?php echo $td->t_tendernum; ?></td>
                                                      <td><?php echo $td->p_message; ?></td>
                                                      <td><?php
                                                      $tstnm= $td->pmsg_by;
                                                       $tstqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tstnm'");
                                                    $fthtstnm = mysqli_fetch_object($tstqr);
                                                    echo $fthtstnm->fullname;
                                                       ?></td>
                                                       <td><?php echo $td->created_on; ?></td>
                                                </tr>
                                           
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                </div>
                              </div> 
                             
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>
                <tr>
                   <td><b>Registration Fee</b></td>
                   <td><span class="tol" name="regv" id="regv"><?php echo $fetch->rgstfee; ?></span></td>
                   <td><?php echo $fetch->rgstshp; ?></td>
                   <td><button type="button" id="regb<?php echo $fetch->id; ?>" class="btn btn-info mr-2">Click</button>
                   </td>
                   <td><?php 
                    if(!isset($fetchreq->pay_approval_stg) || $fetchreq->pay_approval_stg =='' ){
                    echo "Coordinator";
                   }
                   elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==2) {
                     echo "Team Lead";
                    } 
                    elseif(isset($fetchreq->pay_approval_stg) && $fetchreq->pay_approval_stg==3)
                    {
                      echo "Finance";
                    } 
                    
                     ?></td>
                 </tr>
                       <tr>
                      <td colspan="7">
                        <div id="msgreg<?php echo $fetch->id; ?>" style="display: none;">
                          <form method="post" class="forms-sample">
                            <div class="row">

                              <input type="hidden" name="msg_id" id="msg_id" value="4">
                              <input type="hidden" name="tndno_msg" id="tndno_msg" value="<?php echo $fetch->tndrnum; ?>">
                             <div class="col-lg-8">
                                <div class="form-group">
                                
                                  <label style="text-decoration: underline;"></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                        <th>#</th>
                                                        <th>Tender Number</th>
                                                        <th>Message</th>
                                                        <th>Message By</th>
                                                        <th>Create On</th>
                                                        
                                                </tr>
                                            </thead>
                                            <?php
                                                    $sl = 1;
                            
                                                 $sqlreg= mysqli_query($con, "SELECT * FROM `tend_payment_request_msg` WHERE msg_id='4' AND `t_id`='$fetch->id' ORDER BY `id` DESC");
                          
                             

                                                    $count_reg = mysqli_num_rows($sqlreg);

                                                    if ($count_reg > 0) {
                                                       while ($tdf = mysqli_fetch_object($sqlreg)) {
                                            ?>
                                            <tbody>
                                             
                                                <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td><?php echo $tdf->t_tendernum; ?></td>
                                                      <td><?php echo $tdf->p_message; ?></td>
                                                      <td><?php
                                                      $cdnm= $tdf->pmsg_by;
                                                       $cdqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$cdnm'");
                                                    $fthcdnm = mysqli_fetch_object($cdqr);
                                                    echo $fthcdnm->fullname;
                                                       ?></td>
                                                       <td><?php echo $tdf->created_on; ?></td>
                                                </tr>
                                           
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                </div>
                              </div> 
                              
                            </div>
                          </form>
                        </div>
                      </td>
                    </tr>

                     <tr>
                   <td><b>Total</b></td>
                   <td><span><input type="text"  id="sumval" class="sumval" name="sumval" value="" autocomplete="off" readonly></span></td>
                   <td></td>
                   <td></td>
                   <td></td>
                 </tr>

                 </tbody>
               </table>
  
         
        </div>
   </div>

          </fieldset>
    <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#abc<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgemd<?php echo $fetch->id; ?>').toggle('show');  
                        });   
                      });
                 </script>
                   
        <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#docb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgdoc<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
                   
         <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#prcb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgprc<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
         <script type="text/javascript">
                      jQuery(document).ready(function(){
                        jQuery('#regb<?php echo $fetch->id; ?>').on('click', function(event) {
                          jQuery('#msgreg<?php echo $fetch->id; ?>').toggle('show');
                        });
                      });
                    </script>
  

          
         
       
        </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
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

