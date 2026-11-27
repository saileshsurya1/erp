<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>

            
<?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $empId = array('541');//manoj ojha
  $empId1 = array('18');//sisirkumar
  $i=1;
  if(in_array($session_id, $empId)){
    $creditqry = mysqli_query($con,"SELECT * FROM debit_notes WHERE status=-1 ORDER BY id DESC");     
  }
  else if(in_array($session_id, $empId1)){
    $creditqry = mysqli_query($con,"SELECT * FROM debit_notes WHERE status=2 ORDER BY id DESC");
  }
  $credcnt=mysqli_num_rows($creditqry);
?>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
  		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo pnd_dn_cnt($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
            <div class="panel-body">
                <div class="tab-content">

                    <div class="tab-pane fade active in" id="tab-primary-2">
                        <div class="table-responsive">
                            <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Debit Note No</th>
                                        <th>Type</th>
                                        <th>Invoice No</th>
                                        <th>Return Date</th>
                                        <th>Amount</th>
                                        <th>Organisation</th>
                                        <th>Head</th>
                                        <th><?=$usertypename?></th>
                                        <th>Status</th>
                                        <th class="noprint">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($credcnt>0){
                                        $slno=0;
                                        while($creditrec=mysqli_fetch_assoc($creditqry)){
                                            $slno++;
                                            $id=$creditrec['id'];
                                            $inv_id=$creditrec['inv_id'];
                                            $dn_type=$creditrec['dn_type'];
                                            if($dn_type==1)$dbtpe="Quantity Return";
                                            else if($dn_type==2)$dbtpe="Rate difference";
                                            else if($dn_type==3)$dbtpe="Cash Discount";
                                            $user_type=$creditrec['user_type'];
                                            $user_id=$creditrec['user_id'];
                                            $debit_note_no=$creditrec['debit_note_no'];
                                            if($debit_note_no=="")$cnno="XXXXXXXXXXXX";
                                            else $cnno=$debit_note_no;
                                            $to_org_id=$creditrec['org_id'];
                                            $return_date=$creditrec['return_date'];
                                            $format_return_date=date("d M Y",strtotime($return_date));
                                            $status=$creditrec['status'];
                                            $total_amt=$creditrec['total_amt'];
                                            $status=$creditrec['status'];
                                            if($status==1){
                                                $stname="Finally Approved";
                                                $ststyle="style='color:green';";
                                            }else if($status==-1){
                                                $stname="Pending";
                                                $ststyle="style='color:orange';";
                                            }else if($status==2){
                                                $stname="Initially Approved";
                                                $ststyle="style='color:lawngreen';";
                                            }else if($status==3){
                                                $stname="Cancelled";
                                                $ststyle="style='color:red';";                                                  
                                            }
                                            //number_format((float)$foo, 2, '.', '');

                                            if($user_type==1){
                                                $usertype_name="Supplier";
                                                $expqry = mysqli_query($con,"SELECT challan_no FROM fin_inv_proc_supplier WHERE id=$inv_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $invoice_no=$fetch->challan_no;

                                                $expqry = mysqli_query($con,"SELECT supplier_name FROM prj_supplier WHERE id=$user_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $user_name=$fetch->supplier_name;
                                            }else if($user_type==2){
                                                $usertype_name="Vendor";

                                                $expqry = mysqli_query($con,"SELECT invno FROM fin_voucher WHERE id=$inv_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $invoice_no=$fetch->invno;

                                                $expqry = mysqli_query($con,"SELECT vendor_name FROM prj_vendor WHERE id=$user_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $user_name=$fetch->vendor_name;
                                            }else if($user_type==3){
                                                $usertype_name="Transporter";

                                                $expqry = mysqli_query($con,"SELECT invno FROM transport_entry WHERE id=$inv_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $invoice_no=$fetch->invno;

                                                $expqry = mysqli_query($con,"SELECT transport_name FROM prj_transport WHERE id=$user_id");
                                                $fetch=mysqli_fetch_object($expqry);
                                                $user_name=$fetch->transport_name;
                                            }
                                            
                                            $user_name=ucwords(strtolower($user_name));
                                            $expqry = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id=$to_org_id");
                                            $fetch=mysqli_fetch_object($expqry);
                                            $organisation=$fetch->organisation;
                                            ?>
                                            <tr>
                                                <td align="center"><?=$slno?></td>
                                                <td><?=$cnno?></td>
                                                <td><?=$dbtpe?></td>
                                                <td><?=$invoice_no?></td>
                                                <td><?=$format_return_date?></td>
                                                <td align="right">&#8377;<?=$total_amt?></td>
                                                <td><?=$organisation?></td>
                                                <td><?=$usertype_name?></td>
                                                <td><?=$user_name?></td>
                                                <td><strong <?=$ststyle?>><?=$stname?></strong></td>
                                                <td class="noprint">
                                                    <!-- <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#myModal" onclick="viewdetails(<?=$id?>,<?=$user_type?>)">Detail</button> -->
                                                    <form method="POST" action="../finance/debit_note_dtl.php">
                                                        <input type="hidden" name="srcpage" value="pendappr">
                                                        <input type="hidden" name="debid" value="<?=$id?>">
                                                        <input type="hidden" name="srch_head" value="<?=$user_type?>">
                                                        <input type="submit" value="Details" class="btn btn-xs btn-success">
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php }
                                    }else{
                                        ?>
                                        <tr>
                                            <td colspan="10" align="center">
                                                <strong style="color:red;">! No Record Found</strong>
                                            </td>
                                        </tr>
                                        <?php
                                    } ?>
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

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Debit Note Details</h4>
        </div>
        <div class="modal-body" style="padding-top:0px;"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
</div>

<script type="text/javascript">
    function viewdetails(debid,srch_head){
        $.ajax({
            url: "finance/debit_note_dtl.php",
            type: "POST",
            data: {debid:debid,srch_head:srch_head},
            success: function(res){
                $(".modal-body").html(res);
            }
        });
    }
</script>
<!-- /row ends here -->