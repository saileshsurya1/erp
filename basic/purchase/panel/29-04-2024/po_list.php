<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
   require_once ('../../new_header.php');
   ?>
<?php
   if(isset($_GET['id'])) // Delete query
   {
   $id = $_GET['id'];
   $del="UPDATE `prj_order` SET `status`='0' WHERE `id`=".$id;
   $delsql = mysqli_query($con , $del);
   if($delsql) { $delmsg="Order Deleted Successfully."; }
   }
   ?>
<title>PO Details : Suryam Group</title>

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
    #pro_id th,
    #pro_id td {
        white-space: nowrap;
    }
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
    /*.table.table thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #e1e0e0;
    }
    .table-responsive {
        overflow-x: unset;
    }*/
    .h-7{
            height: 28px;
        }
</style>
<script>
   function showHint(str) {
       var xmlhttp = new XMLHttpRequest();
       xmlhttp.onreadystatechange = function() {
       if (this.readyState == 4 && this.status == 200) {
           document.getElementById("project").innerHTML = this.responseText;
       }
       };
       xmlhttp.open("GET", "po_list_ajax.php?q=" + str, true);
       xmlhttp.send();                     
   }
</script>
<div id="page-wrapper">
   <section class="top-sec">
   
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
        <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                
                             </div>
                             
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">PO Details</h5>
                             </div>
                             
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                
                                <div class="list_icon pull-right mr-1">
                                    <form name="search" method="post" action="polistdownld_reprt.php">
                                   <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                   </form>
                                                        
                                </div>
                                
                                
                                <div class="list_icon pull-right mr-1">
                                    <form name="search" method="post" action="polistmaterialdownld_report.php">
                                   <button type="submit" title="Download All Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                   </form>
                                                        
                                </div>
                                
                             </div>
                             
                          </div>
                          <div class="panel-body p-0">
                     <div class="tab-content p-1">
         
               <div class="panel-heading clearfix">
                  <div class="row">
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
                  <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="project" id="project" class="form-control select2">
                                        <option value="">Project</option>
                                        
                                            <?php $fetchdept = mysqli_query($con,"SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'"); 
                                                while($fetchdeptrs = mysqli_fetch_object($fetchdept))
                                                { ?>
                                                <option value="<?php echo $fetchdeptrs->id; ?>" ><?php echo $fetchdeptrs->pname; ?></option>
                                                <?php } ?>
                                          </select>
                                      </div>
                                    </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <input type="text" name="po_no" id="po_no" class="form-control" placeholder="PO No" />
                        </div>
                     </div>
                     
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <select name="Generated By" id="raised_by" class="form-control select2">
                              <option value="">Generated By</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                 while($fetchemprs = mysqli_fetch_object($fetchemp))
                                 { ?>
                              <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <select name="supplier_name" id="supplier_name" class="form-control select2">
                              <option value="">	Supplier Name</option>
                              <?php $fetchemp = mysqli_query($con,"SELECT `id`,`supplier_name` FROM `prj_supplier` WHERE `status`='1'"); 
                                 while($fetch = mysqli_fetch_object($fetchemp))
                                 { ?>
                              <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->supplier_name; ?></option>
                              <?php } ?>
                           </select>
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
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="status" id="status" class="form-control select2">
                                               <option value="">Status</option>
                                               <?php
                                                  $fetchemp = mysqli_query($con,"SELECT `id`,`sname` FROM `mstr_status` WHERE `status`='1'");
                                                  while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                               <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->sname; ?></option>
                                               <?php }
                                                  ?>
                                            </select>
                                          </div>
                                       </div>
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                        
                           <input type="button" name="srcbtn" value="Search" class="btn btn-success" onClick="load_data('', 0)">
                           
                        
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
                                       <div class="col-lg-4 col-md-4 col-sm-3 col-xs-6">
                                          <div class="pull-right">
                                              <a class="btn btn-bitbucket pull-left mr-2" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="table_filtericon mb-1 pull-left" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
               <div class="panel-body">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered table-hover w-100" id="pro_id">
                        <thead>
                           <tr class="bg-dark">
                              <th id="id">Sl. No.</th>
                              <th class="sorting" id="po_type">PO Type</th>
                              <th class="sorting" id="po_no">PO No</th>
                              <th class="sorting" id="created_on">PO Date</th>
                              <th class="sorting" id="org">Organisation</th>
                              <th id="po_value">PO Value</th>
                              <th class="sorting" id='pname'>Project</th>
                              <th class="sorting" id='supplier_name'>Supplier Name</th>
                              <th class="sorting" id="fullname">Generated By</th>
                              <th>Dispatch Date</th>
                                      <th>PO Type</th>
                                      
                                      
                                      <th>LC</th>
                                      <th>Cheque</th>
                                      <th>Credit</th>
                                      <th>Cash</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th>Completed Date</th>
                                      <th >PO Acceptance</th>
                                      <th >MRN Status</th>
                                      <th >Finance Status</th>
                              <th>Operations</th>
                           </tr>
                        </thead>
                        <tbody>
                        <?php  $result = "SELECT y.`complt_dte`, y.`po_acceptance_status`, y.`currency`,y.`po_type`,y.`quote_no`,y.`po_no`,y.`total_sum_all`,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,y.`follow_up_status`,x.`lc`, x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`, x.`dsptch_dt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x, `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`mstr_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no`";?>
                        </tbody>
                     </table>
                  </div>
                  <div id="rows_count"></div>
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
         function load_data(current, start) {   
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var limit = $('#maxRows').val();
        
        

        if (start != "") {
         var start = "<?php echo $_SESSION['pgNum']; ?>";
      }
        
      
        var query = "<?php echo $result; ?>";
      //   query += wherecon;
      
       // Search panel section..............
       var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());

                var organisation = $('#organisation').val();
                var pname = $('#project').val();
                var po_no = $('#po_no').val();
                var raised_by = $('#raised_by').val();
                var supplier_name = $('#supplier_name').val();
                var status = $('#status').val();
                var altbsurch = $("#search_input_all").val();
              
           
              if(fdt!='' && tdt!=''){
                   query += " AND date(y.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
               } else if(fdt!=''){
                  query += " AND date(y.`created_on`) = '"+fdt+"'";
               } else if(tdt!=''){
                  query += " AND date(y.`created_on`) = '"+tdt+"'";
               }
                if(pname!=''){
                  query += " AND y.`prj_id`='"+pname+"'";
               } 
               if(organisation!=''){
                     query += " AND y.`org_id` = '"+organisation+"'";
                   }
               if(po_no!=''){ 
                  query += " AND y.`po_no` LIKE '%"+po_no+"%'";
               }
               if(raised_by!=''){
                query += " AND y.`approved_by` = '"+raised_by+"'";
               }
               if(supplier_name!=''){
                  query += " AND y.`supl_name` = '"+supplier_name+"'";
               }
               if (status != '') {
                 query += " AND y.`follow_up_status` = '" + status + "'";
              }
              if(altbsurch !=""){
                 query += " AND ( date(y.`created_on`) LIKE '%"+altbsurch+"%' OR y.`po_no` LIKE '%"+altbsurch+"%' OR b.`supplier_name` LIKE '%"+altbsurch+"%' OR z.`pname` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%' OR d.`sname` LIKE '%"+altbsurch+"%' OR a.`fullname` LIKE '%"+altbsurch+"%')";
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
                 sortby = " ORDER BY y.`id` DESC";
               }
               
               if(organisation!=''){
                 query += " AND y.`org_id` = '"+organisation+"'";
               } 
               if(field=='po_no'){
                query += " ORDER BY y.`po_no`";
               }
               if(field=='created_on'){
                  query += " ORDER BY y.`created_on`";
               }
               if(field=='po_value'){
                query += " ORDER BY y.`total_sum_all`";
               }
               if(field=='org'){
                   query += " ORDER BY c.`organisation`";
                   }
               if(field=='pname'){
                  query += " ORDER BY z.`pname`";
               }
               if(field=='supplier_name'){
                  query += " ORDER BY b.`supplier_name`";
               }
               if(field=='fullname'){
                  query += " ORDER BY a.`fullname`";
               }
               if (field == 'status') {
                 query += " ORDER BY d.`sname`";
              }
               query += sortby;
               
    
                $.ajax({
                    url:"get_data_table.php",
                    method:"POST",                   
                    data:{query:query,page:current,limit:limit,pageName:'po_list',start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    { 
                        console.log(data);
                        var obj = jQuery.parseJSON(data);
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
            $('#pro_id th').addClass('text-uppercase text-center'); 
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
