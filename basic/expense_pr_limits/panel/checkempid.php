<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_nm'])) {

  $nm = $_POST['s_nm'];

  $sql = "SELECT * from hr_assign_department where empname_id='$nm' and status='1'";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0)
  {
    $row = mysqli_fetch_object($res);
    $empcode=$row->emp_cre_id;
  }else{
    $empcode="NA";
  }
//############################  empdepthd ##############
  $res = mysqli_query($con, "SELECT dept_head from mstr_emp_type where `emp_id`='$nm' and status='1'");
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
    $sql=mysqli_query($con, "SELECT fullname from mstr_emp where id='$row->dept_head'  and status='1'");
    $data=mysqli_fetch_object($sql);
    $empdepthd= $data->fullname;   
  }else{
    $empdepthd="NA";
  }

///################################### empprjcord ##########
  $res = mysqli_query($con, "SELECT prj_co from mstr_emp_type where `emp_id`='$nm' and status='1'");
  if(mysqli_num_rows($res) > 0) 
  {
     $row = mysqli_fetch_object($res);

     if($row->prj_co!=0){

      $sql=mysqli_query($con, "SELECT fullname from mstr_emp where id='$row->prj_co'  and status='1'");
      $data=mysqli_fetch_object($sql);    
      $empprjcord=$data->fullname;
     }else
     {
       $empprjcord="NA";
     }
  }else{
    $empprjcord="NA";
  }
  //#####################################  emptype ########
  $res = mysqli_query($con, "SELECT emp_type from mstr_emp_type where `emp_id`='$nm'  and status='1'");

  if(mysqli_num_rows($res) > 0) 
  {
     $row = mysqli_fetch_object($res);
     $row->emp_type;
     if($row->emp_type=='0')
     {
       $emptype="Site Employee";
     }else{
      $emptype="Office Employee";
     }  
  }else{
    $emptype="NA";
  }
  // ALL data echo and send 
    echo $empcode.'*'.$empdepthd.'*'.$emptype.'*'.$empprjcord;
}  ?>