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

    <title>Hour Based Pr Report</title>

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
            <h4 class="page-header mark  alert-success p-3">Hour Based PR Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
          <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>SITE NAME</b></label>
                          <select name="site_id" id="site_id" class="form-control" required>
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
                    <a href="hourbasedprreport.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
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

                <form method="post" class="form-inline" action="hourbased_pr_pdfdownload.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                </form>
                <form method="post" class="form-inline" action="hourbased_pr_excelexport.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                </form>
                <?php } ?> 
                </div>
                <?php if(isset($_GET['date1'])){ ?>
                <!-- /.panel-heading -->
                <div class="panel-body">
                <div class="table-responsive">
                <table border="1px solid" class="table table-striped w-100">
                <thead style="background-color:#bec3ac;">
                <tr>
                <th>PROJECT NAME</th>
                <th>OUTAKER NAME(SITES)</th>
                <th>SITE KEY</th>
                <th>PLANT CAPACITY</th>
                <th>Hour Wise</th>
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
                                      <th>Unit Name</th>
                                      <th>Unit Key</th>
                                      <th>01-02</th>
                                      <th>02-03</th>
                                      <th>03-04</th>
                                      <th>04-05</th>
                                      <th>05-06</th>
                                      <th>06-07</th>
                                      <th>07-08</th>
                                      <th>08-09</th>
                                      <th>09-10</th>
                                      <th>10-11</th>
                                      <th>11-12</th>
                                      <th>12-13</th>
                                      <th>13-14</th>
                                      <th>14-15</th>
                                      <th>15-16</th>
                                      <th>16-17</th>
                                      <th>17-18</th>
                                      <th>18-19</th>
                                      <th>20-21</th>
                                      <th>21-22</th>
                                      <th>22-23</th>
                                      <th>23-00</th>
                                      <th>00-01</th>
                                  </tr>
                          </thead>
                          <tbody>
                          <?php
                                  $from_date=date_create($date1);
                                  $to_date=date_create($date2);
                                  $diff=date_diff($from_date,$to_date);
                                  $diffcal= $diff->format("%a");
                                  $difference=$diffcal+1;
                                  for($j=0;$j<$difference;$j++)
                                  {
                                    $sumofsumofdaypr=0;
                                    $suminstantpr=0;
                                    $sumofdaypr=0;
                                    if($j == 0){
                                      $date=$date1;
                                    }else{
                                      $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                    }

                                      
                                  

                $bmsname = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                AND `status` ='1'  ORDER BY id DESC";
                      $bmsres=mysqli_query($con, $bmsname);
                      while($fthbms=mysqli_fetch_object($bmsres)){

                $fetchunit= 'SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`= "'.$sitedetails->prjid.'"
                AND `sub_project` = "'.$sitedetails->yid.'"
                AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" ORDER BY id DESC';


                $query3=mysqli_query($con,$fetchunit);
                $count= mysqli_num_rows($query3);

                  $cnt=1;
                  if($count > 0){
                    
                        while($fetchunit=mysqli_fetch_object($query3)) {
                           $dkey=$fetchunit->device_key;
                          $dvckey = preg_replace('/\s+/', '', $dkey);
                      

                  $fetchsitekeyfromwms="SELECT orgn_site_key from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key' ";
                      
                        $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                        $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);

                          $plant_capacity = mysqli_query($con,"SELECT `ac_capacity` as `total_capacity` FROM `resco_device_details` 
                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                          $plantcapacityqry=mysqli_fetch_object($plant_capacity);
                          $instantpr=0;
                          $daypr=0;
                              
                              //0-1
                              ?>
                              <tr>
                              <td><?php echo $fetchunit->device_name; ?></td>
                              <td><?php echo $fetchunit->device_key; ?></td>
                              <?php
                              for($i=1;$i<=24;$i++)
                              {
                                //echo $dvckey;
                                $time1 = date('H:i:s',mktime($i,0,0,1,1,2011));

                                $timestamp = strtotime($time1) + 60*60;
                                $time2 = date('H:i:s', $timestamp);
                                $fetchrecord1="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Daily_Energy,
                                resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";


                                $fetchrecord1qry=mysqli_query($con,$fetchrecord1);
                                $fetchrecord1sql =mysqli_fetch_object($fetchrecord1qry);
                                if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                    $solarisolationwmsdata1="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                    WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                    AND resco_tracso_wms_master.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                    ORDER BY Trackso_Date DESC LIMIT 1";
                                    $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationwmsdata1);
                                    $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                    }
                                    else{
                                    $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                    WHERE site_key='$fetchdevicekeyqry->site_key'
                                    AND `unit_category_name` ='Weather Monitoring'";
                                    $fetchwmsqry=mysqli_query($con,$wmsunit);
                                    $fetchwmssql =mysqli_fetch_object($fetchwmsqry);
                                    $solarisolationdata1="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                    resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                    WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                    AND resco_trackso_untdatadtls.Trackso_Date BETWEEN '$date $time1' AND '$date $time2'
                                    ORDER BY Trackso_Date DESC LIMIT 1";
                                    $solarisolationdatawmsqry1=mysqli_query($con,$solarisolationdata1);
                                    $solarisolationdatawmssql1=mysqli_fetch_object($solarisolationdatawmsqry1);
                                    }
                                  // echo $fetchrecord1sql->Output_Active_Power;
                                  if($time1 == "01:00:00" && $time2 == "02:00:00"){
                                    $pr1=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr1 < 60){
                                          $color="red";
                                      }
                                      if($pr1 > 60 && $pr1 < 75){
                                          $color="orange";
                                      }
                                      if($pr1 > 75){
                                          $color="green";
                                      }
                                    echo '<td style="background-color: '.$color.';color: antiquewhite;">'.number_format($pr1,2).'</td> ';
                                    
                                  }
                                  if($time1 == "02:00:00" && $time2 == "03:00:00"){
                                    $pr2=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr2 < 60){
                                          $color2="red";
                                      }
                                      if($pr2 > 60 && $pr2 < 75){
                                          $color2="orange";
                                      }
                                      if($pr2 > 75){
                                          $color2="green";
                                      }
                                    echo '<td style="background-color: '.$color2.';color: antiquewhite;">'.number_format($pr2,2).'</td> ';
                                  }
                                  if($time1 == "03:00:00" && $time2 == "04:00:00"){
                                    $pr3=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr3 < 60){
                                          $color3="red";
                                      }
                                      if($pr3 > 60 && $pr3 < 75){
                                          $color3="orange";
                                      }
                                      if($pr3 > 75){
                                          $color3="green";
                                      }
                                    echo '<td style="background-color: '.$color3.';color: antiquewhite;">'.number_format($pr3,2).'</td> ';
                                  }
                                  if($time1 == "04:00:00" && $time2 == "05:00:00"){
                                    $pr4=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr4 < 60){
                                          $color4="red";
                                      }
                                      if($pr4 > 60 && $pr4 < 75){
                                          $color4="orange";
                                      }
                                      if($pr4 > 75){
                                          $color4="green";
                                      }
                                    echo '<td style="background-color: '.$color4.';color: antiquewhite;">'.number_format($pr4,2).'</td> ';
                                  }
                                  if($time1 == "05:00:00" && $time2 == "06:00:00"){
                                    $pr5=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr5 < 60){
                                        $color5="red";
                                    }
                                    if($pr5 > 60 && $pr5 < 75){
                                        $color5="orange";
                                    }
                                    if($pr5 > 75){
                                        $color5="green";
                                    }
                                    echo '<td style="background-color: '.$color5.';color: antiquewhite;">'.number_format($pr5,2).'</td> ';
                                  }
                                  if($time1 == "06:00:00" && $time2 == "07:00:00"){
                                    $pr6=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr6 < 60){
                                        $color6="red";
                                    }
                                    if($pr6 > 60 && $pr6 < 75){
                                        $color6="orange";
                                    }
                                    if($pr6 > 75){
                                        $color6="green";
                                    }
                                    echo '<td style="background-color: '.$color6.';color: antiquewhite;">'.number_format($pr6,2).'</td> ';
                                  }
                                  if($time1 == "07:00:00" && $time2 == "08:00:00"){
                                    $pr7=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr7 < 60){
                                        $color7="red";
                                    }
                                    if($pr7 > 60 && $pr7 < 75){
                                        $color7="orange";
                                    }
                                    if($pr7 > 75){
                                        $color7="green";
                                    }
                                    echo '<td style="background-color: '.$color7.';color: antiquewhite;">'.number_format($pr7,2).'</td> ';
                                  }
                                  if($time1 == "08:00:00" && $time2 == "09:00:00"){
                                    $pr8=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr8 < 60){
                                        $color8="red";
                                    }
                                    if($pr8 > 60 && $pr8 < 75){
                                        $color8="orange";
                                    }
                                    if($pr8 > 75){
                                        $color8="green";
                                    }
                                    echo '<td style="background-color: '.$color8.';color: antiquewhite;">'.number_format($pr8,2).'</td> ';
                                  }
                                  if($time1 == "09:00:00" && $time2 == "10:00:00"){
                                    $pr9=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr9 < 60){
                                          $color9="red";
                                      }
                                      if($pr9 > 60 && $pr9 < 75){
                                          $color9="orange";
                                      }
                                      if($pr9 > 75){
                                          $color9="green";
                                      }
                                    echo '<td style="background-color: '.$color9.';color: antiquewhite;">'.number_format($pr9,2).'</td> ';
                                  }
                                  if($time1 == "11:00:00" && $time2 == "12:00:00"){
                                    $pr10=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr10 < 60){
                                          $color10="red";
                                      }
                                      if($pr10 > 60 && $pr10 < 75){
                                          $color10="orange";
                                      }
                                      if($pr10 > 75){
                                          $color10="green";
                                      }
                                    echo '<td style="background-color: '.$color10.';color: antiquewhite;">'.number_format($pr10,2).'</td> ';
                                  }
                                  if($time1 == "12:00:00" && $time2 == "13:00:00"){
                                    $pr11=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr11 < 60){
                                          $color11="red";
                                      }
                                      if($pr11 > 60 && $pr11 < 75){
                                          $color11="orange";
                                      }
                                      if($pr11 > 75){
                                          $color11="green";
                                      }
                                    echo '<td style="background-color: '.$color11.';color: antiquewhite;">'.number_format($pr11,2).'</td> ';
                                  }
                                  if($time1 == "13:00:00" && $time2 == "14:00:00"){
                                    $pr12=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr12 < 60){
                                          $color12="red";
                                      }
                                      if($pr12 > 60 && $pr12 < 75){
                                          $color12="orange";
                                      }
                                      if($pr12 > 75){
                                          $color12="green";
                                      }
                                    echo '<td style="background-color: '.$color12.';color: antiquewhite;">'.number_format($pr12,2).'</td> ';
                                  }
                                  if($time1 == "14:00:00" && $time2 == "15:00:00"){
                                    $pr13=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr13 < 60){
                                          $color13="red";
                                      }
                                      if($pr13 > 60 && $pr13 < 75){
                                          $color13="orange";
                                      }
                                      if($pr13 > 75){
                                          $color13="green";
                                      }
                                    echo '<td style="background-color: '.$color13.';color: antiquewhite;">'.number_format($pr13,2).'</td> ';
                                  }
                                  if($time1 == "15:00:00" && $time2 == "16:00:00"){
                                    $pr14=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr14 < 60){
                                          $color14="red";
                                      }
                                      if($pr14 > 60 && $pr14 < 75){
                                          $color14="orange";
                                      }
                                      if($pr14 > 75){
                                          $color14="green";
                                      }
                                    echo '<td style="background-color: '.$color14.';color: antiquewhite;">'.number_format($pr14,2).'</td> ';
                                  }
                                  if($time1 == "16:00:00" && $time2 == "17:00:00"){
                                    $pr15=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr15 < 60){
                                          $color15="red";
                                      }
                                      if($pr15 > 60 && $pr15 < 75){
                                          $color15="orange";
                                      }
                                      if($pr15 > 75){
                                          $color15="green";
                                      }
                                    echo '<td style="background-color: '.$color15.';color: antiquewhite;">'.number_format($pr15,2).'</td> ';
                                  }
                                  if($time1 == "17:00:00" && $time2 == "18:00:00"){
                                    $pr16=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr16 < 60){
                                          $color16="red";
                                      }
                                      if($pr16 > 60 && $pr16 < 75){
                                          $color16="orange";
                                      }
                                      if($pr16 > 75){
                                          $color16="green";
                                      }
                                    echo '<td style="background-color: '.$color16.';color: antiquewhite;">'.number_format($pr16,2).'</td> ';
                                  }
                                  if($time1 == "18:00:00" && $time2 == "19:00:00"){
                                    $pr17=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr17 < 60){
                                        $color17="red";
                                    }
                                    if($pr17 > 60 && $pr17 < 75){
                                        $color17="orange";
                                    }
                                    if($pr17 > 75){
                                        $color17="green";
                                    }
                                    echo '<td style="background-color: '.$color17.';color: antiquewhite;">'.number_format($pr17,2).'</td> ';
                                  }
                                  if($time1 == "19:00:00" && $time2 == "20:00:00"){
                                    $pr18=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr18 < 60){
                                        $color18="red";
                                    }
                                    if($pr18 > 60 && $pr18 < 75){
                                        $color18="orange";
                                    }
                                    if($pr18 > 75){
                                        $color18="green";
                                    }
                                    echo '<td style="background-color: '.$color18.';color: antiquewhite;">'.number_format($pr18,2).'</td> ';
                                  }
                                  if($time1 == "20:00:00" && $time2 == "21:00:00"){
                                    $pr19=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr19 < 60){
                                        $color19="red";
                                    }
                                    if($pr19 > 60 && $pr19 < 75){
                                        $color19="orange";
                                    }
                                    if($pr19 > 75){
                                        $color19="green";
                                    }
                                    echo '<td style="background-color: '.$color19.';color: antiquewhite;">'.number_format($pr19,2).'</td> ';
                                  }
                                  if($time1 == "21:00:00" && $time2 == "22:00:00"){
                                    $pr20=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                    if($pr20 < 60){
                                        $color20="red";
                                    }
                                    if($pr20 > 60 && $pr20 < 75){
                                        $color20="orange";
                                    }
                                    if($pr20 > 75){
                                        $color20="green";
                                    }
                                    echo '<td style="background-color: '.$color20.';color: antiquewhite;">'.number_format($pr20,2).'</td> ';
                                  }
                                  if($time1 == "22:00:00" && $time2 == "23:00:00"){
                                    $pr21=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr21 < 60){
                                          $color21="red";
                                      }
                                      if($pr21 > 60 && $pr21 < 75){
                                          $color21="orange";
                                      }
                                      if($pr21 > 75){
                                          $color21="green";
                                      }
                                    echo '<td style="background-color: '.$color21.';color: antiquewhite;">'.number_format($pr21,2).'</td> ';
                                  }
                                  if($time1 == "23:00:00" && $time2 == "00:00:00"){
                                    $pr22=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr22 < 60){
                                          $color22="red";
                                      }
                                      if($pr22 > 60 && $pr22 < 75){
                                          $color22="orange";
                                      }
                                      if($pr22 > 75){
                                          $color22="green";
                                      }
                                    echo '<td style="background-color: '.$color22.';color: antiquewhite;">'.number_format($pr22,2).'</td> ';
                                  }
                                  if($time1 == "00:00:00" && $time2 == "01:00:00"){
                                    $pr23=($fetchrecord1sql->Output_Active_Power*1000/($solarisolationdatawmssql1->Solar_Irradiation*$plantcapacityqry->total_capacity))*100;
                                      if($pr23 < 60){
                                          $color23="red";
                                      }
                                      if($pr23 > 60 && $pr23 < 75){
                                          $color23="orange";
                                      }
                                      if($pr23 > 75){
                                          $color23="green";
                                      }
                                    echo '<td style="background-color: '.$color23.';color: antiquewhite;">'.number_format($pr23,2).'</td> ';
                                  }
                                  

                                  ?>
        
                                      <?php
 
                                          }

                                          
                                  ?>

                            </tr>   
                          <?php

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
                <?php } ?>
           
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

