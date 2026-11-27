<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once ('../../new_header.php');?>
<title>Manage MRN : Suryam Group</title>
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
        <form name="search" method="post" action="mrndownld_reprt.php">
            <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                       <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                          <?php $sessionId = $_SESSION['ERP_SESS_ID'];
                           /*$dte  = date('Y-m-d');                           
                          $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
                            while($emp=mysqli_fetch_object($emp_qry)){
                                   $emp_ar[] = $emp->empID;
                            }
                          if (in_array($sessionId, $emp_ar)) {
                            $test_qry2 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2'");
                            $cnt_pend2 = mysqli_num_rows($test_qry2);
                        } else{ $cnt_pend2 = 0;}*/

                          $test_qry1 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionId' AND x.`created_on` > '2023-12-16'))");
                        
                             $cnt_pend1 = mysqli_num_rows($test_qry1);
                             $cnt_pend = $cnt_pend1;
                             $result = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`mrn_status` = '0' AND x.`status` = '1' ");
                             $cnt_folwp = mysqli_num_rows($result);
                             $result1 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'");
                             $cnt_all = mysqli_num_rows($result1);
                             ?>
                          <ul class="nav nav-tabs" id="tab">
                            <li class="active">
                                <a id="#tab_default1" data-id="1" href="javascript:void(0)">ALL <span class="badge"><?php echo $cnt_all; ?> </span></a> 
                             </li>
                             <li>
                                <a id="#tab_default2" data-id="2" href="javascript:void(0)">MY PENDING MRN <span class="badge"><?php echo $cnt_pend; ?> </span></a> 
                             </li>
                             <li>
                                <a id="#tab_default3" data-id="3" href="javascript:void(0)">MRN FOLLOWUP <span class="badge"><?php echo $cnt_folwp; ?> </span></a>
                             </li>
                             <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                          </ul>
                       </div>
                       <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                          <h5 class="fw-bolder m-0 pt-1 text-center">Manage MRN</h5>
                       </div>
                       <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                          <div class="list_icon text-right mr-1">               <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllMrn()"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>                 
                             <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_mrn_dwnld.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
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
                                          <input type="text" name="pr_no" id="pr_no" class="form-control" placeholder="PR No." />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <input type="text" name="po_no" id="po_no" class="form-control" placeholder="PO No." />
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
                                             <option value=""> Supplier Name</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `id`,`supplier_name` FROM `prj_supplier` WHERE `status`='1'");
                                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->id; ?>">
                                                   <?php echo $fetch->supplier_name; ?></option>
                                             <?php
                                             } ?>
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
                                          <input type="text" name="mrn_no" id="mrn_no" class="form-control" placeholder="MRN No." />
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="resp_by" id="resp_by" class="form-control select2">
                                                    <option value="">Responsible Person</option>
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
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="text-center">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="num_rows mb-1">
                                          <!--Show Numbers Of Rows -->
                                          <select class="form-control" name="state" id="maxRows" onChange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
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
                                          <input type="text" class="form-control" id="search_input_all"  name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                          <span class="input-group-btn">
                                             <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                             </button>
                                          </span>
                                       </div>
                                    </div>
                                    <div class="col-lg-12 col-md-2 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="mngmrn.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                    

                    <!-- /.panel-heading -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade in active" id="tab_default1">
                                <div class="table-responsive w-100">
                                    <table class="table table-striped table-bordered" id='pro_id1'>
                                        <thead>
                                            <tr class="bg-dark"> 
                                               <th class="sorting" id="id">Sl. No.</th>
                                               <th class="sorting" id="supplier_name">Supplier Name</th>
            											   <th class="sorting" id="org_name_id">Organisation Name</th>											   
            											   <th>PO No</th>											   
            											   <th>PR No</th>
                                                <th class="sorting" id="inv_no">Invoice No.</th>
                                                <th class="sorting" id="godwn_id">Godown Name</th>
                                                <th class="sorting" id="arrival_dte">Arrival Date</th>
                                                <th class="sorting" id="dispatch_cntact_no">Contact No.</th>
                                                 <th class="sorting" id="mrn_no">MRN No.</th>
                                                 <th class="sorting" id="mrn_dte">MRN Date</th>
                                                 <th>Pending With</th>
                                                 <th class="sorting" id="mrn_dte">MRN Status</th>                                                 
                                                 <th class="sorting" id="fullname">Responsible Person</th>
                                                 <th class="sorting">Operations</th>
                                            </tr> 
                                        </thead>
                                        <tbody id="homePageView1">
                                       <?php
                                       $result1 = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS nt WHERE 1";
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <div class="tab-pane fade" id="tab_default2">
                                <div class="table-responsive w-100">
                                    <table class="table table-striped table-bordered" id='pro_id2'>
                                        <thead>
                                            <tr class="bg-dark"> 
                                               <th class="sorting" id="id">Sl. No.</th>
                                               <th class="sorting" id="supplier_name">Supplier Name</th>
                                               <th class="sorting" id="org_name_id">Organisation Name</th>                                             
                                               <th>PO No</th>                                              
                                               <th>PR No</th>
                                                <th class="sorting" id="inv_no">Invoice No.</th>
                                                <th class="sorting" id="godwn_id">Godown Name</th>
                                                <th class="sorting" id="arrival_dte">Arrival Date</th>
                                                <th class="sorting" id="dispatch_cntact_no">Contact No.</th>
                                                 <th class="sorting" id="mrn_no">MRN No.</th>
                                                 <th class="sorting" id="mrn_dte">MRN Date</th>
                                                 <th>Pending With</th>
                                                 <th class="sorting" id="mrn_dte">MRN Status</th>                                                 
                                                 <th class="sorting" id="fullname">Responsible Person</th>
                                                 <th class="sorting">Operations</th>
                                            </tr> 
                                        </thead>
                                        <tbody id="homePageView2">
                                       <?php
                                       $result2 = 'SELECT nt.* FROM (';
                                       /*if (in_array($sessionId, $emp_ar)) {
                                          
                                        $result2 .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND  x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,  `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  AND  x.`rspnb_prsn_id` = '0' UNION ALL "; 
                                        
                                    } */

                                      $result2 .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionId' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'  AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionId' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` = '0') AS nt WHERE 1";
                                    
                                         
                                       
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <div class="tab-pane fade" id="tab_default3">
                                <div class="table-responsive w-100">
                                    <table class="table table-striped table-bordered" id='pro_id3'>
                                        <thead>
                                            <tr class="bg-dark"> 
                                               <th class="sorting" id="id">Sl. No.</th>
                                               <th class="sorting" id="supplier_name">Supplier Name</th>
                                               <th class="sorting" id="org_name_id">Organisation Name</th>                                             
                                               <th>PO No</th>                                              
                                               <th>PR No</th>
                                                <th class="sorting" id="inv_no">Invoice No.</th>
                                                <th class="sorting" id="godwn_id">Godown Name</th>
                                                <th class="sorting" id="arrival_dte">Arrival Date</th>
                                                <th class="sorting" id="dispatch_cntact_no">Contact No.</th>
                                                 <th class="sorting" id="mrn_no">MRN No.</th>
                                                 <th class="sorting" id="mrn_dte">MRN Date</th>
                                                 <th>Pending With</th>
                                                 <th class="sorting" id="mrn_status">MRN Status</th>                                                 
                                                 <th class="sorting" id="fullname">Responsible Person</th>
                                                 <th class="sorting">Operations</th>
                                            </tr> 
                                        </thead>
                                        <tbody id="homePageView3">
                                       <?php
                                       $result3 = "SELECT * FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `mstr_emp` a ON a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1' AND x.`mrn_status`='0' AND  x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN  `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  JOIN  `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1' AND x.`mrn_status`='0'  AND x.`rspnb_prsn_id` = '0') AS nt WHERE 1";
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                </div>
                <!-- /.panel -->
            </div>
            <!-- //Body Ends Here -->
        </section>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <div class="modal fade" id="modalupdatemrn" tabindex="-1" role="dialog">

         <div class="modal-dialog modal-lg">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Update MRN</p></h5>

               </div>

               <div class="modal-body">

               </div>

               

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

    <?php require_once ('../../new_footer.php'); ?>

<script src="<?php echo SITE_URL; ?>/basic/js/pagination_fn.js"></script>
<script>
   $(function () {
   $('[data-toggle="tooltip"]').tooltip()
   });
   // Table column filter dynamic             
   $(document).ready(function () {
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
   });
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
      var pgNm = "mrn";
      $('#pro_id1 td, #pro_id1 th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var pr_no = $('#pr_no').val();
      var po_no = $('#po_no').val();
      var inv_no = $('#inv_no').val();
      var mrn_no = $('#mrn_no').val();
      var supplier_name = $('#supplier_name').val();
      var organisation = $('#organisation').val();
      var resp_by = $('#resp_by').val();
      var godwn_id = $('#godown_name').val();
      if (po_no != '') {
         

         query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id`  FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN  `prj_dispatch_initial_pr_material` t ON t.`ref_inv_no`= x.`inv_no` AND  t.`unique_id`= b.`unique_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0'  AND t.`dispatched_qty_pr` > 0 AND t.`ref_po_no` LIKE '%" +po_no+ "%' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id`  JOIN  `prj_dispatch_initial_pr_material` t ON t.`ref_inv_no`= x.`inv_no` AND  t.`unique_id`= b.`unique_id`  WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND t.`dispatched_qty_pr` > 0 AND t.`ref_po_no` LIKE '%" +po_no+ "%') AS nt WHERE 1";
      }

      if (pr_no != '') {
         

         query = "SELECT nt.* FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id`  FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` JOIN  `prj_dispatch_initial_pr_material` t ON t.`ref_inv_no`= x.`inv_no` AND  t.`unique_id`= b.`unique_id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0'  AND t.`dispatched_qty_pr` > 0 AND t.`pr_no` LIKE '%" +pr_no+ "%' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id`  JOIN  `prj_dispatch_initial_pr_material` t ON t.`ref_inv_no`= x.`inv_no` AND  t.`unique_id`= b.`unique_id`  WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0' AND t.`dispatched_qty_pr` > 0 AND t.`pr_no` LIKE '%" +pr_no+ "%') AS nt WHERE 1";
      }
      if (mrn_no !== '') {
         query += " AND nt.`mrn_no` LIKE '%" + mrn_no + "%'";
      }
      if (inv_no != '') {
         query += " AND nt.`inv_no` LIKE '%" + inv_no + "%'";
      }
      if (supplier_name != '') {
         query += " AND nt.`suplr_name_id` = '" + supplier_name + "'";
      }
      if (organisation != '') {
         query += " AND nt.`org_name_id` = '" + organisation + "'";
      }
      if (godwn_id != '') {
         query += " AND nt.`godwn_id` = '" + godwn_id + "'";
      }
      if (resp_by != '') {
         query += " AND nt.`rspnb_prsn_id` = '" + resp_by + "'";
      }

     
            if(fdt!='' && tdt!=''){
            query += " AND date(nt.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND date(nt.`created_on`) = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND date(nt.`created_on`) = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(nt.`created_on`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR  nt.`inv_no` LIKE '%"+altbsurch+"%' OR  nt.`mrn_no` LIKE '%"+altbsurch+"%' OR nt.`supplier_name` LIKE '%"+altbsurch+"%' OR nt.`organisation` LIKE '%"+altbsurch+"%'  OR nt.`inventory_name` LIKE '%"+altbsurch+"%' OR nt.`fullname` LIKE '%"+altbsurch+"%' OR DATE_FORMAT(nt.`arrival_dte`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR DATE_FORMAT(nt.`mrn_dte`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR nt.`dispatch_cntact_no` LIKE '%"+altbsurch+"%')";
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
         sortby = " ORDER BY nt.`id` DESC";
      }
      if (field == 'id') {
         query += " ORDER BY nt.`id`";
      }
      
      if (field == 'arrival_dte') {
         query += " ORDER BY date(nt.`arrival_dte`)";
      }
      if (field == 'inv_no') {
         query += " ORDER BY nt.`inv_no`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY nt.`supplier_name`";
      }
      if (field == 'org_name_id') {
         query += " ORDER BY nt.`organisation`";
      }
      if (field == 'fullname') {
         query += " ORDER BY nt.`fullname`";
      }
      if (field == 'godwn_id') {
         query += " ORDER BY nt.`inventory_name`";
      }
      if (field == 'dispatch_cntact_no') {
         query += " ORDER BY nt.`dispatch_cntact_no`";
      }
      if (field == 'mrn_dte') {
         query += " ORDER BY date(nt.`mrn_dte`)";
      }
      if (field == 'mrn_status') {
         query += " ORDER BY nt.`mrn_status`";
      }
      if (field == 'mrn_no') {
         query += " ORDER BY nt.`mrn_no`";
      }
      query += sortby;

     //console.log(query);
      
      $.ajax({
         url: "get_data_table_1.php",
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
  
      addPageVls();
      divAdd();
      <?php if(isset($_SESSION['maxRow'])){?>
         getDataWithSelectEntries(0, <?php echo $_SESSION['maxRow'];?>); 
     <?php }else{?>
         getDataWithSelectEntries(0, 10);
     <?php }?>
      $('table th').addClass('text-center text-uppercase');
      
   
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
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_mrn_dwnld.php?tab_pane='+tab+'"');
      });
   });
</script>
<script type="text/javascript">  
         function openpomodal(mrnid){  
            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/purchase/panel/addmrn.php",

                 data: { mrnid : mrnid },

                 cache: false,

                 success: function(html){

                   $("#modalupdatemrn").find(".modal-body").empty();

                   $("#modalupdatemrn").find(".modal-body").append(html);

               }

             });

         }
         function PopupCenter(url, title, w, h) {
  var userAgent = navigator.userAgent,
      mobile = function() {
        return /\b(iPhone|iP[ao]d)/.test(userAgent) ||
          /\b(iP[ao]d)/.test(userAgent) ||
          /Android/i.test(userAgent) ||
          /Mobile/i.test(userAgent);
      },
      screenX = typeof window.screenX != 'undefined' ? window.screenX : window.screenLeft,
      screenY = typeof window.screenY != 'undefined' ? window.screenY : window.screenTop,
      outerWidth = typeof window.outerWidth != 'undefined' ? window.outerWidth : document.documentElement.clientWidth,
      outerHeight = typeof window.outerHeight != 'undefined' ? window.outerHeight : document.documentElement.clientHeight - 22,
      targetWidth = mobile() ? null : w,
      targetHeight = mobile() ? null : h,
      V = screenX < 0 ? window.screen.width + screenX : screenX,
      left = parseInt(V + (outerWidth - targetWidth) / 2, 10),
      right = parseInt(screenY + (outerHeight - targetHeight) / 2.5, 10),
      features = [];
  if (targetWidth !== null) {
    features.push('width=' + targetWidth);
  }
  if (targetHeight !== null) {
    features.push('height=' + targetHeight);
  }
  features.push('left=' + left);
  features.push('top=' + right);
  features.push('scrollbars=0');

  var newWindow = window.open(url, title, features.join(','));

  if (window.focus) {
    newWindow.focus();
  }

  return newWindow;
}
function pdfWithAllMrn(){
            var query = "<?php echo $result1.' ORDER BY nt.`id` DESC'; ?>";
            window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/mrn_list_pdf_report.php?query="+query);
         }
      </script>