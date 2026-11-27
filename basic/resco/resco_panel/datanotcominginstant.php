<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Data Not Coming Report</title>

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
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
   <script>
         $(document).ready(function() {
         $('#site_id').select2();
         });
      
    </script>
        <script>
    $(function()
    {
        $('#datepicker1, #datepicker2').datetimepicker({
        format:'YYYY-MM-DD',
        });
    });
    </script>
            <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
              // scrollY: 400,
              // scrollX: true,
              paging:false,
              //searching:false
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
            <h4 class="page-header mark  alert-success p-3">Data Not Coming Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
          <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>SITE NAME</b></label>
                          <select name="site_id" id="site_id" class="form-control ">
                          <option value="">--All Sites--</option>
                          <?php
                          $pq = "SELECT id,spname FROM prj_subproject"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->id==$_GET['site_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>Choose Your Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" name="search" value="search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="datanotcominginstant.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <?php 
                          if(isset($_GET['site_id'])){ 
                              $site_id = $_GET['site_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2']; 
                              $edt = date('Y-m-d');
                              $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                      ?>    

                      <form method="post" class="form-inline" action="datanotcoming_pdfdownload.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="datanotcoming_excelexport.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?> 
              </div>
              <?php //if(isset($_GET['date1'])){ ?>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                            <table border="1px solid" class="table table-striped w-100" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                  <tr>
                                    <th>PROJECT NAME</th>
                                    <th>OUTAKER NAME(SITES)</th>
                                    <th>SITE KEY</th>
                                    <th>PLANT CAPACITY</th>
                                    <th>Date Wise</th>
                                 </tr>
                                </thead>
                                <?php
                                 if(isset($_GET['search'])){
                                  $site_id = $_GET['site_id'];
                                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                  $date2 = date("Y-m-d", strtotime($_GET['date2']));  

                                  $search='&site_id='.$site_id.'&date1='.$date_1.'&date2='.$date_2.'&search='.$search;
                                  if(isset($_GET['date1']) && $_GET['date1']!=''){
                                      $date1=$_GET['date1'];
                                      $date2=$_GET['date2'];
                                      $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                                  }else $dtstmt="WHERE 1=1";
                              
                                  if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                      $site_id=$_GET['site_id'];
                                      $site="AND y.id='$site_id'";
                                  }else $site="AND 1=1";
                                  
                      
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                   AND x.status = '1' AND y.status = '1' $site";
                                  $datatble=mysqli_query($con,$res);
                                }else{
                                  $date1 = date("Y-m-d");
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                   AND x.status = '1' AND y.status = '1'";
                                  $datatble=mysqli_query($con,$res);

                                }
                                    $data_num=mysqli_num_rows($datatble);
                                    $pages = $data_num;
                                    $limit = 5;
                                    if (isset($_GET['page']))
                                    {
                                    $page = $_GET['page'];
                                    } else {
                                    $page = 0;
                                    }
                                    if($page) 
                                    $start = ($page - 1) * $limit;
                                    else
                                    $start = 0;
                                    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                    $prev = $page - 1;                          // Previous page is page - 1
                                    $first_number = $prev+1;                    // Mid Portion 
                                    $showing_limit = $first_number+2;           // Pagination
                                    $next = $showing_limit + 1;                 // Next page is page + 1
                                    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                    $last_number = $lastpage-2;
                                    $pagination = "";
                                    if($lastpage > 1)
                                    {   
                                    $pagination .= "<div class=\"pagination\">";
                                    // Previous button
                                    if ($page > 1) 
                                    {
                                    $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                    $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                                    if($i!=0){
                                    $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }
                                    }
                                    }
                                    else
                                    {
                                    for($i = $first_number; $i <= $showing_limit; $i++)
                                    {
                                    $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }
                                    }
                                    // Next button
                                    if ($page < $last_number)
                                    {
                                    $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                    $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";
                                    }
                                    else
                                    {
                                    $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                    $pagination.= "<span class=\"disabled\">Last »|</span>";
                                    }
                                    $pagination.= "</div>\n";       
                                    }
                                    if($data_num == 0) // Set For Record Not Found 
                                    {
                                    $Error_message="NO RECORDS FOUND.";
                                    }

                                  if(isset($_GET['search'])){
                                      $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                      AND x.status = '1' AND y.status = '1' $site limit $start,$limit";
                                      $result=mysqli_query($con,$res);
                                  }else{
                                      $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                      AND x.status = '1' AND y.status = '1' limit $start,$limit";
                                      $result=mysqli_query($con,$res);
  
                                  }

                                  
                                    ?>
                                
                              <tbody>
                                    <?php 
                                        $i=$start+1;
                                        while($sitedetails =mysqli_fetch_object($result))
                                        {
                                        $i++;
                                    ?>
                                      <tr>  
                                            <td><?php echo $sitedetails->pname; ?></td>  
                                            <td><?php echo $sitedetails->spname; ?></td> 
                                            <?php  
                                            $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                                            LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                                            WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                                             AND resco_device_details.status = '1' ORDER BY resco_device_details.id ASC";
                                            $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                            $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                                            $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                            $invertercapacityqry=mysqli_fetch_object($inverter_capacity);

                                                
                                                ?>
                                            <td><span style="color:green;"><b><?php echo $fetchdevicekeyqry->site_key; ?></b></span> </td>  
                                            <td>
                                              <span style="color:green;"><b><?php 
                                                            echo $invertercapacityqry->total_capacity;  
                                              ?></b>
                                              </span>
                                            </td>  
                                            
                                            
               
                                            <td>
                                                <table class="table-bordered">
                                                    <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Unit Key</th>
                                                                <th>Unit Name</th>
                                                                <th>Daily Energy</th>
                                                                <th>Loss Energy</th>
                                                                <th>Tariff</th>
                                                                <th>Expected Amount Losses</th>
                                                               
                                                            </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                            $from_date=date_create($date1);
                                                            $to_date=date_create($date2);
                                                            $sumofsumofdaypr=0;
                                                            $diff=date_diff($from_date,$to_date);
                                                            $diffcal= $diff->format("%a");
                                                            $difference=$diffcal+1;
                                                            
                                                $a1=array();
                                                            for($j=0;$j<$difference;$j++)
                                                            {
                                                              
                                                              $suminstantpr=0;
                                                              $sumofdaypr=0;
                                                              $sumcount=0;
                                                              if($j == 0){
                                                                $date=$date1;
                                                              }else{
                                                                $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                                              }

                                                                
                                                            

                                          $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                                          AND `status` ='1'  ORDER BY id DESC";
                                                $bmsres=mysqli_query($con, $bmsname);
                                                $cnt= mysqli_num_rows($bmsres);
                                                $kxx=1;
                                              
                                                while($fthbms=mysqli_fetch_object($bmsres)){
                                                  $kxx++;


                                                  $fetchunit= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                                                  AND `sub_project` = "'.$sitedetails->yid.'"
                                                  AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" AND `category` = "Inverter" ORDER BY id DESC';

                                
                                                  $query3=mysqli_query($con,$fetchunit);
                                                  $count= mysqli_num_rows($query3);
                                                  $sumcount=$count+$sumcount;
                                                  

                                                  $fetchunitsql=mysqli_query($con,$fetchunit);
                                                  $fetchunitqry =mysqli_fetch_all($fetchunitsql,MYSQLI_ASSOC);
                                                  if($count > 0)
                                                  {
                                                    $k=1;
                                                    foreach ($fetchunitqry as $fetchunitdata) {
                                                      $k++;

                                                      $dkey=$fetchunitdata['device_key'];
                                                      $dvckey = preg_replace('/\s+/', '', $dkey);
                                
                                                      $fetchallrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                      resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                      resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                      LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                      WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";

                                                      $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                      resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                      resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                      LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                      WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                                                      
                                                      $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                      $fetchlastrecordsql =mysqli_fetch_all($fetchlastrecordqry,MYSQLI_ASSOC);
                                                      $count2=count($fetchlastrecordsql);
                                                                                                          

                                                      
                                                      $tarrif="SELECT resco_valuation_add.unit_value  FROM `resco_valuation_add`
                                                      WHERE resco_valuation_add.project_id = '$sitedetails->prjid' 
                                                      AND resco_valuation_add.subproject_id = '$sitedetails->yid'";
                                                      $tarrifqry=mysqli_query($con,$tarrif);
                                                      $tarrifsql =mysqli_fetch_object($tarrifqry);
                                                    
                                                      foreach ($fetchlastrecordsql as $fetchlastrecorddata1) { 
                                                      $a2=array($fetchlastrecorddata1['Daily_Energy']);
                                                      $a1=array_merge($a1,$a2);
                                                      }
                                                            
                                                      if($kxx == $cnt-1 && $k==$count){
                                                         $maxdailyenergy= max($a1);
                                                      }
                                                            
                                                      
                                                      

                                                    }
                                                

                                                  }
                                                }

                                                $bmsname1 = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                                                AND `status` ='1'  ORDER BY id DESC";
                                                      $bmsres1=mysqli_query($con, $bmsname1);
                                              
                                                while($fthbms1=mysqli_fetch_object($bmsres1)){
                                                  


                                                  $fetchunit1= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                                                  AND `sub_project` = "'.$sitedetails->yid.'"
                                                  AND `unit` = "'.$fthbms1->unit.'" AND `status` = "1" AND `category` = "Inverter" ORDER BY id DESC';

                                
                                                  $query31=mysqli_query($con,$fetchunit1);
                                                  $count= mysqli_num_rows($query31);
                                                  $sumcount=$count+$sumcount;
                                                  

                                                  $fetchunitsql1=mysqli_query($con,$fetchunit1);
                                                  $fetchunitqry1 =mysqli_fetch_all($fetchunitsql1,MYSQLI_ASSOC);
                                                  if($count > 0)
                                                  {
                                                    
                                                    $k=1;
                                                    foreach ($fetchunitqry1 as $fetchunitdata1) {
                                                      $k++;

                                                      $dkey=$fetchunitdata1['device_key'];
                                                      $dvckey = preg_replace('/\s+/', '', $dkey);
                                
                                                      $fetchallrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                      resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                      resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                      LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                      WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";

                                                      $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                      resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                      resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                      LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                      WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                                                      
                                                      $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                      $fetchlastrecordsql =mysqli_fetch_all($fetchlastrecordqry,MYSQLI_ASSOC);
                                                      $count2=count($fetchlastrecordsql);
                                                                                                          

                                                      
                                                      $tarrif="SELECT resco_valuation_add.unit_value  FROM `resco_valuation_add`
                                                      WHERE resco_valuation_add.project_id = '$sitedetails->prjid' 
                                                      AND resco_valuation_add.subproject_id = '$sitedetails->yid'";
                                                      $tarrifqry=mysqli_query($con,$tarrif);
                                                      $tarrifsql =mysqli_fetch_object($tarrifqry);
                                                    
                                                      
                                                            
                                                      foreach ($fetchlastrecordsql as $fetchlastrecorddata1) {
                                                                
                                                        ?>
                                                                  
                                                        <tr>
                                                            <td><?php echo $date; ?></td>
                                                            <td><?php echo $dkey; ?></td> 
                                                            <td><?php echo $fetchunitdata1['unit']; ?></td>
                                                            <td><?php echo $fetchlastrecorddata1['Daily_Energy']; ?></td>
                                                            <td><?php echo $lossenergy= $maxdailyenergy-$fetchlastrecorddata1['Daily_Energy']; ?></td>
                                                            <td><?php echo $tarrifsql->unit_value; ?></td>
                                                            <td><?php echo $tarrifsql->unit_value * $lossenergy; ?></td>

                                                        </tr>

                                                        <?php 
                                                      } 
                                                      

                                                    }
                                                

                                                  }
                                                }

                                          ?>
                                                  
                                         
                                          <?php
                                        }  
                                                                //Time P.R Calculation                                                      
                                                    ?> 
                                                        
                                                            
                                                    </tbody>
                                                </table>
                                            </td>
                                      </tr>
                                      <?php } ?>
                              </tbody>
                                
                            </table>
                                     
                </div>
                <?php 
                    //Displaying Pagination. 
                  echo $pagination;
                ?>
                <!-- /.table-responsive -->
              </div>
              <?php // } ?>
           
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
