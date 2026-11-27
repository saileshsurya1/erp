<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
   require_once ('../../new_header.php');
   ?>
<title>PR Tracker : Suryam Group</title>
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
   #pro_id th.actv,
   #pro_id td.actv {
      display: table-cell;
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
</style>
<script>
   $(document).ready(function() { 
      startclock ();
      $('#pr_type').on('change', function() {
         //var pr_status=this.value;
         var pr_type=$("#pr_type").val();
         $("#pr_id").val(pr_type);
         $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
         $("#downloadiv").show();
         $('#suppdtls').load('util.php?type='+pr_type).fadeIn('fast');
         $("#suppdtls").show();
      });
   })
</script>
<script>
   function excelpdf(optn){
   	var pr_type=$("#pr_type").val();
   	if(optn==1){
   		$("#excelpdfrm").attr('action', 'pdfdownload.php');
   		$("#excelpdfrm").submit();
   	}
   	else if(optn==2){
   		$("#excelpdfrm").attr('action', 'excelexport.php');
   		$("#excelpdfrm").submit();
   	}
   }
   function printlist(divname){
   	var pr_type=$("#pr_type").val();
   	var divToPrint=document.getElementById(divname);
   	var newWin=window.open('','Print-Window');
   	newWin.document.open();
   	newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>PR Status Report</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
   	newWin.document.close();
   	setTimeout(function(){newWin.close();},10);
   }
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <form name="search" method="post" action="excelexport.php">
      <div class="row">
       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
        <div class="panel tabbed-panel panel-info">
         <div class="panel-heading clearfix p-0">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <?php
                                       $result1_qry =mysqli_query($con, "SELECT * FROM (SELECT x.`unique_id` as uid FROM `prj_requisition` x, `prj_order` y, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e,`mstr_emp` f WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`req_person`= f.`id` AND y.`project_name` = e.`id` AND x.`project_type` in('EPC') AND a.`approve` NOT IN('0','2')  GROUP BY x.`reqno`) as pt WHERE 1");
                                       $cnt_res1 =mysqli_num_rows($result1_qry);

                                        
                                                $result2_qry =mysqli_query($con, "SELECT * FROM (SELECT x.`id` as uid FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e,`mstr_emp` f  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' AND x.`project_id` = e.`id` AND x.`contact_person`= f.`id` GROUP BY x.`cmcpr_no`) as pt WHERE 1");
                                                $cnt_res2 =mysqli_num_rows($result2_qry);

                                                $result3_qry =mysqli_query($con, "SELECT * FROM (SELECT x.`unique_id` as uid FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e,`mstr_emp` f  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '1' AND x.`contact_person`= f.`id` AND x.`project_id` = e.`id` GROUP BY x.`rescopr_no`) as pt WHERE 1");
                                                $cnt_res3 =mysqli_num_rows($result3_qry);

                                                


                                                $result4_qry =mysqli_query($con, "SELECT * FROM (SELECT x.`id` as uid FROM `aset_pr` x, `aset_req_details` y, `prj_project` e,`mstr_emp` f WHERE  x.`status`= '1' AND x.`project` = e.`id` AND x.`req_by`= f.`id`   GROUP BY x.`aset_pr_no`) as pt WHERE 1");
                                                $cnt_res4 =mysqli_num_rows($result4_qry);

                                                

                                          ?>
               <ul class="nav nav-tabs" id="tab">
                  <li class="active">
                     <a href="pr_tracker.php">EPC <span class="badge"><?php echo $cnt_res1;?></span></a> 
                  </li>
                  <li>
                     <a href="cmc_pr_tracker.php">CMC <span class="badge"><?php echo $cnt_res2;?></span></a>
                  </li>
                  <li>
                     <a href="resco_pr_tracker.php">RESCO CMC <span class="badge"><?php echo $cnt_res3;?></span> </a>
                  </li>
                  <li>
                     <a href="asset_pr_tracker.php">ASSETS <span class="badge"><?php echo $cnt_res4;?></span></a>
                  </li>
               </ul>      
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
               <h5 class="fw-bolder m-0 pt-1 text-center">PR Tracker</h5>
            </div>
              <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
               <div class="list_icon text-right mr-1">
                  <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
               </div>
            </div>
      </div>
<!-- ...... table....  -->
      <div class="panel-body p-0">
         <div class="tab-content p-1">
            <div class="form-row">
               <!--<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">                     
                           <select name="pr_type" id="pr_type" class="form-control select2">
                              <option value="">Select PR Type</option>
                              <option value="EPC">EPC</option>
                              <option value="CMC">CMC</option>
                              <option value="RESCOCMC">RESCO CMC</option>
                              <option value="ASSETS">ASSETS</option>
                           </select>
                        
                  </div>
               </div>-->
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
                                             <select name="project" id="project" class="form-control select2">
                           <option value="">Project</option>
                           <?php
                              $fetchdept = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'");
                              while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) { ?>
                           <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $fetchdeptrs->pname; ?></option>
                           <?php }
                              ?>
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
               <div class="col-lg-2 col-md-1 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                     <input type="text" name="bms" id="bms" class="form-control" placeholder="BMS" />
                  </div>
               </div>
               
               <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group mb-1">
                     <select name="raised_by" id="raised_by" class="form-control select2">
                        <option value=""> Request By</option>
                        <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                           while($fetchemprs = mysqli_fetch_object($fetchemp))
                              { ?>
                        <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                        <?php } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-2 col-md-1 col-sm-4 col-xs-12">
                  <div class="form-group mb-1">
                     <select name="pr_no" id="pr_no" class="form-control select2"><option value="">PR No.</option></select>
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
                  <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                     <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                     <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                     <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                     <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                     <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                     <option value="5000" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='5000'){echo "selected";}?>>Show ALL Rows</option>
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
            <div class="col-lg-4 col-md-4 col-sm-2 col-xs-6">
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
         </form>
         <div class="panel-body">
         <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th class="sorting" id="pr_no">PR No.</th>
                     <th class="sorting" id="created_on">PR Date</th>
                     <th class="sorting" id="org">Organisation</th>
                     
                     
                     <th class="sorting" id="project">Project</th>
                     <th class="sorting" id="sproject">Sub Project</th>
                     <th class="sorting" id="bms">BMS</th>
                     <th class="sorting" id="req_by">Request By</th>
                     <th class="sorting" id="aprv_dt">Approved Date</th>
                     <th>Ageing</th>
                     <th>PO Date</th>
                     <th>Ageing</th>
                     <th>Dispatch Date</th>
                     <th>Ageing</th>
                     <th>Receive Date</th>
                     <th>Ageing</th>
                     <th>Status</th>
                     <th>Total Ageing</th>
                     
                  </tr>
               </thead>
               <tbody>
                  <?php                

                  

                  //$result = "SELECT * FROM (SELECT x.`unique_id` as uid, y.`project_name` as pid, x.`sp_id` as spid, x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`,f.`fullname`,x.`req_person` as placed_by, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d,  `prj_project` e,`mstr_emp` f WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`req_person`= f.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`unique_id` as uid, x.`project_name` as pid, x.`sp_id` as spid, x.`reqno`, x.`project_type`, c.`spname`, d.`alias_name`, f.`fullname`,x.`req_person` as placed_by, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e,`mstr_emp` f WHERE  x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`req_person`= f.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`id` as uid, x.`project_id` as pid, x.`subprj_id` as spid, x.`cmcpr_no` as reqno, 'CMC' as project_type, y.`spname`, '' as alias_name,f.`fullname`,x.`contact_person` as placed_by, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e,`mstr_emp` f  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' AND x.`project_id` = e.`id` AND x.`contact_person`= f.`id` GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`unique_id` as uid, x.`project_id` as pid, x.`subprj_id` as spid, x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, y.`spname`, '' as alias_name, f.`fullname`, x.`contact_person` as placed_by, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e,`mstr_emp` f  WHERE x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' AND x.`contact_person`= f.`id` AND x.`project_id` = e.`id` GROUP BY x.`rescopr_no` UNION ALL SELECT x.`id` as uid, x.`project` as pid, '' as spid, x.`aset_pr_no` as reqno, 'ASSETS' as project_type, '' as spname, '' as alias_name, f.`fullname`, x.`req_by` as placed_by, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e,`mstr_emp` f WHERE x.`id` = y.`asset_id` AND x.`status`= '1' AND x.`project` = e.`id` AND x.`req_by`= f.`id`   GROUP BY x.`aset_pr_no`) as pt WHERE 1";

                  $result = "SELECT * FROM (SELECT x.`unique_id` as uid, y.`project_name` as pid, e.`pname`, x.`sp_id` as spid, x.`reqno`, x.`project_type`, c.`spname`,d.`alias_name`, f.`fullname`,   x.`req_person` as placed_by, x.`created_on`, a.`approval_date` as approve_date, g.`organisation`, x.`org_id` FROM `prj_requisition` x, `prj_order` y, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e,`mstr_emp` f,`prj_organisation` g WHERE y.`id` = x.`project_name` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`req_person`= f.`id` AND y.`project_name` = e.`id` AND x.`org_id` = g.`id` AND x.`project_type` in('EPC') AND a.`approve` NOT IN('0','2')  GROUP BY x.`reqno`) as pt WHERE 1";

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
      var pgNm = "pr_tracker";
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);



      if (start != "") {
         var start = "<?php echo $_SESSION['pgNum']; ?>";
      }
      var query = "<?php echo $result; ?>";


      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var organisation = $('#organisation').val();
      var preje_type = $('#pr_type').val();
      var placed_by = $('#raised_by').val();
      var project_name = $('#project').val();
      var sproject_name = $('#spname').val();
      var bms = $('#bms').val();
      var reqno = $('#pr_no').val();
      var altbsurch = $("#search_input_all").val();


      if (fdt != '' && tdt != '') {
         query += " AND date(pt.`approve_date`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(pt.`approve_date`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(pt.`approve_date`) = '" + tdt + "'";
      }
      if (placed_by != '') {
         query += " AND pt.`placed_by`='" + placed_by + "'";
      }
      if (reqno != '') {
         query += " AND pt.`reqno` LIKE '%" + reqno + "%'";
      }
      
      if(organisation!=''){
         query += " AND pt.`org_id` = '"+organisation+"'";
        }
      if (project_name != '') {
         query += " AND pt.`pid` = '" + project_name + "'";
      }
      if (sproject_name != '') {
         query += " AND pt.`spid` = '" + sproject_name + "'";
      }
      if (bms != '') {
         query += " AND pt.`alias_name` LIKE '%" + bms + "%'";
      }
      if(altbsurch !=""){
         query += " AND ( date(pt.`approve_date`) LIKE '%"+altbsurch+"%' OR  pt.`reqno` LIKE '%"+altbsurch+"%' OR pt.`project_type` LIKE '%"+altbsurch+"%' OR pt.`fullname` LIKE '%"+altbsurch+"%' OR pt.`alias_name` LIKE '%"+altbsurch+"%' OR pt.`spname` LIKE '%"+altbsurch+"%' OR pt.`pname` LIKE '%"+altbsurch+"%' OR pt.`organisation` LIKE '%"+altbsurch+"%')"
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
         sortby = " ORDER BY `created_on` DESC";
      }

      if (field == 'req_by') {
         query += " ORDER BY pt.`fullname`";
      }
      if (field == 'aprv_dt') {
         query += " ORDER BY pt.`approve_date`";
      }
      if (field == 'created_on') {
         query += " ORDER BY pt.`created_on`";
      }
      if (field == 'pr_type') {
         query += " ORDER BY pt.`project_type`";
      }
      if (field == 'project') {
         query += " ORDER BY pt.`pname`";
      }
      if (field == 'sproject') {
         query += " ORDER BY pt.`spname`";
      }
      if (field == 'bms') {
         query += " ORDER BY pt.`alias_name`";
      }
      if (field == 'pr_no') {
         query += " ORDER BY pt.`reqno`";
      }
      if(field=='org'){
       query += " ORDER BY pt.`organisation`";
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
      $("#pr_type").change(function(){ 

         var prj = $("#project").val();

         var typ = $(this).val();

         $.ajax({

                    url:"get_rqston_prj.php",

                    data:{ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#project").html(resp);

                      $("#spname").html('<option value="">------- Select --------</option>');

                    $("#pr_no").html('<option value="">------- Select --------</option>');

                                              }
         });

  });

  $("#project").change(function(){          

                var prj = $("#project").val();

                //var typ = $("#pr_type").val();

              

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

  $("#spname").change(function(){ 

                var prj = $("#project").val();

                var sprj = $("#spname").val();

                //var typ = $("#pr_type").val();
                  $.ajax({

                    url:"getnewpo1.php",

                    data:{p_id:prj,sp_id:sprj,ptm_typ:"EPC"},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#pr_no").html(resp);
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
</script> 

