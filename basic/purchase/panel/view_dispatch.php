<?php require_once ('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once ('../../config.php');
require_once ('../../new_header.php'); ?>
<?php
if (isset($_POST['sbmtdisptch'])) {
    $prsn_id = $_SESSION['ERP_SESS_ID'];
    $dispatch_id = $_POST['dispatch_id'];
    $currnt_pos_date = $_POST['currnt_pos_date'];
    $currnt_postion = mysqli_real_escape_string($con, $_POST['currnt_postion']);
    $created_on = date('Y-m-d H:i:s');
    $sql = mysqli_query($con, "INSERT INTO `prj_dispatch_updates`(`dispatch_id`,`ref_unq_id`, `currnt_pos_date`, `currnt_postion`, `created_on`,`created_by`, `status`) VALUES ('0','$dispatch_id', '$currnt_pos_date', '$currnt_postion', '$created_on','$prsn_id', '1')");
    $last_id = mysqli_insert_id($con);
    //echo $last_id;
    if ($sql) {
        include_once ('mtrlmvmntupdatentfcn.php');
        $msg = "Updated Current Position Successfully.";
    } else {
        $msg = "Current Position Already Added.";
    }
    echo '<script type="text/javascript">location.href="view_dispatch.php?msg=' . $msg . '"</script>';
}
?>

<?php
if (isset($_POST['arrivedisptch'])) {
    $prsn_id = $_SESSION['ERP_SESS_ID'];
    $dispatch_id = $_POST['dispatch_id'];
    $rspnb_prsn_id = $_POST['rspnb_prsn_id'];
    $currnt_pos_date = $_POST['currnt_pos_date'];
    $currnt_postion = mysqli_real_escape_string($con, $_POST['currnt_postion']);
    $created_on = date('Y-m-d H:i:s');
    $sql = mysqli_query($con, "INSERT INTO `prj_dispatch_updates`(`dispatch_id`,`ref_unq_id`, `currnt_pos_date`, `currnt_postion`, `created_on`,`created_by`, `status`) VALUES ('0','$dispatch_id', '$currnt_pos_date', '$currnt_postion', '$created_on','$prsn_id', '1')");
    $last_id = mysqli_insert_id($con);
    if ($sql) {
        $upsql = mysqli_query($con, "UPDATE `prj_dispatch` SET `arrval_date` = '$currnt_pos_date',`arrvl_flag` = '1' WHERE `unique_id`='" . $dispatch_id."'");
        $sel = mysqli_query($con, "SELECT * FROM `prj_dispatch` WHERE `unique_id` = $dispatch_id");
        while ($ftch = mysqli_fetch_object($sel)) {
            //$prsn_id = $_SESSION['ERP_SESS_ID'];
            $ordr_dt = $ftch->ordr_dte;
            $suplr_name_id = $ftch->suplr_name_id;
            $org_name_id = $ftch->org_name_id;
            $inv_no = $ftch->inv_no;
            $godwn_id = $ftch->godwn_id;
            $manuf_type = $ftch->manuf_type;
            $dispatch_cntact_no = $ftch->dsptch_to_cntct_no;
            $unique_id = date('Ymdhis');
            $created_on = date('Y-m-d H:i:s');
            $last_id_qry = mysqli_query($con, "SELECT `mrn_no` FROM `prj_mrn` WHERE `godwn_id` = " . $godwn_id . " AND `status` = '1' order by `id` DESC limit 1");
            $count = mysqli_num_rows($last_id_qry);
            if ($count >= 1) {
                $chck_mrn_no = mysqli_fetch_object($last_id_qry);
                $mrn_no = $chck_mrn_no->mrn_no + 1;
            } else {
                $mrn_no = 1;
            }
            $gt_mnth = date('m', strtotime($ordr_dt));
            if ($gt_mnth <= 3) {
                $gt_yearzz = date('Y', strtotime($ordr_dt));
                $gt_year = $gt_yearzz - 1;
            } else {
                $gt_year = date('Y', strtotime($ordr_dt));
            }
            $result = mysqli_query($con, "SELECT `id` FROM `prj_mrn` WHERE `status`='1' AND `suplr_name_id`=" . $suplr_name_id . " AND `inv_no` = '" . $inv_no . "' AND YEAR(`ordr_dt`) = '" . $gt_year . "'");
            $cnt1 = mysqli_num_rows($result);
            if ($cnt1 == 0) {
             
                $ins_qry = mysqli_query($con, "INSERT INTO `prj_mrn`(`createdby_id`,`ordr_dt`, `suplr_name_id`, `inv_no`, `godwn_id`, `rspnb_prsn_id`,  `dispatch_cntact_no`, `arrival_dte`, `mrn_status`,`mrn_no`,`mrn_dte`,`mrn_attachment` ,`created_on`, `unique_id`,`is_supplier_assign`, `status`,`is_cancel`,`cancel_by`,`cancel_date`,`manuf_type`) VALUES ('0','$ordr_dt', '$suplr_name_id', '$inv_no', '$godwn_id', '$rspnb_prsn_id', '$dispatch_cntact_no', '$currnt_pos_date', '0','$mrn_no','0000-00-00','' ,'$created_on', '$dispatch_id','0', '1','0','0','0000-00-00','$manuf_type')");
            }
        }
    }
    if ($sql) {
        include_once ('mtrlmvmntupdatentfcn.php');
        $msg = "Dispatch Items Reached Successfully.";
    } else {
        $msg = "Dispatch Items Already Reached.";
    }
    echo '<script type="text/javascript">location.href="view_dispatch.php?msg=' . $msg . '"</script>';
}
?>
        <title>Manage Dispatch Order : Suryam Group</title> 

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
      				<form name="search" method="post" action="view_dispatch_dwnld.php">
                     <div class="row">
      					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">                    
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix p-0">
                              
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                <?php $test_qry = mysqli_query($con, "SELECT x.`id` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0'");
                                    $cnt_pend = mysqli_num_rows($test_qry);
                                    $result = mysqli_query($con, "SELECT x.`id` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1' GROUP BY x.`unique_id`");
                                    $cnt_cmpltd = mysqli_num_rows($result);
                                    ?>
                                 <ul class="nav nav-tabs" id="tab">
                                    <li class="active">
                                       <a id="#tab_default1" data-id="1" href="javascript:void(0)">PENDING <span class="badge"><?php echo $cnt_pend; ?> </span></a> 
                                    </li>
                                    <li>
                                       <a id="#tab_default2" data-id="2" href="javascript:void(0)">COMPLETED <span class="badge"><?php echo $cnt_cmpltd; ?> </span></a>
                                    </li>
                                    <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                                 </ul>
                              </div> 
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <h5 class="fw-bolder m-0 pt-1 text-center">MANAGE TRANSIT DETAILS</h5>
                             </div>                            
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0"> 
                                 <div class="list_icon text-right mr-1"> 
                                 <!--<a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" onClick='javascript:location.href="view_dispatch_all_pdf.php?tab_pane=1"' data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>-->
                                 <a class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllDispatch()"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
                                    <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_dispatch_dwnld.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                    <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                  <a href="dispatch.php" class="btn btn-primary btn-xs fw-bolder">ADD TRANSIT DETAILS</a> 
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
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                       <div class="form-group mb-1">
                                          <select name="inv_no" id="inv_no" class="form-control select2">
                                             <option value=""> Invoice No.</option>
                                             <?php $fetchemp = mysqli_query($con, "SELECT `inv_no` FROM `prj_dispatch` WHERE `status`='1' GROUP BY `inv_no` ORDER BY  `inv_no` ASC");
                                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->inv_no; ?>">
                                                   <?php echo $fetch->inv_no; ?></option>
                                             <?php
                                             } ?>
                                          </select>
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
                                    <div class="col-lg-7 col-md-2 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                           
                                       <div class="mr-2 pull-left">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                       </div>
                                    
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="view_dispatch.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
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

                            <!-- /.panel-heading -->

                            <div class="panel-body p-0">

                              <div class="tab-content">
                                 <div class="tab-pane fade in active" id="tab_default1">

                                <div class="table-responsive w-100">

                                    <table class="table table-striped table-bordered" id='pro_id1'>

                                        <thead> 

            											<tr class="bg-dark"> 
            												<th class="sorting" id="id">Sl. No.</th>
                                                            <th class="sorting" id="transit_date">Transit Date</th>
                                                            <th class="sorting" id="dispatch_date">Dispatch Date</th>

            												            <th class="sorting text-center" id="inv_no">Invoice No. with Date</th>

                                                            <th class="sorting" id="supplier_name">Supplier Name</th>

                                                            <th class="sorting" id="organisation">Organisation</th>

                                                            <th class="sorting" id="pname">Project Name</th>

            												            <th class="sorting" id="godown_id">Godown Name</th>

                                                            <th class="sorting">Operations</th>  

            											</tr> 

            										</thead> 

                                        <tbody id="homePageView1">
                                       <?php
                                       $result1 = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' ";
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                             </div>
                             <div class="tab-pane fade" id="tab_default2">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover" id='pro_id2'>
                              <thead>
                                 <tr class="bg-dark"> 
                                                <th class="sorting" id="id">Sl. No.</th>
                                                            <th class="sorting" id="transit_date">Transit Date</th>

                                                            <th class="sorting" id="dispatch_date">Dispatch Date</th>

                                                            <th class="sorting" id="inv_no">Invoice No. with Date</th>

                                                            <th class="sorting" id="supplier_name">Supplier Name</th>

                                                            <th class="sorting" id="organisation">Organisation</th>

                                                            <th class="sorting" id="pname">Project Name</th>

                                                            <th class="sorting" id="godown_id">Godown Name</th>

                                                            <th class="sorting">Operations</th>  

                                             </tr> 
                              </thead>
                              <?php 
                                                $result2 = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1'";?>

                              <tbody id="homePageView2">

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
             </div>
                <!-- /.row -->
             </section>
            </div>
            <!-- /#page-wrapper -->
            <div class="modal fade" id="modalcurrnt_pos" tabindex="-1" role="dialog">

               <div class="modal-dialog modal-lg">

                  <div class="modal-content">

                     <div class="modal-header">

                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                       

                     </div>

                     <div class="modal-body">

                     </div>

                     <div class="modal-footer">

                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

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
      var pgNm = "dispatch";
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var altbsurch = $("#search_input_all").val();
      var inv_no = $('#inv_no').val();
      var supplier_name = $('#supplier_name').val();
      var organisation = $('#organisation').val();
      var pname = $('#project').val();
      var godwn_id = $('#godown_name').val();
      if (pname !== '') {
         query += " AND z.id = '" + pname + "'";
      }
      if (inv_no != '') {
         query += " AND x.`inv_no` LIKE '%" + inv_no + "%'";
      }
      if (supplier_name != '') {
         query += " AND x.`suplr_name_id` = '" + supplier_name + "'";
      }
      if (organisation != '') {
         query += " AND x.`org_name_id` = '" + organisation + "'";
      }
      if (godwn_id != '') {
         query += " AND x.`godwn_id` = '" + godwn_id + "'";
      }
     
            if(fdt!='' && tdt!=''){
            query += " AND x.`dispatch_date` BETWEEN '"+fdt+"' AND '"+tdt+"'";
            } else if(fdt!=''){
            query += " AND x.`dispatch_date` = '"+fdt+"'";
            } else if(tdt!=''){
            query += " AND x.`dispatch_date` = '"+tdt+"'";
            }
            
        if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(x.`dispatch_date`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR  x.`inv_no` LIKE '%"+altbsurch+"%' OR z.`pname` LIKE '%"+altbsurch+"%' OR y.`supplier_name` LIKE '%"+altbsurch+"%' OR a.`organisation` LIKE '%"+altbsurch+"%'  OR b.`inventory_name` LIKE '%"+altbsurch+"%')";
        }
        query += ' GROUP BY x.`unique_id`';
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
      if (field == 'transit_date') {
         query += " ORDER BY x.`created_on`";
      }
      if (field == 'dispatch_date') {
         query += " ORDER BY x.`dispatch_date`";
      }
      if (field == 'inv_no') {
         query += " ORDER BY x.`inv_no`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY y.`supplier_name`";
      }
      if (field == 'organisation') {
         query += " ORDER BY a.`organisation`";
      }
      if (field == 'pname') {
         query += " ORDER BY z.`pname`";
      }
      if (field == 'godown_id') {
         query += " ORDER BY b.`inventory_name`";
      }
      query += sortby;
      console.log(query);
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
         $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_dispatch_dwnld.php?tab_pane='+tab+'"');
      });
   });
</script>
<script type="text/javascript">

  
         function openpomodal(uid){
         
           

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/purchase/panel/currnt_pos_return.php",

                 data: { unqId : uid },

                 cache: false,

                 success: function(html){

                   $("#modalcurrnt_pos").find(".modal-body").empty();

                   $("#modalcurrnt_pos").find(".modal-body").append(html);

               }

             });

         }

         

          function pdfWithAllDispatch(){

            var fdt = convertDateFormat($('#id_0').val());
            var tdt = convertDateFormat($('#id_1').val());
            var altbsurch = $("#search_input_all").val();
            var inv_no = $('#inv_no').val();
            var supplier_name = $('#supplier_name').val();
            var organisation = $('#organisation').val();
            var pname = $('#project').val();
            var godwn_id = $('#godown_name').val();


            
            window.location.replace("<?php echo SITE_URL; ?>/basic/purchase/panel/view_dispatch_all_pdf.php?altbsurch="+altbsurch+"&fdt="+fdt+"&tdt="+tdt+"&inv_no="+inv_no+"&supplier_name="+supplier_name+"&organisation="+organisation+"&pname="+pname+"&godwn_id="+godwn_id);
         }

     

      </script>