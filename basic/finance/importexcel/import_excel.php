<?php
if(isset($_POST['import']))
{
//connect to the database
$connect = mysqli_connect("localhost","root","","test2");
//

include_once("excelwriter.inc.php"); // excelwriter class, use to write on an excel file.
	
	
$file = $_FILES["importfile"]["name"];
move_uploaded_file($_FILES["importfile"]["tmp_name"],"upload/" . $_FILES["importfile"]["name"]);

include_once('excelreader.php'); // excelreader class, use to read datas from an excel file.
$data = new Spreadsheet_Excel_Reader("upload/".$file);

$sheet_index = 0;
$rows = $data->rowcount($sheet_index=0);
$cols = $data->colcount($sheet_index=0);


for($r=2;$r<=$rows;$r++)
{
	$ename = $data->val($r,1,$sheet_index);
	$contact = $data->val($r,2,$sheet_index);
	$email = $data->val($r,3,$sheet_index);
	$address = $data->val($r,4,$sheet_index);
	$created_on = date('Y-m-d H:i:s');
	
	
	mysqli_query($connect,"INSERT INTO `tbl_emp_import` (`ename`,`contact`,`email`,`address`,`created_on`) VALUES
		(
			'".addslashes($ename)."',
			'".addslashes($contact)."',
			'".addslashes($email)."',
			'".addslashes($address)."',
			'".$created_on."'
		)
	");	
}
unlink ("upload/".$file);
//echo "<script>";
//echo "alert('Data uploaded successfully');";
//echo "</script>";

//redirect
header('location:import_excel.php');
exit();
}
?>

<html>
<body>

<form method="post" enctype="multipart/form-data">
  Choose your file: <br/>
  <input name="importfile" type="file"/>
  <input type="submit" name="import" value="Import" />
</form>

</body>
</html>