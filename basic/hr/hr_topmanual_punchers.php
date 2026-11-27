<?php 
   require_once('../auth.php');
   require_once('../config.php');
   error_reporting(E_ERROR | E_PARSE);
   require_once('../new_header.php');
?>
<title>Manual Punching Report</title>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<style type="text/css">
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
    #listing_tableID th,
    #listing_tableID td {
        white-space: nowrap;
    }
    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }
    .table_column_filter .toggles span {
      font-size: 12px;
    }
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
</style> 
<?php 
    function ftchname($con,$id) {
        $ftchname = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$id'");
        $ftchnamers = mysqli_fetch_object($ftchname);
        return $ftchnamers->fullname;
    }
?>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>                           
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Top 25 Manual Puncher's Report</h5>
                                <marquee><p class="mb-0 text-danger">Top 25 Manual Puncher's Report</p></marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_all()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexl_all()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" id="exceldwnld"></i></a>                                 
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="listing_reqtab">
                                    <div class="panel-heading">
                                        <div class="row">                                      
                                            <div class="form-row">                                             
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date" id="datetimepicker1">
                                                            <input type="text" class="form-control" name="from_date" id="id_2" placeholder="Select Month and Year"  autocomplete="off">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-lines"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="emp_name" class="form-control select2" id="emp_name">
                                                            <option value="" selected="selected">Select Employee</option>
                                                            <?php 
                                                                $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                                                while($fetchemprs = mysqli_fetch_object($fetchemp)) { 
                                                            ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dept" class="form-control select2" id="dept">
                                                            <option value="" selected="selected">Select Department</option>
                                                            <?php 
                                                                $fetchdept = mysqli_query($con,"SELECT `id`,`dept_name` FROM `hr_department` WHERE `status`='1' "); 
                                                                while($fetchdeptrs = mysqli_fetch_object($fetchdept)) { 
                                                            ?>
                                                            <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->dept_name; ?></option>   
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dept_head" class="form-control select2" id="dept_head">
                                                            <option value="" selected="selected">Department Head</option>
                                                            <?php 
                                                                $fetchdept_name = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' "); 
                                                                while($fetchdept_namers = mysqli_fetch_object($fetchdept_name)) {
                                                            ?>
                                                            <option value="<?php echo $fetchdept_namers->id; ?>" ><?php echo $fetchdept_namers->fullname; ?></option>
                                                                
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="text-center">
                                                        <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                    </div>                                                 
                                                </div>
                                            </div>
                                            <div class="form-row py-2">
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <!-- <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10" <?php //if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                <option value="25" <?php //if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                <option value="50" <?php //if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                <option value="100" <?php //if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                <option value="200" <?php //if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>                                                      
                                                    </select>-->
                                                    </div>
                                                </div>
                                                <div class="col-lg-8"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                    <!--<div class="form-group input-group">
                                                       <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                       <span class="input-group-btn">
                                                       <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                       </button>
                                                       </span>
                                                    </div>-->
                                                </div>                                                 
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                    <div class="dropdown float-right">
                                                        <span class="table_filtericon mb-1" style="display: table; margin:0 auto;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                    <a href="hr_manualinout_rpt.php" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                                                </div>                                                 
                                            </div> 
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting">SL NO</th>
                                                    <th class="text-center sorting">MONTH/YEAR</th>
                                                    <th class="text-center sorting">NAME</th>
                                                    <th class="text-center sorting">DEPARTMENT</th>
                                                    <th class="text-center sorting">DEPARTMENT HEAD</th>
                                                    <th class="text-center sorting">NO OF IN TIMES</th>
                                                    <th class="text-center sorting">NO OF OUT TIMES</th>
                                                    <th class="text-center sorting">NO OF TIMES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php                                     
                                                    $mnth = date('m');
                                                    $yr = date('Y');
                                                    //echo "SELECT a.* FROM (SELECT x.*,y.`fullname`, z.`dept_name`, k.`dept_head`, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE in_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) + (SELECT COUNT(*) FROM hr_attendance_mstr WHERE out_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) AS sumf FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` k WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`=k.`id` AND (`in_status`='2' OR `out_status`='2') AND MONTH(x.pdate)='$mnth' AND YEAR(x.pdate)='$yr' GROUP BY y.fullname) as a ORDER BY a.sumf DESC";
                                                    $res = "SELECT a.* FROM (SELECT a.* FROM (SELECT x.*,y.`fullname`, z.`dept_name`, k.`dept_head`, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE in_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) AS intmecunt, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE out_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) AS outmecunt FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` k WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`=k.`id` AND (`in_status`='2' OR `out_status`='2') AND MONTH(x.pdate)='$mnth' AND YEAR(x.pdate)='$yr' GROUP BY y.fullname) as a ORDER BY a.intmecunt DESC";
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
    </section>
</div>
<?php require_once('../new_footer.php'); ?>
<script>
    //tooltip mouseover PDF / xsl
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });

    // Table column filter dynamic 
    $(document).ready(function () {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID th').map(function () {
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
    function toggleColumn(event) {
    let value = event.target.value;
    let status = event.target.checked;
    // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
    if (value == 'all') {
        if (status){
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
        $('#listing_tableID td, #listing_tableID th').hide();
        $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_tableID td, #listing_tableID th').toggle(status);
    } else {
        $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
    }
    }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    
    //Script for dynamic excel download report...
    $('#exceldwnld').click(function(){
        $("#listing_tableID").table2excel({
            filename: "additional_invoice_excel",
            extend: 'csv'
        });
    });

//Function to get data....
function load_data(current, start){ 
    var limit = 25;
    var pgNo =  current; 
    var orderby = " ORDER BY x.`created_on` DESC";                
    var query = "<?php echo $res;?>";  
    // Search panel section..............
    
    var emp_name = $('#emp_name').val();
    var dept = $('#dept').val();
    var dept_head = $('#dept_head').val();
    var mnthyr = $('#id_2').val();
    var myArray = mnthyr.split("-");
    if(myArray!='') {
        var month = myArray[1];
        var year = myArray[0];
    } else {
        var month = (new Date).getMonth()
        var year = (new Date).getFullYear();
    }
              
    var query = "SELECT a.* FROM (SELECT x.*,y.`fullname`, z.`dept_name`, k.dept_head, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE in_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) as intmecunt, (SELECT COUNT(*) FROM hr_attendance_mstr WHERE out_status = '2' AND mstr_emp_id=x.mstr_emp_id AND MONTH(pdate)=MONTH(x.pdate) AND YEAR(pdate)=YEAR(x.pdate)) as outmecunt FROM `hr_attendance_mstr` x, `mstr_emp` y, `hr_department` z, `hr_employee_service_register` k WHERE x.`mstr_emp_id`= y.`id` AND x.`dept`= z.`id` AND x.`srvc_reg_id`= k.`id` AND (`in_status`='2' OR `out_status`='2') AND MONTH(x.pdate)='"+month+"' AND YEAR(x.pdate)='"+year+"' GROUP BY y.fullname) as a ORDER BY a.outmecunt DESC";
             
    if(emp_name!='') {
        query += " AND x.`mstr_emp_id`='"+emp_name+"'";
    } 
    if(dept!='') {
        query += " AND x.`dept`='"+dept+"'";
    }
    if(dept_head!='') {
        query += " AND a.`dept_head`='"+dept_head+"'";
    }       
               
    $.ajax({
        url:"get_top10_punch_data.php",
        method:"POST",                   
        data:{query:query,page:pgNo,limit:limit,pageName:'manualinout',start:start},
        beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },                    
        success:function(data)
        {
            console.log(data);
            var obj = jQuery.parseJSON(data);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
        }
    })
}
//Function for nav...        
function navPage(current) {
    $('li.page-item').removeClass('active');              
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
} 
   
//Function to auto load ...    
$(document).ready(function(){
    load_data(); 
});   
    
//Pdfdownload....
function downloadpdf_all() {
    var monthyr = $('#id_2').val();
    var emp_name = $('#emp_name').val();
    var dept = $('#dept').val();
    var dept_head = $('#dept_head').val();
    
    window.location.replace("<?php echo SITE_URL; ?>/basic/hr/download_topmanualpunch_allexcl.php?monthyr=" + monthyr+ "&emp_name=" +emp_name+ "&dept=" +dept+ "&dept_head=" +dept_head );
}
//Excel download...
function downloadexl_all() {
    var monthyr = $('#id_2').val();
    var emp_name = $('#emp_name').val();
    var dept = $('#dept').val();
    var dept_head = $('#dept_head').val();
    var alltabId = 1;
    window.location.replace("<?php echo SITE_URL; ?>/basic/hr/download_topmanualpunch_pdf.php?monthyr=" + monthyr+ "&emp_name=" +emp_name+ "&dept=" +dept+ "&dept_head=" +dept_head );
}
</script>
<?php 
//======================================================================================
# Module Name: HR Module
# Page Name: hr_manualinout_rpt.php
# About Page: This page is used for manual attendance Reports.
# Creation By: Sradha Suman Behera
# Creation Date: 09-03-2023
# Modification By: Sradha Suman Behera
# Modification Date: 31-03-2023
# Linked Page(s): 
//======================================================================================
?>
