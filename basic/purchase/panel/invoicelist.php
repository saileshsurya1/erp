<?php
require_once ('../../auth.php');
require_once ('../../config.php');
require_once ('../../new_header.php');
?>

<title>Invoice List : Suryam Group</title>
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
   <section class="top-sec">
      <form name="search" method="post" action="invoicedownld_reprt.php">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h4 class="fw-bolder m-1 pt-1 text-center">Invoice List</h4>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">                 <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" onClick='javascript:location.href="view_invoice_all_pdf.php?tab_pane=1"' data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>          
                           <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... -->
                  <div class="panel-body p-0">
                     
                        <div class="panel-heading">
                           
                                 <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="organisation" id="organisation" class="form-control select2">
                                             <option value="">Organisation Name</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1'");
                                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->id; ?>">
                                                   <?php echo $fetch->organisation; ?></option>
                                             <?php
                                             } ?>
                                          </select>
                                       </div>
                                    </div> 
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="inv_no" id="inv_no" class="form-control" placeholder="Invoice No." />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="supplier_name" id="supplier_name" class="form-control select2">
                                             <option value="">---Supplier Name---</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `id`,`supplier_name` FROM `prj_supplier` WHERE `status`='1'");
                                             while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->id; ?>">
                                                   <?php echo $fetch->supplier_name; ?>
                                                </option>
                                             <?php } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="godown_name" id="godown_name" class="form-control select2">
                                             <option value=""> Godown Name</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `id`,`inventory_name` FROM `prj_inventory` WHERE `status`='1'");
                                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->id; ?>">
                                                   <?php echo $fetch->inventory_name; ?></option>
                                             <?php
                                             } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="po_no" id="po_no" class="form-control" placeholder="PO No." />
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
                                                                        
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                       <div class="num_rows mb-1">
                                          <!--Show Numbers Of Rows -->
                                          <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                             <option value="10" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') { echo "selected";} ?>>10</option>
                                             <option value="25" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') {echo "selected";} ?>>25</option>
                                             <option value="50" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') { echo "selected";} ?>>50</option>
                                             <option value="100" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') { echo "selected";} ?>>100</option>
                                             <option value="200" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') { echo "selected";} ?>>200</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                       <div class="input-group mb-1 custom-search-form">
                                          <input type="text" class="form-control" id="search_input_all"  name="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                                          <span class="input-group-btn">
                                             <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                             </button>
                                          </span>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                           
                                               <div class="mr-2 pull-left">
                                                  <input type="button" name="srcbtn" value="Search"
                                                     class="btn btn-success form-control" onClick="load_data('', 0)">
                                               </div>
                                            
                                          <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                          <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-filter btn btn-success form-control"
                                             aria-hidden="true"></i></span>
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
                           </div>
                           </form>
                        
                        <div class="panel-body">
                           
                           <div class="table-responsive w-100">
                              <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sorting" id="id">Sl. No.</th>
                                       <th class="sorting" id="inv_no">Invoice No.</th>
                                       <th class="sorting" id="inv_dte">Invoice Date</th>
                                       <th>Invoice Total Amount</th>
                                       <th>PO No</th>
                                       <th class="sorting" id="supplier_name">Supplier Name</th>
                                       <th class="sorting" id="org_name_id">Organisation Name</th>
                                       <th class="sorting" id="godwn_id">Godown</th>
                                       
                                       
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                       $result = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1'";
                        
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
<div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">

         <div class="modal-dialog modal-lg">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  <h5 class="modal-title"><p style="color: darkred;font-size:25px;">PO Details</p></h5>

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>
<?php require_once ('../../new_footer.php'); ?>

<script>     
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
         $('#pro_id td:nth-child('+(th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
           var pgNm = "invoice_list";         
           $('#pro_id td, #pro_id th').show();
           $('.table_column_filter .toggles :checkbox').prop('checked', true);
           if(start!=""){var start= "<?php echo $_SESSION["pgNum"]; ?>"; }
            var query = "<?php echo $result; ?>";

              // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var inv_no = $('#inv_no').val();
      var po_no = $('#po_no').val();
      var supplier_name = $('#supplier_name').val();
      
     var organisation = $('#organisation').val();
      var godwn_id = $('#godown_name').val();

      if (po_no != '') {  
         query = "SELECT DISTINCT(x.`inv_no`), x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c, `prj_dispatch_initial_po_material` b, `prj_po_order` d WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1' AND b.`ref_inv_no`= x.`inv_no` AND a.`inv_no`= x.`inv_no` AND b.`unique_id`= a.`unique_id` AND b.`po_no` = d.`po_no` AND b.`dispatched_qty` > 0 AND d.`po_no` LIKE '%" +po_no+ "%'";
      }
      
      if (inv_no != '') {
         query += " AND x.`inv_no` LIKE '%" + inv_no + "%'";
      }
      if (supplier_name != '') {
         query += " AND x.`suplr_name_id` = '" + supplier_name + "'";
      }
      
      if (godwn_id != '') {
         query += " AND x.`godwn_id` = '" + godwn_id + "'";
      }

      if (organisation != '') {
         query += " AND a.`org_name_id` = '" + organisation + "'";
      }
      if (organisation != '') {
         query += " AND a.`org_name_id` = '" + organisation + "'";
      }
      

     
            if(fdt!='' && tdt!=''){
            query += " AND date(a.`invc_dte`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND date(a.`invc_dte`) = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND date(a.`invc_dte`) = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(a.`invc_dte`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR  x.`inv_no` LIKE '%"+altbsurch+"%' OR z.`supplier_name` LIKE '%"+altbsurch+"%' OR y.`inventory_name` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%')";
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
      if (field == 'id') {
         query += " ORDER BY x.`id`";
      }
      
      if (field == 'inv_no') {
         query += " ORDER BY x.`inv_no`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY z.`supplier_name`";
      }
      
      if (field == 'org_name_id') {
         query += " ORDER BY c.`organisation`";
      }
      if (field == 'godwn_id') {
         query += " ORDER BY y.`inventory_name`";
      }
      
      
      if (field == 'inv_dte') {
         query += " ORDER BY date(a.`invc_dte`)";
      }
      
      
      query += sortby; 
              
   //console.log(query)
           $.ajax({
               url:"get_data_table_1.php",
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
<script type="text/javascript">

  
         function openpomodal(poid){
         
           

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#poopenmodal").find(".modal-body").empty();

                   $("#poopenmodal").find(".modal-body").append(html);

               }

             });

         }

         $('#datapdfformat').click(function(){
            var divToPrint = document.getElementById("pro_id");
            var content = '<html><head><title>All Invoice List: Suryam Group</title></head><body><h1 style="text-align:center;">Invoice Data</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        }); 

     

      </script>