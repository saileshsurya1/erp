<?php require_once('../../auth.php');?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>

<!-- Data tables start-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!--  Data tables end// -->
<script>
    $(document).ready(function() { 
    $('#all_request_table').DataTable();
  })
</script>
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
   .dropdown-menu{
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   }   
   #listing_tableID th,
   #listing_tableID td {
   display: none;
   }
   #listing_tableID th.actv,
   #listing_tableID td.actv {
   display: table-cell;
   }
   #listing_tableID thead {
   position: inherit;
   }
  .table-responsive {
    overflow-x: auto!important;
}
</style>
  <div class="row">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
      <div class="panel tabbed-panel panel-info">
         <div class="panel-heading clearfix p-0">
             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
               <ul class="nav nav-tabs">
               </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder text-center">ASSET FIELD PENDING LIST</h5>
            </div>
        </div>
    </div>
    <div class="panel-body p-0">
        <div class="tab-content">
           <div class="tab-pane fade active in" id="listing_reqtab">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="all_request_table">
                        <thead class="bg-dark">
                            <tr>
                              <th class="sn">Slno</th>
                              <th class="invoicenum px-2">Sub Type</th>
                              <th class="invoicenum px-2">Created On </th>
                              <th class="invoicenum px-2">Created By</th>
                              <th class="text-center operations px-2">Status</th>
                              <th class="text-center operations px-2">Pending with</th>
                              <th class="text-center operations px-2">Operation</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php  
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                               $url = 'asset/asset_panel/asset_field_appr.php';
                               $menuid = getMenuById($con,$url);
                               $totl = gettotal_pendingcount($con,'aset_feild_entry','status','aprvl_stage',$menuid,'','created_by','aset_feild_msg_dtls');
                               if($totl[0]>0)
                                       {
                                       $peding_stg = " x.`aprvl_stage`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') "; 
                                       $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND ".$peding_stg." GROUP BY x.sub_type_id ");
                              $sl=1;
                              $created_by = $_SESSION['ERP_SESS_ID']; 
                              while ($fetch = mysqli_fetch_object($result)) {
                                             $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND ( status = '0' OR status = '2') ORDER BY id DESC LIMIT 1");
                                while($fetchStatus = mysqli_fetch_object($latestStatus)) {

                                       $stage_no=$fetchStatus->aprvl_stage;
                                            $stat = $fetchStatus->status;

                                            $createddate = $fetchStatus->created_on;

                                            $created_by=$fetchStatus->created_by;

                                            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                                            $getapproval=mysqli_fetch_object($approval_sqry);
                                            $parent_id = $getapproval->id;
                                            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                            $stage_number = mysqli_num_rows($approval_sqrydtls1);
                                            if($stage_number==0){
                                                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                                                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                                                $dtls_emp_type = $getapproval_final->emp_type;
                                            }else{
                                                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                                $getapproval_emp=mysqli_fetch_object($approval_emp);
                                                $dtls_emp_type = $getapproval_emp->emp_type;
                                            }
                                            $dept_id=getdeptid($con,$created_by);
                                            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                                            $appr_arr=explode(",",$approvar);
                                            $emp_id = $_SESSION['ERP_SESS_ID'];
                                            if(in_array($emp_id,$appr_arr)){

                                  $created_by = $fetch->created_by;
                                  $url = 'asset/asset_panel/asset_field_appr.php';
                                  $menuid = getMenuById($con,$url);
                                  $deptid = getdeptid($con,$created_by);
                                  $stage = $fetch->aprvl_stage;
                                  $status = $fetch->status;
                                  $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                                  $sessionid = $_SESSION['ERP_SESS_ID'];
                                  $empdtls = explode(',',$action_button_show);
                                  if(in_array($sessionid, $empdtls)){
                            ?>
                              <tr>
                                  <td><?php echo $sl++;?></td>
                                  <td><?php echo $fetch->subtypenm; ?></td>
                                  <td><?php echo $fetchStatus->created_on;?></td>
                                  <td><?php  
                                     $createdby=$fetchStatus->created_by;
                                     $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                                       $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
                                 <td>  
                                     <?php
                                        $stage_no  = $fetchStatus->aprvl_stage;
                                        $stat      = $fetchStatus->status;
                                        $url       = 'asset/asset_panel/asset_field_appr.php';
                                        $menuid    = getMenuById($con,$url);// provide menu id
                                        $table     = "aset_feild_msg_dtls";//details table name
                                        $fieldname = "feild_id";// parent id coulmn name in details table
                                        $refid     = $fetchStatus->id;//parent id of main table
                                        $refcolmn  = "app_status";
                                        $getfield  ="stage_remark";//to fetch approved by id from details table
                                        if ($stat == '0') {
                                        $status = 'Request Raised';
                                        $color = 'color:Orange';
                                       } else {
                                           $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                           $color = 'color:green';
                                        }
                                        ?>
                                        <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                  </td>
                                  <td>
                                     <?php
                                        $empid    = $fetchStatus->created_by; 
                                        $url      = "asset/asset_panel/asset_field_appr.php";
                                        $menuid   = getMenuById($con, $url);
                                        $deptid   = getdeptid($con, $empid);
                                        $stage_no = $fetchStatus->aprvl_stage;
                                        $stat     = $fetchStatus->status; 
                                        if ($stat == 0 || $stat == 2) {
                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            $color = 'color:Red';
                                        } 
                                        // else {
                                        //     $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetch->id, $stat, 'approved_by');
                                        //     $color = 'color:Green';
                                        // } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                  </td>
                                 <td>
                                     <!--<a href="../../basic/asset/asset_panel/asset_field_creation_view.php?id=<?php //echo $fetch->sub_type_id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>-->
                                     <a href="../../basic/asset/asset_panel/asset_field_creation_view.php?id=<?php echo $fetch->sub_type_id;?>&xid=<?php echo $fetchStatus->id;?>&sub_type_id=<?php echo $fetchStatus->sub_type_id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                 </td>
                              </tr>
                              <?php } } } } }?> 
                           </tbody>
                      </table>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>