<?php 
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
?>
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
                <h5 class="fw-bolder text-center">PROCUREMENT PENDING LIST</h5>
            </div>
        </div>
    </div>
    <div class="panel-body p-0">
        <div class="tab-content">
           <div class="tab-pane fade active in" id="listing_reqtab">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="">
                        <thead class="bg-dark">
                            <tr>
                                <th class="sorting">SN</th>
                                   <th class="text-center sorting">Asset PR No</th>
                                   <th class="text-center sorting">Date</th>
                                   <th class="text-center sorting"> Request By</th>
                                   <th class="text-center sorting"> Request For</th>
                                   <th class="text-center sorting"> Item Details</th>
                                   <th class="text-center sorting">Cost Center</th>
                                   <th class="text-center sorting">Location</th>
                                   <!-- <th class="text-center sorting">Position</th> -->
                                   <th class="text-center sorting">Status</th>
                                   <th class="text-center sorting">Pending With</th>
                                   <th class="text-center sorting">Sdate</th>
                                   <th class="text-center sorting">Operation</th>
                             </tr>
                        </thead>
                        <tbody>
                           <?php  
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                               $url = 'asset/asset_panel/procurement_list.php';
                               $menuid = getMenuById($con,$url);
                               $totl = gettotal_pendingcount($con,'aset_pr','status','stage_no',$menuid,'','created_by','aset_pr_req_to');
                               if($totl[0]>0)
                                           {
                                           $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
                                        $result =  mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id WHERE ".$peding_stg."
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
                              $i=1;
                              $created_by = $_SESSION['ERP_SESS_ID']; 
                                while($fetch=mysqli_fetch_object($result)){
                                      $created_by = $fetch->created_by;
                                      $url = 'asset/asset_panel/procurement_list.php';
                                      $menuid = getMenuById($con,$url);
                                      $deptid = getdeptid($con,$created_by);
                                      $stage = $fetch->stage_no;
                                      $status = $fetch->xstatus;
                                      $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                                      $sessionid = $_SESSION['ERP_SESS_ID'];
                                      $empdtls = explode(',',$action_button_show);
                                      if(in_array($sessionid, $empdtls)){
                            ?>
                              <tr>

                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->aset_pr_no; ?></td>
                                    <td><?php echo $fetch->created_on; ?></td>
                                    <?php
                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    ?>
                                    <td><?php echo $fetch_name->fullname; ?></td>
                                    <?php
                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    ?>
                                    <td><?php echo $fetch_name->fullname; ?></td>
                                    <td>
                                        <?php
                                        $id = $fetch->xid;
                                        $qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
                                        $query2 = mysqli_query($con, $qry);
                                        $j = 1;
                                        while ($ftch_dtl = mysqli_fetch_object($query2)) {
                                            echo '<b>' . $j++ . '.</b>' . $ftch_dtl->name . '<br>';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->pname;?></td>
                                    <td><?php echo $fetch->godown; ?></td>
                                    <?php
                                        $id = $fetch->xid;
                                        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

                                        $fetch_position = mysqli_fetch_object( $query);
                                    ?>
                                    <!-- <td><?php //echo $fetch_position->fullname; ?></td> -->
                                    <?php //if($fetch->xstatus == '2') { ?>
                                    <!-- <td><?php //echo "rejected";?></td>
                                    <?php //} else if($fetch->xstatus == '1') { ?>
                                    <td><?php //echo "approved";?></td>
                                    <?php //} else { ?>
                                    <td><?php //echo "pending";?></td>
                                    <?php //} ?> -->
                                    <td>
                                       <?php
                                          $stage_no  = $fetch->stage_no;
                                          $stat      = $fetch->xstatus;
                                          $url       = 'asset/asset_panel/procurement_list.php';
                                          $menuid    = getMenuById($con,$url);// provide menu id
                                          $table     = "aset_pr_req_to";//details table name
                                          $fieldname = "pr_id";// parent id coulmn name in details table
                                          $refid     = $fetch->xid;//parent id of main table
                                          $refcolmn  = "status";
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
                                    <td><?php //echo $fetch_position->fullname; ?>
                                       <?php
                                             $empid = $fetch->created_by; 
                                             $url = "asset/asset_panel/procurement_list.php";
                                             $menuid = getMenuById($con, $url);
                                             $deptid = getdeptid($con, $empid);
                                             $stage_no = $fetch->stage_no;
                                             $stat = $fetch->xstatus; 
                                             if ($stat == 0 || $stat == 2) {
                                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                 $color = 'color:Red';
                                            } else {
                                                 $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
                                                 $color = 'color:Green';
                                            } 
                                        ?>
                                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                                    </td>
                                    <td><?php echo $fetch_position->date; ?></td>
                                    <td><a href="../../basic/asset/asset_panel/procurement_view.php?id=<?php echo $fetch->xid; ?>"
                                          style="text-decoration:none;"
                                          class="btn btn-primary btn-xs"><b>view</b></a></td>
                                    </tr>
                                    <?php 
                                    $i++; } } }
                                    if(isset($Error_message)) {
                                       echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                                        } 
                                    ?>
                           </tbody>
                      </table>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>

   