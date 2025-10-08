<?php
// File: smart-hospital/views/home.php
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content" data-aos="fade-up">
                    <h1 class="hero-title">Find the Best Healthcare Near You</h1>
                    <p class="hero-subtitle">
                        Discover nearby hospitals, check real-time availability, and book appointments 
                        with ease. Your health is our priority.
                    </p>
                    <div class="hero-buttons">
                        <a href="?page=search" class="btn btn-gradient btn-lg me-3">
                            <i class="fas fa-search me-2"></i>Find Hospitals
                        </a>
                        <button class="btn btn-outline-light btn-lg" onclick="document.getElementById('features').scrollIntoView({behavior: 'smooth'})">
                            <i class="fas fa-info-circle me-2"></i>Learn More
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-image text-center">
                    <i class="fas fa-hospital fa-10x text-white opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Search Card -->
<section class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="search-card" data-aos="fade-up" data-aos-delay="400">
                <h3 class="text-center mb-4 fw-bold">Quick Hospital Search</h3>
                <form action="?page=search" method="GET">
                    <input type="hidden" name="page" value="search">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Location</label>
                            <div class="position-relative">
                                <i class="fas fa-map-marker-alt position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" class="form-control search-input ps-5" 
                                       name="location" placeholder="Enter your location">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Service</label>
                            <select class="form-control search-input" name="service">
                                <option value="">All Services</option>
                                <option value="emergency">Emergency</option>
                                <option value="vaccination">Vaccination</option>
                                <option value="consultation">General Consultation</option>
                                <option value="specialist">Specialist</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Distance</label>
                            <select class="form-control search-input" name="distance">
                                <option value="">Any Distance</option>
                                <option value="5">Within 5 km</option>
                                <option value="10">Within 10 km</option>
                                <option value="25">Within 25 km</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-gradient w-100 py-3">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="feature-section" id="features">
    <div class="container">
        <div class="row text-center mb-5" data-aos="fade-up">
            <div class="col-12">
                <h2 class="display-5 fw-bold mb-3">Why Choose Smart Hospital Finder?</h2>
                <p class="lead text-muted">Comprehensive healthcare solutions at your fingertips</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Real-time Location</h4>
                    <p class="text-muted">Find nearby hospitals with accurate GPS location and distance information powered by advanced mapping technology.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Live Wait Times</h4>
                    <p class="text-muted">Check current wait times and queue status before you visit any hospital, saving you valuable time.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Easy Booking</h4>
                    <p class="text-muted">Book appointments, vaccinations, and consultations with just a few clicks through our intuitive interface.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Secure & Private</h4>
                    <p class="text-muted">Your health data is protected with enterprise-grade security measures and encryption protocols.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Mobile Friendly</h4>
                    <p class="text-muted">Access our platform from any device, anywhere, anytime with our responsive design.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Expert Care</h4>
                    <p class="text-muted">Connect with qualified healthcare professionals and specialists in various medical fields.</p>
                </div>
            </div>
        </div>
    </div>
</section>

