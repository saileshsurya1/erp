<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['sequence']))
{
  $get_sequence_count =count($_POST['sequence']);

for ($a=0; $a<$get_sequence_count; $a++) {

   $get_sequence =$_POST['sequence'][$a];
   $get_fieldid = $_POST['field_id'][$a];
   $update_data = mysqli_query($con,"UPDATE doc_field SET sequence='$get_sequence' where id='$get_fieldid'");


}
}

 $id = mysqli_real_escape_string($con,$_POST['id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['did']);
 $res = mysqli_query($con,"select * from doc_library  where id='$id'");
$get_res = mysqli_fetch_object($res);

?> 
<script>
$(document).ready(function() {
    
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
 
   });
   
   
} );
</script>
<script>
   $(document).ready(function() {
    
  $('#edit').click(function() {
  $(".seq_edit").show();
  $("#edit").hide();
   $("#close").show();
  $("#save").show();
  $(".seq").hide();

  $("#close").click(function(){
 $(".seq_edit").hide();
  $("#edit").show();
  $("#save").hide();
  $("#close").hide();
  $(".seq").show();
});


});  
});  

</script>

<button class="btn btn-warning btn-xs"  id="edit" style="font-weight: bold;float:right;">Edit Sequence</button>
  <button class="btn btn-warning btn-xs addmore_field" type="button"  id="addmore_field" style="font-weight: bold;float:right;">Add more field</button>
  <button class="btn btn-warning btn-xs addmore_field" type="button"  id="addmore_field" style="font-weight: bold;float:right;">Edit Fields</button>           
          <div class="col-lg-12">
                   <div class="panel panel-default">
                            <div class="panel-heading">
                                    </div>
                        <div id="info" style="display: none;float:right;">
                       Successfuly change the squence number.
                        </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                            <form  method="post" id="sequence_id">
                                    
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                         
                                        <thead> 
                                <input  type="button" value="close" class="btn btn-success mr-2"  id="close" style="font-weight: bold; display:none; float:right;">
                                <input  type="submit" name="submit" value="change Sequence" class="btn btn-success mr-2"  id="save" style="font-weight: bold; display:none; float:right;">
                                 <input  type="hidden" name="id" value="<?=$id;?>" id="get_id" >
                                 <input  type="hidden" name="did" value="<?=$dep_id;?>" id="get_depid" >

                                            <tr style="background-color:#3483c1;"> 
                                                <th>SLno.</th>
                                                <th>Fields</th>
                                                 <th>Fields type</th>
                                                 <th>sequence </th>
    
                                            </tr> 
                                        </thead> 
                                         <tbody >                                       
                                            <?php 
                                               $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$id'"); 
                                               $i=1;
                                              $count = mysqli_num_rows($get_field);
                                             
                                               while($fetch_field=mysqli_fetch_object($get_field)){

                                               ?>

                                             <tr> 

                                                           <td><?=$i;?></td> 
                                                                  <td><?=$fetch_field->field;?></td>

                                                                 <td><?=$fetch_field->fieldtype;?></td>

                                                                   <td><p class="seq"><?=$fetch_field->sequence;?><p>
                                                                    <input type="hidden" name="field_id[]" value="<?=$fetch_field->id;?>">
                                                                   <p class="seq_edit" style="display:none"><select name="sequence[]" required class="form-control">
                                                                    <option value="">select</option>
                                                                     <?php for ($j=1; $j<=$count; $j++) 
                                                                       { 
                                                                    ?>  
                                                                       <option value="<?=$j;?>"<?php if($j==$fetch_field->sequence){?> selected="selected"<?php } else {?> <?php }?> ><?=$j;?> </option>
                                                                     <?php } ?>
                                                                     </select></p>

                                                                   </td>       
                    
                                        </tr> 
                                      <?php 
                                      $i++;
                                       }

                                       ?>

                                  </tbody>
                          
                               </table>
                              </form>
                           
                            </div>
                        </div>
                    </div>
                </div>



<script>   
$("#sequence_id").submit(function(e) {

    e.preventDefault(); // avoid to execute the actual submit of the form.

    var form = $(this);
    //var url = form.attr('action');
    
    $.ajax({
           type: "POST",
           url: 'get_vewdoclist.php',
           data: form.serialize(), 

           success: function(data)
           {
         
         $(".get_editdata").html(data);
          
         }

    
});
});

</script>

<script>

$(document).ready(function() {
  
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


 });

</script>