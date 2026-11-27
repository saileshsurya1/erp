<?php require_once('../../auth.php'); ?>
<!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); 
   require_once ('../../new_header.php');
   ?>
<?php 
   if (isset($_GET['upid'])) { // This one for Approval 
         
     $uid = $_GET['upid'];
         
     $appupd = mysqli_query($con,"UPDATE `prj_bill_material` SET `purchase_status` = '1' WHERE id = $uid");
     $msg = "All BOM Updated Successfully.";
     header( "refresh:3;url=bom_entry.php" );
   }
   ?>
<title>Manage BOM : Suryam Group</title>
<link rel="shortcut icon" href="images/favicon.png" />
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
   .h-7{
   height: 28px;
   }
</style>
<div id="page-wrapper">
   <section class="top_sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center">Manage BOM
            </h4>
         </div>
      </div>
      <div class="row">
         <!-- Body Starts Here -->    
         <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>        
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="p-1 panel-heading">
                  <div class="form-row">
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
                           <select name="placed_by" id="placed_by" class="form-control select2">
                              <option value="">Raised By</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                 while($fetchemprs = mysqli_fetch_object($fetchemp))
                                     { ?>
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
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-6">
                        <div class="text-center">
                           <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                        </div>
                     </div>
                     <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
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
                     <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                        <div class="input-group mb-1 custom-search-form">
                           <input type="text" class="form-control" id="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                           <span class="input-group-btn">
                           <button class="btn btn-primary" type="button">
                           <i class="fa fa-search"></i>
                           </button>
                           </span>
                        </div>
                     </div>
                     <div class="col-lg-8 col-md-2 col-sm-2 col-xs-6">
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
               <div class="panel-body">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered table-hover w-100"  id='pro_id'>
                        <thead>
                           <tr class="bg-dark">
                              <th>Sl. No.</th>
                              <th class="sorting" id="org">Organisation</th>
                              <th class="sorting" id="pname">Project Name</th>
                              <th class="sorting" id="spname">Sub Project Name</th>
                              <th>Project Cost</th>
                              <th>Total Investment</th>
                              <th>Profit/Loss</th>
                              <th class="sorting" id="date">Date</th>
                              <th class="sorting" id="raise_by">Raised By</th>
                              <th>Operations</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`, y.`id` as pjid, y.`award_value`, x.`ptype`, x.`ptype_org`, b.`organisation`, d.`fullname` FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a, `prj_organisation` b, `prj_bill_mat_approve` c, `mstr_emp` d WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND x.`ptype_org` = b.`id` AND c.`approve_by` = d.`id` AND c.`prjbill_id` = z.`id` AND z.`status` ='1' AND z.`purchase_status` = '0' AND  z.first_aprv_status!='4' AND  z.second_aprv_status!='4' AND c.`status` = '0'";                           
               
               
                               
                                         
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
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>       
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
            var pgNm = "bom_prj";  
          $('#pro_id td, #pro_id th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
           
           
          if(start!=''){
          var start= "<?php echo $_SESSION['pgNum'];?>";  }
              var query = "<?php echo $test;?>";
           
   
           // Search panel section..............
           
       var fdt = convertDateFormat($('#id_0').val());
           var tdt = convertDateFormat($('#id_1').val());
           var pname = $('#pname').val();
           var spname = $('#spname').val();
           //var date = $('#date').val();
            var organisation = $('#organisation').val();
           var altbsurch = $("#search_input_all").val();
   var placed_by = $('#placed_by').val();
           
   
   
       if(fdt!='' && tdt!=''){
           query += " AND date(z.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
       } else if(fdt!=''){ 
           query += " AND date(z.`created_on`) = '"+fdt+"'";
       } else if(tdt!=''){
           query += " AND date(z.`created_on`) = '"+tdt+"'";
       }
        if(organisation!=''){
             query += " AND x.`ptype_org` = '"+organisation+"'";
           }
       if(pname!=''){
           query += " AND y.`project_name` = '"+pname+"'";
       }
       if(spname!=''){
           query += " AND z.`sub_id` = '"+spname+"'";
       }
       if(placed_by!=''){
            query += " AND c.`approve_by` = '"+placed_by+"'";
        }

       if(altbsurch !=""){
            query += " AND ( date(z.`created_on`) LIKE '%"+altbsurch+"%' OR  x.`pname` LIKE '%"+altbsurch+"%' OR a.`spname` LIKE '%"+altbsurch+"%' OR b.`organisation` LIKE '%"+altbsurch+"%' OR d.`fullname` LIKE '%"+altbsurch+"%')"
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
           sortby = " ORDER BY z.`id` DESC";
       }
        if(field=='org'){
           query += " ORDER BY b.`organisation` ";
       }
       if(field=='pname'){
           query += " ORDER BY x.`pname` ";
       } 
       if(field=='spname'){
           query += "  ORDER BY a.`spname`";
       }
       if(field=='date'){
           query += "  ORDER BY z.`created_on`";
       }
       if(field=='raise_by'){
           query += "  ORDER BY d.`fullname`";
       }
   
       query += sortby;
       
        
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
       
       function navPage(current){
       $('li.page-item').removeClass('active');
       
       $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
       load_data(current);
   }        
   
   $(document).ready(function(){
       load_data(); 
       $('#pro_id th').addClass('text-center text-uppercase');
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
   
       /*$('#search_input_all').blur(function(){                  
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
