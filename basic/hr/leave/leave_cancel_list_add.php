<?php 
      require_once('../../auth.php');
      require_once('../../config.php');
      include_once('../../approvalmatrixfunction.php');
      require_once('../../new_header.php');
 ?>
 <?php 
  //FOR COUNTING.....
     $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'user_all';

     $all= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`created_by` = '$sessionid'");
     $approve= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='1'AND x.`created_by` = '$sessionid'");
     $pending= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status` IN ( '0','2') AND x.`created_by` = '$sessionid'");
     $hold= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='4'AND x.`created_by` = '$sessionid'");
     $recheck= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='3'AND x.`created_by` = '$sessionid'");
     $reject= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='6'AND x.`created_by` = '$sessionid'");
     $cancel= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='7'AND x.`created_by` = '$sessionid'");

     $tot_all = mysqli_num_rows($all);
     $tot_approve = mysqli_num_rows($approve);
     $tot_pending = mysqli_num_rows($pending);
     $tot_hold = mysqli_num_rows($hold);
     $tot_recheck = mysqli_num_rows($recheck);
     $tot_reject = mysqli_num_rows($reject);
     $tot_cancel = mysqli_num_rows($cancel);
  ?>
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
     @media (min-width: 320px) and (max-width: 480px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
       .top-sec {
            margin-top: 30%;
        }
      }
      .side {
        display: flex; 
        justify-content: flex-end;
      }
      th#act {
          width: 7%;
      }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success my-1 p-1 text-center">My Cancle Request Leaves</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                        <ul class="nav nav-tabs" id="tab">
                          <li class="<?php echo ($lo_type == 'user_all') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_all" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                          </li>
                           <li class="<?php echo ($lo_type == 'user_approve') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_approve" aria-expanded="true">Approved<span class="badge"><?php echo $tot_approve; ?></span></a>
                          </li>
                          <li class="<?php echo ($lo_type == 'user_pending') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_pending" aria-expanded="true">Pending <span class="badge"><?php echo $tot_pending; ?></span></a>
                          </li>
                          <li class="<?php echo ($lo_type == 'user_hold') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_hold" aria-expanded="false">Hold <span class="badge"><?php echo $tot_hold; ?></span></a>
                          </li>
                          <li class="<?php echo ($lo_type == 'user_recheck') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_recheck" aria-expanded="true">Recheck <span class="badge"><?php echo $tot_recheck; ?></span></a>
                          </li>
                           <li class="<?php echo ($lo_type == 'user_reject') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_reject" aria-expanded="true">Reject<span class="badge"><?php echo $tot_reject; ?></span></a>
                          </li>
                          <li class="<?php echo ($lo_type == 'user_cancel') ? 'active' : ''; ?>">
                              <a href="leave_cancel_list_add.php?lo_type=user_cancel" aria-expanded="true">Self Cancel<span class="badge"><?php echo $tot_cancel; ?></span></a>
                          </li>
                        </ul>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                         <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                         <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                         <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_all_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                         <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                         <a href="leave_cancel.php" class="btn btn-primary btn-xs fw-bolder">Cancel Request</a> 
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
                                                <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---NAME---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `mstr_emp` x WHERE x.`status`='1' ORDER BY x.`fullname` ASC";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "'>" . $row1->fullname . "</option>";
                                                }
                                                ?>
                                            </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="p_name" id="L_name" required class="form-control select2" onchange="load_data()">
                                                <option value=''>---LOCATION---</option>
                                                <?php
                                                $sql1 = "SELECT * FROM `hr_location` WHERE `app_status`='1' ORDER BY `lname`";
                                                $res1 = mysqli_query($con, $sql1);

                                                while ($row1 = mysqli_fetch_object($res1)) {
                                                    echo "<option value='" . $row1->id . "'>" . $row1->lname . "</option>";
                                                }
                                                ?>
                                            </select>      
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="yearpicker" class="form-control select2" id="LT_name" onchange="load_data()">
                                                  <option value=''>---REQUEST NO---</option>
                                                    <?php
                                                    $sql1 = "SELECT lv_app_req FROM hr_leave_cancel ORDER BY id DESC";
                                                    $res1 = mysqli_query($con, $sql1);

                                                    while ($row1 = mysqli_fetch_object($res1)) {
                                                        echo "<option value='" . $row1->lv_app_req . "'>" . $row1->lv_app_req . "</option>";
                                                    }
                                                    ?>
                                              </select> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="status" class="form-control select2"  id="status" onchange="load_data()">
                                              <option value=''>---STATUS---</option>
                                              <option value="'0','2'">Pending</option>
                                              <option value='1'>Approved</option>
                                              <option value='3'>Recheck</option>
                                              <option value='4'>Hold</option>
                                              <option value='6'>Reject</option>
                                              <option value='7'>Self Cancel</option>
                                            </select>
                                          </div>
                                       </div>
                                        <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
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
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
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
                                 </form>
                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                             <tr>
                                                <th id="id" class="text-center sorting">SL.NO</th>
                                                <th id="p_by" class="text-center sorting">NAME</th>
                                                <th id="L_n" class="text-center sorting">LOCATION</th>
                                                <th id="r_no" class="text-center sorting">REQUEST NO</th>
                                                <th id="s_d" class="text-center sorting">START DATE</th>
                                                <th id="e_d" class="text-center sorting">END DATE</th>
                                                <th id="sta" class="text-center sorting">STATUS</th>
                                                <th id="C_on" class="text-center sorting">CREATED ON</th>
                                                <th id="stg" class="text-center sorting">STAGE</th>
                                                <th id="act" class="text-center sorting">ACTION</th>
                                             </tr>
                                          </thead>
                                          <tbody id="all_data">
                                            <?php 

                                             if (isset($_GET['lo_type']) && $_GET['lo_type'] == 'user_approve') {

                                                   $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status`='1'AND x.`created_by` = '$sessionid'";
                                                 } elseif ($_GET['lo_type'] == 'user_pending') {
                                                     $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status` IN ( '0','2') AND x.`created_by` = '$sessionid'";
                                                 }elseif ($_GET['lo_type'] == 'user_hold') {
                                                    $res = "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status`='4'AND x.`created_by` = '$sessionid'";
                                                 }elseif ($_GET['lo_type'] == 'user_recheck') {
                                                    $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status`='3'AND x.`created_by` = '$sessionid'";
                                                 }elseif ($_GET['lo_type'] == 'user_reject') {
                                                    $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status`='6'AND x.`created_by` = '$sessionid'";
                                                 }elseif ($_GET['lo_type'] == 'user_cancel') {
                                                    $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status`='7'AND x.`created_by` = '$sessionid'";
                                                 }else{
                                                     $res= "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`created_by` = '$sessionid'";   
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
              $(document).on('click',function(e){
                  // $(".table_column_filter").removeClass("open");
              });     
  </script>
   <script type="text/javascript">

       function downloadexcel_selected() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_cancel_excel.php?lo_type=" + lo_type+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type  + "&status=" + status+ "&query=" + query+"&search_input_all=" + search_input_all);
      }


      function downloadexcel_all_selected() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_cancel_excel_all.php?lo_type=" + lo_type+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type  + "&status=" + status+ "&query=" + query+"&search_input_all=" + search_input_all);
      }

      function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();
        var lo_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();
        window.location.replace("<?php echo SITE_URL; ?>/basic/hr/leave/leave_cancel_pdf.php?lo_type=" + lo_type+ "&fromDate=" + fromDate + "&toDate=" + toDate + "&lname=" + lname + "&Processed_by=" + Processed_by + "&loc_type=" + loc_type  + "&status=" + status+ "&query=" + query+"&search_input_all=" + search_input_all);
      }
     
     $('.date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'DD/MM/YYYY',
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


      function convertDateFormat(inputDate) {
          var dateArray = inputDate.split('/');
          var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
          if (isNaN(formattedDate.getTime())) {
             return '';
          }
          var year = formattedDate.getFullYear();
          var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
          var day = String(formattedDate.getDate()).padStart(2, '0');
          var result = year + '-' + month + '-' + day;
          return result;
        }
   </script>
 <script>
       function load_data(current, start) {
        // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var lname = $('#L_name').val();
        var Processed_by = $('#p_name').val();
        var loc_type = $('#LT_name').val();
        var status = $('#status').val();
        var pg_type = $('#lo_type').val();
        var search_input_all = $('#search_input_all').val().trim();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (Processed_by != '') {
            query += " AND x.created_by ='" + Processed_by + "' ";
        }
        if (lname != '') {
            query += " AND a.location ='" + lname + "' ";
        }
        if (loc_type != '') {
            query += " AND x.lv_app_req ='" + loc_type + "' ";
        }
        if (status != '') {
             query += " AND x.`first_approve_status` IN ("+ status +") ";
        }
        if (search_input_all !== '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
                    is_date = true;
                    break;
                }
            }

            if (!is_date) {
                query += " AND (x.lv_app_req LIKE '%" + search_input_all + "%' || y.lname LIKE '%" + search_input_all + "%' || x.id LIKE '%" + search_input_all + "%'|| z.`fullname` LIKE '%" + search_input_all + "%')";
            }
        }

        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#lo_type").val();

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
                    sortby = " ORDER BY x.`id` DESC";
                }

                if (field == 'p_by') {
                    query += " ORDER BY x.`created_by`";
                }
                if (field == 'L_n') {
                    query += " ORDER BY y.`lname`";
                }
                if (field == 's_d') {
                    query += " ORDER BY a.`from_date`";
                }
                if (field == 'e_d') {
                    query += " ORDER BY a.`to_date`";
                }
                if (field == 'C_on') {
                    query += " ORDER BY x.`created_on`";
                }
                if (field == 'r_no') {
                    query += " ORDER BY x.`lv_app_req`";
                }
                if (field == 'id' || field == 'act' || field == 'sta' || field == 'stg') {
                    query += " ORDER BY x.`id`";
                }
              

        query += sortby;

                $.ajax({
                    url:"leave_cancel_pagination.php",
                    method:"POST",                   
                    data:{query:query,page:pgNo,limit:limit,pageName:'leave_cancel',tab_ID:tab_ID,start:start,pg_type:pg_type},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    {
                        //console.log(data);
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


   
   






