<?php
 require_once('../auth.php'); 
 $msg='';
 $dep_id=$_POST['dep'];

 function getdepartment($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->dept_name;

 }

  function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;

 }
?>
 <script>
$(document).ready(function() {
    
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
    
   }); 
  
} );
</script>
    <div class="col-lg-12">
	               <div class="panel panel-default">
                            <div class="panel-heading">
                                
                            	<h5><?=getdepartment($con,$dep_id);?> Department</h5>
            	                 	</div>
            	                 	 <div class="panel-body">
                                <div class="table-responsive">
            			
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#3483c1;"> 
                                                <th>Sl. No.</th>
                                                <th>Name of document</th>
                                                <th>No.of Record</th>
                                                <th>Created BY</th> 
                                                <th>Created Date</th>
                                                <th>Action</th>     
                                            </tr> 
                                        </thead> 
                                         <tbody >                                       
				                            <?php 
			                                 $get_doc = mysqli_query($con,"select * from doc_library where dept_id='$dep_id' ORDER BY id DESC"); 
				                               $i=1;
				                               while($fetch_doc=mysqli_fetch_object($get_doc)){
				                               ?>

                                        <tr  id="viewdetails"> 

                                           <td><?=$i;?></td> 
								           <td><?=$fetch_doc->doc_name;?></td>
									       <td>

                                            <?php 
                                            $get_data = mysqli_query($con,"SELECT distinct `unique_id` FROM doc_formdata where `doc_id`='$fetch_doc->id' and `dep_id`='$dep_id'"); 
                                        $count = mysqli_num_rows($get_data);
                                          ?>

                                            <?=$count;?></td>
                                           <td><?=empname($con,$fetch_doc->created_by);?></td>
									       <td><?=$fetch_doc->created_date;?></td>
									        <td>
                                     <!-- accessprivilage to user click view button -->
                                            <?php
                                             $entered_by = $_SESSION['ERP_SESS_ID'];
                                             $get_viewemp = mysqli_query($con,"select  view_name from doc_viewtouser where doc_id='$fetch_doc->id' and dep_id='$dep_id' and view_name='$entered_by'");
                                            $countviewemp=mysqli_num_rows($get_viewemp);
                                           if($countviewemp>0 OR ($entered_by==74)){
                                           ?>

                                            <button   class="btn btn-primary btn-xs view" data-id="<?=$fetch_doc->id;?>">View </button>

                                             <?php
                                               } else{ 
                                               ?>
                                        <button   class="btn btn-primary btn-xs view" disabled>View </button>
                                               <?php
                                                }
                                               ?>
                                            </td>

			                              <input type="hidden" value="<?=$fetch_doc->dept_id;?>" id="department">
                    
                                        </tr> 
		                              <?php 
		                              $i++;
		                               }

		                               ?>
                                  </tbody>
                               </table>

							
							</div>
						</div></div></div>

							<!-- panel heading ends-->


<script>
$(document).ready(function(){

$(".view").click(function(){

 var doc_id = $(this).data('id');
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{doc_id:doc_id,dep_id:dep_id},
     url: 'vew_doclibraylist.php',
     success:function(result){
            $("#bind").html(result);
     }
});

});

});

</script>