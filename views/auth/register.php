

<?php include 'views/partials/header.php'; ?>

<?php include 'views/partials/navbar.php'; ?>

<div class="container">

    <div class="form-box">

        <h2>Register</h2>

        <?php include 'views/partials/alerts.php'; ?>

        <form
            method="POST"
            id="registerForm"
        >

            <div class="form-group">

                <label>Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter Name"
                    required
                >

            </div>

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
                    placeholder="Minimum 8 Characters"
                    required
                >

            </div>

            <div class="form-group">

                <label>Address</label>

                <textarea
                    name="address"
                    placeholder="Enter Address"
                ></textarea>

            </div>

            <div class="form-group">

                <label>Phone</label>

                <input
                    type="text"
                    name="phone"
                    placeholder="Enter Phone Number"
                >

            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role">

                    <option value="customer">
                        Customer
                    </option>

                    <option value="admin">
                        Admin
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="btn"
            >
                Register
            </button>

        </form>

        <p class="bottom-text">

            Already have an account?

            <a href="index.php?page=login">
                Login
            </a>

        </p>

    </div>

</div>

<script src="assets/js/validation.js"></script>

<?php include 'views/partials/footer.php'; ?>