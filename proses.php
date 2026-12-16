
<?php

session_start();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if($name == '')
{
    $errors['name'] = "Name is required";
}

if($email == '')
{
    $errors['email'] = "Email is required";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    $errors['email'] = "Invalid Email Format";
}

if($phone == '')
{
    $errors['phone'] = "Phone Number is required";
}

if($message == '')
{
    $errors['message'] = "Message is required";
}

if(!empty($errors))
{
    $_SESSION['errors'] = $errors;

    header("Location: index.php");
    $_SESSION['old'] = $_POST;
    exit();
}

/* SESSION */

$_SESSION['name'] = $name;
$_SESSION['email'] = $email;
$_SESSION['phone'] = $phone;
$_SESSION['message'] = $message;

/* COOKIES */

$cookie_time = time() + 120;

setcookie("name", $name, $cookie_time, "/");
setcookie("email", $email, $cookie_time, "/");
setcookie("phone", $phone, $cookie_time, "/");
setcookie("message", $message, $cookie_time, "/");

/* MYSQL */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borangview"
);

if(!$conn)
{
    die(mysqli_connect_error());
}

$sql = "
INSERT INTO maklumat
(id, name, email, phone, message)
VALUES
(1, ?, ?, ?, ?)
ON DUPLICATE KEY UPDATE
name = VALUES(name),
email = VALUES(email),
phone = VALUES(phone),
message = VALUES(message)
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $name,
    $email,
    $phone,
    $message
);
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: index.php?papar=cookies");
exit();

?>
