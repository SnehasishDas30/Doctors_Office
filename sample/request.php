<?php
$password = "123456";
$hassed_password = password_hash($password, PASSWORD_DEFAULT);
echo "" . $hassed_password . "";

echo "<br>";

$userenterd = "1234567";
$decoded_password = password_verify($userenterd, $hassed_password);
echo "" . $decoded_password . "";

?>