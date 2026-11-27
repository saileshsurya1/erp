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
  $empId = array('43');
  $empId1 = array('18');
  $i=1;
  if(in_array($session_id, $empId)){
    $creditqry = mysqli_query($con,"SELECT * FROM credit_notes WHERE status=-1 ORDER BY id DESC");     
  }
  else if(in_array($session_id, $empId1)){
    $creditqry = mysqli_query($con,"SELECT * FROM credit_notes WHERE status=2 ORDER BY id DESC");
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
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo pnd_cn_cnt($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
            <div class="panel-body">
                <div class="tab-content">

                    <div class="tab-pane fade active in" id="tab-primary-2">
                        <div class="table-responsive">
                            <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                                <thead>
                                    <tr class="success">
                                        <th>S/N</th>
                                        <th>Credit Note No</th>
                                        <th>Type</th>
                                        <th>Invoice No</th>
                                        <th>Return Date</th>
                                        <th>Amount</th>
                                        <th>Organisation</th>
                                        <th>Head</th>
                                        <th>Customer/Company</th>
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
                                            $cn_type=$creditrec['cn_type'];
                                            if($cn_type==1)$cntpe="Quantity Return";
                                            else if($cn_type==2)$cntpe="Rate difference";
                                            else if($cn_type==3)$cntpe="Cash Discount";
                                            $dispatch_id=$creditrec['dispatch_id'];
                                            $cust_id=$creditrec['cust_id'];
                                            $creditnote_no=$creditrec['creditnote_no'];
                                            if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
                                            else $cnno=$creditnote_no;
                                            $to_org_id=$creditrec['to_org_id'];
                                            $head_id=$creditrec['head_id'];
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

                                            $expqry = mysqli_query($con,"SELECT invoice_no FROM crmwtp_dispatch_details WHERE id=$dispatch_id");
                                            $fetch=mysqli_fetch_object($expqry);
                                            $invoice_no=$fetch->invoice_no;

                                            $expqry = mysqli_query($con,"SELECT companynm FROM fin_customers WHERE id=$cust_id");
                                            $fetch=mysqli_fetch_object($expqry);
                                            $companynm=$fetch->companynm;

                                            $expqry = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id=$to_org_id");
                                            $fetch=mysqli_fetch_object($expqry);
                                            $organisation=$fetch->organisation;

                                            $expqry = mysqli_query($con,"SELECT subtypenm FROM fin_grouping_subtype WHERE id=$head_id");
                                            $fetch=mysqli_fetch_object($expqry);
                                            $subtypenm=$fetch->subtypenm;

                                            //$invoice_no=$db->shownamefromidAlt("invoice_no","crmwtp_dispatch_details","id=$dispatch_id");
                                            //$companynm=$db->shownamefromidAlt("companynm","fin_customers","id=$cust_id");
                                            //$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
                                            //$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
                                            //$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");
                                            ?>
                                            <tr>
                                                <td align="center"><?=$slno?></td>
                                                <td><?=$cnno?></td>
                                                <td><?=$cntpe?></td>
                                                <td><?=$invoice_no?></td>
                                                <td><?=$format_return_date?></td>
                                                <td align="right"><?=$total_amt?></td>
                                                <td><?=$organisation?></td>
                                                <td><?=$subtypenm?></td>
                                                <td><?=$companynm?></td>
                                                <td><strong <?=$ststyle?>><?=$stname?></strong></td>
                                                <td class="noprint">
                                                    <!-- <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#myModal" onclick="viewdetails(11,<?=$id?>)">Detail</button> -->
                                                    <form method="POST" action="../finance/credit_note_dtl.php">
                                                        <input type="hidden" name="srcpage" value="pendappr">
                                                        <input type="hidden" name="srch_head" value="11">
                                                        <input type="hidden" name="credid" value="<?=$id?>">
                                                        <input type="submit" value="Details" class="btn btn-xs btn-success">
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php }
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
            url: "finance/credit_note_dtl.php",
            type: "POST",
            data: {debid:debid,srch_head:srch_head},
            success: function(res){
                $(".modal-body").html(res);
            }
        });
    }
</script>
<!-- /row ends here -->