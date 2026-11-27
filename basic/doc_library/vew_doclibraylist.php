<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

 $doc_id = mysqli_real_escape_string($con,$_POST['doc_id']);
 $dep_id = mysqli_real_escape_string($con,$_POST['dep_id']);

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

     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id' ");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;

 }
  function docname($con,$doc_id){

     $docname = mysqli_query($con, "SELECT * FROM `doc_library` WHERE `id`='$doc_id' ");
            $fthe = mysqli_fetch_object($docname);
            return $fthe->doc_name;

 }
 function organisation($con,$org_id){

     $org_id = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id` = '$org_id'  ");
            $org_id = mysqli_fetch_object($org_id);
            return $org_id->organisation;

 }
 
?>

<script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   
   });   
});
</script>
</head>

<body>
 <span style="float:right;">
          <button class="btn btn-warning btn-xs back" data-id="<?=$dep_id?>"  style="font-weight: bold;">Back to List</button>
 </span><!-- /.panel-heading -->  

 <?php
 $entered_by = $_SESSION['ERP_SESS_ID'];
 $get_entryemp = mysqli_query($con,"select  entry_name from doc_entrytouser where doc_id='$doc_id' and dep_id='$dep_id' and entry_name='$entered_by'");
 $countentryemp=mysqli_num_rows($get_entryemp);
 if($countentryemp>0){
 ?>
<span style="float:right;"><button id="add_doc" type="button" class="btn btn-success btn-xs entry" style="font-weight: bold;margin-bottom: 8px;">Entry Document</button></span> 
<?php
} else{  
?>
<span style="float:right;"><button id="add_doc" type="button" disabled class="btn btn-success btn-xs entry" style="font-weight: bold;margin-bottom: 8px;">Entry Document</button></span> 
<?php
 }
?>
 <div class="col-lg-12">
                   <div class="panel panel-default">
                            <div class="panel-heading">
                                <h5><?=docname($con,$doc_id);?>(<?=getdepartment($con,$dep_id);?> Department)</h5>
                                    </div>
                                     <div class="panel-body">
                                <div class="table-responsive">
                        
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#3483c1;"> 
                                                <th>Sl. No.</th>
                                                <th>Name of Organisation</th>
                                                <?php 
                                         $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$doc_id' order by sequence");
                                              
                                           while($fetch_field=mysqli_fetch_object($get_field)){?>
                                                   <th><?=$fetch_field->field; ?></th>
                                            <?php } ?>
                                                <th>Created BY</th> 
                                                <th>Created Date</th>
                                            </tr> 
                                        </thead> 
                                         <tbody> 
                                          <?php 
                                        $get_data = mysqli_query($con,"SELECT distinct `unique_id`,`orgnstn_id`,`created_by`,`created_date` FROM doc_formdata where `doc_id`='$doc_id' and `dep_id`='$dep_id'"); 
                                        $count = mysqli_num_rows($get_data);
                                       if($count>0){
                                        $i=1;
                                        while($getdata=mysqli_fetch_object($get_data)){
                                            ?>
                                         <tr>
                                           <td><?=$i?></td>
                                           <td><?=organisation($con,$getdata->orgnstn_id);?></td> 
                                        <?php  
                                        $get_field = mysqli_query($con,"SELECT * FROM `doc_field` WHERE `doc_id`= '$doc_id' order by sequence");
                                              
                                           while($fetch_field=mysqli_fetch_object($get_field)){

                                           $fields_value = mysqli_query($con,"SELECT * FROM `doc_formdata` WHERE `doc_id`= '$doc_id' and `dep_id`= '$dep_id' and  unique_id = '$getdata->unique_id' and fields_data ='$fetch_field->id'");

                                            $fetch=mysqli_fetch_object($fields_value);
                                            $get_count =mysqli_num_rows($fields_value); 
                                           ?>
                                            <?php if($get_count>0){?>
                                           <td>
                                            <?php 

                                            $fieldtype = $fetch->fieldtype;
                                    //$ext = pathinfo($file_name, PATHINFO_EXTENSION);
                                           
                                            if($fieldtype == 'Attachment'){
                                               
                                      ?>
                                  <?php
                                 $entered_by = $_SESSION['ERP_SESS_ID'];
                                 $get_downemp = mysqli_query($con,"select  download_name from doc_downloadtouser where doc_id='$doc_id' and dep_id='$dep_id' and download_name='$entered_by'");
                                $countdownemp=mysqli_num_rows($get_downemp);
                               if($countdownemp>0){
                             ?>
                              <a href="upload/<?php echo $fetch->fields_value; ?>" target="_blank">  <?=$fetch->fields_value;?></a>
                               <?php
                                } else{  
                              ?>
                            <a href="javascript:void(0)"> <?=$fetch->fields_value;?></a>
                              <?php
                               }
                              ?>

                                   <?php }  else {?>
     
                                            <?=$fetch->fields_value;?>
                                           <?php } ?>

                                        </td> 
                                          <?php } else {?>
                                             <td></td> 

                                         <?php } }?>
                                           <td><?=empname($con,$getdata->created_by)?></td>  
                                           <td><?=$getdata->created_date?></td>   
                                         </tr>
                                     <?php 
                                       $i++;
                                       }
                                      } else {?>

                                     <?php } ?>
                                     <!-- accessprivilage to user click view button -->
                                  </tbody>
                               </table>
                            </div>
                        </div></div></div>


<?php

$getattach_value = mysqli_query($con,"SELECT * FROM `doc_formdata` WHERE `doc_id`= '$doc_id' and `dep_id`= '$dep_id'  and   
    fieldtype ='Attachment' and fields_value!=''"); 
 $get_attachcount =mysqli_num_rows($getattach_value); 
if($get_attachcount>0){?>

<?php
 $entered_by = $_SESSION['ERP_SESS_ID'];
 $get_downemp = mysqli_query($con,"select  * from doc_downloadtouser where doc_id='$doc_id' and dep_id='$dep_id' and download_name='$entered_by'");
 $countdownemp=mysqli_num_rows($get_downemp);
 if($countdownemp>0){
 ?>
<h4 style="float:right;" > <a href="download.php?doc_id=<?=$doc_id?>&dep_id=<?=$dep_id?>">Download All File</a></h4>
<?php
} else{  
?>
<h4 style="float:right;" > <a href="javascript:void(0)">Download All File</a></h4>
<?php
 }
?>

<?php } else{?> 

<?php } ?>
<!-- download -->       
</body>
</html> 
<script>
$(document).ready(function(){

$(".entry").click(function(){

 var doc_id = <?php echo $doc_id ?>;
 var dep_id = <?php echo $dep_id?>;

$.ajax({
     type:'post',
     data:{doc_id:doc_id,dep_id:dep_id},
     url: 'entry_doclibraylist.php',
     success:function(result){
            $("#bind").html(result);
     }
});

});

$(".edit").click(function(){
  
var doc_id = <?php echo $doc_id ?>;
var dep_id = <?php echo $dep_id?>;
var org_id = $(this).data('id');
 //alert(org_id);
});


$(".back").click(function(){

var dep_id = $(this).data('id');

 $.ajax({
          type:'post',
          data:{dep:dep_id},
          url:'get_doclibraylist.php',
         
          success:function(result){
           
            jQuery('#bind').html(result);
          }
        });

});

});

</script>
  <script src="../js/startmin.js"></script>
