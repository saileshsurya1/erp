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
        $pen="UPDATE ` schedule_meeting` SET `status`='$status' WHERE `id`=".$id;
        $pensql = mysqli_query($con , $pen);
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];    

    $url = "meeting/meeting_creation/mng_schedule_meeting.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`, x.`meeting_name`, x.`meeting_no`, x.`meeting_topic`, x.`meeting_start_date`, x.`meeting_end_date`, x.`meeting_act_st_dt`, x.`meeting_act_end_dt`, x.`meeting_mode`, x.`meeting_place`, x.`meeting_link`, x.`meeting_agenda`, x.`meeting_host`, x.`planed_noof_attendies`, x.`act_noof_ attendies`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`, x.`meeting_status`, x.`approved_by`, x.`meeting_remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `schedule_meeting` AS x INNER JOIN `mstr_emp` m ON x.`meeting_host` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
    $i=1; 
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';

        $empid = $fetch->created_by;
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
        <title>Schedule Meeting : Suryam Group</title>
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
                                <input type="hidden" name="schemeet_type" id="schemeet_type" value="pending_tab">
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
                                                            <th class="text-center" id="meetingnumm">Meeting Number</th>
                                                            <th class="text-center" id="meetingnm">Meeting Name</th>
                                                            <th class="text-center" id="sche_st_dt">Scheduled Start Time</th>
                                                            <th class="text-center" id="sche_end_dt">Scheduled End Time</th>
                                                            <th class="text-center" id="meet_mode">Meet Mode</th>
                                                            <th class="text-center" id="meet_place">Place</th>
                                                            <th class="text-center" id="plan_to_atten"> Planed No Of Attendies</th>
                                                            <th class="text-center" id="fullname">Created By</th>
                                                            <th class="text-center" id="crt_dt"> Created On</th>
                                                            <th class="text-center" id="meetsts">Meeting Status</th>
                                                            <th class="text-center" id="status">Status</th>
                                                            <th class="text-center" id="aprvlsts"> Approval Status Details</th>
                                                            <th class="text-center"> Operations </th>  
                                                        </tr>
                                                    </thead>
                                                    <?php
                                                        $result1= "SELECT x.`id`, x.`meeting_name`, x.`meeting_no`, x.`meeting_topic`, x.`meeting_start_date`, x.`meeting_end_date`, x.`meeting_act_st_dt`, x.`meeting_act_end_dt`, x.`meeting_mode`, x.`meeting_place`, x.`meeting_link`, x.`meeting_agenda`, x.`meeting_host`, x.`planed_noof_attendies`, x.`act_noof_ attendies`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`, x.`meeting_status`, x.`approved_by`, x.`meeting_remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `schedule_meeting` AS x INNER JOIN `mstr_emp` m ON x.`meeting_host` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')";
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
        var schemeet_type = 'pending_tab';
        //alert(schemeet_type);
        load_data('','',schemeet_type); 
        //alert(schemeet_type);
    });
    function load_data(current='', start='',schemeet_type=''){
        if(schemeet_type == ''){
            var schemeet_type = $('#schemeet_type').val();
        }
        //alert(schemeet_type);
        $('#schemeet_type').val(schemeet_type);

        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "schedulemeeting"; 
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";
        //alert(query);
        // Search panel section..............
        var altbsurch = $('#altbsurch').val(); 
        var pcount = "<?php echo $pcount;?>";
        if (altbsurch != '') {
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D'];
            var isDate = false;

            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD');
                    query += " AND (date(x.meeting_start_date) = '" + formattedDate + "' OR date(x.meeting_end_date) = '" + formattedDate + "' OR date(x.created_on) = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });

            if (!isDate) {
                
                query += " AND (x.`meeting_name` LIKE '%" + altbsurch + "%' OR x.`meeting_mode` LIKE '%" + altbsurch + 
                        "%' OR x.`meeting_no` LIKE '%" + altbsurch + "%' OR x.`meeting_place` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +
                        "%' OR c.`fullname` LIKE '%" + altbsurch +"%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            sortby = "ORDER BY x.`id` DESC";
        }
        //alert(schemeet_type) ;
        if (field == 'meetingnumm') {
            query += " ORDER BY x.`meeting_no`";
        }
        if (field == 'meetingnm') {
            query += " ORDER BY x.`meeting_name`";
        }
        if (field == 'sche_st_dt') {
            query += " ORDER BY x.`meeting_start_date`";
        }
        if (field == 'sche_end_dt') {
            query += " ORDER BY x.`meeting_end_date`";
        }
        if (field == 'meet_mode') {
            query += " ORDER BY x.`meeting_mode`";
        }
        if (field == 'meet_place') {
            query += " ORDER BY x.`meeting_place`";
        }
        if (field == 'plan_to_atten') {
            query += " ORDER BY x.`planed_noof_attendies`";
        }
        if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY c.`fullname`";
        }
        if (field == 'meetsts') {
            query += " ORDER BY x.meeting_status";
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
            url: "<?php echo SITE_URL; ?>/basic/approvals/meeting/get_schedulemeet_tbl_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                schemeet_type: schemeet_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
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
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    $('#searchTamnt').on('input', function() {
        var searchValue = $(this).val().toLowerCase();
        $('#pro_id tbody tr').each(function() {
            var totalAmount = $(this).find('td:eq(4)').text().toLowerCase();
            if (totalAmount.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
</script>
