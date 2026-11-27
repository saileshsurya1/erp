<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once '../../new_header.php';
?>
<title>Expense register : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/expense/panel/css/common_css.css" rel="stylesheet">

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Expense register</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label><b>Expense For:</b></label>
                                                    <select name="eid" id="eid" class="form-control select2">
                                                        <option value="">--Select Employee--</option>
                                                        <?php
                                                            $pq = "SELECT id,fullname FROM mstr_emp"; 
                                                            $pfq=mysqli_query($con,$pq); 
                                                            while ($pgq = mysqli_fetch_object($pfq))
                                                            { 
                                                            $selected = ( $pgq->id==$_GET['eid'] ? ' selected' : '' );
                                                            echo '<option value="'.$pgq->fullname.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Reference No.:</b></label>
                                                    <select name="refn_no" id="refn_no" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Reference No.--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT `ref_no` FROM `exp_journal_entry` ORDER BY id ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->ref_no . '">' . $fetch->ref_no . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Amount:</b></label>
                                                    <input type="text" class="form-control" name="amnt" id="amnt" onkeyup="load_data('', 0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Project</label>
                                                     <select class="form-control select2" name="projectnm" id="projectnm">
                                                           <option class="w3-opacity" value=""> ---Select Project ---  </option>
                                                           <?php
                                                           $result =  mysqli_query($con, "SELECT y.`pname`, y.`id` FROM `exp_payment_request` x,`prj_project` y WHERE x.`project_id`=y.`id` AND  x.`status`='1' Group BY y.`pname`");
                                                           while ($fetch = mysqli_fetch_object($result)) 
                                                           {
                                                              echo '<option value="'.$fetch->pname.'">'. $fetch->pname.'</option>';
                                                           }
                                                           ?>
                                                     </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Sub Project:</b></label>
                                                     <select id="subprojectid" name="subproject" class="form-control select2">
                                                       <option class="w3-opacity" value=""> ---Select Sub Project ---  </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Expense Head</label>
                                                     <select class="form-control select2" name="exphd" id="exphd">
                                                           <option class="w3-opacity" value=""> ---Select Project ---  </option>
                                                           <?php $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                                           while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                             $selected = ( $fthbms->id==$_GET['expres'] ? ' selected' : '' );
                                                             echo '<option value="'.$fthbms->id.'"'.$selected.'>'.$fthbms->subtypenm.'</option>';
                                                           } ?>
                                                     </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Organization:</b></label>
                                                     <select id="organid" name="organid" class="form-control select2">
                                                       <option class="w3-opacity" value=""> ---Select Organization ---  </option>
                                                        <?php 
                                                       $pq = "SELECT * FROM `prj_organisation` where status='1'";
                                                       $pfq=mysqli_query($con,$pq);
                                                       while ($pgq = mysqli_fetch_object($pfq)) {
                                                       $selected = ( $pgq->id==$_GET['orgnstn'] ? ' selected' : '' );
                                                       echo '<option value="'.$pgq->organisation.'"'.$selected.'>'.$pgq->organisation.'</option>';
                                                       } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Expense date:</label>
                                                    <input type="date" name="exp_date" id="exp_date" class="form-control" placeholder="To Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3" style="display:none;">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th class="text-center">Slno</th>
                                                <th class="text-center" id="refrn_no">Ref No.</th>
                                                <th class="text-center" id="expe_dt">Expense date</th>
                                                <th class="text-center" id="fullname">Expense For</th>
                                                <th class="text-center" id="expn_head">Expense Head</th>
                                                <th class="text-center" id="subcat">Sub Category</th>
                                                <th class="text-center" id="prjct">Project</th>
                                                <th class="text-center" id="subprjct">Sub Project</th>
                                                <th class="text-center" id="orgnisation">Organization Name</th>
                                                <th class="text-center" id="total_amt">Total Amount</th>
                                                <th class="text-center" id="dept">Department</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center" id="create">Created On</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            $result ="SELECT j.`id`,j.`ref_no`,j.`employee_name`,j.`project`,j.`subproject`,j.`dt`,j.`total_amount`,j.`finl_aprvl`,j.`organisation`,j.`dt`,j.`created_by`,j.`created_on`,j.`status`,b.id AS expdid,b.`journal_id`,b.`amount`,b.`expense_reasons`,b.`expense_reasons_subgroup`,b.`exp_dt`, y.fullname, p.pname, psp.spname, o.organisation AS orgname,gs.`id` AS gsid,gs.`subtypenm`,gs.`lnkwith`,gs.`col_nm` FROM `exp_journal_entry` j, `exp_journal_expenditure` b, `mstr_emp` y, `prj_project` p, `prj_subproject` psp , `prj_organisation` o,fin_grouping_subtype gs WHERE j.`id`=b.`journal_id` AND j.`status`='1' AND j.`finl_aprvl`='1' AND j.employee_name = y.id AND j.project = p.id AND j.subproject = psp.id AND j.organisation = o.id AND gs.`id`=b.`expense_reasons`";
                                        ?>
                                        <tbody>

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
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function (){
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
        function toggleColumn(event){
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all'){
                if (status){
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                }else{
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    function load_data(current, start){
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
       
        var pgNm = "journallist_report";  //chetan 
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result;?>";
        
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date') .val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var exphd = $('#exphd').val();
        var organid = $('#organid').val();
        var amnt = $('#amnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if(fdt!='' && tdt!=''){
            query += " AND CAST(j.created_on AS date) >= '" + fdt + "' AND CAST(j.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND j.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND j.`created_on` = '"+tdt+"'";
        }
        if(expdt!=''){
            query += " AND b.`exp_dt` = '"+expdt+"'";
        }
        if(eid!=''){
            query += " AND y.fullname = '"+eid+"'";
        }
        if(refn_no!=''){
            query += " AND j.`ref_no` = '"+refn_no+"'";
        }
        if(projectnm!=''){
            query += " AND p.`pname` = '"+projectnm+"'";
        }
        if(subprojectid!='' && subprojectid!='0'){
            query += " AND psp.`spname` = '"+subprojectid+"'";
        }
        if(exphd!=''){
            query += " AND b.`expense_reasons` = '"+exphd+"'";
        }
        if(organid!=''){
            query += " AND o.`organisation` = '"+organid+"'";
        }
        if(amnt!=''){
            query += " AND b.`amount` LIKE '%" + amnt + "%'";
        }
        if(fullname!=''){
            query += " AND y.fullname = '"+fullname+"'";
        }
        if (altbsurch != '') {
            query += " AND (j.`ref_no` LIKE '%" + altbsurch + "%' OR b.`exp_dt` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR b.`amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR j.`created_on` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' )";
        }
        
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        }else{
            sortby = " ORDER BY j.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY j.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY b.`exp_dt`";
        }
        if(field =='expesht_no'){
            query += " ORDER BY j.`shtno`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if(field =='total_amt'){
            query += " ORDER BY b.`amount`";
        }
        if(field =='orgnisation'){
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'create') {
            query += " ORDER BY j.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY y.`fullname`";
        }

        query += sortby;
        console.log(query);
        $.ajax({
            url:"journallist_get_data.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                //alert(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                console.log(obj['tbl']);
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
    $(document).ready(function(){
        load_data(); 
        $('#pro_id th').addClass('sorting');            
    });
    $('#pro_id th').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
            
        } else{
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');

            
        }
        load_data(); 
    });  
</script>
<script>
    function downloadexcel() {
        var query = "<?php echo $result;?>";
        
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date') .val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var exphd = $('#exphd').val();
        var organid = $('#organid').val();
        var amnt = $('#amnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if(fdt!='' && tdt!=''){
            query += " AND CAST(j.created_on AS date) >= '" + fdt + "' AND CAST(j.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND j.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND j.`created_on` = '"+tdt+"'";
        }
        if(expdt!=''){
            query += " AND b.`exp_dt` = '"+expdt+"'";
        }
        if(eid!=''){
            query += " AND y.fullname = '"+eid+"'";
        }
        if(refn_no!=''){
            query += " AND j.`ref_no` = '"+refn_no+"'";
        }
        if(projectnm!=''){
            query += " AND p.`pname` = '"+projectnm+"'";
        }
        if(subprojectid!='' && subprojectid!='0'){
            query += " AND psp.`spname` = '"+subprojectid+"'";
        }
        if(exphd!=''){
            query += " AND b.`expense_reasons` = '"+exphd+"'";
        }
        if(organid!=''){
            query += " AND o.`organisation` = '"+organid+"'";
        }
        if(amnt!=''){
            query += " AND b.`amount` = '"+amnt+"'";
        }
        if(fullname!=''){
            query += " AND y.fullname = '"+fullname+"'";
        }
        if (altbsurch != '') {
            query += " AND (j.`ref_no` LIKE '%" + altbsurch + "%' OR b.`exp_dt` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR b.`amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR j.`created_on` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' )";
        }
        
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        }else{
            sortby = " ORDER BY j.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY j.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY b.`exp_dt`";
        }
        if(field =='expesht_no'){
            query += " ORDER BY j.`shtno`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if(field =='total_amt'){
            query += " ORDER BY b.`amount`";
        }
        if(field =='orgnisation'){
            query += " ORDER BY o.organisation";
        }
        if (field == 'create') {
            query += " ORDER BY j.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY y.`fullname`";
        }

        query += sortby;
        //alert(query);
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/report/journalregister_rprt_download_excel.php?query=" + query);
    }

    function downloadexcel_all() {
        var query = "<?php echo $result;?>";
        
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date') .val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var exphd = $('#exphd').val();
        var organid = $('#organid').val();
        var amnt = $('#amnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if(fdt!='' && tdt!=''){
            query += " AND CAST(j.created_on AS date) >= '" + fdt + "' AND CAST(j.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND j.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND j.`created_on` = '"+tdt+"'";
        }
        if(expdt!=''){
            query += " AND b.`exp_dt` = '"+expdt+"'";
        }
        if(eid!=''){
            query += " AND y.fullname = '"+eid+"'";
        }
        if(refn_no!=''){
            query += " AND j.`ref_no` = '"+refn_no+"'";
        }
        if(projectnm!=''){
            query += " AND p.`pname` = '"+projectnm+"'";
        }
        if(subprojectid!='' && subprojectid!='0'){
            query += " AND psp.`spname` = '"+subprojectid+"'";
        }
        if(exphd!=''){
            query += " AND b.`expense_reasons` = '"+exphd+"'";
        }
        if(organid!=''){
            query += " AND o.`organisation` = '"+organid+"'";
        }
        if(amnt!=''){
            query += " AND b.`amount` = '"+amnt+"'";
        }
        if(fullname!=''){
            query += " AND y.fullname = '"+fullname+"'";
        }
        if (altbsurch != '') {
            query += " AND (j.`ref_no` LIKE '%" + altbsurch + "%' OR b.`exp_dt` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR b.`amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR j.`created_on` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' )";
        }
        
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        }else{
            sortby = " ORDER BY j.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY j.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY b.`exp_dt`";
        }
        if(field =='expesht_no'){
            query += " ORDER BY j.`shtno`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if(field =='total_amt'){
            query += " ORDER BY b.`amount`";
        }
        if(field =='orgnisation'){
            query += " ORDER BY o.organisation";
        }
        if (field == 'create') {
            query += " ORDER BY j.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY y.`fullname`";
        }

        query += sortby;
        //alert(query);
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/report/journalregister_rprt_download_with_all_excel.php?query=" + query);
    }
</script>
<script type="text/javascript">
    $("#projectnm").change(function(){
        var projectnm = $("#projectnm").val();
        if( projectnm != '')
        {
            $.ajax({
              url:"sbprojectnm.php",
              data:{prjnm:projectnm},
              type:'POST',
              success:function(hulk) {
                var pd = $.trim(hulk);
                $("#subprojectid").html(pd);
              }
            });
        }
    })
</script>