<?php
if (isset($_POST["ip"]) && !empty($_POST["ip"])) {
    $ip = $_POST["ip"];

    // Không in ra kết quả ping => không thấy output tại client
    // Chỉ thực hiện truy vấn network ra ngoài => bắt buộc dùng DNS/HTTP Collaborator check
    $cmd = "ping -c 1 " . $ip . " > /dev/null 2>&1 &";
    shell_exec($cmd);

    echo "✅ Request sent! (You will only see result via Collaborator/DNS log)";
}
?>

<h2>Blind OOB Injection (Collaborator required)</h2>
<form method="POST">
    <label>Enter IP or Hostname: </label>
    <input type="text" name="ip" placeholder="your-collaborator-id.oastify.com">
    <button type="submit">Send</button>
</form>
