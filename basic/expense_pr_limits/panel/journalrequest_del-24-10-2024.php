<?php 
   require_once('../../auth.php'); 
   require_once('../../config.php');  
   include_once('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   require_once '../../new_header.php';
?> 
   <title>Expense: Suryam Group</title>
   <style type="text/css">
         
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
<?php
   $sessionid = $_SESSION['ERP_SESS_ID'];    
?>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 container">
                    
                  </div>
                  <input type="hidden" name="journal_type" id="journal_type" value="<?php echo $_POST['journal_type']?>">
                 
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder text-center">Journal Approval List</h4>
                  </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>    
                              </div>
                     </div>
               </div>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade active in" id="alltab">
                        <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                           <div class="panel-heading">                           
                              <div class="form-row">
                                 <input type="hidden" id="currentstatus" value="">
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created From:</label>
                                       <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="pname">Created To:</label>
                                       <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)"/>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="rqst_fr">Request For:</label>
                                       <select name="rqst_fr" id="rqst_fr" class="form-control select2" onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select  Name--- </option>
                                          <?php                                            
                                              $result = mysqli_query($con,"SELECT x.`id`,x.`employee_name`,  a.`fullname` from `exp_journal_entry` x, `mstr_emp` a where x.`employee_name`=a.`id`  AND a.`status`='1' Group BY a.`fullname`");
                                             while ($fetch = mysqli_fetch_object($result)) {
                                                 echo '<option value="' . $fetch->employee_name . '">' . $fetch->fullname . '</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="rqst_by">Request By:</label>
                                       <select class="form-control select2" name="rqst_by" id="rqst_by" onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                          <?php
                                             $result =  mysqli_query($con, "SELECT x.`id`,x.`employee_name`,  a.`fullname` from `exp_journal_entry` x, `mstr_emp` a where x.`employee_name`=a.`id` AND x.`status`='1' Group BY a.`fullname`");
                                             while ($fetch = mysqli_fetch_object($result)) 
                                             {
                                                echo '<option value="'.$fetch->employee_name.'">'. $fetch->fullname.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="req_no">Ref. No.</label>
                                       <select class="form-control select2" name="req_no" id="req_no" onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Ref No---  </option>
                                          <?php
                                             $result =  mysqli_query($con,"SELECT ref_no 
                                             FROM exp_journal_entry WHERE `status` = '1'
                                             ORDER BY id DESC");
                                             while ($fetch = mysqli_fetch_object($result)) 
                                             {
                                                echo '<option value="'.$fetch->ref_no.'">'. $fetch->ref_no.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>

                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="shtno">Exp Sheet No.</label>
                                       <select class="form-control select2" name="shtno" id="shtno" onChange="load_data('', 0)">
                                          <option class="w3-opacity" value=""> ---Select Sheet  No---  </option>
                                          <?php
                                             $result =  mysqli_query($con,"SELECT shtno 
                                             FROM exp_journal_entry WHERE `status` = '1'
                                             ORDER BY id DESC");
                                             while ($fetch = mysqli_fetch_object($result)) 
                                             {
                                                echo '<option value="'.$fetch->shtno.'">'. $fetch->shtno.'</option>';
                                             }
                                             ?>
                                       </select>
                                    </div>
                                 </div>
                                 
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <label for="tamnt">Total amount</label>
                                       <input type="text" class="form-control" id="searchTamnt"
                                          name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0)">

                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                    <div class="text-center">
                                       <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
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
                                 <div class="col-lg-6 col-md-9 col-sm-4 col-xs-12 mt-2">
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
                                    <th class="text-center" id="slno">Sl No.</th>
                                    <th class="text-center" id="req_nos">Ref No.</th>
                                    <th class="text-center" id="exp_dates">Expense Date</th>
                                    <th class="text-center" id="exp_nos">Expense Sheet Number.</th>                                    
                                    <th class="text-center" id="rqst_frs">Expense for.</th>
                                    <th class="text-center" id="total_amounts">Total amount</th>
                                    <th class="text-center" id="rqst_bys">Created By.</th>
                                    <th class="text-center">Created On</th>
                                    <th class="text-center" id="status">Status Details</th>
                                    <th class="text-center">Operation</th>
                                 </tr>
                              </thead>
                              <?php
                                 $response = array();
                                 $adtn='';                                 
                                 $commempid = array("536");   // Commercial Dept Approval IDs
                                 if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                                 $adtn=" OR ( x.`organisation`!='5' AND yy.`depthd_status`='1' AND yy.`comm_emp_status`='0')";
                                 }
                                 
                                
                                 $result1 = "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y,`exp_journal_approval` yy WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.`is_new`='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.`aprvl_stg`='0' AND z.`emp_type`='0' AND z.`prj_co`='$sessionid') OR ( y.`aprvl_stg`='1' AND z.`emp_type`='0' AND z.`dept_head`=$sessionid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$sessionid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$sessionid) OR (x.`organisation`!='5' AND y.`aprvl_stg`='2')) Group BY x.`id` UNION SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y,`exp_journal_approval` yy WHERE (x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND x.`is_new`='0' AND z.`status`='1' AND x.`id`= yy.`journal_id` AND ( ( yy.`pro_co_status`='0' AND $sessionid=z.`prj_co` AND z.`emp_type`='0') or ( yy.`depthd_status`='0' AND yy.`pro_co_status`='1' AND $sessionid=z.`dept_head` AND z.`emp_type`='0' ) or ( yy.`depthd_status`='0' AND $sessionid=z.`dept_head` AND z.`emp_type`='1') ".$adtn." )) Group BY x.`id`";
                              ?>
                              
                              <tbody>
                              </tbody>
                           </table>
                        </div>
                        <div id="rows_count"></div> 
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
   // Table column filter dynamic             
   $(document).ready(function () {   
         //GET ALL COLUMN NAMES
      let th = $('#pro_id th').map(function () {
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
            $('#pro_id td, #pro_id th').show(); 
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
         } else {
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
</script>
<script type="text/javascript">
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

   document.getElementById('searchTamnt').addEventListener('input', function() {
    // Get the search value
    var searchValue = this.value.toLowerCase();
    // Get all options in the select dropdown
    var options = document.getElementById('tamnt').options;
    // Iterate through each option and hide/show based on the search value
    for (var i = 0; i < options.length; i++) {
        var optionText = options[i].text.toLowerCase();
        var optionValue = options[i].value.toLowerCase();
        var option = options[i];
        if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    }
});

$(document).ready(function() {      
        $('#searchTamnt').on('input', function() {
            var searchValue = $(this).val().toLowerCase();

            // Iterate through each row in the table with ID pro_id
            $('#pro_id tbody tr').each(function() {
                // Assuming the total amount is in the 5th column (index 4)
                var totalAmount = $(this).find('td:eq(5)').text().toLowerCase();

                // Show or hide the row based on the search value
                if (totalAmount.includes(searchValue)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });  
        });
    });
</script>
<script>
      function load_data(current, start){
       var limit = $('#maxRows').val();   
       $('#pro_id td, #pro_id th').show();
       $('.table_column_filter .toggles :checkbox').prop('checked', true);      
       var pgNm = "reqforme"; 
       var journal_type = $('#journal_type').val();          
       if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
       var query = "<?php echo $result1;?>";    
         // alert (query);        
       // Search panel section..............
       var fdt = $('#from_date').val();     
       var tdt = $('#to_date').val();         
       var rqst_fr = $('#rqst_fr').val();       
       var rqst_by = $('#rqst_by').val();       
       var req_no = $('#req_no').val();       
       var shtno = $('#shtno').val();
       var altbsurch = $('#altbsurch').val(); 
       var total_amount =  $('#searchTamnt').val();
       if(fdt!='' && tdt!=''){
         query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
       }
       else if(fdt!=''){
           query += " AND `x.created_on` = '"+fdt+"'";
       }
       else if(tdt!=''){
           query += " AND `x.created_on` = '"+tdt+"'";
       }
       if( rqst_fr!=''){
           query += " AND x.`employee_name` = '"+rqst_fr+"'";
         //   alert (query);
       }      
       if( rqst_by!=''){
           query += " AND x.`entered_by` = '"+rqst_by+"'";
       }
       if( req_no!=''){
           query += " AND x.`ref_no` = '"+req_no+"'";          
       }  
       if( shtno!=''){
           query += " AND x.`shtno` = '"+shtno+"'";
       }  
       if (total_amount != '') {
         query += " AND x.`total_amount` = '" + total_amount + "'";
       }

      if (altbsurch != '') {
         query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch + "%' OR x.`shtno` LIKE '%" + altbsurch +
         "%' OR x.`employee_name` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR x. `entered_by` LIKE '%" + altbsurch + "%' OR x.`ref_no` LIKE '%" + altbsurch +"%' )";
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
           if(journal_type =="hold"){            
                  sortby = "GROUP BY id DESC"
           }else if(journal_type=="pending"){
                  sortby = "ORDER BY `id` DESC";
           }
           else{
                  sortby = "ORDER BY `id` DESC";
           }        
       }
       if(field =='slno'){
         query += " ORDER BY `id`";   
       }
       if(field =='req_nos'){
         query += " ORDER BY `ref_no`";   
       }
       if(field =='exp_dates'){
         query += " ORDER BY `dt`";   
       }
       if(field =='exp_nos'){
         query += " ORDER BY `shtno`";   
       }
       if(field =='rqst_frs'){
         query += " ORDER BY `employee_name`";   
       }
       if(field =='total_amounts'){
         query += " ORDER BY `total_amount`";   
       }
       if(field =='rqst_bys'){
         query += " ORDER BY `entered_by`";   
       }
       if (field == 'statuss') {
         query += " ORDER BY status";
      }
       query += sortby;       
       $.ajax({
           url:"<?php echo SITE_URL; ?>/basic/expense/panel/journal_expense_approval.php",
           method:"POST",                   
           data:{query:query,page:current,limit:limit,pageName:pgNm,start:start, journal_type:journal_type},                    
           beforeSend: function() {
               $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
           },                  
           success:function(data)
           {   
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
         //  live search of total amount 
         $('#searchTamnt').on('input', function() {
            var searchValue = $(this).val().toLowerCase();
            $('#pro_id tbody tr').each(function() {
               var totalAmount = $(this).find('td:eq(5)').text().toLowerCase();
               if (totalAmount.includes(searchValue)) {
                     $(this).show();
               } else {
                     $(this).hide();
               }
            });
         }); 
</script>
<script>
   var tabtype = "<?php echo isset($_GET['journal_type']) ? $_GET['journal_type'] : ''; ?>";
    if(tabtype==""){tabtype='all'}
    function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }
      function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#req_no').val();
        var rqst_fr = $('#rqst_fr').val();       
        var rqst_by = $('#rqst_by').val();
        var shtno = $('#shtno').val();
        var altbsurch = $('#altbsurch').val();    
        var total_amount =  $('#searchTamnt').val();
        var tabvalue = $('#journal_type').val();
        var empid = empid;   
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journalExpenseApprovalExcel.php?id=" + "&from_date=" + from_date + "&to_date=" + to_date + "&req_no=" + req_no +  "&rqst_fr=" + rqst_fr + "&shtno=" + shtno + "&rqst_by=" + rqst_by + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&empid=" + empid);
      }
   
      function downloadexcel_all(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#req_no').val();
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var shtno = $('#shtno').val();
        var altbsurch = $('#altbsurch').val();    
        var total_amount =  $('#searchTamnt').val();
        var tabvalue = $('#journal_type').val();
        var empid = empid; 
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'approval') {
            var tabid = 1;
        }else if (tabvalue == 'pending') {
            var tabid = 0;
        }else if (tabvalue == 'cancel') {
            var tabid = 2;
        }else if (tabvalue == 'recheck') {
            var tabid = 3;
        }else{
            var tabid = tabvalue;
        }          
        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journalExpenseApprovalAll.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&req_no=" + req_no +  "&rqst_fr=" + rqst_fr + "&shtno=" + shtno + "&rqst_by=" + rqst_by + "&altbsurch=" + altbsurch + "&searchTamnt=" + total_amount + "&empid=" + empid);
      }
</script>