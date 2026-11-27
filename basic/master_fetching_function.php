<?php 
  require_once('../auth.php'); 
  require_once('../config.php');

  date_default_timezone_set("Asia/Kolkata");

?>                                
<?php

  class mstr_type_func {
    public $mysqli;
    public function __construct($con){ $this->mysqli = $con; }
    public function get_MstrTypeValue($mstr_type) {
      try {
        $sql = "SELECT * FROM master_type_dtls WHERE parent_name = '$mstr_type' AND status = '1' ORDER BY id DESC";
        $result = mysqli_query($this->mysqli, $sql);
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row["id"] . "'>" . $row["mstr_type_value"] . "</option>";
          }
        } else {
          echo "<option value=''>No records found</option>";
        }
        mysqli_free_result($result);
      } 

      catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
      }
    }

    public function edit_MstrTypeValue($mstr_type_value, $type_value_id) {
      try {
        $sql = $getsgmnt = mysqli_query($con, "SELECT * FROM master_type_dtls WHERE parent_name = '$mstr_type_value' -- AND id=".$type_value_id);
        $result = mysqli_query($this->mysqli, $sql);
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row["id"] . "'>" . $row["mstr_type_value"] . "</option>";
          }
        } else {
          echo "<option value=''>No records found</option>";
        }
        mysqli_free_result($result);
      } 

      catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
      }
    }
  }
?>               
