<?php 
	require_once('../auth.php'); 
	require_once('../new_header.php');
	include('../approvalmatrixfunction.php'); 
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
            .dropdown_table1{
                right: 0;
                padding: 0;
                box-shadow: unset;
                border: unset;
                top: 60px;
                position: absolute;
                z-index: 9999;
                display: none;
            }   
            .dropdown_table1.open{
                display:block;
            }

            .listing_tableID th,
            .listing_tableID td {
                display: none;
            }

            .listing_tableID th.actv,
            .listing_tableID td.actv {
                display: table-cell;
            }
            .pagination > li {
	          float:left;
	          list-style-type: none;
	          cursor: pointer;
	        }
        </style>

        <title>Dashboard : Suryam Group</title>

        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

            <div id="page-wrapper">
                <section class="top-sec animatePageIn" id="pageContent">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12 text-center">
                                        <h5 class="fw-bolder m-0 pt-1 text-center">Recruiter Assignment</h5>
                                        <marquee><p class="mb-0 text-danger">Recruiter Assignment || Recruiter Assignment</p></marquee>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                        <div class="list_icon text-right mr-1">
                                            <a class="btn btn-social-icon" data-toggle="tooltip" id="assigndatapdfformat" data-placement="top" title="Download Assignment PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                            <a class="btn btn-social-icon" id="assigndataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Assignment Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                            <a href="../new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <form class="" name="assignsearch" method="post" action="">
                                                <div class="form-row">
                                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group mb-1">
                                                            <!-- <label for="pname">Form Date</label> -->
                                                            <div class="input-group">
                                                              <input type="text" name="assigntxtfrmdate1" id="assigntxtfrmdate1" class="form-control timepkr" value="" placeholder="Form Date">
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

                                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="text-center">
                                                            <input type="submit" name="assignsearchbtn" value="Search" id="assignsearchbtn" class="btn btn-success">
                                                            <a href="<?php $_SERVER['PHP_SELF']; ?>" class="btn btn-default">      
                                                                <i class="fa fa-refresh" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="num_rows">
                                                            <!--Show Numbers Of Rows -->
                                                            <select class="form-control" name="selnumrows2">
                                                               <option value="10">10</option>
                                                               <option value="25">25</option>
                                                               <option value="50">50</option>
                                                               <option value="100">100</option>
                                                               <option value="200">200</option>
                                                               <option value="5000">Show ALL Rows</option>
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

                                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                            </span>

                                                            <div class="dropdown_table1">
                                                                <div class="toggles" id="chkboxDiv2">
                                                                   <!--  <label><span>All</span> <input type="checkbox" name="" class="checkAll" value=""></label> -->
                                                                    <label><span>Slno</span> <input type="checkbox" name="slnocol2"></label>
                                                                    <label><span>JR No</span> <input type="checkbox" name="jrno2" ></label>
                                                                    <label><span>Job Title</span> <input type="checkbox" name="jrtitle2"></label>
                                                                    <label><span>Department</span> <input type="checkbox" name="deptcol2"></label>
                                                                    <label><span>Category</span> <input type="checkbox" name="categry2"></label>
                                                                    <label><span>Expected CTC</span> <input type="checkbox" name="paygrde2"></label>
                                                                    <label><span>Experience</span> <input type="checkbox" name="exprnce2"></label>
                                                                    <label><span>Request By</span> <input type="checkbox" name="rqstbycol2"></label>
                                                                    <label><span>Status</span> <input type="checkbox" name="stscol2"></label>
                                                                    <label><span>Date</span> <input type="checkbox" name="datecol2"></label>
                                                                    <label><span>Operation</span> <input type="checkbox" name="oprtn2"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="dataTbl3">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sn sorting slnocol3">Sl No</th>
                                                    <th class="text-center pi sorting jrno3">JR No</th>
                                                    <th class="text-center viewp sorting datecol3">Date & Time</th>
                                                    <th class="invoicenum sorting jrtitle3">Job Title</th>
                                                    <th class="text-center rwqno sorting deptcol3">Department</th>
                                                    <th class="text-center">Job Location</th>
                                                    <th class="text-center platform sorting exprnce3">Experience (In Month)</th>
                                                    <th class="text-center">No. Of Position Required</th>
                                                    <th class="text-center viewp sorting oprtn2">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody id="assign_list_data_show">
                                                <?php
                                                $query3 = mysqli_query($con, "SELECT x.* FROM `hr_manpower_requisition` x WHERE NOT EXISTS (SELECT y.`manpwr_req_id` FROM `manpower_recruiter_assignment` y WHERE x.`id` = y.`manpwr_req_id`) AND x.`apprv_status`='1'");
                                                $k = 1;
                                                while($fetch3 = mysqli_fetch_object($query3)) {
                                                    ?>
                                                    <tr> 
                                                        <td class="slnocol3"><?php echo $k; ?></td> 
                                                        <td class="jrno3"><?php echo $fetch3->jrno; ?></td>
                                                        <td class="datecol3"> <?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch3->created_on)); echo $new_date_created_on ?></td>
                                                        <td class="jrtitle3"><?php echo $fetch3->job_title; ?></td>
                                                        <td class="deptcol3">
                                                            <?php
                                                            $dept_qry3 = mysqli_query($con, "SELECT `dept_name` FROM hr_department WHERE status='1' AND id=".$fetch3->dept_id);
                                                            $dept_ftch3 = mysqli_fetch_object($dept_qry3);
                                                            echo $dept_ftch3->dept_name; 
                                                            ?>
                                                        </td>

                                                        <td class="paygrde3">
                                                            <?php
                                                            $query11 = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch3->location);
                                                            $lctn_ftch3 = mysqli_fetch_object($query11);
                                                            echo $lctn_ftch3->lname; 
                                                            ?>
                                                        </td>
                                                        <td class="exprnce3"><?php echo $fetch3->experience; ?></td>

                                                        <td class="paygrde3"><?php echo $fetch3->no_of_pos; ?></td>

                                                        <td class="oprtn2 text-center">
                                                            <a onclick="window.open('<?php echo SITE_URL; ?>/basic/hr/view_recruiter_assignment.php?id=<?php echo $fetch3->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                                                        </td>
                                                    </tr> 
                                                    <?php 
                                                    $k++; 
                                                    } ?>
                                            </tbody>
                                        </table>

                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="rows_count">Showing 1 to 10 of 30 entries</div>
                                        </div>

                                        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                            <div class='pagination-container'>
                                                <nav>
                                                    <ul class="pagination">
                                                        <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>
                                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                        <li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                    </ul>
                                                </nav>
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
       
        <center><?php require_once('../new_footer.php'); ?></center>

		<!-- assignment search filter start-->
            <script>
                $(document).ready(function() {
                    $('#assignsearchbtn').click(function(event) {
                        event.preventDefault(); // Prevent the default form submission
                        var assigntxtfrmdate1 = $("#assigntxtfrmdate1").val();
                        var assignsearchjob = $("#assignsearchjob").val();
                        var assignsearchdept = $("#assignsearchdept").val();
                        var assignsearchlocation = $("#assignsearchlocation").val();
                        var assignsearchexperience = $("#assignsearchexperience").val();
                        $.ajax({
                            type: 'POST',
                            url: 'fetch_assign_search_data.php',
                            data: {action_assign: "getassignFltrList",assigntxtfrmdate1: assigntxtfrmdate1,assignsearchjob: assignsearchjob,assignsearchdept: assignsearchdept,assignsearchlocation: assignsearchlocation,assignsearchexperience: assignsearchexperience},
                                success: function(response) {   
                                console.log(response);
                                $('#assign_list_data_show').html(response);
                            }
                        });
                    });
                });
            </script>
        <!-- assignment search filter end-->

        <script>
            //tooltip mouseover PDF xsl
            $(function () {
               $('[data-toggle="tooltip"]').tooltip()

               $('.timepkr').datetimepicker({
                    allowInputToggle: true,
                    showClose: true,
                    showClear: true,
                    showTodayButton: true,
                    format: "DD/MM/YYYY",
                    //format: "DD/MM/YYYY hh:mm:ss A",
                    icons: {
                      time:'fa-sharp fa-solid fa-alarm-clock',
                      date:'fa-duotone fa-trash-can',
                      up:'fa fa-chevron-up',
                      down:'fa fa-chevron-down',
                      previous:'fa fa-chevron-left',
                      next:'fa fa-chevron-right',
                      today:'fa fa-chevron-up',
                      clear:'fa fa-trash',
                      close:'fa fa-close'
                    },
                });
            });
            //End tooltip mouseover PDF xsl

            // $("#data_Tbl").dataTable();
            $('.checkAll').change(function() {
                if (this.checked) {
                    $('.listing_tableID th, .listing_tableID td').addClass('actv');
                    $('.toggles :checkbox').prop('checked', true); 
                }
                else {
                    $('.listing_tableID th, .listing_tableID td').removeClass('actv');
                    $('.toggles :checkbox').prop('checked', false); 
                }
            });

            $(document).ready(function () {
                $('.listing_tableID th, .listing_tableID td').addClass('actv');
                $('.toggles :checkbox').prop('checked', true);
      
                let $form = $('.toggles');

                function toggleColumn(event) {
                    let $checkbox = $(event.target);
                    let value = $checkbox.val();
                    let $target = $(`.${value}`);
                    if ($checkbox.is(':checked')) {
                        $target.addClass('actv');
                    }
                    else {
                        $target.removeClass('actv');
                        $('.checkAll:checkbox').prop('checked', false);
                    }
                }
                $form.on('change', toggleColumn);

                    $('#assigndataexcelformat').click(function(){
                        $("#dataTbl3").table2excel({
                            exclude: ".oprtn2",
                            name: "Data",
                            filename: "recruiter_assignment_data",
                        });
                        location.reload(true);
                    });

                $('#assigndatapdfformat').click(function(){
                    $('.oprtn2').hide();

                    var divToPrint = document.getElementById("dataTbl3");
                    newWin = window.open("");
                    newWin.document.write(divToPrint.outerHTML);
                    newWin.print();
                    newWin.close();
                    location.reload(true);
                });

            });

            $(".table_filtericon").click("on", function(){
                $(".dropdown_table1").toggleClass("open");
            });

            $(function (){
                var $chk2 = $("#chkboxDiv2 input:checkbox"); // cache the selector
                var $tbl2 = $("#dataTbl2");
             
                $chk2.prop('checked', true); // check all checkboxes when page loads
             
                $chk2.click(function () {
                    var colToHide2 = $tbl2.find("." + $(this).attr("name"));
                    $(colToHide2).toggle();
                });
            });

            $(function (){
                var $chk5 = $("#chkboxDiv5 input:checkbox"); // cache the selector
                var $tbl5 = $("#dataTbl5");
             
                $chk5.prop('checked', true); // check all checkboxes when page loads
             
                $chk5.click(function () {
                    var colToHide5 = $tbl5.find("." + $(this).attr("name"));
                    $(colToHide5).toggle();
                });
            });
        </script>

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
    </body>
</html>

