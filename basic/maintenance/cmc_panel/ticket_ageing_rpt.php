<?php require_once ('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CMC Ticket Age Status : Suryam Group</title>

    <!-- jQuery -->                           <script src="../../js/jquery.min.js"></script>
    <!-- Timeline CSS -->                     <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom Fonts -->                    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- MetisMenu CSS -->                  <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Morris Charts CSS -->             <link href="../../css/morris.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->           <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Core JavaScript -->  <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />

    <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
       <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
             <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
       <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- // -->

    <!-- Custom CSS -->  <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->       <script src="../../js/clock.js" type="text/javascript"></script><!--//Clock-->

    <script>
        $(document).ready(function() { 
          startclock ();
        });
    </script>
    <!-- <script>
      $(document).ready(function() {
        $('#maintain_table').DataTable({
          responsive: true,
          pagingType: "full_numbers",
          "bDestroy": true
        });
      });
    </script> -->
  <!-- <script>

      $(document).ready(function(){
        $('#myreq').DataTable({"pagingType": "simple_numbers"}); //Pagination numbers
      });
      $(document).ready(function() {
        $('#tecname').select2();
      });
      $(document).ready(function() {
        $('#maintain_table').DataTable({
          responsive: true,
          pagingType: "full_numbers",
          dom: 'lBfrtip',
          scrollY: 380,
          scrollX: true,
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
          }]
        }); 
      });
 </script> -->
 
<script>
  $(document).ready(function() {
    // Simple DataTable
    $('#myreq').DataTable({
      "pagingType": "simple_numbers"
    });

    // Select2 initialization
    $('#tecname').select2();

    // Main DataTable with export buttons
    $('#maintain_table').DataTable({
      responsive: true,
      pagingType: "full_numbers",
      dom: 'lBfrtip',
      scrollY: 380,
      scrollX: true,
      buttons: [
        {
          extend: 'copy',
          action: function(e, dt, button, config) {
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
            allActivity('Copy Data');
          }
        },
        {
          extend: 'csv',
          action: function(e, dt, button, config) {
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
            allActivity('CSV Data');
          }
        },
        {
          extend: 'excel',
          action: function(e, dt, button, config) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
            allActivity('Excel Data');
          }
        },
        {
          extend: 'pdfHtml5',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          action: function(e, dt, button, config) {
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
            allActivity('PDF Data');
          }
        },
        {
          extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function(e, dt, button, config) {
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
            allActivity('Print Data');
          }
        }
      ]
    });
  });
</script>

<script type="text/javascript">
  var module = "Maintenance";
  var sub_module = "Ticket Ageing Report Pending";
  var sts_dtls = "Download Excel/PDF";
  var module_dtls = "maintenance/cmc_panel/ticket_ageing_rpt.php";
  var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

  //  AJAX Function to Log Activity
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
        console.log("✅ Activity Logged:", action);
      },
      error: function(xhr, status, error) {
        console.error("❌ Error in All Activity AJAX:", error);
      }
    });
  }
</script>



    <script>
      function gettype(){
        var attributeValue=  document.getElementById("livetab").getAttribute("href");
        if(attributeValue == "#tab-primary-1"){
          $("#type").val(attributeValue);
          $("#type2").val(attributeValue);
        }            
      }
      function gettype2(){
        var attributeValue=  document.getElementById("closetab").getAttribute("href");
        if(attributeValue == "#tab-primary-99"){
          $("#type").val(attributeValue);
          $("#type2").val(attributeValue);
        }
      }
    </script>

    <!-- <style>
      form body{
          color: #2d04fd;
      }
      .bootstrap-datetimepicker-widget table td.active, .bootstrap-datetimepicker-widget table td.active:hover {
          background-color: #ea224a;
          color: white;
      }
      .bootstrap-datetimepicker-widget table td.day {
          height: 20px;
          line-height: 20px;
          width: 20px;
          background: linear-gradient(to bottom, rgb(125 239 218) 0%, white 100%);
      }
      th {
          white-space: nowrap;
      }
      button.dt-button, div.dt-button, a.dt-button, input.dt-button {
          position: relative;
          display: inline-block;
          box-sizing: border-box;
          margin-right: 0.167em;
          margin-bottom: 0.333em;
          padding: 0.5em 1em;
          border: 2px solid rgb(67 183 161 / 95%);
          border-radius: 2px;
          cursor: pointer;
          font-size: .99em;
          font-weight: bold;
          line-height: 1.6em;
          color: white ; /* #1d28b3 && black*/
          white-space: nowrap;
          overflow: hidden;
          background: linear-gradient(to bottom, rgb(12 51 3) 0%, #40f707 150%); /*Orange: #e57e4d*/
          filter: progid:DXImageTransform.Microsoft.gradient(GradientType=0,StartColorStr="rgba(230, 230, 230, 0.1)", EndColorStr="rgba(0, 0, 0, 0.1)");
          text-overflow: ellipsis;
      }
      .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
          color: #efd195d4 !important;
          border: 2px solid #14992b;
          background-color: lightseagreen;
          padding: 5px;
          /* background-color: #efd195d4; */
      }
      h4{
          background: linear-gradient(to right, GREEN 0%, #CF1512 30%);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
      }
      .btn-success {
          color: white;
          background-color: green; 
          /* padding:3px;
          border: 1.5px solid #61e96f; */
      }
      .btn-danger {
          color: #fff;
          background-color: #aa2723;
          border: 1.5px solid #61e96f;
          padding: 3px;
      }
      .btn-info.active, .btn-info.focus, .btn-info:active, .btn-info:focus, .btn-info:hover, .open>.dropdown-toggle.btn-info {
          color: #fff;
          background-color: #d50404;
          border-color: #269abc;
      }
    </style> -->

  
  </head>
  <body>
    <div id="wrapper">
     <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">   
         <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php');   // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark alert-basic p-3" style="font-weight: 700;"><i class='fas fa-angle-double-right' style='font-size:25px'><strong>TICKET AGING :-</strong></i></h4>
          </div>              <!-- /.col-lg-12 -->
        </div>               <!-- /.row -->
       <!--<<<>><<<-- Filter ->>><<>>>-->
        <div class="row" style="float:top-center">
          <form name='search' method='get'>
           <!--<<<>>< Technician Name><<>>>-->
            <div class="col-lg-3">      
              <label for="tecname"><b>Technician Name :</b></label>
              <select name="tecname" id="tecname" class="form-control ">
                  <option value="">--- Select Technician ---</option>
                  <?php
                      $qry1 = "SELECT * FROM `mstr_emp` GROUP BY id"; 
                      $srch_tecname=mysqli_query($con,$qry1);
                      while ($tecname = mysqli_fetch_object($srch_tecname)) { 
                          $selected = ( $tecname->tecname==$_GET['tecname'] ? ' selected' : '' );
                          echo '<option value="'.$tecname->id.'"'.$selected.'>'.$tecname->fullname.'</option>';
                      }
                  ?>
              </select>
            </div>
           <!--<<<>><Search><<>>>-->
            <div class="col-lg-1"> 
              <button type="submit" id="srcbtn" class="btn btn-success btn-sm" name="search" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:13px;">Search <i class="fa fa-search"></i></button>
            </div>
            <div class="col-lg-1">
              <a href="ticket_ageing_rpt.php" type="button" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 5px;"><span class = "glyphicon glyphicon-refresh"><span></a>
            </div>
          </form>
        </div> <br>   <!--/ Filter ROW end -->

       <!-- Body Starts Here -->
        <div class="row">   
          <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height:40px;">

               <!--<>>>>>>________Condition________ --> 
                <?php 
                  if(isset($_GET['search'])){ 
                    $tecname = $_GET['tecname'];
                ?>     
                <?php } ?>
                <?php
                  if(isset($_GET['tecname']) && $_GET['tecname'] !=""){
                    $tecname=$_GET['tecname'];
                    $tecnameS = "x.cmplnt_assignedto  = '$tecname'"; 
                  }else{$tecnameS = '1=1';}
                  
                  $sql= "SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND $tecnameS AND x.status ='1' AND y.complaint_status != '5' GROUP BY x.cmplnt_assignedto ORDER BY x.id";
                  $result= mysqli_query($con, $sql);
                ?>
                
               <!-- EXPORT TABLE DYNAMICALLY --> 
                <!-- <a href="ticket_age_status_downld_pdf.php?sql=<?=$sql?>"><button class="btn btn-danger btn-m pull-right" style="font-weight: bold;">PDF_<i class="fa fa-file-pdf-o"></i></button></a>              -->
                <!-- <a href="ticket_age_status_downld_excel.php?sql=<?=$sql?>"><button class="btn btn-success btn-m pull-right" style="font-weight: bold;">Excel_<i class="fa fa-file-excel-o"></i></button></a>  -->
               
               <!-- Page Switching-In -->
                <span><button type="button"onClick='javascript:location.href="ticket_ageing_rpt.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Pending</button>
                <button type="button" onClick='javascript:location.href="ticket_ageing_comp.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button>
              
              </div>                            <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="maintain_table" style="width:100%;">
                    <thead> 
                      <tr style="background-color:#a2fc8b;"> 
                        <th>SLNO:</th>
                        <th>Technician</th>
                        <th>0-2 Weeks</th>
                        <th>2-4 Weeks</th>
                        <th>4-6 Weeks</th>
                        <th>6-8 Weeks</th>
                        <th>8Weeks</th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php   
                       // $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status != '5' GROUP BY x.cmplnt_assignedto ORDER BY x.id");
                      //echo "SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' AND y.complaint_status != '5' GROUP BY x.cmplnt_assignedto ORDER BY x.id";
                      $i=1; 
                      while($fetch=mysqli_fetch_object($result)){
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

                          <td>
                            <a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek2;?>&todate=<?php echo $today;?>" style="color: black;" >
                              <?php
                              $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek2' AND '$today'");
                              //echo "SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek2' AND '$today'";

                              $fetch_data = mysqli_fetch_object($data);
                              echo $rcv = $fetch_data->num;
                              ?>
                            </a>
                          </td>

                            <?php
                              $next_last2= new DateTime($lastWeek2);
                              $next_last2 ->modify('-1day');
                              $next_last2 = $next_last2->format('Y-m-d');
                              $lastWeek4= new DateTime($lastWeek2);
                              $lastWeek4->modify('-14day');
                              $lastWeek4 = $lastWeek4->format('Y-m-d');
                            ?>

                          <td>
                            <a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek4;?>&todate=<?php echo $next_last2;?>"style="color:black;">
                              <?php
                                $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek4' AND '$next_last2'");
                                
                                $fetch_data = mysqli_fetch_object($data);
                                echo $rcv = $fetch_data->num;
                              ?>
                            </a>
                          </td>

                            <?php
                              $next_last4= new DateTime($lastWeek4);
                              $next_last4 ->modify('-1day');
                              $next_last4 = $next_last4->format('Y-m-d');
                              $lastWeek6= new DateTime($lastWeek4);
                              $lastWeek6->modify('-14day');
                              $lastWeek6 = $lastWeek6->format('Y-m-d');
                            ?>

                          <td>
                            <a href="ticketstatus_pending.php?id=<?$fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek6;?>&todate=<?php echo $next_last4;?>" style="color: black;">
                              <?php
                                $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek6' AND '$next_last4'");
                                // echo "SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND y.complaint_status != '5'AND DATE(y.created_on) BETWEEN '$lastWeek6' AND '$lastWeek4'";
                                
                                $fetch_data = mysqli_fetch_object($data);
                                echo $rcv = $fetch_data->num;
                              ?>
                            </a>
                          </td>

                            <?php
                              $next_last6= new DateTime($lastWeek6);
                              $next_last6 ->modify('-1day');
                              $next_last6 = $next_last6->format('Y-m-d');
                              $lastWeek8= new DateTime($lastWeek6);
                              $lastWeek8->modify('-14day');
                              $lastWeek8 = $lastWeek8->format('Y-m-d');
                            ?>

                          <td>
                            <a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek8;?>&todate=<?php echo $next_last6;?>"style="color:black;">
                              <?php
                                $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$lastWeek8' AND '$next_last6'");
                                
                                $fetch_data = mysqli_fetch_object($data);
                                echo $rcv = $fetch_data->num;
                              ?>
                            </a>
                          </td>
                          <td>
                            <a href="ticketstatus_pending.php?id=<?php echo $fetch->cmplnt_assignedto;?>&fromdt=<?php echo $lastWeek8;?>&todate=<?php echo "";?>" style="color: black;" >
                              <?php
                                $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND y.complaint_status != '5'AND DATE(y.created_on) < '$lastWeek8'");
                                
                                $fetch_data = mysqli_fetch_object($data);
                                echo $rcv = $fetch_data->num;
                              ?>
                            </a>
                          </td>
                        </tr>
                      <?php $i++; }unset($qty_ass);  ?>
                    </tbody>
                  </table>
                </div>         <!-- //.table-responsive -->
              </div>          <!-- //.panel-body -->
            </div>           <!-- //.panel -->
          </div>            <!-- //.Body Ends Here -->      
        </div>             <!-- //.row -->
      </div>              <!-- //.page-wrapper -->
      <?php require_once('../../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->        <script src="../../js/startmin.js"></script>
  </body>
</html>
