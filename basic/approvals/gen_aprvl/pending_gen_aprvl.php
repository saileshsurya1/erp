<?php 
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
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
                     $sessionid = $_SESSION['ERP_SESS_ID'];
                     $url = 'general_approval/approval_panel/pending_gen_apprvl.php';
                     $menuid = getMenuById($con,$url);
                     $totl = gettotal_pendingcount($con,'general_entry','status','stage',$menuid,'','req_by','general_histry');
                     ?>
                  <a href="#tab-info-pending" data-toggle="tab" aria-expanded="false" id="pendingtab" onclick="get_general_lstdtls('pending_tab');">My Pending (<?php echo $totl[0]; ?>)</a>
               </li>
               <li class="">
                  <?php
                  $ssesionid = $_SESSION['ERP_SESS_ID'];
                     $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.id,y.pname,z.id,z.spname,w.id,w.organisation,a.id,a.fullname,b.id,b.parent_name,b.mstr_type_value FROM general_entry x JOIN prj_project y ON x.project=y.id JOIN prj_subproject z ON x.sub_project=z.id JOIN prj_organisation w ON x.organization_id=w.id JOIN mstr_emp a ON x.responsible_person=a.id JOIN master_type_dtls b ON x.purpose=b.id JOIN (SELECT gen_id, MAX(created_on) AS max_time FROM general_histry GROUP BY gen_id) latest_c ON x.id = latest_c.gen_id JOIN general_histry c ON x.id = c.gen_id AND latest_c.max_time = c.created_on WHERE x.status = '4' AND (x.req_by = '$ssesionid' OR c.approved_by = '$ssesionid') AND b.parent_name='master-purposetype'");
                      $total_results = mysqli_num_rows($result);
                     ?>
                  <a href="#tab-info-hold" data-toggle="tab" aria-expanded="false" id="holdtab" onclick="get_general_lstdtls('hold_tab');">My hold (<?php echo $total_results; ?>)</a>
               </li>
            </ul>
            <input type="hidden" name="alltabValue" id="alltabValue" value="">
         </div>
          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <h4 class="fw-bolder m-0 pt-1 text-center">General Approval Pending List</h4>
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
                                 <select class="form-control" name="state" id="pending_maxRows" onChange="get_general_lstdtls('pending_tab')">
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
                         <th id="prj" class="text-center sorting">Project</th>
                         <th id="subp" class="text-center sorting">Sub Project</th>
                         <th id="buss" class="text-center sorting">Business Unit</th>
                         <th id="org" class="text-center sorting">Organisation</th>
                         <th id="pur" class="text-center sorting">Purpose</th>
                         <th id="resp" class="text-center sorting">Responsible Person</th>
                         <th id="cretb" class="text-center sorting">Created By</th>
                         <th id="cret" class="text-center sorting">Creation Date</th>
                         <th id="stat" class="text-center sorting">Status</th>
                         <th id="pend" class="text-center sorting">Pending with</th>
                         <th id="act" class="text-center sorting">Operation</th>
                     </tr>
                  </thead>
                  <tbody id="pending_data">
                     <?php 
                        // $recov_type = isset($_GET['recov_type']) ? $_GET['recov_type'] : 'pending'; // Default to 'all' if not set
                        //    $sessionid = $_SESSION['ERP_SESS_ID'];
                        //    $url = 'asset/asset_panel/recovery_list.php';
                        //    $menuid = getMenuById($con,$url);
                        //    $totl = gettotal_pendingcount($con,'aset_recovery','appr_status','stage_no',$menuid,'','recovered_by','aset_recovery_msg_dtls');
                        
                        
                        // if($totl[0]>0) {
                        //  $peding_stg = "y.`stage_no`= '$totl[1]' AND (y.`appr_status`= '0' OR y.`appr_status`= '2') ";
                        
                         
                         $pending_result= "SELECT x.*,x.id as xid,y.id,y.pname,z.id,z.spname,w.id,w.organisation,a.id,a.fullname,b.id,b.parent_name,b.mstr_type_value FROM general_entry x,prj_project y,prj_subproject z,prj_organisation w,mstr_emp a,master_type_dtls b WHERE x.project=y.id AND x.sub_project=z.id AND x.organization_id=w.id AND x.responsible_person=a.id AND x.purpose=b.id AND b.parent_name='master-purposetype' AND (x.status='0' OR x.status = '2') "; 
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
                           <select class="form-control" name="state" id="hold_maxRows" onChange="get_general_lstdtls('hold_tab')">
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
                     <th id="reqno" class="text-center sorting">Request No</th>
                     <th id="prj" class="text-center sorting">Project</th>
                     <th id="subp" class="text-center sorting">Sub Project</th>
                     <th id="buss" class="text-center sorting">Business Unit</th>
                     <th id="org" class="text-center sorting">Organisation</th>
                     <th id="pur" class="text-center sorting">Purpose</th>
                     <th id="resp" class="text-center sorting">Responsible Person</th>
                     <th id="cretb" class="text-center sorting">Created By</th>
                     <th id="cret" class="text-center sorting">Creation Date</th>
                     <th id="stat" class="text-center sorting">Status</th>
                     <th id="pend" class="text-center sorting">Pending with</th>
                     <th id="act" class="text-center sorting">Operation</th>
                  </tr>
               </thead>
               <tbody id="hold_data">
                  <?php 
                  $ssesionid = $_SESSION['ERP_SESS_ID'];
                     $hold_result= "SELECT x.*,x.id as xid,y.id,y.pname,z.id,z.spname,w.id,w.organisation,a.id,a.fullname,b.id,b.parent_name,b.mstr_type_value FROM general_entry x JOIN prj_project y ON x.project=y.id JOIN prj_subproject z ON x.sub_project=z.id JOIN prj_organisation w ON x.organization_id=w.id JOIN mstr_emp a ON x.responsible_person=a.id JOIN master_type_dtls b ON x.purpose=b.id JOIN (SELECT gen_id, MAX(created_on) AS max_time FROM general_histry GROUP BY gen_id) latest_c ON x.id = latest_c.gen_id JOIN general_histry c ON x.id = c.gen_id AND latest_c.max_time = c.created_on WHERE x.status = '4' AND (x.req_by = '$ssesionid' OR c.approved_by = '$ssesionid') AND b.parent_name='master-purposetype'";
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
             get_general_lstdtls(tab_listdata);
         });
   
   function get_general_lstdtls(tab_listdata='',current='', start='') {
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
         url: "<?php echo SITE_URL; ?>/basic/approvals/gen_aprvl/get_general_pagination.php", 
         method: "POST",
         data: {
            action: tab_listdata,
             query: query,
             page: pgNo,
             limit: limit,
             pageName: 'general_appr',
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
     get_general_lstdtls(current);
   }        
</script>

<script type="text/javascript">
   $('#excelbtn').click(function(){
     $("#listing_tableID").table2excel({
         exclude: ".oprtn",
         name: "Data",
         filename: "General_pending_excel",
     });
 });
   
</script>
