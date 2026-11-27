<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   //$assetID = array("2","74","316","215","1","55","330","572");
   $emp = $_SESSION['ERP_SESS_ID'];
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
    
    .side {
        display: flex; 
        justify-content: flex-end;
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
                  <div class="col-lg-4 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                          $insurance_type = isset($_GET['insurance_type']) ? $_GET['insurance_type'] : 'all'; 
                          if ($emp == '55') {
                             $result = mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a  WHERE x.asset_no = y.auto_serial AND y.id = a.name_id AND y.id = z.name_id AND x.status = '1' GROUP BY a.name_id ORDER BY y.auto_serial DESC");
                             }else{
                                 $result = mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND x.assaign_to = '$emp' AND y.id = a.name_id AND x.status = '1' GROUP BY a.name_id ORDER BY y.auto_serial DESC"); 
                             }
                          $total_results = mysqli_num_rows($result);
                          ?>
                        <li class="<?php echo ($insurance_type == 'all') ? 'active' : ''; ?>" ><a href="insurance_list.php" onclick="getPagination('10')" aria-expanded="true">All <span class="badge"><?php echo $total_results; ?></span></a></li>
                        
                        <?php
                           if ($emp == '55') {
                            $res= mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '1' AND x.status = '1' GROUP BY a.name_id ORDER BY y.auto_serial DESC");

                        }else{
                            $emp = $_SESSION['ERP_SESS_ID'];
                            $res= mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '1' AND x.status = '1' AND x.assaign_to = '$emp' GROUP BY a.name_id ORDER BY y.auto_serial DESC");
                        }  
                              
                              $total_results = mysqli_num_rows($res);
                              ?>
                        <li class="<?php echo ($insurance_type == 'approve') ? 'active' : ''; ?>"><a href="insurance_list.php?insurance_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           if ($emp == '55') {
                          $res= mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '6' AND x.status = '1' GROUP BY a.name_id ORDER BY y.auto_serial DESC");
                             }else{
                                $emp = $_SESSION['ERP_SESS_ID'];
                                $res= mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '6' AND x.status = '1' AND x.assaign_to = '$emp' GROUP BY a.name_id ORDER BY y.auto_serial DESC");
                             }
                           $total_results = mysqli_num_rows($res);
                        ?>
                        <li class="<?php echo ($insurance_type == 'reject') ? 'active' : ''; ?>"><a href="insurance_list.php?insurance_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $total_results; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="fw-bolder m-0 pt-1 text-center">Insurance List</h4>
                  </div>
                  <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="insurance_type" id="insurance_type" value="<?php echo $_GET['insurance_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?>">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <!-- <a href="maintenance_form.php" class="btn btn-primary btn-xs fw-bolder">Maintenance Form</a> -->
                        <!-- <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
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
                                          <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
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
                                          <option value="">Asset No. </option>
                                          <?php
                                          $dptqry = "SELECT auto_serial FROM aset_stock_entry WHERE item_name = 15 ORDER BY id DESC";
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
                                      <select name="item" id="item" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Item Name</option>
                                          <?php
                                          $dptqry = "SELECT id,description FROM aset_stock_entry WHERE item_name = 15 GROUP BY description ORDER BY id DESC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->id . '">' . $getdptj->description . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="serial" id="serial" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Serial No.</option>
                                          <?php
                                          $dptqry = "SELECT id,serial_no FROM aset_stock_entry WHERE item_name = 15 ORDER BY id DESC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->id . '">' . $getdptj->serial_no . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="pername" id="pername" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Name</option>
                                          <?php
                                          $dptqry = "SELECT x.auto_serial,x.item_name,y.assaign_to,y.asset_no,y.appr_status,z.id,z.fullname FROM aset_stock_entry x,aset_stock_assaignment y,mstr_emp z WHERE x.auto_serial = y.asset_no AND x.item_name =15 AND y.assaign_to = z.id AND y.appr_status = 1 GROUP BY z.fullname ORDER BY y.asset_no ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->assaign_to . '">' . $getdptj->fullname . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="insco" id="insco" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Insurance Company</option>
                                          <?php
                                          $dptqry = "SELECT id,ins_comp FROM aset_stock_entry_vechile GROUP BY ins_comp ORDER BY id ASC";

                                         $fetdptqry = mysqli_query($con, $dptqry);
                                         while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                             echo '<option value="' . $getdptj->ins_comp . '">' . $getdptj->ins_comp . '</option>';
                                          }
                                          ?>
                                      </select>
                                  </div>
                              </div>
                              <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Status</option>
                                          <option value='1'>Active</option>
                                          <option value='2'>Inactive</option>
                                      </select>
                                  </div>
                              </div>
                               <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group mb-1">
                                      <select name="appstatus" id="appstatus" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">Approval Status</option>
                                          <option value='0'>Pending</option>
                                          <option value='2'>Inprogress</option>
                                          <option value='1'>Approved</option>
                                          <option value='3'>Recheck</option>
                                          <option value='6'>Reject</option>
                                          <option value='4'>Hold</option>
                                      </select>
                                  </div>
                              </div>
                           <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
                              <div class="form-group">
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
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                 <div class="input-group mb-1 custom-search-form">
                                   <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('', 0);" placeholder="Search...">
                                   <span class="input-group-btn">
                                     <button class="btn btn-primary" type="button">
                                         <i class="fa fa-search"></i>
                                     </button>
                                   </span>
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
                                       <th id="id" class="sorting">Slno</th>
                                       <th id="ass" class="sorting">Asset No</th>
                                       <th id="item" class="sorting">Item</th> 
                                       <th id="ser" class="sorting">Serial No</th>
                                       <th id="name" class="sorting">Name</th>
                                       <th id="insco" class="sorting">Insurance Company</th>
                                       <th id="valid" class="sorting">Valid Upto</th>
                                       <th id="stat" class="sorting">Status</th>
                                       <th id="appstat" class="sorting">Approval Status</th>
                                       <th id="pend" class="sorting">Pending with</th>
                                       <th id="act" class="sorting">Operation</th>
                                       
                                   </tr> 
                                 </thead>
                                 <tbody id="all_data">
                                    <?php 
                                    if ($_GET['insurance_type'] == 'approve') {
                                           if ($emp == '55') {
                                            $res= "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '1' AND x.status = '1' ";

                                        }else{
                                            $emp = $_SESSION['ERP_SESS_ID'];
                                            $res= "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '1' AND x.status = '1' AND x.assaign_to = '$emp' ";
                                        }  
                                    }elseif ($_GET['insurance_type'] == 'reject') {
                                        if ($emp == '55') {
                                          $res= "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '6' AND x.status = '1'";
                                             }else{
                                                $emp = $_SESSION['ERP_SESS_ID'];
                                                $res= "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND a.name_id = y.id AND a.appr_status = '6' AND x.status = '1'AND x.assaign_to = '$emp' ";
                                             }
                                        }else{
                                          if ($emp == '55') {
                                              $res = "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a  WHERE x.asset_no = y.auto_serial AND y.id = a.name_id AND y.id = z.name_id AND x.status = '1' ";

                                              //$res = "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.id as aid,a.appr_status as astatus,a.stage as astage FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a  WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND z.name_id = a.name_id AND x.status = '1' ";
                                            

                                             }else{
                                                $emp = $_SESSION['ERP_SESS_ID'];
                                                 $res = "SELECT x.*,y.*,y.id as yid,z.*,a.*,a.stage as astage,a.appr_status as astatus,a.id as aid FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z,aset_update_ins a WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND x.assaign_to = '$emp' AND y.id = a.name_id AND x.status = '1' "; 
                                             }
                                          }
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
<?php require_once('../../new_footer.php'); ?>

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
    var Maintentype = getParameterByName('insurance_type') || 'user';
    var intValue = getTabValueByMaintentype(Maintentype);
    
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

    function getTabValueByMaintentype(Maintentype) {
        switch (Maintentype) {
            case 'approve':
                return '1';
            case 'reject':
                return '6';
            default:
                return '10'; // Default to 'all'
        }
    }
});

   // $('#excelbtn').click(function(){
   //                  $("#listing_tableID").table2excel({
   //                      exclude: ".oprtn",
   //                      name: "Data",
   //                      filename: "Maintenance_EXCEL",
   //                  });
   //              });
   
   function downloadexcel() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var assno         = $('#assno').val();
     var itemname         = $('#item').val();
     var serial_no         = $('#serial').val();
     var name        = $('#pername').val();
     var insco        = $('#insco').val();
     var status        = $('#status').val();
     var appstatus        = $('#appstatus').val();
     var sessionId     = $('#sessionid').val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/insurance_excel.php?query=" +query+ "&intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&assno=" + assno + "&itemname=" + itemname + "&serial_no=" + serial_no+ "&name=" + name + "&insco=" + insco + "&status=" + status + "&appstatus=" + appstatus + "&sessionId=" + sessionId);
    }
    function downloadpdf() {
     var query = "<?php echo $res; ?>";
     var intValue      = $("#tabValue").val();
     var date1         = $("#from_date").val();
     var fromDate      = date1.split("-").reverse().join("/");
     var date2         = $("#from_date").val();
     var toDate        = date2.split("-").reverse().join("/");
     var assno         = $('#assno').val();
     var itemname         = $('#item').val();
     var serial_no         = $('#serial').val();
     var name        = $('#pername').val();
     var insco        = $('#insco').val();
     var status        = $('#status').val();
     var appstatus        = $('#appstatus').val();
     var sessionId     = $('#sessionid').val();
     var search_input_all = $('#search_input_all').val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/insurance_pdf.php?query=" +query+ "&intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&assno=" + assno + "&itemname=" + itemname + "&serial_no=" + serial_no+ "&name=" + name + "&insco=" + insco + "&status=" + status + "&appstatus=" + appstatus + "&sessionId=" + sessionId);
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
        var date1 = $("#from_date").val();
        var fromDate  = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate    = date2.split("-").reverse().join("/");
        var intValue      = $("#tabValue").val();
        var assno   = $('#assno').val();
        var item  = $('#item').val();
        var serial  = $('#serial').val();
        var name    = $('#pername').val();
        var insco     = $('#insco').val();
        var status     = $('#status').val();
        var appstatus     = $('#appstatus').val();
        var sessionId     = $('#sessionid').val();
        var search_input_all = $('#search_input_all').val();
        var currentDate = new Date();
        var formattedDate = currentDate.getFullYear() + '-' + (currentDate.getMonth() + 1) + '-' + currentDate.getDate();

        if(status == 1){
        query += " AND DATE(z.ins_valid) > '" + formattedDate + "'";
        }
        if(status == 2){
        query += " AND DATE(z.ins_valid) < '" + formattedDate + "'";
        }
        if (fromDate != '' && toDate != '') {
            query += " AND DATE(z.ins_valid) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (assno) {
        query +=" AND y.auto_serial = '" + assno + "' ";
        }
        if (item) {
         query +=" AND y.id = '" + item + "' ";
        }
        if (serial) {
         query +=" AND y.id = '" + serial + "' ";
        }
        if (name) {
         query +=" AND x.assaign_to = '" + name + "' ";
        }
        if (insco) {
         query +=" AND z.ins_comp = '" + insco + "' ";
        }
        // if (appstatus) {
        //  query +=" AND a.appr_status = '"+ appstatus+ "' ";
        // }

        if (appstatus != '' && appstatus != 0) {
         query +=" AND a.appr_status = '"+ appstatus+ "' AND a.fltr_status = '"+ appstatus+ "'";
        }
        if (appstatus != '' && appstatus == 0) {
         query +=" AND a.appr_status = '"+ appstatus+ "' AND a.fltr_status ='2' ";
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
                query += " AND (y.auto_serial LIKE '%" + search_input_all + "%'||  y.description LIKE '%" + search_input_all + "%'|| y.serial_no LIKE '%" + search_input_all + "%' || z.ins_comp LIKE '%" + search_input_all + "%' || a.valid_date LIKE '%" + search_input_all + "%')";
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
                 sortby = " GROUP BY a.name_id ORDER BY y.auto_serial DESC";
               }
               
               if(field=='ass'){
                  query += " GROUP BY a.name_id ORDER BY y.auto_serial";
               }
               if(field=='item'){
                  query += " GROUP BY a.name_id ORDER BY y.description";
               }
               if(field=='ser'){
                  query += " GROUP BY a.name_id ORDER BY y.serial_no";
               }
               if(field=='name'){
                  query += " GROUP BY a.name_id ORDER BY y.serial_no";
               }
               if(field=='insco'){
                  query += " GROUP BY a.name_id ORDER BY a.ins_comp";
               }
               if(field=='valid'){
                  query += " GROUP BY a.name_id ORDER BY a.valid_date";
               }
               if(field=='stat'){
                  query += " GROUP BY a.name_id ORDER BY a.valid_date";
               }
               if(field=='appstat'){
                  query += " GROUP BY a.name_id ORDER BY a.valid_date";
               }
               if(field=='pend'){
                  query += " GROUP BY a.name_id ORDER BY z.ins_valid";
               }
               if(field=='id' || field=='act'){
                  query += " GROUP BY a.name_id ORDER BY y.auto_serial";
               }
         query += sortby;
          console.log(query);
                $.ajax({
        url: "get_insurance_pagination.php",
        method: "POST",
        data: { query: query, tab_ID:tab_ID,page: pgNo, limit: limit, pageName: 'insurance_dtls', start: start,sessionId:sessionId },
        beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success: function (data) {
                 //console.log(data);
            var obj = jQuery.parseJSON(data);

            

            if (obj['tbl'] === '') {
                // No records found
                $('#all_data').html('<tr><td colspan="17" class="text-center">No records found</td></tr>');
                $('#rows_count').html('');
            } else {
                // Records found
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        }
    });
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
 
