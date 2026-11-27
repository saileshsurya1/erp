<?php
//======================================================================================
# Module Name: Master Setting
# Page Name: siteSettingFun.php
# About Page: This page is used for Site Setting.
# Creation By: Amit Mishra
# Creation Date: 22-03-2022
# Database Tables: site_setting_tbl
//======================================================================================

ob_start();
error_reporting(0); //Supress error messages
date_default_timezone_set("Asia/Kolkata");

class Settingfun
{
	public $mysqli;

	public function __construct($con){
		$this->mysqli = $con; 
	}

	public function saveFavIcon($filename, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='fav'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function saveLogo($filename, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='logo'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function saveLoader($filename, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='loader'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function saveDateFormat($date_type, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$date_type', updated_on=NOW(), updated_by='$sesuserid' WHERE code='df'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function saveCurrency($curr_name, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$curr_name', updated_on=NOW(), updated_by='$sesuserid' WHERE code='curr'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function saveTimeFormat($time_format, $sesuserid){
		try{
			$sql = "UPDATE site_setting_tbl SET value='$time_format', updated_on=NOW(), updated_by='$sesuserid' WHERE code='tmfrmt'";
			$updateFav = $this->mysqli->query($sql);
			if($updateFav){
				return true;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function getFormat($codeFormat){
		try{
			$sql = "SELECT `value` FROM site_setting_tbl WHERE code='$codeFormat'";
			$result = $this->mysqli->query($sql);
			
			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
				return $data;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function getDateFormat(){
		try{
			$sql = "SELECT `value` FROM site_setting_tbl WHERE code='df'";
			$result = $this->mysqli->query($sql);
			
			if($result->num_rows > 0){
				$data = mysqli_fetch_object($result);
				return $data;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}

	public function fetchTabs($type1, $type2){
		try{
			//$sql = "SELECT * FROM approval_layout WHERE apprv_code = '$type' AND status='1' ORDER BY id";

			if($type1=="" && $type2==""){
        		$sql = "SELECT * FROM approval_layout WHERE status='1' ORDER BY id";
      		}
      		else if($type1!="" && $type2==""){
        		$sql = "SELECT * FROM approval_layout WHERE apprv_code = '$type1' AND status='1' ORDER BY id";
      		}
      		else if($type1=="" && $type2!=""){
        		$sql = "SELECT * FROM approval_layout WHERE apprv_code = '$type2' AND status='1' ORDER BY id";
      		}
      		else{
        		$sql = "SELECT * FROM approval_layout WHERE apprv_code = '$type1' 
						UNION 
						SELECT * FROM approval_layout WHERE apprv_code = '$type2'
						AND status='1'";
      		}

      		//echo $sql;
      		
			$result = $this->mysqli->query($sql);
			
			if($result->num_rows > 0){
				$data = array();
				while($arrData = mysqli_fetch_object($result)){
					$data[] = $arrData; 
				}
				return $data;
			}
			else{
				return false;
			}
		}
		catch(Exception $ex){
			echo $ex->getMessage();
		}
	}
}?>		
		
		


