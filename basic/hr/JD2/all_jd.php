<?php
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
?>
<!-- <script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script> -->
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    <title>Job Description All List : Suryam Group</title>

   <style type="text/css">
    #listing_tableID tr td p{
        overflow-y: auto;
        overflow-x: hidden;
        max-height: 150px;
        overscroll-behavior: contain;
    }

    #listing td p {
        width: 4em;
        text-overflow: ellipsis;
        overflow:hidden;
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
      .side {
        justify-content:end;
      }
      th#act {
          width: 7%;
      }
        table th.sorting:after,
        table th.sorting.asc:after,
        table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
    }

    table th.sorting:after {
      content: "\f0dc";
    }

    table th.sorting.asc:after {
      content: "\f0de";
    }

    table th.sorting.desc:after {
      content: "\f0dd";
    }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <ul class="nav nav-tabs" id="tab">
                            <?php
                               $jd_type = isset($_GET['jd_type']) ? $_GET['jd_type'] : 'all'; // Default to 'all' if not set
                               $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `hr_job_description`");
                               $total_results = mysqli_fetch_object($result);
                            ?>

                            <li class="<?php echo ($jd_type == 'all') ? 'active' : ''; ?>">
                                <a href="all_jd.php" onclick="getPagination('all_tab')" aria-expanded="true">All  <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>

                            <?php
                               $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `hr_job_description` WHERE `status_for_approve`='1'");
                               $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($jd_type == 'approve') ? 'active' : ''; ?>">
                                <a href="all_jd.php?jd_type=approve" onclick="getPagination('aprv_tab')" aria-expanded="true">Approve <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>
                            <?php
                               $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `hr_job_description` WHERE `status_for_approve`='6'");
                               $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($jd_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="all_jd.php?jd_type=Reject" onclick="getPagination('cncl_tab')" aria-expanded="true">Reject <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>
                            <?php
                               $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `hr_job_description` WHERE `status_for_approve`= '3'");
                               $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($jd_type == 'Recheck') ? 'active' : ''; ?>">
                                <a href="all_jd.php?jd_type=Recheck" onclick="getPagination('rchk_tab')" aria-expanded="false">Recheck <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>
                            <?php
                               $result = mysqli_query($con,"SELECT COUNT(*) as totl FROM `hr_job_description` WHERE `status_for_approve`='4'");
                               $total_results = mysqli_fetch_object($result);
                            ?>
                            <li class="<?php echo ($jd_type == 'Hold') ? 'active' : ''; ?>">
                                <a href="all_jd.php?jd_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="false">Hold <span class="badge"><?php echo $total_results->totl; ?></span></a>
                            </li>

                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">All Job Description</h5>
                                <marquee><p class="mb-0 text-danger">All Job Description || All Job Description</p></marquee>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="jd_type" id="jd_type" value="<?php echo $_GET['jd_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                            <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                            <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForManp()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... -->
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="frmdate" id="frmdate" class="form-control timepkr" placeholder="Form Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="txttodate2" id="todate" class="form-control timepkr" value="" placeholder="To Date">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="srcjobtitle" id="searchjob" placeholder="Job Title" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srcdepartment" id="searchdept" class="form-control select2">
                                                <option value="">Search Department</option>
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="srclocation" id="searchlctn" class="form-control select2">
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <input type="text" name="srcexperience" id="searchexperience" placeholder="Experience" class="form-control">
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12">
                                          <div class="pull-right">
                                            <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">

                                       <?php if(!isset($_GET['jd_type'])){$tabb = 'all_tab';}?>
                                       <?php if(isset($_GET['jd_type']) && $_GET['jd_type'] == 'approve'){$tabb = 'aprv_tab';} ?>
                                       <?php if(isset($_GET['jd_type']) && $_GET['jd_type'] == 'Reject'){$tabb = 'cncl_tab';} ?>
                                       <?php if(isset($_GET['jd_type']) && $_GET['jd_type'] == 'Recheck'){$tabb = 'rchk_tab';} ?>
                                       <?php if(isset($_GET['jd_type']) && $_GET['jd_type'] == 'Hold'){$tabb = 'hold_tab';}?>

                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th class="sorting slnocol">Sl No.</th>
                                                <th class="sorting jrno">JR No.</th>
                                                <th class="sorting jdno">JD No.</th>
                                                <th class="sorting jr_date">JR Date</th>
                                                <th class="sorting req_by">JR By</th>
                                                <th class="sorting comp_prfl">Company Profile</th>
                                                <th class="sorting jrtitle">Job Title</th>
                                                <th class="sorting deptcol">Department</th>
                                                <th class="sorting lctn">Location</th>
                                                <th class="sorting shft_time">Shifting Time</th>
                                                <th class="sorting stg">Stage</th>
                                                <th class="sorting exprnce">Experience</th>
                                                <th class="sorting sts">Status</th>
                                                <th class="sorting dtcol">Raise Date & Time</th>
                                                <th class="sorting firstaprvdtcol">First Approval Date & Time</th>
                                                <th class="sorting finalaprvdtcol">Final Approval Date & Time</th>
                                                <th class="sorting oprtn">Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php

                                                if (isset($_GET['jd_type']) && $_GET['jd_type'] == 'approve') {
                                                    $res= "SELECT x.*, z.*,x.`job_title` AS jd_title,z.`created_on` AS jr_date,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno ,x.`id` AS jid ,x.`created_by` AS jd_req_by  FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id` AND x.`status_for_approve` = '1'";
                                                } elseif ($_GET['jd_type'] == 'Reject') {
                                                    $res = "SELECT x.*, z.*,x.`job_title` AS jd_title,z.`created_on` AS jr_date,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`id` AS jid ,x.`created_by` AS jd_req_by  FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id` AND `status_for_approve`='6'";
                                                }elseif($_GET['jd_type'] == 'Recheck'){
                                                    $res = "SELECT x.*, z.*,x.`job_title` AS jd_title,z.`created_on` AS jr_date,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`id` AS jid ,x.`created_by` AS jd_req_by  FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id` AND `status_for_approve`='3'";
                                                }elseif($_GET['jd_type'] == 'Hold'){
                                                      $res = "SELECT x.*, z.*,x.`job_title` AS jd_title,z.`created_on` AS jr_date,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`id` AS jid ,x.`created_by` AS jd_req_by  FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id` AND `status_for_approve`='4'";
                                                }else{
                                                    $res = "SELECT x.*, z.*,x.`job_title` AS jd_title,z.`created_on` AS jr_date,x.`created_on` AS jd_date,x.`experience` AS jd_experience,x.`jrno` AS jd_jrno,x.`unique_id` AS uniqno,x.`id` AS jid ,z.`id` AS manp_id ,x.`created_by` AS jd_req_by  FROM `hr_job_description` x, `hr_manpower_requisition` z WHERE x.`mnpwr_req_id` = z.`id`";
                                                }

                                            ?>
                                          </tbody>
                                       </table>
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
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../../new_footer.php'); ?>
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
              $(document).ready(function() {
            var loType = getParameterByName('jd_type') || 'all';
            var intValue = getTabValueBySoType(loType);

            getPagination(intValue);


            function getPagination(intValue) {
                $("#tabValue").val(intValue);

            }

            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            function getTabValueBySoType(loType) {
                switch (loType) {
                    case 'approve':
                        return 'aprv_tab';
                    case 'Reject':
                        return 'cncl_tab';
                    case 'Recheck':
                        return 'rchk_tab';
                    case 'Hold':
                        return 'hold_tab';
                    default:
                        return 'all_tab'; // Default to 'all'
                }
            }
        });

  </script>
   <script type="text/javascript">

       $('#dataexcelformat').click(function(){
            $("#listing_tableID").table2excel({
                exclude: ".oprtn",
                name: "Data",
                filename: "JD_all_data",
            });
        });

        $('#datapdfformat').click(function(){
            $('.oprtn').hide();

            var divToPrint = document.getElementById("listing_tableID");
            newWin = window.open("");
            newWin.document.write(divToPrint.outerHTML);
            newWin.print();
            newWin.close();
        });

   </script>

 <script>
      function load_data(current, start) {

        function convertDateFormat(inputDate) {
              var dateArray = inputDate.split('/');
              var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
              if (isNaN(formattedDate.getTime())) {
                return null;
              }
              var year = formattedDate.getFullYear();
              var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
              var day = String(formattedDate.getDate()).padStart(2, '0');
              var result = year + '-' + month + '-' + day;
              return result;
            }

        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

                var pgNo =  current;
                var frmdate = $("#frmdate").val();
                var newfrmDate = convertDateFormat(frmdate);

                var todate = $("#todate").val();
                var newtoDate = convertDateFormat(todate);

                var searchjob = $("#searchjob").val();
                var searchdept = $("#searchdept").val();
                var searchlctn = $("#searchlctn").val();
                var searchexperience = $("#searchexperience").val();

                var limit = $('#maxRows').val();
                query = "<?php echo $res; ?>";
                var tab_ID = "<?php echo $tabb; ?>";

               if(newfrmDate !== null && newtoDate !== null){
                  query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
               } else if(newfrmDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newfrmDate+'%'+"'";
               }else if(newtoDate !== null){
                  query += " AND x.`created_on` LIKE '"+'%'+newtoDate+'%'+"'";
               }
               if(searchjob!=''){
                  query += " AND x.`job_title` LIKE '"+'%'+searchjob+'%'+"'";
               }
               if(searchdept!=''){
                query += " AND x.`department`='"+searchdept+"'";
               }
               if(searchlctn!=''){
                  query += " AND x.`job_loc`='"+searchlctn+"'";
               }
               if(searchexperience!=''){
                  query += " AND x.`experience` LIKE '"+'%'+searchexperience+'%'+"'";
               }

                var ascsortfield, descsortfield, sortby, field = '';
                ascsortfield = $(".asc").attr('id');
                descsortfield = $(".desc").attr('id');
                if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
                } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
                } else {
                  sortby = " ORDER BY x.`created_on` DESC ";
                }
                if(field=='slnocol'){
                  query += " ORDER BY x.`id`";
                }
                if(field=='jrno'){
                  query += " ORDER BY x.`jrno`";
                }
                if(field=='jdno'){
                  query += " ORDER BY x.`jdno`";
                }
                if(field=='jrtitle'){
                  query += " ORDER BY x.`job_title`";
                }
                if(field=='deptcol'){
                  query += " ORDER BY x.`dept_id`";
                }
                if(field=='categry'){
                  query += " ORDER BY x.`indept_prom`";
                }
                if(field=='exp_ctc'){
                  query += " ORDER BY x.`expected_ctc`";
                }
                if(field=='exprnce'){
                  query += " ORDER BY x.`experience`";
                }
                if(field=='rqstbycol'){
                  query += " ORDER BY x.`req_meb_id`";
                }
                if(field=='datecol'){
                  query += " ORDER BY x.`created_on`";
                }
                if(field=='firstaprvdtcol'){
                  query += " ORDER BY x.`created_on`";
                }
                if(field=='finalaprvdtcol'){
                  query += " ORDER BY x.`created_on`";
                }
                if(field=='stscol'){
                  query += " ORDER BY x.`apprv_status`";
                }if(field=='stage'){
                  query += " ORDER BY x.`aprove_stage`";
                }
                if(field=='oprtn'){
                  query += " ORDER BY x.`id`";
                }
                query += sortby;

                $.ajax({
                    url:"get_JD_table_data.php",
                    method:"POST",
                    data:{query:query,page:pgNo,limit:limit,pageName:'all_details',tab_ID:tab_ID,start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success:function(data)
                    {
                        // console.log(data);
                        var obj = jQuery.parseJSON(data);
                        $('#all_data').html(obj['tbl']);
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
            $('#listing_tableID th').addClass('sorting');
        });
        $('#listing_tableID th').on("click", function(){
            if ($(this).hasClass("desc")){
               $('#listing_tableID th').removeClass('desc');
               $('#listing_tableID th').removeClass('asc');
                $(this).addClass('asc');

            } else{
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('desc');


            }
            load_data();
        });
   </script>


  <script>
    // All Table search script
    function FilterkeyWord_all_table() {
     // Count td if you want to search on all table instead of specific column
     var count = $('table').children('tbody').children('tr:first-child').children('td').length;
     // Declare variables
     var input, filter, table, tr, td, i;
     input = document.getElementById("search_input_all");
     var input_value = document.getElementById("search_input_all").value;
     filter = input.value.toLowerCase();
     if (input_value != '') {
        var table = document.getElementById("listing_tableID");
        var tr = table.getElementsByTagName("tr");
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

// Sorting data
      $('.sorting').click(function () {
         var table = $(this).parents('table').eq(0)
         console.log(table);
         var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
         this.asc = !this.asc
         if (!this.asc) {
            rows = rows.reverse()
         }
         for (var i = 0; i < rows.length; i++) {
            table.append(rows[i])
         }
      })
      function comparer(index) {
         return function (a, b) {
            var valA = getCellValue(a, index), valB = getCellValue(b, index)
            return $.isNumeric(valA) && $.isNumeric(valB) ?
               valA - valB : valA.localeCompare(valB)
         }
      }
      function getCellValue(row, index) {
         return $(row).children('td').eq(index).html()
      }

  </script>

<script type="text/javascript">
   function excelWithAllForManp(){
      window.location.href="jd_excel_report.php?action=all_jd";
   }
</script>



