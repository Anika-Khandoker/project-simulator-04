

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>Invoice</h1>

    <table class="table">

        <tr>

            <th>Medicine</th>

            <th>Quantity</th>

            <th>Unit Price</th>

            <th>Total</th>

        </tr>

        <?php

        $grandTotal = 0;

        foreach($cartItems as $item):

            $subtotal =
                $item['price'] *
                $item['quantity'];

            $grandTotal += $subtotal;

        ?>

            <tr>

                <td>

                    <?= htmlspecialchars($item['name']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($item['quantity']) ?>

                </td>

                <td>

                    ৳<?= htmlspecialchars($item['price']) ?>

                </td>

                <td>

                    ৳<?= $subtotal ?>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <div class="invoice-total">

        <h2>

            Grand Total:
            ৳<?= $grandTotal ?>

        </h2>

    </div>

    <div class="invoice-buttons">

        <a
            href="index.php?page=cart"
            class="delete-btn"
        >
            Cancel
        </a>

        <a
            href="index.php?page=payment"
            class="btn"
        >
            Confirm Purchase
        </a>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>