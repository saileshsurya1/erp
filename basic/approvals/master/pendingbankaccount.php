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
<?php if($_GET['type'] == 'bank_account'){?>  
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalrentReq($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
             <div class="table-responsive">
                <table class="table table-striped w-100" id='allbank_table'>
                   <thead>
                      <tr class="bg-dark">
                         <th>#</th>
                         <th>Organisation</th>
                         <th>Bank Name</th>
                         <th>Alias Name</th>
                         <th>Branch</th>
                         <th>Account Number</th>
                         <th>IFSC Code</th>
                         <th>Location</th>
                         <th>CIF No/ CRN No</th>
                         <th>Status</th>
                         <th>Pending Status</th>
                         <th>Created By</th>
                         <th>Created On</th>
                         <th>Operations</th>
                      </tr>
                   </thead>
                   <tbody>
                      <?php
                        if($_SESSION['ERP_SESS_ID'] == 43){
                          $status = 0;
                        }elseif($_SESSION['ERP_SESS_ID'] == 1){
                          $status = 2;
                        }
                         $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation FROM fin_bank x,`fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` AND x.`status` = '".$status."' ORDER BY x.id DESC");
                        $total_results = mysqli_num_rows($result);   
                        if($total_results == 0) // Set For Record Not Found 
                        {
                          $Error_message="NO RECORDS FOUND.";
                        }
                         $i=1;
                         while($fetch=mysqli_fetch_object($result))
                         {
                         ?>
                      <tr>
                         <td><?php echo $i; ?></td>
                         <td><?php echo $fetch->organisation; ?></td>
                         <td><?php
                            $slctnkm= mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                            $fetnknm= mysqli_fetch_object($slctnkm);
                            echo $fetnknm->bankname;
                            ?></td>
                         <td><?php echo $fetch->bnkname; ?></td>
                         <td><?php echo $fetch->branch; ?></td>
                         <td><?php echo $fetch->accnum; ?></td>
                         <td><?php echo $fetch->ifsc; ?></td>
                         <td><?php echo $fetch->lname; ?></td>
                         <td><?php echo $fetch->cifno; ?></td>
                         <td <?php if($fetch->status == 3){?>style="color: red;font-weight:600"<?php }?>><?php 
                            if($fetch->status == 0){
                                echo "Waiting For Approval";
                            }elseif ($fetch->status == 2) {
                                echo "First Stage (Approve)";
                            }elseif ($fetch->status == 1) {
                                echo "Approved";
                            }elseif ($fetch->status == 3) {
                                echo "Cancelled";
                            }
                            ?>   
                         </td>
                         <td>
                            <?php 
                            if($fetch->status == 0){
                                echo "Pending With Samarendra Sangram Singh";
                            }elseif ($fetch->status == 2) {
                                echo "Pending With Kamlesh K Singh";
                            }elseif ($fetch->status == 1) {
                                echo "Approved By Kamlesh K Singh";
                            }elseif ($fetch->status == 3) {
                                echo "Cancelled";
                            }?>
                         </td>
                         <td><?php 
                            if($fetch->created_by != ''){
                                $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche= mysqli_fetch_object($emps);
                                echo $fetche->fullname;
                            }else{
                                echo "Not Available"; 
                            }
                            
                            ?>
                         </td>
                         <td><?php echo $fetch->created_on; ?></td>
                         <td>
                            <a href="../master_fin/viewbankaccount.php?id=<?php echo $fetch->id; ?>&types=pendingbankacc" style="text-decoration:none;" class="btn btn-warning btn-xs" style="margin-right:20px;"><b>View</b></a></br></br>
                         </td>
                      </tr>
                      <?php $i++; } ?>
                      <?php // Error Message For Record Not Found.
                         if(isset($Error_message))
                         {
                           echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
                         }
                         ?>
                   </tbody>
                </table>
             </div>
             <!-- /.table-responsive -->
          </div>
        </div>
        <!-- uy -->
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>
</div>
<?php }?>

<!-- /row ends here -->