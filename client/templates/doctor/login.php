<div class="d-flex justify-content-center align-items-center" style="margin-top:50px">
    <form class="bg-light p-5 shadow rounded" action="server\request.php" method="post"
        style="width: 100%; max-width: 450px;">
        <h3 class="mb-4 text-center text-warning">Doctor Login</h3>

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" name="doctoremail" id="email" placeholder="doctor@gmail.com">
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="doctorPassword" id="password" placeholder="Password">
        </div>

        <button type="submit" name="doctor_login_btn" class="btn btn-warning w-100">Login Now</button>
    </form>
</div>