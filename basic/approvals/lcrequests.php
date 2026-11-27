<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include('conditionsformatrix.php'); ?>
<?php include('functions.php'); ?>
<?php 
  $arr_dept_head=array('82'); //1st approver (sumitk)
  $second_approver = array("1"); //2nd approver (kamlesh)
  $third_approver = array("43"); //3rd approver (samarendra)
?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('table').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
            
<?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
<div class ="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="panel panel-default">
            <div class="panel-body">
               <!-- uy -->
               <div class="panel tabbed-panel panel-primary border-0">
                  <div class="panel-heading clearfix">
                        <ul class="nav nav-tabs" style="font-weight: bold">
                           
                           <?php 
                            if( in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver) )
                            {
                                $where_pending = $where_myapprved =  $where_myhold = '';
                                if ( in_array($sessionid, $arr_dept_head) ) 
                                {
                                  $where_pending.="aprv_status='0'";
                                  $where_myapprved.="aprvr_stg='1' ";
                                  $where_myhold.="aprv_status='7' ";
                                }
                              
                                if ( in_array($sessionid, $second_approver) ) 
                                {
                                  $where_pending.="aprv_status='1'";
                                  $where_myapprved.="aprvr_stg='2' ";
                                  $where_myhold.="aprv_status='8' ";
                                }
                              
                                if ( in_array($sessionid, $third_approver) ) 
                                {
                                  $where_pending.="aprv_status='2'";
                                  $where_myapprved.="aprvr_stg='3' ";
                                  $where_myhold.="aprv_status='9' ";
                                }
                              
                                $pending_lcr_request = mysqli_query($con,"SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE ".$where_pending." ");
                                $fetch_pend_lcr_req = mysqli_fetch_object($pending_lcr_request); 

                                $hold_lcr_request = mysqli_query($con,"SELECT COUNT(id) AS myhold_lcr FROM fin_lcr WHERE ".$where_myhold." ");
                                $fetch_hold_lcr_req = mysqli_fetch_object($hold_lcr_request);
                                ?>
                                <li class="active">
                                  <a href="#tab-primary-1" data-toggle="tab">My Pendings (<?php echo $fetch_pend_lcr_req->pending_lcr; ?>)</a>
                                </li>
                                <li>
                                    <a href="#tab-primary-2" data-toggle="tab" >My Hold (<?php echo $fetch_hold_lcr_req->myhold_lcr; ?>)</a>
                                </li>
                               <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="panel-body border-0">
                        <div class="tab-content">
                            <?php
                            $arr_dept_head=array('82'); //1st approver(sumitk)
                            $second_approver = array("1"); //2nd approver(kamlesh)
                            $third_approver = array("43"); //3rd approver(samarendram)

                            if( in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver) )
                            {
                                $where=$myaprv=$myhold='';

                                if ( in_array($sessionid, $arr_dept_head) ) 
                                {
                                  $where.="x.aprv_status='0'";
                                  $myaprv.="aprvr_stg='1' ";
                                  $myhold.="x.aprv_status='7' ";
                                }

                                if ( in_array($sessionid, $second_approver) ) 
                                {
                                  $where.="x.aprv_status='1'";
                                  $myaprv.="aprvr_stg='2' ";
                                  $myhold.="x.aprv_status='8' ";
                                }

                                if ( in_array($sessionid, $third_approver) ) 
                                {
                                  $where.="x.aprv_status='2'";
                                  $myaprv.="aprvr_stg='3' ";
                                  $myhold.="x.aprv_status='9' ";
                                }
                            }
                            ?>
                            <div class="tab-pane fade in active" id="tab-primary-1">
                                <div class="table-responsive">
                                    <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                        <thead>
                                            <tr>
                                               <th>Sl. No.</th>
                                               <th>LCR No.</th>
                                               <th>Date</th>
                                               <th>Organisation</th>
                                               <th>Project</th>
                                               <th>Supplier</th>
                                               <th>Amount</th>
                                               <th>Credit Days</th>
                                               <th>Created By</th>
                                               <th>Status</th>
                                               <th>Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody id="Lc_request_list">
                                        <?php 
                                        $result = mysqli_query($con,"SELECT x.* , y.`organisation` , z.`supplier_name` , a.`pname` , c.`fullname` 
                                                        FROM `fin_lcr` x
                                                        LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`
                                                        LEFT JOIN `prj_supplier` z ON x.`party`=z.`id`
                                                        LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`
                                                        LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`
                                                        WHERE x.`status`='1' AND ".$where." ORDER BY x.`id` DESC");
                                        $st=1;
                                        while($fetch=mysqli_fetch_object($result))  
                                        {
                                            if($fetch->aprv_status=='0')
                                            { 
                                              $status='Raised';
                                            }

                                            if($fetch->aprv_status=='1')
                                            { 
                                              $status='1st Stage Approved';
                                            }

                                            if($fetch->aprv_status=='2')
                                            {
                                              $status='2nd Stage Approved';
                                            }

                                            if($fetch->aprv_status=='3')
                                            { 
                                              $status='3rd Stage Approved';
                                            }

                                            if($fetch->aprv_status=='4')
                                            { 
                                              $status='1st Stage Recheck';
                                            }

                                            if($fetch->aprv_status=='5')
                                            { 
                                              $status='2nd Stage Recheck';
                                            }

                                            if($fetch->aprv_status=='6')
                                            { 
                                              $status='3rd Stage Recheck';
                                            }

                                            if($fetch->aprv_status=='7')
                                            { 
                                              $status='1st Stage Hold';
                                            }

                                            if($fetch->aprv_status=='8')
                                            { 
                                              $status='2nd Stage Hold';
                                            }

                                            if($fetch->aprv_status=='9')
                                            { 
                                              $status='3rd Stage Hold';
                                            }

                                            if($fetch->aprv_status=='10')
                                            { 
                                              $status='1st Stage Cancelled';
                                            }

                                            if($fetch->aprv_status=='11')
                                            { 
                                              $status='2nd Stage Cancelled';
                                            }

                                            if($fetch->aprv_status=='12')
                                            { 
                                              $status='3rd Stage Cancelled';
                                            }
                                            ?>
                                            <tr>
                                                <td><?php echo $st; ?></td>
                                                <td><?php echo $fetch->lcrno; ?></td>
                                                <td><?php echo $fetch->lcrdt; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td><?php echo $fetch->pname; ?></td>
                                                <td><?php echo $fetch->supplier_name; ?></td>
                                                <td>
                                                    <?php
                                                    $lc_request_amnt = mysqli_query($con,"SELECT SUM(amnt) AS req_amnt FROM `fin_lcr_po_dtls` WHERE `lcr_id`='".$fetch->id."' "); 
                                                    $res_lc_request_amnt=mysqli_fetch_object($lc_request_amnt);
                                                   echo $res_lc_request_amnt->req_amnt; ?>
                                                </td>
                                                <td><?php echo $fetch->cday; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $status; ?></td>
                                                <td><a href="../finance/LC_Processing/lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>
                                            </tr>
                                            <?php 
                                            $st++; 
                                        }
                                      ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab-primary-2">
                                <div class="table-responsive">
                                    <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                        <thead>
                                            <tr>
                                               <th>Sl. No.</th>
                                               <th>LCR No.</th>
                                               <th>Date</th>
                                               <th>Organisation</th>
                                               <th>Project</th>
                                               <th>Supplier</th>
                                               <th>Amount</th>
                                               <th>Credit Days</th>
                                               <th>Created By</th>
                                               <th>Status</th>
                                               <th>Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
                                        $result = mysqli_query($con,"SELECT x.* , y.`organisation`, z.`supplier_name`, a.`pname`, c.`fullname`
                                                FROM fin_lcr x 
                                                LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`
                                                LEFT JOIN `prj_supplier` z ON x.`party`=z.`id`
                                                LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`
                                                LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`                                                
                                                WHERE  x.`status`='1' AND ".$myhold." ");
                                        $st=1;
                                        while($fetch=mysqli_fetch_object($result))  
                                        {
                                            if($fetch->aprv_status=='0')
                                            { 
                                              $status='Raised';
                                            }

                                            if($fetch->aprv_status=='7')
                                            { 
                                              $status='1st Stage Hold';
                                            }

                                            if($fetch->aprv_status=='8')
                                            { 
                                              $status='2nd Stage Hold';
                                            }

                                            if($fetch->aprv_status=='9')
                                            { 
                                              $status='3rd Stage Hold';
                                            }

                                            ?>
                                            <tr>
                                                <td><?php echo $st; ?></td>
                                                <td><?php echo $fetch->lcrno; ?></td>
                                                <td><?php echo $fetch->lcrdt; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td><?php echo $fetch->pname; ?></td>
                                                <td><?php echo $fetch->supplier_name; ?></td>
                                                <td>
                                                    <?php
                                                    $lc_request_amnt = mysqli_query($con,"SELECT SUM(amnt) AS req_amnt FROM `fin_lcr_po_dtls` WHERE `lcr_id`='".$fetch->id."' "); 
                                                    $res_lc_request_amnt=mysqli_fetch_object($lc_request_amnt);
                                                   echo $res_lc_request_amnt->req_amnt; ?>
                                                </td>
                                                <td><?php echo $fetch->cday; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $status; ?></td>
                                                <td><a href="../finance/LC_Processing/lcrequestview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>
                                            </tr>
                                            <?php 
                                            $st++; 
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
               </div>
               <!-- uy -->
               <!-- /.table-responsive -->
            </div>
            <!-- panel body ends-->
        </div>
    </div>
</div>
<!-- /row ends here -->