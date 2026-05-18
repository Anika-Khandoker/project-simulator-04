

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <div class="form-box">

        <h2>Login</h2>

        <?php include 'views/partials/alerts.php'; ?>

        <form method="POST">

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required
                >

            </div>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="remember"
                    >

                    Remember Me

                </label>

            </div>

            <button
                type="submit"
                class="btn"
            >
                Login
            </button>

        </form>

        <p class="bottom-text">

            Don't have an account?

            <a href="index.php?page=register">
                Register
            </a>

        </p>

    </div>

</div>

<?php include 'views/partials/footer.php'; ?>