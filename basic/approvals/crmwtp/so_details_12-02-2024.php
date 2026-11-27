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
          <th>SO NO</th>
          <th>Processed By</th>
          <th>Customer</th>
          <th>Organisation</th>
          
          <th>SO Amount</th>
          <!-- <th>Coll Amount</th> -->
          <!-- <th>Segment</th> -->
          <th>SO Status</th>
          <th>View</th>
        </tr> 
      </thead> 
       <tbody>
                      
<?php 
// pagination
$emplyID = array("6","316");
$emplyID2 = array("12","316");


      if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)){  // For Super Admin
  

  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' AND po_status='0' ORDER BY x.`id` DESC ");

    } 
    else if (in_array($_SESSION['ERP_SESS_ID'], $emplyID2)){  // For Super Admin
  

  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND x.`status`='1' AND po_status='3' ORDER BY x.`id` DESC ");

    } 

    /*else {

          $id = $_SESSION['ERP_SESS_ID'];

      $result = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c WHERE  x.`created_by`=z.`id` AND x.`status`='1' AND po_status='0'  AND c.`id`=x.`customer` AND x.`created_by`=".$id." ORDER BY x.`id` DESC ");

    }*/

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
                        <td><?php echo $fetch->ref_id; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo getCompanyName($con,$fetch->organisation); ?></td> 
                        <td><?php echo $fetch->po_amount; ?></td>
                        <!-- <td><?php echo $fetch->collection_amount; ?></td> -->
                        <!-- <td><?php echo $fetch->segment; ?></td> -->
                        <td><?php echo getStatusName($con,$fetch->po_status) ; ?></td>
                     
                        <td nowrap=""> 
                          <a href="<?php echo SITE_URL; ?>/basic/crmwtp/view_podetails_list.php?id=<?php echo $fetch->id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                          
                        </td>
                        
                        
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