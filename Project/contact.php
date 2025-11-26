<?php
if(isset($_POST['message'])){
    $msg = $_POST['message'];
    mail("youremail@domain.com", "New Contact Message", $msg);
    echo "Message sent!";
}
?>
