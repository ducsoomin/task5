<?php
if (isset($_POST["ip"]) && !empty($_POST["ip"])) {
    $ip = $_POST["ip"];
    $cmd = "ping -c 3 " . $ip;
    shell_exec($cmd); // Out-Of-Band, attacker sẽ check DNS/HTTP server ngoài
    echo "Ping request sent. (Check your OOB listener)";
}
?>

<h2>Blind OOB Injection</h2>
<form method="POST">
    <label>Enter IP: </label>
    <input type="text" name="ip" placeholder="127.0.0.1">
    <button type="submit">Ping</button>
</form>
