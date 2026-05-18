
<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <div class="form-box">

        <h1>

            <?= isset($category) ? 'Edit Category' : 'Add Category' ?>

        </h1>

        <?php include 'views/partials/alerts.php'; ?>

        <form method="POST">

            <div class="form-group">

                <label>Category Name</label>

                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($category['name'] ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label>Category Type</label>

                <select name="category_type">

                    <option
                        value="liquid"

                        <?php
                        if(
                            isset($category) &&
                            $category['category_type'] === 'liquid'
                        ){
                            echo 'selected';
                        }
                        ?>
                    >
                        Liquid
                    </option>

                    <option
                        value="solid"

                        <?php
                        if(
                            isset($category) &&
                            $category['category_type'] === 'solid'
                        ){
                            echo 'selected';
                        }
                        ?>
                    >
                        Solid
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="btn"
            >

                <?= isset($category) ? 'Update Category' : 'Add Category' ?>

            </button>

        </form>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>