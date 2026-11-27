<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">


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
 <?php if(isset($_GET['msg'])) { echo "<b style=color:green;>".$_GET['msg']."</b>"; } ?>   
<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr class="bg-dark"> 

						<th>Sl. No.</th>
                                               <th>RR No.</th>
                                                <th>Date</th>
                                                <th>Material</th>
                                                <th>Amount</th>
												                        <th>Project Type</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Supplier</th>
                                                <th>Organisation</th>
                                              <th>Total Amount</th>
                                                <th>Raised By</th>
                                                <th>Status</th>
                                                <th>Operations</th>
			</tr> 
		</thead> 
    <tbody>
		<?php
			
          $prsn_id = $_SESSION['ERP_SESS_ID'];

                $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname`, a.prj_type,  o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND x.`current_stage` = 'Rechecked' AND x.`req_rr_by_id`='$prsn_id' AND x.`cncl_flag`= '0' AND y.`ptype_org`=o.`id` GROUP BY x.`req_no_rr` ORDER BY x.`id` DESC");   			
				

				if (mysqli_num_rows($result) > 0) {
					$i = 1;
					while ($fetch=mysqli_fetch_object($result)) {
						if($fetch->no_of_stgs !=$fetch->current_no_of_stages ){
		?>

			<tr>
								<td><?php echo $i; ?></td>
                                                <td><?php echo $fetch->req_no_rr; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetch->req_dte_rr)); ?></td>
                                                <td><?php echo $fetch->mtrls; ?></td>
                                                <td><?php echo $fetch->final_amount; ?></td>
												                        <td><?php echo $fetch->prj_type; ?></td>
                                                <td><?php echo $fetch->pname; ?></td>
                                                <td><?php echo $fetch->sub_prjct; ?></td>
                                                <td><?php echo $fetch->supplier; ?></td>
                                                <td><?php echo $fetch->organisation; ?></td>
                                                <td>Rs.<?php echo number_format($fetch->final_amount,2); ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td> <?php echo $fetch->current_stage; ?></td>
                
								
								<td nowrap>
								    <a href="../purchase/panel/view_rate_rqst.php?id=<?php echo $fetch->id;?>" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a>

          <?php  if($fetch->cncl_flag != '1' && $fetch->current_stage == 'Rechecked') {?>

        <a href="../purchase/panel/add_rate_rqst.php?id=<?php echo $fetch->id;?>" class="btn btn-warning btn-xs" ><i class="fa-solid fa-pencil"></i>  Edit</a>

     <?php  }?>
								    
								   

                                               <!-- <div class="dropdown_nw">
                                                    <button class="btn btn-danger dropbtn" onclick="myFunction(<?php echo $i; ?>);" type="button">Operation
                                                    <span class="caret"></span></button>
                                                    <div id="myDropdown<?php echo $i ?>" class="dropdown-content">
                                                         
                                                      <a href="../purchase/panel/view_rate_rqst.php?id=<?php echo $fetch->id; ?>" ><b>View</b></a>
                                                      <?php if($fetch->cncl_flag != '1' && $fetch->current_stage == 'Revised') {?>
                                                      
                                                        <a href="../purchase/panel/add_rate_rqst.php?id=<?php echo $fetch->id; ?>" ><b>Edit</b></a>
                                                      <?php } if($fetch->cncl_flag != '1' && $fetch->no_of_stgs !=$fetch->current_no_of_stages  && $fetch->current_stage != 'Revised') {?>

                                                      <a href="javascript:void(0);" onClick="rr_cncl('<?php echo $fetch->id; ?>')"><b>Cancel</b></a>
                                                     
                                                     <a href="javascript:void(0)" onClick="rr_apprv('<?php echo $fetch->id; ?>')"><b>Approve</b></a>
                                                      <a href="javascript:void(0)" onClick="rr_revise('<?php echo $fetch->id; ?>')"><b>Revise</b></a>
                                                      
                                                     <?php } ?>
                                                       
                                                    </div>
                                                  </div>-->
                                                  
												
											</td>

											 

										</tr>
		<?php $i++; }} } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>

<script>
     function rr_cncl(id){

 
        

                        //e.preventDefault();

                        var cncl = prompt( 'Why Do You Want To Cancel?');
                         

                       if (cncl != null) {
                      $.ajax({
                    url:"../purchase/panel/cncl_rate_rqst.php",
                    data:{cancel_rsn:cncl,nw_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert('Rate Request Cancelled Successfully');
                    }
                  });
           
} 

 else {
 prompt.close();

 }

          
           
        
     }


</script>       

    <script>
     function rr_revise(id){


       

                        //e.preventDefault();

                        var rvise = prompt( 'Why Do You Want To Revise?');
                        

                       if (rvise != null) {
                      $.ajax({
                    url:"../purchase/panel/rvise_rate_rqst.php",
                    data:{revise_rsn:rvise,nww_id:id},
                    type:'POST',
                    success:function(e) {
                      location.reload();
                     alert('Rate Request Revised Successfully');
                    }
                  });
           
} 

 else {
 prompt.close();

 }

          
           
        }


</script>  

<script type="text/javascript">  

  function rr_apprv(id){      

                        //e.preventDefault();

                        var apprv = confirm( 'Are you sure to Approve?');
                        

                       if (apprv != false) {
                      $.ajax({
                    url:"purchase/apprv_rate_request.php",
                    data:{apprv_id:id},
                    type:'POST',
                    success:function(e) {
                      if(e==1){
                        location.reload();
                        //$('#searchings').load('purchase/purrateaprvl.php');
                     alert('Rate Request Approved Successfully.');
                     
                   }else{
                    alert('Rate Request Already Approved.');
                   }
                    }
                  });
           
} 

           
           
        }
    


$(document).ready(function () {
            $('table#searchings').DataTable();
        });

  </script>