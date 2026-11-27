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

    <style>
  p {
    margin: 0 0 1px;
}
  </style>

    <div class="col-lg-12" >
                      <div class="panel panel-default">
                            <div class="panel-heading">
    
   
                      
        <button type="button" class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="all">All</button>
                          <button type="button" class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="pending">My Pending</button>
                            <button type="button"   class="btn btn-info btn-md active" style="margin-bottom: 5px;" id="ltr">My Assigned</button>    
        <button type="button" class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="completed">Completed</button>
<?php
// if(isset($_POST['dep'])){
  $dep = $_POST['dep'];
  $orgn=$_POST['orgn'];
    $todate=date('Y-m-d');
  $query= mysqli_query($con,"SELECT x.*, y.fullname,z.complt_dt,z.created_by FROM recv_ltr_dtls x ,mstr_emp y,reasgn_ltr_dtls z WHERE  x.`department`='$dep' AND x.`organisation`='$orgn' AND  y.id = x.entered_by  AND x.id=z.id   AND  x.`status`='1' ORDER BY x.`id` DESC");
 // echo"SELECT x.*,q.cmpdt,q.ageing, y.fullname FROM recv_ltr_dtls x ,mstr_emp y, compl_ltr_dtls q WHERE  x.`department`='$dep' AND x.`organisation`='$orgn' AND  y.id = x.entered_by  AND q.id=x.id AND  x.`status`='1' ORDER BY x.`id` DESC";
    // $query= mysqli_query($con,"SELECT x.*, y.fullname ,z.r_status FROM recv_ltr_dtls x ,mstr_emp y  WHERE  x.`department`='$dep' AND  y.id = x.entered_by   AND x.`status`='1' ORDER BY x.`id` DESC");

   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);

//}
?>
                              <div class="table-responsive">
                                <input type="hidden" name="dept" id="dept" value="<?php  echo $dep;?>">
                                 <script>
  $(document).ready(function() {
     $("#all").click(function() { 
            var dept =  $("#dept").val();
            //alert(dept);
            var orgn=$("#orgnstn_id").val();

                 $.ajax({
                   url:"get_department.php",
                   data:{dep:dept,orgn:orgn},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });
                    });
     
        $("#pending").click(function() { 
            var dept =  $("#dept").val();
              var orgn=$("#orgnstn_id").val();
                 $.ajax({
                   url:"all_pnd_letr.php",
                   data:{dep:dept,orgn:orgn},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });
                 });
         });
          $("#ltr").click(function() { 
         var dept =  $("#dept").val();
          var orgn=$("#orgnstn_id").val();
                 $.ajax({
                   url:"my_recv_ltr.php",
                   data:{dep:dept,orgn:orgn},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });

                
              });
              $("#completed").click(function() { 
         var dept =  $("#dept").val();
            var orgn=$("#orgnstn_id").val();
                 $.ajax({
                   url:"compl_ltr.php",
                    data:{dep:dept,orgn:orgn},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });

                
             
          });
           
</script>
                                 
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>Sl. No.</th>
                                               <th>Entry Date</th>
                                                <th>Letter Date</th>
                                                <th>Type</th>
                                                <th>Sender</th>
                                                <th>Priority</th>
                                                <th>Recieve Date</th>
                                                  <th>Complete Date</th>
                                                 <th>Ageing</th>
                                                  <th>Entered By</th>
                                                  <th>Status</th>
                                                  <th>operation</th>
                                                 
                                                  
                                            </tr> 
                                        </thead> 

                                         <tbody >                                       
                                    <?php

                                      $i=1;
                                      while($fetch=mysqli_fetch_object($query)){
                                            $apprvl_emp = $_SESSION['ERP_SESS_ID'];

                                          $sel=mysqli_query($con,"SELECT * FROM  reasgn_ltr_dtls where recv_id='$fetch->id' and created_by='$apprvl_emp' order by id desc LIMIT 1");
                                          $num=mysqli_num_rows($sel);

                                         
                                     


                                        // if(($fetch->letter_status != 2 && $num>0)){
                                            if(($fetch->letter_status != 2 && $num>0)){
                                       
                                  $cmpdt_date=($fetch->comptdt=='0000-00-00')?$todate:$fetch->comptdt;
                                        $age= ceil(abs(strtotime($cmpdt_date) - strtotime($fetch->letter_date)) / 86400);
                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                             <td><?php echo $fetch->date; ?></td>
                                            <td><?php echo $fetch->letter_date; ?></td>
                                            <td><?php echo $fetch->letter_type; ?></td>
                                            <td><?php echo $fetch->sender; ?></td>
                                            <td><?php echo $fetch->letter_priority; ?></td>
                                              <td><?php echo $fetch->received_date; ?></td>
                                            <td><?php echo $fetch->comptdt; ?></td>
                                            <td><?php echo $age; ?></td>
                                            <td><?php echo $fetch->fullname; ?></td>
                                              <!-- <td><?php //echo $fetch->letter_status; ?></td> -->
                                        <td><?php if(  $fetch->letter_status == '0' ){ echo 'Pending';} else if($fetch->letter_status == '1') { echo 'In Progress';}else if($fetch->letter_status == '3') { echo 'On Hold';}else{ echo 'completed';}?></td>
                                           
                                          <td nowrap="">
                            <a href="vw_alrecv_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                     <a href="add_recv_ltr.php?id=<?php echo $fetch->id; ?>&dept=<?php  echo $fetch->department;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Edit</b></a>
                                                        
                                              </td>
                                 
                            
                    
                                        </tr> 
                              <?php $i++; } } ?>
                                  </tbody>
                                    </table>
                        </div>
                       </div>
                     </div>
                   </div>