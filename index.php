<?php

session_start();

$papar = $_GET['papar'] ?? 'session';

$data = [
    'name' => $_SESSION['name'] ?? '',
    'email' => $_SESSION['email'] ?? '',
    'phone' => $_SESSION['phone'] ?? '',
    'message' => $_SESSION['message'] ?? ''
];

if ($papar == 'cookies')
{
    $data = [
        'name' => $_COOKIE['name'] ?? '',
        'email' => $_COOKIE['email'] ?? '',
        'phone' => $_COOKIE['phone'] ?? '',
        'message' => $_COOKIE['message'] ?? ''
    ];
}
elseif ($papar == 'mysql')
{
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

$result = mysqli_query(
    $conn,
    "SELECT * FROM maklumat WHERE id = 1"
);

if($row = mysqli_fetch_assoc($result))
{
    $data = $row;
}

    mysqli_close($conn);
}

$errors = $_SESSION['errors'] ?? [];
if(isset($_SESSION['old']))
{
    $data = $_SESSION['old'];
    unset($_SESSION['old']);
}
unset($_SESSION['errors']);

require 'borang.view.php';

?>