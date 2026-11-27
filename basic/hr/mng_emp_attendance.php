<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<title>Attendance Calculation Sheet : Suryam Group</title>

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
   .table_column_filter {
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   position: absolute;
   z-index: 9999;
   display: none;
   }
   .table_column_filter.open {
   display: block;
   }
   /*table th,
   table td {
   white-space: nowrap;
   }*/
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
   table th.actv,
   table td.actv {
   display: table-cell;
   white-space: nowrap;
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
   position: relative;
   display: inline-block;
   }
   .dropdown-filter-icon:hover {
   cursor: pointer;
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
   box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
   z-index: 1;
   padding-bottom: 5px;
   padding-top: 5px;
   padding-right: 5px;
   padding-left: 5px;
   top: 26px;
   }
   .dropdown-filter-content div {
   margin-top: 5px;
   margin-left: 5px;
   margin-right: 5px;
   margin-bottom: 5px;
   }
   .dropdown-filter-content div.dropdown-filter-search {
   margin-bottom: 10px;
   margin-top: 10px;
   }
   .dropdown-filter-content div.dropdown-filter-sort {
   padding-top: 5px;
   padding-bottom: 5px;
   }
   .dropdown-filter-content div.dropdown-filter-sort:hover {
   background-color: #e1e5e7;
   cursor: pointer;
   }
   .dropdown-filter-content div.dropdown-filter-sort span {
   margin-right: 5px;
   margin-left: 5px;
   margin-top: 5px;
   margin-bottom: 5px;
   color: #000000;
   }
   .pagination1>li {
   float: left;
   list-style-type: none;
   cursor: pointer;
   }
   
   /*table sticky Deenabandhu*/
   table thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        table thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
     /*table sticky End*/
        .pagination1>span>a{
                    position:relative;
                    float:left;
                    padding:6px 12px;
                    margin-left:-1px;
                    line-height:1.42857143;
                    color:#337ab7;
                    text-decoration:none;
                    background-color:#fff;
                    border:1px solid #ddd;
                    cursor: pointer;
                }
                .pagination1>span>a:focus,.pagination1>span>a:hover{
                    color:#23527c;
                    background-color:#eee;
                    border-color:#ddd
                }
                .pagination1>span>a.active,.pagination1>span>a.active:focus,.pagination1>span>a.active:hover{
                    z-index:2;
                    color:#fff;
                    cursor:default;
                    background-color:#337ab7;
                    border-color:#337ab7
                }
</style>


<div id="page-wrapper">
   <section class="top-sec">
   <form name="search" method="post" action="">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
         
            
           <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              <?php $result1_qry = mysqli_query($con, "SELECT `id` FROM `hr_mnuf_attendance_processing`");
                              $cnt_res1 =mysqli_num_rows($result1_qry);



                              

        $result2_qry = mysqli_query($con, "SELECT `id` FROM `hr_mnuf_attendance_processing` WHERE `status_action` IN ('2','0')");
        $cnt_res2 =mysqli_num_rows($result2_qry);
     


        $result3_qry = mysqli_query($con, "SELECT `id` FROM `hr_mnuf_attendance_processing` WHERE `status_action` = '1'");
        $cnt_res3 =mysqli_num_rows($result3_qry);

         
           


                     $result4_qry = mysqli_query($con,"SELECT `id` FROM `hr_mnuf_attendance_processing` WHERE `status_action` = '3'");
                     $cnt_res4 =mysqli_num_rows($result4_qry);

                     
                  
                              ?>
                                <ul class="nav nav-tabs" id="tab">
                                    
                                    <li class="active">
                                        <a id="#tab_default1" data-id="1" href="javascript:void(0)"> ALL <span class="badge"><?php echo $cnt_res1;?></a>
                                    </li>
                                    <li>
                                        <a id="#tab_default2" data-id="2" href="javascript:void(0)"> PENDING <span class="badge"><?php echo $cnt_res2;?></a>
                                    </li>
                                    <li>
                                        <a id="#tab_default3" data-id="3" href="javascript:void(0)"> APPROVED <span class="badge"><?php echo $cnt_res3;?></a>
                                    </li>
                                    <li>
                                        <a id="#tab_default4" data-id="4" href="javascript:void(0)"> RECHECKED <span class="badge"><?php echo $cnt_res4;?></a>
                                    </li>
                                    
                      
                   
                      <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                                </ul>
                                
                             </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Attendance Calculation Sheet</h5>
                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right m-1">
                                   <!--<button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_poflwdownld_reprt.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                   <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                       data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                          class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button> -->
                                          <a href="raiseempattendance.php" class="btn btn-primary btn-xs fw-bolder">RAISE</a>                                   
                                </div>
                                
                             </div>
                          </div>
      <div class="panel-body p-0">
                     <div class="panel-heading">
                               
                  <div class="form-row">
                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1">
                                           <select name="location" id="location" class="form-control">
                                              <option value="">Select Location</option>
                                                       <?php $fetchloc = mysqli_query($con,"SELECT `id`, `lname` FROM `hr_location` WHERE `status`='1' AND `loc_type` = 'office'"); 
                                                            while($fetchlocrs = mysqli_fetch_object($fetchloc))
                                                            { ?>
                                                            <option value="<?php echo $fetchlocrs->id; ?>" ><?php echo $fetchlocrs->lname; ?></option>
                                                           <?php } ?>
                                           </select>
                                        </div>
                                    </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                   
                                    <div class="form-group mb-1">
                                                   
                                                       <div class='input-group date' id='datetimepicker5'>
                                                           <input type="text" name="year" id="yearid" class="form-control" placeholder="Year">
                                                           <span class="input-group-addon">
                                                            <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                                           </span>
                                                      </div> 
                                              </div>
                                               </div>
                                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                              <div class="form-group mb-1">
                                                    
                                                      
                                                        <div class='input-group date' id='datetimepicker6'>
                                                            <input type="text" name="month" id="monthid" class="form-control" placeholder="Month">
                                                            <span class="input-group-addon">
                                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                                            </span>
                                                        </div> 
                                             </div>
                                                  </div>
                                       
                                       
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group">
                                        <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group">
                                        <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                                          </div>
                                       </div> 
                                       
                                       <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                <div class="text-center">
                                    <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                </div>

                                </div> 
                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
        >
                                                        <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                        <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                        <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                        <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                        <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                        
                                                    </select>
                                          </div>
                                       </div>
                           <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       
                                       <div class="col-lg-10 col-md-2 col-sm-2 col-xs-4">
                                          <div class="pull-right">
                                              <a class="btn btn-bitbucket pull-left mr-2" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                    
               
               
            
            
               </form>
           
            <!-- /.panel-heading -->
            <div class="panel-body p-0">
               <div class="tab-content">
                  <div class="tab-pane fade in active" id="tab_default1">
               <div class="table-responsive w-100">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id1'>
                     <thead>
                        <tr class="bg-dark">
                           <th class="sorting" id="id">Sl.No.</th>
                           <th class= "sorting" id="year">YEAR</th>
                           <th class="sorting" id="month">MONTH</th>
                           <th class="sorting" id="date">DATE</th>
                           <th class="sorting" id="loc">LOCATION</th>
                           <th>NO. OF EMPLOYEES</th>
                           <th>DUTY TIME</th>
                           <th>OT TIME</th>
                           <th>SHIFT COVERED</th>
                           <th>PENDING WITH</th>
                           <th>REMARK</th>
                           <th class="sorting" id="status">STATUS</th>
                           <th class="sorting">OPERATIONS</th>
                        </tr>
                     </thead>
                     <tbody id="homePageView1">
                        <?php
                           $result1 = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id`";
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <div class="tab-pane fade" id="tab_default2">
               <div class="table-responsive w-100">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id2'>
                     <thead>
                        <tr class="bg-dark">
                           <th class="sorting" id="id">Sl.No.</th>
                           <th class= "sorting" id="year">YEAR</th>
                           <th class="sorting" id="month">MONTH</th>
                           <th class="sorting" id="date">DATE</th>
                           <th class="sorting" id="loc">LOCATION</th>
                           <th>NO. OF EMPLOYEES</th>
                           <th>DUTY TIME</th>
                           <th>OT TIME</th>
                           <th>SHIFT COVERED</th>                                      
                           <th>PENDING WITH</th>
                           <th>REMARK</th>
                           <th class="sorting" id="status">STATUS</th>
                           <th class="sorting">OPERATIONS</th>
                        </tr>
                     </thead>
                     <tbody id="homePageView2">
                        <?php
                           $result2 = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id` AND `status_action` IN ('2','0')";
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <div class="tab-pane fade" id="tab_default3">
               <div class="table-responsive w-100">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id3'>
                     <thead>
                        <tr class="bg-dark">
                           <th class="sorting" id="id">Sl.No.</th>
                           <th class= "sorting" id="year">YEAR</th>
                           <th class="sorting" id="month">MONTH</th>
                           <th class="sorting" id="date">DATE</th>
                           <th class="sorting" id="loc">LOCATION</th>
                           <th>NO. OF EMPLOYEES</th>
                           <th>DUTY TIME</th>
                           <th>OT TIME</th>
                           <th>SHIFT COVERED</th>                                      
                           <th>PENDING WITH</th>
                           <th>REMARK</th>
                           <th class="sorting" id="status">STATUS</th>
                           <th class="sorting">OPERATIONS</th>
                        </tr>
                     </thead>
                     <tbody id="homePageView3">
                        <?php
                           $result3 = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id` AND `status_action` = '1'";
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <div class="tab-pane fade" id="tab_default4">
               <div class="table-responsive w-100">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id4'>
                     <thead>
                        <tr class="bg-dark">
                           <th class="sorting" id="id">Sl.No.</th>
                           <th class= "sorting" id="year">YEAR</th>
                           <th class="sorting" id="month">MONTH</th>
                           <th class="sorting" id="date">DATE</th>
                           <th class="sorting" id="loc">LOCATION</th>
                           <th>NO. OF EMPLOYEES</th>
                           <th>DUTY TIME</th>
                           <th>OT TIME</th>
                           <th>SHIFT COVERED</th>                                      
                           <th>PENDING WITH</th>
                           <th>REMARK</th>
                           <th class="sorting" id="status">STATUS</th>
                           <th class="sorting">OPERATIONS</th>
                        </tr>
                     </thead>
                     <tbody id="homePageView4">
                        <?php
                           $result4 = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id` AND `status_action` = '3'";
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            
            
                             </div>
               
               <!-- /.table-responsive -->
            </div>
            <!-- /.panel-body -->
         </div>
         <!-- /.panel -->
      </div>
      <!-- //Body Ends Here -->
   </div>
   <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php');?>
<script src="<?php echo SITE_URL;?>/basic/js/pagination_fn.js"></script>

<script>
  
      $('[data-toggle="tooltip"]').tooltip()
   
   // Table column filter dynamic             
   
      //GET ALL COLUMN NAMES
      let th = $('#pro_id1 th').map(function() {
         return $(this).text();
      }).get();
      // APPEND COLUMN NAMES TO FILTER 
      $('.table_column_filter .toggles').append(
         $.map(th, function(ele) {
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
            if (status) {
               $('table td, table th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('table td, table th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('table td, table th').toggle(status);
         } else {
            $('table td:nth-child(' + (th.indexOf(value) + 1) + '), table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);
   
   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
</script>
<script>
   function allFinalFn(n){ 
           var pageVls = localStorage.getItem('pageVls');
            var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n);
            var num = localStorage.getItem(pageVls+'_nums_'+n);
            var getRows = $('#getRowsList'+num).val();
   
            var getRow = $('#numOfClm_'+num).val();  
            var limit = $('#checkRowsList'+num).val();
            
      var query = "";
             if(num=='1'){  query += "<?php if(isset($result1)){echo $result1;}?>";} 
             else if(num=='2'){ query += "<?php if(isset($result2)){echo $result2;}?>";}
             else if(num=='3'){ query += "<?php if(isset($result3)){echo $result3;}?>";}
             else if(num=='4'){ query += "<?php if(isset($result4)){echo $result4;}?>";}
             
      $('table td, table th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      var pgNm = "emp_attendance";
      
      

      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var year = $('#yearid').val();
      var location = $('#location').val();
      var month = $('#monthid').val();
      
      var status = $('#status').val();
      var altbsurch = $("#search_input_all").val();
      
   
      if (fdt != '' && tdt != '') {
         query += " AND date(y.`fdate`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(y.`fdate`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(y.`fdate`) = '" + tdt + "'";
      }
      
      if(location!=''){
             query += " AND y.`l_id` = '"+location+"'";
           }
      if (month != '') {
         query += " AND y.`fmonth` = '" + month + "'";
      }
      if (year != '') {
         query += " AND y.`fyear` = '" + year + "'";
      }
      
      if (status != '') {
         query += " AND y.`status` = '" + status + "'";
      }
      if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(y.`fdate`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR z.`lname` LIKE '%"+altbsurch+"%' OR y.`fyear` LIKE '%"+altbsurch+"%' OR y.`fmonth` LIKE '%"+altbsurch+"%')";
      }
      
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
         
         sortby = " ORDER BY y.`id` DESC";
        
      }
      if (field == 'id') {
         query += " ORDER BY y.`id`";
      }
      if (field == 'date') {
         query += " ORDER BY y.`fdate`";
      }
      if(field=='loc'){
       query += " ORDER BY z.`lname`";
       }
      
      if (field == 'status') {
         query += " ORDER BY d.`sname`";
      }
      if (field == 'year') {
         query += " ORDER BY y.`fyear`";
      }
      if (field == 'month') {
         query += " ORDER BY y.`fmonth`";
      }
      query += sortby;
   
      console.log(query)
      $.ajax({
         url: "get_data_table.php",
         method: "POST",         
         data:{action:'getUserDetailsVls',rows:getRow, query:query, limit:limit,pageName:pgNm},                    
               beforeSend: function() {
                   $('#'+tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
               },                  
         success: function(data) {
            var obj = jQuery.parseJSON(data);
            //var obj = JSON.stringify(data);
            //console.log(obj['tbl']);
            $('#'+tbodyId).html(obj['tbl']);
             
            getTableEntriesVls(obj['tTl'],getRows,num);
         }
      })
   }
  
      addPageVls();            
      divAdd();               
      getDataWithSelectEntries(0, 10);
      $('table th').addClass('text-center text-uppercase');
   
   $('table th').on("click", function(){                 
       if ($(this).hasClass("desc")){
          $('table th').removeClass('desc');
          $('table th').removeClass('asc');
           $(this).addClass('asc');
       } else{
           $('table th').removeClass('desc');
           $('table th').removeClass('asc');
           $(this).addClass('desc');
       }
       var n = $('#tab-pane').val();
        var getRow = $('#numOfClm_'+n).val();
            var limit = $('#checkRowsList'+n).val();               
  
          var limitsdata = limit.split("|");
          
          var start = (getRow - 1)*limitsdata[1];   

                getDataWithSelectEntries(start, limitsdata[1], n);
   });
 
</script>
<script>
    var buttons = document.querySelectorAll('.nav-tabs li a');

    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
         
          
            this.closest('li').classList.toggle('active');
            buttons.forEach(function(btn) {
                if (btn !== button) {
                    btn.closest('li').classList.remove('active');                    
                }
            });                        
            var tab = $(this).data('id');
            $('.tab-pane').removeClass('active in');
            $('#tab_default'+tab).addClass('active in');
            $('#tab-pane').val(tab);
            $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="?tab_pane='+tab+'"');
        });
    });
    $(function () {
    $('#datetimepicker5').datetimepicker({
      format:'YYYY',
       
    });
       
    $('#datetimepicker6').datetimepicker({
      format:'M',
      
    });
  });
</script>