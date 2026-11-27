<?php
function get_Field($con,$f_type,$f_name,$f_id,$field_id){ 
if($f_type==1){


$html="<input type='text' name='$f_name' id='$f_id' class='form-control $f_id' required>";
}?>

<?php 
if($f_type==3){
$html="<textarea name='$f_name' id='$f_id' class='form-control $f_id' required></textarea>";
}
?>

<?php 
if($f_type==6){

$html="<input type='file' name='$f_name' id='$f_id' class='form-control $f_id' required>";
}
?>

<?php 
if($f_type==7){
$html="<input type='date' name='$f_name' id='$f_id' class='form-control $f_id' required>";
}
?>

<?php 
if($f_type==8){
$html="<input type='number' name='$f_name' id='$f_id' class='form-control $f_id' required>";
}
?>

<?php 
if($f_type==2){
$html="";
$html.="<select name='$f_name' id='$f_id' class='form-control $f_id' required>";
$html.="<option value=''>---Select---</option>";

$sql_select=mysqli_query($con,"SELECT * FROM mstr_select_field WHERE field_id='$field_id'");
while ($row_select=mysqli_fetch_object($sql_select)) {


$html.="<option value='$row_select->optn_value'>$row_select->optn</option>";

}
$html.="</select>";

}?>
<?php
if($f_type==4){
$html="";
$sql_che=mysqli_query($con,"SELECT * FROM mstr_che_field WHERE field_id='$field_id'");
$sl=1;
while ($row_che=mysqli_fetch_object($sql_che)) {
if($sl==1){

$html.="<br>";
}
$html.="<input type='checkbox' name='$f_name' id='$f_id' value='$row_che->coptn_value' required>
<label>$row_che->c_optn</label>&nbsp;&nbsp;&nbsp;&nbsp;";
$sl++;}
}
?>
<?php 
if($f_type==5){
$html="";
$sql_rdo=mysqli_query($con,"SELECT * FROM mstr_rdo_field WHERE field_id='$field_id'");
$sl1=1;
while ($row_rdo=mysqli_fetch_object($sql_rdo)) {
if($sl1==1){
$html.="<br>";
}
$html.="<input type='radio' name='$f_name' id='$f_id$sl1' value='$row_rdo->roptn_value' required>
<label>$row_rdo->r_optn</label>&nbsp;&nbsp;&nbsp;&nbsp;";
$sl1++;}
}
return $html;
}



function edit_get_Field($con,$f_type,$f_name,$f_id,$field_id,$edt){
$sql_edit=mysqli_query($con,"SELECT * FROM mstr_field_value WHERE field_id='$field_id' AND entry_id='$edt'");
if(mysqli_num_rows($sql_edit)>0){
	$row_edit=mysqli_fetch_object($sql_edit);
	$field_val=$row_edit->field_value;
}else{
	$field_val="";
}


if($f_type==1){


$html="<input type='text' name='$f_name' id='$f_id' class='form-control $f_id' value='$field_val' required>";
}?>

<?php 
if($f_type==3){
$html="<textarea name='$f_name' id='$f_id' class='form-control $f_id' required>$field_val</textarea>";
}
?>

<?php 
if($f_type==6){

$html="<input type='file' name='$f_name' id='$f_id' class='form-control $f_id' required>";
}
?>

<?php 
if($f_type==7){
$html="<input type='date' name='$f_name' id='$f_id' class='form-control $f_id' value='$field_val' required>";
}
?>

<?php 
if($f_type==8){
$html="<input type='number' name='$f_name' id='$f_id' class='form-control $f_id' value='$field_val' required>";
}
?>

<?php 
if($f_type==2){
$html="";
$html.="<select name='$f_name' id='$f_id' class='form-control $f_id' required>";
$html.="<option value=''>---Select---</option>";

$sql_select=mysqli_query($con,"SELECT * FROM mstr_select_field WHERE field_id='$field_id'");
while ($row_select=mysqli_fetch_object($sql_select)) {
if($row_select->optn_value==$field_val){
	$cond="selected";
}else{
	$cond="";
}

$html.="<option value='$row_select->optn_value' $cond>$row_select->optn</option>";

}
$html.="</select>";

}?>
<?php
if($f_type==4){
$html="";
$sql_che=mysqli_query($con,"SELECT * FROM mstr_che_field WHERE field_id='$field_id'");
$sl=1;
while ($row_che=mysqli_fetch_object($sql_che)) {
if($row_select->coptn_value==$field_val){
	$cond1="checked";
}else{
	$cond1="";
}
if($sl==1){

$html.="<br>";
}
$html.="<input type='checkbox' name='$f_name' id='$f_id' value='$row_che->coptn_value' $cond1 required>
<label>$row_che->c_optn</label>&nbsp;&nbsp;&nbsp;&nbsp;";
$sl++;}
}
?>
<?php 
if($f_type==5){
$html="";
$sql_rdo=mysqli_query($con,"SELECT * FROM mstr_rdo_field WHERE field_id='$field_id'");
$sl1=1;
while ($row_rdo=mysqli_fetch_object($sql_rdo)) {
if($row_select->coptn_value==$field_val){
	$cond2="checked";
}else{
	$cond2="";
}
if($sl1==1){
$html.="<br>";
}
$html.="<input type='radio' name='$f_name' id='$f_id$sl1' value='$row_rdo->roptn_value' $cond2 required>
<label>$row_rdo->r_optn</label>&nbsp;&nbsp;&nbsp;&nbsp;";
$sl1++;}
}
return $html;
}
?>