<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');
require_once ('../../new_header.php'); ?>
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

   .pagination1>span>a {
      position: relative;
      float: left;
      padding: 6px 12px;
      margin-left: -1px;
      line-height: 1.42857143;
      color: #337ab7;
      text-decoration: none;
      background-color: #fff;
      border: 1px solid #ddd;
      cursor: pointer;
   }

   .pagination1>span>a:focus,
   .pagination1>span>a:hover {
      color: #23527c;
      background-color: #eee;
      border-color: #ddd
   }

   .pagination1>span>a.active,
   .pagination1>span>a.active:focus,
   .pagination1>span>a.active:hover {
      z-index: 2;
      color: #fff;
      cursor: default;
      background-color: #337ab7;
      border-color: #337ab7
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
</style>
<div id="page-wrapper">
   <section class="top-sec">
     
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Pending CS Request Details
                     
                        <span class="list_icon pull-right mr-1">
                           
                           <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_pend_cs_rqst_dwnld.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>

                        </span>
                        </h5>
                     </div>
                  </div>
                  <div class="panel-body p-0">
                   <div class="tab-content p-1">
                     <div class="panel-heading p-1">
                        <div class="form-row">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <select name="proje_type" id="proje_type"
                                    class="form-control select2">
                                    <option value="">Project Type</option>
                                    <option value="EPC">EPC</option>
                                    <option value="CMC">CMC</option>
                                    <option value="ASSET">ASSET</option>
                                    <option value="MANUFACTURING">MANUFACTURING</option>
                                    <option value="RESCOCMC">RESCO</option>
                                    <option value="Office">Corporate</option>
                                    <option value="RENT">RENT</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <select name="project" id="project" class="form-control select2">
                                    <option value="">Project</option>

                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="spname" id="spname" class="form-control select2">
                                                <option value="">Sub Project Name</option>
                                             </select>
                                        
                                          </div>
                                       </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="organisation" id="organisation" class="form-control select2">
                                                <option value="">Organisation</option>
                                                <?php $fetchemp = mysqli_query($con,"SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1'"); 
                                                    while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                        { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <input type="text" name="rfq_no" id="rfq_no" class="form-control"
                                    placeholder="RFQ No" />
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                    <input type="text" name="fdate" class="form-control" id="id_0" value=""
                                       placeholder="Date From">
                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"
                                          style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                    <input type="text" name="edate" class="form-control" id="id_1" value=""
                                       placeholder="Date To">
                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"
                                          style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                              <div class="text-center">
                                 <input type="button" name="srcbtn" value="Search"
                                    class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10)">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value)"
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
                           <div class="col-lg-6 col-md-2 col-sm-2 col-xs-4">
                             <div class="pull-right">
                                 <a class="btn btn-bitbucket mr-2 pull-left" href="pend_comparison_statement_rqst.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                     
               <?php if(isset($_GET['msg'])) {?> <strong class="text-success p-3"><?php echo $_GET['msg'];?></strong><?php } ?> 
               <div class="panel-body">
                  
                     
                        <div class="table-responsive" id="tab_default1">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                              <thead>
                                 <tr class="bg-dark">
                                    <th id="id">Sl. No.</th>
                                    <th class="sorting" id="rfq_no">RFQ No.</th>                                    
                                    <th>Requested Date</th>
                                    <th class="sorting" id="prj_type">Project Type</th>
                                    <th class="sorting" id="pname">Project</th>
                                    <th class="sorting" id="spname">Sub Project</th>                                    
                                    <th class="sorting" id="org">Organisation</th>  
                                    <th>No Of Quotations</th>
                                    <th class="sorting" id="rfq_rqt">Requested By</th>
                                    <th>Status</th>
                                    <th>Pending With</th>
                                    <th>Remark</th>
                                    <th>RFQ Status</th>
                                    <th>Date</th>                                    
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <tbody>

                                 <?php
                                 $sessionid = $_SESSION['ERP_SESS_ID'];
                                       $result = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`, y.`pname`,  a.`prj_type` as ptype, b.`rechecked_flag`, b.`hold_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`canceled_by`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus,c.`remark`, c.`act_status`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no`,`remark` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o  WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no`AND x.`prj_type`= a.`id`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND c.`rfq_no` = x.`rfq_no` AND y.`ptype_org`=o.`id` AND b.`status` NOT IN('1') AND  b.`canceled_flag` = '0' AND  b.`rechecked_flag` = '0' ORDER BY x.`id` DESC) as pt WHERE 1";
                                 
                                      
                                          ?>

                              </tbody>
                           </table>
                        </div>

                     
                    
                     
                     
                     
                     

                  </div>
                  <!-- /.panel-body -->
               </div>
               <!-- /.panel -->
            </div>
         </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL;?>/basic/js/pagination_fn.js"></script>
<script> 
  $('[data-toggle="tooltip"]').tooltip();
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
      $(".table_filtericon").click("on", function () {
      $(".table_column_filter").toggleClass("open");
   });
   
</script>
<script>
   function allFinalFn() {
      var pageVls = localStorage.getItem('pageVls');
      
      
      var getRows = $('#getRowsList1').val();

      var getRow = $('#numOfClm_1').val();
      var limit = $('#checkRowsList1').val();
      var query = "<?php echo $result;?>"; 

      var pgNm = "pend_cs_rqst";
     
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);


      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var prj_type = $('#proje_type').val();
      var rfq_no = $('#rfq_no').val();
      var project = $('#project').val();
      var altbsurch = $("#search_input_all").val();
      var subproject = $('#spname').val();
      var organisation = $('#organisation').val();


      if (fdt != '' && tdt != '') {
         query += " AND date(pt.`created_on`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(pt.`created_on`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(pt.`created_on`) = '" + tdt + "'";
      }

      if (rfq_no != '') {
         query += " AND pt.`rfq_no` LIKE '%" + rfq_no + "%'";
      }
      
      if (prj_type != '') {
         query += " AND pt.`ptype` = '" + prj_type + "'";
      }
      if (project != '') {
         query += " AND pt.`prj_id` = '" + project + "'";
      }
      if(subproject!=''){
                 query += " AND pt.`sp_id` = '"+subproject+"'";
              }
              if(organisation!=''){
                query += " AND pt.`o_id` = '"+organisation+"'";
              }
      if(altbsurch !=""){
          query += " AND ( date(pt.`created_on`) LIKE '%"+altbsurch+"%' OR pt.`rfq_no` LIKE '%"+altbsurch+"%' OR pt.`pname` LIKE '%"+altbsurch+"%' OR pt.`ptype` LIKE '%"+altbsurch+"%' OR pt.`spname` LIKE '%"+altbsurch+"%' OR pt.`fullname` LIKE '%"+altbsurch+"%' OR pt.`organisation` LIKE '%"+altbsurch+"%' OR pt.`rfq_status` LIKE '%"+altbsurch+"%')";
      }

      query += ' GROUP BY pt.`rfq_no`';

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
         sortby = " ORDER BY pt.`id` DESC";
      }
      if (field == 'id') {
         query += " ORDER BY pt.`id`";
      }
      if (field == 'prj_type') {
         query += " ORDER BY pt.`ptype`";
      }
      if (field == 'pname') {
         query += " ORDER BY pt.`pname`";
      }
      if (field == 'spname') {
         query += " ORDER BY pt.`spname`";
      }
      if (field == 'rfq_rqt') {
         query += " ORDER BY pt.`fullname`";
      }
      if (field == 'rfq_no') {
         query += " ORDER BY pt.`rfq_no`";
      }
      if(field=='org'){
                query += " ORDER BY pt.`organisation`";
                }
      query += sortby;

console.log(query);
      $.ajax({
         url: "get_data_table.php",
         method: "POST",
         data: { action: 'getUserDetailsVls', rows: getRow, query: query, limit: limit, pageName: pgNm },
        beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {            
            var obj = jQuery.parseJSON(data);
                      
            //console.log(obj['tbl'])
            $('tbody').html(obj['tbl']);
            //$('#rows_count').html(obj['pgHtml']);
           getTableEntriesVls(obj['tTl'], getRows, 1);
         }
      })
   }
   </script>
   <script>
       addPageVls();
      divAdd();
      getDataWithSelectEntries(0, 10);
      //load_data(); 
      $('table th').addClass('text-center text-uppercase');
      $("#proje_type").change(function(){ 

         var prj = $("#project").val();

         var typ = $(this).val();

         $.ajax({

                    url:"get_rqston_prj.php",

                    data:{ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#project").html(resp);

                      

                    

                                              }
         });

  });
      $("#project").change(function(){          

                var prj = $("#project").val();

                var typ = $("#proje_type").val();

              

                $.ajax({

                    url:"getnewpo1.php",

                    data:{p_id:prj,ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#spname").html(resp);
        }
});

});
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
   </script>
   