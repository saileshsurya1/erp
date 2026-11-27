<?php 
      require_once('../../../auth.php');
      require_once('../../../config.php');
      include_once('../../../workflownotif.php');
      include_once('../../../approvalmatrixfunction.php');
      // include_once('../../new_header.php');
 ?>
 <?php
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "crmwtp_dispatch_details";
  $histrytable = "crmwtp_dispatch_details_history";
  $status = "dispatch_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "crmwtp/do_factory/invoiceing_pending.php?lo_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  } 

  $hold = mysqli_query($con, "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,crmwtp_po_details p ,crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $tot_hold = mysqli_num_rows($hold);
?>
 <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
  <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

 <style type="text/css">
    .table-responsive {
        max-height: calc(100vh - 150px); 
        overflow-x: auto;
        overflow-y: auto;
        width: 100%;
        position: relative;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
        background: #f1f1f1; 
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #888; 
        border-radius: 4px; 
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555; 
    }
    .table-responsive::-webkit-scrollbar:vertical {
        width: 0;
    }
    .table-responsive thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #e1e0e0; 
    }

    #listing_tableID_pending_tab, 
    #listing_tableID_hold_tab {
        width: 100%;
        table-layout: auto; 
    }

    .table td, .table th {
        white-space: nowrap; 
    }

    @media (max-width: 768px) {
        #listing_tableID_pending_tab, 
        #listing_tableID_hold_tab {
            display: table;
        }
        #listing_tableID_pending_tab th, 
        #listing_tableID_hold_tab th, 
        #listing_tableID_pending_tab td, 
        #listing_tableID_hold_tab td {
            display: table-cell; 
            white-space: nowrap; 
        }
    }
    
    @media (max-width: 480px) {
        .table-responsive {
            overflow-x: auto; 
        }
    }
    
    .side {
        display: flex; 
        justify-content: flex-end;
    }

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
        max-height: 287px;
        overflow: auto;
    }
    
    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }
</style>



    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
       <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <ul class="nav nav-tabs" id="tab">
                    <li class="active">
                      <a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">Pending<span class="badge"><?php echo $pcount; ?></span>
                      </a>
                    </li>  
                    <li class="">
                        <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="load_data('hold_tab');">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                    </li>
                </ul>
             </div>
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h4 class="my-1 p-1 ">Pending Invoiceing</h4>
                 <input type="hidden" name="alltabValue" id="alltabValue" value="">
             </div>
          </div>
          <!--...... table.... --> 
          <div class="panel-body p-0">
             <div class="tab-content">
                <div class="tab-pane fade active in" id="listing_reqtab2">
                   <div class="panel-heading">
                      <div class="row">
                         <form class="" name="search" method="get" action="">
                            <div class="form-row">
                               <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                  <div class="input-group mb-1 custom-search-form">
                                    <input type="text" class="form-control" id="search_pending_tab" onkeyup="load_data('pending_tab')" placeholder="Search...">
                                    <span class="input-group-btn">
                                      <button class="btn btn-primary" type="button">
                                          <i class="fa fa-search"></i>
                                      </button>
                                    </span>
                                  </div>
                               </div>
                               <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
                                  <div class="num_rows mb-1">
                                     <!--Show Numbers Of Rows -->
                                     <select class="form-control" name="state"id="maxpending_tabRows" onChange="load_data('pending_tab')">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="5000">Show ALL Rows</option>
                                     </select>
                                  </div>
                               </div>
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                               </div>
                            </div>
                         </form>
                      </div>
                   </div>
                   <div class="table-responsive">
                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_pending_tab">
                          <thead class="bg-dark">
                            <tr>
                              <th id="sl" class="text-center sorting">SL</th>
                              <th id="dfrb" class="text-center sorting">Do Factory Raised By</th>
                              <th id="dfrd" class="text-center sorting">Do Factory Raised Dt.</th>
                              <th id="cd" class="text-center sorting">Chalan Date</th>
                              <th id="cn" class="text-center sorting">Chalan No.</th>
                              <th id="ca" class="text-center sorting">Chalan Amount</th>
                              <th id="drb" class="text-center sorting">DO Raised By</th>
                              <th id="drd" class="text-center sorting">Do Raise Date</th>
                              <th id="dno" class="text-center sorting">DO No.</th>
                              <th id="sono" class="text-center sorting">SO No</th>
                              <th id="sod" class="text-center sorting">SO Date</th>
                              <th id="org" class="text-center sorting">Organization</th>
                              <th id="cust" class="text-center sorting">Customer</th>
                              <th id="ta" class="text-center sorting">Total Amount</th>
                              <th id="tn" class="text-center sorting">Transporter Name</th>
                              <th id="lr" class="text-center sorting">LR No</th>
                              <th id="vn" class="text-center sorting">Vehicle No</th>
                              <th id="dn" class="text-center sorting">Driver Name</th>
                              <th id="drn" class="text-center sorting">Driver No</th>
                              <th id="status" class="text-center sorting">Status</th>
                              <th id="stage" class="text-center sorting">Stage</th>
                              <th id="op" class="text-center sorting">Operation</th>
                            </tr>
                          </thead> 
                          <tbody id="pending_tab_data">
                               <?php 
                                  $res= "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,crmwtp_po_details p ,crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`IN ( '0','2')";
                               ?>
                          </tbody>
                       </table>
                   </div>
                   <div id="pending_tab_page"></div>
                </div>
                <div class="tab-pane fade" id="tab-info-hold">
                   <div class="panel-heading">
                      <div class="row">
                         <form class="" name="search" method="get" action="">
                            <div class="form-row">
                               <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                  <div class="input-group mb-1 custom-search-form">
                                    <input type="text" class="form-control" id="search_hold_tab" onkeyup="load_data('hold_tab');" placeholder="Search...">
                                    <span class="input-group-btn">
                                      <button class="btn btn-primary" type="button">
                                          <i class="fa fa-search"></i>
                                      </button>
                                    </span>
                                  </div>
                               </div>
                               <div class="col-lg-2 col-md-1 col-sm-3 col-xs-6">
                                  <div class="num_rows mb-1">
                                     <!--Show Numbers Of Rows -->
                                     <select class="form-control" name="state" id="maxhold_tabRows" onChange="load_data('hold_tab')">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="5000">Show ALL Rows</option>
                                     </select>
                                  </div>
                               </div>
                               <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                                  <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                               </div>
                            </div>
                         </form>
                      </div>
                   </div>
                   <div class="table-responsive">
                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_hold_tab">
                          <thead class="bg-dark">
                            <tr>
                              <th id="sl" class="text-center sorting">SL</th>
                              <th id="dfrb" class="text-center sorting">Do Factory Raised By</th>
                              <th id="dfrd" class="text-center sorting">Do Factory Raised Dt.</th>
                              <th id="cd" class="text-center sorting">Chalan Date</th>
                              <th id="cn" class="text-center sorting">Chalan No.</th>
                              <th id="ca" class="text-center sorting">Chalan Amount</th>
                              <th id="drb" class="text-center sorting">DO Raised By</th>
                              <th id="drd" class="text-center sorting">Do Raise Date</th>
                              <th id="dno" class="text-center sorting">DO No.</th>
                              <th id="sono" class="text-center sorting">SO No</th>
                              <th id="sod" class="text-center sorting">SO Date</th>
                              <th id="org" class="text-center sorting">Organization</th>
                              <th id="cust" class="text-center sorting">Customer</th>
                              <th id="ta" class="text-center sorting">Total Amount</th>
                              <th id="tn" class="text-center sorting">Transporter Name</th>
                              <th id="lr" class="text-center sorting">LR No</th>
                              <th id="vn" class="text-center sorting">Vehicle No</th>
                              <th id="dn" class="text-center sorting">Driver Name</th>
                              <th id="drn" class="text-center sorting">Driver No</th>
                              <th id="status" class="text-center sorting">Status</th>
                              <th id="stage" class="text-center sorting">Stage</th>
                              <th id="op" class="text-center sorting">Operation</th>
                            </tr>
                          </thead> 
                          <tbody id="hold_tab_data">
                            <?php 
                              $res_hold= "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,crmwtp_po_details p ,crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`='4' AND x.`approved_by_id` = '$sessionid'";
                            ?> 
                          </tbody>
                       </table>
                   </div>
                   <div id="hold_tab_page"></div>
                </div>
             </div>
          </div>
       </div>
    </div>

   <script>
    $(document).ready(function(){
       tab_listdata = 'pending_tab';
        $('#alltabValue').val(tab_listdata);
        load_data(tab_listdata);
    }); 

    function load_data(tab_listdata='',current='', start='') {
        $('#alltabValue').val(tab_listdata);
          if(tab_listdata == ''){
              var tab_listdata = $('#alltabValue').val();
          }
         var pgNo = current;
         var orderby = " ORDER BY x.`id` DESC";
         var limit = $('#max'+tab_listdata+'Rows').val();
         var search_input_all = $('#search_'+tab_listdata).val();
            if (search_input_all !== undefined) {
                search_input_all = search_input_all.trim();  
            }
         console.log(search_input_all);
         var query ='';
         if(tab_listdata == 'pending_tab'){
               query = "<?php echo $res; ?>"; 
            }else if (tab_listdata == 'hold_tab') {
               query = "<?php echo $res_hold; ?>"; 
            }
           if (search_input_all !== '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i]; 
                var date = moment(search_input_all, format, true);
                ;
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += "AND (DATE(x.`created_at`) = '" + search_input_all1 + "' OR DATE(x.`challan_date`) = '" + search_input_all1 + "' OR DATE(s.`so_date`) = '" + search_input_all1 +"' OR DATE(p.`po_date`) = '" + search_input_all1 +"')";
                    is_date = true;
                    break;
                }
            }

            if (!is_date) {
              query += " AND (z.`fullname` LIKE '%" + search_input_all + "%' || x.`challan_no` LIKE '%" + search_input_all + "%' || x.`challan_amount` LIKE '%" + search_input_all + "%' || y.`fullname` LIKE '%" + search_input_all + "%' || s.`so_no` LIKE '%" + search_input_all + "%' || p.`ref_id` LIKE '%" + search_input_all + "%' || o.`organisation` LIKE '%" + search_input_all + "%' || c.`companynm` LIKE '%" + search_input_all + "%' || p.`po_amount` LIKE '%" + search_input_all + "%' || x.`transporter` LIKE '%" + search_input_all + "%' || x.`lr_no` LIKE '%" + search_input_all + "%' || x.`vehicle_no` LIKE '%" + search_input_all + "%' || x.`driver_name` LIKE '%" + search_input_all + "%' || x.`driver_contno` LIKE '%" + search_input_all + "%')";
            }
        }

          var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
              if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
              } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
              } else {
                  sortby = " ORDER BY x.`id` DESC";
              }
              if (field == 'dfrb') {
                  query += " ORDER BY z.`fullname`";
              }
              if (field == 'dfrd') {
                  query += " ORDER BY x.`created_at`";
              }
              if (field == 'cd') {
                  query += " ORDER BY x.`challan_date`";
              }
              if (field == 'cn') {
                  query += " ORDER BY x.`challan_no`";
              }
              if (field == 'ca') {
                  query += " ORDER BY x.`challan_amount`";
              }
              if (field == 'drb') {
                  query += " ORDER BY y.`fullname`";
              }
              if (field == 'drd') {
                  query += " ORDER BY s.`so_date`";
              }
              if (field == 'dno') {
                  query += " ORDER BY s.`so_no`";
              }
              if (field == 'sono') {
                  query += " ORDER BY p.`ref_id`";
              }
              if (field == 'sod') {
                  query += " ORDER BY p.`po_date`";
              }
              if (field == 'org') {
                  query += " ORDER BY o.`organisation`";
              }
              if (field == 'cust') {
                  query += " ORDER BY c.`companynm`";
              }
              if (field == 'ta') {
                  query += " ORDER BY p.`po_amount`";
              }
              if (field == 'tn') {
                  query += " ORDER BY x.`transporter`";
              }
              if (field == 'lr') {
                  query += " ORDER BY x.`lr_no`";
              }
              if (field == 'vn') {
                  query += " ORDER BY x.`vehicle_no`";
              }
              if (field == 'dn') {
                  query += " ORDER BY x.`driver_name`";
              }
              if (field == 'drn') {
                  query += " ORDER BY x.`driver_contno`";
              }
              if (field == 'sl' || field == 'act' || field == 'sta' || field == 'stg') {
                  query += " ORDER BY x.`id`";
              }
              
        query += sortby;
  
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/approvals/crmwtp/do_factory/get_pagination.php", 
            method: "POST",
            data: {
                query: query,
                tab_listdata:tab_listdata,
                page: pgNo,
                limit: limit,
                pageName: 'invoice',
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                    
           success: function(data) {
              // console.log(data);
              var obj = jQuery.parseJSON(data);
              $('#' + tab_listdata + '_data').html(obj['tbl']);
              $('#' + tab_listdata + '_page').html(obj['pgHtml']);
          }

        });
    }
    
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        var tab_listdata = $('#alltabValue').val();
        load_data(tab_listdata, current);
    }

    $(document).on("click", '#listing_tableID_' + tab_listdata + ' th', function () {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID_' + tab_listdata + ' th').removeClass('desc').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data(tab_listdata);
    });

  </script>
   

