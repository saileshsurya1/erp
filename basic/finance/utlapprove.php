<?php
      print_r($_POST); echo "'sree approve";

if (isset($_POST['approve_submit'])) {
      print_r($_POST); echo "'sree approve";
      
  }
  
  else if (isset($_POST['cancel_submit'])) {
      print_r($_POST);  echo "'sree cancel";
  }
  
  
  else if (isset($_POST['recheck_submit'])) {
      print_r($_POST);  echo "'sree recheck";
  
  }
else {
      echo 'nothing  to check';
}
  exit;

?>