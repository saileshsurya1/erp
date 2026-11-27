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

   table th.sorting:after,
   table th.sorting.asc:after,
   table th.sorting.desc:after {
      float: none;
      font-family: "Font Awesome 6 Pro";
      color: rgba(50, 50, 50, .5);
      margin-left: 0.5em;
   }

   table th.sorting:after {
      content: "\f0dc";
   }

   table th.sorting.asc:after {
      content: "\f0de";
   }

   table th.sorting.desc:after {
      content: "\f0dd";
   }

   table th.actv,
   table td.actv {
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
   table thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        table thead{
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
      <form name="search" method="post" action="cs_rqst_dwnld.php">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">CS Request Details</h5>
                     </div>
                     <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12 pull-left px-2">
                        <?php

                        $rf_qry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` "); 
                        if(mysqli_num_rows($rf_qry)>0){                                      
                                                while($mtrl=mysqli_fetch_object($rf_qry)){ 

                                                   $rfq_no_ref[] = $mtrl->rfq_no;
                                                   $rfrn = implode(",",$rfq_no_ref);
                                                  
                                                   $rfrn2 = 'AND x.`rfq_no` NOT IN('.$rfrn.')';
                                                } 
                                             }else{
                                               
                                               $rfrn2 = '';
                                             }
                                       $result1_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` a WHERE x.`prj_id`=y.`id` AND x.`prj_type`= a.`id`  GROUP BY x.`id`");

                        
                                       $cnt_res1 = mysqli_num_rows($result1_qry);

                                       
                                                $result2_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_project` y,`prj_cs_quotation` z,`mstr_rate_rqst_type` a WHERE x.`rfq_no`= z.`rfq_no`  AND x.`prj_id`=y.`id` AND x.`prj_type`= a.`id`  $rfrn2 GROUP BY x.`rfq_no`");
                                                $cnt_res2 =mysqli_num_rows($result2_qry);

                                                $result3_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`");
                                                $cnt_res3 =mysqli_num_rows($result3_qry);

                                                $result7_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='0' AND b.`canceled_flag` = '1' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`");
                                                $cnt_res7 =mysqli_num_rows($result7_qry);

                                                /*$url = 'purchase/panel/comparison_statement_rqst.php';
                                                $getmenuid = mysqli_query($con, "SELECT id FROM `master_menu` WHERE `menu_link` LIKE '".$url."'");
                                                $getmenid = mysqli_fetch_object($getmenuid);
                                                $menuid = $getmenid->id;
                                                $maintable = "prj_cs_approval";
                                                 $field = "status";
                                                 $field2 = "apprval_flag";
                                                 $cnt_res4 = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid);*/


                                                $result5_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no` ");
                                                $cnt_res5 =mysqli_num_rows($result5_qry);

                                                $result6_qry = mysqli_query($con, "SELECT x.`id` FROM `prj_cs_cncl_rfrnc` x, `prj_project` y, `prj_rfq` z, `mstr_rate_rqst_type` a WHERE x.`prjct_id`=y.`id` AND x.`status`='1' AND z.`prj_type`= a.`id` GROUP BY x.`id`");
                                                $cnt_res6 =mysqli_num_rows($result6_qry);

                                          ?>
                        <ul class="nav nav-tabs" id="tab">

                           <li class="active">
                              <a id="#tab_default1" data-id="1" href="javascript:void(0)"> All Request <span class="badge"><?php echo $cnt_res1;?></span></a>
                           </li>
                           <li>
                              <a id="#tab_default2" data-id="2" href="javascript:void(0)"> Not Initiate <span class="badge"><?php echo $cnt_res2;?></span></a>
                           </li>
                           <li>
                              <a id="#tab_default3" data-id="3" href="javascript:void(0)"> Recheck Request <span class="badge"><?php echo $cnt_res3;?></span></a>
                           </li>
                           <!--<li>
                              <a id="#tab_default4" href="javascript:void(0)"> Pending Approval <span class="badge"><?php echo $cnt_res4['0'];?></span></a>
                           </li>-->
                           <li>
                              <a id="#tab_default5" data-id="5" href="javascript:void(0)"> Initiated CS Request <span class="badge"><?php echo $cnt_res5;?></span></a>
                           </li>
                           <li>
                              <a id="#tab_default7" data-id="7" href="javascript:void(0)"> Cancel CS Request <span class="badge"><?php echo $cnt_res7;?></span></a>
                           </li>

                           
                           <li>
                              <a id="#tab_default6" data-id="6" href="javascript:void(0)"> Reopened CS <span class="badge"><?php echo $cnt_res6;?></span></a>
                           </li>
                           <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                        </ul>
                     </div>
                     
                     <div class=" col-lg-3 col-md-3 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <button type="button" onClick='javascript:location.href="all_cs_mtrl_aprv_dwnld.php"' title="Download All Approved CS with Materials Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                           <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_cs_rqst_dwnld.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                           <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>

                        </div>
                     </div>
                  </div>
                  <div class="panel-body p-0">
                 
                     <div class="panel-heading">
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
                                    class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)"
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
                                            <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                           <div class="col-lg-6 col-md-2 col-sm-2 col-xs-4">
                             <div class="pull-right">
                                 <a class="btn btn-bitbucket mr-2 pull-left" href="comparison_statement_rqst.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
               </form>
               <div class="panel-body p-0">
                  <div class="tab-content">
                     <div class="tab-pane fade in active" id="tab_default1">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id1'>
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
                                    <th>Last Approval Date</th>                                    
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <tbody id="homePageView1">

                                 <?php
                                       //$result1 ="SELECT x.*,y.`pname`,d.`spname`, a.`prj_type` as ptype,e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` a,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE x.`prj_id`=y.`id`  AND y.`id`=d.`pid` AND x.`prj_type`= a.`id` AND x.`maker_id`= e.`id` AND y.`ptype_org`=o.`id`";
                                 
                                       $result1 = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`, y.`pname`, a.`prj_type` as ptype, '' as rechecked_flag, '' as hold_flag, '' as canceled_flag, '' as apprval_flag, '' as canceled_dt, '' as canceled_by, '' as apprvl_flag_dt, '' as raised_by_id, '' as csStatus, '' as remark, '' as act_status, d.`spname`,e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` a,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE x.`prj_id`=y.`id`  AND x.`sp_id`=d.`id` AND x.`prj_type`= a.`id` AND x.`maker_id`= e.`id` AND y.`ptype_org`=o.`id` $rfrn2 UNION ALL SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`, y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`hold_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`canceled_by`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus, c.`remark`, c.`act_status`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`,`remark`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND c.`rfq_no` = x.`rfq_no` AND y.`ptype_org`=o.`id`) as pt WHERE 1";
                                          ?>

                              </tbody>
                           </table>
                        </div>

                     </div>
                     <div class="tab-pane fade" id="tab_default2">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id2'>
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
                                    <th>Last Approval Date</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <?php 
                                                $result2 = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`,y.`pname`, a.`prj_type` as ptype,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_project` y,`prj_cs_quotation` z,`mstr_rate_rqst_type` a,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE x.`rfq_no`= z.`rfq_no`  AND x.`prj_id`=y.`id` AND x.`prj_type`= a.`id`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id`  AND y.`ptype_org`=o.`id` $rfrn2) as pt WHERE 1";?>

                              <tbody id="homePageView2">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default3">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id3'>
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
                                    <th>Last Approval Date</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <?php $result3 = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`,y.`pname`, a.`prj_type` as ptype,  b.`status` as csStatus,  b.`rechecked_flag`, b.`hold_flag`, b.`apprval_flag`, b.`canceled_flag`, b.`apprvl_flag_dt`, c.`act_status`,c.`remark`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`,`remark`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND y.`ptype_org`=o.`id`) as pt WHERE 1";?>

                              <tbody id="homePageView3">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <!--<div class="tab-pane fade" id="tab_default4">
                     <div class="table-responsive w-100">
                        <table class="table table-striped table-bordered table-hover w-100" id='pro_id4'>
                              <thead>                                             
                              <tr class="bg-dark">
                                 <th id="id">Sl. No.</th>
                                 <th class="sorting" id="rfq_no">RFQ No.</th>
                                 <th>Requested Date</th>
                                 <th class="sorting" id="prj_type">Project Type</th>
                                 <th class="sorting" id="pname">Project</th>
                                 <th class="sorting" id="spname">Sub Project</th>
                                 <th>No Of Quotations</th>
                                 <th class="sorting" id="rfq_rqt">Requested By</th>
                                 <th>Status</th>
                                 <th>Pending With</th>
                                 <th>RFQ Status</th>
                                 <th>Date</th>
                                 <th>Operation</th>
                              </tr>
                              </thead> 
                              <?php //$result4 = "SELECT x.*,y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, `prj_cs_approval_msg` c  WHERE b.`prjct_id`=y.`id`  AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id`";
                              //$result4 = "SELECT x.*, y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus, c.`act_status`,d.`spname`, e.`fullname` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id`  AND y.`id`=d.`pid` AND x.`maker_id`= e.`id` AND c.`rfq_no` = x.`rfq_no` AND b.`status`!= '0'"?>
                              <tbody id="homePageView4">
                                 
                              </tbody>
                        </table>
                        </div>
                     </div>-->
                     <div class="tab-pane fade" id="tab_default5">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id5'>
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
                                    <th>Last Approval Date</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <?php 
                                                 $result5 = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`, y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`hold_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`canceled_by`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus,c.`remark`, c.`act_status`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no`,`remark` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND c.`rfq_no` = x.`rfq_no` AND y.`ptype_org`=o.`id`) as pt WHERE 1";?>

                              <tbody id="homePageView5">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default7">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id7'>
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
                                    <th>Last Approval Date</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <?php $result7 = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`,y.`pname`, a.`prj_type` as ptype,  b.`status` as csStatus,  b.`rechecked_flag`, b.`hold_flag`, b.`apprval_flag`, b.`canceled_flag`, b.`apprvl_flag_dt`, b.`canceled_dt`, b.`canceled_by`, c.`act_status`,c.`remark`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`, `rfq_no`,`remark` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='0' AND b.`canceled_flag` = '1' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND y.`ptype_org`=o.`id`) as pt WHERE 1";
                              ?>

                              <tbody id="homePageView7">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default6">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id6'>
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
                                    <th>Last Approval Date</th>
                                    <th>Operation</th>
                                 </tr>
                              </thead>
                              <?php $result6 = "SELECT * FROM (SELECT x.*,y.`pname`, a.`prj_type` as ptype, z.`rfq_status`, z.`prj_id`,'1' as reopen, '' as rechecked_flag,z.`sp_id`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_cs_cncl_rfrnc` x, `prj_project` y, `prj_rfq` z,  `mstr_rate_rqst_type` a,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE x.`prjct_id`=y.`id` AND x.`status`='1' AND z.`prj_type`= a.`id`  AND z.`sp_id`=d.`id` AND z.`maker_id`= e.`id` AND y.`ptype_org`=o.`id`) as pt WHERE 1";?>

                              <tbody id="homePageView6">

                              </tbody>
                           </table>
                        </div>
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
      let th = $('#pro_id1 th').map(function () {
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
               $('table td, table th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('table td, table th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('table td, table th').toggle(status);
         } else {
            $('table td:nth-child(' + (th.indexOf(value) + 1) + '), table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);
      $(".table_filtericon").click("on", function () {
      $(".table_column_filter").toggleClass("open");
   });
   
</script>
<script>
   function allFinalFn(n) {
      var pageVls = localStorage.getItem('pageVls');
      var tbodyId = localStorage.getItem(pageVls + '_tbodyId_' + n);
      var num = localStorage.getItem(pageVls + '_nums_' + n);
      var getRows = $('#getRowsList' + num).val();

      var getRow = $('#numOfClm_' + num).val();
      var limit = $('#checkRowsList' + num).val();
      var query = "";
      if (num == '1') { query += "<?php echo $result1;?>"; }
      else if (num == '2') { query += "<?php echo $result2;?>"; }
      else if (num == '3') { query += "<?php echo $result3;?>"; }
      //else if (num == '4') { query += "<?php //echo $result4;?>"; }
      else if (num == '5') { query += "<?php echo $result5;?>"; }
      else if (num == '6') { query += "<?php echo $result6;?>"; }
      else if (num == '7') { query += "<?php echo $result7;?>"; }

     
     if (num == '4') { var pgNm = "pend_cs_rqst"; }else{ 
      var pgNm = "cs_rqst";}
      $('table td, table th').show();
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

      
      $.ajax({
         url: "get_data_table.php",
         method: "POST",
         data: { action: 'getUserDetailsVls', rows: getRow, query: query, limit: limit, pageName: pgNm },
        beforeSend: function () {
            $('#' + tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },
         success: function (data) {            
            var obj = jQuery.parseJSON(data);
                      
            //console.log(obj['tbl'])
            $('#' + tbodyId).html(obj['tbl']);
            //$('#rows_count').html(obj['pgHtml']);
           getTableEntriesVls(obj['tTl'], getRows, num);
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
      var n = $('#tab-pane').val();
      var getRow = $('#numOfClm_'+n).val();
      var limit = $('#checkRowsList'+n).val();

      var limitsdata = limit.split("|");

      var start = (getRow - 1) * limitsdata[1];

      getDataWithSelectEntries(start, limitsdata[1], n);
   });    
   </script>
   <script>
   var buttons = document.querySelectorAll('.nav-tabs li a');

   buttons.forEach(function (button) {
      button.addEventListener('click', function () {


         this.closest('li').classList.toggle('active');
         buttons.forEach(function (btn) {
            if (btn !== button) {
               btn.closest('li').classList.remove('active');
            }
         });
         var tab = $(this).data('id');         
         $('.tab-pane').removeClass('active in');
         $('#tab_default'+tab).addClass('active in');
         $('#tab-pane').val(tab);
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_cs_rqst_dwnld.php?tab_pane='+tab+'"');
         
      });
   });
</script>