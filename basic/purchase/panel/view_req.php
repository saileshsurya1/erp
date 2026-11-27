<?php require_once('../../auth.php'); ?>
<!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); 
   require_once('../../new_header.php'); ?>
<title>View EPC Requisition Details: Suryam Group</title>
<?php
   if(isset($_GET['rid'])) // Delete query
   {
   $id = $_GET['rid'];
   $del = "DELETE FROM `prj_requisition` WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   if($delsql) { $delmsg="Report Deleted Successfully."; }
   }
   ?>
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
   /*#pro_id th,
   #pro_id td {
   white-space: nowrap;
   }*/
   #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
   float: none;
   font-family: "Font Awesome 6 Pro";
   color: rgba(50,50,50,.5);
   margin-left: 0.5em;
   }
   #pro_id th.sorting:after{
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
               <h5 class="fw-bolder m-0 pt-1 text-center">EPC REQUISITION DETAILS</h5>
            </div>
            <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12 pull-left px-2">
               <?php $test_qry = mysqli_query($con, "SELECT x.`id` as req_id FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b, `prj_project` c, `prj_subproject` d, `prj_sub_bms` e, `mstr_emp` f WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sub_work` = e.`id` AND y.`unique_id` = z.`unique_id` AND a.`approved_by` = b.`id` AND x.`placed_by` = f.`id` AND y.`project_name` = c.`id` AND x.`sp_id` = d.`id` AND x.`project_type` = 'EPC' AND a.`approve` = '1'");
               $cnt_req = mysqli_num_rows($test_qry);
               $result = mysqli_query($con,"SELECT x.`id`  FROM `resco_pr_req` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a, `mstr_emp` f WHERE x.`placed_by`=a.`id` AND x.`project_id`=y.`id` AND x.`subprj_id`=z.`id` AND x.`approved_by` = f.`id` AND x.`status` = '1'");
               $cnt_resc = mysqli_num_rows($result);
               $qry = mysqli_query($con, "SELECT x.`id` FROM `main_pr_req` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a WHERE x.`placed_by`=a.`id` AND x.`project_id`=y.`id` AND x.`subprj_id`=z.`id`");
               $cnt_cmc = mysqli_num_rows($qry);
               $qry1 = mysqli_query($con, "SELECT x.`id`  FROM `aset_pr` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a WHERE x.`req_by`=a.`id` AND x.`project`=y.`id` AND x.`sub_prj`=z.`id` AND x.`status` = '1'"); 
               $cnt_aset = mysqli_num_rows($qry1);
               $qry2 = mysqli_query($con, "SELECT x.`id` as req_id FROM `prj_requisition` x, `prj_req_approval` a, `mstr_emp` b, `prj_project` c, `prj_subproject` d, `prj_sub_bms` e, `mstr_emp` f WHERE c.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sub_work` = e.`id`  AND a.`approved_by` = b.`id` AND x.`placed_by` = f.`id` AND x.`project_name` = c.`id` AND x.`sp_id` = d.`id` AND x.`project_type` = 'Office' AND a.`approve` = '1'");
               $cnt_ofc = mysqli_num_rows($qry2);
               $qry3 = mysqli_query($con, "SELECT y.`id` FROM  `order_requirement_stock` y, `mstr_emp` b, `prj_project` c, `prj_subproject` z, `prj_organisation` o WHERE y.`Unit_Name` = c.`id` AND y.`Plant_Name`=z.`id` AND y.`Organization`=o.`id` AND y.`Approve_status` = 'APPROVE' AND y.`userID` = b.`id`");
               $cnt_mnuf = mysqli_num_rows($qry3);
               ?>
               <ul class="nav nav-tabs" id="tab">
                  <li class="active">
                     <a href="view_req.php">EPC <span class="badge"><?php echo $cnt_req;?> </span></a> 
                  </li>
                  <li>
                     <a href="mng_cmc_rqstn.php">CMC <span class="badge"><?php echo $cnt_cmc;?> </span></a>
                  </li>
                  <li>
                     <a href="resco_pr_req.php">RESCO CMC <span class="badge"><?php echo $cnt_resc;?> </span></a>
                  </li>
                  <li>
                     <a href="asset_pr_req.php">ASSETS <span class="badge"><?php echo $cnt_aset;?> </span></a>
                  </li>
                  <li>
                     <a href="ofc_pr_req.php">OFFICE <span class="badge"><?php echo $cnt_ofc;?> </span></a>
                  </li>
                  <li>
                     <a href="mnuf_pr_req.php">MANUFACTURING <span class="badge"><?php echo $cnt_mnuf;?> </span></a>
                  </li>
               </ul>
            </div>
            
            <div class=" col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                
                     <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with list and view data" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                        <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all list data" onclick="excelWithAllForEPC()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                     
                  </div>
            </div>
         </div>
         <!-- Body Starts Here -->
         <div class="panel-body p-0">
            <div class="tab-content p-1">
               <div class="p-1 panel-heading">
                  <div class="form-row">
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <select name="pname" id="pname" class="form-control select2">
                              <option value="">Project Name</option>
                              <?php $fetchdept = mysqli_query($con,"SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'"); 
                                 while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                 { ?>
                              <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->pname; ?></option>
                              <?php } ?>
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
                           <select name="placed_by" id="placed_by" class="form-control select2">
                              <option value="">Placed By</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                 while($fetchemprs = mysqli_fetch_object($fetchemp))
                                     { ?>
                              <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <input type="text" name="Req No" id="reqno" class="form-control" placeholder="Req No" />
                        </div>
                     </div>
                     <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <input type="text" name="sub_bms" id="sub_bms" class="form-control" placeholder="Sub BMS" />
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
                     <div class="col-lg-1 col-md-2 col-sm-4 col-xs-6">
                        <div class="text-center">
                           <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                        </div>
                     </div>

                     <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                           <!--Show Numbers Of Rows -->
                           <select class="form-control" name="state" id="maxRows" onChange="load_data()"
                              >
                              <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                              <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                              <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                              <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                              <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                        <div class="input-group mb-1 custom-search-form">
                           <input type="text" class="form-control" id="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                           <span class="input-group-btn">
                           <button class="btn btn-primary" type="button">
                           <i class="fa fa-search"></i>
                           </button>
                           </span>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-4 col-sm-2 col-xs-6">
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
               <!-- /.panel-heading -->
               <div class="panel-body">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered w-100" id="pro_id">
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.No.</th>
                              <th class="sorting" id="reqno">Req No</th>
                              <th class="sorting" id="req_date">Req Date</th>
                              <th class="sorting" id="pname">Project Name</th>
                              <th class="sorting" id="spname">Sub Project</th>
                              <th class="sorting" id="org">Organisation</th>
                              <th class="sorting" id="sub_bms">Billing Milestone</th>
                              <th>Total value</th>
                              <th class="sorting" id="placed_by">Placed By</th>
                              <th class="sorting" id="created_on">Approval Date</th>
                              <th class="sorting" id="approved_by">Approved By</th>
                              <th>Operations</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $test = "SELECT x.`project_type`,x.`reqno`,x.`req_date`,x.`id` as req_id, x.`unique_id`,a.`created_on`,b.`fullname`,c.pname,d.spname, e.`sub_bms`, f.`fullname` as placeby, o.`id` as o_id, o.`organisation` FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b, `prj_project` c, `prj_subproject` d, `prj_sub_bms` e, `mstr_emp` f, `prj_organisation` o WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sub_work` = e.`id` AND y.`unique_id` = z.`unique_id` AND a.`approved_by` = b.`id` AND x.`placed_by` = f.`id` AND y.`project_name` = c.`id` AND x.`sp_id` = d.`id` AND x.`org_id`=o.`id` AND x.`project_type` = 'EPC' AND a.`approve` = '1'";
                              ?>
                        </tbody>
                     </table>
                  </div>
                  <div id="rows_count"></div>
                  <!-- /.table-responsive -->
               </div>
               <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
         </div>
         <!-- //Body Ends Here -->      
      </div>
</section>
<!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
   //tooltip mouseover PDF / xsl
   $(function () {
   $('[data-toggle="tooltip"]').tooltip()
   });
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
<script>
   function load_data(current, start){
                   var limit = $('#maxRows').val();
                   var pgNm = "epc_req";  
                   $('#pro_id td, #pro_id th').show();
                   $('.table_column_filter .toggles :checkbox').prop('checked', true);
                   if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
                   var query = "<?php echo $test;?>";
       
   // Search panel section..............
   
   
       var fdt = convertDateFormat($('#id_0').val());
       var tdt = convertDateFormat($('#id_1').val());
       var reqno = $('#reqno').val();
       var placed_by = $('#placed_by').val();
       var pname = $('#pname').val();
       var spname = $('#spname').val();
       var sub_bms = $('#sub_bms').val();
       var organisation = $('#organisation').val();
       var altbsurch = $("#search_input_all").val();
      
       
       
       if(fdt!='' && tdt!=''){
               query += " AND date(x.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
           } else if(fdt!=''){
             query += " AND date(x.`created_on`) = '"+fdt+"'";
           } else if(tdt!=''){
             query += " AND date(x.`created_on`) = '"+tdt+"'";
           }
           if(reqno!=''){
             query += " AND x.`reqno` LIKE '%"+reqno+"%'";
           } 
           if(placed_by!=''){
           query += " AND x.placed_by = '"+placed_by+"'";
           }
           
           if(pname!=''){
           query += " AND y.project_name = '"+pname+"'";
           }
           if(spname!=''){
             query += " AND x.sp_id = '"+spname+"'";
           }
           if(sub_bms!=''){
             query += " AND e.sub_bms LIKE '%"+sub_bms+"%'";
           }
           if(organisation!=''){
             query += " AND o.`id` = '"+organisation+"'";
           }

           if(altbsurch !=""){
               query += " AND ( date(x.`created_on`) LIKE '%"+altbsurch+"%' OR  x.`reqno` LIKE '%"+altbsurch+"%' OR c.`pname` LIKE '%"+altbsurch+"%' OR d.`spname` LIKE '%"+altbsurch+"%' OR e.`sub_bms` LIKE '%"+altbsurch+"%' OR b.`fullname` LIKE '%"+altbsurch+"%' OR o.`organisation` LIKE '%"+altbsurch+"%')"
            } 
           
       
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
               
       if(field=='reqno'){
       query += " ORDER BY x.`reqno`";
       } 
       if(field=='req_date'){
       query += " ORDER BY x.`req_date`";
       }
       if(field=='pname'){
       query += " ORDER BY c.`pname`";
       }
       if(field=='spname'){
       query += " ORDER BY d.`spname`";
       }
       if(field=='org'){
       query += " ORDER BY o.`organisation`";
       }
       if(field=='sub_bms'){
       query += " ORDER BY e.`sub_bms`";
       }
       if(field=='placed_by'){
       query += " ORDER BY placeby";
       }
       if(field=='created_on'){
       query += " ORDER BY x.`created_on`";
       }
       if(field=='approved_by'){
       query += " ORDER BY b.`fullname`";
       }
       query += sortby;
               
               //alert(query)
              $.ajax({
                   url:"get_data_table.php",
                   method:"POST",                   
                   data:{query:query,page:current,limit:limit,start:start,pageName:pgNm},                     
                   beforeSend: function() {
                       $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                   },                  
                   success:function(data)
                   {
                       var obj = jQuery.parseJSON(data);
                       //var obj = JSON.stringify(data);
                       //console.log(obj['tbl']);
                       $('tbody').html(obj['tbl']);
                       $('#rows_count').html(obj['pgHtml']);
                   }
               })
           }
   
      //alert(query)
   function navPage(current){
               $('li.page-item').removeClass('active');
               $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
               load_data(current);
           }       
           $(document).ready(function(){
               load_data(); 
               $('#pro_id th').addClass('text-uppercase text-center'); 
               $("#pname").change(function(){          

                var prj = $("#pname").val();

                

              

                $.ajax({

                    url:"getnewpo1.php",

                    data:{p_id:prj,ptm_typ:"EPC"},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#spname").html(resp);
        }
});

}); 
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
               /*$('#search_input_all').keyup(function(){                  
                       var search = $(this).val();                    
                       $('table tbody tr').hide();
                      
                       var len = $('table tbody tr:not(.notfound) td:contains("'+search+'")').length; 
                                                           
                       if(len > 0){
                         $('table tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                             $(this).closest('tr').show();
                         });
                       }else{
                         $('.notfound').show();
                       }                    
                   }); 
                   $.expr[":"].contains = $.expr.createPseudo(function(arg) {
                   return function( elem ) {
                       return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
                   };
               }); */         
</script>
<script type="text/javascript">
   function excelWithAllForEPC() {
      var query = "<?php echo $test; ?>";
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var reqno = $('#reqno').val();
      var placed_by = $('#placed_by').val();
      var pname = $('#pname').val();
      var spname = $('#spname').val();
      var sub_bms = $('#sub_bms').val();
      var organisation = $('#organisation').val();
      var altbsurch = $("#search_input_all").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/epc_requisition_details_excel_report.php?query=" + query + "&fromDate=" + fdt + "&toDate=" + tdt + "&reqno=" + reqno + "&placed_by=" + placed_by + "&pname=" + pname + "&spname=" + spname + "&sub_bms=" + sub_bms + "&organisation=" + organisation + "&altbsurch=" + altbsurch);
   }

   function customExcel() {
      <?php $qry = "SELECT x.`project_type`, x.`reqno`, x.`req_date`, x.`id` AS req_id, x.`unique_id`, x.`billing_address`, x.`shipping_address`, x.`req_phone`, x.`req_address`, a.`created_on`, b.`fullname`, c.`pname`, d.`spname`, e.`sub_bms`, f.`fullname` AS placeby, g.`fullname` AS cntperson, o.`id` AS o_id, o.`organisation`, ymat.material_name, ymat.`uom` AS muom, rbom.`unit_price`,rbom.`total_bom_qty`,rbom.`total_req_qty`,rbom.`total_pend_qty`, SUM(rbom.final_qty) AS fnl, rbom.gst, SUM(rbom.total_amnt) AS tlamt, SUM(rbom.total_gst) AS tlgst, SUM(rbom.total_value) AS tlvlu FROM `prj_requisition` x JOIN `prj_order` y ON y.`id` = x.`project_name` JOIN `prj_order_details` z ON y.`unique_id` = z.`unique_id` JOIN `prj_req_approval` a ON x.`unique_id` = a.`unique_id` JOIN `mstr_emp` b ON a.`approved_by` = b.`id` JOIN `prj_project` c ON y.`project_name` = c.`id` JOIN `prj_subproject` d ON x.`sp_id` = d.`id` JOIN `prj_sub_bms` e ON x.`sub_work` = e.`id` JOIN `mstr_emp` f ON x.`placed_by` = f.`id` JOIN `prj_organisation` o ON x.`org_id` = o.`id` JOIN `prj_requisition_bom` rbom ON x.`unique_id` = rbom.`unique_id` JOIN `prj_material` ymat ON rbom.`material_name` = ymat.`id` JOIN `mstr_emp` g ON x.`req_person` = g.`id` WHERE x.`project_type` = 'EPC' AND a.`approve` = '1' AND rbom.`status` = '1'" ; ?>

      var query = "<?php echo $qry ; ?>";
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var reqno = $('#reqno').val();
      var placed_by = $('#placed_by').val();
      var pname = $('#pname').val();
      var spname = $('#spname').val();
      var sub_bms = $('#sub_bms').val();
      var organisation = $('#organisation').val();
      var altbsurch = $("#search_input_all").val();
      window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/epc_requisition_details_excel_report.php?action='all'&query=" + query + "&fromDate=" + fdt + "&toDate=" + tdt + "&reqno=" + reqno + "&placed_by=" + placed_by + "&pname=" + pname + "&spname=" + spname + "&sub_bms=" + sub_bms + "&organisation=" + organisation + "&altbsurch=" + altbsurch);
   }

</script>
