<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill Followup Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
 <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
$(document).ready(function() { 
  startclock ();
  $('.tbl').DataTable();
})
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
              <h4 class="page-header">CMC Bill Followup Details</h4>
            
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
         
                <!-- /.row -->
                <div class="row">
                  <span style="float:right;">
          <button onClick="window.location.href='bill_details.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
        </span> 
                <!-- Body Starts Here -->    
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                              <!--  <span><button onClick='javascript:location.href="billprint_request.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE REQUEST</button>
                </span>
                 -->
                
              
              </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                        
  
                        
                                 <div class="col-lg-12">
                                  <table class="table table-striped table-hover table-bordered">
                                    <tr>
                                    <thead>  
                    <th>SL.NO</th>
                    <th>DATE</th>
                    <th>LOCATION</th>
                    <th>FILE ARRIVAL</th>
                    <th>FILE CLEAR</th>
                    <th>AGEING</th>
                    <th>Details</th>
                    </thead>
                  </tr>

                    <tbody>
                      
                      <?php
                      $i =1;
                        $sql = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup WHERE bill_approve_id='$_GET[bill_id]' ORDER BY id DESC");
                        while($fetch = mysqli_fetch_object($sql)){ ?>
                          <tr>
                            <td><?php echo $i;?></td>
                            <td><?php echo $fetch->tdate;?></td>
                            <td><?php 
                    $sql_loc = mysqli_query($con,"SELECT cmcflowloc FROM coll_cmcflowloc WHERE id='$fetch->location'");
                    $fetch_loc = mysqli_fetch_object($sql_loc);
                    echo $fetch_loc->cmcflowloc;
                    ?></td>
                            <td><?php echo $fetch->arrival_date;?></td>
                            <td>
                              <?php 
                    $sql_clr = mysqli_query($con,"SELECT clear_date FROM coll_cmc_bill_followup_clear WHERE followup_id='$fetch->id'");
                    //echo "SELECT clear_date FROM coll_bill_followup_clear WHERE followup_id='$fetch->id'";
                    $fetch_clr = mysqli_fetch_object($sql_clr);
                   
                    if(isset($fetch_clr->clear_date)){
                       $clr  = $fetch_clr->clear_date;
                      echo $clr;
                    }
                    $arv =  $fetch->arrival_date;
                    ?>
                            </td>
                            <td>
                              <?php
                               if (isset($clr)) {
                          $datetime1 = date_create($arv); 
                          $datetime2 = date_create($clr); 
                          $interval = date_diff($datetime1, $datetime2); 
                          echo $interval->format('%a days'); 

                            //echo $ageing;
                           }
                              ?>
                            </td>
                            <td>
                              <button name="details" id="details<?php echo $fetch->id;?>" class="btn btn-info btn-xs"><strong>Details</strong></button>
                            </td>
                     
                          </tr>
                          <script>
                            $(document).ready(function(){
                              $('#ss<?php echo $fetch->id;?>').hide();
                              $('#details<?php echo $fetch->id;?>').click(function(){
                                $('#ss<?php echo $fetch->id;?>').slideToggle();
                              })
                            })
                          </script>
                          <tr>
                            <td colspan="13">
                              <table id="ss<?php echo $fetch->id;?>"class="table table-striped" style="border: 3px double cadetblue;">
                          <tr>
                            <th>SL. No</th>
                            <th>FOLLOWUP DATE</th>
                          <th>CLEAR DATE</th>
                          <th>REAMRK</th>
                          <th>ACTION TAKEN</th>
                          </tr>
                          <tr>
                            <?php
                            $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_cmc_bill_followup_clear WHERE followup_id= '$fetch->id' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                              <td><?php echo $fetch_clear_tbl->clear_date;?></td>
                        <td><?php echo $fetch_clear_tbl->remark;?></td>
                        <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                          </tr>
                          <?php $e++; }?>
                        </table>
                            </td>
                          </tr>

                        <?php $i++;}
                      ?>

                    </tbody>
                                  </table>

                                    </div>

                           
    
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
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
