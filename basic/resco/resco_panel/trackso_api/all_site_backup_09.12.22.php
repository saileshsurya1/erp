<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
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
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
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
          <?php require_once('../../../header.php'); // include Header Portion ?>
          <?php require_once('../../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Device Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <span>
              <button onClick='javascript:history.go(-1)' class="btn btn-warning" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
            </span>
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
        <!--     <div class="col-lg-12" style="margin-bottom: 20px;">
              <div class="col-lg-4">
                <label for="project">Project:</label> 
                <?php 
                // $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                // $f_prj_name = mysqli_fetch_object($prj_name);
                // echo $f_prj_name->pname;
                ?>
              </div>
              <div class="col-lg-4">
                <label for="sub_project">Sub Project:</label> 
                <?php 
                // $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                // $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                // echo $f_subprj_name->spname;
                 ?>
              </div>
              <div class="col-lg-4">
                <label for="sub_project">Billing Milestone:</label> 
                <?php //echo $unit; ?>
              </div>
            </div> -->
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
                        <th>E Today </th>
                        <th>OAP </th>
                        <th>PR</th>
                        <th>SY</th>
                        <th>CUF</th>
                        <th>Irradiation </th>
                        <th>Insolation </th>
                        <th>Actions </th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                      $get_sitdtls = mysqli_query($con, "SELECT * FROM `resco_site` ORDER BY site_name");
                      $i=0;
                      if (mysqli_num_rows($get_sitdtls) > 0) {
                        while ($fetch = mysqli_fetch_object($get_sitdtls)) {
                          $i++;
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
                                  ?>
                              </span>
                            </td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                          </tr>
                          <?php
                        }
                      }
                      

                        if(isset($data))
                        {
                          foreach($data->sites as $fetch)
                          {
                            
                            echo $page; 
                            //echo $per;
                            $ss = $fetch->coordinates;
                            $coordinates = implode(',', $ss);
                            //$sql = mysqli_query($con, "INSERT INTO `resco_site`(`site_name`, `site_key`, `capacity`, `owner`, `owner_no`, `type`, `coordinates`, `latitude`, `longitude`, `description`, `site_status`, `status`) VALUES ('$fetch->name', '$fetch->site_key', '$fetch->site_capacity', '$fetch->owner', '$fetch->phone_number', '$fetch->type', '$coordinates', '', '', '$fetch->description', '$fetch->status', '1')");

                              //echo $totl_cunt;
                              //echo $fetch->total_count; exit;
                              // $timestamp=strtotime(date('Y-m-d h:i:s'));
                              // $from = strtotime("today", $timestamp);
                              // $to   = strtotime("tomorrow", $from) - 1;

                              // $datareq='{ "units":{
                              //         "'.$fetch->unit_key.'": [
                              //         "Daily Energy", "Total Energy"
                              //         ]},
                              //         "from":'.$from.',
                              //         "to":'.$to.'
                              //         }';
                              // $resp= all_unit_data($_SESSION['token'],$datareq);
                              // $datares=json_decode($resp);
                              // $unit_key=$fetch->unit_key; 

                              // $energy_today='--';
                              // $total_energy='--';
                              // if(isset($datares->$unit_key))
                              // {
                              //   $alldata=$datares->$unit_key;
                              //   foreach($alldata->data as $val)
                              //     {
                              //        if(isset($val->value) && $val->parameter_name =="Daily Energy")
                              //         {
                              //           $energy_today=round($val->value,2);
                              //         }
                              //         if(isset($val->value) && $val->parameter_name =="Total Energy")
                              //         {
                              //           $total_energy=round($val->value,2);
                              //         }
                              //     }
                              // }       
                              // if($fetch->status=='Active'){ $btn='btn btn-success';}
                              //   else if($fetch->status=='Inactive'){ $btn='btn btn-danger';}
                              //   else if($fetch->status=='Derived'){ $btn='btn btn-primary';}
                              //   else if($fetch->status=='Expired'){ $btn='btn btn-default';}
                              //   else if($fetch->status=='On-ERR'){ $btn='btn btn-warning';}
                            ?>
                            
                          <?php 
                            //$i++; 
                          }
                          
                        } 
                      //}
                      

                      ?>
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
