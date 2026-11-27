<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Manage JV: Suryam Group</title>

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
   
   
   $('#bulkm_table').DataTable({
   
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
                        <h4 class="page-header">Manage JV</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                       <?php if(isset($_GET['msg'])) { 
                          $msg = $_GET['msg'];
                          echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>"; 
                        } ?>
                    <div class="col-lg-12">
                      
                   
                       
                        <div class="panel panel-default">
                            <div class="panel-heading">
        
                   <span>
                   
                   <button onClick='javascript:location.href="addjv_client.php"' class="btn btn-success  btn-xs" style="font-weight: bold;">ADD JV Client</button>
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='bulkm_table' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;">   
                                                  <th>Sl No.</th>
                                                  <th>Client Name</th>
                                                  <th>State</th>
                                                  <th>Email</th>
                                                  <th>Cell</th>
                                                  <th>Operations</th>
                        
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     
    
    

    $result = mysqli_query($con, "SELECT * FROM `tend_jv_client_basic_info` WHERE `status`='1'  ORDER BY `id` DESC");
      
     $i=1;
      $cntrowsc = mysqli_num_rows($result);
    while($fetch=mysqli_fetch_object($result))
   {
                               
   
    ?>                 

                                        <tr style="background-color:#f5f0f4;"> 
                                          <td><?php echo $i; ?></td>
                                          <td><?php echo $fetch->cmp_name; ?></td>   
                                          <td><?php //echo $fetch->b_state; 
                                                $slcts= mysqli_query($con, "SELECT * FROM `tend_state` WHERE id = '$fetch->b_state' AND status ='1'");
                                                $fetchst= mysqli_fetch_object($slcts);
                                              echo   $fetchst->sname;
                                          ?></td>
                                          <td><?php echo $fetch->b_email; ?></td>
                                          <td><?php echo $fetch->b_cntno; ?></td>
                                          <td nowrap>
                                          <?php
                                          $bcrb= $fetch->created_by;
                                          if ($fetch->cmp_name !='' && $fetch->status == 1) {
                                            //&& $_SESSION['ERP_SESS_ID']== $bcrb
                                        ?>
                                          <a href="addjv_client.php?basic_id=<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs"><b>Edit JV Client</b></a>
                                        
                                        <?php } ?>
                                         <a href="vwjv_client.php?bid=<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><b>View JV Client</b></a>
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