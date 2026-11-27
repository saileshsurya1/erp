<?php 
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');

  
  if(isset($_GET['id'])){
    $id=$_GET['id'];
        // $ex_id = $_GET['ex'];
        $query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");
        // $ftch = mysqli_fetch_object($query);
  }
         
    
    $title='Procurement Request DETAILS';
    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    ob_start();

?>
<div style="text-align: center; font-size:15px; font-weight: 600;">
    <h3><?php echo $title;  ?></h3>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
        <div class="table-responsive">
            <h4 class="mt-4">Basic Details</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-success">
                        <th>Asset PR No</th>
                        <th>Date</th>
                        <th>Requested By</th>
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
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
        <div class="table-responsive">
            <h4 class="mt-4">Required For</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-success">
                        <th>Slno</th>
                        <th>Required For</th>
                        <th>Department</th>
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
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
        <div class="table-responsive">
            <h4 class="mt-4">Asset Details</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-success">
                        <th>Slno</th>
                        <th>Name</th>
                        <th>UOM</th>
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
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
        <div class="table-responsive">
            <h4 class="mt-4">Total Cost</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-success">
                        <th>Slno</th>
                        <th>Amount</th>
                        <th>LPP Amount</th>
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
        </div>
    </div>
</div>


<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
        <div class="table-responsive">
            <h4 class="mt-4">Total Cost</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr class="bg-success">
                        <th>Total Cost</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php
                        $query = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE status = '0' AND pr_id = '$id'");

                        $new_qry = mysqli_query($con, "SELECT * FROM aset_pr_req_to WHERE pr_id = '$id' ORDER BY id DESC LIMIT 1");
                        $new_qry_data = mysqli_fetch_object($new_qry);
                        $new_rate_amount = mysqli_fetch_object($new_qry);
                    ?>
                    <input type="text" 
                            name="amount[]" 
                            id="amount" 
                            class="form-control w-25"  
                            placeholder="Enter Total Amount" 
                            readonly 
                            onkeyup="getTotal()" 
                            value="<?php 
                                if (isset($new_rate_amount->amount)) {
                                echo $new_rate_amount->amount;
                                } elseif (isset($new_qry_data->amount)) {
                                echo $new_qry_data->amount;
                                } 
                            ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
  
        <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                     <h4 class="fw-bolder action-heading">Action Message:</h4>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Status</th>
                                             <th>Action By</th>
                                             <th>Date</th>
                                             <th>Message</th>
                                             <th>IP Address</th>
                                             <!-- <th>Device ID</th> -->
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
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
        </div>
<?php 
 $html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); 
$stylesheet = '<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 11px;
    color: #000;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  table th, table td {
    border: 1px solid #000;
    padding: 8px 10px;
    vertical-align: top;
    text-align: left;
  }

  table th {
    background-color: #b3d9ff;
    color: #000;
    font-weight: bold;
  }

  .fw-bolder {
    font-weight: 600;
  }

  .text-center {
    text-align: center;
  }

  h4{
    font-size: 14px;
    font-weight: bold;
    color: #333;
    margin: 10px 0 5px 0;
  }
    .action-heading {
    padding: 8px 12px;
    color: #222;
    font-weight: bold;
  }
</style>';


$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Procurement_Request.pdf', 'D'); 
exit;
?>