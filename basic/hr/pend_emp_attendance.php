<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<title>Pending Attendance Calculation Sheet : Suryam Group</title>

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
   #pro_id th.sorting:after,
   #pro_id th.sorting.asc:after,
   #pro_id th.sorting.desc:after {
   float: none;
   font-family: "Font Awesome 6 Pro";
   color: rgba(50, 50, 50, .5);
   margin-left: 0.5em;
   }
   #pro_id th.sorting:after {
   content: "\f0dc";
   }
   #pro_id th.sorting.asc:after {
   content: "\f0de";
   }
   #pro_id th.sorting.desc:after {
   content: "\f0dd";
   }
   #pro_id th.actv,
   #pro_id td.actv {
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
   #pro_id thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        #pro_id thead{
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
         
            
           <div class="panel panel-info">
                        <div class="panel-heading clearfix p-0">
                             
                             <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 p-1 text-center">Pending Attendance Calculation Sheet
                     
                        
                        </h5>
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
                                    <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10)">
                                </div>

                                </div> 
                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value)">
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
                                            <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="getDataWithSelectEntries(0, 10)" placeholder="Search...">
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
               
               <div class="table-responsive w-100" id="tab_default1">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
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
                     <tbody>
                        <?php
                           $result = "SELECT y.*,z.`lname` FROM `hr_mnuf_attendance_processing` y, `hr_location` z WHERE y.`l_id` = z.`id` AND y.`status_action` NOT IN ('3','1') AND y.`status` = '1'";
                           ?>
                     </tbody>
                  </table>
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
      let th = $('#pro_id th').map(function() {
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
   
   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
</script>
<script>
   function allFinalFn(){ 
           var pageVls = localStorage.getItem('pageVls');
      
      
      var getRows = $('#getRowsList1').val();

      var getRow = $('#numOfClm_1').val();
      var limit = $('#checkRowsList1').val();
            
       var query = "<?php echo $result;?>";
             
      $('table td, table th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      var pgNm = "pend_emp_attendance";
      
      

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
         data: { action: 'getUserDetailsVls', rows: getRow, query: query, limit: limit, pageName: pgNm },                    
               beforeSend: function() {
                   $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
               },                  
         success: function(data) {
            var obj = jQuery.parseJSON(data);
            //var obj = JSON.stringify(data);
            //console.log(obj['tbl']);
            $('tbody').html(obj['tbl']);
             
            getTableEntriesVls(obj['tTl'],getRows);
         }
      })
   }
  
      addPageVls();            
      divAdd();               
     getDataWithSelectEntries(0, 10);
      $('table th').addClass('text-center text-uppercase');
   
   $('table th').on("click", function () {
      if ($(this).hasClass("desc")) {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('asc');
      } else {
         $('table th').removeClass('desc');
         $('table th').removeClass('asc');
         $(this).addClass('desc');
      }
     
      var getRow = $('#numOfClm_1').val();
      var limit = $('#checkRowsList1').val();

      var limitsdata = limit.split("|");

      var start = (getRow - 1) * limitsdata[1];

      getDataWithSelectEntries(start, limitsdata[1]);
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