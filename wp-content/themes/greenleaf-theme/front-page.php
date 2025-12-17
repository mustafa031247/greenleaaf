<?php get_header(); ?>

<div class="home-wrapper">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to GreenLeaf Landscapes</h1>
            <p class="hero-subtitle">Transforming outdoor spaces into beautiful, sustainable environments</p>
            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary">Our Services</a>
                <a href="#contact" class="btn btn-secondary">Get Started</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🌿</div>
                    <h3>Landscape Design</h3>
                    <p>Custom landscape designs tailored to your vision and property needs. We create beautiful, functional outdoor spaces.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌳</div>
                    <h3>Garden Maintenance</h3>
                    <p>Regular maintenance services to keep your garden healthy and beautiful year-round. Professional care for all plant types.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌱</div>
                    <h3>Plant Installation</h3>
                    <p>Expert installation of trees, shrubs, flowers, and other plants. We ensure proper planting techniques for optimal growth.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">💧</div>
                    <h3>Irrigation Systems</h3>
                    <p>Efficient irrigation system design and installation. Save water while keeping your landscape lush and green.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🪨</div>
                    <h3>Hardscaping</h3>
                    <p>Patios, walkways, retaining walls, and other hardscape features. Quality materials and expert craftsmanship.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🌲</div>
                    <h3>Tree Care</h3>
                    <p>Professional tree pruning, removal, and health care services. Keep your trees healthy and your property safe.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="section-title">About GreenLeaf Landscapes</h2>
                    <p>With over 15 years of experience in landscape design and maintenance, GreenLeaf Landscapes has been transforming outdoor spaces across the region. We combine creativity, expertise, and sustainable practices to create beautiful, functional landscapes that enhance your property value and quality of life.</p>
                    <p>Our team of certified landscape professionals is committed to delivering exceptional service and results. From initial design consultation to ongoing maintenance, we're with you every step of the way.</p>
                    <ul class="about-features">
                        <li>✓ Licensed & Insured</li>
                        <li>✓ Eco-Friendly Practices</li>
                        <li>✓ Free Consultations</li>
                        <li>✓ Satisfaction Guaranteed</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Posts Section -->
    <?php
    $recent_posts = new WP_Query([
        'posts_per_page' => 3,
        'post_status' => 'publish'
    ]);
    
    if ($recent_posts->have_posts()) : ?>
        <section class="blog-section">
            <div class="container">
                <h2 class="section-title">Latest News & Tips</h2>
                <div class="blog-grid">
                    <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                        <article class="blog-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="blog-image">
                                    <?php the_post_thumbnail('medium', ['class' => 'blog-thumb']); ?>
                                </a>
                            <?php endif; ?>
                            <div class="blog-content">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="blog-meta">
                                    <span><?php echo get_the_date(); ?></span>
                                </div>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                <a href="<?php the_permalink(); ?>" class="read-more">Read More →</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <p><strong>Phone:</strong> (555) 123-4567</p>
                    <p><strong>Email:</strong> info@greenleaflandscapes.com</p>
                    <p><strong>Address:</strong> 123 Garden Street, Green City, GC 12345</p>
                    <p><strong>Hours:</strong> Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 4:00 PM</p>
                </div>
                <div class="contact-form-wrapper">
                    <h3>Request a Quote</h3>
                    <p>Fill out the form below and we'll get back to you within 24 hours.</p>
                    <?php
                    // You can integrate a contact form plugin here
                    // For now, we'll show a simple message
                    ?>
                    <p class="form-note">Contact form integration available. Please use the contact information above or install a contact form plugin.</p>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>

