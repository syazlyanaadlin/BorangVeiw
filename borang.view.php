
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Personal Information Form</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ccc;
        }

        h1, h2 {
            text-align: center;
            color: #1e293b;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            margin-top: 15px;
            padding: 12px;
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .view-button {
            background: #15803d;
        }

        .view-button:hover {
            background: #166534;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Personal Information Form</h1>


    <!-- MESSAGE -->

    <?php if ($message !== ""): ?>

        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <!-- FORM -->

    <form action="index.php" method="POST">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($data["name"] ?? "") ?>"
            required
        >


        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($data["email"] ?? "") ?>"
            required
        >


        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($data["phone"] ?? "") ?>"
            required
        >


        <label>Message</label>

        <textarea
            name="message"
            required
        ><?= htmlspecialchars($data["message"] ?? "") ?></textarea>


        <label>Storage Method</label>

        <select name="storage">

            <option
                value="session"
                <?= $mode === "session" ? "selected" : "" ?>
            >
                Session
            </option>

            <option
                value="cookies"
                <?= $mode === "cookies" ? "selected" : "" ?>
            >
                Cookies
            </option>

            <option
                value="mysql"
                <?= $mode === "mysql" ? "selected" : "" ?>
            >
                MySQL
            </option>

        </select>


        <!-- SAVE BUTTON -->

        <button
            type="submit"
            name="action"
            value="save"
        >
            Save Information
        </button>


        <!-- VIEW MYSQL BUTTON -->

        <button
            type="submit"
            name="action"
            value="view"
            class="view-button"
            formnovalidate
        >
            View MySQL Data
        </button>

    </form>


    <!-- SESSION / COOKIES OUTPUT -->

    <?php if ($mode !== "mysql" && !empty($data)): ?>

        <h2>Stored Information</h2>

        <p>
            <strong>Name:</strong>
            <?= htmlspecialchars($data["name"] ?? "") ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($data["email"] ?? "") ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?= htmlspecialchars($data["phone"] ?? "") ?>
        </p>

        <p>
            <strong>Message:</strong>
            <?= htmlspecialchars($data["message"] ?? "") ?>
        </p>

    <?php endif; ?>


    <!-- MYSQL OUTPUT -->

    <?php if ($mode === "mysql"): ?>

        <h2>MySQL Records</h2>

        <?php if (!empty($records)): ?>

            <div class="table-container">

                <table>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>

                    <?php foreach ($records as $record): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($record["id"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($record["name"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($record["email"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($record["phone"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($record["message"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($record["date"]) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </table>

            </div>

        <?php else: ?>

            <p>No data found in MySQL.</p>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
