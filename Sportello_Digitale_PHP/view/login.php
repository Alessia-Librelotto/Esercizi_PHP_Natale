<?php include '../script/login_code.php'; ?>
<form method="post">
User <input name="user"><br>
Pass <input type="password" name="pass"><br>
<button>Login</button>
</form>
<p><?=htmlspecialchars($msg)?></p>
