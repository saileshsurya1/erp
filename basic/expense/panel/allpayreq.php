<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once '../../new_header.php';
?>
<title>All Payment Request : Suryam Group</title>

<link href="<?php echo SITE_URL; ?>/basic/expense/panel/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">All Payment Request</h4>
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
                                                    <label for="pid"><b>Request By</b></label>
                                                    <select name="rby" id="rby"  class="form-control select2">
                                                        <option value="">--Select Employee--</option>
                                                        <?php
                                                            $pq = "SELECT id,fullname FROM mstr_emp"; 
                                                            $pfq=mysqli_query($con,$pq); 
                                                            
                                                            while ($pgq = mysqli_fetch_object($pfq))
                                                            { 
                                                            $selected = ( $pgq->id==$_GET['rby'] ? ' selected' : '' );
                                                            echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                                            }
                                                            ?>
                                                    </select>        
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Request For:</b></label>
                                                    <select name="rfor" id="rfor" class="form-control select2">
                                                        <option value="">--Select Employee--</option>
                                                        <?php
                                                            $pq = "SELECT id,fullname FROM mstr_emp"; 
                                                            $pfq=mysqli_query($con,$pq); 
                                                            
                                                            while ($pgq = mysqli_fetch_object($pfq))
                                                            { 
                                                                $selected = ( $pgq->id==$_GET['rfor'] ? ' selected' : '' );
                                                                echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                                                // echo '<option value="'. $pgq->id . '">' . $pgq->fullname .'</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Request No.:</b></label>
                                                    <select name="rqst_no" id="rqst_no" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Request No.--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT `req_no` FROM `exp_payment_request` ORDER BY id ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->req_no . '">' . $fetch->req_no . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Total Amount:</b></label>
                                                    <select name="amnt" id="amnt" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Amount--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT DISTINCT `total_amount` FROM `exp_payment_request` ORDER BY `id` ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->total_amount . '">' . $fetch->total_amount . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Purpose:</b></label>
                                                    <select name="pros" id="pros" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Purpose--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `exp_payment_request` ORDER BY `id` ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->purpose . '">' . $fetch->purpose . '</option>';
                                                            }
                                                        ?>
                                                    </select>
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
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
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
                                                <th class="text-center">Sl. No.</th>                          
                                                <th class="text-center" id="reqst_no">Request No.</th>
                                                <th class="text-center" id="rqst_by">Request By</th>
                                                <th class="text-center" id="rqst_fr">Request for</th>
                                                <th class="text-center" id="total_amt">Total Amount</th>
                                                <th class="text-center" id="purpose_dtl">Purpose</th>   
                                                <th class="text-center" id="create">Request Date</th>                         
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Payment Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            $result = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`dr_cr_balnc`, x.`credit_limit`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname`, hrdept.`dept_name` FROM `exp_payment_request` x JOIN `mstr_emp` cr ON x.`created_by` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` LEFT JOIN `hr_department` hrdept ON x.`dept_id` = hrdept.`id` WHERE x.`status` = '1'"; 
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
       
        var pgNm = "allpayment_req";  //chetan 
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result;?>";
        
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var rby = $('#rby').val();
        var rfor = $('#rfor').val();
        var rqst_no = $('#rqst_no').val();
        var amnt = $('#amnt').val();
        var pros = $('#pros').val();
        var altbsearch = $('#altbsearch').val();
        var altbsurch = $('#altbsurch').val();

        if(fdt!='' && tdt!=''){
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if(rby!=''){
            query += " AND x.`req_by` = '"+rby+"'";
        }
        if(rfor!=''){
            query += " AND x.`req_for` = '"+rfor+"'";
        }
        if(rqst_no!=''){
            query += " AND x.`req_no` = '"+rqst_no+"'";
        }
        if(amnt!=''){
            query += " AND x.`total_amount` = '"+amnt+"'";
        }
        if(pros!=''){
            query += " AND x.`purpose` = '"+pros+"'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`req_by` LIKE '%" + altbsurch + "%' OR x.`req_for` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'rqst_by') {
            query += " ORDER BY x.`req_by`";
        }
        if (field == 'rqst_fr') {
            query += " ORDER BY x.`req_for`";
        }
        if(field =='reqst_no'){
            query += " ORDER BY x.`req_for`";
        }
        if(field =='total_amt'){
            query += " ORDER BY x.`total_amount`";
        }
        if(field =='purpose_dtl'){
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }

        query += sortby;
       // alert(query);
        //console.log(query);
        $.ajax({
            url:"allpayreq_get_data_table.php",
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
        var rby = $('#rby').val();
        var rfor = $('#rfor').val();
        var rqst_no = $('#rqst_no').val();
        var amnt = $('#amnt').val();
        var pros = $('#pros').val();
        var altbsurch = $('#altbsurch').val();

        if(fdt!='' && tdt!=''){
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if(rby!=''){
            query += " AND x.`req_by` = '"+rby+"'";
        }
        if(rfor!=''){
            query += " AND x.`req_for` = '"+rfor+"'";
        }
        if(rqst_no!=''){
            query += " AND x.`req_no` = '"+rqst_no+"'";
        }
        if(amnt!=''){
            query += " AND x.`total_amount` = '"+amnt+"'";
        }
        if(pros!=''){
            query += " AND x.`purpose` = '"+pros+"'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`req_by` LIKE '%" + altbsurch + "%' OR x.`req_for` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'rqst_by') {
            query += " ORDER BY x.`req_by`";
        }
        if (field == 'rqst_fr') {
            query += " ORDER BY x.`req_for`";
        }
        if(field =='reqst_no'){
            query += " ORDER BY x.`req_for`";
        }
        if(field =='total_amt'){
            query += " ORDER BY x.`total_amount`";
        }
        if(field =='purpose_dtl'){
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }

        query += sortby;
        //alert(query);
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/allpay_req_download_excel.php?query=" + query);
    }

    function downloadexcel_all() {
        var query = "<?php echo $result;?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var rby = $('#rby').val();
        var rfor = $('#rfor').val();
        var rqst_no = $('#rqst_no').val();
        var amnt = $('#amnt').val();
        var pros = $('#pros').val();
        var altbsurch = $('#altbsurch').val();
        //alert("hii")
        if(fdt!='' && tdt!=''){
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if(rby!=''){
            query += " AND x.`req_by` = '"+rby+"'";
        }
        if(rfor!=''){
            query += " AND x.`req_for` = '"+rfor+"'";
        }
        if(rqst_no!=''){
            query += " AND x.`req_no` = '"+rqst_no+"'";
        }
        if(amnt!=''){
            query += " AND x.`total_amount` = '"+amnt+"'";
        }
        if(pros!=''){
            query += " AND x.`purpose` = '"+pros+"'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`req_by` LIKE '%" + altbsurch + "%' OR x.`req_for` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'rqst_by') {
            query += " ORDER BY x.`req_by`";
        }
        if (field == 'rqst_fr') {
            query += " ORDER BY x.`req_for`";
        }
        if(field =='reqst_no'){
            query += " ORDER BY x.`req_for`";
        }
        if(field =='total_amt'){
            query += " ORDER BY x.`total_amount`";
        }
        if(field =='purpose_dtl'){
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }

        query += sortby;
        //alert(query);
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/allpay_req_download_with_all_excel.php?query=" + query);
    }
</script>