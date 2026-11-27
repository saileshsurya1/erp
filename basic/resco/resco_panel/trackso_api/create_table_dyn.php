<?php 
	require_once('../../../auth.php');
	require_once('../../../config.php');
?>
<?php
    //$get_untparm = mysqli_query($con, "SELECT DISTINCT (`parm_nm`) FROM `resco_trckso_parm` ORDER BY parm_nm ASC ");
    $get_untparm = mysqli_query($con, "SELECT DISTINCT (x.`parm_nm`) as paramere_nm FROM `resco_trckso_parm` x, resco_tracso_unit y WHERE x.`unitkey_id`=y.unit_key AND y.unit_category_name IN('Weather Monitoring','Inverter','Meter') ORDER BY x.parm_nm ASC ");
	while($fetch = mysqli_fetch_object($get_untparm))
	{

		$paramere_nm = str_replace(' ', '_', $fetch->paramere_nm);
	    $w[] = $paramere_nm; 
	    // echo $columns = implode(', ', array_keys($w)); // returns string of column names e.g. "col1, col2, col3" etc.
     //    //$values = "'" . implode("', '", array_values($row)) . "'"; // returns string of quoted values e.g. "'val1', 'val2', 'val3'"
	}

	// echo '<pre>';
    // print_r($w);
    // exit();
    ///////////////////////////////
    // echo $columns = implode(', ', array_keys($w)); // returns string of column names e.g. "col1, col2, col3" etc.
    // echo $values = "'" . implode("', '", array_values($w)) . "'"; // returns string of quoted values e.g. "'val1', 'val2', 'val3'"
    // $d = mysqli_query($con, "INSERT INTO `SMS` ($columns) VALUES ($values)"); // inserts the row into the SMS database table
    // print_r($d);
    ////////////////////////
   
	$colQuery = '`id` int(11) NOT NULL AUTO_INCREMENT,';
	$colQuery .= '`unitkey_id` VARCHAR(550),';
	foreach($w as $col)
	{
	    $colQuery .= "
	        `$col` VARCHAR(550),";
	}
	$colQuery .= "
	PRIMARY KEY (`id`)";
	$sql = mysqli_query($con, "CREATE TABLE `resco_trackso_untdatadtls` ( $colQuery ) ENGINE = InnoDB;");
	if($sql){
	    echo "Table created successfully.";
	} else{
	    echo "ERROR: Could not able to execute " . mysqli_error($con);
	}
?>