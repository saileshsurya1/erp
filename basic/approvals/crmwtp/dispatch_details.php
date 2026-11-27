<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('functions.php'); ?>

<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#proid').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<div class="panel-body">
   <div class="table-responsive">
    <table class="table table-striped" id="proid">
                    <thead> 
                      <tr> 
                        <th>#</th>
                        <th>Date</th>
                        <th>Chalan No.</th>
                        <th>Chalan Amount</th>
                        <th>DO No.</th>
                        <th>Raised By</th>
                        <th>Customer</th>
                        <th>SO No</th>
                        <th>Amount</th>
                        <th>Transporter</th>
                        <th>LR No</th>
                        <th>Vehicle</th>
                        <th>Driver</th>
                        <th>Driver No</th>
                        <th> Status</th>
                        <th>Action</th>
                      
                        <!-- <th>View</th> -->
                      </tr> 
                    </thead> 
                     <tbody>
                      
<?php 
// pagination
$emplyID = array( "2","215","216","272","273","42","219","19","74","6","323","16","175","70","13","316","352","528","351","382","292","397","765");


    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin


$result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p ,crmwtp_solist s WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' AND x.`dispatch_status`='0' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` ORDER BY x.`id` DESC  ");

  } 

  else {

        $id = $_SESSION['ERP_SESS_ID'];

    $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,p.`po_amount`,s.`so_no` as do_no  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_solist s WHERE  x.`created_by`=z.`id` AND x.`status`='1' AND x.`dispatch_status`='0' and x.`so_no`=p.`ref_id` AND s.`id`=x.`do_id`  AND c.`id`=x.`customer` AND x.`created_by`=".$id." ORDER BY x.`id` DESC ");

  }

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
                        <td><?php echo $fetch->date; ?></td> 
                        <td><?php echo $fetch->challan_no; ?></td> 
                        <td><?php echo $fetch->challan_amount; ?></td> 
                        <td><?php echo $fetch->do_no; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo $fetch->ref_id; ?></td>
                        <td><?php echo $fetch->po_amount; ?></td>
                        <td><?php echo $fetch->transporter; ?></td>
                        <td><?php echo $fetch->lr_no; ?></td>
                        <td><?php echo $fetch->vehicle_no; ?></td>
                        <td><?php echo $fetch->driver_name; ?></td>
                        <td><?php echo $fetch->driver_contno; ?></td>
                        <td><?php echo getDispatchStatus($con,$fetch->dispatch_status); ?></td>
                        <td nowrap="">
                         

                          <a href="<?php echo SITE_URL; ?>/basic/crmwtp/view_dispatch_details.php?id=<?php echo $fetch->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                          
                        </td>
                        <!-- <td nowrap=""> 
                          <a href="view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                          
                        </td> -->
                        
                        
                    </tr> 
                  


<?php $i++; } ?>
<?php  // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='13'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>


                 </div>
                <!-- /.table-responsive -->
                
              </div>