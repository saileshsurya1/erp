<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   $sessionid = $_SESSION['ERP_SESS_ID'];
?>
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
    @media (min-width: 320px) and (max-width: 480px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
       .top-sec {
            margin-top: 30%;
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
.side {
        display: flex; 
        justify-content: flex;
      }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                        $godown_type = isset($_GET['godown_type']) ? $_GET['godown_type'] : 'all'; // Default to 'all' if not set
                           $result = mysqli_query($con,"SELECT x.id FROM prj_inventory x LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND x.created_by = $sessionid ORDER BY x.`id` DESC");
                             $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($godown_type == 'all') ? 'active' : ''; ?>" ><a href="mygodown.php" onclick="getPagination('10')"  aria-expanded="true">All <span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.id FROM prj_inventory x LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND x.created_by = $sessionid AND x.status = '1' ORDER BY x.`id` DESC");
                              $total_results = mysqli_num_rows($result);
                              ?>
                        <li class="<?php echo ($godown_type == 'approve') ? 'active' : ''; ?>"><a href="mygodown.php?godown_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.id FROM prj_inventory x LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND x.created_by = $sessionid AND x.status = '6' ORDER BY x.`id` DESC");
                           $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($godown_type == 'reject') ? 'active' : ''; ?>"><a href="mygodown.php?godown_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.id FROM prj_inventory x LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND x.created_by = $sessionid AND x.status = '3' ORDER BY x.`id` DESC");
                           $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($godown_type == 'recheck') ? 'active' : ''; ?>"><a href="mygodown.php?godown_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $total_results; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT x.id FROM prj_inventory x LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND x.created_by = $sessionid AND x.status = '4' ORDER BY x.`id` DESC");
                           $total_results = mysqli_num_rows($result);
                        ?>
                        <li class="<?php echo ($godown_type == 'hold') ? 'active' : ''; ?>"><a href="mygodown.php?godown_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $total_results; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Godown List</h4>
                  </div>
                  <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="godown_type" id="godown_type" value="<?php echo $_GET['godown_type']?>">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="add_godown.php" class="btn btn-primary btn-xs fw-bolder">ADD GODOWN</a>
                        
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
                                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" >                    
                                             <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                         </div>
                                      </div>
                                    </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godown" id="godown" class="form-control select2" onchange="load_data('',0)">
                                                   <option class="w3-opacity" value="">Godown Name</option>
                                                   <?php
                                                   $result = mysqli_query($con, "SELECT inventory_name,id FROM prj_inventory ORDER BY id DESC");

                                                   while ($fetch = mysqli_fetch_object($result)) {
                                                       echo '<option value="' . $fetch->id . '">' . $fetch->inventory_name . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godowntype" id="godowntype" class="form-control select2" onchange="load_data('',0)">
                                                   <option class="w3-opacity" value="">Godown Type</option>
                                                   <?php
                                                   $result = mysqli_query($con, "SELECT id,parent_name,mstr_type_name FROM `master_type_dtls` WHERE `status`='1' and `parent_name`='master-godowntype'");

                                                   while ($fetch = mysqli_fetch_object($result)) {
                                                       echo '<option value="' . $fetch->id . '">' . $fetch->mstr_type_name . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godowncategory" id="godowncategory" class="form-control select2" onchange="load_data('',0)">
                                                   <option class="w3-opacity" value="">Godown Category</option>
                                                   <option class="w3-opacity" value="1">Primary</option>
                                                   <option class="w3-opacity" value="2">Sub Godown</option>
                                               </select>
                                           </div>
                                       </div>
                                        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godownincharge" id="godownincharge" class="form-control select2" onchange="load_data('',0)">
                                                  <option class="w3-opacity" value="">Godown Incharge</option>
                                                   <?php
                                                   $result = mysqli_query($con, "SELECT id,fullname FROM mstr_emp GROUP BY fullname");

                                                   while ($fetch = mysqli_fetch_object($result)) {
                                                       echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godownmanager" id="godownmanager" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Manager</option>
                                                   <?php
                                                    $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname";
                                                    $fetchgstqry = mysqli_query($con, $gstqry);

                                                    while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                        echo '<option value="' .
                                                            $getgstin->id .
                                                            '">' .
                                                            $getgstin->fullname .
                                                            "</option>";
                                                    }
                                                    ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="godownkeeper" id="godownkeeper" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Storekeeper </option>
                                                   <?php
                                                   $result = mysqli_query($con, "SELECT id,fullname FROM mstr_emp GROUP BY fullname");

                                                   while ($fetch = mysqli_fetch_object($result)) {
                                                       echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                                                   }
                                                   ?>
                                               </select>
                                           </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <select name="createby" id="createby" class="form-control select2" onchange="load_data('',0)">
                                                   <option value="">Created By</option>
                                                   <?php
                                                    $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname";
                                                    $fetchgstqry = mysqli_query($con, $gstqry);

                                                    while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                        echo '<option value="' .
                                                            $getgstin->id .
                                                            '">' .
                                                            $getgstin->fullname .
                                                            "</option>";
                                                    }
                                                    ?>
                                               </select>
                                           </div>
                                       </div>
                                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group mb-1">
                                               <!-- <label for="status"><b>Status :</b></label> -->
                                               <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                  <option value="">Status</option>
                                                  <option value="0,2">Pending</option>
                                                  <option value="1">Approved</option>
                                                  <option value="3">Recheck</option>
                                                  <option value="6">Reject</option>
                                                  <option value="4">Hold</option>
                                               </select>
                                           </div>
                                         </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                         <div class="input-group mb-1 custom-search-form ">
                                            <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                               <span class="input-group-btn">
                                                  <button class="btn btn-primary" type="button">
                                                    <i class="fa fa-search"></i>
                                                  </button>
                                               </span>
                                         </div>
                                      </div>
                                     <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                        <div class="form-group mb-1">
                                            <div class="num_rows">
                                    <!--Show Numbers Of Rows -->
                                                <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show ALL Rows</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                      <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                        <div class="pull-right">
                                            <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                     <th id="godown" class="text-center sorting">Godown Name</th>
                                     <th id="godownty" class="text-center sorting">Godown Type</th>
                                     <th id="godownctg" class="text-center sorting">Godown Category</th>
                                     <th id="godownin" class="text-center sorting">Godown Incharge</th>
                                     <th id="godownman" class="text-center sorting">Manager</th>
                                     <th id="godownkeep" class="text-center sorting">Storekeeper</th>
                                     <th id="cretb" class="text-center sorting">Created By</th>
                                     <th id="cret" class="text-center sorting">Created On</th>
                                     <th id="stat" class="text-center sorting">Status</th>
                                     <th id="pend" class="text-center sorting">Pending with</th>
                                     <th id="act" class="text-center sorting">Operation</th>
                                  </tr>
                              </thead>
                              <tbody id="all_data">
                                 <?php 
                                     if ($_GET['godown_type'] == 'approve') {
                                             $res= "SELECT x.*,x.id as xid,x.status as xstatus,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE x.created_by = $sessionid AND x.status='1' AND z.parent_name='master-godowntype'";

                                         } elseif ($_GET['godown_type'] == 'recheck') {
                                              $res= "SELECT x.*,x.id as xid,x.status as xstatus,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE x.created_by = $sessionid AND x.status='3' AND z.parent_name='master-godowntype'";
                                         }elseif ($_GET['godown_type'] == 'hold') {
                                              $res= "SELECT x.*,x.id as xid,x.status as xstatus,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE x.created_by = $sessionid AND x.status='4' AND z.parent_name='master-godowntype'";
                                         }elseif ($_GET['godown_type'] == 'reject') {
                                              $res= "SELECT x.*,x.id as xid,x.status as xstatus,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE x.created_by = $sessionid AND x.status='6' AND z.parent_name='master-godowntype'";
                                         }else{
                                            $res = "SELECT x.*,x.id as xid,x.status as xstatus,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE x.created_by = $sessionid AND z.parent_name='master-godowntype'";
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
      $(document).on('click',function(e){
          // $(".table_column_filter").removeClass("open");
      });
      $(document).ready(function() {
    var godownType = getParameterByName('godown_type') || 'all';
    var intValue = getTabValueByGodownType(godownType);
    
    getPagination(intValue);

    // Other code...

    function getPagination(intValue) {
        $("#tabValue").val(intValue);
        // Additional code related to pagination...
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

    function getTabValueByGodownType(godownType) {
        switch (godownType) {
            case 'approve':
                return '1';
            case 'reject':
                return '6';
            case 'recheck':
                return '3';
            case 'hold':
                return '4';
            default:
                return '10'; // Default to 'all'
        }
    }
});

   </script>
   <script type="text/javascript">

      function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }
      function downloadexcel() {
        var query            = "<?php echo $res; ?>";
        var tabValue         = $('#tabValue').val();
        var date1            = $("#from_date").val();
        var fromDate         = date1.split("-").reverse().join("/");
        var date2            = $("#to_date").val();
        var toDate           = date2.split("-").reverse().join("/");
        var godown           = $("#godown").val();
        var godowntype       = $("#godowntype").val();
        var godowncategory   = $("#godowncategory").val();
        var godownincharge   = $('#godownincharge').val();
        var godownmanager    = $('#godownmanager').val();
        var godownkeeper     = $('#godownkeeper').val();
        var createby         = $('#createby').val();
        var status           = $('#status').val();
        var search_input_all = $('#search_input_all').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_godown/godown_excel.php?query=" +query+ "&tabValue=" + tabValue + "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&godown=" + godown + "&godowntype=" + godowntype + "&godowncategory=" + godowncategory + "&godownincharge=" + godownincharge + "&godownmanager=" + godownmanager + "&godownkeeper=" + godownkeeper + "&createby=" + createby + "&status=" + status + "&search_input_all=" + search_input_all );
    }
    function downloadpdf() {
        var query            = "<?php echo $res; ?>";
        var tabValue         = $('#tabValue').val();
        var date1            = $("#from_date").val();
        var fromDate         = date1.split("-").reverse().join("/");
        var date2            = $("#to_date").val();
        var toDate           = date2.split("-").reverse().join("/");
        var godown           = $("#godown").val();
        var godowntype       = $("#godowntype").val();
        var godowncategory   = $("#godowncategory").val();
        var godownincharge   = $('#godownincharge').val();
        var godownmanager    = $('#godownmanager').val();
        var godownkeeper     = $('#godownkeeper').val();
        var createby         = $('#createby').val();
        var status           = $('#status').val();
        var search_input_all = $('#search_input_all').val();
         window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_godown/godown_pdf.php?query=" +query+ "&tabValue=" + tabValue + "&alltabId=" + 1 + "&fromDate=" + fromDate + "&toDate=" + toDate + "&godown=" + godown + "&godowntype=" + godowntype + "&godowncategory=" + godowncategory + "&godownincharge=" + godownincharge + "&godownmanager=" + godownmanager + "&godownkeeper=" + godownkeeper + "&createby=" + createby + "&status=" + status + "&search_input_all=" + search_input_all );
    }
     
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
   </script>
   
  <script>
   function load_data(current, start) {
       $('#listing_tableID td, #listing_tableID th').show();
       $('.table_column_filter .toggles :checkbox').prop('checked', true);
       var query            = "<?php echo $res; ?>";
       var tabValue         = $('#tabValue').val();
       var date1            = $("#from_date").val();
       var fromDate         = date1.split("-").reverse().join("/");
       var date2            = $("#to_date").val();
       var toDate           = date2.split("-").reverse().join("/");
       var godown           = $("#godown").val();
       var godowntype       = $("#godowntype").val();
       var godowncategory   = $("#godowncategory").val();
       var godownincharge   = $('#godownincharge').val();
       var godownmanager    = $('#godownmanager').val();
       var godownkeeper     = $('#godownkeeper').val();
       var createby         = $('#createby').val();
       var status           = $('#status').val();
       var search_input_all = $('#search_input_all').val();
   
       if (fromDate != '' && toDate != '') {
           query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
       }
       
       if (godown) {
       query +=" AND x.id = '" + godown + "' ";
       }
       if (godowntype) {
       query +=" AND x.godown_type = '" + godowntype + "' ";
       }
       if (godowncategory) {
       query +=" AND x.godown_category = '" + godowncategory + "' ";
       }
       if (godownincharge) {
        query +=" AND x.godown_incharge = '" + godownincharge + "' ";
       }
       if (godownmanager) {
        query +=" AND x.godown_mngr = '" + godownmanager + "' ";
       }
       if (godownkeeper) {
        query +=" AND x.godown_keeper = '"+ godownkeeper + "' ";
       }
       if (createby) {
        query +=" AND x.created_by = '"+ createby + "' ";
       }
       if (status) {
        query +=" AND x.status= '"+ status + "' ";
       }
   
   
       if (search_input_all != '') {
           var possible_formats = ['DD/MM/YYYY ', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
           var is_date = false;
           for (var i = 0; i < possible_formats.length; i++) {
               var format = possible_formats[i];
               var date = moment(search_input_all, format, true);
               if (date.isValid()) {
                   var search_input_all1 = date.format('YYYY-MM-DD');
                   query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
                   is_date = true;
                   break;
               }
           }
           
           if (!is_date){
            
               query += " AND (x.inventory_name LIKE '%" + search_input_all + "%' ||  a.fullname LIKE '%" + search_input_all + "%'||  b.fullname LIKE '%" + search_input_all + "%'||  c.fullname LIKE '%" + search_input_all + "%'|| y.fullname LIKE '%" + search_input_all + "%' || z.mstr_type_name LIKE '%" + search_input_all + "%')";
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
                sortby = " ORDER BY x.`id` DESC";
              }
             if(field=='godown'){
                 query += " ORDER BY x.inventory_name";
              } 
              if(field=='godownty'){
               query += " ORDER BY x.godown_type";
              }
              if(field=='godownctg'){
               query += " ORDER BY x.godown_category";
              }
              if(field=='godownin'){
                 query += " ORDER BY a.fullname";
              }
              if(field=='godownman'){
               query += " ORDER BY b.fullname";
              }
              if(field=='godownkeep'){
                 query += " ORDER BY c.fullname";
              }
              if(field=='cretb'){
                 query += " ORDER BY y.fullname";
              }
              if(field=='cret'){
                 query += " ORDER BY x.created_on";
              }
              if(field=='stat'){
                 query += " ORDER BY x.id";
              }
              if(field=='pend'){
                 query += " ORDER BY x.id";
              }
              if(field=='id' || field=='act'){
                 query += " ORDER BY x.`id`";
              }

        query += sortby;
                $.ajax({
                    url:"godown_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'godown_dtls',tab_ID:tab_ID,start:start},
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

