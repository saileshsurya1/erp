<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>All Costing Details : Suryam Group</title>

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
   
   
   $('#allcosting_table').DataTable({
   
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
                        <h4 class="page-header">All Costing Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <?php if(isset($msg)) { echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>"; } ?>
                       
                        <div class="panel panel-default">
                            <div class="panel-heading">   
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='allcosting_table' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;">   
                                                <th>#</th>
                                                <th>Tender Number</th>
                                                <th>Costing Eng</th>
                                                <th>Assign Date</th>
                                                <th>Target Date</th>
                                                <th>Costing Status</th>
                                                <th>Approval Stages</th>
                                                <th>Operations</th>
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     
    
    

      $result = mysqli_query($con, "SELECT x.*,y.`fullname`, x.`id` as c_id FROM `tend_approve_tenders` x, `mstr_emp` y WHERE x.`cost_by_id`= y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
      
    $i=1;
      
    while($fetch=mysqli_fetch_object($result))
    {
     //Drafted button in searching and techbiding and costing and testing                          
    ?>                 

                               <tr style="background-color:#f5f0f4;"> 
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $fetch->tend_num; ?></td>
                                        <td><?php  
                                          
                                           $csteng = $fetch->cost_by_id;
                                           $ceqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng' AND `status`='1'");
                                            $fthce = mysqli_fetch_object($ceqr);
                                            echo $fthce->fullname;
                                                                    ?>
                                        </td>
                                        <td><?php echo $fetch->assign_date; ?></td>
                                        <td><?php echo $fetch->trgcst_date; ?></td>
                                        <td> 

                                           <?php
                                            $cstqr = mysqli_query($con, "SELECT * FROM `tend_costing` WHERE `status`='1'  AND `tndrnum`='$fetch->tend_num'");
                                            $fthqr = mysqli_fetch_object($cstqr);
                                            $cntb = mysqli_num_rows($cstqr);

                                            if ($cntb == 1) {
                                              echo "<p style='text-align:center; font-weight: bold; color: #0ba00b;'>Added</p>";
                                            }
                                            else {
                                              echo "<p style='text-align:center; font-weight: bold; color: #ff0000;'>Not Added</p>";
                                            }
                                          ?>

                                        </td>
                                        
                                <td>
                                <?php
                                if ($cntb == 1) {
                                                  
                                                  $apstg = $fthqr->approval_stage;

                                                  if ($apstg == 0) {
                                                    echo "Recheck";
                                                  }
                                                  else if ($apstg == 1) {
                                                    echo "1st Stage";
                                                  }

                                                  else if ($apstg == 2) {
                                                    echo "2nd Stage";
                                                  }
                                                  else if ($apstg == 3 && $fthqr->final_approval) {
                                                    echo "Final Approved";
                                                  }
                                                  elseif($apstg == 6){
                                                      echo "Drafted";
                                                  }
                                                  else {
                                                    echo "3rd Stage";
                                                  }
                                                } else{
                                                  echo "NA";
                                                }
                                                
                                                ?>
                                
                                </td>
                                        
                                      
                                        <td nowrap>
                                          <?php if($cntb == 1){ ?>
                                            <a href="vwcosting.php?id=<?php echo $fthqr->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View Costing</b></a>
                                                  <?php } else{
                                                    echo "NA";
                                                  } ?>
                                     
                                        </td>
                              </tr> 




<?php $i++;}?>
                                     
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