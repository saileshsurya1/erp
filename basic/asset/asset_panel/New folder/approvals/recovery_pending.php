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
                <h5 class="fw-bolder text-center">Recovery Pending List</h5>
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
                               <th class="sorting">Slno</th>
                                <th class="text-center sorting">Asset No</th>
                                <th class="text-center sorting">Recovery Date</th>
                                <th class="text-center sorting">Present Location</th>
                                <th class="text-center sorting">Asset Name</th>
                                <th class="text-center sorting">Recovered From</th>
                                <th class="text-center sorting">Recovered By</th>
                                <th class="text-center sorting">Quality</th>
                                <th class="text-center sorting">Reason</th>
                                <th class="text-center sorting">Staus</th>
                                <th class="text-center sorting">Pending with</th>
                                <th class="text-center sorting">Operation</th>
                             </tr>
                        </thead>
                        <tbody>
                           <?php  
                             $result = mysqli_query($con,"SELECT x.id,x.auto_serial,x.description,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no AND y.recovered_from = z.id AND (y.`appr_status`= '0' OR y.`appr_status`= '2') ORDER BY y.id DESC");
                              $i=1;
                                while($fetch=mysqli_fetch_object($result)){
                                    $url = 'asset/asset_panel/recovery/recovery_list.php';
                                    $menuid = getMenuById($con,$url);
                                    $stage_no=$fetch->stage_no;
                                    $stat = $fetch->appr_status;
                                    $createddate = $fetch->recovered_on;
                                    $created_by=$fetch->recovered_by;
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
                                    <td><?php echo date('d-m-Y', strtotime($fetch->recovery_date)); ?></td>
                                    <td><?php echo $fetch->location; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php 
                                    $recov = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->recovered_by");
                                    $recov_by = mysqli_fetch_object($recov);
                                    echo $recov_by->fullname; ?></td>
                                    <td><?php echo $fetch->quality; ?></td>
                                    <td><?php echo $fetch->reson; ?></td>
                                    <td>
                                    <?php 
                                       $stage_no  = $fetch->stage_no;
                                       $stat      = $fetch->appr_status; 
                                       $url       = 'asset/asset_panel/recovery/recovery_list.php';
                                       $menuid    = getMenuById($con,$url);// provide menu id
                                       $table     = "aset_recovery_msg_dtls";//details table name
                                       $fieldname = "recovery_id";// parent id coulmn name in details table
                                       $refid     = $fetch->id;//parent id of main table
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
                                             $empid    = $fetch->recovered_by; 
                                             $url      = "asset/asset_panel/recovery/recovery_list.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no; 
                                             $stat     = $fetch->appr_status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, 'aset_recovery_msg_dtls', 'recovery_id', $fetch->id, $stat, 'approved_by');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>
                                       
                                    <a href="../../basic/asset/asset_panel/recovery/recovery_view.php?id=<?php echo $fetch->id; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                    </td>
                                                             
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

   