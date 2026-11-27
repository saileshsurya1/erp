<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Tender All Bulk Files : Suryam Group</title>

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
   
   
   $('#bulkall_table').DataTable({
   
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
                        <h4 class="page-header">Tender All Bulk Files</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <?php if(isset($msg)) { echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>"; } ?>
                          
                      <span>
                        <button onClick='javascript:location.href="addt_bulk_files.php"' class="btn btn-success  btn-xs" style="font-weight: bold;">ADD Files</button>
                      </span>
                       
                        <div class="panel panel-default">
                            <div class="panel-heading">
        
                   <span>
                   
                     <button onClick='javascript:location.href="bulk_pending.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Pending</button>
                      <button onClick='javascript:location.href="bulk_allfiles.php"' class="btn btn-default btn-md" style="font-weight: bold;">All Files</button>
                      <button onClick='javascript:location.href="bulk_approve.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Approved</button>
                      <button onClick='javascript:location.href="bulk_pending.php"' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;">Back</button>
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='bulkall_table' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;">   
                        <th>#</th>
                        <th>Date</th> 
                        <th>Segment</th>
                        <th>No Of Tenders</th>
                        <th>Qty Approved</th>
                        <th>Qty Rejected</th>
                        <th>Uploaded By</th>
                        <th>Details</th>
                       
                        
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     
    
    

      $result = mysqli_query($con, "SELECT * FROM `tend_bulk_files` WHERE `status`='1'  ORDER BY `id` DESC");
      
    $i=1;
      
    while($fetch=mysqli_fetch_object($result))
    {
                               
    ?>                 

                                        <tr style="background-color:#f5f0f4;"> 
                                          <td><?php echo $i; ?></td>
                                          <td><?php echo $fetch->created_on; ?></td>   
                                          <td><?php echo $fetch->bulk_segment; ?></td>
                                          <?php 
                                           $que = mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE  `bulk_id`='$fetch->id'");
                                              $count = mysqli_num_rows($que);
                                          ?>
                                          <td><?php echo $count; ?></td>
                                          <td><?php
                                           $quea = mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE `enqry_status`='1' AND `bulk_id`='$fetch->id'");
                                              $counta = mysqli_num_rows($quea); 
                                                  if ($counta > 0){
                                                    echo $counta;
                                                  }else{
                                                    echo "0";
                                                  }
                                              ?></td>
                                          <td><?php 
                                                 $quer = mysqli_query($con, "SELECT * FROM `tend_sview_bulk_apv` WHERE `enqry_status`='2' AND `bulk_id`='$fetch->id'");
                                              $countr = mysqli_num_rows($quer); 
                                                  if ($countr > 0){
                                                    echo $countr;
                                                  }else{
                                                    echo "0";
                                                  }
                                          ?></td>
                                          <td><?php
                                           $creatby=$fetch->created_by;
                                           $crtqr=mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id='$creatby'");
                                           $fetct= mysqli_fetch_object($crtqr);
                                            echo $fetct->fullname;
                                           ?></td>
                                        <td><a href="vw_bulk_file.php?bulk_id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>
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