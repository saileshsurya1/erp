<?php require_once('../../../config.php'); ?>
<?php include('../../../approvalmatrixfunction.php'); ?>
<?php require_once('../../../auth.php');?>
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
                <h5 class="fw-bolder text-center">ARREAR PENDING LIST</h5>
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
                                <th class="sn">S/N</th>
                                <th class="text-center pi">DATE</th>
                                <th class="invoicenum">ARREAR NAME</th>
                                <th class="text-center rwqno">CALCULATION ON</th>
                                <th class="text-center status">STATUS</th>
                                <th class="text-center operations">PENDING WITH</th>
                                <th class="text-center viewp">OPERATIONS</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php  
                                $query = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE (a.status= 2 || a.status = 0) ORDER BY a.id DESC");
                                $i=1; 
                                   while($fetch=mysqli_fetch_object($query)){
                                    $stage_no = $fetch->stage_no;
                                    $stat = $fetch->status;
                                    $url = 'master_hr/arrear/arrear_list.php';
                                    $menuid = getMenuById($con,$url);// provide menu id
                                    $action_button_show = checkbutton($con,$menuid,$stage_no,$stat);
                                    $empdtls = explode(',',$action_button_show);
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    if(in_array($sessionid, $empdtls)){
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetch->created_on;?></td>
                                <td><?php echo $fetch->mstr_type_value;?></td>
                                <td><?php echo $fetch->arrear_cal;?></td>
                                <td class="text-center status px-2">
                                 <?php
                                    $table = "hr_arrear_mstr_dtls"; //details table name
                                    $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                                    $getfield = "remarks";
                                    $refid = $fetch->id; //parent id of main table
                                    $refcolmn = "approved_status";
                                    $stat = $fetch->status;
                                 if ($stat == '0') {
                                     $status = 'Request Raised';
                                     $color = 'color:Orange';
                                 } else {
                                     $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                                     $color = 'color:blue';
                                 }
                                    ?>
                                 <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                              </td>
                                <td class="text-center operations px-2">
                                 <?php
                                    $empid = $fetch->created_by;
                                     $url = "master_hr/arrear/arrear_list.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $empid);
                                    $stage_no = $fetch->stage_no;
                                    $stat = $fetch->status;
                                    if ($stat == 0 || $stat == 2) {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $color = 'color:Red';
                                    } else {
                                        $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $fetch->id, $stat, 'emp_name');
                                        $color = 'color:Green';
                                    }
                                    ?>
                                 <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                              </td>
                                <td class="text-center viewp">
                                 <a href="../../basic/master_hr/arrear/arrear_view.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                </td>
                                </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>