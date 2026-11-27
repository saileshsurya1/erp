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
                        <th>Coll. Date</th>
                        <th>Collected Amount</th>
                        <th>Processed By</th>
                        <th>Customer</th>
                        <th>Factory</th>
                        <!-- <th>Customer PO</th> -->
                        <th>FInance Status</th>
                        <th>Action</th>
                      
                        <!-- <th>View</th> -->
                      </tr> 
                    </thead> 
                     <tbody>
                      
<?php 
// pagination
$emplyID = array( "2","215","216","272","273","42","219","19","74","6","323","16","175","70","13","316","352","528","43","315");


                    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
                

                $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_collection_list` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`status`='1' AND x.`finance_status`='0'  GROUP BY unique_code ORDER BY x.`id` DESC  ");

                  } 

                  else {

                        $id = $_SESSION['ERP_SESS_ID'];

                    $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_collection_list` x,`mstr_emp` z,fin_customers c WHERE  x.`created_by`=z.`id` AND x.`status`='1' AND x.`finance_status`='0'  AND c.`id`=x.`customer_id` AND x.`created_by`=".$id."  GROUP BY unique_code ORDER BY x.`id` DESC ");

                  }

           $total_results = mysqli_num_rows($result);
    
          if($total_results == 0) // Set For Record Not Found 
            {
              $Error_message="NO RECORDS FOUND.";
            }

            $i=1;
            while($fetch=mysqli_fetch_object($result))
              {

                $ucode=$fetch->unique_code;
              $qry_soentry = mysqli_query($con, "SELECT SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x where  x.unique_code = '$ucode'");

              $fch_soentry = mysqli_fetch_object($qry_soentry);

        ?>
                      <tr> 
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->date; ?></td> 
                        <td><?php echo $fetch->coll_date; ?></td> 
                        <td><?php echo $fch_soentry->total_amount; ?></td> 
                        
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo getFactoryName($con,$fetch->factory); ?></td>
                        <!-- <td><?php //echo $fetch->po_no; ?></td> -->
                        <td><?php echo getStatusName($con,$fetch->finance_status); ?></td>
                        <td nowrap=""> 
                            <a href="<?php echo SITE_URL; ?>/basic/crmwtp/view_collection_list.php?id=<?php echo $fetch->unique_code; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                           
                          
                        </td>
                        <!-- <td nowrap=""> 
                          <a href="view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                          
                        </td> -->
                        
                        
                    </tr> 
                  


<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>





                     


                 </div>
                <!-- /.table-responsive -->
                
              </div>