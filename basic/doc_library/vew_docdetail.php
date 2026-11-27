<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

 $id = mysqli_real_escape_string($con,$_POST['id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['did']);

 function getdepartment($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->dept_name;
 }
 function getdepartmentid($con,$dep_id){

     $deptname = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dep_id' and status='1'");
            $fthd = mysqli_fetch_object($deptname);
            return $fthd->id;
 }
 function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }
 //load(); 

$res = mysqli_query($con,"select * from doc_library  where id='$id'");
$get_res = mysqli_fetch_object($res);

//to chack assign entry to user exit or not.

$sql="select * from doc_entrytouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
$res_emp=mysqli_query($con,$sql);
$countemp=mysqli_num_rows($res_emp);
if($countemp>0)
{
while($rows=mysqli_fetch_assoc($res_emp)){
 $entryemp[]  = $rows['entry_name'];
 }
$value1 = implode(",", $entryemp);
$eq = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$id' and view_name NOT IN($value1) order by `id` ASC";

}else{

$eq = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$id'order by `id` ASC";

}

//to chack assign view to user exit or not

$sqlv="select * from doc_viewtouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
$res_empv=mysqli_query($con,$sqlv);
$countempv=mysqli_num_rows($res_empv);
if($countempv>0)
{
while($rows=mysqli_fetch_assoc($res_empv)){
 $view_nameemp[]  = $rows['view_name'];
 }
$value2 = implode(",", $view_nameemp);
$eqv = "SELECT * FROM `mstr_emp` WHERE `status`='1' and id NOT IN($value2) order by `fullname` ASC";

}else{

$eqv = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
}

//to chack assign download to user exit or not

$sqld="select * from doc_downloadtouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
$res_empd=mysqli_query($con,$sqld);
$countempd=mysqli_num_rows($res_empd);
if($countempd>0)
{
while($rows=mysqli_fetch_assoc($res_empd)){
 $download_nameemp[]  = $rows['download_name'];
 }
$value3 = implode(",", $download_nameemp);
$eqd = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$id' and view_name NOT IN($value3) order by `id` ASC";

}else{
$eqd = "SELECT * FROM `doc_viewtouser` WHERE dep_id='$dep_id' and  doc_id='$id'order by `id` ASC";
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
</head>

<body>
   <!-- /.panel-heading -->              
        <span style="float:right;">
          <button class="btn btn-warning btn-xs back" data-id="<?=$dep_id?>"  style="font-weight: bold;">Back to List</button>
        </span>
    

                     <fieldset>
                    
                   <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                    <div class="form-group">
                    
                       <h5 for="enter_by">Department : <?=getdepartment($con,$get_res->dept_id)?></h5>             
                </div>
                    </div>
                    <div class="col-lg-6">              
                    <div class="form-group">
                        <h5 for="assign_dep"> Created Date : <?=$get_res->created_date;?></h5>
                  
                      </div>
                    </div>
                  </div>
          <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-4">              
                    <div class="form-group">
                    
                       <h5 for="enter_by">Created By : <?=empname($con,$get_res->created_by)?>

                </div>
                    </div>

                     <div class="col-lg-4">              
                    <div class="form-group">
                        <h5 for="assign_dep"> Document Name : <?=$get_res->doc_name;?></h5>
                  
                      </div>
                    </div>

                     <div class="col-lg-4">              
                    <div class="form-group">
                    
                       <h5 for="enter_by">No.of field : <?=$get_res->no_field;?></h5>
                                

                </div>
                    </div>
                
                </div>
                 
                 </fieldset>
   
<div class="get_editdata">
  <button class="btn btn-warning btn-xs"  id="edit" style="font-weight: bold;float:right;">Edit Sequence</button>
  <button class="btn btn-warning btn-xs addmore_field" type="button"  id="addmore_field" style="font-weight: bold;float:right;">Add more field</button>
  <button class="btn btn-warning btn-xs edit_field" type="button"  id="edit_field" style="font-weight: bold;float:right;">Edit Fields</button><br>
                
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

                                            $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$id'" ); 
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
            </div>

<div class="container">
  <div class="col-lg-12">
    <div  class="col-lg-3">
     
          <button class="btn btn-primary accessview" type="button" >Access Privilege to View User</button>
      
    </div>
    <div class="col-lg-3">
     
        <button class="btn btn-primary accessentry"  type="button" >Access Privilege to Entry User</button>
       
    </div>
    
     <div class="col-lg-6">
     
         <button class="btn btn-primary accessdownload" type="button" >Access Privilege to Download User</button>
    </div>
  </div>
</div>


<br><br>

<div id="entry_access" style="display:none;">  
  <div  id="entryget_data">
      <form method="post" id="entry_assign" class="entassign">
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$id;?>" id="doc_id"> 

            <div class="input_fields_wrap">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">Entry</label>
                       <select name="entryto[]" id="entryto" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                                 <?php
                                

                                $efq=mysqli_query($con,$eq); 

                                 while ($egq = mysqli_fetch_object($efq))
                                 { 
                                echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>';
                                 }
                                ?>
                        </select>
                  </div>  
                  </div>
                  <div class="col-lg-1">
                    <div class="form-group">
                     <button class="btn btn-primary btn-xs add_field_button">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
              <div class="col-lg-12" >
              <div class="col-lg-6">
                <h5> Entry Listing</h5>
                <?php
                
                if($countemp>0){
                ?>
                     <table>
                    <?php

                    $sql="select * from doc_entrytouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
                    $res=mysqli_query($con,$sql);
                  $countemp=mysqli_num_rows($res);

                    while($row=mysqli_fetch_assoc($res)){
                        ?>
                        <tr id="row<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['entry_name'])?></td>
                            
                            <td><button type="button" class="btn btn-danger btn-xs entry_del"  data-id="<?php echo $row['id']?>">X</button></td>
                        </tr>
                       
                 <?php
                    }
                  
                    ?>
                        
                </table>
                <?php }else { 
                    echo "No data found";
                } ?>
                <br>
                <br>
               

            </div>
                </div> 
             
         </div>
     </div>
        

<!--  view  -->


<div id="view_access"  style="display:none;">  
  <div  id="viewget_data">
      <form method="post" id="view_assign" >
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$id;?>" id="doc_id"> 

            <div class="input_fields_wraps">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">View</label>
                       <select name="view[]" id="view" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                                 <?php
                              $efq=mysqli_query($con,$eqv); 

                                 while ($egq = mysqli_fetch_object($efq))
                                 { 
                                echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                 }
                                ?>
                        </select>
                  </div>  
                  </div>
                  <div class="col-lg-1">
                    <div class="form-group">
                      <button class="btn btn-primary btn-xs add_field_buttons">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
              <div class="col-lg-12" >
              <div class="col-lg-6">
                <h5> View Listing</h5>
                <?php
                
                if($countempv>0){
                ?>
                     <table>
                    <?php

                    $sqlview="select * from doc_viewtouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
                    $ress=mysqli_query($con,$sqlview);
                  $countemp=mysqli_num_rows($ress);

                    while($row=mysqli_fetch_assoc($ress)){
                        ?>
                        <tr id="rows<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['view_name'])?></td>
                            
                            <td><button type="button" class="btn btn-danger btn-xs view_del"  data-id="<?php echo $row['id']?>">X</button></td>
                        </tr>
                       
                 <?php
                    }
                  
                    ?>
                        
                </table>
                <?php }else { 
                    echo "No data found";
                } ?>
                <br>
                <br>
               

            </div>
                </div> 
             
         </div>
</div>

<!-- download -->
<div id="download_access"  style="display:none;">  
  <div  id="getdownload_data">
      <form method="post" id="download_assign" >
           <input type="hidden" name="dep_id" value="<?=$dep_id ?>" id="dep_id">
            <input type="hidden" name="doc_id" value="<?=$id;?>" id="doc_id"> 

           <div class="input_fields_wrapss">
                 <div class="col-lg-12">
                             <div class="col-lg-6">
                    <div class="form-group">
                      <label for="tname">Download</label>
                      <select name="down[]" id="down" class="form-control" required>
                                <option value=''>Type to Select Name</option>
                            <?php
                                $efq=mysqli_query($con,$eqd); 

                                 while ($egq = mysqli_fetch_object($efq))
                                 { 
                               echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>';
                                 }
                                ?>
                        </select>
                  </div>  
                  </div>
                  <div class="col-lg-1">
                    <div class="form-group">
                      <button class="btn btn-primary btn-xs add_field_buttonss">+</button>
                    </div>
                  </div>
                  <input type="submit" name="submit" id="submit" value="SAVE" class="btn btn-success mr-2" style="float:left;">
               
             </div>
  

              </div>
               </form>
             
              <div class="col-lg-12" >
              <div class="col-lg-6">
                <h5> Download Listing</h5>
                <?php
                
                if($countempd>0){
                ?>
             <table>
                    <?php

                    $sqldown="select * from doc_downloadtouser where dep_id='$dep_id' and  doc_id='$id'order by id desc";
                    $resd=mysqli_query($con,$sqldown);
                  $countemp=mysqli_num_rows($resd);

                    while($row=mysqli_fetch_assoc($resd)){
                        ?>
                        <tr id="rows<?php echo $row['id']?>">
                            <td width="95%"><?=empname($con,$row['download_name'])?></td>
                            
                            <td><button type="button" class="btn btn-danger btn-xs down_del"  data-id="<?php echo $row['id']?>">X</button></td>
                        </tr>
                       
                 <?php
                    }
                  
                    ?>
                        
                </table>
                <?php }else { 
                    echo "No data found";
                } ?>
                <br>
                <br>
               

            </div>
                </div> 
             
         </div>

    </div>



        
</body>

</html>

<script>

$(document).ready(function() {
  
  $(".back").click(function() {

    var dept=$(this).data('id');


   $.ajax({
          type:'post',
          data:{dep:dept},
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


<script src="../js/metisMenu.min.js"></script>

<script >
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var entry_add_button      = $(".add_field_button");
  
    var x = 1; //initlal text box count
    $(entry_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
           

           $(wrapper).append('<div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="entryto[]" id="entryto'+x+'"  class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eq); while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>';} ?> </select></div></div><button class="btn btn-danger btn-xs entryremove_field" style="margin-top:3px;">X</button></div>'); 
            
        }   
        $('#entryto'+x).selectize({
                sortField: 'text'
                    });
        
    });

   
    $(wrapper).on("click",".entryremove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();x--;
    })
});
</script>
<script >
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wraps"); //Fields wrapper
    var view_add_button      = $(".add_field_buttons");
  
    var x = 1; //initlal text box count
    $(view_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           

           $(wrapper).append(' <div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="view[]" id="view'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eqv); while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>'; } ?> </select></div></div><button class="btn btn-danger btn-xs view_remove_field" style="margin-top:3px;">X</button></div>'); 
   
        }  

        $('#view'+x).selectize({
                sortField: 'text'
                    });
        

 
        
    });

   
    $(wrapper).on("click",".view_remove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();
    })
});
</script>
<script >
$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrapss"); //Fields wrapper
    var down_add_button      = $(".add_field_buttonss");
  
    var x = 1; //initlal text box count
    $(down_add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           

           $(wrapper).append('<div class="col-lg-12"  id="append"><div class="col-lg-6"><div class="form-group"><select name="down[]" id="down'+x+'" class="form-control" required><option value="">Type to Select Name</option><?php $efq=mysqli_query($con,$eqd); while ($egq = mysqli_fetch_object($efq)) { echo '<option value="'. $egq->view_name . '">' .empname($con,$egq->view_name).'</option>'; } ?> </select></div></div><button class="btn btn-danger btn-xs down_remove_field" style="margin-top:3px;">X</button></div>'); 

         } 


          $('#down'+x).selectize({
                sortField: 'text'
                    });
          
        
    });
   
    $(wrapper).on("click",".down_remove_field", function(e){ //user click on remove text
         $(this).closest('#append').remove();
    })




});
</script>
<script>

$(document).ready(function() {
  
  $("#access").click(function() {
    var x = document.getElementById("assign");

  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
  
  
 });


$('#edit').click(function() {
  $(".seq_edit").show();
  $("#edit").hide();
  $("#save").show();
  $("#close").show();
  $(".seq").hide();
 });



$("#close").click(function(){

 var doc_id =<?php echo $id?>;
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{id:doc_id,did:dep_id},
      url: 'vew_docdetail.php',
     success:function(result){
      jQuery('#bind').html(result);
       $(".seq_edit").hide();
       $("#edit").show();
       $("#save").hide();
       $("#close").hide();
        $(".seq").show();
     }
});

});

});

</script>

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


$(document).ready(function() {


$(".addmore_field").click(function(){

 var doc_id =<?php echo $id?>;
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{doc_id:doc_id,dep_id:dep_id},
      url: 'addmorefield.php',
     success:function(result){
      $('#bind').html(result);
       
     }
});

});

$(".edit_field").click(function(){



 var doc_id =<?php echo $id?>;
 var dep_id = <?php echo $dep_id?>;
//alert(dep_id);
$.ajax({
     type:'post',
     data:{doc_id:doc_id,dep_id:dep_id},
      url: 'edit_fields.php',
     success:function(result){
       $('#bind').html(result);
       
       
     }
});

});








$(".accessentry").click(function(){

 var doc_id =<?php echo $id?>;
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{id:doc_id,did:dep_id},
      url: 'vew_docdetail.php',
     success:function(result){
      jQuery('#bind').html(result);
        jQuery('#entry_access').show();
        jQuery('#view_access').hide();
         jQuery('#download_access').hide();
     }
});

});


$(".accessdownload").click(function(){

 var doc_id =<?php echo $id?>;
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{id:doc_id,did:dep_id},
      url: 'vew_docdetail.php',
     success:function(result){
      jQuery('#bind').html(result);
        jQuery('#entry_access').hide();
        jQuery('#view_access').hide();
         jQuery('#download_access').show();
     }
});

});

$("#entry_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
   // alert(dep_id);

   $.ajax({
          type:"POST",
          url:'entrydata.php',
          data:form.serialize(), 
        
          success:function(result){
        $("#entryget_data").html(result);
          
        }
        });
 });



$("#view_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
   // alert(dep_id);
   $.ajax({
          type:"POST",
          url:'viewdata.php',
          data:form.serialize(), 
        
          success:function(result){
          $("#viewget_data").html(result);
          
        }
        });
 });

$("#download_assign").submit(function(e) {
      e.preventDefault();
   
      var form = $(this);
  

   $.ajax({
          type:"POST",
          url:'downloadget_data.php',
          data:form.serialize(), 
        
          success:function(result){
          $("#getdownload_data").html(result);
          
        }
        });
 });



$(".entry_del").click(function() {
   var ent_delid = $(this).data('id'); 
   $.ajax({
          type:'POST',
          data:{id:ent_delid},
          url:'delete.php',
         
          success:function(result){
           jQuery('#row'+ent_delid).hide();
            loaddata();        
            }
        });
  
}); 


$(".view_del").click(function() {
   var view_delid = $(this).data('id');

  
   $.ajax({
          type:'POST',
          data:{id:view_delid},
          url:'viewdelete.php',
         
          success:function(result){
           jQuery('#rows'+view_delid).hide();
          // v();
          loaddatav();
    
          }
        });
  
            
       }); 




$(".down_del").click(function() {
   var down_delid = $(this).data('id');

  
   $.ajax({
          type:'POST',
          data:{id:down_delid},
          url:'downdelete.php',
         
          success:function(result){
           jQuery('#rows'+down_delid).hide();
          // v();
          loaddatad();
    
          }
        });     
   
 }); 

 }); 
function loaddata()
{
    var doc_id=$('#doc_id').val();
    var dep_id=$('#dep_id').val();
      $.ajax({
          type:"POST",
          url:'entrydata.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#entryget_data").html(result);
          
        }
        });
}
function loaddatav()
{
    var doc_id=$('#doc_id').val();
    var dep_id=$('#dep_id').val();
      $.ajax({
          type:"POST",
          url:'viewdata.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#viewget_data").html(result);
          
        }
        });
}
function loaddatad()
{
    var doc_id=$('#doc_id').val();
    var dep_id=$('#dep_id').val();
      $.ajax({
          type:"POST",
          url:'downloadget_data.php',
          data:{dep_id:dep_id,doc_id:doc_id}, 
        
          success:function(result){
          $("#getdownload_data").html(result);
          
        }
        });
}
</script>
 <script type="text/javascript">
  $(document).ready(function () {
      $('#entryto').selectize({
          sortField: 'text'
      });
  });
</script> 
<script type="text/javascript">
  $(document).ready(function () {
      $('#view').selectize({
          sortField: 'text'
      });
  });
</script> 
<script type="text/javascript">
  $(document).ready(function () {
      $('#down').selectize({
          sortField: 'text'
      });
  });
</script> 
<script type="text/javascript">

$(".accessview").click(function(){
    $("#view_access").show();
    $("#entry_access").hide();
    $("#download_access").hide();

});

</script>
        <!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>
