<?php
if (isset($_POST["input"]) && !empty($_POST["input"])) {
    $input = $_POST["input"];
    $cmd = "echo " . $input;
    echo "<pre>" . shell_exec($cmd) . "</pre>";
}
?>

<h2>Newline Injection</h2>
<form method="POST">
    <label>Enter Input: </label>
    <input type="text" name="input" placeholder="test">
    <button type="submit">Run</button>
</form>
