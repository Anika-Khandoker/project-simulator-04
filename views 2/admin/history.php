

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Purchase History</h1>

    <table class="table">

        <tr>

            <th>Customer</th>

            <th>Total Amount</th>

            <th>Address</th>

            <th>Payment Method</th>

            <th>Status</th>

        </tr>

        <?php foreach($history as $item): ?>

            <tr>

                <td>

                    <?= htmlspecialchars($item['name']) ?>

                </td>

                <td>

                    ৳<?= htmlspecialchars($item['total_amount']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($item['shipping_address']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($item['payment_method']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($item['status']) ?>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php include 'views/partials/footer.php'; ?>