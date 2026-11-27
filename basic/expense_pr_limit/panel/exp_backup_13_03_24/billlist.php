<?php 
   require_once('../../auth.php'); 
   require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
   require_once('../../config.php');
   include "dbFunctions.php";
   include_once('../../approvalmatrixfunction.php');
   include('billentry_count_fuction.php'); 
   require_once '../../new_header.php';
   include_once('../../workflownotif.php');
   $db = new Dbfunctions($con);
 ?> 
  <style>
    
    .active{
       background: white;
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
    
    #alltab .table-responsive {
        overflow-x: unset !important;
    }
 
    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }
 
    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
 
  </style>
   <title>Expense Bill Entry : Suryam Group</title>
 <?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $maintable = "exp_suplr_bill_entry";
   $histrytable = "exp_suplr_bill_entry_history_table";
   $status = "status";
   $stage = "stage_no";
   $created_by = "created_by";
   $url = "expense/panel/billlist.php";
   $menuid = getMenuById($con, $url);
   $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
   if ($pending_count[0] > 0) {
       $pcount = $pending_count[0];
   } else {
       $pcount = 0;
   }
?>

<div id="page-wrapper">
   <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 container" id="noactive">
                     <ul class="nav nav-tabs">
                        <li class="">
                           <a href="billlist.php?bill_type=all" onclick="tabfunction('10')" >All <span class="badge"><?php echo $count = countAllRecords($con); ?></span> </a> 
                        </li>
                        <li><a href="billlist.php?bill_type=approve"  onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkbillcount($con, $sessionid, '1'); ?></span></a></li>

                        <li><a href="billlist.php?bill_type=pending"  onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>

                        <li><a href="billlist.php?bill_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  checkbillcount($con, $sessionid, '6'); ?></span></a></li>

                        <li><a href="billlist.php?bill_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = checkmanageholdcount($con, $sessionid, '4'); ?></span></a></li>

                        <li><a href="billlist.php?bill_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  checkbillcount($con, $sessionid, '3'); ?></span></a></li>

                     </ul>
                  </div>
                  <input type="hidden" name="bill_type" id="bill_type" value="<?php echo $_GET['bill_type']?>">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Expense Bill Entry</h4>
                  </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mt-1" id="currentstatus">
                        <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="billentry.php" class="btn btn-primary btn-xs fw-bolder">Add Expense Bill</a>
                        <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                        </div>
                     </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                  <div class="tab-pane fade active in" id="alltab">
                     <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                        <div class="panel-heading">
                           <div class="row">
                              <div class="form-row">
                                 <input type="hidden" id="currentstatus" value="">
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created From:</label>
                                       <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date"/>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created To:</label>
                                       <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="refno">Ref No:</label>
                                       <select name="refno" id="refno" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select refno Name--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `refno` FROM `exp_suplr_bill_entry` ORDER BY refno ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->refno . '">' . $fetch->refno . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="refno">Invoice No:</label>
                                       <select name="invc_no" id="invc_no" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select invc_no--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `invc_no` FROM `exp_suplr_bill_entry` ORDER BY invc_no ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->invc_no . '">' . $fetch->invc_no . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="refno">Invoice Amount:</label>
                                       <select name="total_amount" id="total_amount" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select total_amount--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `total_amount` FROM `exp_suplr_bill_entry` ORDER BY total_amount ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->total_amount . '">' . $fetch->total_amount . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="refno">Supplier:</label>
                                       <select name="suplr_cnct_nm" id="suplr_cnct_nm" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Supplier--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `suplr_cnct_nm` FROM `exp_suplr_bill_entry` ORDER BY suplr_cnct_nm ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->suplr_cnct_nm . '">' . $fetch->suplr_cnct_nm . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Organisation:</label>
                                       <select name="organisation" id="organisation" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Organisation--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT y.`organisation` FROM `prj_organisation` y,`exp_suplr_bill_entry` x WHERE x.`orgid`=y.`id` AND y.`status`='1' Group BY y.`organisation`");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->organisation . '">' . $fetch->organisation . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="fullname">Created By:</label>
                                       <select class="form-control select2" name="fullname" id="fullname"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                          <?php
                                             $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `exp_suplr_bill_entry` x,`mstr_emp` z WHERE x.`created_by`=z.`id` Group BY z.`fullname`");
                                             while ($fetch = mysqli_fetch_object($result)) 
                                             {
                                                 echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="status">Status:</label>
                                       <select name="status" class="form-control select2" id="status"
                                       onChange="load_data('', 0)">
                                             <option value="">Status</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT x.status FROM exp_suplr_bill_entry as x ORDER BY x.status");
                                             while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                             <?php  if($fetchemprs->status == 0 || $fetchemprs->status == 2){
                                                   $status =  "Pending";
                                                   }elseif ($fetchemprs->status == 1 ) {
                                                         $status = "Approved";
                                                   }elseif ($fetchemprs->status == 6) {
                                                         $status = "Reject";
                                                   }elseif($fetchemprs->status == 3){
                                                         $status = "Recheck";
                                                   }elseif($fetchemprs->status == 4){
                                                         $status = "Hold";
                                                   }
                                                ?>

                                             <option value="<?php echo $fetchemprs->status; ?>">
                                                <?php echo $status; ?></option>
                                             <?php } ?>
                                       </select>
                                    </div>
                                 </div>
                                 
                               
                                 <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                    <div class="num_rows">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control" name="payment" id="maxRows" onChange="load_data()">
                                          <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                          <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                          <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                          <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                          <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                       </select>
                                    </div>
                                 </div>
                                 
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <label for="pname">Search:</label>
                                       <div class="form-group input-group ">
                                          <input type="text" name="altbsurch" id="altbsurch" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                          <span class="input-group-btn">
                                             <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                             </button>
                                          </span>
                                       </div>
                                 </div>
                                 <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12 mt-2">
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
                           </div>
                        </div>
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id='pro_id'>
                              <thead>
                                 <tr class="bg-dark">
                                    <th class="text-center" >Sl No.</th>
                                    <th class="text-center" id="refno">Ref No.:-</th>
                                    <th class="text-center" id="invoiceno">Invoice No</th>
                                    <th class="text-center" id="invdate">Invoice Date</th>
                                    <th class="text-center" id="invamnt"> Invoice amount </th>
                                    <th class="text-center" id="supplier">Supplier</th>
                                    <th class="text-center" id="org"> Organisation</th>
                                    <th class="text-center" id="doc">Doc</th>
                                    <th class="text-center" >Created On</th>
                                    <th class="text-center" id="fullname">Created By</th>
                                    <th class="text-center" id="status">Status</th>
                                    <th class="text-center" > Approval Status Details</th>
                                    <th class="text-center" > Operations </th>
                                 </tr>
                              </thead>
                              <?php
                                 if(isset($_GET['bill_type']) && $_GET['bill_type'] == 'approve') {
                                      $result1 = "SELECT x.*, m.`fullname`, y.`organisation` FROM `exp_suplr_bill_entry` x,  `prj_organisation` y,`mstr_emp` m  WHERE x.`status` = '1' AND  x.`created_by`=m.`id` AND y.`id`= x.`orgid` AND x.`created_by`= '" . $sessionid . "'";

                                    } else if($_GET['bill_type'] == 'pending'){
                                       $result1 = "SELECT x.*, m.fullname, y.organisation  FROM `exp_suplr_bill_entry` x LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id` INNER JOIN `prj_organisation` y ON y.`id`= x.`orgid` WHERE (x.status = '2' OR x.status = '0')";

                                    }else if($_GET['bill_type'] == 'reject'){
                                    
                                      $result1 = "SELECT x.*, m.`fullname`, y.`organisation` FROM `exp_suplr_bill_entry` x,  `prj_organisation` y,`mstr_emp` m  WHERE x.`status` = '6' AND x.`created_by`=m.`id` AND y.`id`= x.`orgid` AND x.`created_by`= '" . $sessionid . "'";

                                  

                                    }else if($_GET['bill_type'] == 'hold'){
                                       $result1 = "SELECT x.*, y.`organisation`, d.id as detailsid,e.fullname as fullname,emp.fullname as fullname FROM exp_suplr_bill_entry as x LEFT JOIN exp_suplr_bill_entry_history_table as d on x.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = x.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by LEFT JOIN `prj_organisation` y on y.id = x.orgid WHERE x.status = '4' AND d.created_by ='" . $sessionid . "'";
                                       
                                   }else if($_GET['bill_type'] == 'recheck'){
                                      $result1 ="SELECT x.*, m.fullname, y.organisation FROM `exp_suplr_bill_entry` x INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` INNER JOIN `prj_organisation` y ON y.`id`= x.`orgid` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                    }
                                    else {
                                       $result1 =   "SELECT x.*, m.`fullname`, y.`organisation` FROM `exp_suplr_bill_entry` x,  `prj_organisation` y,`mstr_emp` m  WHERE x.`created_by`=m.`id` AND y.`id`= x.`orgid`";
                                    }
                              ?>
                              <tbody>
                                 
                              </tbody>
                           </table>
                        </div>
                        <div id="rows_count">                                    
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
<?php require_once('../../new_footer.php'); ?>
<script>
   function FilterkeyWord_all_table() {
     // Count td if you want to search on all table instead of specific column
     var count = $('table').children('tbody').children('tr:first-child').children('td').length;
     // Declare variables
     var input, filter, table, tr, td, i;
     input = document.getElementById("altbsurch");
     var input_value = document.getElementById("altbsurch").value;
     filter = input.value.toLowerCase();
     if (input_value != '') {
        var table = document.getElementById("pro_id");
        var tr = table.getElementsByTagName("tr");
        // Loop through all table rows, and hide those who don't match the search query
        for (i = 1; i < tr.length; i++) {
           var flag = 0;
           for (j = 0; j < count; j++) {
              td = tr[i].getElementsByTagName("td")[j];
              if (td) {
                 var td_text = td.innerHTML;
                 if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                   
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
    
   $(document).ready(function(){
       $('#noactive').removeClass("active");
       var tab_link = window.location.href;
    var tab = tab_link.split('=')[1];
    if (tab == 'approve') {
        $('#menu_apprv').addClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');
        sessionStorage.setItem('current_status', 1);

    } else if (tab == 'pending') {
        sessionStorage.setItem('current_status', 0);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').addClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'cancel') {
        sessionStorage.setItem('current_status', 6);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').addClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'recheck') {
        sessionStorage.setItem('current_status', 3);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').addClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'hold') {
        sessionStorage.setItem('current_status', 4);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').addClass('active');
    } else {
        sessionStorage.setItem('current_status', 10);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').addClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    }
       //GET ALL COLUMN NAMES
       let th = $('#pro_id th').map(function (){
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
       function toggleColumn(event){
           let value = event.target.value;
           let status = event.target.checked;
           // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
           if (value == 'all'){
               if (status){
                   $('#pro_id td, #pro_id th').show();
                   $('.table_column_filter .toggles :checkbox').prop('checked', true);
               }else{
                   $('#pro_id td, #pro_id th').hide();
                   $('.table_column_filter .toggles :checkbox').prop('checked', false);
               }
               $('#pro_id td, #pro_id th').toggle(status);
           } else {
               $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
           }
       }
       $form.on('change', toggleColumn);
   });
   $(".table_filtericon").click("on", function(){
       $(".table_column_filter").toggleClass("open");
   });
   
       var menuItems = document.querySelectorAll('.nav.nav-tabs li');
       menuItems.forEach(function (menuItem) {
       menuItem.addEventListener('click', function () {
           // Remove the 'active' class from all menu items
           menuItems.forEach(function (item) {
               item.classList.remove('active');
           });
           // Add the 'active' class to the clicked menu item
           this.classList.add('active');
       });
   });
   
</script>
<script>
      function load_data(current, start){
       var limit = $('#maxRows').val();
   
       $('#pro_id td, #pro_id th').show();
       $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
       var pgNm = "billentry"; 
       var bill_type = $('#bill_type').val();      
       if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
       var query = "<?php echo $result1;?>";
   
      //  alert (query);
       // Search panel section..............
       var fdt = $('#from_date').val();
       var tdt = $('#to_date').val();
       var refno = $('#refno').val();
       var invc_no = $('#invc_no').val();
       var total_amount = $('#total_amount').val();
       var suplr_cnct_nm = $('#suplr_cnct_nm').val();
       var organisation = $('#organisation').val();       
       var fullname = $('#fullname').val();
       var status = $('#status').val();
       var altbsurch = $('#altbsurch').val();  
       var pcount =  "<?php echo $pcount;?>";   
   
       if(fdt!='' && tdt!=''){
         query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
       }
       else if(fdt!=''){
           query += " AND x.`created_on` = '"+fdt+"'";
       }
       else if(tdt!=''){
           query += " AND x.`created_on` = '"+tdt+"'";
       }
       if( refno!=''){
           query += " AND x.`refno` = '"+refno+"'";
       }
       if( invc_no!=''){
           query += " AND x.`invc_no` = '"+invc_no+"'";
       }
       if( total_amount!=''){
           query += " AND x.`total_amount` = '"+total_amount+"'";
       }
       if( suplr_cnct_nm!=''){
           query += " AND x.`suplr_cnct_nm` = '"+suplr_cnct_nm+"'";
       }
       if( organisation!=''){
           query += " AND y.`organisation` = '"+organisation+"'";
       }
       if(fullname!=''){
           query += " AND m.`fullname`= '"+fullname+"'";
       }
       if(status!=''){
           query += " AND x.`status`= '"+status+"'";           
       }
       if (altbsurch != '') {

            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`refno` LIKE '%" + altbsurch + "%' OR x.`invc_no` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR x.`suplr_cnct_nm` LIKE '%" + altbsurch + "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch + "%' )";
         }
       var ascsortfield, ascsortfield, sortby, field = '';
       ascsortfield = $(".asc").attr('id');
       descsortfield = $(".desc").attr('id');
   
       if(ascsortfield){
           sortby = " ASC";
           field = ascsortfield;
       }else if(descsortfield){
           sortby =  " DESC";
           field = descsortfield;
       }else{         
           if(bill_type =="hold"){            
                  sortby = "GROUP BY id DESC"
           }else if(bill_type=="pending"){
                  sortby = "ORDER BY `id` DESC";
           }
           else{
                  sortby = " ORDER BY x.`id` DESC";
           }
           
       }
       if(field=='refno'){     
         query += " ORDER BY x.`refno`";        
      }
      if(field=='invoiceno'){     
         query += " ORDER BY x.`invc_no`";        
      }
      invamnt
      if(field=='invamnt'){     
         query += " ORDER BY x.`total_amount`";        
      }
      if(field=='invdate'){     
         query += " ORDER BY x.`rcdentrydate`";        
      }
      if(field=='supplier'){
         query +="ORDER BY x.suplr_cnct_nm";
      }
      if(field=='org'){
         query +="ORDER BY y.organisation";
      }
      if(field=='doc'){
         query +="ORDER BY x.doc_path";
      }     
      if (field == 'status') {
         query += " ORDER BY x.status";
      }
      if(field=='fullname'){
         query += " ORDER BY m.`fullname`";
      }
     
       query += sortby;
      
      // alert(query);
       $.ajax({
           url:"<?php echo SITE_URL; ?>/basic/expense/panel/get_billentry_data.php",
           method:"POST",                   
           data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,bill_type:bill_type, pcount:pcount},                    
           beforeSend: function() {
               $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
           },                  
           success:function(data)
           {
            // alert(data);
               var obj = jQuery.parseJSON(data);               
               console.log(obj['tbl']);
               $('tbody').html(obj['tbl']);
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
            $('#pro_id th').addClass('sorting');            
         });
         $('#pro_id th').on("click", function(){                 
            if ($(this).hasClass("desc")){
               $('#pro_id th').removeClass('desc');
               $('#pro_id th').removeClass('asc');
               $(this).addClass('asc');
               
            } else{
               $('#pro_id th').removeClass('desc');
               $('#pro_id th').removeClass('asc');
               $(this).addClass('desc'); 
            }
            load_data(); 
         });  
   
</script>
<script>
   var tabtype = "<?php echo isset($_GET['bill_type']) ? $_GET['bill_type'] : ''; ?>";
   if (tabtype == "") {
      tabtype = 'all'
   }

   function tabfunction(val) {
      var tabvalue = val;
      sessionStorage.setItem('current_status', tabvalue);
   }
  function downloadexcel(empid) {
      var from_date = $('#from_date').val();
      var to_date = $('#to_date').val();
      var refno = $('#refno').val();
      var invc_no = $('#invc_no').val();
      var total_amount = $('#total_amount').val();
      var suplr_cnct_nm = $('#suplr_cnct_nm').val();
      var organisation = $('#organisation').val();       
      var fullname = $('#fullname').val();
      var status = $('#status').val();
      var altbsurch = $('#altbsurch').val();
      var tabvalue = sessionStorage.getItem('current_status');
      //   var tabvalue = $('#bill_type').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'all') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
            var tabid = 1;
        }else if (tabvalue == 'pending') {
            var tabid = 0;
        }else if (tabvalue == 'reject') {
            var tabid = 6;
        }else if (tabvalue == 'hold') {
            var tabid = 4;
        }else if (tabvalue == 'recheck') {
            var tabid = 3;
        }else{
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/ExpenseBilllistExcel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&refno=" + refno + "&invc_no=" + invc_no + "&total_amount=" + total_amount + "&suplr_cnct_nm=" + suplr_cnct_nm + "&organisation=" + organisation + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }
   
    function downloadexcel_all(empid) {
      var from_date = $('#from_date').val();
      var to_date = $('#to_date').val();
      var refno = $('#refno').val();
      var invc_no = $('#invc_no').val();
      var total_amount = $('#total_amount').val();
      var suplr_cnct_nm = $('#suplr_cnct_nm').val();
      var organisation = $('#organisation').val();       
      var fullname = $('#fullname').val();
      var status = $('#status').val();
      var altbsurch = $('#altbsurch').val();
      // var tabvalue = sessionStorage.getItem('current_status');
        var tabvalue = $('#bill_type').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'all') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
            var tabid = 1;
        }else if (tabvalue == 'pending') {
            var tabid = 0;
        }else if (tabvalue == 'reject') {
            var tabid = 6;
        }else if (tabvalue == 'hold') {
            var tabid = 4;
        }else if (tabvalue == 'recheck') {
            var tabid = 3;
        }else{
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/ExpenseBilllistExcelAll.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&refno=" + refno + "&invc_no=" + invc_no + "&total_amount=" + total_amount + "&suplr_cnct_nm=" + suplr_cnct_nm + "&organisation=" + organisation + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }
</script>