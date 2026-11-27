<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: securityfunctions.php
# About Page: This page is used for Database Functions.
# Creation By: Gayatri Gochhayat
//======================================================================================

ob_start();
error_reporting(1);//Supress error messages
date_default_timezone_set("Asia/Kolkata");

class securityfunctions
{
    public $mysqli;
    public function __construct($con) {
        $this->mysqli = $con; 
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
    //Select Records from database
    public function  getRecordsfromDatabase($fields,$table,$where='',$orderby='',$limit=''){
        if($where != '') $where = " WHERE $where";
        if($orderby != '') $orderby = " ORDER BY $orderby";
        if($limit != '') $limit = " LIMIT $limit";
        $recordSet = $this->mysqli->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
        if (!$recordSet)return "Record Set Error";
        else return $recordSet;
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
    //Update record
    public function updaterecord($post,$table,$where=''){
        $fields = $this->buildFields($post, ", ");
        if($where != '') $where = " WHERE $where";
        $query = $this->mysqli->query( "UPDATE $table SET $fields" . $where );
        if($query)return true;
        else return false;
    }

}

function getUserIpAddr(){
    if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }else{
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>      
        
        


