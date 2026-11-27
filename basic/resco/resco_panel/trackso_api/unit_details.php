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
      <title>RESCO Device View : Suryam Group</title>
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
                
            </div>
          </div>
          <div class="panel-heading" style="height: 40px;">
            <span>
                  <a href="all_site.php"><button class="btn btn-warning" style="font-weight: bold; float: right;margin-top: 30px;">Back to List</button></a>
                </span>
          </div> 
          <!-- /.row -->
          <div class="row" style="margin-top:25px;">
            <?php //if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
            <!-- Body Starts Here -->    
            <div class="tabbable-panel">
              <div class="tabbable-line">
                <ul class="nav nav-tabs tabtop">
                  <li class="active"><a href="#tab_default1" data-toggle="tab">UNITS</a></li>
                  <li> <a href="#tab_default2" data-toggle="tab">DETAILS</a></li>
                </ul>
                <div class="tab-content margin-tops">
                  <!-- /.row -->
                  <div class="tab-pane fade in active " id="tab_default1">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading">
                                  
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="maintain_table1">
                              <thead> 
                                <tr> 
                                  <th>SlNO</th>
                                  <th>Unit</th>
                                  <th>Unit Key</th>
                                  <th>Category</th>
                                  <th>Status</th>
                                  <!-- <th>E. Today (kWh)</th>
                                  <th>E. Total (MWh)</th> -->
                                  <th>Device Key</th>
                                  <th>Device Number</th>
                                </tr> 
                              </thead> 
                                <?php
                                $site_key = $_GET['site_key'];
                                $i =0;
                                $get_untdtls = mysqli_query($con, "SELECT * FROM `resco_tracso_unit` WHERE site_key='$site_key' ORDER BY unit_nm Asc");
                                while($fetch = mysqli_fetch_object($get_untdtls))
                                { 
                                  $i++;
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->unit_nm; ?></td>
                                    <td><?php echo $fetch->unit_key; ?></td>
                                    <td>
                                      <?php 
                                      // if($fetch->unit_category_name=='Derived'){ $btn='btn btn-default';}
                                      // else if($fetch->unit_category_name=='Meter'){ $btn='btn btn-primary';}
                                      // else if($fetch->unit_category_name=='Weather Monitoring'){ $btn='btn btn-info';}
                                      // else if($fetch->unit_category_name=='Inverter'){ $btn='btn btn-warning';}
                                      ?>
                                      <a href="units_data.php?site_key=<?php echo $site_key;?>&unit_key=<?php echo $fetch->unit_key;?>&category=<?php echo $fetch->unit_category_name;?>">
                                      <?php
                                      if($fetch->unit_category_name=='Derived'){
                                        echo "<span style='color:orange; font-weight: bold;'>Derived</span>";}
                                      if($fetch->unit_category_name=='Meter'){
                                       echo "<span style='color:#1a88e9; font-weight: bold;'>Meter</span>";}
                                      if($fetch->unit_category_name=='Weather Monitoring'){
                                      echo "<span style='color:#cb0aa4; font-weight: bold;'>WMS</span>";}
                                      if($fetch->unit_category_name=='Inverter'){
                                      echo "<span style='color:#6009c9; font-weight: bold;'>Inverter</span>";}
                                      ?>
                                      </a>
                                    </td>
                                    <td><?php echo $fetch->unit_status; ?></td>
                                    <!-- <td></td>
                                    <td></td> -->
                                    <td><?php echo $fetch->device_key; ?></td>
                                    <td><?php echo $fetch->device_phone_number; ?></td>
                                  </tr>
                                <?php 
                                }      
                                ?>
                              <tbody>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div> 
                  <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading">
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="maintain_table2">
                              <thead> 
                                <tr> 
                                  <th>SlNO</th>
                                  <th>Project</th>
                                  <th>SubProject</th>
                                  <th>CMC Value</th>
                                  <th>GST</th>
                                  <th>Basic</th>
                                  <th>GST Value</th>
                                  <th>CMC Per</th>
                                  <th>Billing Name</th>
                                  <th>Status</th>
                                  <th>Operations</th>
                                </tr> 
                              </thead> 
                              <tbody>

                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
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

    
