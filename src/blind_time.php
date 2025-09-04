<?php
if (isset($_POST["ip"]) && !empty($_POST["ip"])) {
    $ip = $_POST["ip"];
    $cmd = "ping -c 3 " . $ip;
    shell_exec($cmd); // không in ra, để giả lập blind
    echo "Ping request sent. (Check delay)";
}
?>

<h2>Blind Time-based Injection</h2>
<form method="POST">
    <label>Enter IP: </label>
    <input type="text" name="ip" placeholder="127.0.0.1">
    <button type="submit">Ping</button>
</form>
