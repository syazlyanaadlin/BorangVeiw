<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="index.php?papar=session"
               class="btn btn-success">
                Session
            </a>

            <a href="index.php?papar=cookies"
               class="btn btn-warning">
                Cookies
            </a>

            <a href="index.php?papar=mysql"
               class="btn btn-info">
                MySQL
            </a>

        </div>

        <h2 class="text-center mb-4">
            Personal Information Form
        </h2>

        <form action="process.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($data['name'] ?? '') ?>">

                <?php if(isset($errors['name'])): ?>
                    <small class="text-danger">
                        <?= $errors['name'] ?>
                    </small>
                <?php endif; ?>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($data['email'] ?? '') ?>">

                <?php if(isset($errors['email'])): ?>
                    <small class="text-danger">
                        <?= $errors['email'] ?>
                    </small>
                <?php endif; ?>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($data['phone'] ?? '') ?>">

                <?php if(isset($errors['phone'])): ?>
                    <small class="text-danger">
                        <?= $errors['phone'] ?>
                    </small>
                <?php endif; ?>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Message
                </label>

                <textarea
                    name="message"
                    class="form-control"
                    rows="4"><?= htmlspecialchars($data['message'] ?? '') ?></textarea>

                <?php if(isset($errors['message'])): ?>
                    <small class="text-danger">
                        <?= $errors['message'] ?>
                    </small>
                <?php endif; ?>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">
                Save Information
            </button>

        </form>

        <?php if($papar != 'mysql'): ?>

            <h4 class="mt-5 mb-3">
                Stored Information
            </h4>

            <table class="table table-bordered table-striped">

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

            <h4 class="mt-5 mb-3">
                MySQL Records
            </h4>

            <table class="table table-bordered table-hover">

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

</div>

</body>
</html>