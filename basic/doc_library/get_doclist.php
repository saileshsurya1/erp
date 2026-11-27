<?php
 require_once('../auth.php'); 
 $msg='';
 $dep_id=$_POST['dep'];

 function getdepartment($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->dept_name;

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

<span><button id="add_doc" class="btn btn-success btn-xs" style="font-weight: bold;margin-bottom: 8px;float: right;">Create</button></span>
<button id="ref_doc"  class="btn btn-success btn-xs ref_doc" style="font-weight: bold;margin-bottom: 8px;float: right; display:none">Refresh</button></span>
<h5 id="msg" style="color:green;"></h5>
<div class="col-lg-12" id="list">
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

											                      	<th>No.of field</th>
								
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

												                 <td><?=$fetch_doc->no_field;?></td>

												                   <td><?=$fetch_doc->created_date;?></td>

												                   <td>	<button   class="btn btn-primary btn-xs view" data-id="<?=$fetch_doc->id;?>">View </button></td>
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

					


<form method="post" id="entry_docu">
   <div class="row" id="formdata" style="display:none">
               <!-- Body Starts Here -->  
			
		<div class="col-lg-12">

					<div class="col-lg-6">
					<div class="form-group">
                      <label for="tname">Name of Document</label>
                       
                           <input type="text" name="document" id="document"  class="form-control"  value="" autocomplete="off" >
                            <input type="hidden" name="department" id="department"  class="form-control"  value="<?=$dep_id;?>" autocomplete="off" >
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      &nbsp;
                    </div>
                  </div>
				</div>
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="tname">No. of field</label>
                        <input type="text" name="no_field" id="fieldno"  onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"   maxlength="5"  class="form-control" autocomplete="off">
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      &nbsp;
                    </div>
                  </div>
				</div>
			
				<div class="input_fields_wrap" style="display:none">
            
					<table class="table table-striped" border="1px;">

								 		<thead> 

											<tr> 

												<th>sl.no</th>

												<th>Fields</th>

												<th>Type</th>
											
												<th>Sequence  <button type="button" id="rest"  class="btn btn-success btn-xs rest" style="font-weight: bold;margin-bottom: 8px;float: right;">Reset</button></th>
												

											</tr> 

										</thead> 

										 <tbody id="append">


								</tbody>


							</table>
							
						</div>
		
			</div>
				<input type="submit" name="submit" id="doc" value="ADD" class="btn btn-success mr-2" style="float:right;">
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
       </div>
  </form>

<script>

$(document).ready(function() {
  
  $("#add_doc").click(function() {
   $("#list").hide();
   $("#formdata").show();
   $("#add_doc").hide();
   $('#ref_doc').show();
    
 });

 });


$(document).ready(function() {
  
  $("#fieldno").keyup(function() {
  var fieldno =$(this).val();
  if(fieldno!=""){
   $(".input_fields_wrap").show();

    var i=1;
    var x =1
		var sequenceno = "";
		var seq ="";

for (x; x <=fieldno; x++) { //Move the for loop from here

    sequenceno += '<option value="'+x+'">'+x+'</option>';
   
  }
 
  $('#append').html('');

	
	for(i;i<=fieldno;i++)
	{
 
	   $('#append').append('<tr><td>'+i+'</td><td><input type="text" required name="field[]" id="field" class="form-control" autocomplete="off"></td><td><select required name="fieldtype[]" class="form-control" id="fieldtype"><option value="">--Select--</option><option value="Date">Date</option><option value="Text">Text</option><option value="Attachment">Attachment</option><option value="Time">Time</option><option value="Float">Float</option><option value="Number">Number</option></select></td><td><select name="sequence[]" required class="form-control" id="sequence"><option value="">--Select--</option>'+sequenceno+'</select> </td></tr>');

  }

$("select[name='sequence[]']").on('change', function() {
  $('option').prop('disabled', false); //reset all the disabled options on every change event
  $("select[name='sequence[]']").each(function() { //loop through all the select elements
    var val = this.value;
if (val!== ''){        
    $("select[name='sequence[]']").not(this).find('option').filter(function() { //filter option elements having value as selected option
      return this.value === val;

    }).prop('disabled', true);
    } //disable those option elements
  });
}).change(); 

$("#rest").click(function(){
$("select[name='sequence[]']").val('');
});

 }  

 });



 $("#doc").click(function(){
             
            var documents = $("#document").val();
            var fieldno   = $("#fieldno").val();
                                   
            if(documents ==''){

            $('#document').css("border","2px solid #ec1313");
            alert("Enter Name of  Document");
            $('#document').focus();
            return false;
            }
            
             else if( fieldno ==''){
            $('#fieldno').css("border","2px solid #ec1313");
            alert("Enter Number of field");
            $('#fieldno').focus();
            return false;
            }
           
            else {
              return true;
            }

         });
});

</script>

<script>

$(document).ready(function() {
  
  $(".view").click(function() {
   	var doc_id = $(this).data('id');
    var department_id = $('#department').val();
    
    //var doc_id= $(document).closest('#viewdetails').find("#doc_id").val();
    //alert(doc_id);

   $.ajax({
          type:'post',
          data:{id:doc_id,did:department_id},
          url:'vew_docdetail.php',
         
          success:function(result){
           
            $('#bind').html(result);
            
          }
        });
 });
 });

</script>

<script>

$(document).ready(function() {
  
  $(".ref_doc").click(function() {

    var department_id = $('#department').val();

   $.ajax({
          type:'post',
          data:{dep:department_id},
          url:'get_doclist.php',
         
          success:function(result){
           
            jQuery('#bind').html(result);
          }
        });
 });

 });



</script>

<script>
$(document).ready(function() {

$("#entry_docu").submit(function(e){
    e.preventDefault();
 var formData = new FormData(this);
     
  
    $.ajax({
        type:"POST",
        url:'entry_docmasterdata.php',

        data:formData,
      contentType: false,
      cache: false,
      processData:false,

    success: function(result){
      
    var ss = $.trim(result);
    //$('#client_name').val(ss);
      var de = ss;
      var sev = de.split("*");
     
    if(sev[1]!=""){
       alert(sev[1]);  
     }
    if(sev[0]!=""){

        alert(sev[0]);

        var department_id = $('#department').val();

   $.ajax({
          type:'post',
          data:{dep:department_id},
          url:'get_doclist.php',
         
          success:function(result){
           
            jQuery('#bind').html(result);
          }
        });

     
      } 
 
     //  }
     
       

        }

     });
 });



 });

 </script>