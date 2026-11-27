<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once '../../new_header.php';
    include('../../approvalmatrixfunction.php');
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<title>Other Deduction Pending Approvals</title>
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
      #listing_tableID thead {
          position: sticky;
          top: 50px;
          z-index: 999;
          background: #f9f9f9;
      }
      .table-responsive {
          min-height: .01%;
          overflow-x: visible;
      }
    /*  #all .table-responsive {
          overflow-x: unset;
      }*/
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
    <section class="home-content-top top-sec" id="pageContent">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
          <form name="form" method="post" class="forms-sample">
          <div class="panel tabbed-panel panel-info">

            <div class="panel-heading clearfix p-0">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Deduction Statement</h5>
                <marquee><p class="mb-0 text-danger">Deduction Statement || Deduction Statement</p></marquee>
              </div>

                <ul class="nav nav-tabs">
                    <?php
                      $i = 1;
                      $dd_id = $dd_type = '';

                      $sql = mysqli_query($con, "SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
                      while ($fetch = mysqli_fetch_object($sql))
                      {
                        $number = $_GET['mstr_id'];
                        $dd_id = $fetch->id;
                        $dd_type = $fetch->deduction_type;
                        if($number == $fetch->id){
                          $pv = 'active';
                        }else {
                          $pv='';
                        }


                       $sessionid = $_SESSION['ERP_SESS_ID'];
                       $menuurl='hr/deduction_new/mng_deduction_statement.php';
                       $menuid=getMenuById($con,$menuurl);

                       $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.`id` DESC";

                        $result = mysqli_query($con,$query);
                        $cntapprvrs = 0;

                        while($fetchp=mysqli_fetch_object($result)){
                          $stat = $fetchp->approval_status;
                          $placed_by = $fetchp->raise_prsn;
                          $deptid = getdeptid($con, $placed_by); //-department id
                          $histrytable = "prj_req_aprrove";
                          $history_fornid = "prjm_id";
                          $maintbl_id = $fetchp->uniqueid; // - main table id
                          $histry_apvlid = "approve_by"; //= history table id apprval id
                          $histry_act_status = 'status'; //= history table status column name
                          $prj_id=$subprj_id=$requestamt='';
                          //$approver =  checkbutton($con, $menuid, $fetchp->approval_stage, $approve, "", "", $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $placed_by);
                          $stage_no = $fetchp->approval_stage;
                           $approver=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$deptid,$requestamt,$placed_by);
                          $approvers_array = explode(",", $approver);
                          if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
                            $cntapprvrs ++;
                          }

                        }

                        $all_result = mysqli_query($con, "SELECT COUNT(*) as status FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='3' AND x.raise_prsn='$sessionid' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch->id' GROUP BY x.uniqueid");
                        $total_results1 = mysqli_num_rows($all_result);

                        $sessid =  $_SESSION['ERP_SESS_ID'];
                        $all_result2 = mysqli_query($con, "SELECT COUNT(*) as status FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch->id' AND x.approve_by='$sessionid' GROUP BY x.uniqueid");
                        $total_results2 = mysqli_num_rows($all_result2);

                        $total_results = $cntapprvrs+$total_results1+$total_results2;

                      // $result = mysqli_query($con,"SELECT COUNT(*) as status FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch->id' GROUP By x.uniqueid");
                      // $total_results = mysqli_num_rows($result);
                    ?>
                        <li class="<?php echo $pv; ?>" id="ac<?php echo $dd_id; ?>">
                          <a href="?mstr_id=<?php echo $dd_id; ?>" <?php if ($fetch->status == '0') { ?> style="background-color:#FA8072 !important;color:#FFF !important;" <?php } ?> aria-expanded="true"><b><?php echo $dd_type; ?></b> <span class="badge"><?php echo $total_results; ?></span></a>
                        </li>

                    <?php $i++; } ?>
                </ul>

              <div class="panel-body p-0">
                <div class="tab-content p-0">
                  <?php
                    $j = 1;
                    $sql1 = mysqli_query($con, "SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` ");
                    while ($fetch1 = mysqli_fetch_object($sql1)) {

                      if($_GET['mstr_id'] == $fetch1->id){
                  ?>
                    <div id="tab_default<?php echo $fetch1->id; ?>"><!--Starting of panel box.-->

                          <div class="panel-body" style="background: #fffdfd;">
                              <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 pull-left px-2">
                              <ul class="nav nav-tabs">
                                <?php
                                  $ddctn_type = isset($_GET['ddctn_type']) ? $_GET['ddctn_type'] : 'all'; // Default to 'all' if not set

                                 $sessionid = $_SESSION['ERP_SESS_ID'];
                                 $menuurl='hr/deduction_new/mng_deduction_statement.php';
                                 $menuid=getMenuById($con,$menuurl);

                                 $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.`id` DESC";

                                  $result = mysqli_query($con,$query);
                                  $cntapprvrs = 0;
                                  while($fetchp=mysqli_fetch_object($result)){
                                    $approve = $fetchp->approval_status;
                                    $placed_by = $fetchp->raise_prsn;
                                    $deptid = getdeptid($con, $placed_by); //-department id
                                    $histrytable = "prj_req_aprrove";
                                    $history_fornid = "prjm_id";
                                    $maintbl_id = $fetchp->uniqueid; // - main table id
                                    $histry_apvlid = "approve_by"; //= history table id apprval id
                                    $histry_act_status = 'status'; //= history table status column name
                                    //$approver =  checkbutton($con, $menuid, $fetchp->approval_stage, $approve, "", "", $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $placed_by);
                                    $stage_no = $fetchp->approval_stage;
                                    $prj_id=$subprj_id=$requestamt='';
                                    $approver=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$deptid,$requestamt,$placed_by);
                                    $approvers_array = explode(",", $approver);
                                    if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
                                      $cntapprvrs ++;
                                    }

                                  }
                                ?>
                                  <li class="<?php echo ($ddctn_type == 'all') ? 'active' : ''; ?>">
                                    <a href="manage_deduction.php?mstr_id=<?php echo $fetch1->id; ?>"  onclick="getPagination('pending_tab')" aria-expanded="true"><b>My Pending </b>
                                      <span class="badge"><?php echo $cntapprvrs; ?></span>
                                    </a>
                                  </li>
                                  <?php
                                    $SESSID =  $_SESSION['ERP_SESS_ID'];
                                    $all_result = mysqli_query($con, "SELECT COUNT(*) as status FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='3' AND x.raise_prsn='$SESSID' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' GROUP BY x.uniqueid");
                                    $total_results = mysqli_num_rows($all_result);
                                  ?>
                                  <li class="<?php echo ($ddctn_type == 'Recheck') ? 'active' : ''; ?>">
                                    <a href="manage_deduction.php?mstr_id=<?php echo $fetch1->id; ?>&ddctn_type=Recheck"  onclick="getPagination('rchk_tab')" aria-expanded="true"><b> Recheck <span class="badge"><?php echo $total_results; ?></span></b></a>
                                  </li>
                                  <?php
                                    $sessid =  $_SESSION['ERP_SESS_ID'];
                                    $all_result2 = mysqli_query($con, "SELECT COUNT(*) as status FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approve_by='$sessid' GROUP BY x.uniqueid");
                                    $total_results = mysqli_num_rows($all_result2);
                                  ?>
                                  <li class="<?php echo ($ddctn_type == 'Hold') ? 'active' : ''; ?>">
                                    <a href="manage_deduction.php?mstr_id=<?php echo $fetch1->id; ?>&ddctn_type=Hold" onclick="getPagination('hold_tab')" aria-expanded="true"><b> Hold <span class="badge"><?php echo $total_results; ?></span></b></a>
                                  </li>
                              </ul>
                              </div>
                              <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF with all field"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" id="dataexcelformat" data-table-id="<?php echo $fetch1->id; ?>" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllEmployeeDetailData()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                              </div>
                              <div class="panel-body p-0">
                                  <div class="tab-content"><!-- Tab content of 2nd pannel -->

                                      <div class="tab-pane fade in active" id="all<?php echo $j; ?>">

                                        <input type="hidden" name="ddctn_type" id="ddctn_type" value="<?php echo $_GET['ddctn_type']?>">
                                        <input type="hidden" id="tabValue" value="" >

                                        <div class="panel-heading">
                                          <div class="mb-2 row">
                                              <form class="" name="search" method="post" action="">
                                                <div class="form-row">
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                       <label for="org_id">Organisation</label>
                                                          <select name="org_id" id="org_id" class="form-control select2">
                                                          <option value="">--Select Organisation--</option>
                                                            <?php
                                                              $eq = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                              $efq = mysqli_query($con, $eq);
                                                              while ($egq = mysqli_fetch_object($efq)) {
                                                                  echo '<option value="' . $egq->id . '">' . $egq->organisation . '</option>';
                                                              }
                                                            ?>
                                                        </select>
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group mb-1">
                                                        <label for="year">Select Year</label>
                                                         <div class="input-group">
                                                             <input type="year" name="year" id="year" class="form-control datepicker1" placeholder="Select Yr" autocomplete="off">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                         </div>
                                                      </div>
                                                  </div>
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                      <label for="month">Select Month</label>
                                                        <select name="month" id="month" class="form-control select2">
                                                          <option value="">--Select Month--</option>
                                                          <option value="01">January</option>
                                                          <option value="02">February</option>
                                                          <option value="03">March</option>
                                                          <option value="04">April</option>
                                                          <option value="05">May</option>
                                                          <option value="06">June</option>
                                                          <option value="07">July</option>
                                                          <option value="08">August</option>
                                                          <option value="09">September</option>
                                                          <option value="10">October</option>
                                                          <option value="11">November</option>
                                                          <option value="12">December</option>
                                                        </select>
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                      <label for="dd_status">Status</label>
                                                      <select name="dd_status" id="dd_status" class="form-control select2" >
                                                          <option value="">--Select status--</option>
                                                          <option value="pending">Pending</option>
                                                          <option value="01">Approve</option>
                                                          <option value="03">Recheck</option>
                                                          <option value="04">Hold</option>
                                                          <option value="06">Reject</option>
                                                      </select>
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                      <label for="org_id">Location</label>
                                                      <select name="loc_id" id="loc_id" class="form-control select2" >
                                                        <option value="">--Select Location--</option>
                                                        <?php
                                                          $loc = "SELECT * FROM `hr_location` WHERE `status`='1' AND `id`!='0' order by `id` ASC";
                                                          $locq = mysqli_query($con, $loc);
                                                          while ($locq_rs = mysqli_fetch_object($locq)) {
                                                              echo '<option value="' . $locq_rs->id . '">' . $locq_rs->lname . '</option>';
                                                          }
                                                        ?>
                                                      </select>
                                                    </div>
                                                  </div>
                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group mb-1">
                                                        <label for="emp_id">Created By</label>
                                                         <select name="emp" id="emp_id" class="form-control select2">
                                                            <option value="">--Select Employee--</option>
                                                            <?php
                                                              $eq = "SELECT id,fullname FROM `mstr_emp` WHERE `status`='1'";
                                                              $efq = mysqli_query($con, $eq);
                                                              while ($egq = mysqli_fetch_object($efq)) {
                                                                  echo '<option value="' . $egq->id . '">' . $egq->fullname . '</option>';
                                                              }
                                                            ?>
                                                        </select>
                                                      </div>
                                                  </div>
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
                                                  <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="custom-search-form input-group">
                                                        <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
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
                                                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="pull-right">
                                                      <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-primary" onclick="load_data('',0)">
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

                                        <div class="table-responsive"><!-- All data table_responsive-->
                                          <?php if(!isset($_GET['ddctn_type'])){$tabb = 'pending_tab';}?>
                                          <?php if(isset($_GET['ddctn_type']) && $_GET['ddctn_type'] == 'Recheck'){$tabb = 'rchk_tab';} ?>
                                          <?php if(isset($_GET['ddctn_type']) && $_GET['ddctn_type'] == 'Hold'){$tabb = 'hold_tab';}?>
                                          <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">

                                            <thead class="bg-dark">
                                              <tr>
                                                <th class="sorting" id="slnocol">Sl. No.</th>
                                                <th class="sorting" id="year">Year</th>
                                                <th class="sorting" id="month">Month</th>
                                                <th class="sorting" id="org">ORG</th>
                                                <th class="sorting" id="location">Location</th>
                                                <th class="sorting" id="emp_no">No of Employee</th>
                                                <th class="sorting" id="amount">Amount</th>
                                                <th class="sorting" id="raise_prsn">Created By</th>
                                                <th class="sorting" id="created_on">Created On</th>
                                                <th class="sorting" id="stscol">Status</th>
                                                <th class="sorting" id="stgcol">Stage</th>
                                                <th class="sorting oprtn" id="">Operations</th>
                                              </tr>
                                            </thead>

                                            <tbody id="all_data">

                                              <?php
                                                $sessid =  $_SESSION['ERP_SESS_ID'];
                                                if (isset($_GET['ddctn_type']) && $_GET['ddctn_type'] == 'Recheck') {
                                                    $res = "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.raise_prsn, k.lname,l.organisation,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_location k, prj_organisation l, mstr_emp z WHERE x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.approval_status='3' AND x.status <> '0' AND x.raise_prsn='$sessid' AND x.raise_prsn=z.id";
                                                } elseif ($_GET['ddctn_type'] == 'Hold') {
                                                    $res = "SELECT x.id,x.uniqueid,x.org_id,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.approval_status='4' AND x.approve_by='$sessid' AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND x.raise_prsn=z.id";
                                                } else {
                                                    $res = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname,x.created_on as ddctn_date FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id";
                                                }
                                              ?>

                                            </tbody>
                                          </table>
                                          <div id="rows_count"></div>
                                        </div><!-- All data table_responsive ends-->
                                      </div><!-- All data table panel end-->

                                  </div><!-- Tab Contentof 2nd panel Ends-->
                              </div>

                          </div><!-- panel body of 2nd panel ends-->

                    </div><!--Ending of panel box-->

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
                       //   $(document).on('click',function(e){
                       //       $(".table_column_filter").removeClass("open");
                       //   });
                       $(document).ready(function() {
                          var loType = getParameterByName('ddctn_type') || 'all';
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
                                case 'Recheck':
                                   return 'rchk_tab';
                                case 'Hold':
                                   return 'hold_tab';
                                default:
                                   return 'pending_tab'; // Default to 'all'
                             }
                          }
                       });
                    </script>

                    <script>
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

                        function load_data(current, start) {

                              $('#listing_tableID td, #listing_tableID th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);

                                var pgNo =  current;
                                var frmdate = $("#frmdate").val();
                                var newfrmDate = convertDateFormat(frmdate);
                                var todate = $("#todate").val();
                                var newtoDate = convertDateFormat(todate);
                                var emp_id = $("#emp_id").val();
                                var org_id = $("#org_id").val();
                                var year = $("#year").val();
                                var month = $("#month").val();
                                var dd_status = $("#dd_status").val();
                                var loc_id = $("#loc_id").val();
                                var search_input_all = $("#search_input_all").val();
                                var limit = $('#maxRows').val();
                                var grpby = ' GROUP BY x.uniqueid';
                                var mstr_id = "<?= $_GET['mstr_id']; ?>";
                                query = "<?php echo $res; ?>";
                                var tab_ID = "<?php echo $tabb; ?>";

                                // if(newfrmDate !== null && newtoDate !== null){
                                //   query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
                                // } else if(newfrmDate !== null){
                                //   query += " AND x.`created_on` LIKE '%"+newfrmDate+"%'";
                                // }else if(newtoDate !== null){
                                //   query += " AND x.`created_on` LIKE '%"+newtoDate+"%'";
                                // }

                                if(newfrmDate != '' && newtoDate != ''){
                                  query += " AND x.`created_on` BETWEEN '"+newfrmDate+"' AND '"+newtoDate+"'";
                                } else if(newfrmDate != ''){
                                  query += " AND x.`created_on` LIKE '%"+newfrmDate+"%'";
                                }else if(newtoDate != ''){
                                  query += " AND x.`created_on` LIKE '%"+newtoDate+"%'";
                                }

                                if(dd_status){
                                  if(dd_status == 'pending'){
                                    query += " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
                                  }if(dd_status == '01'){
                                    query += " AND (x.`approval_status`='1')";
                                  }if(dd_status == '03'){
                                    query += " AND (x.`approval_status`='3')";
                                  }if(dd_status == '04'){
                                    query += " AND (x.`approval_status`='4')";
                                  }if(dd_status == '06'){
                                    query += " AND (x.`approval_status`='6')";
                                  }
                                }
                                if(org_id){
                                  query += " AND x.`org_id`='"+org_id+"'";
                                }if(loc_id){
                                  query += " AND x.`loc_id`='"+loc_id+"'";
                                }if(year){
                                  query += " AND LEFT(x.`month`, 4) ='"+year+"'";
                                }if(month){
                                  query += " AND RIGHT(x.`month`, 2) ='"+month+"'";
                                }if(emp_id){
                                  query += " AND x.`raise_prsn`='"+emp_id+"'";
                                }

                                // *************Month
                                var checkMonth = '2';
                                if (search_input_all.includes("Jan") || search_input_all.includes("jan")) {
                                  search_input_all='01';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Feb") || search_input_all.includes("fab")) {
                                  search_input_all='02';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Mar") || search_input_all.includes("mar")) {
                                  search_input_all='03';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Apr") || search_input_all.includes("apr")) {
                                  search_input_all='04';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("May") || search_input_all.includes("may")) {
                                  search_input_all='05';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Jun") || search_input_all.includes("jun")) {
                                  search_input_all='06';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Jul") || search_input_all.includes("jul")) {
                                  search_input_all='07';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Aug") || search_input_all.includes("aug")) {
                                  search_input_all='08';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Sep") || search_input_all.includes("sep")) {
                                  search_input_all='09';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Oct") || search_input_all.includes("oct")) {
                                  search_input_all='10';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Nov") || search_input_all.includes("nov")) {
                                  search_input_all='11';
                                  checkMonth = '1';
                                }
                                if (search_input_all.includes("Dec") || search_input_all.includes("dec")) {
                                  search_input_all='12';
                                  checkMonth = '1';
                                }
                                // *************Month

                                if(search_input_all!=''){
                                  if (checkMonth=='1'){
                                    query += " AND (RIGHT(x.`month`, 2) LIKE '%" + search_input_all + "%')";
                                  }else if (checkMonth=='2'){
                                    query += " AND (l.`organisation` LIKE '%" + search_input_all + "%' OR LEFT(x.`month`, 4) LIKE '%" + search_input_all + "%' OR k.`lname` LIKE '%" + search_input_all + "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" + search_input_all + "%' OR '"+ search_input_all +"' IN (SELECT SUM(ab.`amount`) FROM hr_monthly_deduction_list_test ab WHERE ab.uniqueid=x.uniqueid))";
                                  }
                                }
                                query += grpby;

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
                                  sortby = " ORDER BY x.`id` DESC ";
                                }
                                if(field=='slnocol'){
                                  query += " ORDER BY x.`id`";
                                }
                                if(field=='year'){
                                  query += " ORDER BY LEFT(x.`month`, 4)";
                                }
                                if(field=='month'){
                                  query += " ORDER BY RIGHT(x.`month`, 2)";
                                }
                                if(field=='org'){
                                  query += " ORDER BY x.`org_id`";
                                }
                                if(field=='location'){
                                  query += " ORDER BY x.`loc_id`";
                                }
                                if(field=='emp_no'){
                                  query += " ORDER BY x.`id`";
                                }
                                if(field=='raise_prsn'){
                                  query += " ORDER BY x.`raise_prsn`";
                                }
                                if(field=='created_on'){
                                  query += " ORDER BY x.`created_on`";
                                }
                                if(field=='amount'){
                                  query += " ORDER BY y.`amount`";
                                }
                                if(field=='stscol'){
                                  query += " ORDER BY x.`approval_status`";
                                }
                                if(field=='stgcol'){
                                  query += " ORDER BY x.`approval_stage`";
                                }
                                if(field=='oprtn'){
                                  query += " ORDER BY x.`id`";
                                }
                                query += sortby;

                                $.ajax({
                                    url:"get_deduction_data.php",
                                    method:"POST",
                                    data:{query:query,page:pgNo,mstr_id:mstr_id,limit:limit,tab_ID:tab_ID,start:start,pageName:'ddctn_aprval'},
                                    beforeSend: function() {
                                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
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

                  <?php $j++; } } ?>

                  <script>
                    $(document).ready(function() {
                      var url = window.location.href;
                      if (url.indexOf('?') === -1) {
                        url += '?mstr_id=1';
                        window.location.href = url;
                      }
                    });
                  </script>
                </div>
              </div>
            </div>
          </div>
         </form>
        </div>
      </div>
    </section>
  </div>

<?php require_once('../../new_footer.php'); ?>
<script>
  $(function() {
    $('.datepicker1').datetimepicker({
      format: 'YYYY',
    });
  });
</script>
<script type="text/javascript">

  $('#dataexcelformat').click(function(){
      $("#listing_tableID").table2excel({
          exclude: ".oprtn",
          name: "Data",
          filename: "deduction_management_report",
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
<script type="text/javascript">
   function excelWithAllEmployeeDetailData(){
      var tabid = '<?php echo $_GET['mstr_id']; ?>';
      var action = $('#ddctn_type').val();
      if(action != ''){
         window.location.href="other_deduction_report.php?type="+tabid+"&page=od_aprval&exctabid="+action;
      } else {
        window.location.href="other_deduction_report.php?type="+tabid+"&page=od_aprval&exctabid=pending_tab";
      }
   }
</script>