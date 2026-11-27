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

    <title>Details View With Site Wise</title>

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
            <h4 class="page-header mark  alert-success p-3">Details View With Site Wise</h4>
          </div>
          
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
  
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                            <table border="1px solid" class="table table-striped" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                    <th>Sl No.</th>
                                    <th>OUTAKER NAME(SITES)</th>
                                    <th>SITE KEY</th>
                                    <th>PLANT CAPACITY</th>
                                    <th>DETAILS</th>
                                </thead>
                                <?php
                                  $site_id = $_GET['site_id'];
                                  $p_id = $_GET['p_id'];
                                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                              
                                  if(isset($_GET['date1']) && $_GET['date1']!=''){
                                      $date1=$_GET['date1'];
                                      $date2=$_GET['date2'];
                                      $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                                  }else $dtstmt="WHERE 1=1";
                              
                                  if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                      $site_id=$_GET['site_id'];
                                      $site="AND y.id='$site_id'";
                                  }else $site="AND 1=1";
                                  
                      
                                  $sql2="SELECT  site_key,site_name FROM resco_tracso_unit";
                                  $sites=mysqli_query($con,$sql2);
                                  $sitedetials =mysqli_fetch_object($sites);
                              
                                  $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                                  $units=mysqli_query($con,$sql3);
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                   AND x.status = '1' AND y.status = '1' $site";
                                  $result=mysqli_query($con,$res);
                                  
                                    ?>
                                
                              <tbody>
                                    <?php 
                                        $i=0;
                                        while($sitedetails =mysqli_fetch_object($result))
                                        {
                                        $i++;
                                    ?>
                                      <tr>  
                                            <td><?php echo $i; ?></td>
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
                                                                <th>Unit NAME</th>
                                                                <th>Unit Capacity</th>
                                                                <th>INSTANT P.R</th>
                                                                <th>DAY P.R</th>
                                                                <th>S.Y</th>
                                                                <th>CUF</th>
                                                                <!-- <th>MONTH P.R</th>
                                                                <th>YEAR P.R</th> -->
                                                                <th>Action</th>
                                                            </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                            $from_date=date_create($date1);
                                                            $to_date=date_create($date2);
                                                            $diff=date_diff($from_date,$to_date);
                                                            $difference= $diff->format("%a");
                                                            $difference= $difference+1;
                                                            //echo $difference;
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
                                          AND `unit` = "'.$fthbms->unit.'" AND `status` = "1" AND `category` = "Inverter" ORDER BY id DESC';

                                
                                          $query3=mysqli_query($con,$fetchunit);
                                          $count= mysqli_num_rows($query3);

                                            $cnt=1;
                                            if($count > 0){
                                              
                                                  while($fetchunit=mysqli_fetch_object($query3)) {
                                                    $dkey=$fetchunit->device_key;
                                                    $dvckey = preg_replace('/\s+/', '', $dkey);
                                                    $fetchallrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,resco_trackso_untdatadtls.Trackso_Date,
                                                    resco_tracso_unit.unit_key  FROM `resco_trackso_untdatadtls`
                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";

                                                      // $result = $con -> query($fetchallrecord);
                                                      // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                      // print_r($rs);


                                                    $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                    resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key,resco_tracso_unit.unit_nm  FROM `resco_trackso_untdatadtls`
                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1";
                                                    

                                                    $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                    $countlastrecord= mysqli_num_rows($fetchlastrecordqry);
                                                    if($countlastrecord > 0){
                                                      $fetchlastrecordsql =mysqli_fetch_object($fetchlastrecordqry);
                                                      $lastenergy= $fetchlastrecordsql->Daily_Energy;
                                                      $preveousid=$fetchlastrecordsql->id - 1;
                                                    }else{
                                                      //$fetchlastrecordsql="";
                                                      $lastenergy=0;
                                                      $preveousid="";
                                                    }
                                                   
                                                  $fetchpreveousrecord="SELECT resco_trackso_untdatadtls.Daily_Energy,resco_trackso_untdatadtls.unitkey_id,
                                                    resco_tracso_unit.site_key  FROM `resco_trackso_untdatadtls`
                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                    WHERE resco_trackso_untdatadtls.id = '$preveousid'";

                                                      $fetchpreveousrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                      resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                      resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key,resco_tracso_unit.unit_nm  FROM `resco_trackso_untdatadtls`
                                                      LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                      WHERE resco_trackso_untdatadtls.unitkey_id = '$dvckey'
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY resco_trackso_untdatadtls.Trackso_Date DESC LIMIT 1,1";

                                                    //SELECT * FROM `resco_trackso_untdatadtls` where `unitkey_id`='a472bff768' Order By `Trackso_Date` DESC LIMIT 1,1 
                                                    $fetchpreveousrecordqry=mysqli_query($con,$fetchpreveousrecord);
                                                    $countpreveousrecord= mysqli_num_rows($fetchpreveousrecordqry);
                                                    if($countpreveousrecord > 0){
                                                      $fetchpreveousrecordsql =mysqli_fetch_object($fetchpreveousrecordqry);
                                                      $interval=$lastenergy - $fetchpreveousrecordsql->Daily_Energy;
                                                    }else{
                                                      //$fetchpreveousrecordsql="";
                                                      $interval="";
                                                    }

                                                    // end of Instant PR
                                                  // instant Pr
                                                  // $fetchsitekeyfromwms="SELECT resco_tracso_wms_master.orgn_site_key FROM `resco_tracso_wms_master`
                                                  //   WHERE resco_tracso_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key'
                                                  //   GROUP BY resco_tracso_wms_master.orgn_site_key";
                                                    $fetchsitekeyfromwms="SELECT * from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$fetchdevicekeyqry->site_key'";
                                                    $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                                                    $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);

                                                    if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                                      $solarisolationwmsdata="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                                      WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                                      AND DATE(resco_tracso_wms_master.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY Trackso_Date DESC LIMIT 1";
                                                      $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                                      $solarisolationdatawmssql=mysqli_fetch_object($solarisolationdatawmsqry);
                                                      $wsec=$solarisolationdatawmssql->Solar_Irradiation * 10 * 60;
                                                       $kwhm=$wsec/3600000;
                                                    }
                                                    else{
                                                      $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                                      WHERE site_key='$fetchdevicekeyqry->site_key'
                                                      AND `unit_category_name` ='Weather Monitoring'";
                                                      $fetchwmsqry=mysqli_query($con,$wmsunit);
                                                      $fetchwmssql =mysqli_fetch_object($fetchwmsqry);

                                                      $solarisolationdata="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                                      resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                                      WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                      ORDER BY Trackso_Date DESC LIMIT 1";
                                                      $solarisolationdataqry=mysqli_query($con,$solarisolationdata);
                                                      $solarisolationdatasql=mysqli_fetch_object($solarisolationdataqry);
                                                      $wsec=$solarisolationdatasql->Solar_Irradiation * 10 * 60;
                                                      $kwhm=$wsec/3600000;
                                                      
                                                    }

                                                    // End Instant Pr

                                                    // Day Pr
                                                    if($fetchdevicekeyqry->site_key == $fetchsitekeywmssql->orgn_site_key ){
                                                    $solarisolationwmsdataday="SELECT  SUM(Solar_Irradiation) as `total_irradiation`,Trackso_Date FROM resco_tracso_wms_master
                                                    WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                                    AND DATE(resco_tracso_wms_master.Trackso_Date) BETWEEN '$date' AND '$date'
                                                    ORDER BY Trackso_Date DESC";
                                                    $solarisolationwmsdatadayqry=mysqli_query($con,$solarisolationwmsdataday);
                                                    $solarisolationwmsdatadaysql=mysqli_fetch_object($solarisolationwmsdatadayqry);
                                                      $wsec2=$solarisolationwmsdatadaysql->total_irradiation * 10 * 60;
                                                      $kwhm2=$wsec2/3600000;
                                                  }
                                                  else{
                                                    $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                                    WHERE site_key='$fetchdevicekeyqry->site_key'
                                                    AND `unit_category_name` ='Weather Monitoring'";
                                                    $fetchwmsqry=mysqli_query($con,$wmsunit);
                                                    $fetchwmssql =mysqli_fetch_object($fetchwmsqry); 

                                                     $solarisolationdataday="SELECT SUM(resco_trackso_untdatadtls.Solar_Irradiation) as `total_irradiation`,
                                                  resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                                    WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date' AND '$date'
                                                    ORDER BY Trackso_Date DESC";
                                                    $solarisolationdatadayqry=mysqli_query($con,$solarisolationdataday);
                                                    $solarisolationdatadaysql=mysqli_fetch_object($solarisolationdatadayqry);
                                                    $wsec2=$solarisolationdatadaysql->total_irradiation * 10 * 60;
                                                    $kwhm2=$wsec2/3600000;
                                                    
                                                  }


                                                    //End of Day Pr
                                                    $plant_capacity = "SELECT `ac_capacity` as `total_capacity` FROM `resco_device_details` 
                                                      WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid' AND `device_key` = '$dkey' AND `category` = 'Inverter'";
                                                      $plantcapacitysql=mysqli_query($con,$plant_capacity);
                                                    $plantcapacityqry=mysqli_fetch_object($plantcapacitysql);

                                                    $instantpr=0;
                                                    $daypr=0;
                                                    //echo $count;
                                                    //echo $fetchlastrecordsql->Daily_Energy;
                                                         // echo $interval;
                                                         $instantpr = ($interval/($kwhm*$plantcapacityqry->total_capacity))*100;
                                                         //echo $lastenergy;
                                                         $daypr=($lastenergy/($kwhm2 * $plantcapacityqry->total_capacity)*100);
                                                         $sy=($lastenergy/$plantcapacityqry->total_capacity);
                                                         $cuf=($lastenergy/($plantcapacityqry->total_capacity*24)*100);
                                                
                                                    $suminstantpr =$suminstantpr + $instantpr;
                                                    $sumofdaypr=$sumofdaypr + $daypr;
                                                     
                                                    ?>
                                                    
                                                    <tr>
                                                        <td><?php echo $date; ?></td>
                                                        <td><?php echo $dkey; ?></td>
                                                        <td><?php echo $fetchunit->unit; ?></td>
                                                        <td><?php echo $plantcapacityqry->total_capacity; ?></td>
                                                        <td><?php echo number_format($instantpr,2); ?></td> 
                                                        <td><?php echo number_format($daypr,2); ?></td>  
                                                        <td><?php echo number_format($sy,2); ?></td>  
                                                        <td><?php echo number_format($cuf,2); ?></td>  

                                                        <!-- <td><?php if($difference != 365){
                                                                  echo number_format($daypr*$difference/$difference,2);
                                                                  }  ?></td> 
                                                        <td><?php echo number_format($daypr*$difference/$difference,2); ?></td> -->
                                                        <td><a href="viewdetailsunitpr.php?site_id=<?php echo $sitedetails->yid; ?>&p_id=<?php echo $sitedetails->xid;?>&unit_id=<?php echo $dkey;?>&site_key=<?php echo $fetchdevicekeyqry->site_key;?>&date1=<?php echo $date;?>&date2=<?php echo $date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>UNIT DETAILS</b></a></td> 
                                                      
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
