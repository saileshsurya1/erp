<?php
//======================================================================================
# Module Name: Rent Module
# Page Name: Rentfunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Gayatri Gochhayat
# Creation Date: 2022-12-22
//======================================================================================

ob_start();
//error_reporting(E_ALL);
//ini_set('display_errors', 1);	//Do not show error messages if set to 0
error_reporting(0);//Supress error messages
date_default_timezone_set("Asia/Kolkata");

class Rentfunctions
{
	//error_reporting(E_ALL);
//ini_set('display_errors', 1);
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
	//Select Records from database
	public function  getRecordsfromDatabase($fields,$table,$where='',$orderby='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($orderby != '') $orderby = " ORDER BY $orderby";
		if($limit != '') $limit = " LIMIT $limit";
		$recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
		if (!$recordSet)return "Record Set Error";
		else return $recordSet;
	}
	public function noofRecordcheck($fields,$table,$where='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($limit != '') $limit = " LIMIT $limit";
		$sql="SELECT $fields FROM $table ". $where." ".$limit ;
		$result=$this->mysqli->query($sql);
		if ($result->num_rows>0)return $result->num_rows;
		else return false;
	}

	public function addRecordtoDatabase($post,$tablename){
		$fields = $this->buildFields($post, ", "); // take the post array and break it into a string.
		$insertid=$this->insertrecords($tablename,$fields);
		if($insertid)return $insertid;
		else return false;
	}

	public function buildFields($post, $sep=" "){  
		$i = 0 ;
		$fields = "";
		foreach($post as $key => $value){
			if($i == 0)$fields .= "$key='$value'";
			else $fields .= $sep . "$key='$value'";
			$i++;
		}
		return $fields; // Return the string, $fields.
	}

	public function insertrecords($table, $fields, $where=''){
		if($where != '') $where = " WHERE $where";
		$query = $this->mysqli->query( "INSERT INTO $table SET $fields" . $where );
		if($query){
			return $this->mysqli->insert_id;
		}else return false;
	}
	
	public function updaterecord($post,$table,$where=''){
		$fields = $this->buildFields($post, ", ");
		if($where != '') $where = " WHERE $where";
		$query = $this->mysqli->query( "UPDATE $table SET $fields" . $where );
		if($query)return true;
		else return false;
	}
	public function deleterecords($table,$where){
		$query = $this->mysqli->query("DELETE FROM " . $table ." WHERE " . $where);
		if($query)return true;
		else return false;		
	}
	public function selectrecords($fields,$table,$where='',$orderby='',$limit=''){
		if($where != '') $where = " WHERE $where";
		if($orderby != '') $orderby = " ORDER BY $orderby";
		if($limit != '') $limit = " LIMIT $limit";
		$qry ="SELECT $fields FROM $table" . $where . $orderby . $limit ;
		$recordSet= $this->mysqli->query($qry) or die(mysqli_connect_errno()."Data cannot be fetched");
		return $recordSet;
	}
	public function getRecordById($field,$table,$where){
		$rset = $this->selectrecords($field,$table,$where);
		return $rset;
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
	public function SingleImageUpload($filename){

		$extn = pathinfo($_FILES[$filename]['name'], PATHINFO_EXTENSION);
		$attchnm = time().rand(10000,99999).'.'.$extn;
		$upln = move_uploaded_file($_FILES[$filename]["tmp_name"], 'rent_attachment/'.$attchnm);
		return $attchnm;
	}
	public function MultipleImageUpload($filename){
		$new_attach = array();
		foreach($_FILES[$filename]['name'] as $i => $file ){
		//$_FILES[$filename]['name'];
		$ext = pathinfo($_FILES[$filename]['name'][$i], PATHINFO_EXTENSION);
		$attach =time().rand(1000,9999).'.'.$ext;
		$new_attach[] = $attach;
		$upl = move_uploaded_file($_FILES[$filename]["tmp_name"][$i], 'rent_attachment/'.$attach);

	   }
	  return $attchfile = implode(",", $new_attach);
	}
}
?>		
		
		


