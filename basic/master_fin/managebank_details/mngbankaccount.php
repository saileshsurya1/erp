<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    require_once '../../new_header.php';
    include_once('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include('mng_bankacc_count.php'); 
?>
<title>Manage Bank Account : Suryam Group</title> 
<link href="<?php echo SITE_URL; ?>/basic/master_fin/managebank_details/css/common_css.css" rel="stylesheet">
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = "fin_bank";
    $histrytable = "fin_bank_history_details";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $subprojectid ="";

    $url = "master_fin/managebank_details/mngbankaccount.php";
    $menuid = getMenuById($con, $url); 
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable,$typefield = "",$typevalue="");
    //print_r($pending_count);

    //$approver_values = explode(',', $pending_count);
    
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success p-3 fw-bolder text-center">Manage Bank Account Number </h4>
            </div>  
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php 
                                    if (!(isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "") {
                                        $atv = 'active';
                                    } else $atv = "";
                                    if ((isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "approve") {
                                        $aatv = 'active';
                                    } else $aatv = "";
                                    if ((isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['bankacc_type'])) && $_GET['bankacc_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="mngbankaccount.php" onclick="tabfunction('10')">All <span class="badge" ><?php echo $count = allbankaccccount($con); ?></span> </a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mngbankaccount.php?bankacc_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkbankacccount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mngbankaccount.php?bankacc_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="mngbankaccount.php?bankacc_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  checkbankacccount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mngbankaccount.php?bankacc_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = checkbankaccholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mngbankaccount.php?bankacc_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  checkbankacccount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="bankacc_type" id="bankacc_type" value="<?php echo $_GET['bankacc_type']?>">
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_bnkaccnum(<?php echo $sessionid;?>);" target="_blank" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addbank.php" class="btn btn-primary btn-xs fw-bolder">ADD BANK ACCOUNT</a>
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
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Organisation Name:</label>
                                                        <select name="organisation" id="organisation" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">---Select Organisation Name---</option>
                                                            <?php
                                                            $dptqry = "SELECT `id`, `organisation`, `status` FROM `prj_organisation` WHERE `status` ='1' ORDER BY id ASC; ";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($fetch = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Bank Name:</label>
                                                        <select name="bnk_nm" id="bnk_nm" class="form-control select2" onChange="load_data('', 0)">
                                                            <?php
                                                            ?>
                                                            <option value="">---Select Bank Name---</option>
                                                            <?php
                                                            $dptqry = "SELECT x.*, y.bankname FROM fin_bank x INNER JOIN fin_bankname y ON x.nickname = y.id  GROUP BY y.id ORDER BY x.id ASC";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($fetch = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $fetch->bankname . '">' . $fetch->bankname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Branch Name:</label>
                                                        <input type='text' name='branch' id="branch" placeholder='Search Branch...' autocomplete='off' class="form-control branch" value="<?php if (isset($_GET['branch'])) {echo $_GET['branch'];} ?>" onChange="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Account Number:</label>
                                                        <input type='text' name='accnum' id="accnum" placeholder='Search Account Number...' autocomplete='off' class="form-control branch" value="<?php if (isset($_GET['accnum'])) { echo $_GET['accnum'];} ?>" onChange="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Location:</label>
                                                        <select name="loca" id="loca" class="form-control select2" onChange="load_data('', 0)">
                                                            <?php
                                                            ?>
                                                            <option value="">---Select Location---</option>
                                                            <?php
                                                            $dptqry = "SELECT x.*, y.lname FROM fin_bank x INNER JOIN fin_location y ON x.location = y.id WHERE x.status IN (0, 1, 2, 3, 4, 6) GROUP BY y.id ORDER BY x.id ASC";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($fetch = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $fetch->lname . '">' . $fetch->lname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="fullname">Created By:</label>
                                                        <select class="form-control select2" name="fullname" id="fullname">
                                                            <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT m.`fullname`,m.`id` FROM `fin_bank` x,`mstr_emp` m WHERE x.`created_by`=m.`id`  Group BY m.`fullname` ORDER BY x.id ASC");
                                                                while ($fetch = mysqli_fetch_object($result)) 
                                                                {
                                                                    echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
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
                                                                $fetchsts = mysqli_query($con, "SELECT DISTINCT `status` FROM fin_bank  ORDER BY status");
                                                                while ($fetchdapsts = mysqli_fetch_object($fetchsts))
                                                                {
                                                            ?>
                                                                <?php
                                                                    if($fetchdapsts->status == 0){
                                                                        $status =  "Request Raised";
                                                                    }elseif ($fetchdapsts->status == 2){
                                                                        $status = "Pending";
                                                                    }elseif ($fetchdapsts->status == 1) {
                                                                        $status = "Approved";
                                                                    }elseif ($fetchdapsts->status == 6) {
                                                                        $status = "Reject";
                                                                    }elseif($fetchdapsts->status == 3){
                                                                        $status = "Recheck";
                                                                    }elseif($fetchdapsts->status == 4){
                                                                        $status = "Hold";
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
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <label for="pname">Search:</label>
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="load_data()" placeholder="Search.." class="form-control">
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
                                                <div class="col-lg-2 col-md-9 col-sm-4 col-xs-12 mt-2">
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
                                                    <th class="text-center" id="organisation">Organisation</th>
                                                    <th class="text-center" id="bnkname">Bank Name</th>
                                                    <th class="text-center" id="branch">Branch</th>
                                                    <th class="text-center" id="accnum">Account Number</th>
                                                    <th class="text-center" id="lname">Location</th>
                                                    <th class="text-center" >Account Opening Document</th>
                                                    <th class="text-center" id="crt_dt">Created On</th>
                                                    <th class="text-center" id="fullname">Created By</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" id="aprvlsts">Approval Status Details</th>
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                if(isset($_GET['bankacc_type']) && $_GET['bankacc_type'] == 'approve'){
                                                    $result1 = "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM `fin_bank` x INNER JOIN `fin_location` y ON x.`location` = y.`id` INNER JOIN `prj_organisation` z ON x.`orgname` = z.`id` INNER JOIN fin_bankname b ON x.nickname = b.id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                                }else if($_GET['bankacc_type'] == 'pending'){
                                                    $result1 = "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM fin_bank x LEFT JOIN fin_location y ON x.location = y.id LEFT JOIN prj_organisation z ON x.orgname = z.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_bankname b ON x.nickname = b.id WHERE (x.status = '2' OR x.status = '0')";
                                                }else if($_GET['bankacc_type'] == 'reject'){
                                                    $result1 = "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM `fin_bank` x INNER JOIN `fin_location` y ON x.`location` = y.`id` INNER JOIN `prj_organisation` z ON x.`orgname` = z.`id` INNER JOIN fin_bankname b ON x.nickname = b.id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "'";
                                                }else if($_GET['bankacc_type'] == 'hold'){
                                                    $result1 = "SELECT a.*,d.id as detailsid,s.lname,e.organisation,b.bankname,m.fullname as fullname,emp.fullname as fullname FROM fin_bank as a LEFT JOIN fin_bank_history_details as d on a.id = d.parent_id LEFT JOIN fin_location as s on a.location = s.id LEFT JOIN prj_organisation as e on a.orgname = e.id LEFT JOIN fin_bankname as b on a.nickname = b.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '4' AND a.approved_by  ='" . $sessionid . "'";
                                                }else if($_GET['bankacc_type'] == 'recheck'){
                                                    $result1 = "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM `fin_bank` x INNER JOIN `fin_location` y ON x.`location` = y.`id` INNER JOIN `prj_organisation` z ON x.`orgname` = z.`id` INNER JOIN fin_bankname b ON x.nickname = b.id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                                }else{
                                                    $result1 = "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM fin_bank x INNER JOIN fin_location y ON x.location = y.id INNER JOIN prj_organisation z ON x.orgname = z.id INNER JOIN fin_bankname b ON x.nickname = b.id INNER JOIN mstr_emp m ON x.created_by = m.id";
                                                }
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
        var pgNm = "mngbankaccount";
        var bankacc_type = $('#bankacc_type').val();
        //alert(bankacc_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum'];?>";
        }
        var query = "<?php echo $result1;?>";

        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var organisation = $('#organisation').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch = $('#branch').val();
        var accnum = $('#accnum').val();
        var loca = $('#loca').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();        
        var status = $('#status').val(); 
        
        var pcount = "<?php echo $pcount;?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (organisation != '') {
            query += " AND z.`id` = '" + organisation + "'";
        }
        if (bnk_nm != '') {
            query += " AND b.`bankname` = '" + bnk_nm + "'";
        }
        if (branch != '') {
            query += " AND x.`branch` = '" + branch + "'";
        }
        if (accnum != '') {
            query += " AND x.`accnum` = '" + accnum + "'";
        }
        if (loca != '') {
            query += " AND y.lname = '" + loca + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
        }
        if (status != '') {
            query += " AND x.`status` = '" + status + "'";
        }
        // if (altbsurch != '') {
        //     query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
        //     "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR d.`inc_compy_nm` LIKE '%" +  altbsurch + "%' OR c.`fullname` LIKE '%" + altbsurch + "%' OR x.`incs_num` LIKE '%" + altbsurch + "%' OR x.`incs_st_dt` LIKE '%" + altbsurch +"%' OR x.`incs_exp_dt` LIKE '%" + altbsurch +
        //     "%' OR x.`status` LIKE '%" + altbsurch + "%' )";
        // }

        if (altbsurch != '') {
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D'];
            var isDate = false;

            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD');
                    query += " AND  x.created_on = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });

            if (!isDate) {
                
                query += " AND (z.`organisation` LIKE '%" + altbsurch + "%' OR b.`bankname` LIKE '%" + altbsurch + 
                        "%' OR x.`branch` LIKE '%" + altbsurch + "%' OR x.`accnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +
                        "%' OR y.`lname` LIKE '%" + altbsurch +"%' OR x.`status` LIKE '%" + altbsurch + "%')";
            }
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
            if (bankacc_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (bankacc_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if(field=='organisation'){
            query += " ORDER BY z.`id`";
        }if(field=='bnkname'){
            query += " ORDER BY b.`bankname`";
        }
        if(field=='branch'){
            query += " ORDER BY x.`branch`";
        }if(field=='accnum'){
            query += " ORDER BY x.`accnum`";
        }if(field=='lname'){
            query += " ORDER BY y.`lname`";
        }if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if(field=='fullname'){
            query += " ORDER BY m.`fullname`";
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
            url: "get_bnkaccount_details.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                bankacc_type: bankacc_type,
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

<!-- Download Excel & PDF -->
<script>
    function downloadexcel(empid){
        var bankacc_type = $('#bankacc_type').val();
        var query = "<?php echo $result1;?>";
         // Search panel section..............
         var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var organisation = $('#organisation').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch = $('#branch').val();
        var accnum = $('#accnum').val();
        var loca = $('#loca').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();        
        var status = $('#status').val(); 
        
        var pcount = "<?php echo $pcount;?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (organisation != '') {
            query += " AND z.`id` = '" + organisation + "'";
        }
        if (bnk_nm != '') {
            query += " AND b.`bankname` = '" + bnk_nm + "'";
        }
        if (branch != '') {
            query += " AND x.`branch` = '" + branch + "'";
        }
        if (accnum != '') {
            query += " AND x.`accnum` = '" + accnum + "'";
        }
        if (loca != '') {
            query += " AND y.lname = '" + loca + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
        }
        if (status != '') {
            query += " AND x.`status` = '" + status + "'";
        }
        // if (altbsurch != '') {
        //     query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
        //     "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR d.`inc_compy_nm` LIKE '%" +  altbsurch + "%' OR c.`fullname` LIKE '%" + altbsurch + "%' OR x.`incs_num` LIKE '%" + altbsurch + "%' OR x.`incs_st_dt` LIKE '%" + altbsurch +"%' OR x.`incs_exp_dt` LIKE '%" + altbsurch +
        //     "%' OR x.`status` LIKE '%" + altbsurch + "%' )";
        // }

        if (altbsurch != '') {
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D'];
            var isDate = false;

            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD');
                    query += " AND  x.created_on = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });

            if (!isDate) {
                
                query += " AND (z.`organisation` LIKE '%" + altbsurch + "%' OR b.`bankname` LIKE '%" + altbsurch + 
                        "%' OR x.`branch` LIKE '%" + altbsurch + "%' OR x.`accnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +
                        "%' OR y.`lname` LIKE '%" + altbsurch +"%' OR x.`status` LIKE '%" + altbsurch + "%')";
            }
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
            if (bankacc_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (bankacc_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if(field=='organisation'){
            query += " ORDER BY z.`id`";
        }if(field=='bnkname'){
            query += " ORDER BY b.`bankname`";
        }
        if(field=='branch'){
            query += " ORDER BY x.`branch`";
        }if(field=='accnum'){
            query += " ORDER BY x.`accnum`";
        }if(field=='lname'){
            query += " ORDER BY y.`lname`";
        }if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if(field=='fullname'){
            query += " ORDER BY m.`fullname`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'aprvlsts') {
            query += " ORDER BY x.status";
        }
        query += sortby;

        $.ajax({
            url: "download_bankaccount_excel.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'manage_bankaccount.csv';
                document.body.appendChild(link);
                link.click();
                //Rashmi's Activity start
                allActivity("Excel Data")
                //Rashmi's Activity end
                document.body.removeChild(link);
            }
        });
    }


    function downloadexcel_all(empid){
        var bankacc_type = $('#bankacc_type').val();
        var query = "<?php echo $result1;?>";
         // Search panel section..............
         var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var organisation = $('#organisation').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch = $('#branch').val();
        var accnum = $('#accnum').val();
        var loca = $('#loca').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();        
        var status = $('#status').val(); 
        
        var pcount = "<?php echo $pcount;?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (organisation != '') {
            query += " AND z.`id` = '" + organisation + "'";
        }
        if (bnk_nm != '') {
            query += " AND b.`bankname` = '" + bnk_nm + "'";
        }
        if (branch != '') {
            query += " AND x.`branch` = '" + branch + "'";
        }
        if (accnum != '') {
            query += " AND x.`accnum` = '" + accnum + "'";
        }
        if (loca != '') {
            query += " AND y.lname = '" + loca + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
        }
        if (status != '') {
            query += " AND x.`status` = '" + status + "'";
        }
        // if (altbsurch != '') {
        //     query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
        //     "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR d.`inc_compy_nm` LIKE '%" +  altbsurch + "%' OR c.`fullname` LIKE '%" + altbsurch + "%' OR x.`incs_num` LIKE '%" + altbsurch + "%' OR x.`incs_st_dt` LIKE '%" + altbsurch +"%' OR x.`incs_exp_dt` LIKE '%" + altbsurch +
        //     "%' OR x.`status` LIKE '%" + altbsurch + "%' )";
        // }

        if (altbsurch != '') {
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D'];
            var isDate = false;

            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD');
                    query += " AND  x.created_on = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });

            if (!isDate) {
                
                query += " AND (z.`organisation` LIKE '%" + altbsurch + "%' OR b.`bankname` LIKE '%" + altbsurch + 
                        "%' OR x.`branch` LIKE '%" + altbsurch + "%' OR x.`accnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +
                        "%' OR y.`lname` LIKE '%" + altbsurch +"%' OR x.`status` LIKE '%" + altbsurch + "%')";
            }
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
            if (bankacc_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (bankacc_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if(field=='organisation'){
            query += " ORDER BY z.`id`";
        }if(field=='bnkname'){
            query += " ORDER BY b.`bankname`";
        }
        if(field=='branch'){
            query += " ORDER BY x.`branch`";
        }if(field=='accnum'){
            query += " ORDER BY x.`accnum`";
        }if(field=='lname'){
            query += " ORDER BY y.`lname`";
        }if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if(field=='fullname'){
            query += " ORDER BY m.`fullname`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'aprvlsts') {
            query += " ORDER BY x.status";
        }
        query += sortby;

        $.ajax({
            url: "download_bank_account_with_all_excel.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'manage_bankaccount_with_all_excel.csv';
                document.body.appendChild(link);
                link.click();
                //Rashmi's Activity start
                allActivity("All Excel Data");
                //Rashmi's Activity end
                document.body.removeChild(link);
            }
        });
    }



    function downloadpdf_bnkaccnum(empid){
        var bankacc_type = $('#bankacc_type').val();
        var query = "<?php echo $result1;?>";
         // Search panel section..............
         var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var organisation = $('#organisation').val();
        var bnk_nm = $('#bnk_nm').val();
        var branch = $('#branch').val();
        var accnum = $('#accnum').val();
        var loca = $('#loca').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();        
        var status = $('#status').val(); 
        
        var pcount = "<?php echo $pcount;?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (organisation != '') {
            query += " AND z.`id` = '" + organisation + "'";
        }
        if (bnk_nm != '') {
            query += " AND b.`bankname` = '" + bnk_nm + "'";
        }
        if (branch != '') {
            query += " AND x.`branch` = '" + branch + "'";
        }
        if (accnum != '') {
            query += " AND x.`accnum` = '" + accnum + "'";
        }
        if (loca != '') {
            query += " AND y.lname = '" + loca + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
        }
        if (status != '') {
            query += " AND x.`status` = '" + status + "'";
        }
        // if (altbsurch != '') {
        //     query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
        //     "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR d.`inc_compy_nm` LIKE '%" +  altbsurch + "%' OR c.`fullname` LIKE '%" + altbsurch + "%' OR x.`incs_num` LIKE '%" + altbsurch + "%' OR x.`incs_st_dt` LIKE '%" + altbsurch +"%' OR x.`incs_exp_dt` LIKE '%" + altbsurch +
        //     "%' OR x.`status` LIKE '%" + altbsurch + "%' )";
        // }

        if (altbsurch != '') {
            var possibleFormats = ['D/M/YYYY', 'D-M-YYYY', 'YYYY-M-D', 'YYYY/M/D'];
            var isDate = false;

            possibleFormats.forEach(function(format) {
                var date = moment(altbsurch, format, true);
                if (date.isValid()) {
                    var formattedDate = date.format('YYYY-MM-DD');
                    query += " AND  x.created_on = '" + formattedDate + "')";
                    isDate = true;
                    return false; 
                }
            });

            if (!isDate) {
                
                query += " AND (z.`organisation` LIKE '%" + altbsurch + "%' OR b.`bankname` LIKE '%" + altbsurch + 
                        "%' OR x.`branch` LIKE '%" + altbsurch + "%' OR x.`accnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch +
                        "%' OR y.`lname` LIKE '%" + altbsurch +"%' OR x.`status` LIKE '%" + altbsurch + "%')";
            }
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
            if (bankacc_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (bankacc_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if(field=='organisation'){
            query += " ORDER BY z.`id`";
        }if(field=='bnkname'){
            query += " ORDER BY b.`bankname`";
        }
        if(field=='branch'){
            query += " ORDER BY x.`branch`";
        }if(field=='accnum'){
            query += " ORDER BY x.`accnum`";
        }if(field=='lname'){
            query += " ORDER BY y.`lname`";
        }if (field == 'crt_dt') {
            query += " ORDER BY x.`created_on`";
        }
        if(field=='fullname'){
            query += " ORDER BY m.`fullname`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'aprvlsts') {
            query += " ORDER BY x.status";
        }
        query += sortby;
        
        //Rashmi's All activity start
        allActivity('PDF Data');
        //Rashmi's All activity end

        window.location.href = 'mng_bnkacc_downloadpdf.php?query=' + encodeURIComponent(query) + '&bankacc_type=' + encodeURIComponent(bankacc_type);
    }
    
    //Rashmi's All activity start
    var module = "Master Data";
    var sub_module = "Finance";
    var sub_sub_module = "Manage Bank Account";
    var sub_sub_module2 = "Manage Bank Account Number";
    var module_dtls = "master_fin/managebank_details/mngbankaccount.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid,
            },
            success: function(response) {
                console.log("All Activity:", response);
            },
            error: function(xhr, status, error) {
                console.error("Error in All Activity AJAX request:", error);
            },
        });
    }
    //Rashmi's All activity end
</script>