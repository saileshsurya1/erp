
<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

             <script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>

<?php
 if(isset($_POST['employee'])){
  $res0= mysqli_real_escape_string($con, $_POST["employee"]);
 $res = mysqli_real_escape_string($con, $_POST["mon"]);
	$res1 = mysqli_real_escape_string($con, $_POST["year"]);

  $query= mysqli_query($con,"SELECT visitor_id, id ,DATE(visitor_date) as mydate, count(*) as `No_Of_Visitors` FROM rtl_add_visitor WHERE MONTH(DATE(visitor_date))='$res' AND YEAR(DATE(visitor_date))='$res1' and visitor_id='$res0' Group By mydate order by mydate desc");
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);
}
?>

                              <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
  <p>

  <span><b>MONTH :</b> <?php 

  echo $res; ?></span>

  <span><b>  YEAR :</b>
<?php 

  echo $res1; ?></span>
  </p>
      
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                 <th>Sl.No.</th>
                                               <th>Visit Date</th>
                                                <th>No of firms/visitors</th>
                                               
                                                <th>Operation</th>

                                                  
                                            </tr> 
                                        </thead> 
                                         <tbody >                                       
                                    <?php

                                      $i=1;
                                      //echo $query;
                                      while($fetch=mysqli_fetch_object($query)){
                                       ?>

                                        <tr style="background-color:#f5f0f4;" > 

                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $fetch->mydate; ?></td>
                                                    <td><?php echo $fetch->No_Of_Visitors; ?></td>
                                                    
                                                    <td><a href="view_visitor_dtls_by_date.php?date=<?php echo $fetch->mydate; ?>&visitor_id=<?php echo $fetch->visitor_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                            </td>
                            
                    
                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
                        </div>
                       

