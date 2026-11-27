<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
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
                  $godown_type = isset($_GET['godown_type']) ? $_GET['godown_type'] : 'pending'; // Default to 'all' if not set
                     $sessionid = $_SESSION['ERP_SESS_ID'];
                     $url = 'master/manage_godown/pendinggodown.php';
                     $menuid = getMenuById($con,$url);
                     $totl = gettotal_pendingcount($con,'prj_inventory','appr_status','stage',$menuid,'','created_by','prj_inventory_histry');
                     ?>
                  <li class="<?php echo ($godown_type == 'pending') ? 'active' : ''; ?>" ><a href="pendinggodown.php" onclick="getPagination('0')"  aria-expanded="true">My Pending <span class="badge"><?php echo $totl[0]; ?></span></a></li>
                  <?php
                     $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x JOIN mstr_emp y ON x.created_by=y.id JOIN mstr_emp a ON x.godown_incharge=a.id JOIN mstr_emp b ON x.godown_mngr=b.id JOIN mstr_emp c ON x.godown_keeper=c.id JOIN master_type_dtls z ON x.godown_type=z.id JOIN (SELECT inventory_id, MAX(created_on) AS max_time FROM prj_inventory_histry GROUP BY inventory_id) latest_d ON x.id = latest_d.inventory_id JOIN prj_inventory_histry d ON x.id = d.inventory_id AND latest_d.max_time = d.created_on WHERE x.appr_status = '4' AND (x.created_by = '$sessionid' OR d.approved_by = '$sessionid') AND z.parent_name='master-godowntype' ");
                        $total_results = mysqli_num_rows($result);
                        ?>
                  <li class="<?php echo ($godown_type == 'hold') ? 'active' : ''; ?>"><a href="pendinggodown.php?godown_type=hold" onclick="getPagination('5')" aria-expanded="false">Hold <span class="badge"><?php echo $total_results; ?></span></a>
                  </li>
            </ul>
            <input type="hidden" name="alltabValue" id="alltabValue" value="">
         </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h4 class="fw-bolder m-0 pt-1 text-center">Godown Pending List</h4>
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
                                 <select class="form-control" name="state" id="pending_maxRows" onChange="get_godown_lstdtls('pending_tab')">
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
                         <th id="godown" class="text-center sorting">Godown Name</th>
                         <th id="godownty" class="text-center sorting">Godown Type</th>
                         <th id="godownin" class="text-center sorting">Godown Incharge</th>
                         <th id="godownman" class="text-center sorting">Manager</th>
                         <th id="godownkeep" class="text-center sorting">Storekeeper</th>
                         <th id="cretb" class="text-center sorting">Created By</th>
                         <th id="cret" class="text-center sorting">Created On</th>
                         <th id="stat" class="text-center sorting">Status</th>
                         <th id="pend" class="text-center sorting">Pending with</th>
                         <th id="act" class="text-center sorting">Operation</th>
                     </tr>
                  </thead>
                  <tbody id="pending_data">
                     <?php 
                         $pending_result= "SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x LEFT JOIN mstr_emp y ON x.created_by=y.id LEFT JOIN mstr_emp a ON x.godown_incharge=a.id LEFT JOIN mstr_emp b ON x.godown_mngr=b.id LEFT JOIN mstr_emp c ON x.godown_keeper=c.id LEFT JOIN master_type_dtls z ON x.godown_type=z.id WHERE z.parent_name='master-godowntype' AND (x.appr_status='0' OR x.appr_status = '2') "; 
                           //}
                        //}
                        ?> 
                  </tbody>
               </table>
               <div id="rows_count"></div>
            </div>
       </div>

       <div class="tab-pane fade" id="tab-info-hold">
         <div class="panel-heading">
            <div class="row">
               <form class="" name="search" method="get" action="">
                  <div class="form-row">
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group date">
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                           <div class="input-group date">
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
                           <select class="form-control" name="state" id="hold_maxRows" onChange="get_godown_lstdtls('hold_tab')">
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
                           
                           </span>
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
                      <th id="godown" class="text-center sorting">Godown Name</th>
                      <th id="godownty" class="text-center sorting">Godown Type</th>
                      <th id="godownin" class="text-center sorting">Godown Incharge</th>
                      <th id="godownman" class="text-center sorting">Manager</th>
                      <th id="godownkeep" class="text-center sorting">Storekeeper</th>
                      <th id="cretb" class="text-center sorting">Created By</th>
                      <th id="cret" class="text-center sorting">Created On</th>
                      <th id="stat" class="text-center sorting">Status</th>
                      <th id="pend" class="text-center sorting">Pending with</th>
                      <th id="act" class="text-center sorting">Operation</th>
                  </tr>
               </thead>
               <tbody id="hold_data">
                  <?php 
                  $ssesionid = $_SESSION['ERP_SESS_ID'];
                     $hold_result= "SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x JOIN mstr_emp y ON x.created_by=y.id JOIN mstr_emp a ON x.godown_incharge=a.id JOIN mstr_emp b ON x.godown_mngr=b.id JOIN mstr_emp c ON x.godown_keeper=c.id JOIN master_type_dtls z ON x.godown_type=z.id JOIN (SELECT inventory_id, MAX(created_on) AS max_time FROM prj_inventory_histry GROUP BY inventory_id) latest_d ON x.id = latest_d.inventory_id JOIN prj_inventory_histry d ON x.id = d.inventory_id AND latest_d.max_time = d.created_on WHERE x.appr_status = '4' AND (x.created_by = '$sessionid' OR d.approved_by = '$sessionid') AND z.parent_name='master-godowntype'";
                     ?> 
               </tbody>
            </table>
            <div id="rows_count1"></div>
         </div>
      </div>
   </div>
</div>
</div>
</div>

<script>
   $(document).ready(function() { 
             tab_listdata = 'pending_tab';
             $('#alltabValue').val(tab_listdata);
             get_godown_lstdtls(tab_listdata);
         });
   
   function get_godown_lstdtls(tab_listdata='',current='', start='') {
          $('#alltabValue').val(tab_listdata);
             if(tab_listdata == ''){
                 var tab_listdata = $('#alltabValue').val();
   
             }
   
   
     $('#listing_tableID td, #listing_tableID th').show();
     $('.table_column_filter .toggles :checkbox').prop('checked', true);
     var limit = $('#maxRows').val();
     var pgNo = current;
     if(tab_listdata == 'pending_tab'){
        var limit = $('#pending_maxRows').val();
       query = "<?php echo $pending_result; ?>";  
    } else if (tab_listdata == 'hold_tab') {
        var limit = $('#hold_maxRows').val();
       query = "<?php echo $hold_result; ?>";
    }
     var orderby = " ORDER BY x.`id` DESC";
     // var query = "<?php echo $res; ?>";
     query += orderby;
     console.log(query);
   
     $.ajax({
         url: "<?php echo SITE_URL; ?>/basic/approvals/project/godown_mstr/get_godown_pagination.php", 
         method: "POST",
         data: {
            action: tab_listdata,
             query: query,
             page: pgNo,
             limit: limit,
             pageName: 'godown_appr',
             start: start
         },
         beforeSend: function() {
             $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },                    
         success: function(data) {
             // console.log(data);
             var obj = jQuery.parseJSON(data);
             console.log(obj['tbl']);
             $('#pending_data').html(obj['tbl']);
             $('#hold_data').html(obj['tbl']);
             $('#rows_count').html(obj['pgHtml']);
             $('#rows_count1').html(obj['pgHtml']);
         }
     });
   }
   
   function navPage(current) {
     $('li.page-item').removeClass('active');              
     $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
     var tab_listdata = $('#alltabValue').val();
     get_godown_lstdtls(current);
   }        
</script>

<script type="text/javascript">
   $('#excelbtn').click(function(){
     $("#listing_tableID").table2excel({
         exclude: ".oprtn",
         name: "Data",
         filename: "Godown_pending_excel",
     });
 });
   
</script>
