<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   // include_once('../../new_header.php');
   ?>
   <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
   <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
   <style type="text/css">
   .toggles {
     display: flex;
     flex-direction: column;
     position: absolute;
     background: #efefef;
     min-width: 150px;
     padding: 10px 20px;
     border-radius: 10px;
     box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
   }
   .fltr {
     position: absolute;
     z-index: 9999;
     display: none;
   }   
   .fltr.open{
     display:block;
   }
   .table th.actv,.table td.actv {
     display: table-cell;
   }
   .toggles input {
     margin: 0;
     margin-right: 10px;
   }
   .toggles span {
       font-size: 12px;
   }


   #listing_tableID thead{
    top: 0px;
}
</style>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
 <div class="panel tabbed-panel panel-info">
     <div class="panel-heading clearfix p-0">
         <div class="col-lg-4 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
             <ul class="nav nav-tabs" id="tab">
               <li class="active">
                  <?php
                     $assetID = ["74", "545", "579", "809"];
                     if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='5' GROUP BY x.task_id ORDER BY x.`id` DESC");
                          $total_results = mysqli_num_rows($result);
                     }
                  ?>
                  <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="alltab" onclick="not_assign_lstdtls('alltab');">ALL (<?php echo $total_results; ?>)</a>
               </li>
            </ul>
            <input type="hidden" name="alltabValue" id="alltabValue" value="">
         </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h4 class="fw-bolder m-0 pt-1 text-center">Not Assigned Complain List</h4>
         </div>
         <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
            <div class="list_icon text-right mr-1">
               <!-- <input type="text" name="tabValue" id="tabValue" value="" > -->
               <a class="btn btn-social-icon" id="excelbtn" data-toggle="tooltip" data-placement="top" title="Download Excel" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
            </div>
         </div>
     </div>
     <div class="panel-body p-0">
        <div class="tab-content">
         <div class="tab-pane fade active in" id="tab-info-pending">
           <div class="panel-heading">
               <div class="row">
                   <form class="" name="search" method="post" action="">
                       <div class="form-row">
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                 <div class="input-group">
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">     
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                              <div class="num_rows mb-1">
                                 <!--Show Numbers Of Rows -->
                                 <select class="form-control" name="state" id="pending_maxRows" onChange="not_assign_lstdtls('alltab')">
                                    <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                    <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                    <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                    <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                    <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                    <option value="5000" <?php if($_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                              <div class="form-group input-group">
                                 <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                 <span class="input-group-btn">
                                 <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                 </button>
                                 </span>
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-1 p-0">
                              <div class="mr-3">
                                 <a class="btn btn-bitbucket pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                 <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                 <!--  -->
                                 </span>
                                 <!--  -->
                              </div>
                           </div>
                        </div>
                   </form>
               </div> 
           </div>
           <div class="table-responsive">
               <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                  <thead class="bg-dark">
                     <tr>
                      <th id="id" class="sorting">Slno</th>
                      <th id="reqno" class="text-center sorting">Request No</th>
                      <th id="reqby" class="text-center sorting">Request By</th>
                      <th id="reqdt" class="text-center sorting">Request Date</th>
                      <th id="reqty" class="text-center sorting">Requirement Type</th>
                      <th id="revw" class="text-center sorting">Coordinator review</th>
                      <th id="modul" class="text-center sorting">Module</th>
                      <th id="submodul" class="text-center sorting">Sub Module</th>
                      <th id="deve" class="text-center sorting">Developer</th>
                      <th id="lead" class="text-center sorting">Lead</th>
                      <th id="coor" class="text-center sorting">Coordinator</th>
                      <th id="assignto" class="text-center sorting">Assigned To Dev</th>
                      <th id="assigndt" class="text-center sorting">Assign Date</th>
                      <th id="solvedt" class="text-center sorting">Solve Date</th>
                      <th id="stat" class="text-center sorting">Status</th>
                      <th id="pend" class="text-center sorting">Pending With</th>
                      <th id="opern" class="text-center sorting">Operation</th>
                     </tr>
                  </thead>
                  <tbody id="alltab">
                     <?php 
                         $pending_result= "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='5'"; 
                        ?> 
                  </tbody>
               </table>
               <div id="rows_count"></div>
            </div>
       </div>
   </div>
</div>
</div>
</div>

<script>
   $(document).ready(function() { 
             tab_listdata = 'alltab';
             $('#alltabValue').val(tab_listdata);
             not_assign_lstdtls(tab_listdata);
         });
   
   function not_assign_lstdtls(tab_listdata='',current='', start='') {
          $('#alltabValue').val(tab_listdata);
             if(tab_listdata == ''){
                 var tab_listdata = $('#alltabValue').val();
   
             }
   
   
     $('#listing_tableID td, #listing_tableID th').show();
     $('.table_column_filter .toggles :checkbox').prop('checked', true);
     var limit = $('#maxRows').val();
     var pgNo = current;
     if(tab_listdata == 'alltab'){
        var limit = $('#pending_maxRows').val();
       query = "<?php echo $pending_result; ?>";  
    }
     var orderby = " GROUP BY x.task_id ORDER BY x.`id` DESC";
     // var query = "<?php echo $res; ?>";
     query += orderby;
     console.log(query);
   
     $.ajax({
         url: "<?php echo SITE_URL; ?>/basic/approvals/it_development/erp_complain/get_complain_pagination.php", 
         method: "POST",
         data: {
            action: tab_listdata,
             query: query,
             page: pgNo,
             limit: limit,
             pageName: 'not_assign',
             start: start
         },
         beforeSend: function() {
             $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },                    
         success: function(data) {
             // console.log(data);
             var obj = jQuery.parseJSON(data);
             console.log(obj['tbl']);
             $('#alltab').html(obj['tbl']);
             $('#rows_count').html(obj['pgHtml']);
         }
     });
   }
   
   function navPage(current) {
     $('li.page-item').removeClass('active');              
     $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
     var tab_listdata = $('#alltabValue').val();
     not_assign_lstdtls(current);
   }        
</script>

<script type="text/javascript">
   $('#excelbtn').click(function(){
     $("#listing_tableID").table2excel({
         exclude: ".oprtn",
         name: "Data",
         filename: "not_assign_complain_excel",
     });
 });
   
</script>
