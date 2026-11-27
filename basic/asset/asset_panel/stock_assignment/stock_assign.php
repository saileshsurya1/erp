<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php'); 
   include('../../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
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

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }
    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
      font-size: 12px;
    }
    .click{
      cursor: pointer;
      user-select: none;
      z-index: 1;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
    #tab-info-1 .table-responsive {
    overflow-x: unset;
   }
  #data_Tbl thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}
</style>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php 
                           $stocasgn_type = isset($_GET['stocasgn_type']) ? $_GET['stocasgn_type'] : 'pending'; 
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
                           $menuid = getMenuById($con,$url);
                           $totl = gettotal_pendingcount($con,'aset_stock_assaignment','appr_status','stage',$menuid,'','created_by','aset_stock_assign_msg_dtls');

                           // $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.stage as xstage,x.appr_status as xstatus,y.*, y.id as yid,z.fullname FROM aset_stock_assaignment AS x LEFT JOIN aset_stock_entry AS y ON y.auto_serial = x.asset_no LEFT JOIN vw_aset_stock_assaignment AS z ON x.assaign_to = z.assaign_to WHERE (x.appr_status= '0' OR x.appr_status= '2') GROUP BY y.auto_serial ORDER BY y.id DESC");
                           // $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($stocasgn_type == 'pending') ? 'active' : ''; ?>">
                           <a href="stock_assign.php" onclick="getPagination('0')" aria-expanded="false">My Pending<span class="badge"><?php echo $totl[0]; ?></span>
                           </a>
                        </li>
                         <?php
                           $result = mysqli_query($con,"SELECT x.id FROM aset_stock_assaignment AS x LEFT JOIN aset_stock_entry AS y ON y.auto_serial = x.asset_no LEFT JOIN vw_aset_stock_assaignment AS z ON x.assaign_to = z.assaign_to WHERE x.appr_status = '3' GROUP BY y.auto_serial ORDER BY y.id DESC");

                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($stocasgn_type == 'recheck') ? 'active' : ''; ?>">
                           <a href="stock_assign.php?stocasgn_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results; ?></span>
                           </a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.id FROM aset_stock_assaignment x JOIN aset_stock_entry y ON y.auto_serial = x.asset_no JOIN (SELECT stock_assign_id, MAX(created_on) AS max_date FROM aset_stock_assign_msg_dtls GROUP BY stock_assign_id) latest_z ON x.id = latest_z.stock_assign_id JOIN aset_stock_assign_msg_dtls z ON x.id = z.stock_assign_id AND latest_z.max_date = z.created_on WHERE x.appr_status = '4' AND z.approved_by = $sessionid GROUP BY y.auto_serial ORDER BY y.id DESC");

                           $total_results = mysqli_num_rows($result);
                           ?>
                        <li class="<?php echo ($stocasgn_type == 'hold') ? 'active' : ''; ?>">
                           <a href="stock_assign.php?stocasgn_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $total_results; ?></span>
                           </a>
                        </li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-left">Asset Item Management</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="stocasgn_type" id="stocasgn_type" value="<?php echo $_GET['stocasgn_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <?php 
                              $login_id = $_SESSION['ERP_SESS_ID'];
                              
                              $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$login_id'");
                              $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
                              
                              $pend_data_qry = "SELECT z.*,k.* FROM hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id  AND z.department_id='$aprvr_dept_id->department_id' AND z.hierarchy_level='1'  ";
                              $pend_data_row = mysqli_query($con,$pend_data_qry);
                              if ($_SESSION['ERP_SESS_ID'] == 55 ) {
                            ?>
                            <input type="hidden" class="form-control" name="emp_id" id="emp_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">
                        <?php } ?>
                     </div>
                  </div>
               </div>
                <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" >
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="assno" id="assno" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Asset no. </option>
                                          <?php
                                          $dptqry = "SELECT auto_serial FROM aset_stock_entry ORDER BY auto_serial ASC";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->auto_serial . '">' . $getdptj->auto_serial . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="serialno" id="serialno" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Serial no</option>
                                          <?php
                                          $dptqry = "SELECT serial_no FROM aset_stock_entry z GROUP BY serial_no ORDER BY id ASC";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->serial_no . '">' . $getdptj->serial_no . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="assname" id="assname" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Asset Name</option>
                                          <?php
                                          $dptqry = "SELECT z.description,z.id FROM aset_stock_entry z GROUP BY description";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->description . '">' . $getdptj->description . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="dop" id="dop" class="form-control" placeholder="Date of Purchase" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="loc" id="loc" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Current Location</option>
                                          <?php
                                          $dptqry = "SELECT project_site FROM vw_aset_stock_assaignment GROUP BY project_site";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->project_site . '">' . $getdptj->project_site . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="usedby" id="usedby" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Used By</option>
                                          <?php
                                          $dptqry = "SELECT assaign_to,fullname FROM vw_aset_stock_assaignment  GROUP BY fullname";
                                          $fetdptqry = mysqli_query($con, $dptqry);
                                          while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             $empnm = getemployeedetails($con, $getdptj->assaign_to);
                                             echo '<option value="' . $getdptj->fullname . '">' . $empnm . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="stat" id="stat" class="form-control select2" onchange="load_data('',0)">
                                         <option value="">Status</option>
                                          <option value="0,2">Pending</option>
                                          <option value="1">Approved</option>
                                          <option value="3">Recheck</option>
                                          <option value="6">Cancel</option>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                 <div class="input-group mb-1 custom-search-form">
                                   <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                   <span class="input-group-btn">
                                     <button class="btn btn-primary" type="button">
                                         <i class="fa fa-search"></i>
                                     </button>
                                   </span>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="num_rows">
                                    <!--Show Numbers Of Rows -->
                                    <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                    <option value="10" >10</option>
                                    <option value="25" >25</option>
                                    <option value="50" >50</option>
                                    <option value="100" >100</option>
                                    <option value="200" >200</option>
                                    <option value="5000" >Show ALL Rows</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                              <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12">
                                <div class="pull-right">
                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                     <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="tab-info-1">
                              <div class="table-responsive">
                              <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th id="id" class="sorting">SN NO</th>
                                          <th id="ass" class="text-center sorting">ASSET NO</th>
                                          <th id="serial" class="text-center sorting">SERIAL NO</th>
                                          <th id="namsass" class="text-center sorting">NAME OF ASSET</th>
                                          <th id="dop" class="text-center sorting">DATE OF PURCHASE</th>
                                          <th id="currloc" class="text-center sorting">CURRENT LOCATION</th>
                                          <th id="used" class="text-center sorting">USED BY</th>
                                          <th id="fd" class="text-center sorting">ASSIGN BY</th>
                                          <th id="fd" class="text-center sorting">ASSIGN DATE</th>
                                          <th id="stat" class="text-center sorting">STATUS</th>
                                          <th id="pend" class="text-center sorting">PENDING WITH</th>
                                          <th id="act" class="text-center sorting">OPERATION</th>
                                    </tr>
                                 </thead>
                                 <tbody id="all_data">
                                <?php 
                                    if ($_GET['stocasgn_type'] == 'recheck'){
                                       $res= "SELECT x.*,x.id as xid,x.stage as xstage,x.appr_status as xstatus,x.created_on as xcreated,x.created_by as xcreatedby,y.*, y.id as yid,z.fullname FROM aset_stock_assaignment AS x LEFT JOIN aset_stock_entry AS y ON y.auto_serial = x.asset_no LEFT JOIN vw_aset_stock_assaignment AS z ON x.assaign_to = z.assaign_to WHERE x.appr_status = '3' ";
                                    }
                                   else if ($_GET['stocasgn_type'] == 'hold') {
                                      $sessionid = $_SESSION['ERP_SESS_ID'];
                                       $res= "SELECT x.*,x.id as xid,x.stage as xstage,x.appr_status as xstatus,x.created_on as xcreated,x.created_by as xcreatedby, y.*, y.id as yid,z.*,z.id as zid FROM aset_stock_assaignment x JOIN aset_stock_entry y ON y.auto_serial = x.asset_no JOIN (SELECT stock_assign_id, MAX(created_on) AS max_date FROM aset_stock_assign_msg_dtls GROUP BY stock_assign_id) latest_z ON x.id = latest_z.stock_assign_id JOIN aset_stock_assign_msg_dtls z ON x.id = z.stock_assign_id AND latest_z.max_date = z.created_on WHERE x.appr_status = '4' AND z.approved_by = $sessionid";
                                       }else{
                                          // $sessionid = $_SESSION['ERP_SESS_ID'];
                                          // $url = 'asset/asset_panel/stock_assign.php';
                                          // $menuid = getMenuById($con,$url);
                                          // $totl = gettotal_pendingcount($con,'aset_stock_assaignment','appr_status','stage',$menuid,'','created_by','aset_stock_assign_msg_dtls');
                                    //if($totl[0]>0) {
                                       //$peding_stg = "x.stage= '$totl[1]' AND (x.appr_status= '0' OR x.appr_status= '2')";
                                    $res = "SELECT x.*,x.id as xid,x.stage as xstage,x.appr_status as xstatus,x.created_on as xcreated,x.created_by as xcreatedby,y.*, y.id as yid,z.fullname,a.id,a.fullname FROM aset_stock_assaignment AS x LEFT JOIN aset_stock_entry AS y ON y.auto_serial = x.asset_no LEFT JOIN vw_aset_stock_assaignment AS z ON x.assaign_to = z.assaign_to LEFT JOIN mstr_emp AS a ON x.created_by = a.id WHERE (x.appr_status= '0' OR x.appr_status= '2') ";
                                             }
                                          //}
                                   ?> 
                              </tbody>
                           </table>
                        <div id="rows_count"></div>
                        </div>
                     </div>
                  </div>
               </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php');?>

<script>
   //tooltip mouseover PDF / xsl
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
       //alert("hi");
       //getPagination('1');
       // intValue = '1';
       // getPagination(intValue);
    $('.hidesection').hide();
    //$('.get-result').hide();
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
   $(document).on('click',function(e){
    // $(".table_column_filter").removeClass("open");
   });
   
   $( document ).ready(function() {
    var Stockasgntype = getParameterByName('stocasgn_type') || 'pending';
    var intValue = getTabValueByStockasgntype(Stockasgntype);
    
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

    function getTabValueByStockasgntype(Stockasgntype) {
        switch (Stockasgntype) {
        case 'recheck':
                return '3';
            case 'hold':
                return '4';
            default:
                return '0'; // Default to 'all'
        }
    }
});

  function downloadexcel() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var date3         = $("#dop").val();
     var dop         = date3.split("-").reverse().join("/");
     var assno      = $("#assno").val();
     var serialno = $("#serialno").val();
     var assname      = $("#assname").val();
     var loc       = $("#loc").val();
     var usedby      = $("#usedby").val();
     var stat = $("#stat").val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_assignment/stock_assign_excel.php?query=" +query+ "&intValue=" + intValue  + "&fromDate=" + fromDate + "&toDate=" + toDate + "&dop=" + dop + "&assno=" + assno + "&serialno=" + serialno + "&assname=" + assname + "&loc=" + loc + "&usedby=" + usedby + "&stat=" + stat + "&search_input_all=" + search_input_all);
      }

   function downloadexcel_all() {
      var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var date3         = $("#dop").val();
     var dop         = date3.split("-").reverse().join("/");
     var assno      = $("#assno").val();
     var serialno = $("#serialno").val();
     var assname      = $("#assname").val();
     var loc       = $("#loc").val();
     var usedby      = $("#usedby").val();
     var stat = $("#stat").val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_assignment/stock_assign_excel_all.php?query=" +query+ "&intValue=" + intValue  + "&fromDate=" + fromDate + "&toDate=" + toDate + "&dop=" + dop + "&assno=" + assno + "&serialno=" + serialno + "&assname=" + assname + "&loc=" + loc + "&usedby=" + usedby + "&stat=" + stat + "&search_input_all=" + search_input_all);
      }
    function downloadpdf() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var date3         = $("#dop").val();
     var dop         = date3.split("-").reverse().join("/");
     var assno      = $("#assno").val();
     var serialno = $("#serialno").val();
     var assname      = $("#assname").val();
     var loc       = $("#loc").val();
     var usedby      = $("#usedby").val();
     var stat = $("#stat").val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
         window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_assignment/stock_assign_pdf.php?query=" +query+ "&intValue=" + intValue  + "&fromDate=" + fromDate + "&toDate=" + toDate + "&dop=" + dop + "&assno=" + assno + "&serialno=" + serialno + "&assname=" + assname + "&loc=" + loc + "&usedby=" + usedby + "&stat=" + stat + "&search_input_all=" + search_input_all);
      }
</script>
<script>
   $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'DD-MM-YYYY',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
      function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        // var select_search = document.getElementById('select_search').value;
        // var spname        = $('#spname').val();
        var intValue      = $("#tabValue").val();
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var date3 = $("#dop").val();
        var dop         = date3.split("-").reverse().join("/");
        var assno      = $("#assno").val();
        var serialno = $("#serialno").val();
        var assname      = $("#assname").val();
        var loc       = $("#loc").val();
        var usedby      = $("#usedby").val();
        var stat = $("#stat").val();
        var search_input_all = $('#search_input_all').val();
        //var wherecon = "";
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.assaign_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (dop) {
        query +=" AND DATE(date_purchase) = '" + dop + "' ";
        }
        if (assno) {
        query +=" AND y.auto_serial = '" + assno + "' ";
        }
        if (serialno) {
         query +=" AND y.serial_no = '" + serialno + "' ";
        }
        if (assname) {
         query +=" AND y.description = '" + assname + "' ";
        }
        if (loc) {
         query +=" AND x.project_site = '"+ loc + "' ";
        }
        if (usedby) {
         query +=" AND z.fullname = '"+ usedby + "' ";
        }
        if (stat) {
         query +=" AND x.appr_status = '"+ stat+ "' ";
        }

        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(a.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (y.`auto_serial` LIKE '%" + search_input_all + "%' OR " +
                         "y.`serial_no` LIKE '%" + search_input_all + "%' OR " +
                         "y.`description` LIKE '%" + search_input_all + "%' OR " +
                         // "y.`godowo` LIKE '%" + search_input_all + "%' OR " +
                         "x.`status` LIKE '%" + search_input_all + "%' OR " +
                         "a.`fullname` LIKE '%" + search_input_all + "%' OR " +
                         "z.`fullname` LIKE '%" + search_input_all + "%' OR " +
                         "z.`project_site` = '" + search_input_all + "')";
            }
        }
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();
   
        var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
               } else{
                 sortby = " GROUP BY y.auto_serial ORDER BY x.id DESC";
               }
              if(field=='ass'){
                  query += " GROUP BY y.auto_serial ORDER BY auto_serial";
               } 
               if(field=='serial'){
                query += " GROUP BY y.auto_serial ORDER BY serial_no";
               }
               if(field=='namsass'){
                  query += " GROUP BY y.auto_serial ORDER BY description";
               }
               if(field=='dop'){
                query += " GROUP BY y.auto_serial ORDER BY date_purchase";
               }
               if(field=='currloc'){
                  query += " GROUP BY y.auto_serial ORDER BY godowo";
               }
               if(field=='used'){
                  query += " GROUP BY y.auto_serial ORDER BY godowo";
               }
               if(field=='fd'){
                  query += " GROUP BY y.auto_serial ORDER BY godowo";
               }
               if(field=='stat'){
                  query += " GROUP BY y.auto_serial ORDER BY y.status";
               }
               if(field=='pend'){
                  query += " GROUP BY y.auto_serial ORDER BY y.status";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY y.auto_serial ORDER BY x.`id`";
               }
       // query += wherecon;
        query += sortby;
        
      console.log(query);
                $.ajax({
                    url:"get_stock_pagination.php",
                    method:"POST",                   
                     data: { query: query,tab_ID:tab_ID, page: pgNo, limit: limit, pageName: 'stock_assign_pending', start: start },
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        //console.log(data);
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
            $('.hidesection').hide();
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