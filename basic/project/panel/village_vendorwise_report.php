<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Village Assign Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <script src="jquery.table2excel.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
        </style>

        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<script>
  $(document).ready(function() {
    $('#proid,#table2excel').DataTable({
        responsive: true,
    });
  })
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <div class="col-lg-6">
                <h4 class="page-header">Village  Assign Report</h4>
              </div>
              <div class="col-lg-6">
                <!-- Doubt -->
                <form method="post" class="form-inline" action="vndr_stck_ftch.php" style="margin-top: 40px;float: right;">
                </form>
              </div>
            </div>
                    <!-- /.col-lg-12 -->
                </div>

                <?php
                  $ord_id = $_GET['ord_id'];
                  $pid = $_GET['pid'];
                  $spid = $_GET['spid'];
                  $did = $_GET['did'];
                  $bid = $_GET['bid'];
                  $gid = $_GET['gid'];
                  $vid = $_GET['vid'];
                  $habi = $_GET['habi'];
                  $qty = $_GET['qty'];
                  $bm = $_GET['bm'];
                  $assiqty = $_GET['assiqty'];
                  
                  $history = -1;
                ?>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
              
                <span style="float:right;">
          <span style="float:right;">
       <button onClick="window.location='village_assign_report.php?pid=<?php echo $pid;?>&spid=<?php echo $spid;?>&bm=<?php echo $bm;?>'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
      </span>
        </span> 

        <fieldset>
          
          <div style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                        <label for="jon">DIST: </label>
                          <?php     
                          $did = $_GET['did'];
                          $dq = mysqli_query($con,"SELECT * FROM prj_district WHERE id='$did'");
                          $do = mysqli_fetch_object($dq);
                          echo $do->distname;
                      ?> 
                    </div>
                </div>
                <div class="col-lg-3">  
                    <div class="form-group">
                        <label for="valu">GP:</label>
                           <?php     
                          $gid = $_GET['gid'];
                          $gq = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id='$gid'");
                          $go = mysqli_fetch_object($gq);
                          echo $go->gpname;
                      ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="dte">HABITAT: </label>
                      <?php     
                          $habi = $_GET['habi'];
                          echo $habi;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">BLOCK: </label>
                      <?php     
                          $bid = $_GET['bid'];
                          $bq = mysqli_query($con,"SELECT * FROM prj_block WHERE id='$bid'");
                          $bo = mysqli_fetch_object($bq);
                          echo $bo->blockname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">VILLAGE: </label>
                      <?php     
                          $vid = $_GET['vid'];
                          $vq = mysqli_query($con,"SELECT * FROM prj_village WHERE id='$vid'");
                          $vo = mysqli_fetch_object($vq);
                          echo $vo->villagename;
                      ?>
                     
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">BM: </label>
                       <?php     
                           $sql = mysqli_query($con,"select sub_bms from prj_sub_bms where id='$bm'");
                            $bms = mysqli_fetch_object($sql);
                          echo $bms->sub_bms;


                       ?>
                      
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">QTY:</label>

                      <?php     
                          echo $qty; 
                       ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">ASSIGNED:</label>
                      <?php     
 
                          echo $assiqty;
                       ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">PENDING: </label>
                     <?php     
                        $pend = $qty - $assiqty;
                          echo $pend;
                       ?>
                  </div>
                </div>
                
            </div>
        </fieldset>
 <table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color:#ed7b88;">
                <tr>
                  <th>SL. NO.</th>
                  <th>VENDOR</th>
                  <th>JOB NO.</th>
                  <th>QTY</th>
                  <th>ASSIGNED</th>
                   <th>STATUS</th>
                </tr>
              </thead>
              <tbody>

  <?php 
  //  $id = $_GET['id'];
    $pid = $_GET['pid'];
    $spid = $_GET['spid'];
    

    $ftqry = mysqli_query($con, "SELECT c.vendor_name, x.*,a.qty as assignqty FROM prj_vendor_assign x, prj_order y, prj_vndr_bms_assign a, prj_vendor c WHERE y.project_name='$pid' AND x.spj_id='$spid' AND x.project_id=y.id AND x.vendor_id=c.id AND x.unique_id=a.unique_id AND a.habitat='$habi' AND a.bms= '$bm'");
  
  
    $i=1;
     
    while ($ftobj = mysqli_fetch_object($ftqry)) {
  ?>                      
        
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $ftobj->vendor_name;?></td>
            <td><?php echo $ftobj->vendor_jo;?></td>
            <td><?php echo $qty;?></td>
            <td><?php echo $ftobj->assignqty;?></td>
            <td>
            <?php  $status = $ftobj->status;?>
              <?php  if($status=='0'){?> 
              <span style="font-size:11px; color:red;">CANCEL</span>
              <?php }?>    
              <?php  
              if($status=='2'){

                echo '<span style="font-size:11px; color:red;">CLOSE</span>';
              }        
    
          
           if($status=='1'){

              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pid' AND sub_prj_id = '$spid' AND sub_work = '$bm' AND vendor_name = '$ftobj->vendor_id' AND `habitat`= '$habi' and did='$did' and bid='$bid' and gid='$gid'and vid='$vid' and work_percent=100"); 

               $get_data = mysqli_num_rows($workqry); 

              if($get_data>0){

                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';
              }else{

                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';
              }

            }
          ?>
            </td>

          </tr>   
          <?php 
           
          $i++; } ?>
        </tbody>

                      
                  
      </table>
             
        <div class="col-lg-12" style="padding: 20px;" id="mat_dtls">
          
        </div>
      
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>