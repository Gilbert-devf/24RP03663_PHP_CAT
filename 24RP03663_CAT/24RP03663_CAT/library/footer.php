<footer class="footer bg-dark text-light pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <!-- Library Information -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-book-open fa-2x text-primary me-3"></i>
                    <h5 class="fw-bold mb-0 text-primary">RP Karongi Library</h5>
                </div>
                <p class="text-light mb-3">Providing quality educational resources and fostering academic excellence since 2024.</p>
                <div class="social-links">
                    <a href="#" class="text-light me-3" title="Facebook">
                        <i class="fab fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Twitter">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Instagram">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" class="text-light" title="LinkedIn">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold text-primary mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php" class="text-light text-decoration-none hover-primary">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="books.php" class="text-light text-decoration-none hover-primary">
                            <i class="fas fa-book me-2"></i>Browse Books
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="register.php" class="text-light text-decoration-none hover-primary">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="login.php" class="text-light text-decoration-none hover-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-primary mb-3">Contact Info</h6>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-envelope text-primary mt-1 me-3"></i>
                    <div>
                        <p class="mb-0 fw-semibold">Email</p>
                        <a href="mailto:library@rpkarongi.ac.rw" class="text-light text-decoration-none">
                            library@rpkarongi.ac.rw
                        </a>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-phone text-primary mt-1 me-3"></i>
                    <div>
                        <p class="mb-0 fw-semibold">Phone</p>
                        <a href="tel:+250788123456" class="text-light text-decoration-none">
                            +250 788 123 456
                        </a>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <i class="fas fa-map-marker-alt text-primary mt-1 me-3"></i>
                    <div>
                        <p class="mb-0 fw-semibold">Address</p>
                        <p class="mb-0 text-light">Karongi District, Western Province, Rwanda</p>
                    </div>
                </div>
            </div>

            <!-- Library Hours -->
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-primary mb-3">Opening Hours</h6>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-light">Monday - Friday</span>
                    <span class="text-primary fw-semibold">8:00 AM - 8:00 PM</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-light">Saturday</span>
                    <span class="text-primary fw-semibold">9:00 AM - 6:00 PM</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-light">Sunday</span>
                    <span class="text-primary fw-semibold">10:00 AM - 4:00 PM</span>
                </div>
                <div class="mt-3 p-2 bg-primary bg-opacity-10 rounded text-center">
                    <small class="text-primary">
                        <i class="fas fa-info-circle me-1"></i>
                        24/7 Online Access Available
                    </small>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <hr class="my-4 bg-light opacity-25">

        <!-- Copyright -->
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-light">
                    &copy; 2024 <span class="text-primary fw-semibold">RP Karongi Library</span>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="d-flex justify-content-center justify-content-md-end">
                    <a href="#" class="text-light text-decoration-none me-3 small hover-primary">Privacy Policy</a>
                    <a href="#" class="text-light text-decoration-none me-3 small hover-primary">Terms of Service</a>
                    <a href="#" class="text-light text-decoration-none small hover-primary">Support</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.footer {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    border-top: 4px solid #0d6efd;
}

.hover-primary {
    transition: all 0.3s ease;
}

.hover-primary:hover {
    color: #0d6efd !important;
    transform: translateX(5px);
}

.social-links a {
    transition: all 0.3s ease;
    display: inline-block;
}

.social-links a:hover {
    color: #0d6efd !important;
    transform: translateY(-2px);
}

.bg-opacity-10 {
    background-color: rgba(19, 169, 97, 0.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .footer {
        text-align: center;
    }
    
    .footer .d-flex.align-items-start {
        justify-content: center;
        text-align: center;
    }
    
    .social-links {
        justify-content: center !important;
    }
}
</style>