<?php 

   require_once('../../auth.php');

   require_once('../../config.php'); 

   $date=date('Y-m-d');

   ?>

<!DOCTYPE html>

<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Stock Report : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <!-- Social Buttons CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/lightbox.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
    <!-- ----------------------dashboard_menu 19/06/2023-------------------->
    <link href="<?php echo SITE_URL; ?>/basic/css/dashboard_menu.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
    <!-- image rotate and zoom in zoom out -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <!-- ----------------------DataTables CSS Deenabandhu-------------------->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
    <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/dataTables.responsive.css" rel="stylesheet">
    <!-- -----------------End DataTables CSS Deenabandhu----------------------->
    <!-- DataTables Responsive CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/dataTables/custom-pagination.css" rel="stylesheet"> 
    <!-- End DataTables Responsive CSS -->
    <!-----End Datepicker-------->
    <!-- jQuery -->
    <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" />
    <!-----countryCode CDN-------->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
    <!-----End countryCode CDN-------->
    <!-- select2 CDN-->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!--End select2 CDN-->
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <!-------------Clock----------->
    <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!------------End Clock---------->
    <!------------ISOTOPE---------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>

        
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>



    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      $(function () {
        $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
      });
    </script>

    <style type="text/css">

      .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
      }

      .table_column_filter{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
      }

      .table_column_filter.open{
        display:block;
      }

      #listing_tableID th.actv,
      #listing_tableID td.actv {
        display: table-cell;

      }

      .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
      }
      .table_column_filter .toggles span {
        font-size: 12px;
      }

      #listing_tableID thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
      }

    </style>

  <script>
    function showWith(str) {
      if (str.length == 0) {
        document.getElementById("txtWith").innerHTML = "";
        return;
      } else {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            document.getElementById("txtWith").innerHTML = this.responseText;
          }
        }
        xmlhttp.open("GET", "getwith.php?q="+str, true);
        xmlhttp.send();
      }
    }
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
        <section class="top-sec">
          
            <div class="panel-heading clearfix p-0 bg-info">
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Store Stock Transaction Report </h5>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                <div class="list_icon text-right mr-1 ">
                  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                  </div>
              </div>
            </div>

          <div class="row">
            <!-- Body Starts Here -->  
            <form action="" method="get">
              <div class="col-lg-12">
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="orgntn">Organisation</label>
                    <select id="orgntn" name="org_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                      <option value="">Select Organisation</option>
                      <?php
                        $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                        while ($rorg = mysqli_fetch_object($qryorg)) { 
                          $sel = (isset($_GET['org_id']) && $_GET['org_id'] == $rorg->id) ? "selected" : '' ;
                          echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="godown">Godown</label>
                    <select name="godown_id" id="godown_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                      <option value="">Select Godown</option>
                      <?php
                        $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                        while ($rorg = mysqli_fetch_object($qryorg)) { 
                          $sel = (isset($_GET['godown_id']) && $_GET['godown_id'] == $rorg->id) ? "selected" : '' ;
                          echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->inventory_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="godown">Material</label>
                    <select name="material_id" id="material_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                      <option value="">Select Material</option>
                      <?php
                        $qryorg = mysqli_query($con,"SELECT * FROM prj_material WHERE status = '1' ");
                        while ($rorg = mysqli_fetch_object($qryorg)) { 
                          $sel = (isset($_GET['material_id']) && $_GET['material_id'] == $rorg->id) ? "selected" : '' ;
                          echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->material_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="godown">Transaction category</label>
                    <select name="transac_cat" id="transac_cat" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                      <option value="">Select Transaction category</option>
                      <?php
                        $qryorg = mysqli_query($con,"SELECT distinct transac_category FROM prj_store_material_transaction_svp ");
                        while ($rorg = mysqli_fetch_object($qryorg)) { 
                          $sel = (isset($_GET['transac_cat']) && $_GET['transac_cat'] == $rorg->transac_category) ? "selected" : '' ;
                          echo "<option value='". $rorg->transac_category."' ".$sel.">" . $rorg->transac_category."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <!--
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="orgntn">Transaction with Organisation</label>
                    <select id="orgntn2" name="with_org_id" data-live-search="true" data-live-search-style="startsWith" class="selectpicker form-control">
                      <option value="">Select Organisation</option>
                      <?php
                        $qryorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status = '1' ");
                        while ($rorg = mysqli_fetch_object($qryorg)) { 
                          $sel = (isset($_GET['with_org_id']) && $_GET['with_org_id'] == $rorg->id) ? "selected" : '' ;
                          echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="godown">Transaction With Type</label>
                    <select name="transac_withType" id="" class="form-control" onclick="showWith(this.value)" onchange="showWith(this.value)">
                      <option value="">Select MaTransaction With Typeterial</option>
                      <option value="Godown">Godown</option>
                      <option value="Vendor">Vendor</option>
                      <option value="Supplier">Supplier</option>
                      <option value="NA">NA</option>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group" id="txtWith"  >
                    <label for="godown">Transaction With</label>
                    <select name="transac_with" id="transac_with" class=" form-control">
                      <option value="">Select Transaction With</option>
                      <?php
                        if(isset($_GET['transac_withType']) && $_GET['transac_withType'] == "Godown"){
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['transac_with']) && $_GET['transac_with'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->inventory_name."</option>";
                          }
                        }
                        if(isset($_GET['transac_withType']) && $_GET['transac_withType'] == "Vendor"){
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['transac_with']) && $_GET['transac_with'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->vendor_name."</option>";
                          }
                        }
                        if(isset($_GET['transac_withType']) && $_GET['transac_withType'] == "Supplier"){
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_supplier WHERE status = '1' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { 
                            $sel = (isset($_GET['transac_with']) && $_GET['transac_with'] == $rorg->id) ? "selected" : '' ;
                            echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->supplier_name."</option>";
                          }
                        }
                        if(isset($_GET['transac_withType']) && $_GET['transac_withType'] == "NA"){
                          echo "<option value='NA'>NA</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                -->

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="godown">Transaction Type</label>
                    <select name="transac_type" id="transac_type" class="form-control">
                      <option value="">All</option>
                      <option value="Received" <?php echo isset($_GET['transac_type']) && $_GET['transac_type'] == "Received" ? "selected" : '' ; ?>>Received</option>
                      <option value="Issued" <?php echo isset($_GET['transac_type']) && $_GET['transac_type'] == "Issued" ? "selected" : '' ; ?>>Issued</option>
                    </select>
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group"> 
                    <label for="frm_dt">From Date</label>
                    <input type="date" class="form-control" name="from_dt" id="from_dt" required value="<?php if(!isset($_GET['from_dt'])){echo date('Y-m-d', strtotime('-30 day', strtotime($date)));}else{echo $_GET['from_dt'];} ?>">
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group"> 
                    <label for="to_dt">To Date</label>
                    <input type="date" class="form-control" name="to_dt" id="to_dt" required value="<?php echo $date; ?>">
                  </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="text-right mt-4 mb-1">
                    <button type="submit" class="btn btn-success" name="search">Search</button>
                    <a href="store_transac_report.php"><button type="button" class="btn btn-primary" name="refresh">Refresh</button></a>
                    <a href="store_stock_report.php"><button type="button" class="btn btn-info" >Go Back</button></a>
                  </div>
                </div>

              </div>

            </form>

            <?php

              $whereCond='1=1';
              
              $frmDt = isset($_GET['from_dt']) ? $_GET['from_dt'] : date('Y-m-d', strtotime('-30 day', strtotime($date)));
              $toDt = isset($_GET['to_dt']) ? $_GET['to_dt'] : $date;

              if(isset($_GET['org_id']) && $_GET['org_id'] !=''){
                $whereCond .= " AND transac_organisation='".$_GET['org_id']."'";
              }
              if(isset($_GET['godown_id']) && $_GET['godown_id'] !=''){
                $whereCond .= " AND transac_store='".$_GET['godown_id']."'";
              }
              if(isset($_GET['material_id']) && $_GET['material_id'] !=''){
                $whereCond .= " AND transac_material='".$_GET['material_id']."'";
              }
              if(isset($_GET['transac_cat']) && $_GET['transac_cat'] !=''){
                $whereCond .= " AND transac_category='".$_GET['transac_cat']."'";
              }
              if(isset($_GET['transac_type']) && $_GET['transac_type'] !=''){
                if($_GET['transac_type'] == "Received"){
                  $whereCond .= " AND transac_receivedQty != '0'";
                }
                else{
                  $whereCond .= " AND transac_issuedQty != '0'";
                }
              }

              $whereCond .= " AND transac_date >= '".$frmDt."'";
              $whereCond .= " AND transac_date <= '".$toDt."'";

            ?>

            <div class="clearfix"></div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="col-lg-1 col-md-2 col-sm-2 col-xs-12">
                <div class="num_rows">
                  <!--Show Numbers Of Rows -->
                  <select class="form-control" name="state" id="maxRows">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="5000">Show ALL Rows</option>
                  </select>
                </div>
              </div>

              <div class="col-lg-9  col-md-6 col-sm-5 col-xs-0"></div>

              <div class="col-lg-2 col-md-4 col-sm-5 col-xs-12">
                <div class="float-right form-group input-group">
                  <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                  <span class="input-group-btn">
                    <i class="fa-duotone fa-magnifying-glass"></i>
                  </span>
                  <span>
                    <div class="dropdown">
                      <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                      </span>
                      <div class="table_column_filter">
                        <div class="toggles">
                          <label>
                            <input type="checkbox" value="all" >
                            <span>All</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </span>
                </div>
              </div>

            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                  
                  <thead class="bg-dark">
                    <tr>
                      <th>#</th>
                      <th>Matarial</th>
                      <th>Main Transaction Project</th>
                      <th>Main Transaction Sub Project</th>
                      <th>Main Transaction Organisation</th>
                      <th>Main Transaction Godown</th>
                      <th>Transaction With Project</th>
                      <th>Transaction With Sub Project</th>
                      <th>Transaction With Organisation</th>
                      <th>Transaction With</th>
                      <th>Type</th>
                      <th>Issued Qty.</th>
                      <th>Received Qty.</th>
                      <th>Transaction Date</th>
                      <th>Transaction Category</th>
                      <th>Ref No.</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php
                      $sql="SELECT A.*,B.organisation AS withOrg,C.organisation,D.material_name,E.inventory_name,F.pname AS withPrj,G.spname AS withSubPrj,H.pname AS prj,I.spname AS subPrj 
                      FROM prj_store_material_transaction_svp A
                      LEFT JOIN prj_organisation B ON A.transac_withOrganisation = B.id
                      LEFT JOIN prj_organisation C ON A.transac_organisation = C.id
                      LEFT JOIN prj_material D ON A.transac_material = D.id
                      LEFT JOIN prj_inventory E ON A.transac_store = E.id
                      LEFT JOIN prj_project F ON A.transac_withProject = F.id
                      LEFT JOIN prj_subproject G ON A.transac_withSubProject = G.id
                      LEFT JOIN prj_project H ON A.transac_project = H.id
                      LEFT JOIN prj_subproject I ON A.transac_subProject = I.id
                      WHERE $whereCond AND transac_stat = 1 ORDER BY A.transac_date ASC";

                      $ftqry = mysqli_query($con,$sql);
                      $i=0;
                      while ($fetch = mysqli_fetch_object($ftqry)) { $i++;
                        
                        if($fetch->transac_withType == "Godown"){  
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id = '".$fetch->transac_with."' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->inventory_name; }
                        }else if($fetch->transac_withType == "Vendor"){  
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE id = '".$fetch->transac_with."' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->vendor_name; }
                        }else if($fetch->transac_withType == "Supplier"){  
                          $qryorg = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '".$fetch->transac_with."' ");
                          while ($rorg = mysqli_fetch_object($qryorg)) { $transacWith = $rorg->supplier_name; }
                        }else{  
                          $transacWith = $fetch->transac_with; 
                        }
                    ?>

                      <tr>
                        <td><?=$i?></td>
                        <td><?=$fetch->material_name?></td>
                        <td><?=$fetch->prj?></td>
                        <td><?=$fetch->subPrj?></td>
                        <td><?=$fetch->organisation?></td>
                        <td><?=$fetch->inventory_name?></td>
                        <td><?=($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->prj:$fetch->withPrj?></td>
                        <td><?=($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->subPrj:$fetch->withSubPrj?></td>
                        <td><?=($fetch->transac_category == 'Material Receivd Through MRN')?$fetch->organisation:$fetch->withOrg?></td>
                        <td><?=$transacWith?></td>
                        <td><?=$fetch->transac_withType?></td>
                        <td><?=$fetch->transac_issuedQty?></td>
                        <td><?=$fetch->transac_receivedQty?></td>
                        <td><?=$fetch->transac_date?></td>
                        <td><?=$fetch->transac_category?></td>
                        <td><?=$fetch->transac_refNo?></td>
                      </tr>
                    <?php } ?>
                  </tbody>

                </table>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                      <div class="rows_count"></div>

                    </div>

                  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">

                      <div class='pagination-container'>

                          <nav>

                            <ul class="pagination">

                            <!--    <li class="page-item disabled">

                                  <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>

                                </li>

                                <li class="page-item  active"><a class="page-link" href="#">1</a></li>

                                <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>

                                <li class="page-item"><a class="page-link" href="#">3</a></li>

                                <li class="page-item"><a class="page-link" href="#">Next</a></li> -->

                            </ul>

                            <ul class="pagination1"></ul>

                          </nav>

                      </div>

                  </div>

              </div>
            </div>

          </div>

        </section>

      </div>

      <?php require_once('../../footer.php'); ?>

    </div>

    <!-- /#wrapper -->
    <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
    <!-- DataTables JavaScript -->
    <script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>
    <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo SITE_URL;?>/basic/js/dataTables/custom-pagination.js"></script>

  </body>

</html>



<script>

  // Table column filter dynamic 
  $(document).ready(function () {
  //GET ALL COLUMN NAMES
  let th = $('#listing_tableID th').map(function () {
    return $(this).text();
  }).get();
    // APPEND COLUMN NAMES TO FILTER
  $('.table_column_filter .toggles').append(
    $.map(th, function (ele) {
      return `<label>
        <input type="checkbox" value="${ele}">
        <span>${ele}</span>
      </label>`;
    }).join('')
  );

  // CHECK ALL CHECKBOXES WHEN PAGE LOAD
  $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');
    function toggleColumn(event) {
      let value = event.target.value;
      let status = event.target.checked;
      // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
      if (value == 'all') {
        if (status){
          $('#listing_tableID td, #listing_tableID th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#listing_tableID td, #listing_tableID th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_tableID td, #listing_tableID th').toggle(status);
      } else {
        $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }

    $form.on('change', toggleColumn);

  });

  $(".table_filtericon").click("on", function(){
    $(".table_column_filter").toggleClass("open");
  });

</script>

<script>
  function get_excelpdf(opt){
    //var prj_id = $('#prj_id').val();
    //var subprj_id = $('#subprj_id').val();
    var org_id              = $('#orgntn').val();
    var godown_id           = $('#godown_id').val();
    var mat_id              = $('#material_id').val();
    var transac_cat         = $('#transac_cat').val();
    var withOrg             = $('#orgntn2').val();
    var transac_withType    = $('#transac_withType').val();
    var transac_with        = $('#transac_with').val();
    var transac_type        = $('#transac_type').val();
    var from_dt             = $('#from_dt').val();
    var to_dt               = $('#to_dt').val();
    if(opt==2){
      window.location.replace("store_stock_transac_report_excel.php?org_id=" + org_id + "&godown_id=" + godown_id + "&material_id=" + mat_id + "&transac_cat=" + transac_cat + "&withOrg=" + withOrg + "&transac_withType=" + transac_withType + "&transac_with=" + transac_with + "&transac_type=" + transac_type + "&from_dt=" + from_dt + "&to_dt=" + to_dt );
    }
  }
</script>

  