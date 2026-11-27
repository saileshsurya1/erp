

<?php require_once('../../config.php'); ?>


             <script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>

<?php
 if(isset($_POST['mon'])){
 $res = mysqli_real_escape_string($con, $_POST["mon"]);
	$res1 = mysqli_real_escape_string($con, $_POST["year"]);

  $query= mysqli_query($con,"SELECT visitor_id, id ,DATE(visitor_date) as mydate, count(*) as `No_Of_Visitors` FROM rtl_add_visitor WHERE MONTH(DATE(visitor_date))='$res' AND YEAR(DATE(visitor_date))='$res1'  Group By mydate order by mydate desc");
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);

  //and visitor_id='".$_SESSION['ERP_SESS_ID']."'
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
                                                    
                                                    <td><a href="view_visitor_dtls_by_date.php?date=<?php echo $fetch->mydate; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a><!--&visitor_id=<?php //echo $fetch->visitor_id; ?>-->

                                            </td>
                            
                    
                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
                        </div>
                       

