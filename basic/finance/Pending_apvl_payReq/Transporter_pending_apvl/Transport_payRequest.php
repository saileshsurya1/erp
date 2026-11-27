<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$presentDt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'pending';?>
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
   /**.table_column_filter */
   .table_column_filter .toggles input {
   margin: 0;
   margin-right: 10px;
   }
   .table_column_filter .toggles span {
   font-size: 12px;
   }

   #Trns_pay_req th.actv,
   #Trns_pay_req td.actv {
        display: table-cell;
   }
   
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #Trns_pay_req thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }
    
   @media (min-width: 320px) and (max-width: 480px){
      #Trns_pay_req thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
      .top-sec {
            margin-top: 30%;
      }
    }
</style>
<title>Transporter Payment Pending Report: Suryam Group</title>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div id="page-wrapper">
   <section class="top-sec animatePageIn" id="pageContent">
      <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                     <?php
                        if (!isset($_GET['tab_type'])) {
                              $bgc = '#007BFF; color:black';
                              $atv = 'active';
                        } else {
                              $bgc = 'white';
                              $atv = '';
                        }
                        ?>
                     <?php
                        if (isset($ttype) && $ttype == "hld") {
                              $hgc = '#007BFF; color:black';
                              $hatv = 'active';
                        } else {
                              $hgc = 'white ';
                              $hatv = '';
                        }
                        
                        $url = "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php";
                        $menuid = getMenuById($con, $url);
                        $table = 'fin_all_pay_request';  // main table
                        $field = 'payreq_status'; // main table approval status filed name
                        $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
                        $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
                        $historytable = 'fin_payreq_aprvl_msg';  // history table name 
                        $typefield = 'request_for';
                        $typevalue = 'Transporter';
                        $sub_prjvar='sub_prj';
                        $dtlsrefidcol = "payreqid";
                        $dtlsstatuscol = "payreq_status";
                        $dtlsapprovercol ="stat_msg_by";
                        $tblid = 'id';
                        $amntfield = "payreq_amt";
                        $stageColNmHistory = "reqaprvstg";
                        $orgnid_nm = "organisation_id";
                        $group_id_nm = "group_id";
                        $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm,$group_id_nm);
                        
                        $count= $ld[0];
                        
                        $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Transporter'";
                        $res3 = mysqli_query($con, $sql);
                        $Hldcount = mysqli_num_rows($res3);
                        
                        ?>
                     <ul class="nav nav-tabs">
                        <li class="p-1 pb-0 <?php echo $atv; ?> <?php echo ($tab_type == 'all') ? 'active' : ''; ?>"><a href="Transport_payRequest.php" onclick="getPagination('10')" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                        <li class="p-1 pb-0 <?php echo $hatv; ?><?php echo ($tab_type == 'hld') ? 'active' : ''; ?>"><a href="Transport_payRequest.php?tab_type=hld" onclick="getPagination('4')" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                     <h4 class="m-0 mt-1 pt-1 text-center">Transport Pending Payment Request List</h4>
                  </div>
                  <div class=" col-lg-4 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div style="margin-left: auto; width:fit-content;">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()"  title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadallexcel()"  title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="alltab">
                        <div class="panel-heading">
                           <div class="row">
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
                                          <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur ="getDatasp('1', '0','')">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="req_no" id="req_no" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Request No</option>
                                          <?php
                                             $reqno_list = mysqli_query($con, "SELECT DISTINCT id,pr_num FROM fin_all_pay_request WHERE request_for='Transporter' ORDER BY id ASC");
                                             while ($req_no = mysqli_fetch_object($reqno_list)) {
                                                 echo "<option value='{$req_no->pr_num}'>{$req_no->pr_num}</option>";
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="organisation" id="organisation" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option class="w3-opacity" value="">Organisation</option>
                                          <?php
                                             $organisation_list = mysqli_query($con, "SELECT id,organisation FROM prj_organisation ORDER BY `organisation` ASC");
                                             while ($org = mysqli_fetch_object($organisation_list)) {
                                                 echo "<option value='{$org->id}'>{$org->organisation}</option>";
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="reqby" id="reqby" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">---- Select Employee ----</option>
                                          <?php echo getEmployeeselectOption($con); ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="partynm" id="partynm" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <?php
                                            $partynm = 'transport_name';
                                            $pancol = 'pan';
                                            $tancol = 'tsnprt_tan';
                                            $lnkwith = 'prj_transport';
                                            echo getDebtorTypeDetails($con, $partynm,$pancol,$tancol,$lnkwith,'');
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="project" id="project" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Project </option>
                                          <?php
                                             $gstqry = "SELECT id,pname FROM prj_project ORDER BY pname ASC";
                                             $fetchgstqry = mysqli_query($con, $gstqry);
                                             
                                             while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                 echo '<option value="' .
                                                     $getgstin->id .
                                                     '">' .
                                                     $getgstin->pname .
                                                     "</option>";
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="subproj" id="subproj" class="form-control select2" onChange="getDatasp('1', '0','')">
                                          <option value="">Sub Project </option>
                                          <?php
                                             $gstqry = "SELECT id,spname FROM prj_subproject ORDER BY spname ASC";
                                             $fetchgstqry = mysqli_query($con, $gstqry);
                                             
                                             while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                 echo '<option value="' .
                                                     $getgstin->id .
                                                     '">' .
                                                     $getgstin->spname .
                                                     "</option>";
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group input-group mb-0">
                                       <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                       <span class="input-group-btn">
                                       <button class="btn btn-primary" type="button" onClick="getDatasp('', 0,'1')">
                                       <i class="fa-solid fa-magnifying-glass"></i>
                                       </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-4 col-md-3 col-xs-3"></div>
                                 <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12 ">
                                    <select class="form-control" name="maxRow" id="maxRows" onChange="getDatasp('1', '0','')">
                                      <option value="10">10</option>
                                       <option value="25">25</option>
                                       <option value="50">50</option>
                                       <option value="100">100</option>
                                       <option value="200">200</option>
                                       <option value="5000">Show ALL Rows</option>
                                </select>
                                 </div>
                                 <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                    <div class="pull-right">
                                       <a class="btn btn-bitbucket mr-1 pull-left" onclick="clearForm()"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                           </div>
                        </div>
                        <div class="table-responsive mystys" role="region" aria-labelledby="HeadersCol" tabindex="0" class="rowheaders">
                           <table class="table table-striped table-bordered table-hover w-100" id='Trns_pay_req' style="margin-bottom:0px">
                              <thead class="bg-dark">
                                 <tr>
                                    <th id="Sl">Sl. No.</th>
                                    <th id="RequestNo">Request No</th>
                                    <th id="Organisation">Organisation</th>
                                    <th id="RequestBy">Request By</th>
                                    <th id="RequestDt">Request Date</th>
                                    <th id="RequestAmnt">Request Amount</th>
                                    <th id="AmnTyp">Amount Type</th>
                                    <th id="PartyNm">Party Name</th>
                                    <th id="ProjectNm">Project Name</th>
                                    <th id="SProjectNm">Sub-Project Name</th>
                                    <th id="Status">Status</th>
                                    <th id="Statusdetl">Status Details</th>
                                    <th id="Action">Action </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    if ($ttype == 'pending') {
                                        $stats = "(a.`payreq_status` = '0' OR a.`payreq_status` = '2')";
                                        $url = 'finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php';
                                        $menuid = getMenuById($con, $url);
                                        $sessionid = $_SESSION['ERP_SESS_ID'];
                                        $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                        $res = mysqli_query($con, $sql);
                                        $stage_details = mysqli_fetch_object($res);
                                        $stage_no = $stage_details->stage_no;
                                        $prllel_id = $stage_details->is_parallel;
                                        $min_amnt = $stage_details->min_amt;
                                        $max_amnt = $stage_details->max_amt;
                                        $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                        if ($stage_no == 0) {
                                           if ($prllel_id == '1') {
                                              $stagevalue = $totalapprovalstage - 1;
                                              $result1 = "SELECT a.* FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN prj_transport f ON (a.party_name = f.id) WHERE a.request_for='Transporter' AND $stats AND  (a.current_aprvl_stage = '" . $stagevalue . "' OR a.current_aprvl_stage < '" . $stagevalue . "')";
                                           } else {
                                              $result1 = "SELECT a.* FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN prj_transport f ON (a.party_name = f.id) WHERE a.request_for='Transporter' AND $stats";
                                           }
                                        } else {
                                           if ($prllel_id == '1') {
                                    
                                              $result1 = "SELECT a.* FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN prj_transport f ON (a.party_name = f.id) WHERE a.request_for='Transporter' AND $stats";
                                           }else{
                                               $result1 = "SELECT a.* FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN prj_transport f ON (a.party_name = f.id) WHERE a.request_for='Transporter' AND $stats";
                                           }
                                        }
                                    } else if ($ttype == 'hld'){
                                          $result1 = "SELECT a.* FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_organisation e ON (a.organisation_id=e.id) LEFT JOIN prj_transport f ON (a.party_name = f.id) LEFT JOIN fin_payreq_aprvl_msg w ON (w.payreqid = a.pay_request_id) WHERE a.payreq_status='4' AND w.stat_msg_by = '$sessionid' AND w.payreq_status='4' AND a.request_for = 'Transporter'";
                                    }
                                    ?>
                              </tbody>
                           </table>
                        </div>
                        <div id="rows_count"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Modal -->
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
   $(document).ready(function() {
         let th = $('#Trns_pay_req th').map(function() {
               return $(this).text();
         }).get();
         $('.table_column_filter .toggles').append(
               $.map(th, function(ele) {
                     return `<label>
                               <input type="checkbox" value="${ele}">
                               <span>${ele}</span>
                           </label>`;
               }).join('')
         );
         $('.table_column_filter .toggles :checkbox').prop('checked', true);
         let $form = $('.table_column_filter .toggles :checkbox');
   
         function toggleColumn(event) {
               let value = event.target.value;
               let status = event.target.checked;
               if (value == 'all') {
                     if (status) {
                           $('#Trns_pay_req td, #Trns_pay_req th').show();
                           $('.table_column_filter .toggles :checkbox').prop('checked', true);
                     } else {
                           $('#Trns_pay_req td, #Trns_pay_req th').hide();
                           $('.table_column_filter .toggles :checkbox').prop('checked', false);
                     }
                     $('#Trns_pay_req td, #Trns_pay_req th').toggle(status);
               } else {
                     $('#Trns_pay_req td:nth-child(' + (th.indexOf(value) + 1) + '), #Trns_pay_req th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
               }
         }
         $form.on('change', toggleColumn);
   
        var genType = getParameterByName('tab_type') || 'all';
        var intValue = getTabValueByGenType(genType);
       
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
   
       function getTabValueByGenType(genType) {
           switch (genType) {
               case 'hld':
                   return '4';
               default:
                   return '10'; // Default to 'all'
           }
       }
   
   });
   $(".table_filtericon").click("on", function() {
         $(".table_column_filter").toggleClass("open");
   });
</script>
<script>
   var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
   if (ttype == "") {
         ttype = 'all'
   }
   
   function mstSurp(current, start, typeS) {
         var altbsurch = $("#altbsurch").val();
         if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
               getDatasp(current, start, typeS);
         } else {
               var len = altbsurch.length;
               if (len === 3 || len >= 3) {
                     getDatasp(current, start, typeS);
               }
         }
   }
   
   function clearForm() {
     location.reload();
   
   }
   //for excel & pdf
   function getPagination(intValue) {
     $("#tabValue").val(intValue);
   }
   var module          = "Finance";
   var sub_module      = "Payment";
   var sub_sub_module  = "Transport Payment";
   var sub_sub_module2 = "";
   var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
   function downloadexcel() {
     var query            = "<?php echo $result1; ?>";
     var tabValue         = $('#tabValue').val();
     var req_no           = $('#req_no').val();
     var date1            = $("#from_date").val();
     var fromDate         = date1.split("-").reverse().join("/");
     var date2            = $("#to_date").val();
     var toDate           = date2.split("-").reverse().join("/");
     var organisation     = $("#organisation").val();
     var reqby            = $("#reqby").val();
     var partynm          = $("#partynm").val();
     var project          = $('#project').val();
     var subproj          = $('#subproj').val();
     var search_input_all = $('#altbsurch').val();
       window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest_excel.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&partynm=" + partynm + "&project=" + project + "&subproj=" + subproj + "&search_input_all=" + search_input_all );
      allActivity("Download Excel File");

   }
   function downloadpdf() {
     var query            = "<?php echo $result1; ?>";
     var tabValue         = $('#tabValue').val();
     var req_no           = $('#req_no').val();
     var date1            = $("#from_date").val();
     var fromDate         = date1.split("-").reverse().join("/");
     var date2            = $("#to_date").val();
     var toDate           = date2.split("-").reverse().join("/");
     var organisation     = $("#organisation").val();
     var reqby            = $("#reqby").val();
     var partynm          = $("#partynm").val();
     var project          = $('#project').val();
     var subproj          = $('#subproj').val();
     var search_input_all = $('#altbsurch').val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest_pdf.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&partynm=" + partynm + "&project=" + project + "&subproj=" + subproj + "&search_input_all=" + search_input_all );
      allActivity("Download PDF File");
   }
   function downloadallexcel() {
     var query            = "<?php echo $result1; ?>";
     var tabValue         = $('#tabValue').val();
     var req_no           = $('#req_no').val();
     var date1            = $("#from_date").val();
     var fromDate         = date1.split("-").reverse().join("/");
     var date2            = $("#to_date").val();
     var toDate           = date2.split("-").reverse().join("/");
     var organisation     = $("#organisation").val();
     var reqby            = $("#reqby").val();
     var partynm          = $("#partynm").val();
     var project          = $('#project').val();
     var subproj          = $('#subproj').val();
     var search_input_all = $('#altbsurch').val();
       window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest_all_excel.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&reqby=" + reqby + "&partynm=" + partynm + "&project=" + project + "&subproj=" + subproj + "&search_input_all=" + search_input_all );
       allActivity("Download All Excel File");
   }
   
   function handleDateSelection() {
         var startDate = document.getElementById("fdate").value;
         var endDate = document.getElementById("todate").value;
         getDatasp('', 0, '1');
   }
   
   function getDatasp(current, start, getType) {
           var query            = "<?php echo $result1; ?>";
           var tabValue         = $('#tabValue').val();
           var req_no           = $('#req_no').val();
           var date1            = $("#from_date").val();
           var fromDate         = date1.split("-").reverse().join("/");
           var date2            = $("#to_date").val();
           var toDate           = date2.split("-").reverse().join("/");
           var organisation     = $("#organisation").val();
           var reqby            = $("#reqby").val();
           var partynm          = $("#partynm").val();
           var project          = $('#project').val();
           var subproj          = $('#subproj').val();
           var search_input_all = $('#altbsurch').val();
   
           if (fromDate != '' && toDate != '') {
               query += " AND DATE(a.payreq_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
           }
           if (req_no) {
           query +=" AND a.pr_num = '" + req_no + "' ";
           }
           if (organisation) {
           query +=" AND a.organisation_id = '" + organisation + "' ";
           }
           if (reqby) {
            query +=" AND a.payreq_by_id  = '" + reqby + "' ";
           }
           if (partynm) {
           query +=" AND a.party_name = '" + partynm + "' ";
           }
           if (project) {
            query +=" AND a.project_id = '" + project + "' ";
           }
           if (subproj) {
            query += " AND a.sub_prj = '" + subproj + "' ";
           }
   
           if (search_input_all != '') {
               var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD','YYYY-MM-DD'];
               var is_date = false;
               for (var i = 0; i < possible_formats.length; i++) {
                   var format = possible_formats[i];
                   var date = moment(search_input_all, format, true);
                   if (date.isValid()) {
                       var search_input_all1 = date.format('YYYY-MM-DD');
                       query += " AND (DATE(a.payreq_dt) = '" + search_input_all1 + "')";
   
                       is_date = true;
                       break;
                   }
               }
               if (!is_date) {
                   query += " AND ( e.`organisation` LIKE '%" + search_input_all + "%' " + 
                           "OR d.fullname LIKE '%" + search_input_all + "%' " + 
                           "OR DATE_FORMAT(a.payreq_dt, '%d-%m-%Y') LIKE '%" + search_input_all + "%' " + 
                           "OR a.payreq_amt LIKE '%" + search_input_all + "%' "  + 
                           "OR b.pname LIKE '%" + search_input_all + "%' " +
                           "OR c.spname LIKE '%" + search_input_all + "%' " +  
                           "OR a.order_num LIKE '%" + search_input_all + "%' " + 
                           "OR a.pr_num LIKE '%" + search_input_all + "%' " + 
                           "OR f.transport_name LIKE '%" + search_input_all + "%' " + 
                           "OR a.amt_type LIKE '%" + search_input_all + "%' )";
               }
          }
        
         var limit = $('#maxRows').val();
         $('#Trns_pay_req td, #Trns_pay_req th').show();
         $('.table_column_filter .toggles :checkbox').prop('checked', true);
   
         var pgNm = "Transportpnd"
         if (start != "") {
               var start = "0";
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
               sortby = " ORDER BY a.`id` DESC ";
           }
           if (field == 'Sl') {
               query += " ORDER BY a.`id` ";
           } else if (field == 'RequestNo') {
               query += " ORDER BY a.`id` ";
           } else if (field == 'Organisation') {
               query += " ORDER BY e.organisation ";
           } else if (field == 'RequestBy') {
               query += " ORDER BY d.fullname ";
           } else if (field == 'RequestDt') {
               query += " ORDER BY a.payreq_dt ";
           } else if (field == 'RequestAmnt') {
               query += " ORDER BY a.`payreq_amt` ";
           } else if (field == 'AmnTyp') {
               query += " ORDER BY a.`amt_type` ";
           } else if (field == 'PartyNm') {
               query += " ORDER BY f.transport_name ";
           } else if (field == 'ProjectNm') {
               query += " ORDER BY b.pname ";
           } else if (field == 'SProjectNm') {
               query += " ORDER BY c.spname ";
           } else if (field == 'Status') {
               query += " ORDER BY a.id ";
           } else if (field == 'Statusdetl') {
               query += " ORDER BY a.id ";
           } else if (field == 'Action') {
               query += " ORDER BY a.id ";
           }
   
           query += sortby;
        
         if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type
   
         } else {
            let reloadCount = localStorage.getItem("reloadCount") || 0;
               $.ajax({
                     url: "Ajax_request_response_Trns.php",
                     method: "POST",
                     data: {
                           query: query,
                           page: current,
                           limit: limit,
                           pageName: pgNm,
                           tabName: ttype,
                           start: start
                     },
                     beforeSend: function() {
                       $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                   },
                     success: function(data) {
                           var obj = jQuery.parseJSON(data);
                           $('tbody').html(obj['tbl']);
                           $('#rows_count').html(obj['pgHtml']);

                           // Convert count to number
                           reloadCount = parseInt(reloadCount);
                           // ✅ Reload only once
                           if (reloadCount < 1) {
                                 $('tbody').html(`
                                    <div id="preloader-background">
                                       <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                                       <svg id="centre-logo" width="0.833in" height="0.931in">
                                             <image x="0px" y="0px" width="70px" height="70px"
                                                xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                                       </svg>
                                    </div>
                                 `);
                                 localStorage.setItem("reloadCount", reloadCount + 1);
                                 setTimeout(() => {
                                    location.reload();
                                 }, 1000);
                                 //alert("Hi");
                           } else {
                                 // Reset the count so next time it can reload again
                                 localStorage.removeItem("reloadCount");
                           }
                     }
               })
         }
   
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
   
   function navPage(current) {
         $('li.page-item').removeClass('active');
         $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
         getDatasp(current, '');
   }
   $(document).ready(function() {
         getDatasp(1, '0', '');
         $('#Trns_pay_req th').addClass('sorting');
   });
   $('#Trns_pay_req th').on("click", function() {
         if ($(this).hasClass("desc")) {
               $('#Trns_pay_req th').removeClass('desc');
               $('#Trns_pay_req th').removeClass('asc');
               $(this).addClass('asc');
         } else {
               $('#Trns_pay_req th').removeClass('desc');
               $('#Trns_pay_req th').removeClass('asc');
               $(this).addClass('desc');
         }
         getDatasp(1, '0', '');
   });

   function allActivity(action) {
      $.ajax({
         url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
         method: 'POST',
         data: {
         module: module,
         sub_module: sub_module,
         sub_sub_module: sub_sub_module,
         sub_sub_module2: sub_sub_module2,
         sts_dtls: action,
         module_dtls: module_dtls,
         ip_address: ip_address,
         sessionid: sessionid
         },
         success: function (response) {
         console.log('All Activity logged:', response);
         },
         error: function (xhr, status, error) {
         console.error('Error in All Activity AJAX request:', error);
         }
      });
   }
</script>

<?php
// for details of pan,department of party name
function getDebtorTypeDetails($con, $partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype='') {
    $options = '<option value="">---- Select Transporter ----</option>';
    
    $table = mysqli_real_escape_string($con, $lnkwith);

    $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1'";

    if ($dbtrtype) {
        $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
    }

    $query = mysqli_query($con, $query_str);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $pan = '';
            if ($row['pan_or_tan_prefer'] == 0) {
                $pan = $row[$panColumn];
            } elseif ($row['pan_or_tan_prefer'] == 1) {
                $pan = $row[$tanColumn];
            }

            // Get state name
            $state = '';
            $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
            if ($statede = $getstate->fetch_object()) {
                $state = $statede->sname;
            }

            $phone = htmlspecialchars($row['bilphone']);
            $depart = htmlspecialchars($row['dprtmnt']);
            $partyName = htmlspecialchars($row[$partyColumn]);

            $optionName = $partyName . ' (' . htmlspecialchars($pan) . ', ' . htmlspecialchars($state) . ', ' . $phone . ', ' . htmlspecialchars($depart) . ')';

            $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . $optionName . '</option>';
        }
    }
    
    return $options;
}
?>