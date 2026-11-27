<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 

$data = $_POST['data'];
if ($data == 10) { ?> 
<select name='spname' id="spname" style="height: 21px;">&nbsp &nbsp &nbsp
    <option value="approved">Approved</option>
    <option value="rejected">Rejected</option>
    <option value="pending">Pending</option>
</select>
    
<?php  
}else{
?>
    <input type='text' name='spname' placeholder='Search Asset-Name' class="form-control"  id="spname" autocomplete="off" class="w-100">&nbsp &nbsp &nbsp
                         
    <?php      
}
?>
                   