

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <div class="form-box">

        <h1>

            <?= isset($medicine) ? 'Edit Medicine' : 'Add Medicine' ?>

        </h1>

        <?php include 'views/partials/alerts.php'; ?>

        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-group">

                <label>Medicine Name</label>

                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($medicine['name'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Category</label>

                <select name="category_id">

                    <?php foreach($categories as $category): ?>

                        <option
                            value="<?= $category['id'] ?>"

                            <?php
                            if(
                                isset($medicine) &&
                                $medicine['category_id'] == $category['id']
                            ){
                                echo 'selected';
                            }
                            ?>
                        >

                            <?= htmlspecialchars($category['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Vendor Name</label>

                <input
                    type="text"
                    name="vendor_name"
                    value="<?= htmlspecialchars($medicine['vendor_name'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Price</label>

                <input
                    type="number"
                    step="0.01"
                    name="price"
                    value="<?= htmlspecialchars($medicine['price'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Stock</label>

                <input
                    type="number"
                    name="availability"
                    value="<?= htmlspecialchars($medicine['availability'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Description</label>

                <textarea
                    name="description"
                ><?= htmlspecialchars($medicine['description'] ?? '') ?></textarea>

            </div>

            <div class="form-group">

                <label>Medicine Image</label>

                <input
                    type="file"
                    name="image"
                >

            </div>

            <?php if(
                isset($medicine) &&
                !empty($medicine['image_path'])
            ): ?>

                <div class="preview-image">

                    <img
                        src="uploads/medicines/<?= htmlspecialchars($medicine['image_path']) ?>"
                        width="120"
                    >

                </div>

            <?php endif; ?>

            <button
                type="submit"
                class="btn"
            >

                <?= isset($medicine) ? 'Update Medicine' : 'Add Medicine' ?>

            </button>

        </form>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>