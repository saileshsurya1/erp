<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 

$data = $_POST['select_search'];
if ($data == 8) { ?> 
<select name='spname' id="spname" style="height: 21px;">&nbsp &nbsp &nbsp
    <option value="1">Approved</option>
    <option value="0">Rejected</option>
    <option value="3">Pending</option>
</select>
    
<?php  
}else{
    ?>
    <input type='text' name='spname' placeholder='Search Asset-Name' id="spname" autocomplete="off">&nbsp &nbsp &nbsp
    
    <?php  }
?>
                   