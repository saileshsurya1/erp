<?php
require_once ('../../auth.php');
require_once ('../../config.php');
require_once ('../../new_header.php');
?>

<title>Manage Short Supply Invoice : Suryam Group</title>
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
      <form name="search" method="post" action="short_supply_invoice_dwnld.php">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        <?php $sessionId = $_SESSION['ERP_SESS_ID'];
                           $dte  = date('Y-m-d');                           
                          $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
                            while($emp=mysqli_fetch_object($emp_qry)){
                                   $emp_ar[] = $emp->empID;
                            }
                            
                          if (in_array($sessionId, $emp_ar)) {

                            $test_qry2 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND x.`id` = b.`unique_id` GROUP BY b.`unique_id` HAVING all_shrt > 0");
                            if(mysqli_num_rows($test_qry2)>0){
                              while($mrn1=mysqli_fetch_object($test_qry2)){ 

                                                   $mrn_no_ref1[] = $mrn1->id;
                                                   $rfrn3 = implode(",",$mrn_no_ref1);
                                                  
                                                   $rfrn4 = 'AND x.`id` NOT IN('.$rfrn3.')';
                                                } 
                             }else{
                                               
                                               $rfrn4 = '';
                                             }
                            $cnt_pend2 = mysqli_num_rows($test_qry2);
                            $result4 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_fnl` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND x.`id` = b.`unique_id` $rfrn4 GROUP BY b.`unique_id` HAVING all_fnl > 0 ");
                            if(mysqli_num_rows($result4)>0){
                              while($mrn3=mysqli_fetch_object($result4)){ 

                                                   $mrn_no_ref3[] = $mrn3->id;
                                                   $rfrn8 = implode(",",$mrn_no_ref3);
                                                  
                                                   $rfrn7 = 'AND x.`id` NOT IN('.$rfrn8.')';
                                                } 
                             }else{
                                               
                                               $rfrn7 = '';
                                             }
                        $cnt_pend4 = mysqli_num_rows($result4);
                        } else{ $cnt_pend2 = 0;$cnt_pend4 = 0;$rfrn7='';}


                           $test_qry1 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`id` = b.`unique_id` $rfrn7 $rfrn4 GROUP BY b.`unique_id` HAVING all_shrt > 0");
                             
                           if(mysqli_num_rows($test_qry1)>0){
                              while($mrn2=mysqli_fetch_object($test_qry1)){ 

                                                   $mrn_no_ref2[] = $mrn2->id;
                                                   $rfrn5 = implode(",",$mrn_no_ref2);
                                                  
                                                   $rfrn6 = 'AND x.`id` NOT IN('.$rfrn5.')';
                                                } 
                             }else{
                                               
                                               $rfrn6 = '';
                                             }
                                             $cnt_pend1 = mysqli_num_rows($test_qry1);
                             $test_qry3 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_fnl` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND x.`id` = b.`unique_id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') $rfrn6 $rfrn7 $rfrn4 GROUP BY b.`unique_id` HAVING all_fnl > 0");
                             
                             $cnt_pend3 = mysqli_num_rows($test_qry3);

                             

                             $cnt_pend = $cnt_pend1 + $cnt_pend3 + $cnt_pend2 + $cnt_pend4;
                             
                            
                            $result1 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND x.`id` = b.`unique_id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') GROUP BY b.`unique_id` HAVING all_shrt > 0");
                             if(mysqli_num_rows($result1)>0){
                              while($mrn=mysqli_fetch_object($result1)){ 

                                                   $mrn_no_ref[] = $mrn->id;
                                                   $rfrn = implode(",",$mrn_no_ref);
                                                  
                                                   $rfrn2 = 'AND x.`id` NOT IN('.$rfrn.')';
                                                } 
                             }else{
                                               
                                               $rfrn2 = '';
                                             }

                                             $cnt_res1 = mysqli_num_rows($result1);

                             $result2 = mysqli_query($con, "SELECT x.`id`, SUM(b.`shrt_excs`) as `all_fnl` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND x.`id` = b.`unique_id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') $rfrn2 GROUP BY b.`unique_id` HAVING all_fnl > 0 ");
                             $cnt_res2 = mysqli_num_rows($result2);
                             $cnt_all = $cnt_res1 + $cnt_res2;
                             ?>
                       <ul class="nav nav-tabs" id="tab">
                           <li class="active">
                                <a id="#tab_default1" data-id="1" href="javascript:void(0)">ALL <span class="badge"><?php echo $cnt_pend; ?> </span></a> 
                             </li>
                             <li>
                                <a id="#tab_default2" data-id="2" href="javascript:void(0)">MY PENDING <span class="badge"><?php echo $cnt_all; ?> </span></a> 
                             </li>
                             <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                        </ul>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder m-0 pt-1 text-center">Manage Short Supply Invoice</h5>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                           <!--<button type="button" title="Download Excel With All Field" id="all_xl_dwnl"  onClick='javascript:location.href="all_short_supply_invoice_dwnld.php?tab_pane=1"'
                              class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                              title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>-->
                                 <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" onClick='javascript:location.href="view_short_supply_invoice_all_pdf.php?tab_pane=1"' data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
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
                                          <input type="text" name="mrn_no" id="mrn_no" class="form-control" placeholder="MRN No." />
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
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                           
                                       <div class="mr-2 pull-left">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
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
                        
                        <div class="panel-body p-0">
                           <div class="tab-content">
                              <div class="tab-pane fade in active" id="tab_default1">
                           <div class="table-responsive w-100">
                              <table class="table table-striped table-bordered w-100" id='pro_id1'>
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sorting" id="id">Sl. No.</th>
                                       <th class="sorting" id="mrn_no">MRN No.</th>
                                       <th class="sorting" id="mrn_dte">MRN Date</th>
                                       <th class="sorting" id="inv_dt">Invoice Date.</th>
                                       <th class="sorting" id="inv_no">Invoice No</th>
                                       <th class="sorting" id="supplier_name">Supplier Name</th>
                                       <th class="sorting" id="org_name_id">Organisation Name</th>
                                       <th class="sorting" id="godwn_id">Godown</th>
                                       <th class="sorting" id="status">Status</th>
                                       <th class="sorting">Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody id="homePageView1">
                                    <?php 
                                       $result1 = 'SELECT nt.* FROM (';
                                       if (in_array($sessionId, $emp_ar)) {
                                          
                                        

                                     

                                    $result1 .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3'  AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                            
                            
                            $result1 .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` $rfrn4 GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                         }

                        $result1 .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`id` = b.`unique_id` $rfrn4 $rfrn7 GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                             
                           
                             $result1 .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a,  `prj_organisation` c, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`id` = b.`unique_id` $rfrn4 $rfrn6 $rfrn7 GROUP BY b.`unique_id` HAVING all_shrt > 0) as nt WHERE 1";
                        
                                    ?>
                                 </tbody>
                              </table>
                           </div>
                            </div>
                            <div class="tab-pane fade" id="tab_default2">
                              <div class="table-responsive w-100">
                              <table class="table table-striped table-bordered w-100" id='pro_id2'>
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="sorting" id="id">Sl. No.</th>
                                       <th class="sorting" id="mrn_no">MRN No.</th>
                                       <th class="sorting" id="mrn_dte">MRN Date</th>
                                       <th class="sorting" id="inv_dt">Invoice Date.</th>
                                       <th class="sorting" id="inv_no">Invoice No</th>
                                       <th class="sorting" id="supplier_name">Supplier Name</th>
                                       <th class="sorting" id="org_name_id">Organisation Name</th>
                                       <th class="sorting" id="godwn_id">Godown</th>
                                       <th class="sorting" id="status">Status</th>
                                       <th class="sorting">Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody id="homePageView2">
                                    <?php 

                                    $result2 = "SELECT nt.* FROM (SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a , `prj_organisation` c, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`,SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a , `prj_organisation` c, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') $rfrn2 GROUP BY b.`unique_id` HAVING all_shrt > 0) AS nt WHERE 1";
                                    
                                    ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                           
                           <!-- /.table-responsive -->
                           </div>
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
<div class="modal fade" id="modalsupplyshort" tabindex="-1" role="dialog">

         <div class="modal-dialog modal-lg">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Update Short Supply Invoice</p></h5>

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
      var pgNm = "short_supply_invoice";
      $('#pro_id1 td, #pro_id1 th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var inv_no = $('#inv_no').val();
      var mrn_no = $('#mrn_no').val();
      var supplier_name = $('#supplier_name').val();
      
     var organisation = $('#organisation').val();
      var godwn_id = $('#godown_name').val();
      if (mrn_no !== '') {
         query += " AND nt.`mrn_no` LIKE '%" + mrn_no + "%'";
      }
      if (inv_no != '') {
         query += " AND nt.`inv_no` LIKE '%" + inv_no + "%'";
      }
      if (supplier_name != '') {
         query += " AND nt.`suplr_name_id` = '" + supplier_name + "'";
      }
      
      if (godwn_id != '') {
         query += " AND nt.`godwn_id` = '" + godwn_id + "'";
      }

      if (organisation != '') {
         query += " AND nt.`org_name_id` = '" + organisation + "'";
      }
      

     
            if(fdt!='' && tdt!=''){
            query += " AND date(nt.`created_on`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND date(nt.`created_on`) = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND date(nt.`created_on`) = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( date(nt.`created_on`) LIKE '%"+altbsurch+"%' OR  nt.`inv_no` LIKE '%"+altbsurch+"%' OR  nt.`mrn_no` LIKE '%"+altbsurch+"%' OR nt.`supplier_name` LIKE '%"+altbsurch+"%' OR nt.`inventory_name` LIKE '%"+altbsurch+"%' OR nt.`organisation` LIKE '%"+altbsurch+"%')";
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
      if (field == 'mrn_no') {
         query += " ORDER BY nt.`inv_no`";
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
      if (field == 'godwn_id') {
         query += " ORDER BY nt.`inventory_name`";
      }
      
      if (field == 'mrn_dte') {
         query += " ORDER BY date(nt.`created_on`)";
      }
      if (field == 'inv_dt') {
         query += " ORDER BY date(nt.`invc_dte`)";
      }
      
      if (field == 'mrn_no') {
         query += " ORDER BY nt.`mrn_no`";
      }
      if (field == 'status') {
         query += " ORDER BY nt.`mrn_status`";
      }
      
      query += sortby;

    
      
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
      getDataWithSelectEntries(0, 10);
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
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_short_supply_invoice_dwnld.php?tab_pane='+tab+'"');
      });
   });
</script>
<script type="text/javascript">

  
         function openpomodal(sinvid){
         
           

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/purchase/panel/sinvoicereturn.php",

                 data: { sinvid : sinvid },

                 cache: false,

                 success: function(html){

                   $("#modalsupplyshort").find(".modal-body").empty();

                   $("#modalsupplyshort").find(".modal-body").append(html);

               }

             });

         }

          

     

      </script>