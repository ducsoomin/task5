<?php
if (isset($_POST["ip"]) && !empty($_POST["ip"])) {
    $ip = $_POST["ip"];
    // Giả lập filter chặn khoảng trắng
    $ip = str_replace(" ", "", $ip);
    $cmd = "ping -c 3 " . $ip;
    echo "<pre>" . shell_exec($cmd) . "</pre>";
}
?>

<h2>Space Bypass Injection</h2>
<form method="POST">
    <label>Enter IP: </label>
    <input type="text" name="ip" placeholder="127.0.0.1">
    <button type="submit">Ping</button>
</form>
