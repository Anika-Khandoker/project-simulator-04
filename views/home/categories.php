

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <h2>Medicine Categories</h2>

    <div class="category-grid">

        <?php foreach($categories as $category): ?>

            <div class="category-card">

                <h3>

                    <?= htmlspecialchars($category['name']) ?>

                </h3>

                <p>

                    Type:
                    <?= htmlspecialchars($category['category_type']) ?>

                </p>

                <a
                    href="index.php?page=home&category=<?= $category['id'] ?>"
                    class="btn"
                >
                    View Medicines
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>