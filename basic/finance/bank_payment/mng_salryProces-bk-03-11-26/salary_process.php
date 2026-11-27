<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
?> 
    <title>Salary Processing List : Suryam Group</title>
<?php
    $sessionid=$_SESSION['ERP_SESS_ID'];
   

    $val_tab_list = $_GET['tab_list'];
    if($val_tab_list !=''){
        if($val_tab_list == 'available_tab')$acive_class1 = 'active';
    }else{
        $acive_class = 'active';
    }
    
    $year = date('Y');
    $month = date('m') - 1;
    if ($month == 0) {
        $month = 12;
        $year -= 1;
    }
    $currMonth = '2022-08';
    //$currMonth = sprintf('%04d-%02d', $year, $month); 
    $hrQuery = "SELECT COUNT(id) AS hrcount FROM `hr_employee_salary_processing` WHERE `month` = '$currMonth' AND `status` = '1' AND `f_appr` = '3'";
    $hrResult = mysqli_fetch_object(mysqli_query($con, $hrQuery));
    $hrcountid = $hrResult->hrcount ?? 0;
    ?>

    <style type="text/css">
        .table-responsive {
            max-height: calc(100vh - 150px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
            background: #f1f1f1; 
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888; 
            border-radius: 4px; 
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555; 
        }
        .table-responsive::-webkit-scrollbar:vertical {
            width: 0;
        }
        .table-responsive thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #e1e0e0; 
        }

        #listing_tab {
            width: 100%;
            table-layout: auto; 
        }

        .table td, .table th {
            /*white-space: nowrap;*/ 
        }

        @media (max-width: 768px) {
            #listing_tab {
                display: table;
            }
            #listing_tab th, #listing_tab td {
                display: table-cell; 
                /*white-space: nowrap; */
            }
        }
        @media (max-width: 480px) {
            .table-responsive {
                overflow-x: auto; 
            }
        }
        .side {
          display: flex; 
          justify-content: flex-end;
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
          max-height: 287px;
          overflow: auto;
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
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                    <h4 class="alert-success my-1 p-1 text-center">Salary Processing List</h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <li class="<?=$acive_class ?>">
                                        <a href="salary_process.php" aria-expanded="true">All <span class="badge"><?php echo $hrcountid; ?></span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_pdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">
                                    <div class="row">
                                        <!-- <form class="" name="search" method="get" action=""> -->
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="orgId" id="orgId" required class="form-control select2" onchange="load_data('',0);">
                                                            <option value=''>--Organisation--</option>
                                                            <?php
                                                            $getOrg = mysqli_query($con,"SELECT `id`,organisation FROM  `prj_organisation`  WHERE `status` = '1' GROUP BY `id` ORDER BY `organisation` ASC");
                                                            if($getOrg->num_rows > 0){
                                                                while ($ftch_Org = mysqli_fetch_object($getOrg)) {
                                                                    echo "<option value='" . $ftch_Org->id . "'>" . $ftch_Org->organisation . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>  
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="loctonId" id="loctonId" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getloctonId = mysqli_query($con, "SELECT x.`loc_id`,l.`lname` FROM  `hr_employee_salary_processing` x LEFT JOIN `hr_location` l ON x.`loc_id`=l.`id` LEFT JOIN `hr_department` d ON x.`dept_id`=d.`id` WHERE  x.`f_appr` = '3' AND x.`status` = '1' AND x.`month`= '".$currMonth."' GROUP BY x.`loc_id` ORDER BY l.`lname` ASC");
                                                            echo "<option value=''>--Location--</option>";
                                                            if($getloctonId->num_rows > 0){
                                                                while ($ftch_loctonId = $getloctonId->fetch_object()) {
                                                                    echo "<option value='".$ftch_loctonId->id."'>".$ftch_loctonId->lname."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dptId" id="dptId" class="form-control select2" onchange="load_data('',0)">
                                                            <?php
                                                            $getdptId = mysqli_query($con, "SELECT d.`id`, d.`dept_name` FROM `hr_employee_salary_processing` x LEFT JOIN `hr_department` d ON x.`dept_id`=d.`id` WHERE x.`f_appr` = '3' AND x.`status` = '1' AND x.`month`= '".$currMonth."' GROUP BY d.`id` ORDER BY d.`dept_name` ASC");
                                                            echo "<option value=''>--Department--</option>";
                                                            if ($getdptId->num_rows > 0) {
                                                                while ($ftch_dptId = $getdptId->fetch_object()) {
                                                                    echo "<option value='".$ftch_dptId->id."'>".$ftch_dptId->dept_name."</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-0">
                                                    <div class="num_rows mb-1">
                                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="500">All (Max 500)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-0">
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
                                        <!-- </form> -->
                                    </div>
                                </div>
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-bordered w-100" id="listing_tab">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center">Sl. No.</th>
                                                            <th id="createdDate" class="text-center sorting">Date</th>
                                                            <th id="x.id" class="text-center sorting">Year</th>
                                                            <th id="x.id" class="text-center sorting">Month</th>
                                                            <th id="o.organisation" class="text-center sorting">Organisation</th>
                                                            <th id="l.lname" class="text-center sorting">Location</th>
                                                            <th id="d.dept_name" class="text-center sorting">Department</th>
                                                            <th id="x.id" class="text-center sorting">No. of Employee</th>
                                                            <th id="grass_salary" class="text-center sorting">Gross Salary</th>
                                                            <th id="epf" class="text-center sorting">EPF</th>
                                                            <th id="x.id" class="text-center sorting">ESI</th>
                                                            <th id="x.id" class="text-center sorting">Deduction</th>
                                                            <th id="netqty" class="text-center sorting">Net</th>
                                                            <th>Operation</th>
                                                            <input type="hidden" id="col" name="col" value="">
                                                            <input type="hidden" id="ord" name="ord" value="desc">
                                                        </tr>
                                                    </thead>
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
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        // Table column filter dynamic 
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#listing_tab th').map(function () {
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
                        $('#listing_tab td, #listing_tab th').show();
                        $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                        $('#listing_tab td, #listing_tab th').hide();
                        $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tab td, #listing_tab th').toggle(status);
                } else {
                    $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
      
        $(".table_filtericon").click("on", function(){
            $(".table_column_filter").toggleClass("open");
        });
        $(document).on('click',function(e){
            // $(".table_column_filter").removeClass("open");
        });     
    </script>
    <script>

        $('#listing_tab th.sorting').on("click", function(){
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col == "") {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                if ($(this).hasClass('asc')) {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add descending class to the clicked header
                    $(this).addClass('desc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "desc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                } else {
                    // Reset sorting classes for all headers
                    $('#listing_tab th').removeClass('desc asc');
                    // Add ascending class to the clicked header
                    $(this).addClass('asc');
                    // Set column and order values
                    var col = $(this).attr("id");
                    var ord = "asc";
                    $('#col').val(col);
                    $('#ord').val(ord);
                }
            }
            load_data(); 
        });


        function load_data(current, start) {
            var limit     = $('#maxRows').val();
            var currMonth = '<?php echo $currMonth;?>'
            var orgId     = $('#orgId').val();
            var loctonId  = $('#loctonId').val();
            var dptId     = $('#dptId').val();
            var sts       = $('#sts').val();
            var col       = $('#col').val();
            var ord       = $('#ord').val();
            var searchall =  $('#search_input_all').val();
            
            $.ajax({
                url: "salary_process_list_ajax.php", 
                method: "POST",    
                data: {
                    action: "list_dtls",
                    page: current,
                    limit: limit,
                    start: start,
                    col: col,
                    ord: ord,
                    currMonth:currMonth,
                    orgId:orgId,
                    loctonId:loctonId,
                    dptId:dptId,
                    searchall:searchall
                }, 
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },               
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tab tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);     
                }
            });
        }

        function navPage(current) {
            $('li.page-item').removeClass('active');    
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

        $(document).ready(function(){
            load_data(); 
            //$('#listing_tab th').addClass('sorting');            
       
        });  
    </script>
    <script>
        //----PDF-----
        function download_pdf(option) {
            var currMonth = '<?php echo $currMonth;?>'
            var orgId     = $('#orgId').val();
            var loctonId  = $('#loctonId').val();
            var dptId     = $('#dptId').val();
            if(option == 1){
                var list_dtls = 'list_dtls';
               window.location.replace("cheq_bkRegistr_list_pdf.php?action=" + list_dtls +"&orgId=" + encodeURIComponent(orgId) + "&loctonId=" + encodeURIComponent(loctonId) + "&dptId=" + encodeURIComponent(dptId) + "&currMonth=" + encodeURIComponent(currMonth));
;
            }
        }
        //----Excel-----
        function download_excel(option) {
            var currMonth = '<?php echo $currMonth;?>'
            var orgId     = $('#orgId').val();
            var loctonId  = $('#loctonId').val();
            var dptId     = $('#dptId').val();
            
            if(option == '2'){
                var list_dtls = 'list_dtls';
                $.ajax({
                    url: "cheq_bkRegistr_list_excel.php",
                    method: "POST",
                    data: {
                        action: "list_dtls",orgId:orgId, loctonId:loctonId, dptId:dptId,currMonth:currMonth
                    },
                    success: function(data) {
                        var blob = new Blob([data], {
                            type: 'text/csv'
                        });
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'Cheque_Book_Register_Report_List.csv';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                });
            }
            
        }
    </script> 
    
   
   






