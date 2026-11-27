<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: dbFunctions.php
# About Page: This page is used for DB and Ledger Functions.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-12
# Linked Page(s): credit_note_list.php, util.php, util2.php, etc
# Database Tables: credit_notes, credit_notes_items, etc
//======================================================================================

ob_start();
//require_once 'encryptfile.php'; 
//error_reporting(E_ALL);
//ini_set('display_errors', 1);	//Do not show error messages if set to 0
error_reporting(0);//Supress error messages
date_default_timezone_set("Asia/Kolkata");

//==========enc==========
	$enc_ciphering = "AES-128-CTR";
	$enc_options = 0;
	$enc_iv = '36807291011121';
	$enc_key = "qTRyshkFighvZodks";
//==========enc==========

class Dbfun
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

	//===========achievement module=============
	public function addAchMaster($table,$value){
		$post['name']=$value;
		$result=$this->addRecordtoDatabase($post,$table);
		return $result;
	}
	// this code is only for master uom entery 
	public function addAchMaster1($table, $tar_cat, $name) {
		$post['tar_cat'] = $tar_cat;
		$post['name'] = $name;
		$result = $this->addRecordtoDatabase($post, $table);
		return $result;
	}
	// end of only master uom entery code of above funciton
	public function addAchMaster2($table,$value,$zone_id,$state_id=''){
		$post['name']=$value;
		$post['zone_id']=$zone_id;
		if($state_id!='')$post['state_id']=$state_id;
		$result=$this->addRecordtoDatabase($post,$table);
		return $result;
	}
	public function updateAchMaster($table,$value,$id){
		$post['name']=$value;
		$result=$this->updaterecord($post,$table,"id=$id");
		return $result;
	}
	public function getAchMasterAllValues($table){
		$result=$this->getRecordsfromDatabase('id,name',$table,'','name ASC','');
		if($result->num_rows>0){
			while($row = $result->fetch_assoc()){
				$id = $row['id'];
				$values[$id] = $row['name'];
			}
			return $values;
		}
		else return false;
	}
	public function getAchUomMasterAllValues($table){
		$result = $this->getRecordsfromDatabase('id, tar_cat, name', $table, '', 'tar_cat ASC', '');
		if($result->num_rows > 0){
			while($row = $result->fetch_assoc()){
				$id = $row['id'];
				$values[$id] = array(
					'tar_cat' => $row['tar_cat'],
					'name' => $row['name'],
				);
			}
			return $values;
		} else {
			return false;
		}
	}
	public function getZoneStates($zone_id){
		//$result=$this->getRecordsfromDatabase('id,name','target_mstr_state','zone_id=$zone_id','name ASC','');
		$result=$this->mysqli->query("SELECT id,name FROM target_mstr_state WHERE zone_id='$zone_id' ORDER BY name ASC");
		if($result->num_rows>0){
			while($row = $result->fetch_assoc()){
				$id = $row['id'];
				$values[$id] = $row['name'];
			}
			return $values;
		}
		else return false;
	}
	public function getAchMasterStateValues(){
		$result=$this->getRecordsfromDatabase('a.id,a.name,b.name as zonename','target_mstr_state a LEFT JOIN target_mstr_zone b ON a.zone_id=b.id','','name ASC','');
		if($result->num_rows>0){
			while($row = $result->fetch_assoc()){
				$id = $row['id'];
				$zonename = $row['zonename'];
				$values[$zonename][$id] = $row['name'];
			}
			return $values;
		}
		else return false;
	}
	public function getAchMasterDistValues(){
		$result=$this->getRecordsfromDatabase('a.id,a.name,b.name as statename,c.name as zonename','target_mstr_district a LEFT JOIN target_mstr_state b ON a.state_id=b.id LEFT JOIN target_mstr_zone c ON a.zone_id=c.id','','a.name ASC','');
		if($result->num_rows>0){
			while($row = $result->fetch_assoc()){
				$id = $row['id'];
				$zonename = $row['zonename'];
				$statename = $row['statename'];
				$values[$zonename][$statename][$id] = $row['name'];
			}
			return $values;
		}
		else return false;
	}
	public function getAchMasterValueById($table,$id){
		$value=$this->shownamefromidAlt("name",$table,"id=$id");
		return $value;
	}
	public function chkAchMasterDupByVal($table,$value){
		$id=$this->shownamefromidAlt("id",$table,"name='$value'");
		if($id)return $id;
		else return 0;
	}
	public function dletemstr($table,$id){
		$id=$this->deleterecords($table,"id='$id'");
		if($id)return 1;
		else return 0;
	}
	public function getCatName($tar_cat){
		if($tar_cat==1)$name="Physical";
		else if($tar_cat==2)$name="Financial";
		else if($tar_cat==3)$name="Timeline";
		else if($tar_cat==4)$name="All";
		return $name;
	}
	//===========achievement module=============


	//===========settings=========
		public function addSettingMaster($table,$title,$value,$code){
			$post['title']=$title;
			$post['code'] =$code;
			$post['value']=$value;
			//$post['code']=$title;
			$createdby = $_SESSION['ERP_SESS_ID'];
			$post['created_by']=$createdby;
			$my_date = date("Y-m-d H:i:s");
			$post['time']=$my_date;
			$result=$this->addRecordtoDatabase($post,$table);
			return $result;
		}
		public function updateSettingMaster($table,$value,$id){
		 	$post['value']=$value;
		 	$post['id']=$id;
			$result=$this->updaterecord($post,$table,"id=$id");
			return $result;
		}
		public function getSettingMasterAllValues($table){
			$result=$this->getRecordsfromDatabase('*',$table,"","id DESC","");
			if($result->num_rows>0){
				while($row = $result->fetch_assoc()){
					//$id = $row['id'];
					$dtls['id'] = $row['id'];
					$dtls['title'] = $row['title'];
					$dtls['code'] = $row['code'];
					$dtls['value'] = $row['value'];
					$settingarrray[]=$dtls;
				}
				return $settingarrray;
			}
		}
		public function getSettingMasterValueById($table,$id){
			//$value=$this->shownamefromidAlt("value",$table);
			$result=$this->getRecordById("id,title,value",$table,"id=$id");
			if($result->num_rows>0){
				while($row = $result->fetch_assoc()){
					//$id = $row['id'];
					$dtls['id'] = $row['id'];
					$dtls['title'] = $row['title'];
					$dtls['value'] = $row['value'];
				}
				return $dtls;
			}
		}
		public function chkSettingMasterDupByVal($table,$title){
			$id=$this->shownamefromidAlt("id",$table,"title='$title'");
			if($id)return $id;
			else return 0;
		}
	//===========settings=========
}
?>		
		
		


