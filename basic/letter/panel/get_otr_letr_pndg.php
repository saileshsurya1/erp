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
<script>

    function myFunction(str) {
      document.getElementById("myDropdown"+str).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
</script>
<style>

.dropbtn {
background-color:#75a3a3;
  color: white;
  padding: 5px;
  font-size: 11px;
  border: none;
  cursor: pointer;
}

.dropbtn:hover, .dropbtn:focus {
  background-color: #cccc00;
}

.dropdown_nw {
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: auto;
  overflow: auto;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 5px 5px;
  text-decoration: none;
  display: block;
}

.dropdown_nw a:hover {background-color: #ddd;}

.show {display: block;}

</style>
    <style>
  p {
    margin: 0 0 1px;
}
  </style>

    <div class="col-lg-12" >
                      <div class="panel panel-default">
                            <div class="panel-heading">
    
                      
        <button type="button" class="btn btn-info btn-md active" style="margin-bottom: 5px;" id="all">All</button>
                          <button type="button" class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="pending">My Pending</button>
                            <button type="button"   class="btn btn-info btn-xs" style="margin-bottom: 5px;" id="request">My Request</button>
                           
<?php
 if(isset($_POST['org'])){
  $ltr_typ = $_POST['ltr_typ'];
  $org = $_POST['org']; 
  $dep = $_POST['dep'];
  $query= mysqli_query($con,"SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND x.`organisation`='$org' AND x.`department`='$dep' AND y.id = x.letter_by AND x.`status`='1'  ORDER BY x.`id` DESC");
  //echo "SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND x.`organisation`='$org' AND x.`department`='$dep' AND y.id = x.letter_by AND x.`status`='1'  ORDER BY x.`id` DESC";
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);

}
?>

                              <div class="table-responsive">
                                <input type="hidden" name="dept" id="dept" value="<?php  echo $dep;?>">
                                  <script>
  $(document).ready(function() {
     $("#all").click(function() { 
            var orgn =  $("#orgnstn_id").val();
             var  letter_type = $("#letter_type").val();
             var dept_val = $("#dept").val();
                 $.ajax({
                   url:"get_otr_letr.php",
                   data:{org:orgn,dep:dept_val,ltr_typ:letter_type},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });
                    });
       $("#request").click(function() { 
            var orgn =  $("#orgnstn_id").val();
             var  letter_type = $("#letter_type").val();
             var dept_val = $("#dept").val();
                 $.ajax({
                   url:"get_otr_letr_req.php",
                   data:{org:orgn,dep:dept_val,ltr_typ:letter_type},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });
                 
              });

              $("#pending").click(function() { 
         var orgn =  $("#orgnstn_id").val();
          var  letter_type = $("#letter_type").val();
             var dept_val = $("#dept").val();
             //alert(dept_val);
                 $.ajax({
                   url:"get_otr_letr_pndg.php",
                   data:{org:orgn,dep:dept_val,ltr_typ:letter_type},
                   type:'POST',
                   success:function(response) {
                   var resp = $.trim(response);

                     $("#bind").html(resp)
                

                    }
                  });

                
              });
            });
</script>
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                               <th>Sl. No.</th>
                                               <th>Date</th>
                                                <th>Letter Type</th>
                                                <th>Issued By</th>
                                                <th>Issued To</th>
                                                <th>letter category</th>
                                                <th>Status</th>
                                                  <th>Operation</th>
                                                 <th>Approval</th>
                                                  
                                            </tr> 
                                        </thead> 
                                         <tbody >                                       
                                    <?php

                                      $i=1;
                                      //echo $query;
                                       while($fetch=mysqli_fetch_object($query)){
                                             $dept_hd = $fetch->dept_head;
                                        $apprvl_emp = $_SESSION['ERP_SESS_ID'];
                                        $sign = $fetch->signing_auth;

                                        if(($fetch->letter_status == 0 && $dept_hd == $apprvl_emp ) || ($fetch->letter_status == 1 && $sign == $apprvl_emp )){
                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $fetch->created_on; ?></td>
                                            <td><?php echo $fetch->letter_type; ?></td>
                                            <td><?php echo $fetch->fullname; ?></td>

                                            <td><?php 
                               
                        
                                             echo htmlspecialchars_decode($fetch->letter_to);
                                       
                                             ?></td>
                                            <td><?php echo $fetch->letter_category_type; ?></td>
                                            <td><?php if(  $fetch->letter_status == '0' ){ echo 'Pending';} else if($fetch->letter_status == '1') { echo '1st Stage';}else{ echo 'Approved';}?></td>

                                            <!-- <td>
                                     <?php $adminID //= array("1", "2", "24","219","215","216","42"); ?>
                                            </td> -->
                                          <td nowrap="">
                            <a href="vw_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($fetch->letter_status == '0'){?> <a href="add_letter.php?id=<?php echo $fetch->id; ?>&dept=<?php  echo $fetch->department;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Edit</b></a>
                                                        <?php }?>
                                                 <div class="dropdown_nw" <?php if ($fetch->letter_status == '2' ){?>>
                                                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php echo $i; ?>);" type="button">Download
                                                    <span class="caret"></span></button>
                                                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content" >                                                       
                           <a href="snd_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download with head</b></a>
                            <a href="dwnld_otr_letr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Download without head</b></a>
                                                       
                                                    </div>
                                                  </div>
                                                <?php }  ?>
                                              </td>
                                 
                                                      <td>      <?php if($_SESSION['ERP_SESS_ID'] == $fetch->dept_head && $fetch->letter_status == '0') {?> <a href="mng_letter.php?otr_ltr_id=<?php echo $fetch->id; ?>&otr_ltr_st=1">
                         <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                      
                       </a>  <?php } else if($_SESSION['ERP_SESS_ID'] == $fetch->signing_auth && $fetch->letter_status == '1'){?><a href="mng_letter.php?otr_ltr_id=<?php echo $fetch->id; ?>&otr_ltr_st=2">
                         <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                      
                      
                       </a> <?php } ?> 
                       
                     </td>
                            
                    
                                        </tr> 
                              <?php $i++; } } ?>
                                  </tbody>
                                    </table>
                        </div>
                       </div>
                     </div>
                   </div>