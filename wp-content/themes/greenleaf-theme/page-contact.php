<?php
/**
 * Template Name: Contact Page
 * Template for Contact page
 */
get_header(); ?>

<div class="page-wrapper contact-page">
    <div class="page-container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                    
                    <header class="page-header">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                        <?php if (get_the_excerpt()) : ?>
                            <p class="page-excerpt"><?php echo get_the_excerpt(); ?></p>
                        <?php endif; ?>
                    </header>

                </article>

            <?php endwhile; ?>
        <?php endif; ?>

        <!-- Contact Section -->
        <section class="contact-page-section">
            <div class="contact-page-grid">
                
                <!-- Contact Information -->
                <div class="contact-info-card">
                    <h2>Get In Touch</h2>
                    <p>We'd love to hear from you. Reach out to us using any of the methods below, and we'll get back to you as soon as possible.</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-text">
                                <h3>Phone</h3>
                                <p><a href="tel:+15551234567">(555) 123-4567</a></p>
                                <span class="contact-note">Mon-Fri: 8:00 AM - 6:00 PM</span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">✉️</div>
                            <div class="contact-text">
                                <h3>Email</h3>
                                <p><a href="mailto:info@greenleaflandscapes.com">info@greenleaflandscapes.com</a></p>
                                <span class="contact-note">We respond within 24 hours</span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-text">
                                <h3>Address</h3>
                                <p>123 Garden Street<br>Green City, GC 12345</p>
                                <span class="contact-note">Visit us by appointment</span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">🕒</div>
                            <div class="contact-text">
                                <h3>Business Hours</h3>
                                <p>Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 4:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>
                    </div>

                    <div class="social-links-contact">
                        <h3>Follow Us</h3>
                        <div class="social-icons">
                            <a href="#" class="social-icon" aria-label="Facebook">📘</a>
                            <a href="#" class="social-icon" aria-label="Instagram">📷</a>
                            <a href="#" class="social-icon" aria-label="Twitter">🐦</a>
                            <a href="#" class="social-icon" aria-label="LinkedIn">💼</a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Map Section (Optional) -->
        <section class="map-section">
            <h2 class="section-title">Find Us</h2>
            <div class="map-container">
                <div class="map-placeholder">
                    <p>📍 Map Location</p>
                    <p class="map-note">123 Garden Street, Green City, GC 12345</p>
                    <p class="map-note">(Map integration available - add Google Maps embed code here)</p>
                </div>
            </div>
        </section>

    </div>
</div>

<?php get_footer(); ?>

