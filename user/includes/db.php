<?php
$db = new mysqli("localhost","root","","tms");
if($db->connect_error)
{
    echo "connection not establish";
}

?>