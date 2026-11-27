<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php require_once('../../auth.php');?>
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
                <h5 class="fw-bolder text-center">STOCK ASSIGN PENDING LISTdf</h5>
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
                                <th class="sorting">SN NO</th>
                               <th class="text-center sorting">ASSET NO</th>
                               <th class="text-center sorting">SERIAL NO</th>
                               <th class="text-center sorting">NAME OF ASSET</th>
                               <th class="text-center sorting">DATE OF PURCHASE</th>
                               <th class="text-center sorting">CURRENT LOCATION</th>
                               <th class="text-center sorting">USED BY</th>
                               <th class="text-center sorting">ASSIGN DATE</th>
                               <th class="text-center sorting">STATUS</th>
                               <th class="text-center sorting">PENDING WITH</th>
                               <th class="text-center sorting">OPERATION</th>
                             </tr>
                        </thead>
                        <tbody>
                           <?php  
                           // $sessionid = $_SESSION['ERP_SESS_ID'];
                           // $url = 'asset/asset_panel/stock_assign.php';
                           // $menuid = getMenuById($con,$url);
                           // $totl = gettotal_pendingcount($con,'aset_stock_assaignment','appr_status','stage',$menuid,'','created_by','aset_stock_assign_msg_dtls');
                            
                           //     if($totl[0]>0) {
                           //             $peding_stg = "x.stage= '$totl[1]' AND (x.appr_status= '0' OR x.appr_status= '2')";
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.stage as xstage,x.appr_status as xstatus,y.*, y.id as yid,z.fullname FROM aset_stock_assaignment AS x LEFT JOIN aset_stock_entry AS y ON y.auto_serial = x.asset_no LEFT JOIN vw_aset_stock_assaignment AS z ON x.assaign_to = z.assaign_to WHERE (x.appr_status= '0' OR x.appr_status= '2') GROUP BY y.auto_serial ORDER BY y.id DESC");
                              $i=1;
                                while($fetch=mysqli_fetch_object($result)){
                                $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
                                $menuid = getMenuById($con,$url);
                                $stage_no=$fetch->xstage;
                                $stat = $fetch->appr_status;
                                $createddate = $fetch->xcreated;
                                $created_by=$fetch->xcreatedby;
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
                            ?>
                              <tr>  
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($fetch->date_purchase)); ?></td>

                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                       
                                       if (mysqli_num_rows($ass_data) > 0) {
                                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo date('d-m-Y H:i:s', strtotime($fetch_ass_data->assaign_dt)); ?></td>
                                <?php } } ?>
                                    <td>
                                    <?php 
                                    $serial = $fetch->auto_serial;
                                    $id = $fetch->xid;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND y.id = '$id' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                       
                                       if (mysqli_num_rows($ass_data) > 0) {
                                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {  

                                       $stage_no  = $fetch_ass_data->stage;
                                       $stat      = $fetch_ass_data->appr_status; 
                                       $url       = 'asset/asset_panel/stock_assignment/stock_assign.php';
                                       $menuid    = getMenuById($con,$url);// provide menu id
                                       $table     = "aset_stock_assign_msg_dtls";//details table name
                                       $fieldname = "stock_assign_id";// parent id coulmn name in details table
                                       $refid     = $fetch_ass_data->id;//parent id of main table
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
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch_ass_data->created_by; 
                                             $url      = "asset/asset_panel/stock_assignment/stock_assign.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch_ass_data->stage; 
                                             $stat     = $fetch_ass_data->appr_status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>
                                       
                                    <a href="../../basic/asset/asset_panel/stock_assignment/stock_assaign_view.php?aset_no=<?php echo $fetch->asset_no; ?>&&id=<?php echo $fetch_ass_data->yid; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                    </td>
                                <?php } }else{ ?>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                    <?php 
                                    $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                                       
                                       if (mysqli_num_rows($ass_data) > 0) {
                                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {  

                                       $stage_no  = $fetch_ass_data->stage;
                                       $stat      = $fetch_ass_data->appr_status; 
                                       $url       = 'asset/asset_panel/stock_assignment/stock_assign.php';
                                       $menuid    = getMenuById($con,$url);// provide menu id
                                       $table     = "aset_stock_assign_msg_dtls";//details table name
                                       $fieldname = "stock_assign_id";// parent id coulmn name in details table
                                       $refid     = $fetch_ass_data->id;//parent id of main table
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
                                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch_ass_data->created_by; 
                                             $url      = "asset/asset_panel/stock_assignment/stock_assign.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch_ass_data->stage; 
                                             $stat     = $fetch_ass_data->appr_status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                <?php } } ?>
                                    <td>
                                    <a href="../../basic/asset/asset_panel/stock_assignment/stock_assaign_view.php?aset_no=<?php echo $fetch->asset_no; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>

                                    </td>
                                <?php } ?>                              
                                </tr>
                                <?php } } //}?>
                           </tbody>
                      </table>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>

   