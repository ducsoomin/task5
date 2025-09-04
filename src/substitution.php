<?php
if (isset($_POST["ip"]) && !empty($_POST["ip"])) {
    $ip = $_POST["ip"];
    $cmd = "ping -c 3 " . $ip;
    echo "<pre>" . shell_exec($cmd) . "</pre>";
}
?>

<h2>Command Substitution Injection</h2>
<form method="POST">
    <label>Enter IP: </label>
    <input type="text" name="ip" placeholder="127.0.0.1">
    <button type="submit">Ping</button>
</form>
