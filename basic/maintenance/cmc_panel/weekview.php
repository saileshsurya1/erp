<?php
   require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
   if(isset($_GET['id']))
   {
     $prj_id = $_GET['id'];
     $from_date = $_GET['fromdt'];
    $start_date = $_GET['fromdt'];
     $to_date = $_GET['todate'];
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>CMC Maintenance : Suryam Group</title>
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
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
             startclock ();
         
            
         });
      </script>
      <script>
         $(document).ready(function() {
           $('#maintain_table').DataTable({
               responsive: true,
               pagingType: "full_numbers",
               
               "bDestroy": true
           });
         });
      </script>

      <style type="text/css">
         table.table-bordered{
         border:1px solid black;
         margin-top:20px;
         }
         table.table-bordered > thead > tr > th{
         border:1px solid black;
         }
         table.table-bordered > tbody > tr > td{
         border:1px solid black;
         }
      </style>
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
               <h4 class="page-header"> Ticket Status</h4>
               <span><button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;float:right; margin-bottom: 20px;">Back to List</button></span>
            </div>
            <!-- /.col-lg-12 -->
         </div>
         <div class="row">
            <div class="col-lg-4">
               <label for="from_date">FROM DATE:</label>
               <?php echo $from_date;?>
            </div>
            <div class="col-lg-4">
               <label for="from_date">To DATE:</label>
               <?php echo $to_date;?>
            </div>
            <div class="col-lg-4">
               <label for="pr_name">Project Name:</label>
               <?php
                  $prj_name= mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`='$prj_id' AND `status`='1'");
                  
                  $fetch_prj_name = mysqli_fetch_object($prj_name);
                  echo $fetch_prj_name->pname;
                  ?>
            </div>
            <div class="row">
               <!-- Body Starts Here -->    
               <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-striped" id="maintain_table" style="width:100%;" border='2'>
                              <thead>
                                 <tr style="background-color:#a2fc8b;">
                                    <th>SlNO</th>
                                    <th>Week No</th>
                                    <th>OB</th>
                                    <th>RCVD</th>
                                    <th>SLVD</th>
                                    <th>PENDING</th>
                                    <th>ACV%</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    $pending = array(); 
                                  // echo "SELECT * FROM `main_complaints` WHERE `costcent` = '$prj_id' AND created_on BETWEEN '$from_date' AND '$to_date'  GROUP BY week"; exit();
                                    $result = mysqli_query($con,"SELECT * FROM `main_complaints` WHERE `costcent` = '$prj_id' AND created_on BETWEEN '$from_date' AND '$to_date'  GROUP BY week");     
                                    $i=1; 
                                       while($fetch=mysqli_fetch_object($result))
                                           {
                                    ?>
                                 <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                       <?php 
                                          $create = date('Y-m-d', strtotime($fetch->created_on));
                                          // echo $create;exit();
                                           echo $weekdate = $fetch->week;
                                          // if(($create >= $from_date) && ($create <= $to_date))
                                          //   { 
                                          //                      $dt = new DateTime($create);
                                          //                      $weekdate = $dt->format('Y-m-d');
                                          
                                          //                     $date = new DateTime($weekdate);
                                          
                                          //                      $week = $date->format("W");
                                          //                     $from_date = $weekdate;
                                          //   }
                                          //   else{
                                          //                   $weekdate = '0000-00-00';
                                          //       }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          //$arr_ob =array();
                                           // echo "SELECT COUNT(*) as `num` from  `main_complaints` WHERE `costcent` = '$fetch->costcent' AND DATE(created_on) < '$start_date'";exit();
                                          $ob_fetch = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints` WHERE `costcent` = '$fetch->costcent' AND DATE(created_on) < '$start_date'");
                                          while($fetch_num = mysqli_fetch_object($ob_fetch))
                                          {
                                          $ob = $fetch_num->num;
                                          $arr_ob[] = $ob;
                                          $total_ob[] = $ob;
                                          }
                                          if ($i=='1') 
                                          {
                                            $ob =  array_sum($arr_ob);
                                          }
                                          else
                                          {
                                            $ob = $pending[$i-1];
                                          }
                                          echo $ob;
                                          
                                          unset($arr_ob);
                                          
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          //$arr_rcv =array();
                                          //$start_date = '2021-01-01';
                                       // SELECT COUNT(*) as `num_rcv` from `main_complaints` WHERE `costcent` = '37' AND `week`='41' AND DATE(created_on) GROUP BY `week` 
                                       // echo "SELECT COUNT(*) as `num_rcv` from `main_complaints` WHERE `costcent` = '$fetch->costcent' AND `week`='$fetch->week' AND DATE(created_on) BETWEEN '$from_date' AND '$weekdate' GROUP BY `week`";exit;
                                          $rcv_fetch = mysqli_query($con,"SELECT COUNT(*) as `num_rcv` from `main_complaints` WHERE `costcent` = '$fetch->costcent' AND `week`='$fetch->week' AND DATE(created_on) GROUP BY `week`");
                                          while($fetch_num = mysqli_fetch_object($rcv_fetch))
                                           {
                                            $rcv = $fetch_num->num_rcv;
                                           
                                           $arr_rcv[] = $rcv;
                                          // print_r($arr_rcv);
                                           $total_rcv[] = $rcv;
                                          }
                                           echo $rcv = array_sum($arr_rcv);
                                           unset($arr_rcv); 
                                          
                                           ?>
                                    </td>
                                    <td>
                                       <?php
// echo "SELECT COUNT(*) as `num_slv` from  `main_complaints` WHERE  `costcent` = '$fetch->costcent' AND `week`='$fetch->week' AND DATE(created_on) AND `complaint_status`='5'"; exit();
                                          //$arr_slv =array();
                                           $slvd = mysqli_query($con,"SELECT COUNT(*) as `num_slv` from  `main_complaints` WHERE  `costcent` = '$fetch->costcent' AND `week`='$fetch->week' AND DATE(created_on) AND `complaint_status`='5'");
                                          
                                          
                                          while($fetch_num = mysqli_fetch_object($slvd))
                                          {
                                            $slv = $fetch_num->num_slv;
                                          
                                           $arr_slv[] = $slv;
                                           $total_slv[] = $slv;
                                          }
                                           echo $slv = array_sum($arr_slv);
                                          unset($arr_slv);
                                          
                                           ?>
                                    </td>
                                    <td>
                                        <?php
                                            $pending[$i] = ($ob+$rcv)-$slv;
                                            echo $pending[$i];
                                        ?>
                                    </td>
                                    <td>
                                       <?php
                                          if($ob == 0 && $rcv == 0)
                                          {
                                            echo 0;
                                          }
                                          else{

                                             $number=  ($slv*100)/($ob+$rcv);
                                             echo number_format((float)$number, 2);  // Outputs -> 105.00
                                          // echo ($slv*100)/($ob+$rcv);
                                          }
                                          ?>
                                    </td>
                                 </tr>
                                 <?php    $i++; }unset($qty_ass); ?>
                              </tbody>
                           </table>
                        </div>
                        <div class="table-responsive">
                           <table class="table table-bordered" >
                              <thead>
                                 <tr>
                                    <th></th>
                                    <th></th>
                                    <th>OB Total:</th>
                                    <th>RCV Total:</th>
                                    <th>SLV Total:</th>
                                    <!--                                            <th>PND Total:</th>
                                       -->                                         
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr style="background-color:#FFF192;">
                                    <td colspan="2">Total:</td>
                                    <td><?php 
                                       if(mysqli_num_rows($result)>0)
                                       {
                                       
                                       if(!empty($total_ob))
                                       {
                                       
                                       echo $ob = ($ob+$rcv)-$slv;
                                       }
                                       else{
                                       echo $ob_total = 0;
                                       }
                                       }
                                       else{
                                       $ob_fetch = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints` WHERE `costcent` = '$prj_id' AND DATE(created_on) < '$start_date'");
                                       $fetch_value = mysqli_fetch_object($ob_fetch);
                                       echo $ob_total=$fetch_value->num;
                                       }
                                       ?></td>
                                    <td><?php
                                       if(!empty($total_rcv))
                                       {
                                       echo $rcv_total = array_sum($total_rcv);
                                       }else{
                                       echo $rcv_total = 0;
                                       }
                                        ?></td>
                                    <td><?php
                                       if(!empty($total_slv))
                                       {
                                       echo $slv_total = array_sum($total_slv);
                                       }
                                       else{
                                       echo $slv_total = 0;
                                       }
                                       
                                       ?></td>
                                    <!--                       <td><?php echo ($ob_total + $rcv_total)-$slv_total;?></td>
                                       -->                                          
                                 </tr>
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
<?php
   }
   ?>