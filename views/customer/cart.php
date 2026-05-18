
<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h1>My Cart</h1>

    <?php if(empty($cartItems)): ?>

        <p>Your cart is empty.</p>

    <?php else: ?>

        <table class="table">

            <tr>

                <th>Medicine</th>

                <th>Vendor</th>

                <th>Price</th>

                <th>Quantity</th>

                <th>Subtotal</th>

                <th>Action</th>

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

                        <?= htmlspecialchars($item['vendor_name']) ?>

                    </td>

                    <td>

                        ৳<?= htmlspecialchars($item['price']) ?>

                    </td>

                    <td>

                        <form
                            method="POST"
                            action="index.php?page=update-cart"
                        >

                            <input
                                type="hidden"
                                name="cart_id"
                                value="<?= $item['id'] ?>"
                            >

                            <input
                                type="number"
                                name="quantity"
                                value="<?= $item['quantity'] ?>"
                                min="1"
                            >

                            <button
                                type="submit"
                                class="btn"
                            >
                                Update
                            </button>

                        </form>

                    </td>

                    <td>

                        ৳<?= $subtotal ?>

                    </td>

                    <td>

                        <a
                            href="index.php?page=remove-cart&id=<?= $item['id'] ?>"
                            class="delete-btn"
                        >
                            Remove
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <div class="total-box">

            <h2>

                Grand Total:
                ৳<?= $grandTotal ?>

            </h2>

        </div>

        <a
            href="index.php?page=checkout"
            class="btn"
        >
            Proceed To Checkout
        </a>

    <?php endif; ?>

</div>

<?php include 'views/partials/footer.php'; ?>