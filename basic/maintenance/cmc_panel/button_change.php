<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['abcd'])&&isset($_POST['bcde'])&& isset($_POST['cdef']))
 {
 	$from_date = $_POST['abcd'];
 	$to_date = $_POST['bcde'];
 	$tech_id = $_POST['cdef'];

?>
 <span><button type="button"onClick='javascript:location.href="tech_details.php?tech_id=<?php echo $tech_id; ?>&date=<?php echo $date;?>"' class="btn btn-default btn-md active" style="font-weight: bold;">Raise</button>
                                  <button type="button" onClick='javascript:location.href="serch_tech_complete.php?tech_id=<?php echo $tech_id; ?>&from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>"' class="btn btn-success btn-xs" style="font-weight: bold;">Complete</button></span>

 <?php
}
?>