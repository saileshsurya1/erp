<html>
<head>
  <style>
  #col{
  width:50%;
  margin:auto;
  padding:20px;
  background-color:grey;
  border:4px solid black;
}
.error{color:red;}
</style>
  </head>
  <body>
<?php
$NameErr=$EmailErr=$passwErr=$cpasswErr=$phoneErr="";
$Name=$Email=$passw=$cpass=$phone="";
if(isset($_POST['submit'])){
  require('connect.php');
  echo "<br><br>";
   if (empty($_POST["name"])) {
               $NameErr = "Name is required";
            }else {
               $Name = $_POST["name"];
            }
  if(empty($_POST["email"])){
  	$EmailErr="email is required";
  }
  else{
  	$Email=$_POST["email"];
  }
 if(empty($_POST['pass'])){
 	$passwErr="password is required";
 }
 else{
 	$passw=$_POST["pass"];
 }
 if(empty ($_POST['cpass'])){

 	$cpasswErr="password is required";
 }
 else{
 	$cpassw=$_POST["cpass"];
 }
   if(empty( $_POST['num'])){
 	$phoneErr="number is required";
 }
 else{
 	$phone=$_POST["num"];
 }
  $Doj=$_POST['doj'];
   if(isset($_POST['sel']))
    {
      $branches=implode(', ',$_POST['sel']);
    }
     $Gender=$_POST['gen'];
    
  $val=mysqli_query($conn,"create table practise_tbl(Id INT NOT NULL AUTO_INCREMENT,name varchar(40) NOT NULL,email varchar(40) NOT NULL,password varchar(20),confirm_pass varchar(20),phone varchar(20),doj DATE, gender varchar(10),PRIMARY KEY(Id))");

    if(!$val){
    echo "counld'nt create table  ".mysqli_error($conn)."<br><br>";
  }
    else{
    echo "Table created successfully"."<br><br>";
  }
 if($Name !='' && $Email !='' && $passw !='' && $cpassw!='' && $phone!=''){
  $value=mysqli_query($conn,"insert into practise_tbl(name,email,password,confirm_pass,phone,doj,gender)VALUES('$Name','$Email','$passw','$cpassw','$phone','$Doj','$Gender')");
if(!$value){
    echo"Value not inserted :".mysqli_error($conn)."<br><br>";
  }
else{
    echo "Value inserted successfully"."<br><br>";
  }
}
$sql=mysqli_query($conn, "select  Id ,name,email,password,confirm_pass,phone,doj,gender from practise_tbl");
if(!$sql){
	die('could not fetch data'.mysqli_error($conn));
}
 else
      {
        ?>
        <table>
        <tr>
            <th>Sl No.</th>
          <th> name</th>
          <th>Email</th>
          <th>Password</th>
          <th>confirm_pass</th>
          <th>phone</th>
          <th>DOB</th>
          <th>gender</th>
          
          </tr>
       <?php
       $i=1;
        while($row=mysqli_fetch_object($sql))
        {
      ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row->name; ?></td>
          <td><?php echo $row->email; ?></td>
          <td><?php echo $row->password; ?></td>
            <td><?php echo $row->confirm_pass; ?></td>
             <td><?php echo $row->phone; ?></td>
          <td><?php echo $row->doj; ?></td>
           <td><?php echo $row->gender; ?></td>
        
        </tr>
       <?php 
       $i++; 
        } 
      ?>
       </table>
       <?php
   }
   ?>

}

?>

<div id="col">
<form method="POST">

  <label>Name:</label>
  <input type="text" name="name" id="name">
  <span class="error">* <?php echo "$NameErr";?></span><br><br>
  <label>Email:</label>
  <input type="email" name="email" id="email">
  <span class="error">* <?php echo "$EmailErr";?></span><br><br>
  <label>Password:</label>
  <input type="password" name="pass" id="pass">
  <span class="error">* <?php echo "$passwErr";?></span><br><br>
  <label>confirm password:</label>
  <input type="password" name="cpass" id="cpass">
  <span class="error">* <?php echo "$cpasswErr";?></span><br><br>
  <label>phone no:</label>
  <input type="number" name="num" id="num">
  <span class="error">* <?php echo "$phoneErr";?></span><br><br>
  <label>Doj:</label>
  <input type="date" name="doj" id="doj"><br><br>
  <label>branches:<label>
    <select name="sel[]" multiple> 
    <option  value="cse">cse</option>
    <option value="ece">ece</option>
    <option value="mech">mech</option>
    <option value="eee">eee</option>
    <option value="it">it</option>
    <option value="biotech">biotech</option>
    
  </select><br><br>
  <label>Gender: </label>
    <input type="radio" name="gen" value="Male">Male
    <input type="radio" name="gen" value="Female">Female
    <input type="radio" name="gen" value="Others">Transgender<br><br>

    <input type="submit" name="submit" value="submit">
  </form>
</div>
</body>
</html>