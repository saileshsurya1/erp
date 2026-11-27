<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include_once('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include('mng_loc_count_fuction.php');
?>
<title>Manage Habitat : Suryam Group</title>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_habitat";
    $histrytable = "prj_habitat_history_details";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/manage_location/mnghabitat.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<link href="<?php echo SITE_URL; ?>/basic/master/manage_location/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php 
                                    if (!(isset($_GET['emp_type'])) && $_GET['emp_type'] == "") { 
                                        $atv = 'active';
                                    } else $atv = "";
                                    if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "approve") {
                                        $aatv = 'active';
                                    } else $aatv = "";
                                    if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="mnghabitat.php" onclick="tabfunction('10')">All <span class="badge" ><?php echo $count = allhabitatcount($con); ?></span> </a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mnghabitat.php?emp_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkhabitatcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mnghabitat.php?emp_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="mnghabitat.php?emp_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  checkhabitatcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mnghabitat.php?emp_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = checkhabitatholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mnghabitat.php?emp_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  checkhabitatcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="emp_type" id="emp_type" value="<?php echo $_GET['emp_type']?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">Manage Habitat</h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addhabitat.php" class="btn btn-primary btn-xs fw-bolder">Add Habitat</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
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
                                                    <label for="state_name">State Name:</label>
                                                    <select name="st_name" id="st_name" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select State Name--- </option>
                                                        <?php
                                                        $query = "SELECT prj_habitat.*, prj_state.sname FROM prj_habitat INNER JOIN prj_state ON prj_habitat.sid = prj_state.id WHERE prj_state.status IN (0, 1, 2, 3, 4, 6) GROUP BY prj_state.id ASC";

                                                        $result = mysqli_query($con, $query);

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->sname . '">' . $fetch->sname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="district_name">District Name:</label>
                                                    <select name="dist_name" id="dist_name" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select District Name--- </option>
                                                        <?php
                                                        
                                                        $result = mysqli_query($con, "SELECT prj_habitat.*, prj_district.distname FROM prj_habitat INNER JOIN prj_district ON prj_habitat.did = prj_district.id WHERE prj_district.status IN (0, 1, 2, 3, 4, 6) GROUP BY prj_district.id ASC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->distname . '">' . $fetch->distname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="blocknm">Block Name:</label>
                                                    <select name="block_name" id="block_name" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Block Name--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT prj_habitat.*, prj_block.blockname FROM prj_habitat INNER JOIN prj_block ON prj_habitat.bid = prj_block.id WHERE prj_block.status IN (0, 1, 2, 3, 4, 6) GROUP BY prj_block.id ASC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->blockname . '">' . $fetch->blockname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="grmphynm">GramaPanchayat Name:</label>
                                                    <select name="grmphy_nm" id="grmphy_nm" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select GramaPanchayat Name--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT prj_habitat.*, prj_gpanchayat.gpname FROM prj_habitat INNER JOIN prj_gpanchayat ON prj_habitat.gid = prj_gpanchayat.id WHERE prj_gpanchayat.status IN (0, 1, 2, 3, 4, 6) GROUP BY prj_gpanchayat.id ASC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->gpname . '">' . $fetch->gpname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="vilname">Village Name:</label>
                                                    <select name="vil_name" id="vil_name" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Village Name--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT prj_habitat.*, prj_village.villagename FROM prj_habitat INNER JOIN prj_village ON prj_habitat.vid = prj_village.id WHERE prj_village.status IN (0, 1, 2, 3, 4, 6) GROUP BY prj_village.id ASC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->villagename . '">' . $fetch->villagename . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="habitat_name">Habitat Name:</label>
                                                    <select name="habitat_name" id="habitat_name" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Habitat Name--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `prj_habitat` WHERE `status`IN (0, 1, 2, 3, 4, 6) ORDER BY id ASC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->habitatname . '">' . $fetch->habitatname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Created By:</label>
                                                    <select class="form-control select2" name="fullname" id="fullname">
                                                        <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `prj_habitat` x,`mstr_emp` z WHERE x.`created_by`=z.`id`  Group BY z.`fullname`");
                                                            while ($fetch = mysqli_fetch_object($result)) 
                                                            {
                                                                echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
                                                            }
                                                        ?>
                                                    </select>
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
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center" id="sname">State Name</th>
                                                <th class="text-center" id="distname">District Name</th>
                                                <th class="text-center" id="blockname">Block Name</th>
                                                <th class="text-center" id="gpname">GramaPanchayat Name</th>
                                                <th class="text-center" id="villagename">Village Name</th>
                                                <th class="text-center" id="habitatname">Habitat Name</th>
                                                <th class="text-center">Habitat ID</th>
                                                <th class="text-center">Created On</th>   
                                                <th class="text-center"> Created By </th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center"> Approval Status Details</th>
                                                <th class="text-center"> Operations </th>         
                                            </tr>
                                        </thead>
                                        <?php
                                             if(isset($_GET['emp_type']) && $_GET['emp_type'] == 'approve'){
                                                $result1 = "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.                                                                                  FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['emp_type'] == 'pending'){
                                                $result1 = "SELECT ph.*, ps.sname AS sname, pd.distname AS distname, pb.blockname AS blockname,pg.gpname AS gpname,pv.villagename AS villagename, m.fullname AS fullname FROM prj_habitat ph LEFT JOIN prj_state ps ON ph.sid = ps.id LEFT JOIN prj_district pd ON ph.did = pd.id LEFT JOIN prj_block pb ON ph.bid = pb.id LEFT JOIN prj_gpanchayat pg ON ph.gid = pg.id LEFT JOIN prj_village pv ON ph.vid = pv.id LEFT JOIN mstr_emp m ON pv.created_by = m.id WHERE (ph.status = '2' OR ph.status = '0')";
                                            }else if($_GET['emp_type'] == 'reject'){
                                                $result1 = "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.villagename FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status`= '6' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['emp_type'] == 'hold'){
                                                $result1 = "SELECT a.*,d.id as detailsid,s.sname,e.distname,b.blockname,g.gpname,v.villagename,m.fullname as fullname,emp.fullname as fullname FROM prj_habitat as a LEFT JOIN prj_habitat_history_details as d on a.id = d.parent_id LEFT JOIN prj_state as s on a.sid = s.id LEFT JOIN prj_district as e on a.did = e.id LEFT JOIN prj_block as b on a.bid = b.id LEFT JOIN prj_gpanchayat as g on a.gid = g.id LEFT JOIN prj_village as v on a.vid = v.id LEFT JOIN mstr_emp as m on m.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '4' AND d.created_by ='" . $sessionid . "'";
                                            }else if($_GET['emp_type'] == 'recheck'){
                                                $result1 = "SELECT x.*, y.sname, z.distname,a.blockname, m.fullname,g.gpname,v.villagename FROM `prj_habitat` x INNER JOIN `prj_state` y ON x.`sid` = y.`id` INNER JOIN `prj_district` z ON x.`did` = z.`id` INNER JOIN `prj_block` a on x.`bid`=a.`id` INNER JOIN `prj_gpanchayat` g on x.`gid`=g.`id` INNER JOIN `prj_village` v on x.`vid`=v.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                            }else{
                                                $result1 = "SELECT x.*, y.sname AS sname, z.distname AS distname, a.blockname AS blockname, m.fullname AS fullname, g.gpname AS gpname ,v.villagename AS villagename FROM prj_habitat x INNER JOIN prj_state y ON x.sid = y.id INNER JOIN prj_district z ON x.did = z.id INNER JOIN prj_block a ON x.bid = a.id INNER JOIN prj_gpanchayat g ON x.gid = g.id INNER JOIN prj_village v ON x.vid = v.id INNER JOIN mstr_emp m ON x.created_by = m.id";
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
       
        var pgNm = "mnghabitat";  //chetan 
        var emp_type = $('#emp_type').val();
        //alert(emp_type);
        if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
        var query = "<?php echo $result1;?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var st_name = $('#st_name').val();
        var dist_name = $('#dist_name').val();
        var block_name = $('#block_name').val();
        var grmphy_nm = $('#grmphy_nm').val();
        var vil_name = $('#vil_name').val();
        var habitat_name = $('#habitat_name').val();
        var fullname = $('#fullname').val();

        if(fdt!='' && tdt!=''){
            query += " AND x.`created_on` BETWEEN '"+fdt+"' AND '"+tdt+"'";
        }
        else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
        }
        else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if( st_name!=''){
            query += " AND y.`sname` = '"+st_name+"'";
        }
        if( dist_name!=''){
            query += " AND z.`distname` = '"+dist_name+"'";
        }
        if( block_name!=''){
            query += " AND a.`blockname` = '"+block_name+"'";
        }if( grmphy_nm!=''){
            query += " AND g.`gpname` = '"+grmphy_nm+"'";
        }if( vil_name!=''){
            query += " AND v.`villagename` = '"+vil_name+"'";
        }if( habitat_name!=''){
            query += " AND x.`habitatname` = '"+habitat_name+"'";
        }
        if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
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
            if(emp_type =="hold"){
                    sortby = "GROUP BY id DESC"
            }else if(emp_type =="pending"){
                sortby = " ORDER BY `id` DESC";
            }else{
                sortby = " ORDER BY x.`id` DESC";
            }
            
        }

        if(field=='sname'){
            query += " ORDER BY x.`sname`";
        }
        if(field=='distname'){
            query += " ORDER BY x.`distname`";
        }if(field=='blockname'){
            query += " ORDER BY x.`blockname`";
        }if(field=='gpname'){
            query += " ORDER BY x.`gpname`";
        }if(field=='villagename'){
            query += " ORDER BY x.`villagename`";
        }if(field=='habitatname'){
            query += " ORDER BY x.`habitatname`";
        }
        if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url:"get_habitat_data.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,emp_type: emp_type},                    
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
     function tabfunction(val) 
    {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }
    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = sessionStorage.getItem('current_status');
        var st_name = $('#st_name').val();
        var dist_name = $('#dist_name').val();
        var block_name = $('#block_name').val();
        var grmphy_nm = $('#grmphy_nm').val();
        var vil_name = $('#vil_name').val();
        var habitat_name = $('#habitat_name').val();
        var fullname = $('#fullname').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_location/mng_habitat_download_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&st_name=" + st_name + "&dist_name=" + dist_name + "&block_name=" + block_name + "&grmphy_nm=" + grmphy_nm +"&vil_name="+vil_name +"&habitat_name="+habitat_name + "&fullname=" + fullname + "&empid=" + empid);
    }

    function downloadexcel_all(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = sessionStorage.getItem('current_status');
        var st_name = $('#st_name').val();
        var dist_name = $('#dist_name').val();
        var block_name = $('#block_name').val();
        var grmphy_nm = $('#grmphy_nm').val();
        var vil_name = $('#vil_name').val();
        var habitat_name = $('#habitat_name').val();
        var fullname = $('#fullname').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_location/mng_habitat_download_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&st_name=" + st_name + "&dist_name=" + dist_name + "&block_name=" + block_name + "&grmphy_nm=" + grmphy_nm +"&vil_name="+vil_name +"&habitat_name="+habitat_name + "&fullname=" + fullname + "&empid=" + empid);
    }
</script>