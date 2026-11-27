<?php 
   require_once('../../auth.php'); 
   require_once('../../config.php');
   include('mng_loc_count_fuction.php'); 
   include_once('../../approvalmatrixfunction.php');
   require_once '../../new_header.php';
   include_once('../../workflownotif.php');
   ?> 
   <link rel="stylesheet" href="styles/style.css" type="text/css">
   <title>Cheque Request: Suryam Group</title>
   <style>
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
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $maintable = "chq_rqentry";
   $histrytable = "chq_rqentry_aprvl";
   $status = "aprvl_status";
   $stage = "stage_no";
   $created_by = "created_by";
   $url = "finance/chequeProcessing/cheqrequestlist.php";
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
                           <a href="cheqrequestlist.php?cheque_type=all" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = countAllRecords($con); ?></span> </a> 
                        </li>
                        <li><a href="cheqrequestlist.php?cheque_type=approve"  onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkmanagecount($con, $sessionid, '1'); ?></span></a></li>

                        <li><a href="cheqrequestlist.php?cheque_type=pending"  onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>

                        <li><a href="cheqrequestlist.php?cheque_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  checkmanagecount($con, $sessionid, '6'); ?></span></a></li>

                        <li><a href="cheqrequestlist.php?cheque_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = checkmanageholdcount($con, $sessionid, '4'); ?></span></a></li>

                        <li><a href="cheqrequestlist.php?cheque_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  checkmanagecount($con, $sessionid, '3'); ?></span></a></li>

                     </ul>
                  </div>
                  <input type="hidden" name="cheque_type" id="cheque_type" value="<?php echo $_GET['cheque_type']?>">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Cheque Request List</h4>
                  </div>
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mt-1" id="current_status">
                       <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                       <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                       <a href="cheqrequestentry.php" class="btn btn-primary btn-xs fw-bolder">Add Cheque Request</a>
                       <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                  <div class="tab-pane fade active in" id="alltab">
                     <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                        <div class="panel-heading">
                           <div class="form-row">
                              <input type="hidden" id="current_status" value="">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created From:</label>
                                       <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date"/>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created To:</label>
                                       <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Cheque Request Number:</label>
                                       <select name="chquniqnm" id="chquniqnm" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Cheque Request Number--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `chquniqnm` FROM `chq_rqentry` ORDER BY chquniqnm ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->chquniqnm . '">' . $fetch->chquniqnm . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Purpose:</label>
                                       <select name="propstyp" id="propstyp" class="form-control select2" onChange="load_data('', 0)">
                                             <option class="w3-opacity" value=""> ---Purpose--- </option>
                                             <?php
                                             $result = mysqli_query($con, "SELECT `propstyp`,`prpsnm` FROM `chq_rqentry` GROUP BY propstyp, prpsnm ASC");

                                             while ($fetch = mysqli_fetch_object($result)) {
                                                if ($fetch->propstyp == '1') {
                                                   echo '<option value="' . $fetch->propstyp . '">SUPPLY</option>';
                                                } else {
                                                   if ($fetch->prpsnm == 0) {
                                                         echo '<option value="' . $fetch->prpsnm . '">OTHERS(SPECIFY DETAILS)</option>';
                                                   } else if ($fetch->prpsnm == 2) {
                                                         echo '<option value="' . $fetch->prpsnm . '">Insurance</option>';
                                                   } else if ($fetch->prpsnm == 3) {
                                                         echo '<option value="' . $fetch->prpsnm . '">Finance</option>';
                                                   } else if ($fetch->prpsnm == 4) {
                                                         echo '<option value="' . $fetch->prpsnm . '">New account Opening</option>';
                                                   } else if ($fetch->prpsnm == 5) {
                                                         echo '<option value="' . $fetch->prpsnm . '">For Unsecured Loan</option>';
                                                   } else if ($fetch->prpsnm == 6) {
                                                         echo '<option value="' . $fetch->prpsnm . '">DD</option>';
                                                   } else if ($fetch->prpsnm == 7) {
                                                         echo '<option value="' . $fetch->prpsnm . '">FD</option>';
                                                   } else if ($fetch->prpsnm == 8) {
                                                         echo '<option value="' . $fetch->prpsnm . '">Vendor</option>';
                                                   } else if ($fetch->prpsnm == 9) {
                                                         echo '<option value="' . $fetch->prpsnm . '">Transporter</option>';
                                                   } else if ($fetch->prpsnm == 10) {
                                                         echo '<option value="' . $fetch->prpsnm . '">Employee</option>';
                                                   }
                                                }
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>


                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="project">Project:</label>
                                       <select name="pname" id="pname" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Project--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT z.`pname`,z.`id` FROM `chq_rqentry` x,`prj_project` z WHERE x.`prjct`=z.`id`  Group BY z.`pname`");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Party Name:</label>
                                       <select name="prtyother" id="prtyother" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Party Name--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `prtyother` FROM `chq_rqentry` GROUP BY prtyother ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->prtyother . '">' . $fetch->prtyother . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Cheque Type:</label>
                                       <select name="chqtyp" id="chqtyp" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Cheque Type--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `chqtyp` FROM `chq_rqentry` GROUP BY chqtyp ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->chqtyp . '">' . $fetch->chqtyp . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="organisation">Amount:</label>
                                       <select name="amount" id="amount" class="form-control select2"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Amount--- </option>
                                          <?php                                            
                                             $result = mysqli_query($con, "SELECT `amount` FROM `chq_rqentry` ORDER BY amount ASC");
                                             
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->amount . '">' . $fetch->amount . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="fullname">Created By:</label>
                                       <select class="form-control select2" name="fullname" id="fullname"  onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                          <?php
                                             $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `chq_rqentry` x,`mstr_emp` z WHERE x.`enteredby`=z.`id`  Group BY z.`fullname`");
                                             while ($fetch = mysqli_fetch_object($result)) 
                                             {
                                                 echo '<option value="' . $fetch->enteredby. '">' . $fetch->fullname . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                
                                 <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="status">Status:</label>
                                       <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                             <option value="">Status</option>
                                             <?php
                                             $fetchemp = mysqli_query($con, "SELECT DISTINCT x.aprvl_status FROM chq_rqentry as x ORDER BY x.aprvl_status");
                                             while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                $status = '';
                                                switch ($fetchemprs->aprvl_status) {
                                                   case 0:
                                                   case 2:
                                                         $status = "Pending";
                                                         break;
                                                   case 1:
                                                         $status = "Approved";
                                                         break;
                                                   case 6:
                                                         $status = "Reject";
                                                         break;
                                                   case 3:
                                                         $status = "Recheck";
                                                         break;
                                                   case 4:
                                                         $status = "Hold";
                                                         break;
                                                   default:
                                                         $status = "Unknown";
                                                }
                                             ?>
                                                <option value="<?php echo $fetchemprs->aprvl_status; ?>"><?php echo $status; ?></option>
                                             <?php } ?>
                                       </select>
                                    </div>
                                 </div>

                               
                                 <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                    <div class="text-center">
                                       <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                    <div class="num_rows">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                                 <div class="col-lg-12 col-md-9 col-sm-4 col-xs-12 mt-2">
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
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id='pro_id'>
                              <thead>
                                 <tr class="bg-dark">
                                 <th class="text-center" >Sl No.</th>
                                    <th class="text-center" id="date">Date</th>
                                    <th class="text-center" id="chqreno">Cheque Request Number</th>
                                    <th class="text-center" id="prpse">Purpose</th>
                                    <th class="text-center" id="prject"> Project</th>
                                    <th class="text-center" id="partyname">Party Name</th>
                                    <th class="text-center" id="chqtype">Cheque Type</th>
                                    <th class="text-center" id="amnt">Amount</th>
                                    <th class="text-center" id="crtdon">Created On</th>
                                    <th class="text-center" id="crtdby">Created By</th>
                                    <th class="text-center" id="stats">Status</th>
                                    <th class="text-center" id="aprvlsts"> Approval Status Details</th>
                                    <th class="text-center"> Operations </th>
                                 </tr>
                              </thead>
                              <?php
                                 if(isset($_GET['cheque_type']) && $_GET['cheque_type'] == 'approve') {
                                    $result1 = "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                 } else if($_GET['cheque_type'] == 'pending'){
                                    $result1 = "SELECT x.*, m.fullname  FROM `chq_rqentry` x LEFT JOIN `mstr_emp` m ON x.enteredby = m.id WHERE (x.aprvl_status = '2' OR x.aprvl_status = '0')";
                                 }else if($_GET['cheque_type'] == 'reject'){
                                   $result1 = "SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`aprvl_status` = '6' AND x.`enteredby`= '" . $sessionid . "' ";
                                 }else if($_GET['cheque_type'] == 'hold'){
                                    $result1 = "SELECT x.*,d.id as detailsid,e.fullname as fullname,emp.fullname as fullname FROM chq_rqentry as x LEFT JOIN chq_rqentry_aprvl as d on x.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = x.enteredby LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE x.aprvl_status = '4' AND d.created_by ='" . $sessionid . "'";
                                }else if($_GET['cheque_type'] == 'recheck'){
                                   $result1 ="SELECT x.*, m.fullname FROM `chq_rqentry` x INNER JOIN `mstr_emp` m ON x.`enteredby` = m.`id` WHERE x.`aprvl_status` = '3' AND x.`enteredby`= '" . $sessionid . "' ";
                                 }
                                 else {
                                   
                                    $result1 = "SELECT x.*,m.`fullname` FROM `chq_rqentry` x,`mstr_emp` m WHERE x.`enteredby` = m.`id`";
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
      
       var pgNm = "chequerequest"; 
       var cheque_type = $('#cheque_type').val();        
       if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
       var query = "<?php echo $result1;?>";
   
       // Search panel section..............
       var fdt = $('#from_date').val();
       var tdt = $('#to_date').val();
       var chquniqnm = $('#chquniqnm').val();      
       var propstyp = $('#propstyp').val();       
       var pname = $('#pname').val();       
       var prtyother = $('#prtyother').val();
       var chqtyp = $('#chqtyp').val();
       var amount = $('#amount').val();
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
       if( chquniqnm!=''){
           query += " AND x.`chquniqnm` = '"+chquniqnm+"'";
       }
       if (propstyp != '') {
         query += " AND x.`prpsnm` = '" + propstyp + "'";
      }
       if( pname!=''){
           query += " AND x.`prjct` = '"+pname+"'";
       }
       if( prtyother!=''){
           query += " AND x.`prtyother` = '"+prtyother+"'";
       }
       if( chqtyp!=''){
           query += " AND x.`chqtyp` = '"+chqtyp+"'";
       }
       if( amount!=''){
           query += " AND x.`amount` = '"+amount+"'";
       }
       
       if(fullname!=''){
           query += " AND x.`enteredby`= '"+fullname+"'";
       }
     
       if(status!=''){
           query += " AND x.`aprvl_status`= '"+status+"'";           
       }                                                
       if (altbsurch != '') {
         query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR x.`chquniqnm` LIKE '%" + altbsurch + "%' OR x.`prjct` LIKE '%" + altbsurch + "%' OR x.`prtyother` LIKE '%" + altbsurch + "%' OR x.`amount` LIKE '%" + altbsurch + "%' OR x.`chqtyp` LIKE '%" + altbsurch + "%' OR x.`prpsnm` LIKE '%" + altbsurch + "%' OR x.`aprvl_status` LIKE '%" + altbsurch + "%' OR x.`enteredby` LIKE '%" + altbsurch + "%')";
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
           if(cheque_type =="hold"){            
                  sortby = "GROUP BY id DESC"
           }else if(cheque_type=="pending"){
                  sortby = "ORDER BY `id` DESC";
           }
           else{
                  sortby = " ORDER BY x.`id` DESC";
           }
           
       }
      if(field=='date'){     
         query += " ORDER BY x.`entrydate`";        
      }
      if(field=='chqreno'){     
         query += " ORDER BY x.`chquniqnm`";        
      }
      if(field=='prpse'){     
         query += " ORDER BY x.`prpsnm`";        
      }
      if(field=='prject'){     
         query += " ORDER BY x.`prjct`";        
      }
      if(field=='partyname'){     
         query += " ORDER BY x.`prtynm`";        
      }
     
      if(field=='chqtype'){
         query +="ORDER BY x.chqtyp";
      }  
      
      if(field=='amnt'){
         query +="ORDER BY x.amount";
      }
      if(field=='crtdon'){
         query +="ORDER BY x.created_on";
      } 
      if(field=='crtdby'){
         query +="ORDER BY x.enteredby";
      } 
      
      if (field == 'stats') {
         query += " ORDER BY x.aprvl_status";
      }
      if(field=='aprvlsts'){
         query += " ORDER BY x.`aprvl_status`";
      }
     
       query += sortby;
      // alert(query);
       $.ajax({
           url:"get_table_data.php",
           method:"POST",                   
           data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,cheque_type:cheque_type, pcount:pcount},                    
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
   function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
   }
  function downloadexcel(empid) {
      var from_date = $('#from_date').val();
      var to_date = $('#to_date').val();
      var chquniqnm = $('#chquniqnm').val();      
      var propstyp = $('#propstyp').val();       
      var pname = $('#pname').val();       
      var prtyother = $('#prtyother').val();
      var chqtyp = $('#chqtyp').val();
      var amount = $('#amount').val();
      var fullname = $('#fullname').val();       
      var status = $('#status').val();
      var altbsurch = $('#altbsurch').val(); 
      var tabvalue = $('#cheque_type').val();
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/chequeProcessing/cheqrequestlist_downlaod_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&chquniqnm=" + chquniqnm + "&pname=" + pname + "&prtyother=" + prtyother + "&chqtyp=" + chqtyp + "&amount=" + amount + "&fullname=" + fullname + "&propstyp=" + propstyp + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }
   
    function downloadexcel_all(empid) {
      var from_date = $('#from_date').val();
      var to_date = $('#to_date').val();
      var chquniqnm = $('#chquniqnm').val();      
      var propstyp = $('#propstyp').val();       
      var pname = $('#pname').val();       
      var prtyother = $('#prtyother').val();
      var chqtyp = $('#chqtyp').val();
      var amount = $('#amount').val();
      var fullname = $('#fullname').val();       
      var status = $('#status').val();
      var altbsurch = $('#altbsurch').val(); 
        var tabvalue = $('#cheque_type').val();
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/chequeProcessing/cheqrequestlist_downlaod_excel_all.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&chquniqnm=" + chquniqnm + "&pname=" + pname + "&prtyother=" + prtyother + "&chqtyp=" + chqtyp + "&amount=" + amount + "&fullname=" + fullname + "&propstyp=" + propstyp +  "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
    }
</script>