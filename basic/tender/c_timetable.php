<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Closed Time Table</title>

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
   
   
   $('#ctime_tbl').DataTable({
   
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
                        <h4 class="page-header">Closed Time Table</h4>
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
                    <button onClick='javascript:location.href="r_timetable.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Running</button>
                     <button onClick='javascript:location.href="c_timetable.php"' class="btn btn-default btn-md" style="font-weight: bold;">Closed</button>
                     <button onClick='javascript:location.href="timetable.php"' class="btn btn-warning btn-xs" style="float:right;font-weight: bold;">Back</button>
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='ctime_tbl' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;">   
                        <th>#</th>
                        <th>Tender Number</th> 
                        <th>Segment Type</th>
                        <th>Estimated Cost (INR)</th>
                        <th>Department</th>
                        <th>Publish Date</th>
                        <th>Pre Bid Meeting Date</th>
                        <th>Online Submission Date</th> 
                        <th>Offline Submission Date</th> 
                        <th>Revised Online Date</th> 
                        <th>Revised Offline Date</th> 
                        <th>Testing Eng.</th>
                        <th>Costing Eng.</th>
                        <th>Bid Eng.</th>
                         <th>Details</th>
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     


       $result = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1'  ORDER BY `id` DESC"); 

    
    $i=1;
    while($fetch=mysqli_fetch_object($result))
    {
                     
       $cdate= date('Y-m-d');               
                     
    ?>                 


                                                                   <?php

                                         $slect= mysqli_query($con, "SELECT y.`unq_code`,`onlstdtc`,`offlstdtc` FROM `tend_techbid_crgdmdate` y WHERE y.`unq_code`='$fetch->unique_code' ORDER BY y.`onlstdtc` DESC,y.`offlstdtc` DESC"); 
                                     
                                         $ftchrv= mysqli_fetch_object( $slect);
                                            $cntrowsc = mysqli_num_rows($slect);
                             
                                           ?>
                                           <?php 
                                                if($cntrowsc > 0) {
                                           if($fetch->onsubdt !='0000-00-00 00:00:00' && $fetch->offsubdt == '0000-00-00 00:00:00' && $ftchrv->onlstdtc !='0000-00-00' && $ftchrv->offlstdtc =='0000-00-00'){
                                               //echo "hi7";
                                                  if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt  || $cdate < $ftchrv->onlstdtc || $cdate < $ftchrv->offlstdtc){
                                                   continue;
                                              }
                                           
                                           } 

                                            else if($fetch->onsubdt =='0000-00-00 00:00:00' && $fetch->offsubdt !='0000-00-00 00:00:00' && $ftchrv->onlstdtc =='0000-00-00' && $ftchrv->offlstdtc !='0000-00-00') {
                                              //echo "hi8";
                                              if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt || $cdate < $ftchrv->onlstdtc || $cdate < $ftchrv->offlstdtc){

                                          continue;   
                                        }
                                           } 

                                         else if($fetch->onsubdt !='0000-00-00 00:00:00' && $fetch->offsubdt !='0000-00-00 00:00:00' && $ftchrv->onlstdtc !='0000-00-00' && $ftchrv->offlstdtc != '0000-00-00'){
                                             //echo "hi9";
                                            if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt  || $cdate < $ftchrv->onlstdtc || $cdate < $ftchrv->offlstdtc){
                                             continue;
                                            }

                                          }
                                      } else{
                                        if($fetch->onsubdt !='0000-00-00 00:00:00' && $fetch->offsubdt == '0000-00-00 00:00:00'){
                                            //echo "hi10";
                                                  if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt){
                                                   continue;
                                              }
                                           
                                           } 

                                            else if($fetch->onsubdt =='0000-00-00 00:00:00' && $fetch->offsubdt !='0000-00-00 00:00:00') {
                                            // echo "hi11";
                                              if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt)  {

                                          continue;   
                                        }
                                           } 

                                         else if($fetch->onsubdt !='0000-00-00 00:00:00' && $fetch->offsubdt !='0000-00-00 00:00:00'){
                                         //echo "hi12";
                                            if($cdate < $fetch->onsubdt || $cdate < $fetch->offsubdt){
                                            continue;
                                           }

                                          } 
                                        }
                                      
                                            ?>

                                         <tr style="background-color:#f5f0f4;"> 

                                        <td><?php echo $i; ?></td>   
                                          <td><?php echo $fetch->tndrnum; ?></td>
                                          <td><?php echo $fetch->segment; ?></td>
                                          <td>&#8377; <?php echo $fetch->inrecost; ?></td>
                                          <td><?php 
                                            $dept=$fetch->dprtmnt;
                                          $sldeptqr= mysqli_query($con, "SELECT * FROM tend_department WHERE id=$dept");
                                          $fthdept = mysqli_fetch_object($sldeptqr);
                                          echo $fthdept->department;

                                            ?></td>
                                          <td><?php echo $fetch->pubdt; ?></td>
                                          <td><?php echo $fetch->bidmeetdt; ?></td>
                                          <td><?php 
                                          if($fetch->onsubdt != 0000-00-00){
                                            echo $fetch->onsubdt;
                                          } 
                                          else{
                                            echo "NA";
                                          }

                                           ?></td>
                                          <td><?php 
                                          if($fetch->offsubdt != 0000-00-00){
                                            echo $fetch->offsubdt;
                                          } else{
                                            echo "NA";
                                          }

                                           ?></td>
                                          <td>
                                            <?php  
                                               $onlqr= mysqli_query($con, "select * FROM tend_techbid_crgdmdate where unq_code='$fetch->unique_code' order by onlstdtc DESC LIMIT 1");
                                               $ftholdt = mysqli_fetch_object($onlqr);
                                               if(isset($ftholdt->onlstdtc) && $ftholdt->onlstdtc != 0000-00-00){
                                                echo $ftholdt->onlstdtc;
                                               }
                                               else{
                                                echo "NA";
                                               }
                                               

                                                     ?>
                                          </td>
                                          <td>
                                       <?php  
                                               $offlqr= mysqli_query($con, "select * FROM tend_techbid_crgdmdate where unq_code='$fetch->unique_code' order by offlstdtc DESC LIMIT 1");
                                               $ftholfdt = mysqli_fetch_object($offlqr);
                                               if(isset($ftholfdt->offlstdtc) && $ftholfdt->offlstdtc != 0000-00-00)
                                               {
                                                echo $ftholfdt->offlstdtc;
                                              } 
                                              else {
                                                echo "NA";
                                              }
                                               
                                                ?>
                                              
                                          </td>
                                         <?php  
                               $slecttndap= mysqli_query($con,"SELECT x.`tend_num`,`bid_by_id`,`cost_by_id`,`test_by_id` FROM `tend_approve_tenders` x  WHERE `tend_num`= '$fetch->tndrnum'");

                               $fetchtndapr= mysqli_fetch_object($slecttndap);
                                $cntrwr = mysqli_num_rows($slecttndap);

                                          ?>
                                         <td><?php 
                                                if($cntrwr == 0){
                                          echo "NA";
                                         } 
                                         else{
                                          echo getEmployeeName($con, $fetchtndapr->test_by_id);
                                        }
                                                  ?></td>
                                          <td><?php 
                                                if($cntrwr == 0){
                                          echo "NA";
                                         } 
                                         else{
                                          echo getEmployeeName($con, $fetchtndapr->cost_by_id);
                                        }
                                                  ?></td>
                                          <td><?php 
                                         if($cntrwr == 0){
                                          echo "NA";
                                         } 
                                         else{
                                          echo getEmployeeName($con, $fetchtndapr->bid_by_id);
                                        }
                                                  ?></td>
                                          <td><a href="vwsearching.php?id=<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><b>View Searching</b></a></td>
                                         
                                        </tr> 





                                     
<?php  $i++;} ?>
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
      <?php 
    function getEmployeeName($con,$eid)
    {
      if($eid!='')
      {
            $runningqr= mysqli_query($con, "select * FROM mstr_emp where id='$eid'");
            
            $cntr = mysqli_num_rows($runningqr);
            if($cntr>0)
            {
              $fthrunning = mysqli_fetch_object($runningqr);
              return $fthrunning->fullname;
            }
            else
            {
              return 'NA';
            }
        }
        else{
          return 'NA';
        }
            

    } 
    ?> 
    
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
 </body>      
  </html>
      
        