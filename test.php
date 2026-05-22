<?php
function message($msg) {
echo " $msg!";
}
message("bonjour azer"); // Affiche "Bonjour!”
$speed=200;
$brand="toyota";
function update ($v1,&$v2){
    $v1=300;
    $v2="GMC";

}
update($speed,$brand); 

echo"<br> Speed =$speed";
echo"<br> Brand $brand <br>";

$nmbr1=-5;
echo abs($nmbr1);
echo"<br>";
$nmbr2=25;;
echo sqrt($nmbr2);
echo"<br>";
var_dump(checkdate(2,29,2024));
echo"<br>";
echo date("d/m/y");
echo"<br>";
echo time();
echo"<br>";


?>
