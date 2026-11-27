<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('../../new_header.php');
?>
<title>Manage RFQ Details : Suryam Group</title>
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

   /*#pro_id th.actv,
   #pro_id td.actv {
      display: table-cell;
      white-space: nowrap;
   }*/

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

   .pagination>li {
      float: left;
      list-style-type: none;
      cursor: pointer;
   }

   .popover {
      max-width: 400px;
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
      <form name="search" method="post" action="mng_rfq_dwnld.php">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder text-center">Manage RFQ Details</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                           <button type="button" onClick='javascript:location.href="add_rfq_mnl.php"' class="btn btn-primary btn-xs fw-bolder">Add RFQ</button>
                        </div>
                     </div>
                  </div>
                  <div class="panel-body p-0">
                     <div class="tab-content p-1">
                        <div class="form-row">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <select name="preje_type" id="preje_type" class="form-control select2">
                                    <option value="">Project Type</option>
                                    <option value="EPC">EPC</option>
                                    <option value="CMC">CMC</option>
                                    <option value="ASSETS">ASSET</option>
                                    <option value="MANUFACTURING">MANUFACTURING</option>
                                    <option value="RESCOCMC">RESCO</option>
                                    <option value="CORPORATE">Corporate</option>
                                    <option value="RENT">RENT</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <select name="pname" id="pname" class="form-control select2">
                                    <option value="">Project Name</option>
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
                                 <input type="text" name="rfq_no" id="rfq_no" class="form-control" placeholder="RFQ No" />
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <select name="placed_by" id="placed_by" class="form-control select2">
                                    <option value="">Placed By</option>
                                    <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                       <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                    <?php } ?>
                                 </select>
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
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                              <div class="text-center">
                                 <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                              <div class="num_rows mb-1">
                                 <!--Show Numbers Of Rows -->
                                 <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                    <option value="10" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') {
                                                            echo "selected";
                                                         } ?>>10</option>
                                    <option value="25" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') {
                                                            echo "selected";
                                                         } ?>>25</option>
                                    <option value="50" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') {
                                                            echo "selected";
                                                         } ?>>50</option>
                                    <option value="100" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') {
                                                            echo "selected";
                                                         } ?>>100</option>
                                    <option value="200" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') {
                                                            echo "selected";
                                                         } ?>>200</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                              <div class="input-group mb-1 custom-search-form">
                                 <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                                 <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button">
                                       <i class="fa fa-search"></i>
                                    </button>
                                 </span>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                              <div class="pull-right">
                                 <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                 <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                        <?php if(isset($_GET['msg'])) {?> <strong class="text-success p-3"><?php echo $_GET['msg'];?></strong><?php } ?>
      </form>
      <!-- /.panel-heading -->
      <div class="panel-body">
         <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th class="sorting" id="rfq_no">RFQ No.</th>
                     <th class="sorting" id="rfq_date">RFQ Date</th>
                     <th class="sorting" id="preje_type">Project Type</th>
                     <th class="sorting" id="project">Project</th>
                     <th class="sorting" id="subproject">Sub Project</th>
                     <th class="sorting" id="org">Organisation</th>
                     <th class="sorting" id="pl_by">Placed By</th>
                     <th>No. Of Quotes</th>
                     <th>Operations</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                 $result = "SELECT x.*,y.`pname`,b.`spname`,a.`prj_type`,z.`fullname`, o.`organisation` as orgnm FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a, `prj_organisation` o, `prj_subproject` b WHERE x.`prj_id` =y.`id` AND  b.`id` IN (x.`sp_id`) AND x.`prj_type`= a.`id` AND x.`status`='1' AND x.`maker_id`= z.`id` AND x.`rfq_type`='MANUAL' AND y.`ptype_org`=o.`id`";

                  ?>
               </tbody>
            </table>
         </div>
         <!-- /.table-responsive -->
         <div id="rows_count"></div>
      </div>
      <!-- /.panel-body -->
</div>
</div>
</div>
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
   $(function() {
      $('[data-toggle="tooltip"]').tooltip()
   });
   // Table column filter dynamic             
   $(document).ready(function() {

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

   });
   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
</script>
<script>
   function load_data(current, start) {
      var limit = $('#maxRows').val();
      var pgNm = "rfq";
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);



      if (start != "") {
         var start = "<?php echo $_SESSION['pgNum']; ?>";
      }
      var query = "<?php echo $result; ?>";


      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var placed_by = $('#placed_by').val();
      var preje_type = $('#preje_type').val();
      var rfq_no = $('#rfq_no').val();
      var project_name = $('#pname').val();
      var subproject = $('#spname').val();
      var organisation = $('#organisation').val();
       var altbsurch = $("#search_input_all").val();


      if (fdt != '' && tdt != '') {
         query += " AND date(x.`created_on`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(x.`created_on`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(x.`created_on`) = '" + tdt + "'";
      }
      if (placed_by != '') {
         query += " AND x.`maker_id`='" + placed_by + "'";
      }
      if (rfq_no != '') {
         query += " AND x.`rfq_no` LIKE '%" + rfq_no + "%'";
      }
      if (preje_type != '') {
         query += " AND a.`prj_type` LIKE '%" + preje_type + "%'";
      }
      if (project_name != '') {
         query += " AND x.`prj_id` = '" + project_name + "'";
      }
      if(subproject!=''){
                 query += " AND '"+subproject+"' IN (x.`sp_id`)";
              }
              if(organisation!=''){
                query += " AND o.`id` = '"+organisation+"'";
              }

      if(altbsurch !=""){
         query += " AND ( date(x.`created_on`) LIKE '%"+altbsurch+"%' OR  x.`rfq_no` LIKE '%"+altbsurch+"%' OR y.`pname` LIKE '%"+altbsurch+"%' OR a.`prj_type` LIKE '%"+altbsurch+"%' OR z.`fullname` LIKE '%"+altbsurch+"%' OR '"+altbsurch+"' IN(x.`sp_id`) OR o.`organisation` LIKE '%"+altbsurch+"%')";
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
         sortby = " ORDER BY x.`id` DESC";
      }

      if (field == 'pl_by') {
         query += " ORDER BY z.`fullname`";
      }
      if (field == 'rfq_date') {
         query += " ORDER BY x.`created_on`";
      }
      if (field == 'preje_type') {
         query += " ORDER BY a.`prj_type`";
      }
      if (field == 'project') {
         query += " ORDER BY y.`pname`";
      }
      if(field=='subproject'){
                 query += " ORDER BY b.`spname`";
              }

      if (field == 'rfq_no') {
         query += " ORDER BY x.`rfq_no`";
      }if(field=='org'){
                query += " ORDER BY o.`organisation`";
                }




      query += sortby;


      $.ajax({
         url: "get_data_table.php",
         method: "POST",
         data: {
            query: query,
            page: current,
            limit: limit,
            start: start,
            pageName: pgNm
         },
         beforeSend: function() {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function(data) {
            var obj = jQuery.parseJSON(data);
            //var obj = JSON.stringify(data);
            //console.log(obj['tbl']);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
         }
      })
   }

   function navPage(current) {
      $('li.page-item').removeClass('active');

      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
   }

   $(document).ready(function() {
      load_data();
      $('#pro_id th').addClass('text-uppercase text-center');
      
      $("#preje_type").change(function(){ 

         var prj = $("#pname").val();

         var typ = $(this).val();

         $.ajax({

                    url:"get_rqston_prj.php",

                    data:{ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#pname").html(resp);
                      $("#spname").html('<option value="">Sub Project</option>');
                      

                    

                                              }
         });

  });
      $("#pname").change(function(){          

                var prj = $("#pname").val();

                var typ = $("#preje_type").val();

              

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
   });
   $('#pro_id th').on("click", function() {
      if ($(this).hasClass("desc")) {
         $('#pro_id th').removeClass('desc');
         $('#pro_id th').removeClass('asc');
         $(this).addClass('asc');

      } else {
         $('#pro_id th').removeClass('desc');
         $('#pro_id th').removeClass('asc');
         $(this).addClass('desc');


      }
      load_data();
   });
   /*$('#search_input_all').keyup(function() {
      var search = $(this).val();
      $('table tbody tr').hide();

      var len = $('table tbody tr:not(.notfound) td:contains("' + search + '")').length;

      if (len > 0) {
         $('table tbody tr:not(.notfound) td:contains("' + search + '")').each(function() {
            $(this).closest('tr').show();
         });
      } else {
         $('.notfound').show();
      }
   });
   $.expr[":"].contains = $.expr.createPseudo(function(arg) {
      return function(elem) {
         return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
      };
   });*/
</script>

<script>
   function getId(mid, rfq, unique, suplrid) { 
       
       if(suplrid==0){
         var content = "<?php echo SITE_URL; ?>/basic/purchase/panel/rfq_quote_mnl.php?rfq_no=" + rfq + "&unique_id=" + unique;
      }else{

      var content = "<?php echo SITE_URL; ?>/basic/purchase/panel/rfq_quote_mnl.php?suplr_id=" + suplrid + "&rfq_no=" + rfq + "&unique_id=" + unique;
   }

      $('#datacontent' + mid).attr('data-content', content);

      //$('[data-toggle="popover"]').popover();
      alert(content);

   }
</script>