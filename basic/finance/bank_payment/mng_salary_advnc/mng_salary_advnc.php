<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
// include_once('../../../approvalmatrixfunction.php');
require_once('payfunction.php');
require_once('payment_ajax.php');
?>

<?php
$tab = isset($_GET['tab']) ? $_GET['tab'] : "all";
$sessionid = $_SESSION['ERP_SESS_ID'];


$tab_all = mysqli_query($con, "SELECT x.id,y.id FROM `hr_earlysalary_request` x,hr_earlysalary_emi_details y WHERE x.`appr_status`='1' AND x.`payment_status` = '0' AND x.banking_status='0' AND x.early_sal_req_id = y.early_sal_req_id AND y.esadv_id!='' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`early_sal_req_id`)");
// ORDER BY `x.id` DESC
$total_all = mysqli_num_rows($tab_all);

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
</style>
<title>All Salary Advance: Suryam Group</title>

<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success my-1 p-1 text-center">All Salary Advance</h4>
         </div>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                     <ul class="nav nav-tabs" id="tab_menu" data-current-tab="<?php echo $tab; ?>">
                        <li class="<?php echo ($tab == 'all') ? 'active' : ''; ?>">
                           <a href="hr_earlysalary_all.php?tab=all" aria-expanded="true">All <span class="badge"><?php echo $total_all; ?></span></a>
                        </li>
                    </ul>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" name="tab" id="current_tab" value="<?php echo $_GET['tab'] ?>">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel_selected()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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

                                 <!-------  form-date -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>

                                 <!-------  to-date -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group date">
                                          <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
								<!-------- Request No ----------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="reqid" id="reqid" class="form-control select2" onchange="load_data('',0)">
                                          <option class="w3-opacity" value="">---REQUEST NO---</option>
                                          <?php
                                          $result = mysqli_query($con, "SELECT early_sal_req_id FROM hr_earlysalary_request ORDER BY early_sal_req_id DESC");
                                          while ($fetch = mysqli_fetch_object($result)) {
                                             echo '<option value="' . $fetch->early_sal_req_id . '">' . $fetch->early_sal_req_id . '</option>';
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 <!------- REQUEST BY -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">
                                          <option value=''>---REQUEST BY---</option>
                                          <?php
                                          $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                          $res1 = mysqli_query($con, $sql1);

                                          while ($row1 = mysqli_fetch_object($res1)) {

                                             $fetch = $row1->id;
                                             $name = getAllemployeedetails($con, $fetch);

                                             echo "<option value='" . $row1->id . "'>" . $name . "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
									<!------- REQUEST TO -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="req_to" id="req_to" required class="form-control select2" onchange="load_data()">
                                          <option value=''>--REQUEST TO---</option>
                                          <?php
                                          $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                          $res1 = mysqli_query($con, $sql1);

                                          while ($row1 = mysqli_fetch_object($res1)) {

                                             $fetch = $row1->id;
                                             $name = getAllemployeedetails($con, $fetch);

                                             echo "<option value='" . $row1->id . "'>" . $name . "</option>";
                                          }
                                          ?>
                                       </select>
                                    </div>
                                 </div>
                                 

                                

                                 <!-------  organisation -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="organisation" id="organisation" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">---ORGANISATION---</option>
                                          <?php
                                             $orgqry = "SELECT `id`,`organisation` FROM `prj_organisation` ORDER BY `id` ASC";
                                             $fetchorgqry = mysqli_query($con, $orgqry);

                                             while ($getorg = mysqli_fetch_object($fetchorgqry)) {
                                                echo '<option value="' . $getorg->id . '">' . $getorg->organisation . "</option>";
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>

                                 <!-------  project -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">---PROJECT---</option>
                                             <?php
                                                $prjqry = "SELECT `id`,`pname` FROM `prj_project` ORDER BY `id` ASC";
                                                $fetchprjqry = mysqli_query($con, $prjqry);

                                                while ($getprj = mysqli_fetch_object($fetchprjqry)) {
                                                   echo '<option value="' . $getprj->id . '">' . $getprj->pname . "</option>";
                                                }
                                                ?>
                                          </select>
                                       </div>
                                 </div>

                                 <!-------  subproject -------->
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="subproject" id="subproject" class="form-control select2" onchange="load_data('',0)">
                                          <option value="">---SUB PROJECT---</option>
                                             <?php
                                                $subprjqry = "SELECT `id`,`spname` FROM `prj_subproject` ORDER BY `id` ASC";
                                                $fetchsubprjqry = mysqli_query($con, $subprjqry);

                                                while ($getsubprj = mysqli_fetch_object($fetchsubprjqry)) {
                                                   echo '<option value="' . $getsubprj->id . '">' . $getsubprj->spname . "</option>";
                                                }
                                                ?>
                                       </select>
                                    </div>
                                 </div>

                        


                                 <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                       <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" autocomplete="off">
                                       <span class="input-group-btn">
                                          <button class="btn btn-primary" type="button">
                                             <i class="fa fa-search"></i>
                                          </button>
                                       </span>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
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

                                 <div class="col-lg-10 col-md-4 col-sm-3 col-xs-12">
                                    <div class="pull-right">
                                       <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                 <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                    <thead class="bg-dark">
                                       <tr class="bg-dark">
                                          
										<th id="id" class="text-center sorting">SL.NO</th>
										<th id="org" class="text-center sorting">Organisation Name</th>
										<th id="req_no" class="text-center sorting">Request No</th>
										<th id="reqby" class="text-center sorting">Request By</th>  
										<th id="reqdate" class="text-center sorting">Request Date</th>                           
										<th id="reqto" class="text-center sorting">Request To</th>
										<th id="pro" class="text-center sorting">Project Name</th>
										<th id="sub_pro" class="text-center sorting">Sub Project</th>
										<th id="totalamt" class="text-center sorting">Salary</th>
										<th id="totalamt" class="text-center sorting">Request amount</th>
										<th id="totalamt" class="text-center sorting">Payment Amount<br>(Total Amount)</th>
										<th id="bennm" class="text-center sorting">Beneficiary Name</th>
										<th id="benacc" class="text-center sorting">Beneficiary Account</th>
										<th id="benbank" class="text-center sorting">Beneficiary Bank</th>
										<th id="benbrc" class="text-center sorting">Bank Branch</th>    
										<th id="bensub" class="text-center sorting">Beneficiary Sub Type</th>
										<!-- <th id="ben_code" class="text-center sorting">Beneficiary Code</th>                           -->
										<th id="act" class="text-center sorting">Operations</th> 
                                       </tr>
                                    </thead>
                                    <tbody id="all_data">
                                       <?php
                                       
                                           
                                          $res = "SELECT x.id, x.emp_srvc_reg_id, x.early_sal_req_id, x.fullname_id,x.org_id, x.prj_id, x.subj_id,x.salary, x.esal_amount,x.created_on,x.appr_status,y.fullname,l.organisation, p.pname, sp.spname, hm.esadv_id,hm.esalapproved_amount FROM `hr_earlysalary_request` x INNER JOIN `hr_earlysalary_emi_details` hm ON x.`early_sal_req_id`=hm.`early_sal_req_id` LEFT JOIN `mstr_emp` y ON x.`fullname_id`=y.`id` LEFT JOIN `prj_organisation` l ON x.`org_id`=l.`id` LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id` LEFT JOIN `prj_subproject` sp ON x.`subj_id`=sp.`id` WHERE x.appr_status = 1 AND x.payment_status='0' AND x.banking_status='0' AND hm.esadv_id!='' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`early_sal_req_id`)";
                                       
                                           
                                      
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
   <!-- Modal Start -->
    <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" style="width: 50%;"> <!-- Set the width as per your requirement -->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body payment_details_body">
                    <div class="loader">
                        Please wait, Your request is processing.....
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	<div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body paymentmodal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title  text-center">Payment Alert</h4>
                </div>
                <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal -->
    <div class="modal fade" id="confirmationModal" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center">confirmation</h4>
                </div>
                <div class="modal-body confirmationModal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
            </div>
        </div>
    </div>
	<!-- Reject modal start -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">        
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="rejct_modlBody">
                    
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- it is show when confirmation Modal get any response -->
    <div class="modal fade" id="resultAlertModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body text-center" id="resultAlertMsg" style="padding:30px; font-size:15px;"></div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" id="resultAlertOkBtn">OK</button>
                </div>
            </div>
        </div>
    </div>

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
      let th = $('#listing_tableID th').map(function() {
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

      // Function to save visible columns to sessionStorage
      function saveVisibleColumns() {
         let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
               return $(this).val();
         }).get();
         sessionStorage.setItem('visibleColumns', JSON.stringify(visible));
      }

      // Function to apply column visibility from sessionStorage
      function applyColumnVisibility() {
         let savedColumns = JSON.parse(sessionStorage.getItem('visibleColumns') || 'null');
         if (!savedColumns) {
               // If no saved state, check all checkboxes by default
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
               return;
         }

         savedColumns = savedColumns.filter(col => col !== "all");

         let th = $('#listing_tableID th').map(function() {
               return $(this).text().trim();
         }).get();

         th.forEach(function(columnName, index) {
               let isVisible = savedColumns.includes(columnName);
               $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')')
                  .toggle(isVisible);
               $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
         });

         if (savedColumns.length === th.length) {
               $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
         } else {
               $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
         }
      }
      // CHECK ALL CHECKBOXES WHEN PAGE LOAD
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      let $form = $('.table_column_filter .toggles :checkbox');

      function toggleColumn(event) {
         let value = event.target.value;
         let status = event.target.checked;
         // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
         if (value == 'all') {
            if (status) {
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
         saveVisibleColumns();
      }
      $form.on('change', toggleColumn);
      // Apply saved column visibility on page load
      applyColumnVisibility();

      // Reset button click handler
      $('#resetBtn').on('click', function() {
         // Clear column visibility from sessionStorage
         sessionStorage.removeItem('visibleColumns');

         // Show all columns
         $('#listing_tableID td, #listing_tableID th').show();

         // Check all checkboxes
         $('.table_column_filter .toggles :checkbox').prop('checked', true);

         // Reload the page to reset all filters
         window.location.reload();
      });
   });

   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
   $(document).on('click', function(e) {
      // $(".table_column_filter").removeClass("open");
   });

   // Initialize both date pickers
   $('.date').datetimepicker({
      allowInputToggle: true,
      showClose: true,
      showClear: true,
      showTodayButton: true,
      format: 'DD-MM-YYYY', 
      useCurrent: false,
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
      }
   });

   $('#from_date, #to_date').each(function() {
      $(this).closest('.date').data("DateTimePicker").date(null);
   });

   // Prevent typing or paste
   $('#from_date, #to_date').on('keypress paste', function(e) {
      e.preventDefault();
   });

   $('#from_date').closest('.date').on('dp.change', function(e) {
      $('#to_date').closest('.date').data("DateTimePicker").minDate(e.date);
      var toVal = $('#to_date').closest('.date').data("DateTimePicker").date();
      if (toVal && e.date && toVal.isBefore(e.date, 'day')) {
         $('#to_date').val('');
      }
      load_data('', 0);
   });

   $('#to_date').closest('.date').on('dp.change', function(e) {
      $('#from_date').closest('.date').data("DateTimePicker").maxDate(e.date);
      var fromVal = $('#from_date').closest('.date').data("DateTimePicker").date();
      if (fromVal && e.date && fromVal.isAfter(e.date, 'day')) {
         $('#from_date').val('');
      }
      load_data('', 0);
   });

   function convertDateFormat(inputDate) {
      return inputDate
         ? moment(inputDate, 'DD-MM-YYYY').format('YYYY-MM-DD')
         : '';
   }
</script>

<script>
   function load_data(current, start, isInitialLoad = false){
	// alert("bfhfffffffffffffffffff")
      $('#listing_tableID td, #listing_tableID th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      var query = "<?php echo $res; ?>";
      if (start != ""){
         var start = "<?php echo $_SESSION['pgNum']; ?>";
      }

      var fromDate            = convertDateFormat($("#from_date").val());
      var toDate              = convertDateFormat($("#to_date").val());
	  var project             = $('#project').val();
      var Processed_by        = $('#p_name').val();
      var Processed_to        = $('#req_to').val();
      var request_id          = $('#reqid').val();
     //var joining_date        = convertDateFormat($('#joining_date').val());
    //   var department          = $('#department').val();
    //   var location            = $('#location').val();
      var organisation        = $('#organisation').val();
      var project             = $('#project').val();
      var subproject          = $('#subproject').val();
      //var status              = $('#status').val(); 
      var currentTab          = $("#current_tab").val();
      var search_input_all    = $('#search_input_all').val().trim();

      if (fromDate != '' && toDate != '') {
         query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
      }
    	if (Processed_by) {
         query += " AND x.fullname_id = '" + Processed_by + "' ";
      }
    	if (Processed_to) {
         query += " AND x.fullname_id = '" + Processed_to + "' ";
      }
	//   alert(query)
      if (request_id) {
         query += " AND x.early_sal_req_id = '" + request_id + "' ";
      }
    //   if (joining_date) {
    //      query += " AND x.doj = '" + joining_date + "' ";
    //   }
    //   if (department){
    //      query += " AND x.dept_id = '" + department + "' ";
    //   }
    //   if (location){
    //      query += " AND x.l_id = '" + location + "' ";
    //   }
      if (organisation) {
         query += " AND x.org_id = '" + organisation + "' ";
      }
      if (project) {
         query += " AND x.prj_id = '" + project + "' ";
      }
      if (subproject) {
         query += " AND x.subj_id = '" + subproject + "' ";
      }
	  
    //   if (status) {
    //      query += " AND x.`appr_status` IN (" + status + ") ";
    //   }
 
      if (search_input_all !== '') {
         var is_date = false;
         var dateFormats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD', 'DD-MM-YYYY HH:mm:ss'];

         for (var i = 0; i < dateFormats.length; i++) {
            var format = dateFormats[i];
            var date = moment(search_input_all, format, true);

            if (date.isValid()) {
               if (format === 'DD-MM-YYYY HH:mm:ss') {
                  // Full datetime match
                  var formattedDateTime = date.format('YYYY-MM-DD HH:mm:ss');
                  query += " AND (x.created_on = '" + formattedDateTime + "' OR x.doj = '" + formattedDateTime + "')";
               } else {
                  // Only date match
                  var formattedDate = date.format('YYYY-MM-DD');
                  query += " AND (DATE(x.created_on) = '" + formattedDate + "' OR x.doj = '" + formattedDateTime + "')";
               }
               is_date = true;
               break;
            }
         }

         if (!is_date) {
            query += " AND (x.fullname_id LIKE '%" + search_input_all + "%' || x.early_sal_req_id LIKE '%" + search_input_all + "%' || x.doj LIKE '%" + search_input_all + "%' || y.fullname LIKE '%" + search_input_all + "%' || l.organisation LIKE '%" + search_input_all + "%' || p.pname LIKE '%" + search_input_all + "%' || sp.spname LIKE '%" + search_input_all + "%' || x.created_on LIKE '%" + search_input_all  + search_input_all + "%' || x.salary LIKE '%" + search_input_all + "%' || x.esal_amount LIKE '%" + search_input_all + "%')";
         }
      }

      var limit = $('#maxRows').val();
      var pgNo = current;
      var tab_ID = $("#tab_menu").data("current-tab");
      // alert(tab_ID);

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
         sortby = " ORDER BY x.id DESC";
      }
	  if (field == 'proj') {
         query += " ORDER BY p.`pname`";
      }
	 if (field == 'emp_nm') {
         query += " ORDER BY y.`fullname`";
      }
      if (field == 'req_id') {
         query += " ORDER BY x.`id`";
      }
    //   if (field == 'doj') {
    //      query += " ORDER BY x.`doj`";
    //   }
      if (field == 'org') {
         query += " ORDER BY l.`organisation`";
      }
      if (field == 'proj') {
         query += " ORDER BY p.`pname`";
      }
      if (field == 'sub_proj') {
         query += " ORDER BY sp.`spname`";
      }
    //   if (field == 'dept') {
    //      query += " ORDER BY k.`dept_name`";
    //   }
    //   if (field == 'loc') {
    //      query += " ORDER BY z.`lname`";
    //   }
      if (field == 'sala') {
         query += " ORDER BY x.`salary`";
      }
      if (field == 'req_amut') {
         query += " ORDER BY x.`esal_amount`";
      }
      if (field == 'apve_amut') {
          query += " ORDER BY hm.`esalapproved_amount`";
      }
    //   if (field == 'id' || field == 'app_sta' || field == 'staa' || field == 'create' || field == 'operation') {
    //      query += " ORDER BY x.`id`";
    //   } 
      query += sortby;
      console.log(query);
      let reloadCount = isInitialLoad ? (localStorage.getItem("reloadCount") || 0) : 1;
      $.ajax({
         url: "mng_salary_advnc_ajax.php",
         method: "POST",
         data: {
            query: query,
            page: pgNo,
            limit: limit,
            pageName: 'all_earlysalary',
            tab_ID: tab_ID,
            start: start
         },
         beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function(data) {
            // console.log(data);
            // return false;
            var obj = jQuery.parseJSON(data);
            $('#all_data').html(obj['tbl']);
            $('#modal').html(obj['tbl1']);
            $('#rows_count').html(obj['pgHtml']);
            // Reapply column visibility after loading new data
            applyColumnVisibility();
            // Convert count to number
            reloadCount = parseInt(reloadCount);

            if (reloadCount < 1 && tab_ID === 'all') {
               //alert(reloadCount);
               $('tbody').html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>`);
               localStorage.setItem("reloadCount", reloadCount + 1);
               setTimeout(() => {
                  document.location = "<?php echo SITE_URL; ?>/basic/hr/salary_advance/hr_earlysalary_all.php?tab=all";
               }, 1000);
               //alert("Hi");
            } else {
               // Reset the count so next time it can reload again
               localStorage.removeItem("reloadCount");
            }
         }
      })
   }

   // Function to apply column visibility (needs to be accessible globally)
   function applyColumnVisibility() {
      let savedColumns = JSON.parse(sessionStorage.getItem('visibleColumns') || 'null');
      if (!savedColumns) return;

      savedColumns = savedColumns.filter(col => col !== "all");

      let th = $('#listing_tableID th').map(function() {
         return $(this).text().trim();
      }).get();

      th.forEach(function(columnName, index) {
         let isVisible = savedColumns.includes(columnName);
         $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')').toggle(isVisible);
      });
   }

   function navPage(current) {
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
   }

   // $(document).ready(function() {
   //    load_data(1, '', true); // allow auto reload ONLY on first page load
   //    $('#listing_tableID th').addClass('sorting');
   // });
   $(document).ready(function() {
      load_data();
      $('#listing_tableID th').addClass('sorting');
   });

   $('#listing_tableID th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('#listing_tableID th').removeClass('desc');
         $('#listing_tableID th').removeClass('asc');
         $(this).addClass('asc');

      } else {
         $('#listing_tableID th').removeClass('desc');
         $('#listing_tableID th').removeClass('asc');
         $(this).addClass('desc');
      }
      load_data();
   });
</script>

<script>
   // Activity Log 
   // var module = "HR";
   // var sub_module = "Salary Advance";
   // var sub_sub_module = "Early Salary";
   // var sub_sub_module2 = "All Early Salary Report";
   // var module_dtls = "hr/salary_advance/hr_earlysalary_all.php?tab=all";
   // var sessionid = "<?php //echo $_SESSION['ERP_SESS_ID']; ?>";
   // var ip_address = "<?php// echo $_SERVER['REMOTE_ADDR']; ?>";

   function downloadexcel_selected() {
      var form = document.createElement("form");
      form.method = "POST";
      form.action = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salary_advnc/early_salary_list_view_excel.php";
      form.target = "_blank";

      // Safely escaped query from PHP
      var query = "<?php echo addslashes($res); ?>";

      var fields = {
         query: query,
         fromDate: convertDateFormat($("#from_date").val()),
         toDate: convertDateFormat($("#to_date").val()),
         Processed_by: $("#p_name").val(),
         Processed_to: $("#req_to").val(),
         request_id: $("#reqid").val(),
         organisation: $("#organisation").val(),
         project: $("#project").val(),
         subproject: $("#subproject").val(),
         joining_date: convertDateFormat($('#joining_date').val()),
         department: $("#department").val(),
         location: $("#location").val(),
         status: $("#status").val(),
         tab: $("#tab").data("current-tab"),
         mode: "excellist",
         search_input_all: $("#search_input_all").val().trim()
      };
      for (var key in fields) {
         var input = document.createElement("input");
         input.type = "hidden";
         input.name = key;
         input.value = fields[key];
         form.appendChild(input);
      }

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);

      allActivity("Download Excel");
   }

  
   
</script>
<script>
function downloadpdf() {
      var form = document.createElement("form");
      form.method = "POST";
      form.action = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salary_advnc/early_salary_list_view_pdf.php";
      form.target = "_blank";

      // Safely escaped query from PHP
      var query = "<?php echo addslashes($res); ?>";

      var fields = {
         query: query,
         fromDate: convertDateFormat($("#from_date").val()),
         toDate: convertDateFormat($("#to_date").val()),
         Processed_by: $("#p_name").val(),
         request_id: $("#reqid").val(),
         organisation: $("#organisation").val(),
         project: $("#project").val(),
         subproject: $("#subproject").val(),
         tab: $("#tab").data("current-tab"),
         mode: "listdata",
         search_input_all: $("#search_input_all").val().trim()
      };
      // alert(fields)
      for (var key in fields) {
         var input = document.createElement("input");
         input.type = "hidden";
         input.name = key;
         input.value = fields[key];
         form.appendChild(input);
      }

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);

      allActivity("Download PDF");
   }
   
   
</script>