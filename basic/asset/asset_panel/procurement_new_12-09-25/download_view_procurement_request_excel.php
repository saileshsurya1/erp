<?php
    header("Cache-Control: no-cache, must-revalidate");
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    require_once('../../../auth.php');
    require_once('../../../config.php');
    
    
    $id= $_GET['id'];

    if(isset($_GET['id'])){
    $id = $_GET['id'];
    // echo "SELECT x.empid,x.marital_status,x.phone_no,x.alt_phone_no,x.email_id, m.fullname AS emp_name FROM hr_basic_details x LEFT JOIN mstr_emp m ON x.empid = m.id WHERE x.id = '$id'";exit;
    
    $query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");

  }
    
    $filename = "Procurement_Request_Excel" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
?>
    <!--Basic Details-->
    <table border="1">
        <thead class="bg-dark">
            <tr style="background-color: #004085; color: #ffffff;">
                <th colspan='8' class="text-center">EMPLOYEE BASIC DETAILS</th>
            </tr>
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th colspan='8'>Basic Details</th>  
            </tr>
            <tr style="background-color: #e9ecef;">
                <th class="sn">Asset PR No</th>
                <th class="invoicenum px-2">Date</th>
                <th class="invoicenum px-2">Requested By</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Location</th>
                <th>Purpose</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $i = 1;
                while ($row = mysqli_fetch_object($query)) {
                    echo '<tr>';
                    echo '<td>' . $row->aset_pr_no . '</td>';
                    echo '<td>' . date('Y-m-d', strtotime($row->created_on)) . '</td>';
                    echo '<td>' . $row->fullname . '</td>';
                    echo '<td>' . $row->pname . '</td>';
                    echo '<td>' . $row->spname . '</td>';
                    echo '<td>' . $row->godown . '</td>';
                    echo '<td>' . $row->purpose . '</td>'; 
                    $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id AND y.pr_id='$id' GROUP BY y.pr_id");
                    $fetch=mysqli_fetch_object($qry);
                    echo '<td>' . $fetch->message . '</td>';
                    echo '</tr>';
                }
            ?>
        </tbody>
    </table>


    <!--Required For-->
    <table border="1">
        <thead class="bg-dark">
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th colspan='3'>Required For</th>  
            </tr>
            <tr style="background-color: #e9ecef;">
                <th class="sn">Slno</th>
                <th class="invoicenum px-2">Required For</th>
                <th class="invoicenum px-2">Department</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $query1 = mysqli_query($con,"SELECT x.last_id,x.req_for,x.dept,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND x.req_for = y.id AND x.dept = z.id");
                $i=0;
                while ($ftch_req = mysqli_fetch_object($query1)) {
                    echo '<tr>';
                    echo '<td>' . $i++ . '</td>';
                    echo '<td>' . $ftch_req->fullname ." (".$ftch_req->designation.")" . '</td>';
                    echo '<td>' . $ftch_req->dept_name . '</td>';
                    echo '</tr>';
                }
            ?>
        </tbody>
    </table>


    <!--Asset Details-->
    <table border="1">
        <thead class="bg-dark">
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th colspan='7'>Asset Details</th>  
            </tr>
            <tr style="background-color: #e9ecef;">
                <th class="sn">Slno</th>
                <th class="invoicenum px-2">Name</th>
                <th class="invoicenum px-2">UOM</th>
                <th>QTY</th>
                <th>Rate</th>
                <th>LPP</th>
                <th>Specification</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $query1 = mysqli_query($con,"SELECT x.*,y.name FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id WHERE x.last_id = '$id' GROUP BY x.id");
                $i=0;
                while ($ftch_req = mysqli_fetch_object($query1)) {
                    echo '<tr>';
                    echo '<td>' . $i++ . '</td>';
                    echo '<td>' . $ftch_req->name . '</td>';
                    echo '<td>' . $ftch_req->uom . '</td>';
                    echo '<td>' . $ftch_req->qty . '</td>';
                    echo '<td>' . $ftch_req->rate . '</td>';
                    echo '<td>' . $ftch_req->lpp_amount . '</td>';
                    echo '<td>' . $ftch_req->description . '</td>';
                    echo '</tr>';
                }
            ?>
        </tbody>
    </table>


    <!--Total Cost-->
    <table border="1">
        <thead class="bg-dark">
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th colspan='3'>Total Cost</th>  
            </tr>
            <tr style="background-color: #e9ecef;">
                <th class="sn">Slno</th>
                <th class="invoicenum px-2">Amount</th>
                <th class="invoicenum px-2">LPP Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $puy = "SELECT x.id,x.req_to,x.pr_id,x.amount,x.total_lpp_amount, y.fullname,y.designation FROM aset_pr_req_to x, mstr_emp y WHERE x.req_to = y.id AND x.pr_id = '$id' AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1";
                    $puyconn = mysqli_query($con,$puy);
                    $i = 1;
                    $ftch_req_rate = mysqli_fetch_object($puyconn);

                    if ($ftch_req_rate->amount != null) {
                        // while ($ftch_req = mysqli_fetch_object($puyconn)) {
                            echo '<tr>';
                            echo '<td>' . $i++ . '</td>';
                            echo '<td>' . $ftch_req_rate->amount . '</td>';
                            echo '<td>' . $ftch_req_rate->total_lpp_amount . '</td>';
                            echo '</tr>';
                        // }
                    }
            ?>
        </tbody>
    </table>

    <!--Total Cost Display-->
    <table border="1">
        <thead class="bg-dark">
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th class="sn">Total Cost</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");
                $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                $new_qry_data = mysqli_fetch_object($new_qry);
            ?>
            <tr>
                <td>
                    <?php echo isset($new_qry_data->amount) ? $new_qry_data->amount : ''; ?>
                </td>
            </tr>
        </tbody>
    </table>

    <!--Action Details-->
    <table border="1" class="table table-striped table-bordered table-hover">
        <thead class="bg-dark" >
            <tr style="background-color: #668CB5; color: #ffffff;">
                <th colspan='6'>Action Message</th>
            </tr>
                <tr style="background-color: #e9ecef;">
                    <th class="sn">SL.NO</th>
                    <th>Status</th>
                    <th>Action By</th>
                    <th>Date</th>
                    <th>Message</th>
                    <th>IP Address</th>
                </tr>
        </thead> 
            <tbody>
                <?php
                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_pr_req_to WHERE pr_id = '$id' ORDER BY `id` DESC");
                    $i=1;
                    while($fatch=mysqli_fetch_object($query_action)){
                ?>
                <tr>
                    <td><?php echo $i;?></td>
                    <td class="text-warning2 fw-bolder"><?php
                    if($fatch->status == 4){ echo "Hold";
                        }else if($fatch->status == 6){ echo "Reject";
                        }else if($fatch->status == 3){ echo "Recheck Request";
                        }else if($fatch->status == 0){ echo " Raised";
                        } 
                    echo $fatch->stage_remark;?>
                    </td>
                    <td>
                        <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->req_to'");
                
                        $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                    <td><?php echo $date = date('d-m-Y H:i:s',strtotime($fatch->time));;?> 
                        </td>
                    <td><?php echo $fatch->message;?></td>
                    <td><?php echo $fatch->ip_addrs;?></td>
                </tr>
                <?php $i++; } ?>
            </tbody>
    </table>