<?php
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
    require_once('../../new_header.php'); 
    include_once('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include('mng_grp_all_count.php');
?>
<title>Manage Sub Type : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/grouping/css/common_css.css" rel="stylesheet">
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];  
    $maintable = "fin_grouping_subtype";
    $histrytable = "fin_grouping_subtype_hstry_dtls ";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/grouping/mngsubtype.php";
    $menuid = getMenuById($con, $url);   
    $subprojectid ="";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable,'','');
    
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    // $sessionid = $_SESSION['ERP_SESS_ID'];    
    // $maintable = "fin_grouping_subtype";
    // $histrytable = "fin_grouping_subtype_hstry_dtls";
    // $dtlstable= "fin_grouping_subtype_hstry_dtls";
    // $status = "status";
    // $stage = "stage_no";
    // $subprojectid ="";
    // $created_by = "created_by";
    // $tblid = 'id';
    // $dtlsrefidcol = "parent_id";
    // $dtlsstatuscol = "approve_status";
    // $dtlsapprovercol="created_by";
    // $url = "finance/grouping/mngsubtype.php";
    // $menuid = getMenuById($con, $url); 
    // //$emp_id = $sessionid;  
    // ///$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable,'','',);
    // //$pending_count = gettotal_pendingcount($con,$maintable,$status,$stage, $menuid,$subprojectid,$crt_empid='',$historytable='', $typefield = "",$typevalue="",$histrytable,$dtlsrefidcol,$created_by,$dtlsstatuscol,$tblid);
    // $pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid, $subprojectid, $created_by,$histrytable,'','',$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid);
    // if ($pending_count[0] > 0) {
    //     $pcount = $pending_count[0];
    // } else {
    //     $pcount = 0;
    // }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php
                                    if (!(isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == ""){
                                        $atv = 'active';
                                    }else $atv = "";
                                    if ((isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == "approve"){
                                        $aatv = 'active';
                                    }else $aatv = "";
                                    if ((isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['subgrptyp_type'])) && $_GET['subgrptyp_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="mngsubtype.php" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = subtypedataAllcount($con); ?></span></a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mngsubtype.php?subgrptyp_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  subtypeddatacount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mngsubtype.php?subgrptyp_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="mngsubtype.php?subgrptyp_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  subtypeddatacount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mngsubtype.php?subgrptyp_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count =  subtypedataholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mngsubtype.php?subgrptyp_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  subtypeddatacount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="subgrptyp_type" id="subgrptyp_type" value="<?php echo $_GET['subgrptyp_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">Manage Sub Type</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_subtype(<?php echo $sessionid;?>);" target="_blank" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addsubtype.php" class="btn btn-primary btn-xs fw-bolder">Add Sub Type</a>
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
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="nmoth">Name Under Grouping Type:</label>
                                                        <select name="grppingnm" id="grppingnm" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Grouping--- </option>
                                                            <?php
                                                            
                                                                $result = mysqli_query($con, "SELECT `id`,`undergrp`,`status` FROM `fin_grouping_subtype`  WHERE `status`IN (0, 1, 2, 3, 4, 6) GROUP BY undergrp");

                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->undergrp . '">' . $fetch->undergrp . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="subtype_name">Sub Type Name:</label>
                                                        <select name="subtype_name" id="subtype_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Sub Type Name--- </option>
                                                            <?php
                                                            
                                                            $result = mysqli_query($con, "SELECT `id`,`subtypenm`,`status` FROM `fin_grouping_subtype`  WHERE `status`IN (0, 1, 2, 3, 4, 6) ORDER BY id ASC");

                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->subtypenm . '">' . $fetch->subtypenm . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="mstr_intab">Individual/Link With Master Table:</label>
                                                        <select name="mstr_intab" id="mstr_intab" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Link With Master Table--- </option>
                                                            <?php
                                                            
                                                                $result = mysqli_query($con,"(SELECT x.id, x.mstr_tbl_id, x.lnkwith, x.col_nm, y.master_tbl_name, y.id AS y_id, y.master_tbl_name AS y_master_tbl_name, y.column_name, y.purpose_for FROM fin_grouping_subtype x JOIN all_master_tables y ON x.mstr_tbl_id = y.id AND x.lnkwith = y.master_tbl_name AND x.col_nm = y.column_name GROUP BY y.purpose_for ORDER BY x.id DESC) UNION (SELECT id, mstr_tbl_id, lnkwith, col_nm, NULL AS master_tbl_name, NULL AS y_id, NULL AS y_master_tbl_name, NULL AS column_name, 'Indivisual' AS purpose_for FROM fin_grouping_subtype WHERE lnkwith = 'Indivisual' GROUP BY purpose_for) ORDER BY id DESC");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->purpose_for . '">' . $fetch->purpose_for . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="fullname">Created By:</label>
                                                        <select class="form-control select2" name="fullname" id="fullname" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `fin_grouping_subtype` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`IN (0, 1, 2, 3, 4, 6) Group BY z.`fullname`");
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
                                                                $fetchsts = mysqli_query($con, "SELECT DISTINCT `status` FROM fin_grouping_subtype  ORDER BY status");
                                                                while ($fetchdapsts = mysqli_fetch_object($fetchsts))
                                                                {
                                                            ?>
                                                                <?php
                                                                    if($fetchdapsts->status == 0){
                                                                        $status =  "Request Raised";
                                                                    }elseif ($fetchdapsts->status == 2){
                                                                        $status = "pending";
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
                                                    <div class="text-center">
                                                        <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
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
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="load_data()" placeholder="Search.." class="form-control">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-9 col-sm-4 col-xs-12 mt-2">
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
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">Reference No.</th>
                                                    <th class="text-center" id="subtype_nm">Sub Type</th>
                                                    <th class="text-center" id="grppingnm">Groupping Name</th>
                                                    <th class="text-center" id="mst_intab">Individual/Link With Master Table</th>
                                                    <th class="text-center" id="fullname">Created By</th>   
                                                    <th class="text-center" id="crt_dt"> Created On</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" id="aprvlsts"> Approval Status Details</th>
                                                    <!--<th class="text-center" id="tdsAcess"> TDS Access </th>  -->
                                                    <th class="text-center"> Operations </th>                             
                                                </tr>
                                            </thead>
                                            <?php
                                                if(isset($_GET['subgrptyp_type']) && $_GET['subgrptyp_type'] == 'approve'){
                                                    $result1 = "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname,h.created_by AS history_created_by, h.approve_status,a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`  INNER JOIN fin_grouping_subtype_hstry_dtls h ON x.id = h.parent_id LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE x.`status` = '1' AND h.approve_status = '1'";
                                                }else if($_GET['subgrptyp_type'] == 'pending'){
                                                    $result1 = "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname,a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM `fin_grouping_subtype` x LEFT JOIN  `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE (x.status = '2' OR x.status = '0')";
                                                }else if($_GET['subgrptyp_type'] == 'reject'){
                                                    $result1 = "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname,h.created_by AS history_created_by, h.approve_status,a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`  INNER JOIN fin_grouping_subtype_hstry_dtls h ON x.id = h.parent_id LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE x.`status` = '6' AND h.approve_status = '6' ";
                                                }else if($_GET['subgrptyp_type'] == 'hold'){
                                                    $result1 = "SELECT x.id,x.subtypenm,x.undergrp,x.grptypnm,x.mstr_tbl_id,x.lnkwith,x.col_nm,x.created_by,x.created_on,x.status,x.stage_no,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname,a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM fin_grouping_subtype AS x LEFT JOIN fin_grouping_subtype_hstry_dtls AS d ON x.id = d.parent_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.created_by LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE x.status = '4' AND d.created_by ='" . $sessionid . "'";
                                                }else if($_GET['subgrptyp_type'] == 'recheck'){
                                                    $result1 ="SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname,h.created_by AS history_created_by, h.approve_status,a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`  INNER JOIN fin_grouping_subtype_hstry_dtls h ON x.id = h.parent_id LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE x.`status` = '3' AND h.approve_status = '3' ";
                                                }else{
                                                    // $result1 = "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname FROM fin_grouping_subtype x INNER JOIN mstr_emp m ON x.created_by = m.id  ";
                                                    $result1= "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on,  x.status, x.stage_no,  m.fullname,  a.purpose_for,CASE  WHEN x.mstr_tbl_id IS NULL THEN x.lnkwith  ELSE x.mstr_tbl_id  END AS effective_value FROM   `fin_grouping_subtype` x INNER JOIN  `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN  `all_master_tables` a ON x.`mstr_tbl_id` = a.`id` WHERE 1=1 ";
                                                }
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

        var pgNm = "mngsubtype"; 
        var subgrptyp_type = $('#subgrptyp_type').val();  
        //alert(subgrptyp_type) ;     
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var grppingnm = $('#grppingnm').val();
        var subtype_name = $('#subtype_name').val();
        var mstr_intab = $('#mstr_intab').val();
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
        if (grppingnm != '') {
            query += " AND x.`undergrp` = '" + grppingnm + "'";
        }
        if( subtype_name!=''){
            query += " AND x.`subtypenm` = '"+subtype_name+"'";
        }
        if( mstr_intab!=''){
            
            if( mstr_intab =='Indivisual'){
                query += " AND x.`lnkwith` = '"+mstr_intab+"'";     
            }else{
                query += " AND a.`purpose_for` = '"+mstr_intab+"'";
            }
            
        }
        if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
        }
        if(status!=''){
            query += " AND x.`status`= '"+status+"'";           
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`undergrp` LIKE '%" + "%' OR x.`subtypenm` LIKE '%" + altbsurch +  "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch +"%' )";           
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
            if(subgrptyp_type =="hold"){            
                sortby = "GROUP BY id DESC"
            }else if(subgrptyp_type=="pending"){
                sortby = "ORDER BY `id` DESC";
            }
            else{
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'subtype_nm') {
            query += " ORDER BY x.`subtypenm`";
        }
        if(field=='grppingnm'){     
            query += " ORDER BY x.`undergrp`";        
        } 
        if(field=='mst_intab'){     
            query += " ORDER BY x.`mstr_tbl_id`";        
        }          
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
        }
        if(field=='aprvlsts'){
            query += " ORDER BY x.`status`";
        }
        if(field=='crt_dt'){
            query += " ORDER BY x.`created_on`";
        }
        query += sortby;
        //alert(query);
        console.log(query);
        $.ajax({
            url:"get_subtype_table_data.php",
            method:"POST",                   
            data:{query:query,page:current,subgrptyp_type:subgrptyp_type,limit:limit,pageName:pgNm,start:start,pcount:pcount},                    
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
<script>
    // all activity list column values | santosh
    var module = "Finance";
    var sub_module = "Grouping";
    var sub_sub_module = "Manage Sub Type";
    var sub_sub_module2 = "Manage Sub Type";
    var module_dtls = "finance/grouping/mngsubtype.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    // End
    function downloadexcel(empid) {
        var subgrptyp_type = $('#subgrptyp_type').val();  
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var grppingnm = $('#grppingnm').val();
        var subtype_name = $('#subtype_name').val();
         var mstr_intab = $('#mstr_intab').val();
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
        if (grppingnm != '') {
            query += " AND x.`undergrp` = '" + grppingnm + "'";
        }
        if( subtype_name!=''){
            query += " AND x.`subtypenm` = '"+subtype_name+"'";
        }
        if( mstr_intab!=''){
            
            if( mstr_intab =='Indivisual'){
                query += " AND x.`lnkwith` = '"+mstr_intab+"'";     
            }else{
                query += " AND a.`purpose_for` = '"+mstr_intab+"'";
            }
            
        }
        if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
        }
        if(status!=''){
            query += " AND x.`status`= '"+status+"'";           
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`undergrp` LIKE '%" + "%' OR x.`subtypenm` LIKE '%" + altbsurch +  "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch +"%' )";           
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
            if(subgrptyp_type =="hold"){            
                sortby = "GROUP BY id DESC"
            }else if(subgrptyp_type=="pending"){
                sortby = "ORDER BY `id` DESC";
            }
            else{
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'subtype_nm') {
            query += " ORDER BY x.`subtypenm`";
        }
        if(field=='grppingnm'){     
            query += " ORDER BY x.`undergrp`";        
        } 
        if(field=='mst_intab'){     
            query += " ORDER BY x.`mstr_tbl_id`";        
        }          
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
        }
        if(field=='aprvlsts'){
            query += " ORDER BY x.`status`";
        }
        if(field=='crt_dt'){
            query += " ORDER BY x.`created_on`";
        }
        query += sortby;
        $.ajax({
            url: "mng_subtyp_download_excel.php",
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
                link.download = 'manage_Sub_type_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('Excel Data');
    }

    function downloadexcel_all(empid) {
        var subgrptyp_type = $('#subgrptyp_type').val();  
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var grppingnm = $('#grppingnm').val();
        var subtype_name = $('#subtype_name').val();
         var mstr_intab = $('#mstr_intab').val();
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
        if (grppingnm != '') {
            query += " AND x.`undergrp` = '" + grppingnm + "'";
        }
        if( subtype_name!=''){
            query += " AND x.`subtypenm` = '"+subtype_name+"'";
        }
        if( mstr_intab!=''){
            
            if( mstr_intab =='Indivisual'){
                query += " AND x.`lnkwith` = '"+mstr_intab+"'";     
            }else{
                query += " AND a.`purpose_for` = '"+mstr_intab+"'";
            }
            
        }
        if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
        }
        if(status!=''){
            query += " AND x.`status`= '"+status+"'";           
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`undergrp` LIKE '%" + "%' OR x.`subtypenm` LIKE '%" + altbsurch +  "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch +"%' )";           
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
            if(subgrptyp_type =="hold"){            
                sortby = "GROUP BY id DESC"
            }else if(subgrptyp_type=="pending"){
                sortby = "ORDER BY `id` DESC";
            }
            else{
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'subtype_nm') {
            query += " ORDER BY x.`subtypenm`";
        }
        if(field=='grppingnm'){     
            query += " ORDER BY x.`undergrp`";        
        } 
        if(field=='mst_intab'){     
            query += " ORDER BY x.`mstr_tbl_id`";        
        }          
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
        }
        if(field=='aprvlsts'){
            query += " ORDER BY x.`status`";
        }
        if(field=='crt_dt'){
            query += " ORDER BY x.`created_on`";
        }
        query += sortby;
        $.ajax({
            url: "mng_subtyp_download_with_all_excel.php",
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
                link.download = 'manage_Sub_type_with_all_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('All Excel Data');
    }
</script>

<!-- Download PDF -->
<script>
    function downloadpdf_subtype(empid) {
        var subgrptyp_type = $('#subgrptyp_type').val();  
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var grppingnm = $('#grppingnm').val();
        var subtype_name = $('#subtype_name').val();
         var mstr_intab = $('#mstr_intab').val();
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
        if (grppingnm != '') {
            query += " AND x.`undergrp` = '" + grppingnm + "'";
        }
        if( subtype_name!=''){
            query += " AND x.`subtypenm` = '"+subtype_name+"'";
        }
        if( mstr_intab!=''){
            
            if( mstr_intab =='Indivisual'){
                query += " AND x.`lnkwith` = '"+mstr_intab+"'";     
            }else{
                query += " AND a.`purpose_for` = '"+mstr_intab+"'";
            }
            
        }
        if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
        }
        if(status!=''){
            query += " AND x.`status`= '"+status+"'";           
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`undergrp` LIKE '%" + "%' OR x.`subtypenm` LIKE '%" + altbsurch +  "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch +"%' )";           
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
            if(subgrptyp_type =="hold"){            
                sortby = "GROUP BY id DESC"
            }else if(subgrptyp_type=="pending"){
                sortby = "ORDER BY `id` DESC";
            }
            else{
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'subtype_nm') {
            query += " ORDER BY x.`subtypenm`";
        }
        if(field=='grppingnm'){     
            query += " ORDER BY x.`undergrp`";        
        } 
        if(field=='mst_intab'){     
            query += " ORDER BY x.`mstr_tbl_id`";        
        }          
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
        }
        if(field=='aprvlsts'){
            query += " ORDER BY x.`status`";
        }
        if(field=='crt_dt'){
            query += " ORDER BY x.`created_on`";
        }
        query += sortby;
        window.location.href = 'mng_subtype_downloadpdf.php?query=' + encodeURIComponent(query) + '&subgrptyp_type=' + encodeURIComponent(subgrptyp_type);
        allActivity('PDF Data');
    }
    // AJAX function to all activity santosh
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
            success: function(response) {
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
    // End all activity
</script>