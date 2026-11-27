<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

 $doc_id = mysqli_real_escape_string($con,$_POST['doc_id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['dep_id']);

 
$res = mysqli_query($con,"select * from doc_library  where id='$doc_id'");
$get_res = mysqli_fetch_object($res);


  function getdepartment($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->dept_name;
 }

?>
<h5 id="msg" style="color:green;"></h5>
 <span style="float:right;">
          <button class="btn btn-warning btn-xs back"  style="font-weight: bold;">Back to List</button>
        </span>
<form method="post" action="" class="insert_field">
   <div class="row" id="formdata">
               <!-- Body Starts Here -->  
			
		<div class="col-lg-12">

					<div class="col-lg-6">
					<div class="form-group">
                      <label for="tname">Name of Document</label>                    
                           <input type="text" name="document" id="document" disabled  class="form-control" value="<?=$get_res->doc_name;?>" autocomplete="off">
                           <input type="hidden" name="doc_id" value="<?=$doc_id;?>">
                           <input type="hidden" name="dep_id" value="<?=$dep_id;?>">
                           
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      &nbsp;
                    </div>
                  </div>
				</div>
				  <div class="col-lg-6">
					<div class="form-group">
                      <label for="tname">Add more field</label>
                        <input type="text" name="no_field" id="fieldno"  onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"   maxlength="5"  class="form-control" autocomplete="off">
				  </div>
				  <div class="col-lg-6">
					<div class="form-group">
                      &nbsp;
                    </div>
                  </div>
				</div>
			
				<div class="input_fields_wrap" >
            
					<table class="table table-striped" border="1px;">

								 		<thead> 

											<tr> 

												<th>sl.no</th>

												<th>Fields</th>

												<th>Type</th>
											
												<th>Sequence</th>
												
											</tr> 

										</thead> 
                   
                    <?php 
                       $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$doc_id'" ); 
                        $i=1;
                         $count = mysqli_num_rows($get_field);   
                                                  
                        while($fetch_field=mysqli_fetch_object($get_field)){
                         ?>
                        <tr> 

                          <td><?=$i;?></td> 
                          <td><?=$fetch_field->field;?></td>
                          <td><?=$fetch_field->fieldtype;?></td>
                          <td><?=$fetch_field->sequence;?></td>       
                           </tr> 
                           <?php
                           $i++;
                            }
                            ?>
										 
                 <input type="hidden"  name="no_of_field" id="no_of_field" value="<?=$count?>" >           

								</tbody>


							</table>
							<table class="table table-striped" border="1px;">
                <tbody id="append">
              </table>
						</div>
		
			</div>
				<input type="submit" name="submit" id="doc" value="Update" class="btn btn-success mr-2" style="float:right;">
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
       </div>
  </form>

<script>
$(document).ready(function() {
  
  $("#fieldno").keyup(function() {
  var fieldno =$(this).val();
  var no_of_field =$("#no_of_field").val();
 
  var total_field = (+fieldno) + (+no_of_field);
 
  if(fieldno!=""){
   $(".input_fields_wrap").show();

    var i=(+no_of_field) + (+1);
    var x =(+no_of_field) + (+1);
		var sequenceno = "";
		var seq ="";

for (x; x<=total_field; x++) { //Move the for loop from here

    sequenceno += '<option value="'+x+'">'+x+'</option>';
   
  }
 
  $('#append').html('');

	
	for(i;i<=total_field;i++)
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


$(".insert_field").submit(function(e){

    e.preventDefault();
    var form = $(this);
    $.ajax({
            type:"POST",
            url:'updatefield.php',
            data:form.serialize(),
            success:function(result){
      $(".insert_field")['0'].reset();
     $("#msg").html("Field Has Been  Successfuly Added. ");



       }
    })
});
});


</script>


<script>

$(document).ready(function() {
  
  $(".back").click(function() {
    var doc_id = <?=$doc_id?>;
    var department_id = <?=$dep_id?>;
    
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
