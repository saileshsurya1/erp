<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); 
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');
$ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';

error_reporting(0);

?>
<title>Manage Import Statements : Suryam Group</title>
<style>
    .redcls{
        color:blue;
        font-weight:800px;
    }
    .wrap-text {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 150px; /* Adjust as needed */
    }
</style>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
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
                                $url = "finance/bankassign/mngbankacc.php";
                                $menuid = getMenuById($con, $url);
                                $table = 'fin_statement_preview';  // main table
                                $field = 'is_approved'; // main table approval status filed name
                                $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
                                $crt_empid = 'upload_by';  // creator employee id   // not necessarily
                                $historytable = 'bnkimp_req_aprvl_msg';  // history table name 
                                $typefield = '';
                                $typevalue = '';
                                $sub_prjvar='';
                                $dtlsrefidcol = "request_id";
                                $dtlsstatuscol = "req_status";
                                $dtlsapprovercol ="stat_msg_by";
                                $tblid = 'id';
                                $amntfield = "";
                                $stageColNmHistory = "reqaprvstg";
                                $orgid_nm = 'orgnstn_id';
                                $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgid_nm);
                                $count= $ld[0];
                                $sql = "SELECT z.* FROM fin_statement_preview z LEFT JOIN bnkimp_req_aprvl_msg a ON (a.request_id = z.id)  WHERE z.is_approved = '4' AND a.stat_msg_by = '$sessionid' AND a.req_status='4'";
                                $res3 = mysqli_query($con, $sql);
                                $Hldcount = mysqli_num_rows($res3);
                                ?>
                                <ul class="nav nav-tabs">
                                    <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="pending_mngimprtstmnt.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                                    <li class="p-1 pb-0 <?php echo $hatv; ?>"><a href="pending_mngimprtstmnt.php?tab_type=hld" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Statement Imports</h5>
                                <marquee><p class="mb-0 text-danger">Imports Bank Statement For Assignment</p></marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div style="margin-left: auto; width:fit-content;">
                                </div>
                            </div>
                        </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="">From Date:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="From Date">
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="">To Date:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="To Date">
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="">Organization:</label>
                                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Organization</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="">Bank Account Name:</label>
                                                    <select name="bnkacc_id" id="bnkacc_id" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Bank Account Name</option>
                                                        <?php $quryaccnum = mysqli_query($con, "SELECT DISTINCT x.bnkacc_id,z.accnm FROM `fin_statement_preview` x LEFT JOIN `fin_bankaccount` z ON x.`bnkacc_id`=z.`id` WHERE x.`status`='1'");
                                                        while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                            <option value="<?php echo $fetchaccnum->bnkacc_id; ?>"><?php echo $fetchaccnum->accnm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="">Approval Status:</label>
                                                    <select name="is_approved" id="is_approved" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Approval Status</option>
                                                        <option value="0">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="6">Rejected</option>
                                                    </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1 mt-2">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                           <option value="10">10</option>
                                                           <option value="25">25</option>
                                                           <option value="50">50</option>
                                                           <option value="100">100</option>
                                                           <option value="200">200</option>
                                                           <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                  </div>
                                             </div>
                                             <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1 mt-2">
                                                        <a href="pending_mngimprtstmnt.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
                                                    </div>
                                             </div>
                                           </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Statement Upload Date</th>
                                                <th class="text-center sorting">Organisation</th>
                                                <th class="text-center sorting">Bank Account Name</th>
                                                <th class="text-center sorting">Uploaded By</th>
                                                <th class="text-center sorting">Uploaded File</th>
                                                <th class="text-center sorting">Status</th>
                                                 <th class="text-center sorting">Status Details</th>
                                                <th class="text-center sorting">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php                                            
                                                if (!(isset($_GET['tab_type']))) {
                                                    $stats = "(x.`is_approved` = '0' OR x.`is_approved` = '2')";
                                                    $url = "finance/bankassign/mngbankacc.php";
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
                                                            $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM fin_statement_preview x LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id LEFT JOIN mstr_emp a ON x.upload_by = a.id WHERE $stats AND  (x.current_aprvl_stage = '" . $stagevalue . "' OR x.current_aprvl_stage < '" . $stagevalue . "')";
                                                        } else {
                                                            $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM fin_statement_preview x LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id LEFT JOIN mstr_emp a ON x.upload_by = a.id WHERE $stats";
                                                        }
                                                    } else {
                                                        if ($prllel_id == '1') {
                                                            $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM fin_statement_preview x LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id LEFT JOIN mstr_emp a ON x.upload_by = a.id WHERE $stats";
                                                        }else{
                                                            $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM fin_statement_preview x LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id LEFT JOIN mstr_emp a ON x.upload_by = a.id WHERE $stats";
                                                        }
                                                    }
                                                } else if ($ttype == 'hld'){
                                                    $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM fin_statement_preview x LEFT JOIN prj_organisation y ON x.orgnstn_id = y.id LEFT JOIN fin_bankaccount z ON x.bnkacc_id = z.id LEFT JOIN mstr_emp a ON x.upload_by = a.id LEFT JOIN `bnkimp_req_aprvl_msg` b ON (b.request_id = x.id) WHERE x.status = '1' AND x.`is_approved` = '4' AND b.stat_msg_by = '$sessionid' AND b.req_status='4'";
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
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function(){
       $('#listing_tableID th').addClass('sorting');  
        load_data(); 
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
    function validateDates() {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        if (fromDate && toDate && new Date(fromDate) > new Date(toDate)) {
            alert('From Date cannot be greater than To Date.');
            $('#from_date').val('');
        }
    }
    function load_data(current, start){
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all'
      }
        var limit = $('#maxRows').val();
        var pgNm = "pendingImport";
        if(start!=""){
            var start= "0"; }
            var query = "<?php echo $result1;?>";
            var org_name = $('#org_name').val(); 
            var bnkacc_id = $('#bnkacc_id').val();
            var is_approved = $('#is_approved').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            if(org_name!=''){
                query += " AND x.`orgnstn_id` = '"+org_name+"'";
            }
            if(bnkacc_id !=''){
                query += " AND x.`bnkacc_id` = '"+bnkacc_id+"'";
            }
            if(is_approved !=''){
                query += " AND x.`is_approved` = '"+is_approved+"'";
            }
            if(from_date != ''){
                query += " AND DATE(x.`upload_dt`) >= '" + from_date + "'";
            }
            if(to_date != ''){
                query += " AND DATE(x.`upload_dt`) <= '" + to_date + "'";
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
                sortby = " ORDER BY x.id DESC";
            }
        query += sortby;
        console.log(query);
        $.ajax({
            url:"get_pending_mngimprtstmnt.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,tabName: ttype,},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }
</script>
