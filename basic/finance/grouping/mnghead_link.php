<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('mng_grp_all_count.php'); 
//       error_reporting(E_ALL);
// ini_set('display_errors', '1');
?>
<title>Manage Head : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/grouping/css/common_css.css" rel="stylesheet">
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];  

?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div  class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php
                                    if (!(isset($_GET['head_type'])) && $_GET['head_type'] == ""){
                                        $atv = 'active';
                                    }else $atv = "";
                                    if ((isset($_GET['head_type'])) && $_GET['head_type'] == "approve"){
                                        $aatv = 'active';
                                    }else $aatv = "";
                                    if ((isset($_GET['head_type'])) && $_GET['head_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="mnghead_link.php" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = headdLinkAllcount($con); ?></span></a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mnghead_link.php?head_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  headdLinkApprovedcount($con); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mnghead_link.php?head_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $count = headdLinkPendingcount($con); ?></span></a></li>

                            </ul>
                        </div>
                        <input type="hidden" name="head_type" id="head_type" value="<?php echo $_GET['head_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">Manage Head Mapping</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addhead_link.php" class="btn btn-primary btn-xs fw-bolder">Create Head Link</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div id="listing_reqtab">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="form-row">
                                                <input type="hidden" id="currentstatus" value="">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created From:</label>
                                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created To:</label>
                                                        <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)"/>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="nmoth">Name Of The Head:</label>
                                                        <select name="headnm" id="headnm" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Head Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT `head_id`, `head_name` FROM `fin_head_link` ORDER BY id ASC");
                                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                                        echo '<option value="' . $fetch->head_name . '">' . $fetch->head_name . '</option>';
                                                                    }
                                                                ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="fullname">Created By:</label>
                                                        <select class="form-control select2" name="fullname" id="fullname" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `fin_head_link` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status` IN (0, 1) Group BY z.`fullname`");
                                                                while ($fetch = mysqli_fetch_object($result)) 
                                                                {
                                                                    echo '<option value="' . $fetch->id. '">' . $fetch->fullname . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="status">Status:</label>
                                                        <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Status---</option>
                                                            <?php
                                                                $fetchsts = mysqli_query($con, "SELECT DISTINCT `status` FROM fin_head_link  ORDER BY status");
                                                                while ($fetchdapsts = mysqli_fetch_object($fetchsts))
                                                                {
                                                            ?>
                                                                <?php
                                                                    if ($fetchdapsts->status == 0){
                                                                        $status = "pending";
                                                                    }elseif ($fetchdapsts->status == 1) {
                                                                        $status = "Approved";
                                                                    }
                                                                ?>
                                                                <option value="<?php echo $fetchdapsts->status; ?>"><?php echo $status; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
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
                                                <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                    <div class="text-center">
                                                        <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-9 col-sm-4 col-xs-12 mt-2">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                                    <th class="text-center" >Sl No.</th> 
                                                    <th class="text-center" id="headnm">Name of The Head</th>
                                                    <th class="text-center" id="headnm">Name of The Table</th>
                                                    <th class="text-center" id="headnm">Name of The Column</th>
                                                    <th class="text-center" id="headnm">Name of The Approval Column</th>
                                                    <th class="text-center" id="crt_dt">Created On</th>
                                                    <th class="text-center" id="fullname">Created By</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" > Operations </th>            
                                                </tr>
                                            </thead>
                                            <?php
                                                if(isset($_GET['head_type']) && $_GET['head_type'] == 'approve'){
                                                    $searchCondition = "x.status = '1'";
                                                }elseif(isset($_GET['head_type']) && $_GET['head_type'] == 'pending'){
                                                    $searchCondition = "x.status = '0'";
                                                }else{
                                                    $searchCondition = "1=1";
                                                }
                                                $result1 = "SELECT x.*, m.fullname FROM fin_head_link x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE " . $searchCondition;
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
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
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
    function load_data(current, start){
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mnghead"; 
        var head_type = $('#head_type').val();  
        //alert(head_type) ;     
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var headnm = $('#headnm').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount;?>";
        if(fdt!='' && tdt!=''){
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if( headnm!=''){
            query += " AND x.`head_name` = '"+headnm+"'";
        }
        if(fullname!=''){
            query += " AND x.`created_by`= '"+fullname+"'";
        }
        if(status!=''){
            query += " AND x.`status`= '"+status+"'";           
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
            "%' OR x.`head_name` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +  
            "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch +
            "%' )";           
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
            if(head_type =="hold"){            
                sortby = " GROUP BY `id` ORDER BY `id` DESC";
            }else if(head_type=="pending"){
                sortby = " ORDER BY `id` DESC";
            }
            else{
                sortby = " ORDER BY `id` DESC";
            }
        }
        if(field=='headnm'){     
            query += " ORDER BY `head_name`";        
        }           
        if (field == 'status') {
            query += " ORDER BY status";
        }
        if(field=='fullname'){
            query += " ORDER BY `created_by`";
        }
        if(field=='aprvlsts'){
            query += " ORDER BY `status`";
        }
        if(field=='crt_dt'){
            query += " ORDER BY `created_on`";
        }
        query += sortby;
        // alert(query);
        console.log(query);
        $.ajax({
            url:"get_headlink_table_data.php",
            method:"POST",                   
            data:{query:query,page:current,head_type:head_type,limit:limit,pageName:pgNm,start:start,pcount: pcount},                    
            beforeSend: function() {
               $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                console.log(data);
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


    function approveHeadLink(id){
        if(confirm("Are you sure you want to approve this head link?")){
            $.ajax({
                url: "submit_headlink.php",
                method: "POST",
                data: {id: id, action: 'approveHeadLink'},
                success: function(response){
                    console.log(response);
                    if(response == '1'){
                        alert("Head link approved successfully.");
                    } else {
                        alert("Failed to approve head link. Please try again.");
                    }
                    load_data();
                },
                error: function(xhr, status, error){
                    console.error(xhr.responseText);
                    alert("An error occurred while approving the head link.");
                }
            });
        }
    }
</script>
<script>
    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var headnm = $('#headnm').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var tabvalue = $('#head_type').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
            var tabid = 1;
        }else if (tabvalue == 'pending') {
            var tabid = 0;
        }else{
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/grouping/mng_headlink_download_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&headnm=" + headnm + "&status=" + status + "&fullname=" + fullname + "&empid=" + empid + "&altbsurch=" + altbsurch);
        // allActivity('All Excel Data');
    }
</script>


