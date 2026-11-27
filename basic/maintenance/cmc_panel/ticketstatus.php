<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0);?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> CMC Ticket Status : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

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
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>


       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

<script>
    $(document).ready(function() { 
        startclock ();

       
    });
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#f_date,#t_date').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>


 <script>
  function getvalue()
 {
  var from_date = document.getElementById('f_date').value;
  
  var to_date = document.getElementById('t_date').value;

  if(to_date != '' && from_date != '')
      {
         $.ajax({
                  url:"search_ticket.php",
                  data:{s_id:from_date,p_id:to_date},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
               
                 //alert(sd);
                  $("#vn2").html(sd);
                  
                 
      
       }

                });
       }
                
       

}

</script>
  <style>
    .table-responsive {
      overflow-y: auto;
      height: 500px;
    }
    .table-responsive thead th {
      position: sticky;
      top: 0;
    }
    table {
      border-collapse: collapse;        
      width: 100%;
    }
    
    th {
      background: #ABDD93;
       padding: 10px 40px;
       z-index: 10;
    }
  </style>
<!-- <script>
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
</script> -->
<script>
  $(document).ready(function () {
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
      buttons: [
        {
          extend: 'copy',
          text: 'Copy',
          action: function (e, dt, node, config) {
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, node, config);
            allActivity('Copy Data');
          }
        },
        {
          extend: 'csv',
          text: 'CSV',
          action: function (e, dt, node, config) {
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, node, config);
            allActivity('CSV Data');
          }
        },
        {
          extend: 'excel',
          text: 'Excel',
          action: function (e, dt, node, config) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, node, config);
            allActivity('Excel Data');
          }
        },
        {
          extend: 'pdfHtml5',
          text: 'PDF',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          action: function (e, dt, node, config) {
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, node, config);
            allActivity('PDF Data');
          }
        },
        {
          extend: 'print',
          text: 'Print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function (e, dt, node, config) {
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, node, config);
            allActivity('Print Data');
          }
        }
      ]
    });
  });
</script>

<script type="text/javascript">
  var module = "Maintenance";
  var sub_module = "Ticket Status";
  var sts_dtls = "Download Excel/PDF";
  var module_dtls = "maintenance/cmc_panel/ticketstatus.php";
  var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

  // AJAX Function to Log Activity
  function allActivity(action) {
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php",
      method: "POST",
      data: {
        module: module,
        sub_module: sub_module,
        sts_dtls: action,
        module_dtls: module_dtls,
        ip_address: ip_address,
        sessionid: sessionid
      },
      success: function(response) {
        console.log("Activity Logged:", action, response);
      },
      error: function(xhr, status, error) {
        console.error("Error in All Activity AJAX:", error);
      }
    });
  }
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
                        <h4 class="page-header">Ticket Status</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                
                <!-- Body Starts Here --> 
                            <!-- <span style="float:right;"> --> 
                                               <form name='search' method='POST'>  
                                <div class="row"> 
                                    <div class="col-lg-3">  
                                        <div class="form-group"> 
                                            
                                           <label for="f_date">From:</label>

                  <input type="text" name="f_date" id="f_date" class="form-control"  autocomplete="off"  value="<?php $to_day = date('Y-m-d'); echo date('Y-m-01', strtotime($to_day));?>"  >
                                        </div>
                                     </div>
                                      <div class="col-lg-3">  
                                        <div class="form-group"> 
                                            
                                           <label for="t_date">To:</label>
                    <input type="text" name="t_date" id="t_date" class="form-control"  onblur="getvalue()" value="<?php echo date('Y-m-d');?>"  >
                                        </div>
                                     </div>
                                           <!-- <div class="col-lg-3">  
                                                <div class="form-group"> 
                                                    <input type='submit' name="submitdt" id="submitdt" value='Search' class="btn btn-success btn-xs">
                                                </div>
                                            </div> -->

                                            <!--  -->
                                            

                                          </form>
                                </div>
                                                       
                           <!--  </span> -->
                    
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
                                
                                    
                                <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='spname' placeholder='Search Project Name' autocomplete='off' style="width:105px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs" >
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="ticketstatus.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
                           
                           
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" id="vn2">
                             <table border="1px solid" class="table table-striped w-100" id="dlrtbl">
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                              <th>Slno</th>
                                              <th>Project Name</th>
                                              <th>Opening Balance</th>
                                              <th>Recived</th>
                                              <th>Solved</th>
                                              <th>Pending</th>
                                              <th>Acv%</th>
                                              <th>Week view</th>
                                              <th>Details</th>
                
                                            </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from  `prj_project` WHERE `status`= '1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 15;                                 // How many items to show per page
    
    
    if(isset($_GET['page'])) { 
        $page = $_GET['page'];
    } else {
        $page = 0;
    }
    
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
    
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
        // Previous button
        if ($page > 1) 
         {
            $pagination.= "<a href=\"?page=1\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
         }
        else
         {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

         }
        
        
        if ($page > $last_number)
             {
                  for($i = $last_number; $i <= $last_number+2; $i++)
             
                {
                  $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\"testj\" id=\"testj\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
               if(isset($_GET['spname'])) // For Search
                    {
                $spname = mysqli_real_escape_string($con,$_GET['spname']); // Prevent SQL-Injection
                $result = mysqli_query($con,"SELECT id,pname FROM `prj_project` WHERE 
                    `status`= '1'  AND `pname` LIKE '%$spname%' ORDER BY `id` "); 
                    }
         else{
                $result = mysqli_query($con,"SELECT id,pname FROM `prj_project` WHERE `status`= '1'   ORDER BY id limit $start,$limit"); 
         }
          $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     $to_day = date('Y-m-d');
   $start_date = date('Y-m-01', strtotime($to_day));
$i=$start; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                              
                                               <tr>
<td ><?php echo$i; ?></td>
<td><?php echo $fetch->pname;?></td>
<td>
  <?php
  // echo "";exit;
  $ob = mysqli_query($con,"SELECT COUNT(id) as `num` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on)<'$start_date'");

 
  $fetch_num = mysqli_fetch_object($ob);
  echo $ob = $fetch_num->num;
  ?>
</td>
<td>
  <?php
// echo"SELECT COUNT(*) as `num_rcv` from  `main_complaints` WHERE `costcent`= '$fetch->id'  AND DATE(created_on) BETWEEN '$start_date' AND '$to_day' GROUP BY `week`";exit();
 //$start_date = '2021-01-01';
  $rcv = mysqli_query($con,"SELECT COUNT(id) as `num_rcv` from  `main_complaints` WHERE `costcent`= '$fetch->id'  AND DATE(created_on) BETWEEN '$start_date' AND '$to_day'");

 
  $fetch_num = mysqli_fetch_object($rcv);
  echo $rcv = $fetch_num->num_rcv;
  ?>
</td>
<td>
  <?php

 
  $slvd = mysqli_query($con,"SELECT COUNT(id) as `num_slv` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on) BETWEEN '$start_date' AND '$to_day' AND `complaint_status`='5'");

 
  $fetch_num = mysqli_fetch_object($slvd);
  echo $slv = $fetch_num->num_slv;
  ?>
</td>
<td>
  <?php

  echo ($ob+$rcv)-$slv;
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
echo number_format((float)$number, 2);
  // echo ($slv*100)/($ob+$rcv);
}
  ?>
</td>
<td><a href="weekview.php?id=<?php echo $fetch->id;?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a></td>
 <td ><a href="ticketview.php?id=<?php echo $fetch->id;?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
</tr>
<?php $i++;unset($arr_comp); unset($arr); } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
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
            
              </form>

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
