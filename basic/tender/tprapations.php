<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Tender Preparation Status</title>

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
   
   
   $('#tpraparations_table').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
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
                        <h4 class="page-header">Tender Preparation Status</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <button onClick='javascript:location.href="r_tprapations.php"' class="btn btn-warning btn-xs">Running</button>
                                <button onClick='javascript:location.href="c_tprapationst.php"' class="btn btn-danger btn-xs">Closed</button>
                          
        
                   <span>
                   
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='tpraparations_table' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;">   
                         <th>#</th>
                        <th>Tender Number</th> 
                        <th>Segment Type</th>
                        <th>Cost</th>
                        <th>Department</th>
                        <th>Costing Status</th>
                        <th>Costing Eng</th>
                        <th>Biding Status</th> 
                        <th>Bid Eng</th> 
                        <th>Testing Status</th>
                        <th>Testing Eng</th>
                        <th>Details</th>
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     


      $result = mysqli_query($con, "SELECT x.*, y.`tndrnum`,`segment`,`onsubdt`,`offsubdt` FROM `tend_techbid` x, `tend_searching` y WHERE x.`tndrnum`= y.`tndrnum` AND x.`status`='1' ORDER BY x.`id` DESC"); 
    
    $i=1;
    while($fetch=mysqli_fetch_object($result))
    {
                     
                     
                     
    ?>                 
                          <tr>  
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->tndrnum; ?></td>
                        <td><?php echo $fetch->segment; ?></td>
                        <td><?php echo $fetch->tndvle; ?></td>
                        <td><?php 
                        //echo $fetch->tndorg;
                        $depts = $fetch->tndorg;
                                            $orgnsqr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$depts'");
                                            $fthorgns = mysqli_fetch_object($orgnsqr);
                                            echo $fthorgns->department;

                         ?></td>
                         <?php 
                         $cstdtls= mysqli_query($con, "SELECT `tndrnum`,`cstengg`,`approval_stage`,`final_approval` FROM `tend_costing` WHERE `tndrnum`='$fetch->tndrnum'");
                        
                         $fetchcstdt=mysqli_fetch_object($cstdtls);
                         ?>
                        <td><?php
                           $apvcst= (isset($fetchcstdt->approval_stage));
                           if($apvcst == ""){
                            echo "Pending";
                           } else if($apvcst== 0){
                            echo "Recheck";
                           }else if($apvcst== 1){
                            echo "1st Stage";
                           } else if($apvcst ==2){
                            echo "2nd Stage";
                           }
                            else if($apvcst == 3 && $fetchcstdt->final_approval){
                            echo "Final Approval";
                           }
                           else{
                            echo "3rd Stage";
                           }


                         ?> </td>
                        <td>
                          <?php if(isset($fetchcstdt->cstengg) && $fetchcstdt->cstengg !=""){
                          $ceng= $fetchcstdt->cstengg;
                          $cenggqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$ceng'");
                          $fetobjceng= mysqli_fetch_object($cenggqr);
                          echo $fetobjceng->fullname;
                        } 
                        else{
                          echo "NA";
                        } ?>
                          
                        </td>
                        
                        <td>
                          <?php 
                          if($fetch->bid_status==0){
                          $apvtapv= $fetch->approval_stage;
                          if($apvtapv==0){
                            echo "Recheck";
                          }else if($apvtapv==1){
                            echo "1st Stage";
                          }else if($apvtapv==2){
                            echo "2nd Stage";
                          }elseif($apvtapv==3 && $fetch->final_approval){
                            echo "Final Approval";
                          }

                          } else{
                             $scndapstg = $fetch->bid_status;
                      if($scndapstg == 1){
                        echo "Bid Pending";
                      }
                      else if ($scndapstg == 2){
                         echo "Bid Approved";
                      }
                      else if ($scndapstg == 3)
                      {
                        echo "Recheck";
                      }
                    }
                           ?>
                          
                        </td>
                        
                        <td>
                          <?php 
                        $bengg= $fetch->bidengg;
                        $mstbeng=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$bengg'");
                        $fthbid = mysqli_fetch_object($mstbeng);
                        echo $fthbid->fullname; 
                         ?>
                         </td>
                         <?php
                         $ststqr= mysqli_query($con, "SELECT `tndrnum`,`testengg`,`approval_stage`,`final_approval` FROM `tend_testing` WHERE `tndrnum`='$fetch->tndrnum'");
        
                         $fetchtst=mysqli_fetch_object($ststqr);
                          ?>
                        <td>
                          <?php
                           $apvtst= (isset($fetchtst->approval_stage));
                           if($apvtst == ""){
                            echo "Pending";
                           } else if($apvtst== 0){
                            echo "Recheck";
                           }else if($apvtst== 1){
                            echo "1st Stage";
                           } else if($apvtst ==2){
                            echo "2nd Stage";
                           }
                            else if($apvtst == 3 && $fetchtst->final_approval){
                            echo "Final Approval";
                           }
                           else{
                            echo "3rd Stage";
                           }


                         ?>

                        </td>
                        <td>
                           <?php if(isset($fetchtst->testengg) && $fetchtst->testengg !=""){
                          $tengg= $fetchtst->testengg;
                          $tenggqry= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$tengg'");
                          //echo "SELECT * FROM `mstr_emp` WHERE id='$tengg'";
                          $fettengg= mysqli_fetch_object($tenggqry);
                          echo $fettengg->fullname;
                        } 
                        else{
                          echo "NA";
                        } ?>
                         </td>
                    <td><a href="vwtechbid.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b> View Techbid </b></a></td>
                    </tr>
                    





                                     
<?php  $i++; } ?>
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
      
        