<?php
  require_once('../../auth.php');
  require_once('../../config.php');
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO device Data Details : Suryam Group</title>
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
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- <script src="multiselect/jquery.multiselect.js"></script>
      <link rel="stylesheet" href="multiselect/jquery.multiselect.css"> -->
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>

      <script>
        $(document).ready(function() {
          $('#maintain_table1,#maintain_table2,#maintain_table3').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              
              "bDestroy": true
          });
        });
      </script>
      <style>
        @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
      .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
      .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
      .content-quality{float:left;width:193px;}
      .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
      .content-quality p span{display:block;}
      .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
      .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
      .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
      .tabtop .active a:hover{color:#fff !important;}
      .tabtop .active a{background-color:#5cb85c !important;color:#FFF !important;}
      .margin-tops{margin-top:30px;}
      .tabtop li a:last-child{padding:10px 22px;}
      .thbada{padding:10px 28px !important;}
      section p{font-family:'Lato', sans-serif;}
      .margin-tops4{margin-top:20px;}
      .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
      .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
      .services a:hover{color:#000;}
      .services h1{margin-top:0px !important;}
      .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
      </style>
      <script>
        $(function(){
          $('#datepicker1, #datepicker2').datetimepicker({
            format:'YYYY-MM-DD',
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
                  <h4 class="page-header"><?php if(isset($_GET['category'])){ echo "DEVICE DETAILS OF ".$_GET['category']; } else{ echo "DEVICE DETAILS";}?></h4>
              </div>
              <div class="col-lg-12">
                <button onclick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold; float: right;">Back to List</button>
              </div>
            </div>
            <!-- /.row -->
            <div class="row">
              <?php
                //$result = mysqli_query($con, "SELECT * FROM `resco_device_details` WHERE `id`='".$_GET['dev_det_id']."' ");
                $result = mysqli_query($con, "SELECT x.*, trim(device_key), y.pname, z.spname, a.fullname FROM `resco_device_details` x 
                    LEFT JOIN prj_project y ON x.project = y.id 
                    LEFT JOIN prj_subproject z ON x.sub_project = z.id 
                    LEFT JOIN mstr_emp a ON x.created_by = a.id WHERE x.status ='1' AND x.`id`='".$_GET['dev_det_id']."'");
                if(mysqli_num_rows($result)>0)
                {
                  while($fetch=mysqli_fetch_object($result))
                  {
                    // echo "<pre>";
                    // print_r($fetch);
                    if ($_GET['category']=='Inverter') 
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Sub Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Billing Milestone:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unit?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Category:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->category?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Name:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_name?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Unit Key:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand Model:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand_model?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Panel Brand:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->panel_brand?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Panel Model:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->panel_model?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">DC Capacity:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->dc_capacity?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">AC Capacity:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->ac_capacity?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Panel Count:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->panel_count?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Tags:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->tags?>" readonly>
                        </div>
                      </div>
                      <?php
                    }

                    if ($_GET['category']=='WMS') 
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Sub Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Billing Milestone:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unit?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Category:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->category?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Name:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_name?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Unit Key:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand Model:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand_model?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Tags:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->tags?>" readonly>
                        </div>
                      </div>
                      <?php
                    }

                    if ($_GET['category']=='Meter') 
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->pname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Sub Project:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->spname;?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Billing Milestone:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->unit?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Category:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->category?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Device Name:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_name?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Unit Key:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Brand Model:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->brand_model?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational Start Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_start_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Hour:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_hr?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Operational End Minute:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->operational_end_min?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Meter Type:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->meter_type?>" readonly>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="device_name">Tags:</label>
                          <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->tags?>" readonly>
                        </div>
                      </div>
                      <?php
                    }

                  }
                }
              ?>
            </div> 
        </div>
        <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <script type="text/javascript">
        $(function(){    
        $("#org").chosen();
        });
      </script>
  </body>
</html>

    
