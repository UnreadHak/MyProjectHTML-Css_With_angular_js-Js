<div ng-controller="loginController">
    <div ng-show="!showRegister">

        <h3> Login Form </h3>
            <div class="input-group">
                <label>Email</label>
                <input type="email" placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" placeholder="Enter your password">
            </div>
            <a href="#" class="btn_save">login now</a>
        <div class="switch">Don't have account?> <a href="" ng-click="openRegister()">Register</a></div>

    </div>
    <div ng-show="showRegister">

        <h3> Register Form </h3>
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" placeholder="Enter your name">
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" placeholder="Enter your email">
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" placeholder="Create password">
        </div>
        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" placeholder="Confirm password">
        </div>
        <a href="#" class="btn_save">Register Now</a>
        <div class="switch">Already have account?<a href="" ng-click="closeRegister()">Login</a></div>

    </div>
</div>