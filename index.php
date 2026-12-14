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

    $records = [];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM maklumat ORDER BY id DESC"
    );

    while($row = mysqli_fetch_assoc($result))
    {
        $records[] = $row;
    }

    mysqli_close($conn);
}

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

if(isset($_SESSION['old_data']))
{
    $data = $_SESSION['old_data'];
    unset($_SESSION['old_data']);
}

require 'borang.view.php';

?>