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
                <h5 class="fw-bolder text-center">STOCK ENTRY PENDING LIST</h5>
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
                                <th class="sorting">SN</th>
                                <th class="text-center sorting">ASSET NO</th>
                                <th class="text-center sorting">SERIAL NO</th>
                                <th class="text-center sorting">NAME OF ASSET</th>
                                <th class="text-center sorting">CATEGORY</th>
                                <th class="text-center sorting">SUB CATEGORY</th>
                                <th class="text-center sorting">DATE OF PURCHASE</th>
                                <th class="text-center sorting">SUPPLIER</th>
                                <th class="text-center sorting">INVOICE NO</th>
                                <th class="text-center sorting">QTY</th>
                                <th class="text-center sorting">ITEM SUBTYPE</th>
                                <th class="text-center sorting">CURRENT LOCATION</th>
                                <th class="text-center sorting">USED BY</th>
                                <th class="text-center sorting">FROM DATE</th>
                                <th class="text-center sorting">APPROVAL STATUS</th>
                                <th class="text-center sorting">PENDING WITH</th>
                                <th class="text-center sorting">STATUS</th>
                                <th class="text-center sorting">OPERATION</th>
                             </tr>
                        </thead>
                        <tbody>
                           <?php  
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                               $url = 'asset/asset_panel/stock_list_appr.php';
                               $menuid = getMenuById($con,$url);
                               $totl = gettotal_pendingcount($con,'aset_stock_entry','status','stage',$menuid,'','created_by','asset_stock_entry_msg_dtls');
                               if($totl[0]>0)
                                           {
                                           $peding_stg = " `stage`= '$totl[1]' AND (`status`= '0' OR `status`= '2') ";
                                        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE ".$peding_stg." ORDER BY `id` DESC");
                              $i=1;
                              $created_by = $_SESSION['ERP_SESS_ID']; 
                                while($fetch=mysqli_fetch_object($result)){
                                      $created_by = $fetch->created_by;
                                      $url = 'asset/asset_panel/stock_list_appr.php';
                                      $menuid = getMenuById($con,$url);
                                      $deptid = getdeptid($con,$created_by);
                                      $stage = $fetch->stage;
                                      $status = $fetch->status;
                                      $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                                      $sessionid = $_SESSION['ERP_SESS_ID'];
                                      $empdtls = explode(',',$action_button_show);
                                      if(in_array($sessionid, $empdtls)){
                            ?>
                              <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->auto_serial ?></td>
                                    <td><?php echo $fetch->serial_no; ?></td>
                                    <td><?php echo $fetch->description; ?></td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_category != '') {
                                            echo $fetch->aset_category;
                                          }
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if( $fetch->aset_subcatagory != '') {
                                            echo $fetch->aset_subcatagory;
                                          }
                                          ?>
                                    </td>
                                    <td><?php echo $fetch->date_purchase; ?></td>
                                    <td><?php echo $fetch->supplier; ?></td>
                                    <td><?php echo $fetch->inv_no; ?></td>
                                    <td><?php echo $fetch->qty; ?></td>
                                    <td>
                                       <?php
                                          $serial = $fetch->item_name;
                                          $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                                          if(mysqli_num_rows($ass_data) > 0) {
                                            while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                              $fetch_ass_data->name;
                                            }
                                          }
                                          ?>
                                    </td>
                                    <?php
                                       $serial = $fetch->auto_serial;
                                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                                       $co = mysqli_num_rows($ass_data);
                                       if(mysqli_num_rows($ass_data) > 0) {
                                         while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                       ?>
                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                    <td>
                                       <?php 
                                          if ($fetch_ass_data->status == 1) {
                                            echo 'Approved';
                                          }elseif ($fetch_ass_data->status == 0) {
                                            echo 'Rejected';
                                          }else{
                                            echo 'Pending';
                                          }
                                          ?>
                                    </td>
                                    <td></td>
                                    <td>Assigned</td>
                                    <td nowrap>
                                       <a href="../../basic/asset/asset_panel/view_stock_report.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                    </td>
                                    <?php 
                                       }
                                       } else {
                                       ?>
                                    <td><?php echo $fetch->godowo; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                       <?php 
                                          // if ($fetch->status == 1) {
                                          //   echo 'Approved';
                                          // }elseif ($fetch->status == 0) {
                                          //   echo 'Pending';
                                          // }else{
                                          //   echo 'Rejected';
                                          // }
                                          ?>
                                          <?php
                                             $stage_no  = $fetch->stage;
                                             $stat      = $fetch->status;
                                             $url       = 'asset/asset_panel/stock_list_appr.php';
                                             $menuid    = getMenuById($con,$url);// provide menu id
                                             $table     = " asset_stock_entry_msg_dtls";//details table name
                                             $fieldname = "stock_entry_id";// parent id coulmn name in details table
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
                                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                             $empid    = $fetch->created_by; 
                                             $url      = "asset/asset_panel/stock_list_appr.php";
                                             $menuid   = getMenuById($con, $url);
                                             $deptid   = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage;
                                             $stat     = $fetch->status; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                             } else {
                                                 $data = statuswithother($con, 'asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                                                 $color = 'color:Green';
                                             } 
                                             ?>
                                          <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td>Not assigned</td>
                                    <td>
                                       <a href="../../basic/asset/asset_panel/view_stock_report.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                       </td>
                                    <?php } ?>
                                 </tr>
                              <?php
                                    } } }
                                 ?> 
                           </tbody>
                      </table>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>

   