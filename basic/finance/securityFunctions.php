<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: reportdtls.php
# About Page: This page is used for Security Reports.
# Creation By: 29.03.2022
# Creation Date: 29.03.2022
# Modification By: Gayatri Gochhayat
//======================================================================================

ob_start();
error_reporting(0);//Supress error messages
date_default_timezone_set("Asia/Kolkata");

class Dbfunctions
{
	public $mysqli;
	public function __construct($con) {
		//=======local========
		// $localhost = 'localhost';
		// $root = 'root';
		// $password = '';
		// $dbname = 'erp';			
		//=======local========
		//$this->mysqli = new mysqli($localhost,$root,$password,$dbname) or die(mysqli_error());

		$this->mysqli = $con; 
	}
	public function shownamefromidAlt($fieldname,$table,$where){
		$qry = " SELECT $fieldname FROM $table WHERE $where ";
		$result = $this->mysqli->query($qry);
		if($result->num_rows > 0){
			while($row = $result->fetch_assoc()){
				$fieldname = $row[$fieldname];
			}
			return $fieldname;
		}
	}
	//Select Records from database
	public function  getRecordsfromDatabase($fields,$table,$where='',$orderby='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($orderby != '') $orderby = " ORDER BY $orderby";
		if($limit != '') $limit = " LIMIT $limit";
		$recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
		if (!$recordSet)return "Record Set Error";
		else return $recordSet;
	}
}
?>		
		
		


