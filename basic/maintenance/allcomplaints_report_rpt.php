<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">   
    <title>All Complaints : Suryam Group</title>

    <!-- Morris Charts CSS -->      <link href="../css/morris.css" rel="stylesheet">
    <!-- Bootstrap Core CSS -->    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->        <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->        <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->         <link href="../css/startmin.css" rel="stylesheet">
    <!-- Custom Fonts -->      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->              <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JS -->  <script src="../js/bootstrap.min.js"></script>      

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

       <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
            <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
           <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
         <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
       <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
         <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Clock-->              
      <script src="../js/clock.js" type="text/javascript"></script>
    <!-- // -->
    <!-- * -->
    <!-- * --> 
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

   <!-- Datepicker AddOn -->
    <script type="text/javascript">
      $(document).ready(function () {
        $('#date1,#date2').datetimepicker({
          format:'YYYY-MM-DD H:m:s',
          widgetPositioning:{
            horizontal: 'auto',
            defaultDate: "+1w",
            changeMonth: true,
            vertical: 'bottom'
          }
        });
      });
    </script>
   <!-- PHP export of PDF\Excel -->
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

   
  </head>

  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">    <!-- Navigation -->
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">       <!-- Head Row Start  -->
          <div class="col-lg-12">
            <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */"><i class='fas fa-angle-double-right' style='font-size:25px'><strong>ALL COMPLAINTS REPORT :-</strong></i></h4>
            <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
          </div>                    <!-- /.col-lg-12 -->
          <div class="col-lg-12"> <!-- Filter Head start -->
            <form name='search' method='get' style="color:#b32311;  font-weight:bold;">
             <!-- Complaint From. -->
              <div class="form-group col-lg-4">
                <label for="cby"><b>Complaint From :</b></label>
                <select name="cby" id="cby" class="form-control " autocomplete='off' onblur ="getvalue()">
                  <option value="">---Select---</option>
                  <?php
                    $qry1 = "SELECT x.*,y.fullname, y.id as yid FROM main_complaints x, mstr_emp y WHERE x.complaintby_id=y.id GROUP BY y.id"; 
                    $frm=mysqli_query($con,$qry1);
                    while ($comp_frm = mysqli_fetch_object($frm)) { 
                      $selected = ( $comp_frm->yid==$_GET['cby'] ? ' selected' : '' );
                      echo '<option value="'.$comp_frm->yid.'"'.$selected.'>'.$comp_frm->complaint_by.'</option>';
                    }
                  ?>
                </select> 
              </div>
             <!-- Assigned To -->
              <div class="form-group col-lg-4">
                <label for="ato"><b>Assigned To :</b></label>
                <select name="ato" id="ato" class="form-control" autocomplete='off' onblur ="getvalue()">
                  <option value="">---Select---</option>
                  <?php
                    $qry2 = "SELECT x.*,y.fullname,y.id as yid FROM main_complaints_assigned_to x, mstr_emp y WHERE x.cmplnt_assignedto=y.id GROUP BY y.id";
                    $to=mysqli_query($con,$qry2); 
                    while ($asgn_to = mysqli_fetch_object($to)) { 
                      $selected = ( $asgn_to->yid==$_GET['ato'] ? ' selected' : '' );
                      echo '<option value="'.$asgn_to->yid.'"'.$selected.'>'.$asgn_to->fullname.'</option>';
                    }
                  ?>
                </select>
              </div>
             <!-- From Date -->
              <div class="form-group col-lg-2">
                <label for="date1"><b> Registered From :</b></label>
                <input type="text" name="date1" id="date1" class="form-control" placeholder="YYYY-MM-DD HH::MM::SS" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" id="date1" name="date1">
              </div>
             <!-- To Date --> 
              <div class="form-group col-lg-2">
                <label for="date2"><b>Registered To :</b></label>
                <input type="text" name="date2" id="date2" class="form-control" placeholder="YYYY-MM-DD HH::MM::SS" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" id="date2" name="date2">
              </div>
             <!-- Ticket no. -->
              <div class="form-group col-lg-2">
                <label for="tno"><b>Ticket Number :</b></label>
                <select type='text' class="form-control" name='tno' id='tno' placeholder='Ticket Number' autocomplete='off' onblur ="getvalue()">
                  <option value="">Select Ticket No.</option>
                  <?php
                    $qry3 = "SELECT * FROM main_complaints GROUP BY ticket_number";
                    $tkt=mysqli_query($con,$qry3); 
                    while ($tnum = mysqli_fetch_object($tkt)) { 
                      $selected = ( $tnum->ticket_number==$_GET['tno'] ? ' selected' : '' );
                      echo '<option value="'.$tnum->ticket_number.'"'.$selected.'>'.$tnum->ticket_number.'</option>';
                    }
                  ?>
                </select>
              </div>

             <!-- Search & Refresh-->
              <div class="col-lg-1">
                <button type="submit" id="srcbtn" name="search" class="btn btn-success btn-sm" style="width:100%; font-family:system-ui; margin-top: 23px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
              </div>
              <div class="col-lg-1">
                <a href="allcomplaints_report_rpt.php" type="button" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
              </div>
            </form>              <!-- /.Form ends here -->
          </div>                <!-- /.Header filter ends here -->
        </div> <br>            <!-- /.Head Row End-->       

        <div class="row">                         <!-- #.Body Row Start -->        
          <div class="col-lg-12">                   
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">

                <!-- <<<<<<<<<<> CONDITION <>>>>>>>>>>
                ?php 
                if(isset($_GET['search'])){ 
                  $cby = $_GET['cby'];
                  $ato = $_GET['ato'];
                  $tno= $_GET['tno'];
                  $date1 = date("Y-m-d",($_GET['date1']));    
                  $date2 = date("Y-m-d",($_GET['date2']));

                  ?>  
                  !-- _________________ PHP dynamic Export __________________ --
                  <form method="post" class="form-inline" action="allcomplaints_pdfdownload.php?complaintby_id=<?php echo $cby ?>&cmplnt_assignedto=<?php echo $ato ?>&ticket_number=<?php echo $tno ?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>"> 
                    <input type="hidden" id="type" value="#tab-primary-1" name="type">
                    <button type="submit" name="smtdown_treport" class="btn btn-danger btn-m pull-right" style="font-weight: bold;">PDF  <i class="fa fa-file-pdf-o"></i></button>
                  </form>
                  <form method="post" class="form-inline" action="allcomplaints_excelexport.php?complaintby_id=<?php echo $cby ?>&cmplnt_assignedto=<?php echo $ato ?>&ticket_number=<?php echo $tno ?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>"> 
                    <input type="hidden" id="type2" value="#tab-primary-2" name="type2">
                    <button class="btn btn-success btn-m pull-right" style="font-weight: bold;" type="submit" name="smtdown_treport">Excel  <i class="fa fa-file-excel-o"></i></button>
                  </form>  
                ?php } ?>  -->
                    
                <!--<<<<<<<< ADD Complaints >>>>>>>-->
                <div class="col-lg-2">
                  <span style="float:right;">
                    <button onClick='javascript:location.href="addcomplaint.php"' class="btn btn-danger btn-xs" style="font-weight: bold;font-size: 14px;">REGISTER A COMPLAINT</button>
                  </span>
                </div>
              </div>         <!-- /.panel-heading -->
                  

              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="table" data-height="460" data-pagination="true" data-page-size="25">
                    <thead>
                      <tr> 
                        <?php $enteredid=$_SESSION['ERP_SESS_ID']; ?>
                        <th>Sl.no.</th>
                        <th>From</th>
                        <th>Assigned To</th>
                        <th>Ticket Number</th>
                        <th>Project Name</th>
                        <th>Register Date</th>
                        <th>Status</th>
                        <th>Closing Status</th>
                        <th>Actions</th>
                      </tr> 
                    </thead>

                    <tbody>
                      <?php //$con = mysqli_connect("localhost","root","","erp"); ?>
                      <?php
                      //_______________________________________[  Column Filter Conditions  ]_________________________________________________________
                      if(isset($_GET['search'])){
                        $cby = $_GET['cby'];
                        $ato = $_GET['ato'];
                        $tno = $_GET['tno'];
                        $date1 = $_GET['date1'];
                        $date2 = $_GET['date2'];
                        
                        if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){
                          $date1= $_GET['date1'];
                          substr($date1, 0, 10). "\n";
                          date("Y-m-d", strtotime($date1));
      
                          $date2=$_GET['date2'];
                          substr($date2, 0, 10). "\n";
                          date("Y-m-d", strtotime($date2));

                          $dateS = "x.created_on BETWEEN '$date1' AND '$date2'"; 
                        }
                        else{$dateS = '1=1';}

                        if(isset($_GET['cby']) && 
                        $_GET['cby'] !=""){
                            $comp_frm=$_GET['cby'];
                            $comp_frmS = "x.complaintby_id = '$comp_frm'"; 
                        }
                        else{$comp_frmS = '1=1';}

                        if(isset($_GET['ato']) && $_GET['ato'] !=""){
                            $asgn_to=$_GET['ato'];
                            $asgn_toS = "a.cmplnt_assignedto = '$asgn_to'"; 
                        }
                        else{$asgn_toS = '1=1';}

                        if(isset($_GET['tno']) && $_GET['tno'] !=""){
                            $tnum=$_GET['tno'];
                            $tnumS = "x.ticket_number = '$tnum'"; 
                        }
                        else{$tnumS = '1=1';}
                      
                        // $ss=;
                        // echo $ss;
                        $tabledata= mysqli_query($con,"SELECT x.*,y.pname,z.sname FROM main_complaints x, prj_project y, mstr_status z, main_complaints_assigned_to a WHERE $dateS AND $comp_frmS AND $tnumS AND $asgn_toS AND x.costcent= y.id AND x.complaint_status= z.id AND x.ticket_number =a.ticket_number AND x.status='1' ORDER BY x.created_on DESC");
                        
                      }else{
                        $tabledata= mysqli_query($con, "SELECT x.*,y.pname,z.sname FROM main_complaints x, prj_project y, mstr_status z WHERE x.costcent= y.id AND x.complaint_status= z.id AND x.status='1'  ORDER BY x.created_on DESC");
                      }?>

                      <!-- <<<<<<<<<<> File-Export <>>>>>>>>>> -->
                      <?php 
                       if($_SESSION['ERP_SESS_ID']==$enteredid) {
                        if(isset($_GET['cby'])!='') {
                          $cby = $_GET['cby'];
                          $ato = $_GET['ato'];
                          $tno = $_GET['tno'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));    
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                        } else {
                          $cby = '';
                          $ato = '';
                          $spname = '';
                          $date1 = '';
                          $date2 = '';
                        } ?>
                        
                        <!-- <a href="resco_dpr_excel.php?fd=?=$formdate?>&td=?=$todate?>"> -->
                        <a href="allcmplnts_download.php?date1=<?=$date1?>&date2=<?=$date2?>&cby=<?=$cby?>&ato=<?=$ato?>&tno=<?=$tno?>"><button class="btn btn-success btn-m float-right" style="background-color:green;">
                          <i class="fa fa-download" aria-hidden="true">_</i>Save as Excel_<i class="fa fa-file-excel-o"></i></button>
                        </a>
                      <?php }

                      //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< Pagination Start >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

                        $data_num=mysqli_num_rows($tabledata);
                        //echo $data_num;exit;
                        $pages = $data_num;
                        $limit = 30;
                        if (isset($_GET['page'])){
                        $page = $_GET['page'];
                        } else {
                        $page = 0;
                        }

                        if($page) 
                        $start = ($page - 1) * $limit;
                        else
                        $start = 0;

                        if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                        $prev = $page - 1;                         // Previous page is page - 1
                        $first_number = $prev+1;                  // Mid Portion 
                        $showing_limit = $first_number+2;        // Pagination
                        $next = $showing_limit + 1;             // Next page is page + 1
                        $lastpage = ceil($pages/$limit);       // Lastpage is = total pages / items per page, rounded up.
                        $last_number = $lastpage-2;
                        $pagination = "";

                        if($lastpage > 1){   
                          $pagination .= "<div class=\"pagination\">";
                          // Previous button
                          if ($page > 1) {
                            $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                            $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                          }else{
                            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                          }

                          if ($page > $last_number){
                            for($i = $last_number; $i <= $last_number+2; $i++){
                              if($i!=0){
                                $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                              }
                            }
                          } else{
                            for($i = $first_number; $i <= $showing_limit; $i++){
                              $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                            }
                          }
                          // Next button
                          if ($page < $last_number) {
                            $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";
                            $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";
                          }else{
                            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                            $pagination.= "<span class=\"disabled\">Last »|</span>";
                          }
                            $pagination.= "</div>\n";       
                        }
                          // Set For Record Not Found
                        if($data_num == 0) {
                          $Error_message="NO RECORDS FOUND.";
                        }
                      //<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< Pagination End >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>

                      if(isset($_GET['search'])){
                        $tabledata= mysqli_query($con, "SELECT x.*,y.pname,z.sname FROM main_complaints x, prj_project y, mstr_status z, main_complaints_assigned_to a WHERE $dateS AND $comp_frmS AND $tnumS AND $asgn_toS AND x.costcent= y.id AND x.complaint_status= z.id AND x.ticket_number =a.ticket_number AND x.status='1' ORDER BY x.created_on DESC limit $start,$limit");

                      }else{
                        $tabledata= mysqli_query($con, "SELECT x.*,y.pname,z.sname FROM main_complaints x, prj_project y, mstr_status z WHERE x.costcent= y.id AND x.complaint_status= z.id AND x.status='1' ORDER BY x.created_on DESC limit $start,$limit");
                      }
                      $i=$start+1;
                      while($fetch=mysqli_fetch_object($tabledata))
                      { 
                      ?>
                        <!--Table Data Fetching -->
                        <tr>
                          <td><?php echo $i; ?></td>  
                          <td><?php echo $fetch->complaint_by; ?></td>
                          <td>
                            <?php
                              $qry = mysqli_query($con, "SELECT x.*,y.fullname FROM main_complaints_assigned_to x, mstr_emp y WHERE x.cmplnt_assignedto= y.id AND x.ticket_number= '$fetch->ticket_number'");
                              $a = 1;
                              while($fch = mysqli_fetch_object($qry)) {
                                echo $a.". ".$fch->fullname."</br>";
                                $a++;
                              }
                            ?>
                          </td>
                          <td><?php echo $fetch->ticket_number; ?></td>
                          <td><?php echo $fetch->pname; ?></td>
                          <td><?php echo $fetch->created_on; ?></td>
                          <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->sname; ?></span></td>
                          <td>
                            <?php
                              $tktexist = mysqli_query($con, "SELECT ticket_number FROM main_sitereports WHERE ticket_number='$fetch->ticket_number'");
                              $cnttkt = mysqli_num_rows($tktexist);

                              // If Sitereports given under a ticket number
                              if ($cnttkt > 0) {
                                $fthclsdt = mysqli_query($con, "SELECT created_on FROM main_sitereports WHERE ticket_number='$fetch->ticket_number' AND complaint_status='5' ORDER BY created_on DESC");
                                $getclsdt = mysqli_fetch_object($fthclsdt);
                                $count = mysqli_num_rows($fthclsdt);

                                // Sitereports given & status closed
                                if ($count == 1) {
                                  $crdt = date("Y-m-d", strtotime($getclsdt->created_on));
                                  $cldt = date("Y-m-d", strtotime($fetch->closedt));
                                  
                                  if ($crdt > $cldt) {
                                    $dt1 = date_create($cldt);
                                    $dt2 = date_create($crdt);
                                    $diff = date_diff($dt2,$dt1);
                                    // $diffdays = $diff->format("%R%a");
                                    $diffdays = $diff->format("%a");

                                    // Sitereports given & status closed but closing date exceeded
                                    echo "<span style='color: #d61818; font-weight: bold;'>".$diffdays." Days (Delayed)"."</span>";
                                  }
                                } else if ($count == 0) {   // Sitereports given but status not closed
                                    $close = date("Y-m-d", strtotime($fetch->closedt));
                                    $current = date("Y-m-d");
                                  if ($current > $close) {
                                    $fdt = date_create($close);
                                    $sdt = date_create($current);
                                    $diffcal = date_diff($sdt,$fdt);
                                    $difference = $diffcal->format("%a");

                                    // Sitereports given but status not closed & closing date exceeded
                                    echo "<span style='color: #d61818; font-weight: bold;'>".$difference." Days (Delayed)"."</span>";
                                  } else {
                                      // Sitereports given but status not closed & closing date not exceeded
                                    echo "<span style='color: #1eb575; font-weight: bold;'>"."On Time"."</span>";
                                  }
                                }
                              } else if ($cnttkt == 0) { // If Sitereports not given under a ticket number
                                $clsdt = date("Y-m-d", strtotime($fetch->closedt));
                                $crntdt = date("Y-m-d");

                                if ($crntdt > $clsdt) {
                                  $dta = date_create($clsdt);
                                  $dtb = date_create($crntdt);
                                  $dtdiff = date_diff($dtb,$dta);
                                  // $difference = $dtdiff->format("%R%a");
                                  $difference = $dtdiff->format("%a");

                                  // Sitereports not given & closing date exceeded
                                  echo "<span style='color: #d61818; font-weight: bold;'>".$difference." Days (Delayed)"."</span>";
                                } else {
                                    // Sitereports not given but closing date not exceeded
                                  echo "<span style='color: #1eb575; font-weight: bold;'>"."On Time"."</span>";
                                }
                              }
                            ?>
                          </td>
                          <td>
                            <a href="vwcomplaint.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                            <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Track</strong></button>
                          </td>
                        </tr>

                        <script>
                          //This Script is Dynamic Hide/Show for "Tracking Report" Table.
                          $(document).ready(function(){
                            $("#showtrack<?php echo $fetch->id; ?>").hide();
                            $("#track<?php echo $fetch->id; ?>").click(function(){
                              $("#showtrack<?php echo $fetch->id; ?>").show();
                            });
                            $("#ctrack<?php echo $fetch->id; ?>").click(function(){
                              $("#showtrack<?php echo $fetch->id; ?>").hide();
                            });
                          });
                        </script>

                        <?php
                          if($fetch->complaint_status== 3 || $fetch->complaint_status== 2 || $fetch->complaint_status==1) {
                            $color = "#009933";
                          }
                          if($fetch->complaint_status== 6) {
                            $color = "#cca300";
                          }
                          if($fetch->complaint_status== 5 || $fetch->complaint_status== 4) {
                            $color = "#800000";
                          }
                        ?>
                        <tr> 
                          <td colspan='12'>
                            <table class="table table-striped" id="showtrack<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
                              
                              <tr> 
                                <th>#</th> 
                                <th>Report By</th>
                                <th>Work Update</th>
                                <th>Status</th>
                                <th>Reported Date</th>  
                                <th><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                              </tr>

                              <?php       
                              $selqry = mysqli_query($con, "SELECT x.*,y.sname FROM main_sitereports x, mstr_status y WHERE x.complaint_status= y.id AND x.complaint_id = '.$fetch->id.' AND x.status='1'");
                              $k = 1;
                              while($fchqry = mysqli_fetch_object($selqry)) {
                              ?>

                                <tr> 
                                  <td><?php echo $k; ?></td>
                                  <td><?php echo $fchqry->empfname; ?></td>
                                  <td><?php echo $fchqry->wrkdtls; ?></td>
                                  <td><?php echo $fchqry->sname; ?></td>
                                  <td><?php echo $fchqry->created_on; ?></td>
                                  <td>&nbsp;</td>                                           
                                </tr> 

                              <?php $k++; }   ?>
                            </table> 
                          </td>           
                        </tr>
                      <?php $i++; } ?>
                    </tbody>
                  </table>
                    <?php 
                      //Displaying Pagination. 
                      if(!isset($_GET['search'])) {
                        echo $pagination;
                      } 
                    ?>
                </div>       <!-- //.table-responsive -->
              </div>        <!-- //.panel-body -->
            </div>         <!-- //.panel -->
          </div>          <!-- //.col Body Ends Here -->      
        </div>           <!-- //.row -->
      </div>            <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>            <!-- //.wrapper -->    


    <!-- Select2 Func. for col filter -->
      <script>
        $(document).ready(function() {
        $('#cby').select2();
        });
        $(document).ready(function() {
        $('#ato').select2();
        });
        $(document).ready(function() {
        $('#tno').select2();
        });
      </script>
    <!-- Table format -->
      <script>
        $(document).ready(function() {
          $('#table').DataTable({
              scrollY: 400,
              scrollX: false,
              paging:false,
              searching:true
              pagingType: "full_numbers",
              dom: 'lBfrtip',
              responsive: true,
          }); 
        });
      </script>                
    <!-- Metis Menu Plugin JavaScript -->    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->         <script src="../js/startmin.js"></script>
  </body>
</html>
