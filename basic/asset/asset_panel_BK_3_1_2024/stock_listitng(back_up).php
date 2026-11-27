<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); ?>
<?php require_once '../../new_header.php';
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
</style>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-7 col-md-4 col-sm-4 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs" id="tab">
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_stock_entry` WHERE asset_type='User'");
                           
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="active" ><a href="#tab-info-1" onclick="getPagination('1')" data-toggle="tab" aria-expanded="true">User Asset List <span class="badge"><?php echo $total_results->id; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as id FROM `aset_stock_entry` WHERE asset_type='Admin'");
                           
                             $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class="" ><a href="#tab-info-2" onclick="getPagination('2')" data-toggle="tab" aria-expanded="true">Admin Asset List <span class="badge"><?php echo $total_results->id; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_stock_entry` WHERE status='3'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-3" onclick="getPagination('4')"data-toggle="tab" aria-expanded="false">Pending<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_stock_entry` WHERE status='1'");
                              $total_results = mysqli_fetch_object($result);
                              ?>
                        <li class=""><a href="#tab-info-4" onclick="getPagination('2')"data-toggle="tab" aria-expanded="false">Approved <span class="badge"><?php echo $total_results->status; ?></span></a>
                        </li>
                        <?php
                           $result = mysqli_query($con,"SELECT COUNT(*) as status FROM `aset_stock_entry` WHERE status='0'");
                           $total_results = mysqli_fetch_object($result);
                           ?>
                        <li class=""><a href="#tab-info-5" onclick="getPagination('4')"data-toggle="tab" aria-expanded="false">Reject<span class="badge"><?php echo $total_results->status; ?></span></a></li>
                     </ul>
                  </div>
                  <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">Stock List View</h5>
                  </div>
                  <div class=" col-lg-3 col-md-4 col-sm-4 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" id="excelbtn" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="add_stock_entry.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                        <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                      <!--   <div class="panel-heading">
                           <div class="row">
                              <form class="" name="search" method="get" action="">
                                 <input type="hidden" id="tabid" name="tabid">
                                 <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="date" name="ddate" class="form-control" id="from_date" value="" placeholder="Invoice Form Date">
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="date" name="ddate" class="form-control" id="to_date" value="" placeholder="Invoice To Date" onchange="myFunction();">
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select class="form-control select2" name="customer_id" id="customer_id" onchange="myFunction();">
                                             <option value="">---Select Customer---</option>
                                             <?php 
                                                $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  ";
                                                $res = mysqli_query($con, $sql);
                                                    if(mysqli_num_rows($res) > 0) {
                                                    while($row = mysqli_fetch_object($res)) {
                                                        echo "<option value='".$row->id."'>".$row->companynm."</option>"; 
                                                    }
                                                } 
                                                ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="invoice-no" id="invoice-no" class="form-control" placeholder="Enter Invoice no" onchange="myFunction();">
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 text-center">
                                       <div class="">
                                          <a href="additional_invoice.php" class="btn btn-bitbucket"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6 p-0">
                                       <div class="num_rows">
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
                                    <div class="col-lg-2 col-sm-3 col-xs-6">
                                       <div class="form-group input-group">
                                          <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                          <span class="input-group-btn"><button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button></span>
                                       </div>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div> -->
                        <div class="panel-heading">
                          <div class="row">
                             <form class="" name="search" method="get" action="">
                                  <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <!-- <label for="pname">Form Date</label> -->
                                          <div class="input-group">
                                             <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date">
                                             <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <!-- <label for="pname">To Date</label> -->
                                          <div class="input-group">
                                             <input type="text" name="ddate" class="form-control" id="id_1" value="" placeholder="To Date">
                                             <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <!-- <label for="pname">Assigned By</label> -->
                                          <select name="assignby" class="form-control select2">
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
                                    </div>
                                    <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <!-- <label for="pname">Assigned To</label> -->
                                          <select name="assignto" class="form-control select2">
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
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="text-center">
                                           <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                       </div>
                                    </div>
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
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-9">
                                       <div class="form-group input-group">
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
                     <div class="tab-pane fade active in" id="tab-info-1">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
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
                                    <th class="text-center sorting">STATUS</th>
                                    <th class="text-center sorting">OPERATION</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE `asset_type`='User' ORDER BY id DESC");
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
                                          // if ($fetch_ass_data->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch_ass_data->status == 0) {
                                          //   echo 'Rejected';
                                          // }else{
                                          //   echo 'Pending';
                                          // }
                                          ?>
                                    </td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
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
                                          if ($fetch->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td>Not assigned</td>
                                    <td>
                                       <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                       <?php
                                          $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                          $apprver_list = mysqli_fetch_object($approver_qry);
                                          if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                          ?>
                                       <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                       <?php  } ?>    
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
                               <table class="table table-striped table-bordered table-hover w-100 table-one tabid" id="approve_table">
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
                                           // if ($fetch_ass_data->status == 1) {
                                           //   echo 'Approved';
                                           // }elseif ($fetch_ass_data->status == 0) {
                                           //   echo 'Rejected';
                                           // }else{
                                           //   echo 'Pending';
                                           // }
                                         ?>
                                       </td>
                                       <td>Assigned</td>
                                       <td nowrap>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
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
                                           if ($fetch->status == 1) {
                                             echo 'Approved';
                                           }elseif ($fetch->status == 0) {
                                             echo 'Rejected';
                                           }else{
                                             echo 'Pending';
                                           }
                                         ?>
                                       </td>
                                       <td>Not assigned</td>
                                       <td>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                         <?php
                                           $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                           $apprver_list = mysqli_fetch_object($approver_qry);
                                           if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                         ?>
                                         <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                         <?php  } ?>    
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
                               <table class="table table-striped table-bordered table-hover w-100 table-one" id="cancel_table">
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
                                          <th class="text-center sorting">STATUS</th>
                                          <th class="text-center sorting">OPERATION</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                          <?php 
                                          $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '3' ");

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
                                       <td>Assigned</td>
                                       <td nowrap>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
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
                                           if ($fetch->status == 1) {
                                             echo 'Approved';
                                           }elseif ($fetch->status == 0) {
                                             echo 'Rejected';
                                           }else{
                                             echo 'Pending';
                                           }
                                         ?>
                                       </td>
                                       <td>Not assigned</td>
                                       <td>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                         <?php
                                           $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                           $apprver_list = mysqli_fetch_object($approver_qry);
                                           if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                         ?>
                                         <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                         <?php  } ?>    
                                       </td>
                                       <?php } ?>
                                     </tr> 
                                     <?php } ?>
                                             ?> 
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
                               <table class="table table-striped table-bordered table-hover w-100 table-one" id="recheck_table">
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
                                          <th class="text-center sorting">STATUS</th>
                                          <th class="text-center sorting">OPERATION</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                          <?php 
                                          $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '1' ");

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
                                       <td>Assigned</td>
                                       <td nowrap>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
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
                                           if ($fetch->status == 1) {
                                             echo 'Approved';
                                           }elseif ($fetch->status == 0) {
                                             echo 'Rejected';
                                           }else{
                                             echo 'Pending';
                                           }
                                         ?>
                                       </td>
                                       <td>Not assigned</td>
                                       <td>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                         <?php
                                           $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                           $apprver_list = mysqli_fetch_object($approver_qry);
                                           if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                         ?>
                                         <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                         <?php  } ?>    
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
                               <table class="table table-striped table-bordered table-hover w-100 table-one" id="hold_table">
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
                                          <th class="text-center sorting">STATUS</th>
                                          <th class="text-center sorting">OPERATION</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                          <?php 
                                          $result = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE status = '0' ");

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
                                       <td>Assigned</td>
                                       <td nowrap>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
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
                                           if ($fetch->status == 1) {
                                             echo 'Approved';
                                           }elseif ($fetch->status == 0) {
                                             echo 'Rejected';
                                           }else{
                                             echo 'Pending';
                                           }
                                         ?>
                                       </td>
                                       <td>Not assigned</td>
                                       <td>
                                         <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                         <?php
                                           $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                                           $apprver_list = mysqli_fetch_object($approver_qry);
                                           if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                                         ?>
                                         <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                                         <?php  } ?>    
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
       intValue = '11';
       myFunction(intValue);
   });
   function myFunction(intValue = '') {
      if (intValue == '') {
         var intValue = $("#tabid").val();
      }
      
      var fromDate      = $("#from_date").val();
      var toDate        = $("#to_date").val();
      var customerId    = $("#customer_id").val();
      var invoiceno     = $("#invoice-no").val();
      $("#tabid").val(intValue);
      
      var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&customerId=' + customerId + '&invoiceno=' + invoiceno;
      $.ajax({
         type: "POST",
         url: "direct_sales_function.php",
         data: dataString,
         success: function(data) {
            var res = JSON.parse(data);
            $('#resultDetails').html(res.data);
            $('#tab-res-id').html(res.msg);
         }
      });
   }
   function downloadpdf() {
      var intValue      = $("#tabid").val();
      var fromDate      = $("#from_date").val();
      var toDate        = $("#to_date").val();
      var customerId    = $("#customer_id").val();
      var invoiceno     = $("#invoice-no").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/crmwtp/download_additional_invoice_pdf.php?intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&customerId=" + customerId + "&invoiceno=" + invoiceno);
   }
   function downloadexcel() {
      var intValue      = $("#tabid").val();
      var fromDate      = $("#from_date").val();
      var toDate        = $("#to_date").val();
      var customerId    = $("#customer_id").val();
      var invoiceno     = $("#invoice-no").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/crmwtp/download_additional_invoice_excel.php?intValue=" + intValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&customerId=" + customerId + "&invoiceno=" + invoiceno);
   }
</script>