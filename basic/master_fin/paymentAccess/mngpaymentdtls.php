<?php 
   require_once('../../auth.php'); 
   require_once('../../config.php');
   require_once '../../new_header.php';
   include_once('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
?> 
   <link rel="stylesheet" href="styles/style.css" type="text/css">
   <title>Payment Request Access: Suryam Group</title>
   <div id="page-wrapper">
      <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                  
                     <input type="hidden" name="payment_type" id="payment_type" value="<?php echo $_GET['payment_type']?>">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder text-center">Payment Request Inputer Access</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title p-0">
                        <div class="list_icon text-right mt-1" id="currentstatus">
                        
                        <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="addpaymentAccess.php" class="btn btn-primary btn-xs fw-bolder">Add Payment Request Access</a>
                        <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                        </div>
                     </div>
                  </div>
                  <div class="panel-body p-0">
                     <div class="tab-content">
                        <div class="tab-pane fade active in" id="listing_reqtab">
                           <div class="panel-heading">
                              <div class="row">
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
                                          <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <label for="payment">Payment Request Access:</label>
                                          <select name="payment" id="payment" class="form-control select2">
                                             <option class="w3-opacity" value=""> ---Select payment Name--- </option>
                                             <?php                                            
                                                $result = mysqli_query($con, "SELECT `payment` FROM `fin_payment_access` ORDER BY payment ASC");
                                                
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                   echo '<option value="' . $fetch->payment . '">' . $fetch->payment . '</option>';
                                                }
                                                ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <label for="fullname">Created By:</label>
                                          <select class="form-control select2" name="fullname" id="fullname">
                                             <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                             <?php
                                                $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `fin_payment_access` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`='0' Group BY z.`fullname`");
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
                                          <label for="fullname">Type:</label>
                                          <select class="form-control select2" name="type" id="type">
                                             <option class="w3-opacity" value=""> ---Select Type---  </option>
                                             <option value="0">Normal</option>
                                             <option value="1">Urgent</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                       <div class="text-center">
                                          <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                       <div class="text-center">
                                          <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-4 col-xs-3 mt-2">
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
                                 </div>
                          
                              </div>
                           </div>
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                 <thead>
                                    <tr style="background-color:#ADD8E6;">
                                       <th class="text-center" >Sl No.</th>
                                       <th class="text-center" >Type</th>
                                       <th class="text-center" id="payment">Payment Request Access</th>
                                       <th class="text-center" id="eid">Employees Assigned</th>
                                       <th class="text-center" >Created On</th>
                                       <th class="text-center" id="fullname">Created By</th>
                                       <th class="text-center" > Operations </th>
                                    </tr>
                                 </thead>
                                 <?php
                                 $journalType = $_GET['journal_type'];
                                
                                    if(isset($_GET['payment'])) {
                                       
                                       $result1 = "SELECT x.*, m.fullname FROM `fin_payment_access` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                    }
                                    else {
                                       
                                       $result1 = "SELECT x.*, m.fullname FROM `fin_payment_access` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id`";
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
      </section>
   </div>
   <?php require_once('../../new_footer.php'); ?>
   
   <script>
      $(document).ready(function(){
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
      function load_data(current, start){
         var limit = $('#maxRows').val();
      
         $('#pro_id td, #pro_id th').show();
         $('.table_column_filter .toggles :checkbox').prop('checked', true);
         
         var pgNm = "payment"; 
         var payment_type = $('#payment_type').val();        
         if(start!=""){
            var start= "<?php echo $_SESSION['pgNum'];?>"; 
         }
         var query = "<?php echo $result1;?>";
      
         // Search panel section..............
         var fdt = $('#from_date').val();
         var tdt = $('#to_date').val();
         var payment = $('#payment').val();
         var fullname = $('#fullname').val();
         var type = $('#type').val();
         if(fdt!='' && tdt!=''){
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
         }
         else if(fdt!=''){
            query += " AND x.`created_on` = '"+fdt+"'";
         }
         else if(tdt!=''){
            query += " AND x.`created_on` = '"+tdt+"'";
         }
         if( payment!=''){
            query += " AND x.`payment` = '"+payment+"'";
         }
         if(fullname!=''){
            query += " AND m.`fullname`= '"+fullname+"'";
         }
         if(type!=''){
            query += " AND x.`type`= '"+type+"'";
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
                     sortby = " ORDER BY x.`id` DESC";
            
         }
         if(field=='payment'){     
            query += " ORDER BY x.`organisation`";        
         }
         if(field=='eid'){
            query +="ORDER BY x.cin_no";
         }
         if(field=='fullname'){
            query += " ORDER BY x.`created_by`";
         }
         query += sortby;            
         $.ajax({
            url:"get_table_data.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,payment_type:payment_type},                    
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
      
   </script>
   <script>
   function downloadexcel(empid) {
         var from_date = $('#from_date').val();
         var to_date = $('#to_date').val();
         var payment = $('#payment').val();
         var fullname = $('#fullname').val();
         var tabvalue = $('#payment_type').val();
         var empid = empid;         
         var tabid = tabvalue;         
         window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/paymentAccess/mngpaymentdtls_download_excel.php?id=" + "&from_date=" + from_date + "&to_date=" + to_date + "&payment=" + payment + "&fullname=" + fullname + "&empid=" + empid);
      }
   </script>