<?php require_once ('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once ('../../config.php');
require_once ('../../new_header.php'); ?>
<title>All PO Acceptance : Suryam Group</title> 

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
        
        table th.sorting:after, table th.sorting.asc:after, table th.sorting.desc:after {                 
            float: none;
            font-family: "Font Awesome 6 Pro";
            color: rgba(50,50,50,.5);
            margin-left: 0.5em;
         }
         table th.sorting:after{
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
         .h-7{
            height: 28px;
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
     </style>
<script>

$(document).ready(function() { 
  startclock ();
})
</script>

            <div id="page-wrapper">
            	<section class="top-sec">
      				<form name="search" method="post" action="view_po_acceptance_dwnld.php">
      					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3 p-0">                    
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix p-0">
                              <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                                     <h5 class="fw-bolder m-0 pt-1 text-center">All PO Acceptance</h5>
                                  </div>
                             <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 pull-left px-2">
                                <?php $test_qry1 = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`status` IN ('1')");
                                    $cnt_all = mysqli_num_rows($test_qry1);
                                    $test_qry = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` NOT IN ('1','6','3','4') AND y.`status` = '1'");
                                    $cnt_pend = mysqli_num_rows($test_qry);
                                    $result = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '1' AND y.`status` = '1'");
                                    $cnt_cmpltd = mysqli_num_rows($result);
                                    $result1 = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '6' AND y.`status` = '1'");
                                    $cnt_rjectd = mysqli_num_rows($result1);
                                    $result2 = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`uploaded_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '3' AND y.`status` = '1'");
                                    $cnt_rchkd = mysqli_num_rows($result2);
                                    $result3 = mysqli_query($con, "SELECT y.`id` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`uploaded_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '4' AND y.`status` = '1'");
                                    $cnt_hold = mysqli_num_rows($result3);
                                    ?>
                                 <ul class="nav nav-tabs" id="tab">
                                    <li class="active">
                                       <a id="#tab_default1" data-id="1" href="javascript:void(0)">ALL <span class="badge"><?php echo $cnt_all; ?> </span></a> 
                                    </li>
                                    <li>
                                       <a id="#tab_default2" data-id="2" href="javascript:void(0)">PENDING <span class="badge"><?php echo $cnt_pend; ?> </span></a> 
                                    </li>
                                    <li>
                                       <a id="#tab_default3" data-id="3" href="javascript:void(0)">APPROVED <span class="badge"><?php echo $cnt_cmpltd; ?> </span></a>
                                    </li>
                                    <li>
                                       <a id="#tab_default4" data-id="4" href="javascript:void(0)">REJECTED <span class="badge"><?php echo $cnt_rjectd; ?> </span></a>
                                    </li>
                                    <li>
                                       <a id="#tab_default5" data-id="5" href="javascript:void(0)">RECHECKED <span class="badge"><?php echo $cnt_rchkd; ?> </span></a>
                                    </li>
                                    <li>
                                       <a id="#tab_default6" data-id="6" href="javascript:void(0)">HOLD <span class="badge"><?php echo $cnt_hold; ?> </span></a>
                                    </li>
                                    <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                                 </ul>
                              </div> 
                                                          
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0"> 
                                 <div class="list_icon text-right mr-1">    
                                    <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllPoAcceptance()"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                                    <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_po_acceptance_dwnld.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                    <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                   
                             </div>
                          </div>
                        </div>
                <!-- Body Starts Here -->  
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
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="project" id="project" class="form-control select2">
                                             <option value="">Project</option>
                                             <?php $fetchdept = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'");
                                                while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) { ?>
                                               <option value="<?php echo $fetchdeptrs->id; ?>">
                                                <?php echo $fetchdeptrs->pname; ?></option>
                                             <?php
                                                } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="po_type" id="po_type" class="form-control select2">
                                             <option value="">PO Type</option>                                             
                                               <option value="asset_purchase_order">Asset Purchase Order</option>
                                               <option value="po_order">Purchase Order</option>
                                               <option value="manufacturing_purchase_order">Manufacturing Purchase Order</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <input type="text" name="po_no" id="po_no" class="form-control" placeholder="PO No." />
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
                                          <select name="raised_by" id="raised_by" class="form-control select2">
                                             <option value="">Generated By</option>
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
                                          <select name="created_by" id="created_by" class="form-control select2">
                                             <option value="">Created By</option>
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
                                       <div class="pull-right">
                                          <div class=" mr-2 pull-left">
                                             <input type="button" name="srcbtn" value="Search"
                                                class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                          </div>
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="all_po_acceptance.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                       
			               <?php if (isset($_GET['msg'])) { ?> <strong class="text-success p-3"><?php echo $_GET['msg']; ?></strong><?php } ?>	
                        <?php if(isset($_GET['rmvmsg'])==1) { echo '<strong class="text-danger p-3">PO Acceptance is Canceled Successfully.</strong>'; } ?>
                        <?php if(isset($_GET['rckmsg'])==1) { echo '<strong class="text-warning p-3">PO Acceptance is Recheked Successfully.</strong>'; } ?>
                        <?php if(isset($_GET['apvmsg'])==1) { echo '<strong class="text-success p-3">PO Acceptance is Approved Successfully.</strong>'; } ?>
                        <?php if(isset($_GET['hldmsg'])==1) { echo '<strong class="text-warning p-3">PO Acceptance is Hold Successfully.</strong>'; } ?>
                        <?php if(isset($_GET['raismsg'])==1) { echo '<strong class="text-info p-3">PO Acceptance is Added Successfully.</strong>'; } ?>	

                            <!-- /.panel-heading -->

                            <div class="panel-body p-0">

                              <div class="tab-content">
                                  <div class="tab-pane fade in active" id="tab_default1">

                                <div class="table-responsive w-100">

                                    <table class="table table-striped table-bordered" id='pro_id1'>

                                        <thead> 

            											<tr class="bg-dark">
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th>Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>
                                             </tr>

            										</thead> 

                                        <tbody id="homePageView1">
                                       <?php
                                       $result1 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`status`  IN ('1')";
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                             </div>
                                 <div class="tab-pane fade" id="tab_default2">

                                <div class="table-responsive w-100">

                                    <table class="table table-striped table-bordered" id='pro_id2'>

                                        <thead> 

            											<tr class="bg-dark">
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th>Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>
                                             </tr>

            										</thead> 

                                        <tbody id="homePageView2">
                                       <?php
                                       $result2 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` NOT IN ('1','6','3','4') AND y.`status` = '1'";
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                             </div>
                             <div class="tab-pane fade" id="tab_default3">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover" id='pro_id3'>
                              <thead>
                                 <tr class="bg-dark"> 
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th>Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>  

                                             </tr> 
                              </thead>
                              <?php 
                                                $result3 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '1' AND y.`status` = '1'";?>

                              <tbody id="homePageView3">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default4">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover" id='pro_id4'>
                              <thead>
                                 <tr class="bg-dark"> 
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th class="sorting">Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>  

                                             </tr> 
                              </thead>
                              <?php 
                                                $result4 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '6' AND y.`status` = '1'";?>

                              <tbody id="homePageView4">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default5">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover" id='pro_id5'>
                              <thead>
                                 <tr class="bg-dark"> 
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th class="sorting">Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>  

                                             </tr> 
                              </thead>
                              <?php 
                                                $result5 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`uploaded_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '3' AND y.`status` = '1'";?>

                              <tbody id="homePageView5">

                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="tab_default6">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover" id='pro_id6'>
                              <thead>
                                 <tr class="bg-dark"> 
                                                <th id="id" class="sorting">Sl.No.</th>
                                                <th class="sorting" id="po_type">PO Type</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th class="sorting" id="pname">Project</th>
                                                
                                                <th class="sorting" id="fullname">Generated By</th>
                                                <th>PO Value</th>
                                                <th class="sorting">Created By</th>           
                                                <th>Acceptance Attach</th>
                                                <th>Acceptance Added By</th>
                                                <th>Created On</th>
                                                <th class="sorting" id="status">Acceptance Status</th>
                                                <th>Pending With</th>
                                                
                                                <th class="sorting">Operations</th>  

                                             </tr> 
                              </thead>
                              <?php 
                                                $result6 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c WHERE y.`uploaded_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id`  AND y.`supl_name`= b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`po_acceptance_status` = '4' AND y.`status` = '1'";?>

                              <tbody id="homePageView6">

                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>	
				 <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
             </section>
            </div>
            <!-- /#page-wrapper -->
            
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
      else if (num == '4') { query += "<?php echo $result4;?>"; }
      else if (num == '5') { query += "<?php echo $result5;?>"; }
      else if (num == '6') { query += "<?php echo $result6;?>"; }
      var pgNm = "po_acceptance";
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var po_no = $('#po_no').val();
      var po_type = $('#po_type').val();
      var supplier_name = $('#supplier_name').val();
      var organisation = $('#organisation').val();
      var pname = $('#project').val();
      var raised_by = $('#raised_by').val();
      var created_by = $('#created_by').val();
      if (po_type !== '') {
         query += " AND y.po_type = '" + po_type + "'";
      }
      if (pname !== '') {
         query += " AND z.id = '" + pname + "'";
      }
      if (po_no != '') {
         query += " AND y.`po_no` LIKE '%" + po_no + "%'";
      }
      if (supplier_name != '') {
         query += " AND y.`supl_name` = '" + supplier_name + "'";
      }
      if (organisation != '') {
         query += " AND y.`org_id` = '" + organisation + "'";
      }
      if (raised_by != '') {
         query += " AND y.`approved_by` = '" + raised_by + "'";
      }
      if (created_by != '') {
         query += " AND y.`uploaded_by` = '" + created_by + "'";
      }
     
            if(fdt!='' && tdt!=''){
            query += " AND y.`created_on` BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND y.`created_on` = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND y.`created_on` = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(y.`created_on`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR  y.`po_no` LIKE '%"+altbsurch+"%' OR  y.`po_type` LIKE '%"+altbsurch+"%' OR z.`pname` LIKE '%"+altbsurch+"%' OR b.`supplier_name` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%' OR a.`fullname` LIKE '%"+altbsurch+"%')";
        }
       query +=" GROUP BY y.`id`";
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
         sortby = " ORDER BY y.`id` DESC";
      }
      if (field == 'id') {
         query += " ORDER BY y.`id`";
      }
      if (field == 'po_type') {
         query += " ORDER BY y.`po_type`";
      }
      if (field == 'created_on') {
         query += " ORDER BY y.`created_on`";
      }
      if (field == 'po_no') {
         query += " ORDER BY y.`po_no`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY b.`supplier_name`";
      }
      if (field == 'org') {
         query += " ORDER BY c.`organisation`";
      }
      if (field == 'pname') {
         query += " ORDER BY z.`pname`";
      }
      if (field == 'fullname') {
         query += " ORDER BY a.`fullname`";
      }
      if (field == 'status') {
       query += " ORDER BY y.`po_acceptance_status`";
      }
      query += sortby;
      console.log(query);
      $.ajax({
         url: "get_data_table_1.php",
         method: "POST",         
         data: { action: 'getUserDetailsVls', rows: getRow, query: query, limit: limit, pageName: pgNm, getPg: 'all' },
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
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_po_acceptance_dwnld.php?tab_pane='+tab+'"');
      });
   });
   function pdfWithAllPoAcceptance(){
      var tab = $('#tab-pane').val();
      var query = ''; 
      if(tab=="1"){            
            query += "<?php echo $result1; ?>";
         } if(tab=="2"){
            query += "<?php echo $result2; ?>";
         } if(tab=="3"){
            query += "<?php echo $result3; ?>";
         } if(tab=="4"){
            query += "<?php echo $result4; ?>";
         } if(tab=="5"){
            query += "<?php echo $result5; ?>";
         } if(tab=="6"){
            query += "<?php echo $result6; ?>";
         }

         // Search panel section..............
         var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var po_no = $('#po_no').val();
      var po_type = $('#po_type').val();
      var supplier_name = $('#supplier_name').val();
      var organisation = $('#organisation').val();
      var pname = $('#project').val();
      var raised_by = $('#raised_by').val();
      

            window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/po_acceptance_list_pdf_report.php?query="+query+"&fdt="+fdt+"&tdt="+tdt+"&search_input_all="+altbsurch+"&po_no="+po_no+"&po_type="+po_type+"&supplier_name="+supplier_name+"&organisation="+organisation+"&project="+pname+"&raised_by="+raised_by);
         }
</script>