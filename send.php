<?php include "link.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>DropFile</title>
<style>
body{font-family:Arial;background:#f2f2f2;display:flex;justify-content:center;align-items:center;height:100vh;margin:0}
.wrap{background:#fff;padding:40px;width:350px;border-radius:14px;box-shadow:0 0 18px rgba(0,0,0,0.1);text-align:center}
input[type=file]{padding:12px;width:100%;border:1px solid #ccc;border-radius:8px;margin-bottom:18px}
.btn{background:#2b6bf6;color:#fff;border:0;padding:12px;width:100%;border-radius:8px;font-size:16px;cursor:pointer}
.msg{margin-top:18px;font-size:15px}
</style>
</head>
<body>
<div class="wrap">
<form action="save.php" method="post" enctype="multipart/form-data">
<h2>Upload File</h2>
<input type="file" name="f">
<button class="btn">Upload</button>
</form>
</div>
</body>
</html>
