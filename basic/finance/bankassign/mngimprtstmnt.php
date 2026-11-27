<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); 
require_once '../../new_header.php';
?>
<style>
    .btn-font{
        font-size: 11px !important;
    }
</style>
<title>Manage Import Statements : Suryam Group</title>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <a href="<?php echo SITE_URL; ?>/basic/finance/addbankacc.php" class="btn btn-primary btn-xs fw-bolder btn-font">ADD BANK ACCOUNT</a>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Statement Imports</h5>
                                <marquee><p class="mb-0 text-danger">Imports Bank Statement For Assignment</p></marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1"> 
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/bank_import/mngledgerdetails.php" class="btn btn-primary btn-xs fw-bolder btn-font">GET LEDGER EXCEl</a>
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/bank_import/mngbankimportdetails.php" class="btn btn-primary btn-xs fw-bolder btn-font">GET IMPORT EXCEl</a>
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/importbnk_statement.php" class="btn btn-primary btn-xs fw-bolder btn-font">IMPORT BANK STATEMENT</a>
                                    <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngbankacc.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                </div>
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
                                                        <a href="mngimprtstmnt.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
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
                                                $result1 = "SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1'";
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
        var limit = $('#maxRows').val();
        var pgNm = "StatementImports";
        if(start!=""){
            var start= "0"; 
        }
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
            url:"get_mngimprtstmnt.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start},                    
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
    function downloadexcel() {
        var pgNm = "StatementImports";
        var query = "<?php echo $result1;?>";
        var org_name = $('#org_name').val(); 
        var bnkacc_id = $('#bnkacc_id').val();
        var is_approved = $('#is_approved').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        if(org_name !=''){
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
            sortby = " ORDER BY x.id DESC"; //change by rani
        }
        query += sortby;
        $.ajax({
            url: "mngimprtstmnt_download.php",
            method: "POST",
            data:{query:query,pageName:pgNm}, 
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'bankimprtstmnt.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }
</script>
