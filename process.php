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

    $_SESSION['old_data'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'message' => $message
    ];

    header("Location: index.php");
    exit();
}

/* SESSION */

$_SESSION['name'] = $name;
$_SESSION['email'] = $email;
$_SESSION['phone'] = $phone;
$_SESSION['message'] = $message;

/* COOKIES */

$cookie_time = time() + 60;

setcookie("name",$name,$cookie_time,"/");
setcookie("email",$email,$cookie_time,"/");
setcookie("phone",$phone,$cookie_time,"/");
setcookie("message",$message,$cookie_time,"/");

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

$check = mysqli_prepare(
    $conn,
    "SELECT id FROM maklumat WHERE email=?"
);

mysqli_stmt_bind_param(
    $check,
    "s",
    $email
);

mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if(mysqli_num_rows($result) > 0)
{
    $sql = "
    UPDATE maklumat
    SET
        name=?,
        phone=?,
        message=?
    WHERE email=?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $phone,
        $message,
        $email
    );
}
else
{
    $sql = "
    INSERT INTO maklumat
    (
      name,
      email,
      phone,
      message
    )
    VALUES
    (
      ?,
      ?,
      ?,
      ?
    )
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $phone,
        $message
    );
}

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: index.php?papar=session");
exit();

?>