

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>All Customers</h1>

    <table class="table">

        <tr>

            <th>ID</th>

            <th>Name</th>

            <th>Email</th>

            <th>Phone</th>

            <th>Action</th>

        </tr>

        <?php foreach($customers as $customer): ?>

            <tr>

                <td>

                    <?= $customer['id'] ?>

                </td>

                <td>

                    <?= htmlspecialchars($customer['name']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($customer['email']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($customer['phone']) ?>

                </td>

                <td>

                    <a
                        href="index.php?page=customers&delete=<?= $customer['id'] ?>"
                        class="delete-btn"
                    >
                        Delete
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php include 'views/partials/footer.php'; ?>