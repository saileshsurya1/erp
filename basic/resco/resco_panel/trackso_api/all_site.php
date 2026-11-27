
<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('function_api.php');
error_reporting(E_ERROR | E_PARSE);
?>
<?php
$token_dta= track_login();
$token=json_decode($token_dta);
$_SESSION['token'] = $token->auth_token;
$token1 = $token->auth_token;
$page=1;
$per=10;
$api_key="079B9546B8328014ECA25BDC04B99B88021267BF";
$url = 'https://integrationsapi.trackso.in/integrations/v1/sites?page='.$page.'&per='.$per;     
/* Init cURL resource */
$ch = curl_init($url);
$headers = [];
$headers[] = 'Content-Type:application/json';
$token = $token1;
$headers[] = "X-API-Key:".$api_key;
$headers[] = "X-Auth-Token:".$token;
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$resultset= curl_exec($ch);
curl_close($ch);
$resultset = json_decode($resultset, true);
$totalcount = $resultset['total_count'];
foreach($resultset['sites'] as $key){ 
  $sts=$key['status'];
  $sitekey=$key['site_key']; 
 $updt_dtls = mysqli_query($con, "UPDATE `resco_site` SET `site_status`='$sts' WHERE `site_key`='$sitekey'"); 

}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RESCO Site View : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="../../../images/favicon.png" />
    <!-- Data tables-->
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
    <!-- // -->
    <!-- Custom CSS -->
    <link href="../../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
  <script>
    $(document).ready(function() { 
      startclock ();
    })
  </script>
  <script>
      
          $(document).ready(function () {
            $('#maintain_table tfoot th').each(function () {
                var title = $(this).text();
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });
        
            // DataTable
            var table = $('#maintain_table').DataTable({
                  dom: 'lBfrtip',
                        scrollY: 400,
                        scrollX: true,
                        buttons: [
                        {extend: 'copy'},
                        {extend: 'csv'},
                        {extend: 'excel'},
                        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A2'},
                        {extend: 'print',
                            customize: function(win) {
                                $(win.document.body).addClass('white-bg');
                                $(win.document.body).css('font-size', '10px');
                                $(win.document.body).find('table')
                                        .addClass('compact')
                                        .css('font-size', 'inherit');
                    }
                      }
                  ],
                initComplete: function () {
                    this.api()
                        .columns()
                        .every(function () {
                            var that = this;
        
                            $('input', this.footer()).on('keyup change clear', function () {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });
                        });
                },
            });
        });
  </script>
  <style>
    tfoot input {
      width: 100%;
      padding: 3px;
      box-sizing: border-box;
  }
  </style>

  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../../../header.php'); // include Header Portion ?>
        <?php require_once('../../../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Device Details</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
          <!-- <span>
            <button onClick='javascript:history.go(-1)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
          </span> -->
          <!-- Body Starts Here -->    
          <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
     
          <div class="col-lg-12">
            <div class="panel panel-default">
              <!-- /.panel-heading -->
            <div class="panel-body">
              <div class="table-responsive">
                <table class="table table-striped" id="maintain_table">
                  <thead> 
                    <tr> 
                      <th>Name </th>
                      <th>Alarms </th>
                      <th>Size </th>
                      <th>Communication Status </th>
                      <th>Site Key </th>
                      <th>Owner Name</th>
                      <th>Owner Number</th>
                      <th>Coordinates</th>
                      <!-- <th>Description</th> -->
                      <th>E Today </th>
                      <th>OAP </th>
                      <th>PR</th>
                      <th>SY</th>
                      <th>CUF</th>
                      <th>Irradiation </th>
                      <th>Insolation </th>
                    </tr> 
                  </thead> 
                  <tbody>
                    <?php
                    $get_sitdtls = mysqli_query($con, "SELECT * FROM `resco_site` ORDER BY site_name");
                    $i=0;
                    if (mysqli_num_rows($get_sitdtls) > 0) {
                      while ($fetch = mysqli_fetch_object($get_sitdtls)) {
                        $i++;
                                $token_dta= track_login();
                                $token=json_decode($token_dta);
                                $_SESSION['token'] = $token->auth_token;
                                $token1 = $token->auth_token;
                                $url = 'https://integrationsapi.trackso.in/integrations/v1/site_data';
                                $timestamp=strtotime(date('Y-m-d h:i:s'));
                                $from = strtotime("today", $timestamp);
                                $to   = strtotime("tomorrow", $from) - 1;
          
                                $data1='{"sites":{"'.$fetch->site_key.'":{"Daily Energy":"last","Output Active Power":"avg","Performance Ratio":"avg","Specific Yield":"last","CUF":"last","Solar Irradiation":"last","Solar Insolation":"last"}},"from":'.$from.',"to":'.$to.',"time_grouping":"day"}';

                                $ch = curl_init($url);
                                curl_setopt($ch, CURLOPT_POSTFIELDS, $data1);
                                
                                $headers = [];
                                $headers[] = 'Content-Type:application/json';
                                $token = $token1;
                                $headers[] = "X-API-Key:".$api_key;
                                $headers[] = "X-Auth-Token:".$token;
                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                $resultset= curl_exec($ch);
                                curl_close($ch);
                                //$resultset = json_decode($resultset, true);
                                //echo "<pre>";
                               // print_r($resultset);exit;
                               $data_arr= json_decode($resultset,true);
                               //print_r($data_arr);exit;
                               $site_key=$fetch->site_key;
                               $alldata=$data_arr[$site_key];
                               //print_r($alldata) ;exit;

                               $energy_today='--';
                               $oap='--';
                               $pr='--';
                               $sy='--';
                               $cuf='--';
                               $solar_irradiation='--';
                               $solar_insolation='--';
                               if(isset($alldata))
                               {
                               foreach($alldata['data'] as $val)
                                   {
   
                                       if(isset($val['value']) && $val['parameter_name'] =="Energy")
                                       {
                                         $energy_today=round($val['value'],2);
                                       }
                                       if(isset($val['value']) && $val['parameter_name'] =="Output Active Power")
                                       {
                                         $oap=round($val['value'],2);
                                       }
                                       if(isset($val['value']) && $val['parameter_name'] =="Performance Ratio")
                                       {
                                         $pr=round($val['value'],2);
                                       }
                                       if(isset($val['value']) && $val['parameter_name'] =="Specific Yield")
                                       {
                                         $sy=round($val['value'],2);
                                       }
                                       if(isset($val['value']) && $val['parameter_name'] =="CUF")
                                       {
                                         $cuf=round($val['value'],2);
                                       }
                                      //  if(isset($val['value']) && $val['parameter_name'] =="Solar Irradiation")
                                      //  {
                                      //    $solar_irradiation=round($val['value'],2);
                                      //  }
                                      //   if(isset($val['value']) && $val['parameter_name'] =="Solar Insolation")
                                      //  {
                                      //  $solar_insolation=round($val['value'],2);
                                      //  }
                                 } 
                               }
                        ?>
                        <tr>
                          <td><a href="unit_details.php?site_key=<?php echo $fetch->site_key;?>"><?php echo $fetch->site_name?></a></td>
                          <td>--</td>
                          <td><?php echo $fetch->capacity .' Kw'?></td>
                          <td>
                            <?php 
                            if($fetch->site_status=='Active'){ $btn='btn btn-success';}
                            else if($fetch->site_status=='Inactive'){ $btn='btn btn-danger';}
                            else if($fetch->site_status=='Partially Active'){ $btn='btn btn-warning';}
                            else if($fetch->site_status=='Partial-ERR'){ $btn='btn btn-warning';}
                            else if($fetch->site_status=='On-ERR'){ $btn='btn btn-warning';}
                            ?>
                            <span class="<?php echo $btn; ?>" >
                              <?php 
                              if($fetch->site_status=='Active'){
                                echo 'Online'; }
                              if($fetch->site_status=='Inactive'){
                                echo 'Offline';}
                              if($fetch->site_status=='Partially Active'){
                                echo 'Partial-ERR';}
                              if($fetch->site_status=='Partial-ERR'){
                                echo 'Partial';}
                              if($fetch->site_status=='On-ERR'){
                                echo 'On-ERR';}
                                ?>
                            </span>
                          </td>
                          <td><?php echo $fetch->site_key;?></td>
                          <td><?php echo $fetch->owner;?></td>
                          <td><?php echo $fetch->owner_no;?></td>
                          <td><?php echo $fetch->coordinates;?></td>
                          <td><?php echo $energy_today; ?></td>
                          <td><?php echo $oap; ?></td>
                          <td><?php echo $pr; ?></td>
                          <td><?php echo $sy; ?></td>
                          <td><?php echo $cuf; ?></td>
                              
                          <?php 
                           $fetchsitekey="SELECT resco_trackso_untdatadtls.unitkey_id,resco_tracso_unit.site_key  FROM `resco_trackso_untdatadtls`
                           LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_trackso_untdatadtls.unitkey_id
                           WHERE resco_tracso_unit.unit_category_name='Weather Monitoring'
                           AND resco_tracso_unit.site_key = '$fetch->site_key'
                           GROUP BY resco_tracso_unit.site_key";
                          $fetchsitekeyqry=mysqli_query($con,$fetchsitekey);
                          $fetchsitekeysql =mysqli_fetch_object($fetchsitekeyqry);

                          $fetchsitekeyfromwms="SELECT resco_tracso_wms_master.orgn_site_key FROM `resco_tracso_wms_master`
                          WHERE resco_tracso_wms_master.orgn_site_key='$fetch->site_key'
                          GROUP BY resco_tracso_wms_master.orgn_site_key";
                          $fetchsitekeywmsqry=mysqli_query($con,$fetchsitekeyfromwms);
                          $fetchsitekeywmssql =mysqli_fetch_object($fetchsitekeywmsqry);

                                  $solarisolationdata="SELECT resco_trackso_untdatadtls.Solar_Irradiation,resco_trackso_untdatadtls.Module_Temperature FROM resco_trackso_untdatadtls
                                  WHERE resco_trackso_untdatadtls.unitkey_id='$fetchsitekeysql->unitkey_id' 
                                  ORDER BY Trackso_Date DESC LIMIT 1";
                                  $solarisolationdataqry=mysqli_query($con,$solarisolationdata);
                                  $solarisolationdatasql=mysqli_fetch_object($solarisolationdataqry);
                                
                              
                                  $solarisolationwmsdata="SELECT Solar_Irradiation,Module_Temperature FROM resco_tracso_wms_master
                                  WHERE resco_tracso_wms_master.orgn_site_key='$fetchsitekeywmssql->orgn_site_key' 
                                  ORDER BY Trackso_Date DESC LIMIT 1";
                                  $solarisolationdatawmsqry=mysqli_query($con,$solarisolationwmsdata);
                                  $solarisolationdatawmssql=mysqli_fetch_object($solarisolationdatawmsqry);
                                            
                          ?>
                          <?php
                           if($fetchsitekeysql->unitkey_id != ""){ 
                            ?>
                            <td><?php echo $solarisolationdatasql->Solar_Irradiation; ?></td>
                            <td><?php echo $solarisolationdatasql->Module_Temperature; ?></td>
                          <?php 
                             } 
                         ?>
                          <?php if($fetchsitekeysql->unitkey_id == ""){ ?>
                            <td><?php echo $solarisolationdatawmssql->Solar_Irradiation; ?></td>
                            <td><?php echo $solarisolationdatawmssql->Module_Temperature; ?></td>
                          <?php  } ?>
                          
                        </tr>
                        <?php
                      
                      }
                    }
                    ?>
                  </tbody>
                      <tfoot>
                        <tr>
                        <th>Name </th>
                        <th>Alarms </th>
                        <th>Size </th>
                        <th>Communication Status </th>
                        <th>Site Key </th>
                        <th>Owner Name</th>
                        <th>Owner Number</th>
                        <th>Coordinates</th>
                        <th>E Today </th>
                        <th>OAP </th>
                        <th>PR</th>
                        <th>SY</th>
                        <th>CUF</th>
                        <th>Irradiation </th>
                        <th>Insolation </th>
                        </tr>
                    </tfoot>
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
    <?php require_once('../../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../../js/startmin.js"></script>
  </body>
</html>

<script type="text/javascript">
function showCategoryDetail()
{
  alert();
}
</script>

