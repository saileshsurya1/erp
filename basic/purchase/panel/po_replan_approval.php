<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
  require_once('../../new_header.php');
?>
<!-- <script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script> -->
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    <title>PO replan amount approval : Suryam Group</title>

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
    #listing_tableID thead {
    position: sticky;
    top: 0px;
    z-index: 999;
    background: #f9f9f9;
}
    /*#pro_id th,
    #pro_id td {
        white-space: nowrap;
    }*/
    #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50,50,50,.5);
        margin-left: 0.5em;
    }
        #pro_id th.sorting:after{
        content: "\f0dc";
        }
    #pro_id th.sorting.asc:after {
        content: "\f0de";
    }
    #pro_id th.sorting.desc:after {
        content: "\f0dd";
    }
    #pro_id th.actv,
    #pro_id td.actv {
        display: table-cell; white-space: nowrap;
    }
    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
        font-size: 12px;
    }
    /*Deenabandhu*/
    .dropdown-filter-dropdown {
    position:relative;
    display:inline-block;
    }
    .dropdown-filter-icon:hover {
        cursor:pointer;
    }
    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }
    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        padding-bottom:5px;
        padding-top:5px;
        padding-right:5px;
        padding-left:5px;
        top: 26px;
    }
    .dropdown-filter-content div {
        margin-top:5px;
        margin-left:5px;
        margin-right:5px;
        margin-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom:10px;
        margin-top:10px;
    }
    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top:5px;
        padding-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color:#e1e5e7;
        cursor:pointer;
    }
    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right:5px;
        margin-left:5px;
        margin-top:5px;
        margin-bottom:5px;
        color:#000000;
    }
    .pagination > li {
        float:left;
        list-style-type: none;
        cursor: pointer;
    }
    .table-responsive{ max-height: 50em; overflow: scroll;  }
   table thead tr th{ position:sticky!important;  background-color:#e1e0e0;  top:0;
    .h-7{
            height: 28px;
        }
</style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                            <?php
                               $po_replan_type = isset($_GET['po_replan_type']) ? $_GET['po_replan_type'] : 'pending'; // Default to 'all' if not set
                                $url = 'purchase/panel/po_replan_approval.php';
                                $menuid = getMenuById($con,$url);
                                $totl = gettotal_pendingcount($con,'po_replan_amount','approval_status','approval_stage',$menuid,'','created_by','po_replan_amount_history');
                            ?>
                            <li class="<?php echo ($po_replan_type == 'pending') ? 'active' : ''; ?>">
                                <a href="po_replan_approval.php" onclick="getPagination('pending_tab')" aria-expanded="true">Pending  <span class="badge"><?php echo $totl[0]; ?></span></a>
                            </li>
                            <?php
                               $sessionid = $_SESSION['ERP_SESS_ID'];
                                $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `po_replan_amount` WHERE `approval_status`='3' AND `created_by`= '$sessionid'");
                                $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($po_replan_type == 'Recheck') ? 'active' : ''; ?>">
                                <a href="po_replan_approval.php?po_replan_type=Recheck" onclick="getPagination('rchk_tab')" aria-expanded="false">Recheck <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>
                            <?php
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `po_replan_amount` WHERE `approval_status`='4' AND `approve_by`= '$sessionid'");
                                $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($po_replan_type == 'Hold') ? 'active' : ''; ?>">
                                <a href="po_replan_approval.php?po_replan_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="false">Hold <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>

                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center"> PO Replanning Amount Approval</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="po_replan_type" id="po_replan_type" value="<?php echo $_GET['po_replan_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                            <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                            <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForPO()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... -->
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="frmdate" id="id_0" class="form-control timepkr" placeholder="Form Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="txttodate2" id="id_1" class="form-control timepkr" value="" placeholder="To Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="srcjobtitle" id="po_no" placeholder="PO no" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srcdepartment" id="organisation" class="form-control select2">
                                                <option value="">Organisation</option>
                                               <?php $fetchemp = mysqli_query($con,"SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1'");
                                                 while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                     { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                              <?php } ?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srclocation" id="project" class="form-control select2">
                                                <option value="">Project</option>

                                            <?php $fetchdept = mysqli_query($con,"SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'");
                                                while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                                { ?>
                                                <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->pname; ?></option>
                                                <?php } ?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="Generated By" id="raised_by" class="form-control select2">
                              <option value="">Generated By</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                 while($fetchemprs = mysqli_fetch_object($fetchemp))
                                 { ?>
                              <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                              <?php } ?>
                           </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <select name="supplier_name" id="supplier_name" class="form-control select2">
                              <option value=""> Supplier Name</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`supplier_name` FROM `prj_supplier` WHERE `status`='1'");
                                 while($fetch = mysqli_fetch_object($fetchemp))
                                 { ?>
                              <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->supplier_name; ?></option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show All Data</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                          <div class="pull-right">
                                            <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                       </div>
                                    </div>
                                 </form>
                              </div>
                           </div>
                           <div class="panel-body" id="resultDetails">
                              <!-- <div class="tab-content"> -->
                                 <div class="tab-pane fade active in" id="tab-poreplan">
                                    <div class="table-responsive">
                                        <?php if(!isset($_GET['po_replan_type'])){$tabb = 'pending_tab';}?>
                                        <?php if(isset($_GET['po_replan_type']) && $_GET['po_replan_type'] == 'Recheck'){$tabb = 'rchk_tab';} ?>
                                        <?php if(isset($_GET['po_replan_type']) && $_GET['po_replan_type'] == 'Hold'){$tabb = 'hold_tab';}?>
                                        <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                            <thead>
                                               <tr class="bg-dark">
                                                  <th id="id">Sl. No.</th>
                                                  <th class="sorting" id="po_type">PO Type</th>
                                                  <th class="sorting" id="po_no">PO No</th>
                                                  <th class="sorting" id="created_on">PO Date</th>
                                                  <th class="sorting" id="org">Organisation</th>
                                                  <th id="po_value">PO Value</th>
                                                  <th class="sorting" id='pname'>Project</th>
                                                  <th class="sorting" id='supplier_name'>Supplier Name</th>
                                                  <th class="sorting" id="fullname">Generated By</th>
                                                  <th>Dispatch Date</th>
                                                  <th>PO Type</th>
                                                  <th>Paid</th>
                                                  <th>Balance</th>
                                                  <th>Replan LC</th>
                                                  <th>Replan Cheque</th>
                                                  <th>Replan Credit</th>
                                                  <th>Replan Advance</th>
                                                  <th>Replan Interim</th>
                                                  <th>Replan Final</th>
                                                  <th>Replan Total Cash</th>
                                                  <th>Replan Status</th>
                                                  <th>Stage</th>
                                                  <th>Operations</th>
                                               </tr>
                                            </thead>
                                            <tbody id="all_data">
                                            <?php
                                                if (isset($_GET['po_replan_type']) && $_GET['po_replan_type'] == 'Recheck') {
                                                    $res = "SELECT p.*,p.`id` as replan_id,y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt` FROM `prj_po_order` y LEFT JOIN `prj_project` z ON y.`prj_id` = z.`id` LEFT JOIN `pur_po_terms` x ON x.`quotn_id` = y.`quote_no` LEFT JOIN `mstr_emp` a ON y.`approved_by` = a.`id` LEFT JOIN `prj_supplier` b ON  y.`supl_name`=b.`id` LEFT JOIN `prj_organisation` c ON y.`org_id` = c.`id` LEFT JOIN `master_status` d ON y.`follow_up_status` =d.`id` LEFT JOIN `po_replan_amount` p ON y.`po_no` = p.`po_no` WHERE p.`approval_status`='3' AND p.`created_by` = '".$_SESSION['ERP_SESS_ID']."'";
                                                }elseif($_GET['po_replan_type'] == 'Hold'){
                                                    $res = "SELECT p.*,p.`id` as replan_id,y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt` FROM `prj_po_order` y LEFT JOIN `prj_project` z ON y.`prj_id` = z.`id` LEFT JOIN `pur_po_terms` x ON x.`quotn_id` = y.`quote_no` LEFT JOIN `mstr_emp` a ON y.`approved_by` = a.`id` LEFT JOIN `prj_supplier` b ON  y.`supl_name`=b.`id` LEFT JOIN `prj_organisation` c ON y.`org_id` = c.`id` LEFT JOIN `master_status` d ON y.`follow_up_status` =d.`id` LEFT JOIN `po_replan_amount` p ON y.`po_no` = p.`po_no` WHERE p.`approval_status`='4' AND p.`approve_by` = '".$_SESSION['ERP_SESS_ID']."'";
                                                }else{
                                                    $res = "SELECT p.*,p.`id` as replan_id,y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt` FROM `prj_po_order` y LEFT JOIN `prj_project` z ON y.`prj_id` = z.`id` LEFT JOIN `pur_po_terms` x ON x.`quotn_id` = y.`quote_no` LEFT JOIN `mstr_emp` a ON y.`approved_by` = a.`id` LEFT JOIN `prj_supplier` b ON  y.`supl_name`=b.`id` LEFT JOIN `prj_organisation` c ON y.`org_id` = c.`id` LEFT JOIN `master_status` d ON y.`follow_up_status` =d.`id` LEFT JOIN `po_replan_amount` p ON y.`po_no` = p.`po_no` WHERE (p.`approval_status`='0' OR p.`approval_status`='2')";
                                                }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                       <div id="rows_count"></div>

                                 </div>

                              <!-- </div> -->
                           </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../../new_footer.php'); ?>
   <script>
              //tooltip mouseover PDF / xsl
              $(function () {
                 $('[data-toggle="tooltip"]').tooltip()
              });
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
              $(document).ready(function() {
            var loType = getParameterByName('po_replan_type') || 'pending';
            var intValue = getTabValueBySoType(loType);

            getPagination(intValue);


            function getPagination(intValue) {
                $("#tabValue").val(intValue);

            }

            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            function getTabValueBySoType(loType) {
                switch (loType) {
                    case 'Recheck':
                        return 'rchk_tab';
                    case 'Hold':
                        return 'hold_tab';
                    default:
                        return 'pending_tab'; // Default to 'all'
                }
            }
        });

  </script>
   <script type="text/javascript">

       $('#dataexcelformat').click(function(){
            $("#listing_tableID").table2excel({
                exclude: ".oprtn",
                name: "Data",
                filename: "PO_replan_all_data",
            });
        });

        $('#datapdfformat').click(function(){
            $('.oprtn').hide();
            var divToPrint = document.getElementById("listing_tableID");
            newWin = window.open("");
            newWin.document.write(divToPrint.outerHTML);
            newWin.print();
            newWin.close();
        });

   </script>

 <script>
        function convertDateFormat(inputDate) {
          var dateArray = inputDate.split('/');
          var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
          if (isNaN(formattedDate.getTime())) {
            return null;
          }
          var year = formattedDate.getFullYear();
          var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
          var day = String(formattedDate.getDate()).padStart(2, '0');
          var result = year + '-' + month + '-' + day;
          return result;
        }

        function load_data(current, start) {

            $('#listing_tableID td, #listing_tableID th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            var pgNo =  current;

            var fdt = convertDateFormat($('#id_0').val());
            var tdt = convertDateFormat($('#id_1').val());

            var organisation = $('#organisation').val();
            var pname = $('#project').val();
            var po_no = $('#po_no').val();
            var raised_by = $('#raised_by').val();
            var supplier_name = $('#supplier_name').val();

            var altbsurch = $("#search_input_all").val();

            var limit = $('#maxRows').val();
            query = "<?php echo $res; ?>";
            var tab_ID = "<?php echo $tabb; ?>";


            if(fdt !== null && tdt !== null){
              query += " AND y.`created_on` BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt !== null){
              query += " AND y.`created_on` LIKE '%"+fdt+"%'";
            }else if(tdt !== null){
              query += " AND y.`created_on` LIKE '%"+tdt+"%'";
            }

            if(pname!=''){
              query += " AND y.`prj_id`='"+pname+"'";
           }
           if(organisation!=''){
             query += " AND y.`org_id` = '"+organisation+"'";
           }
           if(po_no!=''){
              query += " AND y.`po_no` LIKE '%"+po_no+"%'";
           }
           if(raised_by!=''){
            query += " AND y.`approved_by` = '"+raised_by+"'";
           }
           if(supplier_name!=''){
              query += " AND y.`supl_name` = '"+supplier_name+"'";
           }

          if(altbsurch !=""){
             query += " AND ( date(y.`created_on`) LIKE '%"+altbsurch+"%' OR y.`po_no` LIKE '%"+altbsurch+"%' OR b.`supplier_name` LIKE '%"+altbsurch+"%' OR z.`pname` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%' OR d.`sname` LIKE '%"+altbsurch+"%' OR a.`fullname` LIKE '%"+altbsurch+"%')";
          }

            var ascsortfield, descsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
              sortby = " ASC";
              field = ascsortfield;
            } else if (descsortfield) {
              sortby = " DESC";
              field = descsortfield;
            } else {
              sortby = " ORDER BY y.`id` DESC";
            }

            if(organisation!=''){
             query += " AND y.`org_id` = '"+organisation+"'";
           }
           if(field=='po_no'){
            query += " ORDER BY y.`po_no`";
           }
           if(field=='created_on'){
              query += " ORDER BY y.`created_on`";
           }
           if(field=='po_value'){
            query += " ORDER BY y.`total_sum_all`";
           }
           if(field=='org'){
               query += " ORDER BY c.`organisation`";
               }
           if(field=='pname'){
              query += " ORDER BY z.`pname`";
           }
           if(field=='supplier_name'){
              query += " ORDER BY b.`supplier_name`";
           }
           if(field=='fullname'){
              query += " ORDER BY a.`fullname`";
           }

            query += sortby;

            $.ajax({
                url:"get_data_table.php",
                method:"POST",
                data:{query:query,page:pgNo,limit:limit,pageName:'pending_details',tab_ID:tab_ID,start:start},
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success:function(data)
                {
                    // console.log(data);
                    var obj = jQuery.parseJSON(data);
                    $('#all_data').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }

        function navPage(current){
          $('li.page-item').removeClass('active');
          $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
          load_data(current);
        }
        $(document).ready(function(){
            load_data();
            $('#listing_tableID th').addClass('sorting');
        });
        $('#listing_tableID th').on("click", function(){
            if ($(this).hasClass("desc")){
               $('#listing_tableID th').removeClass('desc');
               $('#listing_tableID th').removeClass('asc');
                $(this).addClass('asc');

            } else{
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('desc');


            }
            load_data();
        });
   </script>


  <script>
    // All Table search script
    function FilterkeyWord_all_table() {
     // Count td if you want to search on all table instead of specific column
     var count = $('table').children('tbody').children('tr:first-child').children('td').length;
     // Declare variables
     var input, filter, table, tr, td, i;
     input = document.getElementById("search_input_all");
     var input_value = document.getElementById("search_input_all").value;
     filter = input.value.toLowerCase();
     if (input_value != '') {
        var table = document.getElementById("listing_tableID");
        var tr = table.getElementsByTagName("tr");
        // Loop through all table rows, and hide those who don't match the search query
        for (i = 1; i < tr.length; i++) {
           var flag = 0;
           for (j = 0; j < count; j++) {
              td = tr[i].getElementsByTagName("td")[j];
              if (td) {
                 var td_text = td.innerHTML;
                 if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                    //var td_text = td.innerHTML;
                    //td.innerHTML = 'shaban';
                    flag = 1;
                 } else {
                    //DO NOTHING
                 }
              }
           }
           if (flag == 1) {
              tr[i].style.display = "";
           } else {
              tr[i].style.display = "none";
           }
        }
     } else {
        //RESET TABLE
        $('#maxRows').trigger('change');
     }
    }

// Sorting data
      $('.sorting').click(function () {
         var table = $(this).parents('table').eq(0)
         console.log(table);
         var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
         this.asc = !this.asc
         if (!this.asc) {
            rows = rows.reverse()
         }
         for (var i = 0; i < rows.length; i++) {
            table.append(rows[i])
         }
      })
      function comparer(index) {
         return function (a, b) {
            var valA = getCellValue(a, index), valB = getCellValue(b, index)
            return $.isNumeric(valA) && $.isNumeric(valB) ?
               valA - valB : valA.localeCompare(valB)
         }
      }
      function getCellValue(row, index) {
         return $(row).children('td').eq(index).html()
      }

  </script>

<script type="text/javascript">
   function excelWithAllForPO(){
    var action = $('#po_replan_type').val();
    if(action != ''){
        window.location.href="po_replan_excel_report.php?action=pndng_repo&exctabid="+action;
    } else {
        window.location.href="po_replan_excel_report.php?action=pndng_repo&exctabid=Pending";
    }
   }
</script>



