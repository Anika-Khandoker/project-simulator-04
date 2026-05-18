

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h2>All Medicines</h2>

    <div class="medicine-grid">

        <?php foreach($medicines as $medicine): ?>

            <div class="medicine-card">

                <?php if(!empty($medicine['image_path'])): ?>

                    <img
                        src="uploads/medicines/<?= htmlspecialchars($medicine['image_path']) ?>"
                        class="medicine-image"
                    >

                <?php endif; ?>

                <h3>

                    <?= htmlspecialchars($medicine['name']) ?>

                </h3>

                <p>

                    Vendor:
                    <?= htmlspecialchars($medicine['vendor_name']) ?>

                </p>

                <p>

                    Category:
                    <?= htmlspecialchars($medicine['category_name']) ?>

                </p>

                <p>

                    Price:
                    ৳<?= htmlspecialchars($medicine['price']) ?>

                </p>

                <p>

                    Stock:
                    <?= htmlspecialchars($medicine['availability']) ?>

                </p>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>