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

    <title>Inverter Alaram Report</title>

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
              searching:false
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
            <h4 class="page-header mark  alert-success p-3">Inverter Alaram Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
          <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>SITE NAME</b></label>
                          <select name="site_id" id="site_id" required class="form-control ">
                          <option value="">--All Sites--</option>
                          <?php
                          $pq = "SELECT site_name,site_key FROM resco_site"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->site_key==$_GET['site_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->site_key.'"'.$selected.'>'.$pgq->site_name.'</option>';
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
                  <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="inverteralaramreport.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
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

                      <form method="post" class="form-inline" action="inverter_alaram_pdfdownload.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="inverter_alaram_excelexport.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?> 
              </div>

              <!-- /.panel-heading -->
              <?php if(isset($_GET['date1'])){ ?>
              <div class="panel-body">
                <div class="table-responsive">
                            <table border="1px solid" class="table table-striped w-100" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                <th>Site Name</th>
                                <th>Site Key</th>
                                <th>Category</th>
                                <th>Details</th>
                                </thead>
                                <?php
                                  $site_id = $_GET['site_id'];
                                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                              
                                  if(isset($_GET['date1']) && $_GET['date1']!=''){
                                      $date1=$_GET['date1'];
                                      $date2=$_GET['date2'];
                                      $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                                  }else $dtstmt="WHERE 1=1";
                              
                                  if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                      $site_id=$_GET['site_id'];
                                      $site="WHERE site_key='$site_id'";
                                  }else $site="WHERE 1=1";
                                  
                      
                                  $sql2="SELECT DISTINCT site_key,site_name FROM resco_tracso_unit $site";
                                  $sites=mysqli_query($con,$sql2);
                                  $sitedetials =mysqli_fetch_object($sites);
                              
                                  $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                                  $units=mysqli_query($con,$sql3);
                                    $i=0;
                                    while($unitdetail =mysqli_fetch_object($units))
                                    {
                                    $i++;
                                    ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $sitedetials->site_name; ?></td>
                                    <td><?php echo $sitedetials->site_key; ?></td>
                                    <td><?php echo "INVERTER"; ?></td>
                                    <td>
                                        <table>
                                                <thead>
                                                <th><b>Unit Key</b></th>
                                                <th><b>Unit Name</b></th>
                                                <th>Trackso Date</th>
                                                <th>Plant Capacity(KWp)</th>
                                                <th>Engineer Name</th>
                                                <th>Inverter Capacity(KWp)</th>
                                                <th>Fault Code</th>
                                                <th>Description</th>
                                                <th>Troubleshooting</th>
                                                <!-- <th>HI TOMI</th> -->
                                                </thead>
                                                <tbody>
                                                <?php
                                                        $begin = new DateTime($date1);
                                                        $stop_date = date('Y-m-d', strtotime($date2 . '+1 day'));
                                                        $end = new DateTime($stop_date);
                                                        
                                                        $interval = DateInterval::createFromDateString('1 day');
                                                        $period = new DatePeriod($begin, $interval, $end);
                                                        
                                                        foreach ($period as $dt) {
                                                        $datecal= $dt->format("Y-m-d");
                                                            $sql = "SELECT resco_trackso_untdatadtls.Trackso_Date,resco_trackso_untdatadtls.unitkey_id,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Fault_Code,resco_tracso_unit.unit_nm,resco_site.capacity,resco_site.capacity,resco_site.owner FROM `resco_trackso_untdatadtls`
                                                        LEFT JOIN resco_tracso_unit ON resco_trackso_untdatadtls.unitkey_id = resco_tracso_unit.unit_key
                                                        LEFT JOIN resco_site  ON resco_tracso_unit.site_key = resco_site.site_key
                                                        WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$datecal' AND '$datecal' AND resco_trackso_untdatadtls.unitkey_id='$unitdetail->unit_key' ORDER BY Trackso_Date DESC LIMIT 1";
                                                    
                                                        $result=mysqli_query($con,$sql);
                                                        $c=0;
                                                        while($unitdatadetails =mysqli_fetch_object($result))
                                                        {
                                                        $c++;
                                                    ?>
                                                    <tr>
                                                    <td><?php echo $unitdatadetails->unitkey_id;?></td>
                                                    <td><?php echo $unitdatadetails->unit_nm;?></td>
                                                    <td><?php echo $unitdatadetails->Trackso_Date; ?></td>
                                                    <td><?php echo $unitdatadetails->capacity; ?></td>
                                                    <td><?php echo $unitdatadetails->owner; ?></td>
                                                    <td><?php echo $unitdatadetails->Output_Active_Power; ?></td>
                                                    <td><?php echo $unitdatadetails->Fault_Code; ?></td>
                                                    <td></td>
                                                    <td></td>
                                                    <!-- <td></td> -->
                                                        </tr>
                                                        <?php } ?>
                                                        <?php } ?>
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
