<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    $created_on = date('Y-m-d');
?>
<!--<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>-->
    <title>Call Tracking Follow Up List : Suryam Group</title>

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
                                $flwp_type = isset($_GET['flwp_type']) ? $_GET['flwp_type'] : 'all_jd'; // Default to 'all' if not set
                                $result = mysqli_query($con,"SELECT z.*,m.`fullname` FROM `hr_call_tracking` z INNER JOIN `hr_job_description` y ON z.jd_no = y.jdno JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE z.`inserted_by`= '" .$_SESSION['ERP_SESS_ID']. "' AND y.`status_for_approve` != '6' GROUP BY z.`id`");
                                $total_results = mysqli_num_rows($result);
                            ?>

                            <li class="<?php echo ($flwp_type == 'all_jd') ? 'active' : ''; ?>">
                                <a href="call_tracking_followup.php" onclick="getPagination('all_jd_tab')" aria-expanded="true">All Live JD <span class="badge"> (<?php echo $total_results; ?>)</span></a>
                            </li>
                            <?php
                                $result = mysqli_query($con,"SELECT x.*,z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`new_followup_dt` > '$created_on' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6' GROUP BY z.`id`");
                                $total_results = mysqli_num_rows($result);
                            ?>

                            <li class="<?php echo ($flwp_type == 'over_due') ? 'active' : ''; ?>">
                                <a href="call_tracking_followup.php?flwp_type=over_due" onclick="getPagination('over_due_tab')" aria-expanded="true">Over Due <span class="badge"> (<?php echo $total_results; ?>)</span></a>
                            </li>

                            <?php
                                $result2 = mysqli_query($con,"SELECT x.*,z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`new_followup_dt` = '$created_on' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6' GROUP BY z.`id`");
                                $total_results2 = mysqli_num_rows($result2);
                            ?>
                            <li class="<?php echo ($flwp_type == 'tdy_flwp') ? 'active' : ''; ?>">
                                <a href="call_tracking_followup.php?flwp_type=tdy_flwp" onclick="getPagination('tdy_flwp_tab')" aria-expanded="true">Today's Followup <span class="badge"> (<?php echo $total_results2; ?>)</span></a>
                            </li>

                            <?php
                                $result3 = mysqli_query($con,"SELECT x.*, z.*, x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`followup_status` = 'Hold' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6' GROUP BY z.`id`");
                                $total_results3 = mysqli_num_rows($result3);
                            ?>
                            <li class="<?php echo ($flwp_type == 'Hold') ? 'active' : ''; ?>">
                                <a href="call_tracking_followup.php?flwp_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="true">Hold <span class="badge"> (<?php echo $total_results3; ?>)</span></a>
                            </li>
                            <?php
                                $result5 = mysqli_query($con,"SELECT x.*, z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE (x.`followup_status` = 'Reject' OR x.`followup_status` = 'Shortlisted') AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' GROUP BY z.`id`");
                                $total_results5 = mysqli_num_rows($result5);
                            ?>
                            <li class="<?php echo ($flwp_type == 'Reject') ? 'active' : ''; ?>">
                                <a href="call_tracking_followup.php?flwp_type=Reject" onclick="getPagination('rjct_tab')" aria-expanded="false">Completed/Closed <span class="badge">(<?php echo $total_results5 ?>)</span></a>
                            </li>

                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Call Tracking Follow up List</h5>
                        <marquee><p class="mb-0 text-danger">Call Tracking Follow up List || Call Tracking Follow up List</p></marquee>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                           <input type="hidden" name="flwp_type" id="flwp_type" value="<?php echo $_GET['flwp_type']?>">
                           <input type="hidden" id="tabValue" value="" >

                           <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllCallTrack()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                            <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                            <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllCallTrack()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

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
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <select name="srcname" id="srcname" class="form-control select2">
                                                      <option value="">-- Select Name --</option>
                                                      <?php
                                                         $getNames = mysqli_query($con, "SELECT `name` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY name ORDER BY name");
                                                         $numrows = mysqli_num_rows($getNames);
                                                         if($numrows > 0){
                                                            while($fetchDetails = mysqli_fetch_object($getNames)){
                                                               $name = $fetchDetails->name;
                                                      ?>
                                                         <option value="<?=$name;?>"> <?=$name;?> </option>
                                                      <?php } } ?>
                                                   </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <select name="srcjobtitle" id="jobtitle" class="form-control select2">
                                                     <option value="">-- Select Job Title --</option>
                                                     <?php
                                                        $getjob_titles = mysqli_query($con, "SELECT `job_title` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY job_title ORDER BY job_title");
                                                        $numrows = mysqli_num_rows($getjob_titles);
                                                        if($numrows > 0){
                                                           while($fetchJobtitleDetails = mysqli_fetch_object($getjob_titles)){
                                                              $job_title = $fetchJobtitleDetails->job_title;
                                                     ?>
                                                        <option value="<?=$job_title;?>"> <?=$job_title;?> </option>
                                                     <?php } } ?>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <select name="srcexperience" id="searchexperience" class="form-control select2">
                                                     <option value="">-- Select Experience --</option>
                                                     <?php
                                                        $getexperience = mysqli_query($con, "SELECT `experience` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY experience ORDER BY experience");
                                                        $numrows = mysqli_num_rows($getexperience);
                                                        if($numrows > 0){
                                                            while($fetchexperienceDetails = mysqli_fetch_object($getexperience)){
                                                                $experience = $fetchexperienceDetails->experience;
                                                            ?>
                                                     <option value="<?=$experience;?>"> <?=$experience;?> </option>
                                                     <?php } } ?>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <!-- <label for="pname">Assigned To</label> -->
                                                  <select name="srclocation" id="srclocation" class="form-control select2">
                                                     <option value="">-- Select Location --</option>
                                                     <?php
                                                        $getlctnNames = mysqli_query($con, "SELECT `location` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY location ORDER BY location");
                                                        $numrows = mysqli_num_rows($getlctnNames);
                                                        if($numrows > 0){
                                                            while($fetchlctnDetails = mysqli_fetch_object($getlctnNames)){
                                                                $lctnname = $fetchlctnDetails->location;
                                                            ?>
                                                     <option value="<?=$lctnname;?>"> <?=$lctnname;?> </option>
                                                     <?php } } ?>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <div class="input-group">
                                                     <input type="text" name="frmdate" class="form-control timepkr" id="frmdate" value="" placeholder="Form Date">
                                                     <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                  </div>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <div class="input-group">
                                                     <input type="text" name="todate" class="form-control timepkr" id="todate" value="" placeholder="To Date">
                                                     <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                  </div>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <select name="srcemail" id="srcemail" class="form-control select2">
                                                     <option value="">-- Select Email --</option>
                                                     <?php
                                                        $getEmails = mysqli_query($con, "SELECT `email` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY email ORDER BY email");
                                                        $numrows = mysqli_num_rows($getEmails);
                                                        if($numrows > 0){
                                                            while($fetchemailDetails = mysqli_fetch_object($getEmails)){
                                                                $email = $fetchemailDetails->email;
                                                            ?>
                                                     <option value="<?=$email;?>"> <?=$email;?> </option>
                                                     <?php } } ?>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group mb-1">
                                                  <select name="srcjdno" id="srcjdno" class="form-control select2">
                                                     <option value="">-- Select JD No --</option>
                                                     <?php
                                                        $getjd_nos = mysqli_query($con, "SELECT `jd_no` FROM `hr_call_tracking` WHERE `status`='1' GROUP BY jd_no ORDER BY jd_no");
                                                        $numrows = mysqli_num_rows($getjd_nos);
                                                        if($numrows > 0){
                                                            while($fetchjd_noDetails = mysqli_fetch_object($getjd_nos)){
                                                                $jd_no = $fetchjd_noDetails->jd_no;
                                                            ?>
                                                     <option value="<?=$jd_no;?>"> <?=$jd_no;?> </option>
                                                     <?php } } ?>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
                                               <div class="num_rows mb-1">
                                                  <!--Show Numbers Of Rows -->
                                                  <select class="form-control" name="state" id="maxRows" onChange="load_data('',0)">
                                                     <option value="10">10</option>
                                                     <option value="25">25</option>
                                                     <option value="50">50</option>
                                                     <option value="100">100</option>
                                                     <option value="200">200</option>
                                                  </select>
                                               </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
                                               <div class="input-group mb-1 custom-search-form">
                                                  <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                                  <span class="input-group-btn">
                                                     <button class="btn btn-primary" type="button"><i class="fa fa-search"></i></button>
                                                  </span>
                                               </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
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
                                       <?php if(!isset($_GET['flwp_type'])){$tabb = 'all_tab';}?>
                                       <?php if(isset($_GET['flwp_type']) && $_GET['flwp_type'] == 'over_due'){$tabb = 'over_due_tab';} ?>
                                       <?php if(isset($_GET['flwp_type']) && $_GET['flwp_type'] == 'tdy_flwp'){$tabb = 'tdy_flwp_tab';}?>
                                       <?php if(isset($_GET['flwp_type']) && $_GET['flwp_type'] == 'Hold'){$tabb = 'Hold_tab';}?>
                                       <?php if(isset($_GET['flwp_type']) && $_GET['flwp_type'] == 'Reject'){$tabb = 'Reject_tab';}?>
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="slnocol" class="sorting">Sl No.</th>
                                                <th id="datecol" class="text-center sorting">Created Date</th>
                                                <th id="empname" class="text-center sorting">Name</th>
                                                <th id="oldornew" class="text-center sorting">New/Exist</th>
                                                <th id="jdsts" class="text-center sorting">JD No.</th>
                                                <th id="jrtitle" class="text-center sorting">Job Title</th>
                                                <th id="exprnce" class="text-center sorting">Experience</th>
                                                <th id="lctn" class="text-center sorting">Location</th>
                                                <th id="contact" class="text-center sorting">Contact</th>
                                                <th id="email" class="text-center sorting">Email</th>
                                                <th id="rqstbycol" class="text-center sorting">Entered By</th>
                                                <th id="flwpsts" class="text-center sorting">Follow Up Status</th>
                                                <th id="oprtn" class="text-center sorting  oprtns">OPERATIONS</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                             <?php
                                                if (isset($_GET['flwp_type']) && $_GET['flwp_type'] == 'over_due') {
                                                   $res = "SELECT x.*,z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`new_followup_dt` > '$created_on' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6'";

                                                } elseif ($_GET['flwp_type'] == 'tdy_flwp') {

                                                   $res = "SELECT x.*,z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`new_followup_dt` = '$created_on' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6'";

                                                } elseif ($_GET['flwp_type'] == 'Hold'){
                                                   $res = "SELECT x.*, z.*, x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE x.`followup_status` = 'Hold' AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."' AND y.`status_for_approve` != '6'";

                                                } elseif ($_GET['flwp_type'] == 'Reject') {
                                                   $res = "SELECT x.*, z.*,x.id AS fid,m.`fullname` FROM `hr_call_tracking_followup` x JOIN `hr_call_tracking` z ON x.`follow_up_id` = z.`id` JOIN `hr_job_description` y ON y.`jdno` = z.`jd_no` JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE (x.`followup_status` = 'Reject' OR x.`followup_status` = 'Shortlisted') AND z.`inserted_by` = '".$_SESSION['ERP_SESS_ID']."'";

                                                } else {
                                                   $res = "SELECT z.*,m.`fullname` FROM `hr_call_tracking` z INNER JOIN `hr_job_description` y ON z.jd_no = y.jdno JOIN `mstr_emp` m ON z.`inserted_by` = m.`id` WHERE z.`inserted_by`= '" .$_SESSION['ERP_SESS_ID']. "' AND y.`status_for_approve` != '6'";

                                                }
                                             ?>
                                          </tbody>
                                       </table>
                                       <div class="rows_count"></div>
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
    function openfollowupst(followup_id){
        // showdetail_
        console.log('followup_id : '+followup_id);
        const showdetail = document.getElementById("showdetailst_"+followup_id);
        const close_button = document.getElementById("cmessagest_"+followup_id);
        console.log(showdetail.style.display);
        $("#showdetailst_"+followup_id).removeClass("hide");
        
        close_button.addEventListener('click', () => {
          // showdetail.classList.add("hide");
          
        });
    }
    

/*
    function openfollowup(followup_id){
        console.log('followup_id : '+followup_id);
        var showdetail = document.getElementById("showdetail_"+followup_id);
        showdetail.style.display = 'block';
    }*/
    function closefollowupst(followup_id){
        console.log('followup_id : '+followup_id);
        var showdetail = document.getElementById("showdetailst_"+followup_id);
        //showdetail.style.display = 'none';
         $("#showdetailst_"+followup_id).addClass("hide");
    }



      function storefollowup(followup_id){
          var call_tracking_id = document.getElementById("call_tracking_id_"+followup_id);
          var follow_msg = document.getElementById("follow_msg_"+followup_id);
          var new_follow_date = document.getElementById("new_follow_date_"+followup_id);
          var status = document.getElementById("status_"+followup_id);

          if (follow_msg.value.trim() === '') {
              follow_msg.style.borderColor = 'red';
              alert("please enter your follow up message !!!")
              follow_msg.focus();
              return false;
          } else {
              follow_msg.style.borderColor = '';
          }
          if (new_follow_date.value.trim() === '') {
              new_follow_date.style.borderColor = 'red';
              alert("please enter your follow up date !!!")
              new_follow_date.focus();
              return false;
          } else {
              new_follow_date.style.borderColor = '';
          }
          if (status.value.trim() === '') {
              status.style.borderColor = 'red';
              alert("please enter your follow up status !!!")
              status.focus();
              return false;
          } else {
              status.style.borderColor = '';
          }
          $.ajax({
              url: "store_followup.php",
              data: {
                  store_followup: 'store_followup',
                  call_tracking_id: call_tracking_id.value,
                  follow_msg: follow_msg.value,
                  new_follow_date: new_follow_date.value,
                  status: status.value
              },
              type: 'POST',
              success: function(response) {
                  window.location.reload();
              }
          });
      }
   </script>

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
            var loType = getParameterByName('flwp_type') || 'over_due';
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
                    case 'over_due':
                        return 'over_due_tab';
                    case 'tdy_flwp':
                        return 'tdy_flwp_tab';
                    case 'Hold':
                        return 'hold_tab';
                    case 'Reject':
                        return 'rjct_tab';
                    default:
                        return 'all_jd_tab';
                }
            }
        });

    </script>
    <script type="text/javascript">

        // $('#datapdfformat').click(function(){
        //     $('.oprtns').hide();
        //     var divToPrint = document.getElementById("listing_tableID");
        //     var content = '<html><head><title>Call Tracking Record Lists : Suryam Group</title></head><body><h1 style="text-align:center;">Call Tracking Follow Up Record Lists</h1>' + divToPrint.outerHTML + '</body></html>';
        //     var newWin = window.open();
        //     newWin.document.write(content);
        //     newWin.document.close();
        //     newWin.print();
        //     newWin.close();
        //     $('.oprtns').show();
        // });
    </script>

 <script>
        function convertDateFormat(inputDate) {
             var dateArray = inputDate.split('/');
             var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
             if (isNaN(formattedDate.getTime())) {
                 return null;
             }
             var year = formattedDate.getFullYear();
             var month = String(formattedDate.getMonth() + 1).padStart(2, '0');
             var day = String(formattedDate.getDate()).padStart(2, '0');
             var result = year + '-' + month + '-' + day;
             return result;
        }


        function load_data(current, start) {

            $('#listing_tableID td, #listing_tableID th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

                var pgNo =  current;
                var frmdate = $("#frmdate").val();
                var newfrmDate = convertDateFormat(frmdate);

                var todate = $("#todate").val();
                var newtoDate = convertDateFormat(todate);

                var srcname = $("#srcname").val();
                var jobtitle = $("#jobtitle").val();
                var searchexperience = $("#searchexperience").val();
                var srclocation = $("#srclocation").val();
                var srcemail = $("#srcemail").val();
                var srcjdno = $("#srcjdno").val();
                var search_input_all = $("#search_input_all").val();
                var tab_ID = "<?php echo $tabb; ?>";

                var limit = $('#maxRows').val();
                query = "<?php echo $res; ?>";

               if(newfrmDate !== null && newtoDate !== null){
                  query += " AND z.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
               } else if(newfrmDate !== null){
                  query += " AND z.`created_on` LIKE '"+'%'+newfrmDate+'%'+"'";
               }else if(newtoDate !== null){
                  query += " AND z.`created_on` LIKE '"+'%'+newtoDate+'%'+"'";
               }
               if(srcname!=''){
                  query += " AND z.`name` LIKE '"+'%'+srcname+'%'+"'";
               }
               if(jobtitle!=''){
                  query += " AND z.`job_title` LIKE '"+'%'+jobtitle+'%'+"'";
               }
               if(searchexperience!=''){
                  query += " AND z.`experience` LIKE '"+'%'+searchexperience+'%'+"'";
               }
               if(srclocation!=''){
                  query += " AND z.`location`='"+srclocation+"'";
               }
               if(srcemail!=''){
                  query += " AND z.`email` LIKE '"+'%'+srcemail+'%'+"'";
               }
               if(srcjdno!=''){
                  query += " AND z.`jd_no` LIKE '"+'%'+srcjdno+'%'+"'";
               }
               if(search_input_all!=''){
                  query += " AND (`name` LIKE '%" + search_input_all + "%' OR y.`job_title` LIKE '%" + search_input_all + "%' OR z.`experience` LIKE '%" + search_input_all + "%' OR `email` LIKE '%" + search_input_all + "%' OR `jd_no` LIKE '%" + search_input_all + "%' OR z.`contact` LIKE '%" + search_input_all + "%' OR `location` LIKE '%" + search_input_all + "%' OR DATE_FORMAT(z.`created_on`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR m.`fullname` LIKE '%" + search_input_all + "%')";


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
                  sortby = " ORDER BY z.`created_on` DESC ";
               }
               if(field=='slnocol'){
                  query += " ORDER BY z.`id`";
                }
                if(field=='empname'){
                  query += " ORDER BY z.`name`";
                }
                if(field=='oldornew'){
                  query += " ORDER BY `id`";
                }
                if(field=='datecol'){
                  query += " ORDER BY z.`created_on`";
                }
                if(field=='jdsts'){
                  query += " ORDER BY z.`jd_no`";
                }
                if(field=='jrtitle'){
                  query += " ORDER BY z.`job_title`";
                }
                if(field=='exprnce'){
                  query += " ORDER BY z.`experience`";
                }
                if(field=='lctn'){
                  query += " ORDER BY z.`location`";
                }
                if(field=='contact'){
                  query += " ORDER BY z.`contact`";
                }
                if(field=='email'){
                  query += " ORDER BY z.`email`";
                }
                if(field=='rqstbycol'){
                  query += " ORDER BY z.`inserted_by`";
                }
                if(field=='flwpsts'){
                  query += " ORDER BY z.`id`";
                }
                if(field=='oprtn'){
                  query += " ORDER BY z.`id`";
                }
                $grp_by = " GROUP BY z.`id`";
                query += $grp_by;
                query += sortby;

                $.ajax({
                    type: 'POST',
                    url: 'get_call_tracking_data.php',
                    data: {action: "followup_tab",query:query,page:pgNo,tab_ID:tab_ID,limit:limit,start:start},
                    beforeSend: function() {
                        $('tbody#all_data').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success:function(data)
                    {
                        var obj = jQuery.parseJSON(data);
                        $('tbody#all_data').html(obj['tbl']);
                        $('.rows_count').html(obj['pgHtml']);
                    }
                });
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
    function excelWithAllCallTrack(){
      var query = "<?php echo $res; ?>";
      window.location.href="call_tracking_excel_report.php?action=call_track_followup_list&main_query="+query;
    }
    function customExcel(){
      var frmdate = $("#frmdate").val();
      var newfrmDate = convertDateFormat(frmdate);
      var todate = $("#todate").val();
      var newtoDate = convertDateFormat(todate);
      var srcname = $("#srcname").val();
      var jobtitle = $("#jobtitle").val();
      var searchexperience = $("#searchexperience").val();
      var srclocation = $("#srclocation").val();
      var srcemail = $("#srcemail").val();
      var srcjdno = $("#srcjdno").val();
      var search_input_all = $("#search_input_all").val();
      var query = "<?php echo $res; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/hr/call_tracking/call_tracking_excel_report.php?action=call_track_followup_list&query="+query+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&srcname="+srcname+"&jobtitle="+jobtitle+"&searchexperience="+searchexperience+"&srclocation="+srclocation+"&srcemail="+srcemail+"&srcjdno="+srcjdno+"&search_input_all="+search_input_all);
   }
   function pdfWithAllCallTrack(){
      var frmdate = $("#frmdate").val();
      var newfrmDate = convertDateFormat(frmdate);
      var todate = $("#todate").val();
      var newtoDate = convertDateFormat(todate);
      var srcname = $("#srcname").val();
      var jobtitle = $("#jobtitle").val();
      var searchexperience = $("#searchexperience").val();
      var srclocation = $("#srclocation").val();
      var srcemail = $("#srcemail").val();
      var srcjdno = $("#srcjdno").val();
      var search_input_all = $("#search_input_all").val();
      var query = "<?php echo $res; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/hr/call_tracking/call_tracking_pdf_report.php?action=call_track_followup_list&query="+query+"&fromDate="+newfrmDate+"&toDate="+newtoDate+"&srcname="+srcname+"&jobtitle="+jobtitle+"&searchexperience="+searchexperience+"&srclocation="+srclocation+"&srcemail="+srcemail+"&srcjdno="+srcjdno+"&search_input_all="+search_input_all);
   }
</script>



