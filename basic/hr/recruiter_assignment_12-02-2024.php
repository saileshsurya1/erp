<?php 
	require_once('../auth.php'); 
	include('../approvalmatrixfunction.php'); 
    require_once('../new_header.php');
?>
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
        .fltr{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
        }
        .fltr.open{
            display:block;
        }
        .table th.actv,.table td.actv {
            display: table-cell;
        } 
        .toggles input {
            margin: 0;
            margin-right: 10px;
        }
        .toggles span {
          font-size: 12px;
        }
    </style>

        <title>Manpower Recruiter Assignment : Suryam Group</title>

            <div id="page-wrapper">
                <section class="top-sec animatePageIn" id="pageContent">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12 text-center">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Recruiter Assignment</h5>
                                        <marquee><p class="mb-0 text-danger">Manpower Recruiter Assignment || Manpower Recruiter Assignment</p></marquee>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="assigndatapdfformat" data-placement="top" title="Download Assignment PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" id="assigndataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Assignment Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForManpAssign()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="panel-heading">
                                        <form class="" name="assignsearch" method="post" action="">
                                            <div class="form-row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <div class="input-group">
                                                              <input type="text" name="assigntxtfrmdate" id="assigntxtfrmdate" class="form-control timepkr" value="" placeholder="From Date">
                                                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <div class="input-group">
                                                              <input type="text" name="txttodate" id="assigntabtxttodate" class="form-control timepkr" value="" placeholder="To Date">
                                                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                           <input type="text" name="srcjobtitle" id="assignsearchjob" placeholder="Job Title" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <select name="assignsearchdept" id="assignsearchdept" class="form-control select2">
                                                                <option value="">Department</option>
                                                                <?php
                                                                $getDeptNames = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE `status`='1' ORDER BY dept_name");
                                                                $numrows = mysqli_num_rows($getDeptNames); 
                                                                if($numrows > 0){ 
                                                                    while($fetchDeptDetails = mysqli_fetch_object($getDeptNames)){
                                                                        $deptid = $fetchDeptDetails->id;
                                                                        $deptname = $fetchDeptDetails->dept_name;
                                                                    ?>
                                                                    <option value="<?=$deptid;?>"> <?=$deptname;?> </option>
                                                                    <?php
                                                                    }
                                                                }?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                      <div class="form-group">
                                                        <select name="assignsearchlocation" id="assignsearchlocation" class="form-control select2">
                                                          <option value="">--Select Location--</option>
                                                          <?php
                                                            $lctn_qry = mysqli_query($con, "SELECT * FROM hr_location WHERE status='1'");
                                                                while ($lctn_ftch = mysqli_fetch_object($lctn_qry)) {
                                                                  echo '<option value="' . $lctn_ftch->id . '">' . $lctn_ftch->lname . '</option> ';
                                                            }
                                                          ?>
                                                        </select>
                                                      </div>
                                                    </div>

                                                    <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                           <input type="text" name="assignsearchexperience" id="assignsearchexperience" placeholder="Experience" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="text-center">
                                                            <input type="button" name="assignsearchbtn" value="Search" id="assignsearchbtn" onclick="get_mnpwr_assndtls('',0)" class="btn btn-success">
                                                            <a href="<?php $_SERVER['PHP_SELF']; ?>" class="btn btn-default">      
                                                                <i class="fa fa-refresh" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                            <select class="form-control" name="state" id="maxRows" onChange="get_mnpwr_assndtls()">
                                                               <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                               <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                               <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                               <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                               <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="form-group input-group">
                                                            <input type="text" id="search_input_assign" onkeyup="FilterkeyWord_assign_table()" placeholder="Search.." class="form-control">
                                                            <span class="input-group-btn">
                                                                <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6 pull-right">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                            </span>
                                                            <div class="table_column_filter fltr">
                                                                <div class="toggles">
                                                                    <label><input type="checkbox" value="all" ><span>All</span></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="table-responsive px-2">

                                        <table class="table table-striped table-bordered table-hover w-100" id="dataTbl3">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting slnocol3">Sl No</th>
                                                    <th class="text-center sorting">JR No</th>
                                                    <th class="text-center sorting">Created By</th>
                                                    <th class="text-center sorting">Date & Time</th>
                                                    <th class="text-center sorting">Job Title</th>
                                                    <th class="text-center sorting">Department</th>
                                                    <th class="text-center sorting">Job Location</th>
                                                    <th class="text-center sorting">Experience</th>
                                                    <th class="text-center sorting">No. Of Position Required</th>
                                                    <th class="text-center sorting">JD Status</th>
                                                    <th class="text-center sorting oprtn">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody id="assign_list_data_show">
                                                <?php
                                                    $assn_query = "SELECT x.* FROM `hr_manpower_requisition` x WHERE NOT EXISTS (SELECT y.`manpwr_req_id` FROM `manpower_recruiter_assignment` y WHERE x.`id` = y.`manpwr_req_id`) AND x.`apprv_status`='1' AND x.`is_job_des_added`<>'Completed'";
                                                ?>
                                            </tbody>
                                        </table>

                                        <div class="rows_count"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- /#page-wrapper -->
       
        <center><?php require_once('../new_footer.php'); ?></center>


        <script type="text/javascript">
            $(document).ready(function() {
                get_mnpwr_assndtls();
                $('#assigndataexcelformat').unbind('click').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn",
                            name: "Data",
                            filename: "recruiter_assignment_data",
                        });
                        // location.reload(true);
                    });

                $('#assigndatapdfformat').unbind('click').click(function(){
                    $('.oprtn').hide();

                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    // location.reload(true);
                });
            });

            function convertDateFormat(inputDate) {
                  // Split the input date into day, month, and year
                  var dateArray = inputDate.split('/');

                  // Create a new Date object using the components in the desired order (year, month - 1, day)
                  var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);

                  // Check if the date is valid
                  if (isNaN(formattedDate.getTime())) {
                    return null; // or handle accordingly based on your requirements
                  }

                  // Get the components of the formatted date
                  var year = formattedDate.getFullYear();
                  var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
                  var day = String(formattedDate.getDate()).padStart(2, '0');

                  // Concatenate the components in the desired format
                  var result = year + '-' + month + '-' + day;

                  return result;
            }

            function get_mnpwr_assndtls(current='', start=0){
               
                var orderby = " ORDER BY x.`created_on` DESC";
                var pgNo =  current; 
                var frmdate = $("#assigntxtfrmdate").val();
                var newFrmDate = convertDateFormat(frmdate);
                var todate = $("#assigntabtxttodate").val();
                var newToDate = convertDateFormat(todate);
                var searchjob = $("#assignsearchjob").val();
                var searchdept = $("#assignsearchdept").val();
                var searchlocation = $("#assignsearchlocation").val();
                var searchexperience = $("#assignsearchexperience").val();

                var limit = $('#maxRows').val();
                var query = "<?php echo $assn_query; ?>"; 

                $('#dataTbl3 td, #dataTbl3 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);

               if(newFrmDate !== null && newToDate !== null){
                  query += " AND x.`created_on` BETWEEN '"+newFrmDate+"' AND '"+newToDate+"'";
               } else if(newFrmDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newFrmDate+'%'+"'";
               } else if(newToDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newToDate+'%'+"'";
               }
               if(searchjob!=''){
                  query += " AND x.`job_title` LIKE '"+'%'+searchjob+'%'+"'";
               } 
               if(searchdept!=''){
                query += " AND x.`dept_id`='"+searchdept+"'";
               }
               if(searchlocation!=''){
                  query += " AND x.`location`='"+searchlocation+"'";
               }
               if(searchexperience!=''){
                  query += " AND x.`experience` LIKE '"+'%'+searchexperience+'%'+"'";
               }
               query += orderby;
               console.log(query)
                $.ajax({
                    type: 'POST',
                    url: 'get_manpower_assign_data.php',
                    data: {action: "assn_list",query:query,page:pgNo,limit:limit,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);

                        $('tbody').html(obj['tbl']);
                        $('.rows_count').html(obj['pgHtml']);
                    }
                });
            }

            function navPage(current){
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              get_mnpwr_assndtls(current);
            }
        </script>

        <!-- table column sorting start -->
            <script>

                $(function () {
                    $('[data-toggle="tooltip"]').tooltip()
                });
                // all tab sorting start
                $(document).ready(function () {
                    //GET ALL COLUMN NAMES
                    let th = $('#dataTbl3 th').map(function () {
                          return $(this).text();
                    }).get();
                    // APPEND COLUMN NAMES TO FILTER
                    $('.table_column_filter .toggles').append(
                        $.map(th, function (ele) {
                            return `<label>
                                <input type="checkbox" id="${ele}" value="${ele}">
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
                            $('#dataTbl3 td, #dataTbl3 th').show();
                            $('.table_column_filter .toggles :checkbox').prop('checked', true);
                          } else {
                            $('#dataTbl3 td, #dataTbl3 th').hide();
                            $('.table_column_filter .toggles :checkbox').prop('checked', false);
                          }
                          $('#dataTbl3 td, #dataTbl3 th').toggle(status);
                        } else {
                          $('#dataTbl3 td:nth-child(' + (th.indexOf(value) + 1) + '), #dataTbl3 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                        }
                    }
                    $form.on('change', toggleColumn);
                });
                $(".table_filtericon").click("on", function(){
                    $(".table_column_filter").toggleClass("open");
                });
            // all tab sorting end

            </script>
        <!-- table column sorting end -->

        <!-- all search type script -->
        <script type="text/javascript">
            // Approve Table search script
            function FilterkeyWord_assign_table() {
               // Count td if you want to search on all table instead of specific column
               var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
               // Declare variables
               var input, filter, table, tr, td, i;
               input = document.getElementById("search_input_assign");
               var input_value = document.getElementById("search_input_assign").value;
               filter = input.value.toLowerCase();
               if (input_value != '') {
                  table = document.getElementById("dataTbl3");
                  tr = table.getElementsByTagName("tr");
                  // Loop through all table rows, and hide those who don't match the search query
                  for (i = 1; i < tr.length; i++) {
                     var flag = 0;
                     for (j = 0; j < count; j++) {
                        td = tr[i].getElementsByTagName("td")[j];
                        if (td) {
                           var td_text = td.innerHTML;
                           if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                              //var td_text = td.innerHTML;  
                              //td.innerHTML = 'shaban';
                              flag = 1;
                           } else {
                              //DO NOTHING
                           }
                        }
                     }
                     if (flag == 1) {
                        tr[i].style.display = "";
                     } else {
                        tr[i].style.display = "none";
                     }
                  }
               } else {
                  //RESET TABLE
                  $('#maxRows').trigger('change');
               }
            }
        </script>

<!-- download excel for all data -->
    <script type="text/javascript">
        function excelWithAllForManpAssign(){
            window.location.href="manpower_recruiter_assignment_report.php?action='all'";
        }
    </script>