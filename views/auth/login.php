<?php
// File: smart-hospital/views/auth/login.php
?>

<div class="content-section mt-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="search-card">
                    <div class="text-center mb-4">
                        <div class="feature-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <h3 class="fw-bold">Login to Your Account</h3>
                        <p class="text-muted">Welcome back! Please enter your details.</p>
                    </div>

                    <form action="../controllers/auth_controller.php" method="POST">
                        <input type="hidden" name="action" value="login">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email or Phone</label>
                            <div class="position-relative">
                                <i class="fas fa-user position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" class="form-control ps-5" name="email" 
                                       placeholder="Enter email or phone number" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="position-relative">
                                <i class="fas fa-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="password" class="form-control ps-5" name="password" 
                                       placeholder="Enter password" required>
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-gradient w-100 py-2 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                        
                        <div class="text-center">
                            <p class="mb-2">
                                <a href="#" class="text-decoration-none">Forgot Password?</a>
                            </p>
                            <p class="mb-0">
                                Don't have an account? 
                                <a href="?page=register" class="text-decoration-none fw-semibold">Register here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

