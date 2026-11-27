<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Pending Request: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
      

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
    <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../css/startmin.css" rel="stylesheet">
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
    
<script>
$(document).ready(function() {
   $('#ppayment_table').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   }); 
});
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
                        <h4 class="page-header">Pending Request</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
        
                   <span>
                     <button onClick='javascript:location.href="allpaymentreq.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">All Request</button>
                      <button onClick='javascript:location.href="pending_paymentreq.php"' class="btn btn-default btn-md" style="font-weight: bold;">Pending Request</button>

                     <button onClick='javascript:location.href="tend_paymentreq.php"' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;">Back</button>
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                  <table class="table table-striped" id='ppayment_table' style="width:100%;" border='2'>

                                        <thead> 

                       <tr style="background-color:#a2fc8b;">   
                        <th>#</th>
                        <th>Date</th> 
                        <th>Req. No</th>
                        <th>Tender No</th>
                        <th>State</th>
                        <th>Dept</th>
                        <th>Segement</th>
                        <th>Last Date</th>
                        <th>Details</th> 
                        <th>Raised By</th>
                        <th>Status</th>    
                      </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                    
      $result = mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment` FROM `tend_techbid` x, `tend_searching` y WHERE x.`tndrnum`= y.`tndrnum` AND x.`status`='1' AND x.`final_approval`='1' ORDER BY x.`id` DESC");
      
     
    $i=1;
    $j=1;
    while($fetch=mysqli_fetch_object($result))
    {
      
    
      
        $result1 = mysqli_query($con, "SELECT * FROM `tend_payment_request` WHERE `bid_id`='$fetch->id'");
                                            
           $count_final = mysqli_num_rows($result1);
           
       if($count_final > 0) {
         while ($fetchft = mysqli_fetch_object($result1)) {
         if(isset($fetchft->pay_approval_stg) && $fetchft->pay_approval_stg ==2 && $_SESSION['ERP_SESS_ID']=='175'){   
   
    ?>                 

                                   <tr style="background-color:#f5f0f4;"> 
                                         
                                          <td><?php echo $j++; ?></td>   
                                          
                                          <td><?php echo $fetch->created_on; ?></td>
                                          <td>RQNO000<?php echo $fetch->id; ?></td>
                                          <td><?php echo $fetch->tndrnum; ?></td>
                                          <td>
                                          <?php 
                                          $serstate= $fetch->state;
                                          $slstate= mysqli_query($con, "SELECT * FROM tend_state WHERE id=$serstate");
                                          $ftchstate= mysqli_fetch_object($slstate);
                                          echo $ftchstate->sname; 
                                          ?>
                                          </td>
                                           <td><?php 
                                           $dept=$fetch->tndorg;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department;
                                          ?></td>
                                          <td><?php echo $fetch->segment; ?></td>
                                          <td>
                                            <?php
                                             if($fetch->onlstdt > $fetch->offlstdt){
                                              echo $fetch->onlstdt;
                                             } else{
                                              echo $fetch->offlstdt;
                                             }
                                            ?></td>
                                            <td><a href="viewtendpayreq.php?t_id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>
                                            <td>
                                            <?php
                                              $tndeng=$fetch->bidengg;
                                              $tenggqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$tndeng'");
                                              $fetchteng= mysqli_fetch_object($tenggqr);
                                              echo $fetchteng->fullname;
                                             ?>   
                                             </td>
                                            <td>
                                              <?php
                                       echo "Team Lead";
                                             ?>  
                                             </td>
                                           
                                         
                                        </tr> 
       

<?php  } 

else if(isset($fetchft->pay_approval_stg) && $fetchft->pay_approval_stg== 3 && $_SESSION['ERP_SESS_ID']=='13'){

 ?>
            <tr style="background-color:#f5f0f4;"> 
                                         
                                          <td><?php echo $j++; ?></td>   
                                          
                                          <td><?php echo $fetch->created_on; ?></td>
                                          <td>RQNO000<?php echo $fetch->id; ?></td>
                                          <td><?php echo $fetch->tndrnum; ?></td>
                                          <td>
                                          <?php 
                                          $serstate= $fetch->state;
                                          $slstate= mysqli_query($con, "SELECT * FROM tend_state WHERE id=$serstate");
                                          $ftchstate= mysqli_fetch_object($slstate);
                                          echo $ftchstate->sname; 
                                          ?>
                                          </td>
                                           <td><?php 
                                           $dept=$fetch->tndorg;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department;
                                          ?></td>
                                          <td><?php echo $fetch->segment; ?></td>
                                          <td>
                                            <?php
                                             if($fetch->onlstdt > $fetch->offlstdt){
                                              echo $fetch->onlstdt;
                                             } else{
                                              echo $fetch->offlstdt;
                                             }
                                            ?></td>
                                            <td><a href="viewtendpayreq.php?t_id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>
                                            <td>
                                            <?php
                                              $tndeng=$fetch->bidengg;
                                              $tenggqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$tndeng'");
                                              $fetchteng= mysqli_fetch_object($tenggqr);
                                              echo $fetchteng->fullname;
                                             ?>   
                                             </td>
                                            <td>
                                              <?php
                                           echo "Finance";
                                             ?>  
                                             </td>
                                           
                                         
                                        </tr> 

 <?php } elseif(isset($fetchft->pay_final_approval) && $fetchft->pay_final_approval== 1){

 continue;
  ?>
       
 <?php } } ?>
<?php } else{
 $bid=$fetch->bidengg;
           if(!isset($fetchft->pay_approval_stg) || $fetchft->pay_approval_stg ==''){ 
           if($_SESSION['ERP_SESS_ID']== $bid){ 

    ?>                 

                                        <tr style="background-color:#f5f0f4;"> 
                                         
                                          <td><?php echo $j++; ?></td>   
                                          
                                          <td><?php echo $fetch->created_on; ?></td>
                                          <td>RQNO000<?php echo $fetch->id; ?></td>
                                          <td><?php echo $fetch->tndrnum; ?></td>
                                          <td>
                                          <?php 
                                          $serstate= $fetch->state;
                                          $slstate= mysqli_query($con, "SELECT * FROM tend_state WHERE id=$serstate");
                                          $ftchstate= mysqli_fetch_object($slstate);
                                          echo $ftchstate->sname; 
                                          ?>
                                          </td>
                                           <td><?php 
                                           $dept=$fetch->tndorg;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department;
                                          ?></td>
                                          <td><?php echo $fetch->segment; ?></td>
                                          <td>
                                            <?php
                                             if($fetch->onlstdt > $fetch->offlstdt){
                                              echo $fetch->onlstdt;
                                             } else{
                                              echo $fetch->offlstdt;
                                             }
                                            ?></td>
                                            <td><a href="viewtendpayreq.php?t_id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>
                                            <td>
                                            <?php
                                              $tndeng=$fetch->bidengg;
                                              $tenggqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$tndeng'");
                                              $fetchteng= mysqli_fetch_object($tenggqr);
                                              echo $fetchteng->fullname;
                                             ?>   
                                             </td>
                                            <td>
                                              <?php
                                           echo "Coordinator";
                                             ?>  
                                             </td>
                                           
                                         
                                        </tr> 
                                      <?php } } ?>

<?php } ?>

                                     
<?php $i++;} ?>
   </tbody>
                              </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
      
    
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>      
  </html>