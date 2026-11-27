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

    <title>Details View With Unit Wise</title>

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
            <h4 class="page-header mark  alert-success p-3">Details View With Unit Wise</h4>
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
                                  $site_key = $_GET['site_key'];
                                  $unit_id = $_GET['unit_id'];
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
                                  
                      
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = $p_id AND x.ptype='resco'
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
                                            WHERE resco_device_details.project= '$p_id' AND resco_device_details.sub_project = '$site_id'
                                             AND resco_device_details.status = '1' ORDER BY resco_device_details.id DESC";
                                            $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                            $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                                            $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                                            WHERE `project`='$p_id' AND `sub_project` = '$site_id'  AND `category` = 'Inverter'");
                                            $invertercapacityqry=mysqli_fetch_object($inverter_capacity);
                                                ?>
                                            <td><span style="color:green;"><b><?php echo $site_key; ?></b></span> </td>  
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
                                                                <th>Daily Energy</th>
                                                                
                                                            </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php


                                                                


                                                    $fetchlastrecord="SELECT resco_trackso_untdatadtls.id,resco_trackso_untdatadtls.Daily_Energy,
                                                    resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key,
                                                    resco_trackso_untdatadtls.Trackso_Date,resco_tracso_unit.unit_key,resco_tracso_unit.unit_nm  FROM `resco_trackso_untdatadtls`
                                                    LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                                                    WHERE resco_trackso_untdatadtls.unitkey_id = '$unit_id'
                                                    AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'
                                                    ORDER BY resco_trackso_untdatadtls.Trackso_Date";
                                                    

                                                    $fetchlastrecordqry=mysqli_query($con,$fetchlastrecord);
                                                    $fetchlastrecordsql=mysqli_fetch_all($fetchlastrecordqry,MYSQLI_ASSOC);
                                                    

                                                    ?>
                                                    <?php 
                                                        $c=0;
                                                        foreach($fetchlastrecordsql as $fetchunitdata){

                                                  $fetchsitekeyfromwms="SELECT * from resco_wms_master  WHERE resco_wms_master.orgn_site_key='$site_key'";
                                                    $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                                                    $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);
                                                       //echo $fetchsitekeywmssql->orgn_site_key;
                                                    if($fetchsitekeywmssql->orgn_site_key == $site_key ){
                                                      $solarisolationwmsdata="SELECT Solar_Irradiation,Module_Temperature,Trackso_Date FROM resco_tracso_wms_master
                                                      WHERE resco_tracso_wms_master.orgn_site_key='$site_key' 
                                                      AND DATE(resco_tracso_wms_master.Trackso_Date) BETWEEN '$date1' AND '$date2'
                                                      ORDER BY Trackso_Date";
                                                      $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                                      //$solarisolationdatawmssql=mysqli_fetch_object($solarisolationdatawmsqry);
                                                      $solarisolationdatawmssql=mysqli_fetch_all($solarisolationdatawmsqry,MYSQLI_ASSOC);
                                                      
                                                    }
                                                    else{
                                                      $wmsunit="SELECT unit_key FROM `resco_tracso_unit`
                                                      WHERE site_key='$site_key'
                                                      AND `unit_category_name` ='Weather Monitoring'";
                                                      $fetchwmsqry=mysqli_query($con,$wmsunit);
                                                      $fetchwmssql =mysqli_fetch_object($fetchwmsqry);

                                                    $solarisolationwmsdata="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature,
                                                    resco_trackso_untdatadtls.Trackso_Date FROM resco_trackso_untdatadtls
                                                      WHERE resco_trackso_untdatadtls.unitkey_id='$fetchwmssql->unit_key' 
                                                      AND DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'
                                                      ORDER BY Trackso_Date";
                                                      $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                                      $solarisolationdatawmssql=mysqli_fetch_all($solarisolationdatawmsqry,MYSQLI_ASSOC);
                                                    }
                                                        
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $fetchunitdata['Trackso_Date']; ?></td>
                                                        <td><?php echo $fetchunitdata['unit_key']; ?></td>
                                                        <td><?php echo $fetchunitdata['unit_nm'];?></td> 
                                                        <td><?php echo $fetchunitdata['Daily_Energy']; ?></td> 

                                                    </tr>
                                                    <?php $c++; } ?>
                                                    <td>
                                                                <table class="table-bordered">
                                                                    <thead>
                                                                            <tr>
                                                                                <th>Sl</th>
                                                                                <th>Trackso Date</th>
                                                                                <th>Solar Irrdiation</th>
                                                                                <th>Module Temperature</th>
                                                                            </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php 
                                                                    $d=0;
                                                                    // while($solarisolationdatawmssql2 =mysqli_fetch_all($solarisolationdatawmsqry,MYSQLI_ASSOC))
                                                                    //     print_r($solarisolationdatawmssql2);
                                                                    // {
                                                                    foreach($solarisolationdatawmssql as $wmsdata){
                                                                        $d++;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $d; ?></td>
                                                                        <td><?php echo $wmsdata['Trackso_Date']; ?></td>
                                                                        <td><?php echo $wmsdata['Solar_Irradiation']; ?></td>
                                                                        <td><?php echo $wmsdata['Module_Temperature'] ;?></td>
                                                                    </tr>

                                                        
                                                                    <?php
                                                                    }                                                     
                                                                    ?> 
                                                                        
                                                                            
                                                                    </tbody>
                                                                </table>
                                                    </td>
                                               
                                                    <?php
                                             
                                          
                                          ?>
                               
                                         
                                          <?php
                                                }                                                 
                                          ?> 
                                                        
                                                            
                                                    </tbody>
                                                </table>
                                            </td>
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
