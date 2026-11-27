<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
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

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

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
    .click{
      cursor: pointer;
      user-select: none;
      z-index: 1;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
    #tab-info-1 .table-responsive {
    overflow-x: unset;
   }
  #data_Tbl thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_stock_entry` WHERE asset_type='User'");
                           
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="active" >
                           <a href="#tab-info-1" onclick="getPagination('10')" data-toggle="tab" aria-expanded="true">User Asset List <span class="badge"><?php echo $total_results->id; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_stock_entry` WHERE asset_type='Admin'");
                           
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="" ><a href="#tab-info-2" onclick="getPagination('11')" data-toggle="tab" aria-expanded="true">Admin Asset List <span class="badge"><?php echo $total_results->id; ?></span></a></li>
                        <?php 
                           // $sessionid = $_SESSION['ERP_SESS_ID'];
                           // $url = 'asset/asset_panel/stock_list_appr.php';
                           // $menuid = getMenuById($con,$url);
                           // $totl = gettotal_pendingcount($con,' aset_stock_entry','status','stage',$menuid,'','created_by',' asset_stock_entry_msg_dtls');
                           ?>
                        <!-- <li class=""><a href="#tab-info-3" onclick="getPagination('3')"data-toggle="tab" aria-expanded="false">Pending<span class="badge"><?php //echo $totl[0]; ; ?></span></a></li> -->
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_stock_entry` WHERE status='1'");
                              $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class=""><a href="#tab-info-4" onclick="getPagination('1')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_stock_entry` WHERE status='6'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-5" onclick="getPagination('6')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-left">Stock List View</h5>
                  </div>
                  <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="add_stock_entry.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                        <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="panel-heading">
                        <div class="row">
                           <form class="" name="search" method="get" action="">
                              <div class="form-row">
                                 <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Form Date</label> -->
                                       <!-- <div class="input-group">
                                          <input type="text" name="ddate" class="form-control" id="fdate" value="" placeholder="Form Date" onchange="myFunction()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">To Date</label> -->
                                    <!--    <div class="input-group">
                                          <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" onchange="myFunction()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                       </div>
                                    </div>
                                 </div> -->
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                      <!-- <label for="pname">From Date</label> -->
                                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date">
                                      </div>
                                 </div>
                                 <!-- <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group"> -->
                                          <!-- <label for="pname">To Date</label> -->
                                          <!-- <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" onchange="myFunction()">
                                      </div>
                                 </div> -->
                                 <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                     <div class="form-group">
                                          <!-- <label for="pname">To Date</label> -->
                                          <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date">
                                      </div>
                                 </div>

                                 <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Assigned By</label> -->
                                       <!-- <select name="assignby" class="form-control select2">
                                          <option value="">Assigned By</option>
                                          <option value="">Deenabandhu Dakua</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Chinmayee Majhi</option>
                                          <option value="">Puja Verma</option>
                                          <option value="">Sradha Suman</option>
                                          <option value="">Souvik Paik</option>
                                          <option value="">Miki Pradhan</option>
                                       </select>
                                    </div>
                                 </div> -->
                                 <div class="col-md-5">
                                   <form name="text_search" method="GET">                    
                                     <div class="col-lg-5">
                                       <select  name="select_search" class="form-control select2"  id="select_search" onchange="getPic()">
                                           <option value>--select by search--</option>
                                           <option value="1">Asset no</option>
                                           <option value = "2">Serial no</option>
                                           <option value = "3">Name of Asset</option>
                                           <option value="13"> Category</option>
                                           <option value="14">Sub Category</option>
                                           <option value = "4">Date of purchase</option>
                                           <option value = "5">Supplier</option>
                                           <option value="6">Invoice No</option>
                                           <option value="7">QTY</option>
                                           <option value="11">Item Sub Type</option>
                                           <option value="8">Current Location</option>
                                           <option value="9">Used By</option>
                                           <option value="10">From Date</option>
                                           <option value="16">Approval Status</option>
                                           <option value="12">Status</option>
                                         </select>
                                       </div>
                                     <div class="col-lg-5" >
                                       <select name='spname' class="form-control get-result select2"  id="spname" autocomplete="off" class="w-100" onchange = "myFunction()">
                                       <option value="">Select</option>
                                       </select>
                                      <!-- <input type='date' name='pname' placeholder='Search Asset-Name' class="form-control hidesection" value="" id="pname" onchange = "myFunction()"> -->
                                      <input type="text" name="pname" id="pname" class="form-control hidesection" placeholder="Select Date">

                                      <!-- <input type="text" class="form-control hidesection" name="pname" id="pname" placeholder="Select Date" value="" autocomplete="off" onchange = "myFunction()">
                                             <span class="input-group-addon hidesection"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span> -->
                                     </div>
                                     <!-- <input type="hidden" id="Value" value="">
                                     <div class="col-lg-1">  
                                       <div class="form-group"> 
                                         <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs">
                                       </div>
                                     </div> -->
                                     <!-- <div class="col-lg-2" >
                                       <div class="text-center">
                                       <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success form-control" >
                                    </div>
                                     </div> -->
                                     <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1">
                                       <div class="text-center">
                                           <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                   </div>
                                     <!-- <div class="col-lg-2 col-md-2">
                                     <?php //if(isset($_GET['spname'])) { ?>
                                       <a href="stock_list.php" type="button" class="btn btn-info"><span class ="glyphicon glyphicon-refresh"><span></a>
                                     <?php //} ?>
                                     </div> -->
                                    </form>
                                 </div>
                                 <!-- <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1"> -->
                                       <!-- <label for="pname">Assigned To</label> -->
                                       <!-- <select name="assignto" class="form-control select2">
                                          <option value="">Assigned To</option>
                                          <option value="">Deenabandhu Dakua</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Sitesh Moharana</option>
                                          <option value="">Chinmayee Majhi</option>
                                          <option value="">Puja Verma</option>
                                          <option value="">Sradha Suman</option>
                                          <option value="">Souvik Paik</option>
                                          <option value="">Miki Pradhan</option>
                                       </select>
                                    </div>
                                 </div> -->
                                 <!-- <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                    <div class="text-center">
                                       <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                    </div>
                                 </div> -->
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control" name="state" id="maxRows">
                                          <option value="10">10</option>
                                          <option value="25">25</option>
                                          <option value="50">50</option>
                                          <option value="100">100</option>
                                          <option value="200">200</option>
                                          <option value="5000">Show ALL Rows</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-3 col-xs-9 pull-left px-2">
                                    <div class="form-group input-group ">
                                       <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                       <span class="input-group-btn">
                                       <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                       </button>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3 p-0">
                                    <div class="mr-3">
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
                     <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="tab-info-1">
                              <div class="table-responsive">
                              <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                 <thead class="bg-dark">
                                    <tr>
                                       <th class="sorting">SN</th>
                                       <th class="text-center sorting">ASSET NO</th>
                                       <th class="text-center sorting">SERIAL NO</th>
                                       <th class="text-center sorting">NAME OF ASSET</th>
                                       <th class="text-center sorting">CATEGORY</th>
                                       <th class="text-center sorting">SUB CATEGORY</th>
                                       <th class="text-center sorting">DATE OF PURCHASE</th>
                                       <th class="text-center sorting">SUPPLIER</th>
                                       <th class="text-center sorting">INVOICE NO</th>
                                       <th class="text-center sorting">QTY</th>
                                       <th class="text-center sorting">ITEM SUBTYPE</th>
                                       <th class="text-center sorting">CURRENT LOCATION</th>
                                       <th class="text-center sorting">USED BY</th>
                                       <th class="text-center sorting">FROM DATE</th>
                                       <th class="text-center sorting">APPROVAL STATUS</th>
                                       <th class="text-center sorting">PENDING WITH</th>
                                       <th class="text-center sorting">STATUS</th>
                                       <th class="text-center sorting">OPERATION</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 <?php
                                    if(isset($_POST['submitdt'])) {
                                      $spdate = $_POST['ddate'];
                                      $SESSION['spdate']= $spdate;
                                      $pdate = $_POST['tdate'];
                                      $SESSION['pdate']= $pdate;
                                      $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND date_purchase BETWEEN '$spdate' AND '$pdate' "); 
                                    } 
                                    else if (isset($_GET['submitnm'])) {
                                       //echo "<pre>";print_r($_GET); exit;
                                      $search = $_GET['select_search'];
                                      if($search == 1) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND auto_serial LIKE '%$spname%'");
                                      } else if($search == 2) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND serial_no LIKE '%$spname%'");
                                      } else if($search == 3) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND description LIKE '%$spname%' ");
                                      } else if($search == 4) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND date_purchase LIKE '%$spname%'");
                                      } else if($search == 5) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND supplier LIKE '%$spname%'");
                                      } else if($search == 6) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND inv_no LIKE '%$spname%' ");
                                      } else if($search == 7) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND qty LIKE '%$spname%' ");
                                      } else if($search == 8) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $abc = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                        if(mysqli_num_rows($abc) >1) {
                                          $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                        } else {
                                          $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND x.godowo LIKE '%$spname%'  AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                        }
                                      } else if($search == 9) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial ");
                                      } else if($search == 10) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.assaign_dt LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                      } else if($search == 11) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND y.name LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                      } else if($search == 15) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM  aset_stock_entry  x, vw_aset_stock_assaignment y WHERE y.status = '$spname' AND x.asset_type = 'User' GROUP BY auto_serial");
                                      } else if($search == 12) {
                                        $spname = $_GET['spname'];
                                        if($spname == '1')
                                        {
                                          $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                        } else if($spname == '2') {
                                          $result = mysqli_query($con,"SELECT  *  from   aset_stock_entry  WHERE `auto_serial`  NOT IN (SELECT asset_no from aset_stock_assaignment GROUP BY asset_no)");
                                        }
                                      } else if($search == 13) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_category LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                      } else if($search == 14) {
                                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                        $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_subcatagory LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                                      } else {
                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE description LIKE '%$spname%' AND `asset_type` = 'User'  ");
                                      }
                              
                                    } else {
                                      $result = mysqli_query($con," SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' ORDER BY id DESC");
                                    }
                                      $i = '1'; 
                                      while($fetch=mysqli_fetch_object($result)) {
                                  ?>
                                 <?php 
                                    // $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `asset_type`='User' ORDER BY id DESC");
                                    // $sl=1;   
                                    // $created_by = $_SESSION['ERP_SESS_ID']; 
                                    //   while ($fetch = mysqli_fetch_object($result)) {
                                    ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php } ?>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = "asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                             $refid     = $fetch->id;//parent id of main table
                                             $refcolmn  = "app_status";
                                             $getfield  ="stage_remark";//to fetch approved by id from details table
                                             if ($stat == '0') {
                                             $status = 'Request Raised';
                                             $color = 'color:Orange';
                                             } else {
                                                $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                $color = 'color:green';
                                             }
                                             ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                       }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                       }?> 
                                       </td>
                                    <?php } ?>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-2">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="approve_table">
                              <thead class="bg-dark">
                                 <tr>
                                    <th class="sorting">SN</th>
                                    <th class="text-center sorting">ASSET NO</th>
                                    <th class="text-center sorting">SERIAL NO</th>
                                    <th class="text-center sorting">NAME OF ASSET</th>
                                    <th class="text-center sorting">CATEGORY</th>
                                    <th class="text-center sorting">SUB CATEGORY</th>
                                    <th class="text-center sorting">DATE OF PURCHASE</th>
                                    <th class="text-center sorting">SUPPLIER</th>
                                    <th class="text-center sorting">INVOICE NO</th>
                                    <th class="text-center sorting">QTY</th>
                                    <th class="text-center sorting">ITEM SUBTYPE</th>
                                    <th class="text-center sorting">CURRENT LOCATION</th>
                                    <th class="text-center sorting">USED BY</th>
                                    <th class="text-center sorting">FROM DATE</th>
                                    <th class="text-center sorting">APPROVAL STATUS</th>
                                    <th class="text-center sorting">PENDING WITH</th>
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">OPERATION</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `asset_type`='Admin' ORDER BY id DESC");
                                    $sl=1;   
                                    $created_by = $_SESSION['ERP_SESS_ID']; 
                                      while ($fetch = mysqli_fetch_object($result)) {
                                          
                                    ?>
                                 <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php } ?>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = "asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                             $refid     = $fetch->id;//parent id of main table
                                             $refcolmn  = "app_status";
                                             $getfield  ="stage_remark";//to fetch approved by id from details table
                                             if ($stat == '0') {
                                             $status = 'Request Raised';
                                             $color = 'color:Orange';
                                             } else {
                                                $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                $color = 'color:green';
                                             }
                                             ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                       </td>
                                    <?php } ?>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-3">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="cancel_table">
                              <thead class="bg-dark">
                                 <tr>
                                    <th class="sorting">SN</th>
                                    <th class="text-center sorting">ASSET NO</th>
                                    <th class="text-center sorting">SERIAL NO</th>
                                    <th class="text-center sorting">NAME OF ASSET</th>
                                    <th class="text-center sorting">CATEGORY</th>
                                    <th class="text-center sorting">SUB CATEGORY</th>
                                    <th class="text-center sorting">DATE OF PURCHASE</th>
                                    <th class="text-center sorting">SUPPLIER</th>
                                    <th class="text-center sorting">INVOICE NO</th>
                                    <th class="text-center sorting">QTY</th>
                                    <th class="text-center sorting">ITEM SUBTYPE</th>
                                    <th class="text-center sorting">CURRENT LOCATION</th>
                                    <th class="text-center sorting">USED BY</th>
                                    <th class="text-center sorting">FROM DATE</th>
                                    <th class="text-center sorting">APPROVAL STATUS</th>
                                    <th class="text-center sorting">PENDING WITH</th>
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">OPERATION</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    // $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '0' ");
                                    
                                    //    $sl=1;  
                                    //    $created_by = $_SESSION['ERP_SESS_ID']; 
                                    //       while ($fetch = mysqli_fetch_object($result)) {
                                             
                                       ?>
                                       <?php  
                                       if($totl[0]>0)
                                       {
                                       $peding_stg = " `stage`= '$totl[1]' AND (`status`= '0' OR `status`= '2') ";
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE ".$peding_stg." ORDER BY `id` DESC");
                                        $sl=1; 
                                           while($fetch = mysqli_fetch_object($result)) {
                                       ?>
                                 <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php } ?>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = "asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                             $refid     = $fetch->id;//parent id of main table
                                             $refcolmn  = "app_status";
                                             $getfield  ="stage_remark";//to fetch approved by id from details table
                                             if ($stat == '0') {
                                             $status = 'Request Raised';
                                             $color = 'color:Orange';
                                             } else {
                                                $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                $color = 'color:green';
                                             }
                                             ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                       }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                       }?> 
                                       </td>
                                    <?php } ?>
                                 </tr>
                                 <?php } }?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-4">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="recheck_table">
                              <thead class="bg-dark">
                                 <tr>
                                    <th class="sorting">SN</th>
                                    <th class="text-center sorting">ASSET NO</th>
                                    <th class="text-center sorting">SERIAL NO</th>
                                    <th class="text-center sorting">NAME OF ASSET</th>
                                    <th class="text-center sorting">CATEGORY</th>
                                    <th class="text-center sorting">SUB CATEGORY</th>
                                    <th class="text-center sorting">DATE OF PURCHASE</th>
                                    <th class="text-center sorting">SUPPLIER</th>
                                    <th class="text-center sorting">INVOICE NO</th>
                                    <th class="text-center sorting">QTY</th>
                                    <th class="text-center sorting">ITEM SUBTYPE</th>
                                    <th class="text-center sorting">CURRENT LOCATION</th>
                                    <th class="text-center sorting">USED BY</th>
                                    <th class="text-center sorting">FROM DATE</th>
                                    <th class="text-center sorting">APPROVAL STATUS</th>
                                    <th class="text-center sorting">PENDING WITH</th>
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">OPERATION</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '1' ORDER BY `id` DESC");
                                    
                                       $sl=1;   
                                       $created_by = $_SESSION['ERP_SESS_ID']; 
                                          while ($fetch = mysqli_fetch_object($result)) {
                                             
                                       ?>
                                 <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php } ?>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = "asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                             $refid     = $fetch->id;//parent id of main table
                                             $refcolmn  = "app_status";
                                             $getfield  ="stage_remark";//to fetch approved by id from details table
                                             if ($stat == '0') {
                                             $status = 'Request Raised';
                                             $color = 'color:Orange';
                                             } else {
                                                $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                $color = 'color:green';
                                             }
                                             ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                       }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                       }?> 
                                       </td>
                                    <?php } ?>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab-info-5">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered w-100" id="hold_table">
                              <thead class="bg-dark">
                                 <tr>
                                    <th class="sorting">SN</th>
                                    <th class="text-center sorting">ASSET NO</th>
                                    <th class="text-center sorting">SERIAL NO</th>
                                    <th class="text-center sorting">NAME OF ASSET</th>
                                    <th class="text-center sorting">CATEGORY</th>
                                    <th class="text-center sorting">SUB CATEGORY</th>
                                    <th class="text-center sorting">DATE OF PURCHASE</th>
                                    <th class="text-center sorting">SUPPLIER</th>
                                    <th class="text-center sorting">INVOICE NO</th>
                                    <th class="text-center sorting">QTY</th>
                                    <th class="text-center sorting">ITEM SUBTYPE</th>
                                    <th class="text-center sorting">CURRENT LOCATION</th>
                                    <th class="text-center sorting">USED BY</th>
                                    <th class="text-center sorting">FROM DATE</th>
                                    <th class="text-center sorting">APPROVAL STATUS</th>
                                    <th class="text-center sorting">PENDING WITH</th>
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">OPERATION</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '6' ORDER BY `id` DESC");
                                    
                                       $sl=1;   
                                       $created_by = $_SESSION['ERP_SESS_ID']; 
                                          while ($fetch = mysqli_fetch_object($result)) {
                                             
                                       ?>
                                 <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php } ?>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = "asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
                                             $refid     = $fetch->id;//parent id of main table
                                             $refcolmn  = "app_status";
                                             $getfield  ="stage_remark";//to fetch approved by id from details table
                                             if ($stat == '0') {
                                             $status = 'Request Raised';
                                             $color = 'color:Orange';
                                             } else {
                                                $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                $color = 'color:green';
                                             }
                                             ?>
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                       }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                                       echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                       }?> 
                                       </td>
                                    <?php } ?>
                                 </tr>
                                 <?php } ?>
                              </tbody>
                           </table>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="rows_count"></div>
                           </div>
                           <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                              <div class='pagination-container'>
                                 <nav>
                                    <ul class="pagination">
                                       <!--<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>-->
                                       <!--<li class="page-item active"><a class="page-link" href="#">1</a></li>-->
                                       <!--<li class="page-item" aria-current="page"><a class="page-link" href="#">2</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
                                       <!--<li class="page-item"><a class="page-link" href="#">Next</a></li>-->
                                    </ul>
                                    <ul class="pagination1"></ul>
                                 </nav>
                              </div>
                           </div>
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
   $(function() {
       $('[data-toggle="tooltip"]').tooltip()
   });
   
   
   // Table column filter dynamic 
   $(document).ready(function () {
    $('.hidesection').hide();
    //$('.get-result').hide();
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
    $(".table_column_filter").removeClass("open");
   });
   
   $( document ).ready(function() {
       intValue = '10';
       getPagination(intValue);
   });
   function getPagination(intValue) {
      $("#tabValue").val(intValue);
      }

   $('#excelbtn').click(function(){
      var tabValue = $('#tabValue').val();
      //alert(tabValue);
      if(tabValue == 10){
         $("#listing_tableID").table2excel({
            filename: "stock_entry_list(user)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 11){
         $("#approve_table").table2excel({
            filename: "Asset_item_list(admin)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 1){
         $("#recheck_table").table2excel({
            filename: "Asset_item_list(approve)_excel",
            extend: 'csv'
         });
      }else if(tabValue == 6){
         $("#hold_table").table2excel({
            filename: "Asset_item_list(reject)_excel",
            extend: 'csv'
         });
      }
      });
   
   function downloadexcel() {
     var select_search = document.getElementById('select_search').value;
     var spname = $('#spname').val();
     var intValue = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_list_excel.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname + "&fromDate=" + fromDate + "&toDate=" + toDate);
    }
    function downloadpdf() {
     var select_search = document.getElementById('select_search').value;
     var spname = $('#spname').val();
     var intValue = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
         //alert(spname); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_list_pdf.php?intValue=" + intValue + "&select_search=" + select_search + "&spname=" + spname );
    }
</script>
<script>
   function getPic() {
     var select_search = document.getElementById('select_search').value;
     //alert(select_search);
     var getSelect = "getSelect";
     
     var dataString  = 'select_search=' + select_search + '&getSelect=' + getSelect;
     if(select_search == '4' || select_search == '10') {
       //showDate();
         $('.hidesection').show();
        //  $('.get-result').hide();
    }else{
     $.ajax({
        type: "POST",
        url: "form6.php",
        data:dataString,
        success: function(data) {
            //console.log(data);
            $('.get-result').html(data);
        }
    });
  }
     // if(select_search == '4' || select_search == '10') {
     //   showDate();
     // } else if(select_search == '12' ) {
     //   $('#ldt').load('form3.php').fadeIn('fast');
     // }else if(select_search == '1' ){
     //    $('#ldt').load('form5.php').fadeIn('fast');
     // }else if(select_search == '2' ){
     //   $('#ldt').load('form6.php').fadeIn('fast');
     // }
     //  else if(select_search ==  '15') {
     //   $('#ldt').load('form4.php').fadeIn('fast');
     // } else {
     //   $('#ldt').load('gettxtfld.php').fadeIn('fast');
     // }
   }
   // function showDate() {
   //      $('#pname').datetimepicker({
   //        format:'YYYY-MM-DD',
   //        widgetPositioning:{
   //          horizontal: 'auto',
   //          vertical: 'bottom',
   //        }
   //      });
   //    }

   function myFunction() {
      //alert('hi');
     var select_search = document.getElementById('select_search').value;
     var spname        = $('#spname').val();
     var intValue      = $("#tabValue").val();
     var fromDate      = $("#from_date").val();
     var toDate        = $("#to_date").val();
     var pname         = $("#pname").val();
     //alert(pname);
     var dataString  = 'select_search=' + select_search + '&spname=' + spname + '&intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&pname=' + pname ; 
     //alert(dataString);
     $.ajax({
        type: "POST",
        url: "form7.php",
        data:dataString,
        success: function(data) {
            //console.log(data);
            $('#resultDetails').html(data);
        }
      });
   }


   $('#from_date').datetimepicker({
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
   $('#to_date').datetimepicker({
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
   }).on("dp.change", function() {
          var intValue = $("#tabValue").val();
          var fromDate = $("#from_date").val();
          var toDate    = $("#to_date").val();
          $.ajax({
              url:"form7.php",
              data:{intValue:intValue,fromDate:fromDate,toDate:toDate},
              type:'POST',
              success:function(data) {
                  $('#resultDetails').html(data);
              }
          });
      });
  
      

      $('#pname').datetimepicker({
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
   }).on("dp.change", function() {
          var select_search = document.getElementById('select_search').value;
          var intValue = $("#tabValue").val();
          var pname = $("#pname").val();
          //var toDate    = $("#to_date").val();
          $.ajax({
              url:"form7.php",
              data:{select_search:select_search,intValue:intValue,pname:pname},
              type:'POST',
              success:function(data) {
                  $('#resultDetails').html(data);
              }
          });
      });
   // $('#ondutydatepicker').datetimepicker({
   //      allowInputToggle: true,
   //      showClose: true,
   //      showClear: true,
   //      showTodayButton: true,
   //      format: "DD-MM-YYYY LT",
   //      icons: {
   //      time:'fa-sharp fa-solid fa-alarm-clock',
   //      date:'fa-duotone fa-trash-can',
   //      up:'fa fa-chevron-up',
   //      down:'fa fa-chevron-down',
   //      previous:'fa fa-chevron-left',
   //      next:'fa fa-chevron-right',
   //      today:'fa fa-chevron-up',
   //      clear:'fa fa-trash',
   //      close:'fa fa-close'
   //    },
   //  }).on("dp.change", function() {
   //        var date    = $(".intimedate").val();
   //        var pname   = $("#p_name").val();
   //        $.ajax({
   //            url:"get_oddate_duration.php",
   //            data:{date:date,pname:pname},
   //            type:'POST',
   //            success:function(response) {
   //                $('.intimedate').css("border","2px solid #ec1313");
   //                $("#error-date").html(response);
   //                $('.intimedate').focus();
   //                return false;
   //            }
   //        });
   //    });

   </script>
   

   <!-- <script type="text/javascript">
      $(document).ready(function() {
        $('#select_search').on('change', function(event) {
          if(select_search == '4' || select_search == '10') {
            $('.hidesection').show();
          }else  {
             $('.hidesection').hide();
          }
        });
      });
   </script> -->
