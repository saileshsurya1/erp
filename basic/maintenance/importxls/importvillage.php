<?php
if(isset($_POST['import']))
{
//connect to the database
require_once('../auth.php');
require_once ('../config.php');
//

if ($_FILES['csv']['size'] > 0) {

    //get the csv file
    $file = $_FILES['csv']['tmp_name'];
    $handle = fopen($file,"r");
     // $data[0] = "";
    $created_on = date('Y-m-d H:i:s');

    //loop through the csv file and insert into database
    do {
        if (isset($data[0])) {
            mysqli_query($con,"INSERT INTO `main_village` (`sid`, `did`, `bid`, `gpid`, `vname`, `created_on`, `status`) VALUES
                (
                  '".addslashes($data[0])."',
                  '".addslashes($data[1])."',
                  '".addslashes($data[2])."',
                  '".addslashes($data[3])."',
                  '".addslashes($data[4])."',
                  '".$created_on."',
                  '".addslashes($data[6])."'
                )
            ");
        }
    } 
	while ($data = fgetcsv($handle,1000,",","'"));
    //

    //redirect
  header('Location:importvillage.php');
  die;

}	
	
}
?>
<html>
  <body>

    <form action="" method="post" enctype="multipart/form-data" name="form" id="form">
      Choose your file: <br />
      <input name="csv" type="file" id="csv" />
      <input type="submit" name="import" value="Import" />
    </form>

  </body>
</html>