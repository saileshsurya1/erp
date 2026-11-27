<?php

//connect to the database
$connect = mysqli_connect("localhost","root","","test2");
//

include_once("excelwriter.inc.php"); // excelreader class, use to read datas from an excel file.
	
	
	$date =  date("Ymdhis");
	
	$fileName = "sample_data_$date.xls";
	$excel = new ExcelWriter($fileName);
	
	if($excel==false)	
	{
		echo $excel->error;
		die;
	}

	
	// -------------code for print headings------------------
	$excel->writeRow();
	$excel->writeCol("Name");
	$excel->writeCol("Contact");
	$excel->writeCol("Email");
	$excel->writeCol("Address");
	$excel->writeCol("Created On");
	
	
	
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.
$sqlqry = mysqli_query($connect,"SELECT * FROM `tbl_emp_import`");

//While loop to fetch the records.
while($row = mysqli_fetch_object($sqlqry))
{ 

	$excel->writeRow();
	
	$excel->writeCol($row->ename);
	$excel->writeCol($row->contact);
	$excel->writeCol($row->email);
	$excel->writeCol($row->address);
	$excel->writeCol($row->created_on);

}
	$excel->close();
	
	echo "Sample data exported successfully.";

?>
<br/>
<a href="reports/<?php echo $fileName; ?>">Click here to download</a>