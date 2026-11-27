<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Ticket Status : Suryam Group</title>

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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
  $(document).ready(function () {
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });

</script>
      <style type="text/css">
         .dataTables_scrollHeadInner {
             width: 100% !important;
             
         }
         .dataTables_scrollBody {
            position: relative;
             /* overflow: auto; */
           /*  width: 100%;
             max-height: 300px;
             height: 300px;*/
             overflow-y: overlay !important;
        }
      </style>
<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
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
                        <h4 class="page-header">Ticket Ageing</h4>
                        
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

              
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                 <div class="panel-heading" style="height:40px;">
                             <span><button type="button"onClick='javascript:location.href="ticket_ageing.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Pending</button>
                                  <button type="button" onClick='javascript:location.href="ticket_ageing_comp.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button>
                           
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="dlrtbl" style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                          <th>SLNO:</th>
                                          <th>Technician</th>
                                          <th>0-2 Weeks</th>
                                          <th>2-4 Weeks</th>
                                          <th>4-6 Weeks</th>
                                          <th>6-8 Weeks</th>
                                          <th>>8Weeks</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                 $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status != '5' GROUP BY x.cmplnt_assignedto ORDER BY x.id");
                 //echo "SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status != '5' GROUP BY x.cmplnt_assignedto ORDER BY x.id";
               
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>

       <?php

       $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'");
       //echo "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'";
       
     
      $fetch_name = mysqli_fetch_object($emp);
      echo "<b>".$fetch_name->fullname."</b>";
?>

     </td>
     <?php
      $today = date("Y-m-d");
      $lastWeek2 = date("Y-m-d", strtotime("-14 days"));

     // $today = "2021/02/01";
     //  $lastWeek2= new DateTime($today);
     //   $lastWeek2->modify('-14day');
        // $lastWeek2 = $lastWeek2->format('Y-m-d');
      ?>
     <td><a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek2;?>&todate=<?php echo $today;?>" style="color: black;" >
     <?php
    
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek2' AND '$today'");
        //echo "SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek2' AND '$today'";



                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
?>
</a></td>
<?php
 $next_last2= new DateTime($lastWeek2);
  
  $next_last2 ->modify('-1day');
    $next_last2 = $next_last2->format('Y-m-d');
    $lastWeek4= new DateTime($lastWeek2);
       $lastWeek4->modify('-14day');
       $lastWeek4 = $lastWeek4->format('Y-m-d');
       ?>
     <td><a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek4;?>&todate=<?php echo $next_last2;?>" style="color: black;">
      <?php
    
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek4' AND '$next_last2'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
       
       ?>
     </a></td>
     <?php
      $next_last4= new DateTime($lastWeek4);
  
  $next_last4 ->modify('-1day');
    $next_last4 = $next_last4->format('Y-m-d');
     $lastWeek6= new DateTime($lastWeek4);
       $lastWeek6->modify('-14day');
       $lastWeek6 = $lastWeek6->format('Y-m-d');
     ?>
     <td><a href="ticketstatus_pending.php?id=<?$fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek6;?>&todate=<?php echo $next_last4;?>" style="color: black;">
      <?php
      
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek6' AND '$next_last4'");
        // echo "SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek6' AND '$lastWeek4'";


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
       
       ?>
     </a></td>
     <?php
        $next_last6= new DateTime($lastWeek6);
  
  $next_last6 ->modify('-1day');
    $next_last6 = $next_last6->format('Y-m-d');
      $lastWeek8= new DateTime($lastWeek6);
       $lastWeek8->modify('-14day');
       $lastWeek8 = $lastWeek8->format('Y-m-d');
     ?>
     <td><a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek8;?>&todate=<?php echo $next_last6;?>" style="color: black;">
      <?php
     
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$lastWeek8' AND '$next_last6'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
       
       ?>
     </a></td>
     <td><a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek8;?>&todate=<?php echo "";?>" style="color: black;" >
      <?php
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND y.complaint_status != '5'AND DATE(y.created_on) < '$lastWeek8'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 ?>
     </a></td>
     
     

</tr>
                    <?php $i++; }unset($qty_ass);  ?>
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
