<?php
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include('../../functions.php');
    include_once('../../approvalmatrixfunction.php');
?>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $status = $_GET['status'];
        $pen="UPDATE ` health_insurance` SET `status`='$status' WHERE `id`=".$id;
        $pensql = mysqli_query($con , $pen);
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];    

    $url = "master/insurance/mng_health_ince.php";	
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`, x.`unique_id`, x.`ins_whol_fm`, x.`ins_indv_fm`, x.`prem_whol_fm`, x.`emply_id`, x.`emp_org_nm`, x.`emp_ctc`, x.`incs_pers`, x.`inc_compy_nm`, x.`incs_num`, x.`incs_st_dt`, x.`incs_exp_dt`, x.`incs_amnt`, x.`tot_noemi`, x.`schl_prem`, x.`emi_prem`, x.`tot_incsprem`, x.`main_remark`, x.`numof_insuper`, x.`total_prem_amnt`, x.`total_insured_amnt`, x.`crated_by`, x.`created_on`, x.`status`, x.`stage_no`, x.`approve_by`, x.`remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullname FROM `health_insurance` AS x INNER JOIN `mstr_emp` m ON x.`emply_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`crated_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
    $i=1; 
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';

        $empid = $fetch->crated_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insurance: Health Insurance : Suryam Group</title>
</head>
<style>
    .badgeActive{
        background-color: #fa0 !important;
        color: #fff !important;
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
    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position:relative;
        display:inline-block;
    }
    .dropdown-filter-icon:hover {
        cursor:pointer;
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
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        padding-bottom:5px;
        padding-top:5px;
        padding-right:5px;
        padding-left:5px;
        top: 26px;
    }
    .dropdown-filter-content div {
        margin-top:5px;
        margin-left:5px;
        margin-right:5px;
        margin-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom:10px;
        margin-top:10px;
    }
    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top:5px;
        padding-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color:#e1e5e7;
        cursor:pointer;
    }
    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right:5px;
        margin-left:5px;
        margin-top:5px;
        margin-bottom:5px;
        color:#000000;
    }
    .pagination > li {
        float:left;
        list-style-type: none;
        cursor: pointer;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
    .rchkstyles {
        --bg-clr: #ffbe93;
        --font-clr-white-rglr: #a74402;
        --width: 100;
    }

    .penstyles {
        --bg-clr: #fbb10f3d;
        --font-clr-white-rglr: #cf8e09;
        --width: 100;
    }

    .initialstyle {
        --bg-clr: #e7e7ff;
        --font-clr-white-rglr: #696cff;
        --width: 100;
    }

    .canstyle {
        --bg-clr: #f5c0cd;
        --font-clr-white-rglr: #ed063ed6;
        --width: 100;
    }

    .appstyle {
        --bg-clr: #4ee1043d;
        --font-clr-white-rglr: #419f0f;
        --width: 100;
    }

    /* stsdetails style */
    .rchksdatasts {
        font-weight: bold;
        color: #a74402;
    }

    .pensdatasts {
        color: #cf8e09;
        font-weight: bold;
    }

    .initialdatasts {
        font-weight: bold;
        color: #696cff;

    }

    .candatasts {
        font-weight: bold;
        color: #ed063ed6;

    }

    .appdatasts {
        font-weight: bold;
        color: #419f0f;
    }
</style>
<body>
    <div class ="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="panel tabbed-panel panel-primary">
                        <div class="panel-heading clearfix">
                            <div style="margin-left:20px;">
                                <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active">
                                        <a href="#pending_all" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="load_data('pending_tab');">My Pending<span class="badge badgeActive"><?php echo $pcount; ?></span>
                                      </a>
                                    </li> 
                                </ul>
                            </div>
                            <input type="hidden" name="health_type" id="health_type" value="pending_tab">
                        </div>
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="alltab">
                                    <div id="listing_reqtab">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="form-row">
                                                    <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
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
                                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                        <label for="pname">Search:</label>
                                                        <div class="form-group input-group">
                                                            <input type="text" name="altbsurch" id="altbsurch" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                            <span class="input-group-btn">
                                                                <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-9 col-md-9 col-sm-4 col-xs-12 mt-2">
                                                        <div class="pull-right">
                                                            <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.href='pendingapprovals.php'"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th class="text-center">Sl No.</th>
                                                        <th class="text-center" id="employeenm">Employee Name</th>
                                                        <th class="text-center" id="nofper">No of Person</th>
                                                        <th class="text-center" id="totinsamt">Total Insured Amount</th>
                                                        <th class="text-center" id="inccomp">Insurance Company</th>
                                                        <th class="text-center" id="incnum">Insurance Number</th>
                                                        <th class="text-center" id="inc_dt">Insured Date</th>
                                                        <th class="text-center" id="exp_dt">Expiry Date</th>
                                                        <th class="text-center" id="crt_dt"> Created On</th>
                                                        <th class="text-center" id="fullname">Created By</th>
                                                        <th class="text-center" id="status">Status</th>
                                                        <th class="text-center" id="aprvlsts"> Approval Status Details</th>
                                                        <th class="text-center"> Operations </th>  
                                                    </tr>
                                                </thead>
                                                <?php
                                                    $result1= "SELECT DISTINCT x.`id`, x.`unique_id`, x.`ins_whol_fm`, x.`ins_indv_fm`, x.`prem_whol_fm`, x.`emply_id`, x.`emp_org_nm`, x.`emp_ctc`, x.`incs_pers`, x.`inc_compy_nm`, x.`incs_num`, x.`incs_st_dt`, x.`incs_exp_dt`, x.`incs_amnt`, x.`tot_noemi`, x.`schl_prem`, x.`emi_prem`, x.`tot_incsprem`, x.`main_remark`, x.`numof_insuper`, x.`total_prem_amnt`, x.`total_insured_amnt`, x.`crated_by`, x.`created_on`, x.`status`, x.`stage_no`, x.`approve_by`, x.`remark`, m.`fullname` AS employee_fullname, c.`fullname` AS created_by_fullname, CASE WHEN ic.`company_type` = 'supplier' THEN (SELECT ps.`supplier_name` FROM `prj_supplier` ps WHERE ps.`id` = x.`inc_compy_nm` AND ps.`sup_status` = 1 LIMIT 1) WHEN ic.`company_type` = 'vendor' THEN (SELECT pv.`vendor_name` FROM `prj_vendor` pv WHERE pv.`id` = x.`inc_compy_nm` AND pv.`vendor_status` = 1 LIMIT 1) WHEN ic.`company_type` = 'transport' THEN (SELECT pt.`transport_name` FROM `prj_transport` pt WHERE pt.`id` = x.`inc_compy_nm` AND pt.`tport_status` = 1 LIMIT 1) WHEN ic.`company_type` = 'other' THEN (SELECT pc.`companynm` FROM `prj_creditor` pc WHERE pc.`id` = x.`inc_compy_nm` AND pc.`cred_status` = 1 LIMIT 1) ELSE NULL END AS company_name FROM `health_insurance` AS x INNER JOIN `mstr_emp` m ON x.`emply_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`crated_by` = c.`id` INNER JOIN `insurance_type_master` itm ON itm.`type_name` = 'Health Insurance' INNER JOIN `insurance_company_mstr` ic ON ic.`type_id` = itm.`id`  WHERE (x.status = '2' OR x.status = '0')"; 
                                                ?>
                                                <tbody></tbody>
                                            </table>
                                        </div>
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
</body>
</html>
<script>
    function FilterkeyWord_all_table(){
        // Count td if you want to search on all table instead of specific column
        var count = $('table').children('tbody').children('tr:first-child').children('td').length;
        // Declare variables
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != ''){
            var table = document.getElementById("pro_id");
            var tr = table.getElementsByTagName("tr");
            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++){
                var flag = 0;
                for (j = 0; j < count; j++){
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td){
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1){
                            flag = 1;
                        }else{
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1){
                    tr[i].style.display = "";
                }else{
                    tr[i].style.display = "none";
                }
            }
        }else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
    }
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
            }else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function (menuItem){
        menuItem.addEventListener('click', function () {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function (item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
    
</script>
<script>
    $(document).ready(function(){
        var health_type = 'pending_tab';
        //alert(health_type);
        load_data('','',health_type); 
        //alert(health_type);
    });
    function load_data(current='', start='',health_type=''){
        if(health_type == ''){
            var health_type = $('#health_type').val();
        }
        //alert(health_type);
        $('#health_type').val(health_type);

        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "healthinsurance"; 
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";
        //alert(query);
        // Search panel section..............
        var altbsurch = $('#altbsurch').val(); 
        var pcount = "<?php echo $pcount;?>";
        //alert(pcount);
        if (altbsurch != ''){
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D','D/M/YYYY HH:mm', 'D-M-YYYY HH:mm', 'YYYY-M-D HH:mm', 'YYYY/M/D HH:mm','D/M/YYYY HH:mm:ss', 'D-M-YYYY HH:mm:ss', 'YYYY-M-D HH:mm:ss', 'YYYY/M/D HH:mm:ss'];
            var isDate = false;
            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD HH:mm:ss');
                    query += " AND (x.incs_st_dt = '" + formattedDate + "' OR x.incs_exp_dt = '" + formattedDate + "' OR x.created_on = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });
            if (!isDate) {
                
                query += " AND (m.`fullname` LIKE '%" + altbsurch + "%' " +
                 "OR x.`incs_num` LIKE '%" + altbsurch + "%' " +
                 "OR x.`total_insured_amnt` LIKE '%" + altbsurch + "%' " +
                 "OR x.`status` LIKE '%" + altbsurch + "%' " +
                 "OR c.`fullname` LIKE '%" + altbsurch + "%' " +
                 "OR (CASE " +
                 "WHEN ic.`company_type` = 'supplier' THEN (SELECT ps.`supplier_name` FROM `prj_supplier` ps WHERE ps.`id` = x.`inc_compy_nm` AND ps.`sup_status` = 1 LIMIT 1) " +
                 "WHEN ic.`company_type` = 'vendor' THEN (SELECT pv.`vendor_name` FROM `prj_vendor` pv WHERE pv.`id` = x.`inc_compy_nm` AND pv.`vendor_status` = 1 LIMIT 1) " +
                 "WHEN ic.`company_type` = 'transport' THEN (SELECT pt.`transport_name` FROM `prj_transport` pt WHERE pt.`id` = x.`inc_compy_nm` AND pt.`tport_status` = 1 LIMIT 1) " +
                 "WHEN ic.`company_type` = 'other' THEN (SELECT pc.`companynm` FROM `prj_creditor` pc WHERE pc.`id` = x.`inc_compy_nm` AND pc.`cred_status` = 1 LIMIT 1) " +
                 "ELSE NULL END) LIKE '%" + altbsurch + "%')";
            }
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
            sortby = "GROUP BY x.`id` DESC";
        }
        //alert(health_type) ;       
        
        if (field == 'employeenm') {
            query += " ORDER BY x.`emply_id`";
        }
        if (field == 'nofper') {
            query += " ORDER BY x.`numof_insuper`";
        }
        if (field == 'totinsamt') {
            query += " ORDER BY x.`total_insured_amnt`";
        }
        if (field == 'inccomp') {
            query += " ORDER BY x.`inc_compy_nm`";
        }
        if (field == 'incnum') {
            query += " ORDER BY x.`incs_num`";
        }
        if (field == 'inc_dt') {
            query += " ORDER BY x.`incs_st_dt`";
        }
        if (field == 'exp_dt') {
            query += " ORDER BY x.`incs_exp_dt`";
        }
        if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY c.`fullname`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'aprvlsts') {
            query += " ORDER BY x.status";
        }
        query += sortby;
        //alert(query);
        console.log(query);
        $.ajax({
            url:"<?php echo SITE_URL; ?>/basic/approvals/insurance/get_health_insurance_table_data.php",
            method:"POST",                   
            data:{query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                health_type: health_type,
                pcount: pcount},                    
            beforeSend: function() {
               $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                // alert(data);
                var obj = jQuery.parseJSON(data);         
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