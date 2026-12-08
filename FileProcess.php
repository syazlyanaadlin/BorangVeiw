<?php

// =====================================
// DATABASE CONNECTION
// =====================================

function connectDatabase()
{
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "borang_db";

    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    return $pdo;
}


// =====================================
// SAVE DATA INTO MYSQL
// =====================================

function saveToMySQL($data)
{
    $pdo = connectDatabase();

    $sql = "
        INSERT INTO information
        (name, email, phone, message, `date`)
        VALUES
        (:name, :email, :phone, :message, :date)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $data["name"],
        ":email" => $data["email"],
        ":phone" => $data["phone"],
        ":message" => $data["message"],
        ":date" => date("Y-m-d")
    ]);
}


// =====================================
// GET DATA FROM MYSQL
// =====================================

function getMySQLData()
{
    $pdo = connectDatabase();

    $sql = "
        SELECT *
        FROM information
        ORDER BY id DESC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// =====================================
// PROCESS FORM
// =====================================

function processForm()
{
    $mode = $_POST["storage"] ?? "session";
    $action = $_POST["action"] ?? "";

    $message = "";
    $data = [];
    $records = [];

    // Check storage method
    if (!in_array($mode, ["session", "cookies", "mysql"])) {
        $mode = "session";
    }

    // =====================================
    // SAVE INFORMATION
    // =====================================

    if ($action === "save") {

        $data = [
            "name" => trim($_POST["name"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "message" => trim($_POST["message"] ?? "")
        ];

        if (
            $data["name"] !== "" &&
            $data["email"] !== "" &&
            $data["phone"] !== "" &&
            $data["message"] !== ""
        ) {

            // SESSION
            if ($mode === "session") {

                $_SESSION["form_data"] = $data;

                $message = "Data berjaya disimpan menggunakan Session.";
            }

            // COOKIES
            elseif ($mode === "cookies") {

                setcookie(
                    "form_data",
                    json_encode($data),
                    [
                        "expires" => time() + (86400 * 7),
                        "path" => "/",
                        "samesite" => "Lax"
                    ]
                );

                $_COOKIE["form_data"] = json_encode($data);

                $message = "Data berjaya disimpan menggunakan Cookies.";
            }

            // MYSQL
            elseif ($mode === "mysql") {

                try {

                    saveToMySQL($data);

                    $message = "Data berjaya disimpan dalam MySQL.";

                } catch (PDOException $e) {

                    $message = "Ralat MySQL: " . $e->getMessage();
                }
            }

        } else {

            $message = "Sila isi semua maklumat.";
        }
    }


    // =====================================
    // RETRIEVE SESSION DATA
    // =====================================

    if ($mode === "session") {

        $data = $_SESSION["form_data"] ?? [];
    }


    // =====================================
    // RETRIEVE COOKIES DATA
    // =====================================

    elseif ($mode === "cookies") {

        if (isset($_COOKIE["form_data"])) {

            $cookieData = json_decode(
                $_COOKIE["form_data"],
                true
            );

            if (is_array($cookieData)) {
                $data = $cookieData;
            }
        }
    }


    // =====================================
    // RETRIEVE MYSQL DATA
    // =====================================

    elseif ($mode === "mysql") {

        try {

            $records = getMySQLData();

        } catch (PDOException $e) {

            $message = "Ralat MySQL: " . $e->getMessage();
        }
    }


    // Return result to index.php
    return [
        "mode" => $mode,
        "data" => $data,
        "records" => $records,
        "message" => $message
    ];
}

?>