<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Personal Information Form</title>

<style>

body{
font-family:Arial;
background:#f1f5f9;
padding:30px;
}

.container{
max-width:900px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px #ccc;
}

.menu{
text-align:right;
margin-bottom:20px;
}

.menu a{
text-decoration:none;
background:#2563eb;
color:white;
padding:10px;
border-radius:5px;
margin-left:5px;
}

input,textarea{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;
box-sizing:border-box;
}

button{
width:100%;
padding:10px;
background:#2563eb;
color:white;
border:none;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table,th,td{
border:1px solid #ddd;
}

th,td{
padding:10px;
}

th{
background:#2563eb;
color:white;
}

.error{
color:red;
font-size:14px;
}

</style>

</head>

<body>

<div class="container">

<div class="menu">
<a href="index.php?papar=session">Session</a>
<a href="index.php?papar=cookies">Cookies</a>
<a href="index.php?papar=mysql">MySQL</a>
</div>

<h2 align="center">Personal Information Form</h2>

<form action="process.php" method="POST">

<label>Name</label>
<input type="text"
name="name"
value="<?= htmlspecialchars($data['name'] ?? '') ?>">

<?php if(isset($errors['name'])): ?>
<p class="error"><?= $errors['name'] ?></p>
<?php endif; ?>

<label>Email</label>
<input type="email"
name="email"
value="<?= htmlspecialchars($data['email'] ?? '') ?>">

<?php if(isset($errors['email'])): ?>
<p class="error"><?= $errors['email'] ?></p>
<?php endif; ?>

<label>Phone Number</label>
<input type="text"
name="phone"
value="<?= htmlspecialchars($data['phone'] ?? '') ?>">

<?php if(isset($errors['phone'])): ?>
<p class="error"><?= $errors['phone'] ?></p>
<?php endif; ?>

<label>Message</label>
<textarea name="message"><?= htmlspecialchars($data['message'] ?? '') ?></textarea>

<?php if(isset($errors['message'])): ?>
<p class="error"><?= $errors['message'] ?></p>
<?php endif; ?>

<button type="submit">
Save Information
</button>

</form>

<?php if($papar != 'mysql'): ?>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Message</th>
</tr>

<tr>
<td><?= htmlspecialchars($data['name'] ?? '') ?></td>
<td><?= htmlspecialchars($data['email'] ?? '') ?></td>
<td><?= htmlspecialchars($data['phone'] ?? '') ?></td>
<td><?= htmlspecialchars($data['message'] ?? '') ?></td>
</tr>

</table>

<?php endif; ?>

<?php if($papar == 'mysql' && !empty($records)): ?>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Message</th>
</tr>

<?php foreach($records as $row): ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['message']) ?></td>
</tr>

<?php endforeach; ?>

</table>

<?php endif; ?>

</div>

</body>
</html>