<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
?>
<title>My Vendor Assignment Lists : Suryam Group</title>

<style type="text/css">
   .table-responsive {
      max-height: calc(100vh - 30vh);
      overflow: scroll;
   }
   .table-responsive thead tr{
      position: sticky;
      top: 0;
      background: #e1e0e0 !important;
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

   #listingtab_id th.actv,
   #listingtab_id td.actv {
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

   /*Deenabandhu*/
   .dropdown-filter-dropdown {
      position: relative;
      display: inline-block;
   }

   .dropdown-filter-icon:hover {
      cursor: pointer;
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
      box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
      z-index: 1;
      padding-bottom: 5px;
      padding-top: 5px;
      padding-right: 5px;
      padding-left: 5px;
      top: 26px;
   }

   .dropdown-filter-content div {
      margin-top: 5px;
      margin-left: 5px;
      margin-right: 5px;
      margin-bottom: 5px;
   }

   .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom: 10px;
      margin-top: 10px;
   }

   .dropdown-filter-content div.dropdown-filter-sort {
      padding-top: 5px;
      padding-bottom: 5px;
   }

   .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color: #e1e5e7;
      cursor: pointer;
   }

   .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right: 5px;
      margin-left: 5px;
      margin-top: 5px;
      margin-bottom: 5px;
      color: #000000;
   }

   .pagination>li {
      float: left;
      list-style-type: none;
      cursor: pointer;
   }

   @media (min-width: 320px) and (max-width: 480px) {
      #listingtab_id thead {
         position: sticky;
         top: 0px;
         z-index: 999;
         background: #f9f9f9;
      }
   }

   .side {
      justify-content: end;
   }

   th#act {
      width: 7%;
   }

   table th.sorting:after,
   table th.sorting.asc:after,
   table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
   }

   table th.sorting:after {
      content: "\f0dc";
   }

   table th.sorting.asc:after {
      content: "\f0de";
   }

   table th.sorting.desc:after {
      content: "\f0dd";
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
                        $assess_type = isset($_GET['assess_type']) ? $_GET['assess_type'] : 'all'; // Default to 'all' if not set
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE created_by= '" . $_SESSION['ERP_SESS_ID'] . "'");
                        $total_results = mysqli_fetch_object($result);
                        ?>

                        <li class="<?php echo ($assess_type == 'all') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php" onclick="getPagination('all_tab')" aria-expanded="true">All <span class="badge"><?php echo $total_results->status; ?></span> </a>
                        </li>
                        <?php
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE created_by= '" . $_SESSION['ERP_SESS_ID'] . "' AND (approval_status = '0' OR approval_status = '2')");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="<?php echo ($assess_type == 'Pending') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php?assess_type=Pending" onclick="getPagination('pndng_tab')" aria-expanded="true">Pending <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE approval_status = '1' AND created_by= '" . $_SESSION['ERP_SESS_ID'] . "'");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="<?php echo ($assess_type == 'approve') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php?assess_type=approve" onclick="getPagination('aprv_tab')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE approval_status = '6' AND created_by= '" . $_SESSION['ERP_SESS_ID'] . "'");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="<?php echo ($assess_type == 'Reject') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php?assess_type=Reject" onclick="getPagination('aprv_tab')" aria-expanded="true">Reject <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE approval_status = '3' AND created_by= '" . $_SESSION['ERP_SESS_ID'] . "'");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="<?php echo ($assess_type == 'Recheck') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php?assess_type=Recheck" onclick="getPagination('rchk_tab')" aria-expanded="false">Recheck <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                        $result = mysqli_query($con, "SELECT COUNT(*) as status FROM pur_vendor_assessment WHERE approval_status = '4' AND created_by= '" . $_SESSION['ERP_SESS_ID'] . "'");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <li class="<?php echo ($assess_type == 'Hold') ? 'active' : ''; ?>">
                           <a href="my_vendor_assessments.php?assess_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="false">Hold <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">My Vendor Assessments</h5>
                     <marquee>
                        <p class="mb-0 text-danger">My Vendor Assessments || My Vendor Assessments</p>
                     </marquee>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="assess_type" id="assess_type" value="<?php echo $_GET['assess_type'] ?>">
                        <input type="hidden" id="tabValue" value="">

                        <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllVendor()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                        <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with filter field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                        <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForVendor()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                        <a href="vendor_assessment_form.php" class="btn btn-primary btn-xs fw-bolder">ADD VENDOR ASSESSMENT</a>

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
                                          <input type="text" name="frmdate" id="frmdate" class="form-control timepkr" placeholder="Form Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="txttodate2" id="todate" class="form-control timepkr" value="" placeholder="To Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="srccompid" id="searchcomp_name" class="form-control select2">
                                          <option value="">-- Select Company Name --</option>
                                          <?php
                                          $getcompNames = mysqli_query($con, "SELECT company_name FROM `pur_vendor_assessment` WHERE `status`='1' ORDER BY company_name");
                                          $numrows = mysqli_num_rows($getcompNames);
                                          if ($numrows > 0) {
                                             while ($fetchcompNameDetails = mysqli_fetch_object($getcompNames)) {
                                                $company_name = $fetchcompNameDetails->company_name;
                                          ?>
                                                <option value="<?= $company_name; ?>"> <?= $company_name; ?> </option>
                                          <?php
                                             }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="srccompid" id="searchcomp_type" class="form-control select2">
                                          <option value="">-- Select Company Type --</option>
                                          <option value="Proprietorship"> Proprietorship </option>
                                          <option value="Partnership/LLP"> Partnership/LLP </option>
                                          <option value="Private Limited"> Private Limited </option>
                                          <option value="Public Limited"> Public Limited </option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="srccompid" id="searchcont_no" class="form-control select2">
                                          <option value="">-- Select Contact Number --</option>
                                          <?php
                                          $getcoctNo = mysqli_query($con, "SELECT contact_number FROM `pur_vendor_assessment` WHERE `status`='1' ORDER BY contact_number");
                                          $numrows = mysqli_num_rows($getcoctNo);
                                          if ($numrows > 0) {
                                             while ($fetchcontnoDetails = mysqli_fetch_object($getcoctNo)) {
                                                $contact_number = $fetchcontnoDetails->contact_number;
                                          ?>
                                                <option value="<?= $contact_number; ?>"> <?= $contact_number; ?> </option>
                                          <?php
                                             }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select class="form-control select2" id="creator" name="creator">
                                          <option value=""> -- Created By -- </option>
                                          <?php
                                          $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id))WHERE b.status='1'");
                                          while ($result = mysqli_fetch_object($employee)) {
                                          ?>
                                             <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                          <?php } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="incorporation_dt" id="searchincorporation_date" class="form-control timepkr" value="" placeholder="Search Incorporation Date">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="srcweb" id="searchweb" class="form-control select2">
                                          <option value="">-- Select Website --</option>
                                          <?php
                                          $getwebsies = mysqli_query($con, "SELECT website FROM `pur_vendor_assessment` WHERE `status`='1' ORDER BY website");
                                          $numrows = mysqli_num_rows($getwebsies);
                                          if ($numrows > 0) {
                                             while ($fetchWebsiteDetails = mysqli_fetch_object($getwebsies)) {
                                                $website = $fetchWebsiteDetails->website;
                                          ?>
                                                <option value="<?= $website; ?>"> <?= $website; ?> </option>
                                          <?php
                                             }
                                          } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="dd_status" id="dd_status" class="form-control select2">
                                          <option value="">--Select status--</option>
                                          <option value="pending">Pending</option>
                                          <option value="01">Approve</option>
                                          <option value="03">Recheck</option>
                                          <option value="04">Hold</option>
                                          <option value="06">Reject</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                    <div class="input-group mb-1 custom-search-form">
                                       <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                       <span class="input-group-btn">
                                          <button class="btn btn-primary" type="button">
                                             <i class="fa fa-search"></i>
                                          </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                    <div class="num_rows mb-1">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                                          <option value="10">10</option>
                                          <option value="25">25</option>
                                          <option value="50">50</option>
                                          <option value="100">100</option>
                                          <option value="200">200</option>
                                          <option value="5000">Show ALL Rows</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="pull-right">
                                       <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)">
                                       <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                       </span>
                                       <div class="table_column_filter">
                                          <div class="toggles">
                                             <label>
                                                <input type="checkbox" value="all">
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
                                 <table class="table table-striped table-bordered table-hover w-100" id="listingtab_id">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th id="slnocol" class="text-center sorting">Sl No</th>
                                          <th id="sortcompanyName" class="text-center sorting">Company Name</th>
                                          <th id="sortcompanyType" class="text-center sorting">Company Type</th>
                                          <th id="sortincorporationDate" class="text-center sorting">Incorporation Date</th>
                                          <th id="sortcontactPerson" class="text-center sorting">Contact Person</th>
                                          <th id="sortcontactNumber" class="text-center sorting">Contact Number</th>
                                          <th id="sortemail" class="text-center sorting">Email</th>
                                          <th id="sortwebsite" class="text-center sorting">Website</th>
                                          <th id="sortcontactPersonDeg" class="text-center sorting">Contact Person Deg.</th>
                                          <th id="sortadharNumber" class="text-center sorting">Adhar Number</th>
                                          <th id="sortcontactPan" class="text-center sorting">Contact Pan</th>
                                          <th id="sortcompanyAddress" class="text-center sorting">Company Address</th>
                                          <th id="sortregistrationNumber" class="text-center sorting">Registration Number</th>
                                          <th id="sorttaxId" class="text-center sorting">Tax ID</th>
                                          <th id="sortcertifications" class="text-center sorting">Certifications</th>
                                          <th id="sortindustryMembership" class="text-center sorting">Industry Membership</th>
                                          <th id="sortcreateby" class="text-center sorting">Created By</th>
                                          <th id="sortcreatedt" class="text-center sorting">Created On</th>
                                          <th id="sortstatus" class="text-center sorting">Status Details</th>
                                          <th id="sortstage" class="text-center sorting">Status</th>
                                          <th id="oprtn" class="text-center sorting oprtn">Operation</th>
                                       </tr>
                                    </thead>
                                    <tbody id="all_data">
                                       <?php
                                          if (isset($_GET['assess_type']) && $_GET['assess_type'] == 'approve') {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.approval_status = '1' AND x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                          } elseif ($_GET['assess_type'] == 'Pending') {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "' AND (x.approval_status = '0' OR x.approval_status = '2')";
                                          } elseif ($_GET['assess_type'] == 'Reject') {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.approval_status = '6' AND x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                          } elseif ($_GET['assess_type'] == 'Recheck') {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.approval_status = '3' AND x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                          } elseif ($_GET['assess_type'] == 'Hold') {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.approval_status = '4' AND x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                          } else {
                                             $res = "SELECT x.*,y.*,m.fullname,x.id AS mid FROM pur_vendor_assessment x LEFT JOIN pur_vendor_assessments_info y ON x.id = y.main_assess_id  JOIN mstr_emp m ON m.id = x.created_by WHERE x.created_by = '" . $_SESSION['ERP_SESS_ID'] . "'";
                                          }
                                       ?>
                                    </tbody>
                                 </table>
                              </div>
                              <div class="mt-1" id="rows_count"></div>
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
<?php require_once('../../../new_footer.php'); ?>

<script>
   //tooltip mouseover PDF / xsl
   $(function() {
      $('[data-toggle="tooltip"]').tooltip()
   });
   // Table column filter dynamic
   $(document).ready(function() {
      //GET ALL COLUMN NAMES
      let th = $('#listingtab_id th').map(function() {
         return $(this).text();
      }).get();
      // APPEND COLUMN NAMES TO FILTER
      $('.table_column_filter .toggles').append(
         $.map(th, function(ele) {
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
            if (status) {
               $('#listingtab_id td, #listingtab_id th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('#listingtab_id td, #listingtab_id th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listingtab_id td, #listingtab_id th').toggle(status);
         } else {
            $('#listingtab_id td:nth-child(' + (th.indexOf(value) + 1) + '), #listingtab_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);
   });

   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
   //   $(document).on('click',function(e){
   //       $(".table_column_filter").removeClass("open");
   //   });
   $(document).ready(function() {
      var getTabValueByAssessTypeType = getParameterByName('assess_type') || 'all';
      var intValue = getTabValueByAssessType(getTabValueByAssessTypeType);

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

      function getTabValueByAssessType(getTabValueByAssessTypeType) {
         switch (getTabValueByAssessTypeType) {
            case 'approve':
               return 'aprv_tab';
            case 'Pending':
               return 'pndng_tab';
            case 'Reject':
               return 'cncl_tab';
            case 'Recheck':
               return 'rchk_tab';
            case 'Hold':
               return 'hold_tab';
            default:
               return 'all_tab'; // Default to 'all'
         }
      }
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

   function load_data(current, start) 
   {

      $('#listingtab_id td, #listingtab_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      var pgNo =  current;
      var frmdate = $("#frmdate").val();
      var newfrmDate = convertDateFormat(frmdate);

      var todate = $("#todate").val();
      var newtoDate = convertDateFormat(todate);

      var searchincorporation_date = $("#searchincorporation_date").val();
      var newincorporation_date = convertDateFormat(searchincorporation_date);
   
      var searchcomp_name = $("#searchcomp_name").val();
      var searchcomp_type = $("#searchcomp_type").val();
      var searchcont_no = $("#searchcont_no").val();
      var creator = $("#creator").val();
      var searchweb = $("#searchweb").val();
      var dd_status = $("#dd_status").val();
      var search_input_all = $("#search_input_all").val();

      var limit = $('#maxRows').val();
      var query = "<?php echo $res; ?>";
      var tab_ID = $("#tabValue").val();

      if(newfrmDate !== null && newtoDate !== null){
         query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
      } else if(newfrmDate !== null){
         query += " AND x.`created_on` LIKE '%"+newfrmDate+"%'";
      } else if(newtoDate !== null){
         query += " AND x.`created_on` LIKE '%"+newtoDate+"%'";
      }
      if(newincorporation_date !== null){
         query += " AND x.`incorporation_date` LIKE '%"+newincorporation_date+"%'";
      }
      if(searchcomp_name != ''){
         query += " AND x.`company_name`='"+searchcomp_name+"'";
      }
      if(searchcomp_type != ''){
         query += " AND x.`company_type`='"+searchcomp_type+"'";
      }
      if(searchcont_no != ''){
         query += " AND x.`contact_number`='"+searchcont_no+"'";
      }
      if(creator != ''){
         query += " AND x.`created_by`='"+creator+"'";
      }
      if(searchweb != ''){
         query += " AND x.`website`='"+searchweb+"'";
      }
      if(dd_status){
         if(dd_status == 'pending'){
            query += " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
         }if(dd_status == '01'){
            query += " AND (x.`approval_status`='1')";
         }if(dd_status == '03'){
            query += " AND (x.`approval_status`='3')";
         }if(dd_status == '04'){
            query += " AND (x.`approval_status`='4')";
         }if(dd_status == '06'){
            query += " AND (x.`approval_status`='6')";
         }
      }
      if(search_input_all != '') {
         query += " AND (x.`company_name` LIKE '%" + search_input_all + "%' OR x.`company_type` LIKE '%" + search_input_all + "%' OR DATE_FORMAT(x.`incorporation_date`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR m.`fullname` LIKE '%" + search_input_all + "%' OR x.`contact_number` LIKE '%" + search_input_all + "%' OR x.`website` LIKE '%" + search_input_all + "%')";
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
         sortby = " ORDER BY x.`created_on` DESC ";
      }

      if(field == 'slnocol'){
         query += " ORDER BY x.`id`";
      }
      if (field == 'sortcompanyName') {
         query += " ORDER BY x.`company_name`";
      } else if (field == 'sortcompanyType') {
         query += " ORDER BY x.`company_type`";
      } else if (field == 'sortincorporationDate') {
         query += " ORDER BY x.`incorporation_date`";
      } else if (field == 'sortcontactPerson') {
         query += " ORDER BY x.`contact_person`";
      } else if (field == 'sortcontactNumber') {
         query += " ORDER BY x.`contact_number`";
      } else if (field == 'sortemail') {
         query += " ORDER BY x.`email`";
      } else if (field == 'sortwebsite') {
         query += " ORDER BY x.`website`";
      } else if (field == 'sortcontactPersonDeg') {
         query += " ORDER BY x.`contact_person_deg`";
      } else if (field == 'sortadharNumber') {
         query += " ORDER BY x.`adhar_number`";
      } else if (field == 'sortcontactPan') {
         query += " ORDER BY x.`contact_pan`";
      } else if (field == 'sortcompanyAddress') {
         query += " ORDER BY x.`company_address`";
      } else if (field == 'sortregistrationNumber') {
         query += " ORDER BY x.`registration_number`";
      } else if (field == 'sorttaxId') {
         query += " ORDER BY x.`tax_id`";
      } else if (field == 'sortcertifications') {
         query += " ORDER BY x.`certifications`";
      } else if (field == 'sortindustryMembership') {
         query += " ORDER BY x.`industry_membership`";
      }

      if(field == 'sortcreateby'){
         query += " ORDER BY m.`fullname`";
      }
      if(field == 'sortcreatedt'){
         query += " ORDER BY x.`created_on`";
      }
      if(field == 'sortstatus'){
         query += " ORDER BY x.`approval_status`";
      }
      if(field == 'sortstage'){
         query += " ORDER BY x.`approval_stage`";
      }
      if(field == 'oprtn'){
         query += " ORDER BY x.`id`";
      }

      query += sortby;

      $.ajax({
         url: "get_vendor_assessment_data.php",
         method: "POST",
         data: {
            query: query,
            page: pgNo,
            limit: limit,
            pageName: 'vendor_details',
            tab_ID: tab_ID,
            start: start
         },
         beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function(data) {
            //console.log(data);
            var obj = jQuery.parseJSON(data);
            $('#all_data').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
         }
      })
   }

   function navPage(current) {
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
   }
   $(document).ready(function() {
      load_data();
      $('#listingtab_id th').addClass('sorting');
   });
   $('#listingtab_id th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('#listingtab_id th').removeClass('desc');
         $('#listingtab_id th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('#listingtab_id th').removeClass('desc');
         $('#listingtab_id th').removeClass('asc');
         $(this).addClass('desc');
      }
      load_data();
   });
</script>

<script>
   // Sorting data
   $('.sorting').click(function() {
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
      return function(a, b) {
         var valA = getCellValue(a, index),
            valB = getCellValue(b, index)
         return $.isNumeric(valA) && $.isNumeric(valB) ?
            valA - valB : valA.localeCompare(valB)
      }
   }

   function getCellValue(row, index) {
      return $(row).children('td').eq(index).html()
   }
</script>

<script type="text/javascript">
   function excelWithAllForVendor(){
      var query = "<?php echo $res; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/vendor_assessment_excel_report.php?query="+query);
   }
   function customExcel(){
      var query = "<?php echo $res; ?>";
      var frmdate = $("#frmdate").val();
      var newfrmDate = convertDateFormat(frmdate);

      var todate = $("#todate").val();
      var newtoDate = convertDateFormat(todate);

      var searchincorporation_date = $("#searchincorporation_date").val();
      var newincorporation_date = convertDateFormat(searchincorporation_date);
   
      var searchcomp_name = $("#searchcomp_name").val();
      var searchcomp_type = $("#searchcomp_type").val();
      var searchcont_no = $("#searchcont_no").val();
      var creator = $("#creator").val();
      var searchweb = $("#searchweb").val();
      var dd_status = $("#dd_status").val();
      var search_input_all = $("#search_input_all").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/vendor_assessment_excel_report.php?query=" + query +"&action=filter&fromDate=" + newfrmDate +"&toDate=" + newtoDate +"&incorporationDate=" + newincorporation_date +"&searchcomp_name=" + searchcomp_name +"&searchcomp_type=" + searchcomp_type +"&searchcont_no=" + searchcont_no +"&creator=" + creator +"&searchweb=" + searchweb +"&dd_status=" + dd_status +"&search_input_all=" + search_input_all);

   }
   
   function pdfWithAllVendor(){
      var query = "<?php echo $res; ?>";
      var frmdate = $("#frmdate").val();
      var newfrmDate = convertDateFormat(frmdate);

      var todate = $("#todate").val();
      var newtoDate = convertDateFormat(todate);

      var searchincorporation_date = $("#searchincorporation_date").val();
      var newincorporation_date = convertDateFormat(searchincorporation_date);
   
      var searchcomp_name = $("#searchcomp_name").val();
      var searchcomp_type = $("#searchcomp_type").val();
      var searchcont_no = $("#searchcont_no").val();
      var creator = $("#creator").val();
      var searchweb = $("#searchweb").val();
      var dd_status = $("#dd_status").val();
      var search_input_all = $("#search_input_all").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/vendor_assessment/vendor_assessment_pdf_report.php?query=" + query +"&action=filter&fromDate=" + newfrmDate +"&toDate=" + newtoDate +"&incorporationDate=" + newincorporation_date +"&searchcomp_name=" + searchcomp_name +"&searchcomp_type=" + searchcomp_type +"&searchcont_no=" + searchcont_no +"&creator=" + creator +"&searchweb=" + searchweb +"&dd_status=" + dd_status +"&search_input_all=" + search_input_all);

   }
</script>