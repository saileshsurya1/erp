<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once ('../../new_header.php'); ?>
<title>CS Request Details : Suryam Group</title>   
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
   table th,
   table td {
   white-space: nowrap;
   }
   table th.sorting:after, table th.sorting.asc:after, table th.sorting.desc:after {                 
   float: none;
   font-family: "Font Awesome 6 Pro";
   color: rgba(50,50,50,.5);
   margin-left: 0.5em;
   }
   table th.sorting:after{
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
   display: table-cell; white-space: nowrap;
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
   
                  .pagination>span>a{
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
                .pagination>span>a:focus,.pagination>span>a:hover{
                    color:#23527c;
                    background-color:#eee;
                    border-color:#ddd
                }
                .pagination>span>a.active,.pagination>span>a.active:focus,.pagination>span>a.active:hover{
                    z-index:2;
                    color:#fff;
                    cursor:default;
                    background-color:#337ab7;
                    border-color:#337ab7
                }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="alert-success p-3">
               CS Request Details
               
            </h5>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12">
            <div class="panel panel-default">
               <div class="panel-heading">
                  <div class="form-row">
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <select name="proje_type" id="proje_type" onkeyup="showHint(this.value)" onchange="showHint(this.value)" onclick="showHint(this.value)" class="form-control select2">
                              <option value="">Project Type</option>
                              <option value="EPC">EPC</option>
                              <option value="CMC">CMC</option>
                              <option value="ASSET">ASSET</option>
                              <option value="MANUFACTURING">MANUFACTURING</option>
                              <option value="RESCO">RESCO</option>
                              <option value="Corporate">Corporate</option>
                              <option value="RENT">RENT</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="subprojecttname">
                        <div class="form-group mb-1">
                           <select name="project" id="project" class="form-control select2">
                              <option value="">Project</option>
                              
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <input type="text" name="rfq_no" id="rfq_no" class="form-control" placeholder="RFQ No" />
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group">
                              <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group">
                              <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                        <div class="text-center"> 
                           <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10)">
                        </div>
                     </div>
                     <a href="" type="button" class="btn btn-info"><span class="glyphicon glyphicon-refresh"></span></a>
                  </div>
               </div>
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                    <ul class="nav nav-tabs" >
                      <li class="active"><a href="#tab_default1" data-toggle="tab">All Request</a></li>
                      <li><a href="#tab_default2" data-toggle="tab">Pending Request</a></li>
                      <li><a href="#tab_default5" data-toggle="tab">CS Details</a></li>
                      <li><a href="#tab_default3" data-toggle="tab">Recheck Request</a></li>
                      <!--<li><a href="#tab_default4" data-toggle="tab">Pending Approval</a></li>-->
                      
                      <li><a href="#tab_default6" data-toggle="tab">Reopened CS</a></li>
                     </ul>
                  </div>
                  <div class=" col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-1">
                     <div class="panel-title">
                        <form class="" name="search" method="get" action="">
                           <div class="form-row">
                              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                              <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                 
                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                 <div class="dropdown">
                                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                    </span>
                                    <div class="table_column_filter">
                                       <div class="toggles">
                                          <label>
                                          <input type="checkbox" value="all">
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
               </div>
               <div class="panel-body">
                  <div class="tab-content">
                     <div class="tab-pane fade in active" id="tab_default1"> 
                        <div class="table-responsive w-100">
                           <table class="table table-striped" id='pro_id1'>
                              <thead>
                                 <tr class="bg-dark">
                                    <th id="id">Sl. No.</th>
                                    <th id="rfq_no">RFQ No.</th>
                                    <th id="prj_type">Project Type</th>
                                    <th id="pname">Project</th>
                                    <th>No Of Quotations</th>
                                    <th>Status</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <tbody id="homePageView1">

                                    <?php
                                    $result1 ="SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_type`= z.`id`";
                                    ?>
                                    
                              </tbody>
                           </table>
                        </div>
                        
                     </div>
                     <div class="tab-pane fade" id="tab_default2">
                        <div class="table-responsive w-100">
                           <table class="table table-striped" id='pro_id2'>
                              <thead> 
                                 <tr class="bg-dark">
                                    <th id="id">Sl. No.</th>
                                    <th id="rfq_no">RFQ No.</th>
                                    <th id="prj_type">Project Type</th>
                                    <th id="pname">Project</th>
                                    <th>No Of Quotations</th>
                                    <th>Status</th>
                                    <th>Operation</th>
                                 </tr> 
                              </thead> 
                                        <?php $rf_qry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE status='1'");                                       
                                       while($mtrl=mysqli_fetch_object($rf_qry)){ 

                                          $rfq_no_ref[] = $mtrl->rfq_no;
                                          $rfrn = implode(",",$rfq_no_ref);
                                       } 
                                       $result2 = "SELECT x.*,y.`pname`, a.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y,`prj_cs_quotation` z,`mstr_rate_rqst_type` a WHERE x.`rfq_no`= z.`rfq_no`  AND x.`prj_id`=y.`id` AND x.`prj_type`= a.`id` AND z.`rfq_no` NOT IN($rfrn)";?>
                                        
                              <tbody id="homePageView2">
                                             
                              </tbody>
                           </table>
                        </div>
                        </div>
                        <div class="tab-pane fade" id="tab_default3">
                           <div class="table-responsive w-100">
                           <table class="table table-striped" id='pro_id3'>
                                 <thead> 
                                    <tr class="bg-dark">
                                       <th id="id">Sl. No.</th>
                                       <th id="rfq_no">RFQ No.</th>
                                       <th id="prj_type">Project Type</th>
                                       <th id="pname">Project</th>
                                       <th>No Of Quotations</th>
                                       <th>Status</th>
                                       <th>Pending With</th>
                                       <th>RFQ Status</th>
                                       <th>Date</th>
                                       <th>Operation</th>
                                    </tr>
                                 </thead> 
                                        <?php $result3 = "SELECT x.*,y.`pname`, a.`prj_type` as ptype,  b.`status` as csStatus,  b.`rechecked_flag`, b.`apprval_flag`, b.`canceled_flag`, b.`apprvl_flag_dt`, c.`act_status` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`";?>
                                        
                                         <tbody id="homePageView3">
                                             
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                               <!--<div class="tab-pane fade" id="tab_default4">
                                 <div class="table-responsive w-100">
                                    <table class="table table-striped" id='pro_id4'>
                                        <thead>                                             
                                          <tr class="bg-dark">
                                             <th id="id">Sl. No.</th>
                                             <th id="rfq_no">RFQ No.</th>
                                             <th id="prj_type">Project Type</th>
                                             <th id="pname">Project</th>
                                             <th>No Of Quotations</th>
                                             <th>Status</th>
                                             <th>Pending With</th>
                                             <th>RFQ Status</th>
                                             <th>Date</th>
                                             <th>Operation</th>
                                          </tr>
                                        </thead> 
                                        <?php //$result4 = "SELECT x.*,y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, `prj_cs_approval_msg` c  WHERE b.`prjct_id`=y.`id`  AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id`";?>

                                        
                                         <tbody id="homePageView4">
                                             
                                        </tbody>
                                    </table>
                                    </div>
                                </div>-->
                                <div class="tab-pane fade" id="tab_default5">
                                    <table class="table table-striped w-100" id='pro_id5'>
                                        <thead> 
                                            <tr class="bg-dark">
                                                <th id="id">Sl. No.</th>
                                                <th id="rfq_no">RFQ No.</th>
                                                <th id="prj_type">Project Type</th>
                                                <th id="pname">Project</th>
                                                <th>No Of Quotations</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                <th>RFQ Status</th>
                                                <th>Date</th>
                                                <th>Operation</th>
                                             </tr>
                                        </thead> 
                                        <?php 
                                        $result5 = "SELECT x.*, y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus, c.`act_status` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`"?>
                                        
                                         <tbody id="homePageView5">
                                             
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane fade" id="tab_default6">
                                    <table class="table table-striped w-100" id='pro_id6'>
                                        <thead> 
                                            <tr class="bg-dark">
                                                <th id="id">Sl. No.</th>
                                                <th id="rfq_no">RFQ No.</th>
                                                <th id="prj_type">Project Type</th>
                                                <th id="pname">Project</th>
                                                <th>No Of Quotations</th>
                                                <th>Status</th>
                                                <th>RFQ Status</th>
                                                <th>Date</th>
                                                <th>Operation</th>
                                             </tr> 
                                        </thead> 
                                        <?php $result6 = "SELECT x.*,y.`pname`, a.`prj_type` as ptype, z.`rfq_status`, z.`prj_id` FROM `prj_cs_cncl_rfrnc` x, `prj_project` y, `prj_rfq` z, `mstr_rate_rqst_type` a WHERE x.`prjct_id`=y.`id` AND x.`status`='1' AND z.`prj_type`= a.`id`";?>
                                        
                                         <tbody id="homePageView6">
                                             
                                        </tbody>
                                    </table>
                                </div>
                        
               </div>
               <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
         </div>
         <!-- //Body Ends Here -->      
      </div>
   </section>
</div>
<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>

<script src="<?php echo SITE_URL;?>/basic/js/pagination_fn.js"></script>
<script>       
   // Table column filter dynamic             
   $(document).ready(function () {                 
       //GET ALL COLUMN NAMES
     let th = $('#pro_id1 th').map(function () {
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
   });
     $(".table_filtericon").click("on", function(){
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
             if(num=='1'){  query += "<?php echo $result1;?>";} 
             else if(num=='2'){ query += "<?php echo $result2;?>";}
             else if(num=='3'){ query += "<?php echo $result3;?>";}
             else if(num=='4'){ query += "<?php //echo $result4;?>";}
             else if(num=='5'){ query += "<?php echo $result5;?>";}
             else if(num=='6'){ query += "<?php echo $result6;?>";}
             
           var pgNm = "cs_rqst";        
           $('table td, table th').show();
           $('.table_column_filter .toggles :checkbox').prop('checked', true);
           
           
              // Search panel section..............
           var fdt = $('#id_0').val();
               var tdt = $('#id_1').val();
               var prj_type = $('#proje_type').val();
               var rfq_no = $('#rfq_no').val();
               var project = $('#pname').val();


             if(fdt!='' && tdt!=''){
                  query += " AND date(x.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
              } else if(fdt!=''){
                 query += " AND date(x.`created_on`) = '"+fdt+"'";
              } else if(tdt!=''){
                 query += " AND date(x.`created_on`) = '"+tdt+"'";
              }
               
              if(rfq_no!=''){ 
                 query += " AND x.`rfq_no` LIKE '%"+rfq_no+"%'";
              }
              if(prj_type!=''){
               query += " AND `ptype` = '"+prj_type+"'";
              }
              if(project!=''){
                 query += " AND x.`prj_id` = '"+project+"'";
              }

              query += ' GROUP BY x.`rfq_no`';
              
              var ascsortfield, ascsortfield, sortby, field = '';
              ascsortfield = $(".asc").attr('id');
              descsortfield = $(".desc").attr('id');
       
              if(ascsortfield){
               sortby = " ASC";
               field = ascsortfield;
              } else if(descsortfield){
               sortby =  " DESC";
               field = descsortfield; 
              } else{
                sortby = " ORDER BY x.`id` DESC";
              } 
              if(field =='id'){
               query += " ORDER BY x.`id`";
              }
              if(field=='prj_type'){
                 query += " ORDER BY `ptype`";
              }
              if(field=='pname'){
               query += " ORDER BY y.`pname`";
              }
              if(field=='rfq_no'){
                 query += " ORDER BY x.`rfq_no`";
              }
              query += sortby;

    
           $.ajax({
               url:"get_data_table.php",
               method:"POST",                   
               data:{action:'getUserDetailsVls',rows:getRow, query:query, limit:limit,pageName:pgNm},                    
               beforeSend: function() {
                   $('#'+tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
               },                  
               success:function(data)
               {
               var obj = jQuery.parseJSON(data);
              // console.log(obj['tbl'])
               $('#'+tbodyId).html(obj['tbl']);
               //$('#rows_count').html(obj['pgHtml']);
               getTableEntriesVls(obj['tTl'],getRows,num);
               }
           })
       }
 
   /*function navPage(current){
   $('li.page-item').removeClass('active');
   $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
   load_data(current);
   }   */     
   $(document).ready(function(){
      
      addPageVls();            
      divAdd();               
      getDataWithSelectEntries(0, 10);
      //load_data(); 
      $('table th').addClass('sorting');  
   }); 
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
        var getRow = $('#numOfClm_1').val();
            var limit = $('#checkRowsList1').val();               
  
          var limitsdata = limit.split("|");
          
          var start = (getRow - 1)*limitsdata[1];   

                getDataWithSelectEntries(start, limitsdata[1]);
   });        
</script>
<script>
   function showHint(str) {
   var xmlhttp = new XMLHttpRequest();
   xmlhttp.onreadystatechange = function() {
   if (this.readyState == 4 && this.status == 200) {
   document.getElementById("subprojecttname").innerHTML = this.responseText;
        }
        };
        xmlhttp.open("GET", "fetch_prj.php?q=" + str, true);
        xmlhttp.send();
       } 
</script>