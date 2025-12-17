<?php
/**
 * Template Name: About Page
 * Template for About Us page
 */
get_header(); ?>

<div class="page-wrapper about-page">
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

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="page-featured-image">
                            <?php the_post_thumbnail('large', ['class' => 'featured-img']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="page-body">
                        <?php the_content(); ?>
                    </div>

                </article>

            <?php endwhile; ?>
        <?php endif; ?>

        <!-- Our Story Section -->
        <section class="story-section">
            <div class="story-content">
                <div class="story-text">
                    <h2 class="section-title">Our Story</h2>
                    <p>GreenLeaf Landscapes was founded in 2008 with a simple mission: to transform outdoor spaces into beautiful, sustainable environments that enhance both property value and quality of life. What started as a small local business has grown into a trusted name in landscape design and maintenance across the region.</p>
                    <p>Our founder, a certified landscape architect with over 20 years of experience, recognized the need for a company that combines creative design with environmental responsibility. Today, we're proud to serve hundreds of satisfied customers while maintaining our commitment to eco-friendly practices and exceptional service.</p>
                    <p>We believe that every outdoor space has potential, and we're passionate about helping our clients discover and realize that potential. Whether it's a small backyard garden or a large commercial property, we approach each project with the same dedication to excellence.</p>
                </div>
                <div class="story-image">
                    <div class="story-image-placeholder">
                        <p>🌳 Our Team at Work</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Values Section -->
        <section class="values-section">
            <h2 class="section-title">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🌱</div>
                    <h3>Sustainability</h3>
                    <p>We're committed to environmentally responsible practices, using native plants, water-efficient irrigation, and organic methods whenever possible.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">✨</div>
                    <h3>Excellence</h3>
                    <p>We strive for excellence in every project, paying attention to detail and ensuring the highest quality workmanship in all we do.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Integrity</h3>
                    <p>Honest communication, fair pricing, and transparent processes are the foundation of how we do business.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💚</div>
                    <h3>Passion</h3>
                    <p>We genuinely love what we do, and that passion shows in every design, every installation, and every maintenance visit.</p>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-photo">
                        <div class="team-photo-placeholder">👨‍💼</div>
                    </div>
                    <h3>John Smith</h3>
                    <p class="team-role">Founder & Lead Designer</p>
                    <p class="team-bio">Certified Landscape Architect with 20+ years of experience in residential and commercial design.</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">
                        <div class="team-photo-placeholder">👩‍💼</div>
                    </div>
                    <h3>Sarah Johnson</h3>
                    <p class="team-role">Operations Manager</p>
                    <p class="team-bio">Oversees daily operations and ensures every project meets our high standards of quality and service.</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">
                        <div class="team-photo-placeholder">👨‍🔧</div>
                    </div>
                    <h3>Mike Davis</h3>
                    <p class="team-role">Head of Maintenance</p>
                    <p class="team-bio">Expert in plant care, irrigation systems, and sustainable landscape maintenance practices.</p>
                </div>
                <div class="team-member">
                    <div class="team-photo">
                        <div class="team-photo-placeholder">👩‍🌾</div>
                    </div>
                    <h3>Emily Brown</h3>
                    <p class="team-role">Senior Designer</p>
                    <p class="team-bio">Specializes in eco-friendly designs and native plant landscapes that thrive in our climate.</p>
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="why-choose-section">
            <h2 class="section-title">Why Choose GreenLeaf Landscapes?</h2>
            <div class="why-choose-grid">
                <div class="why-choose-item ">
                    <div class="why-icon">⭐</div>
                    <h3>15+ Years Experience</h3>
                    <p>Over a decade and a half of transforming outdoor spaces with expertise and passion.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">🏆</div>
                    <h3>Licensed & Insured</h3>
                    <p>Fully licensed professionals with comprehensive insurance coverage for your peace of mind.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">🌍</div>
                    <h3>Eco-Friendly</h3>
                    <p>Committed to sustainable practices that protect the environment while creating beautiful spaces.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">💯</div>
                    <h3>Satisfaction Guaranteed</h3>
                    <p>We stand behind our work with a 100% satisfaction guarantee on all our services.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">🎨</div>
                    <h3>Custom Designs</h3>
                    <p>Every project is unique, tailored to your specific needs, style, and budget.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">📞</div>
                    <h3>Responsive Service</h3>
                    <p>Quick response times and reliable communication throughout your project.</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Ready to Transform Your Outdoor Space?</h2>
                <p>Let's work together to create a landscape you'll love for years to come.</p>
                <div class="cta-buttons">
                    <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary">Get a Free Consultation</a>
                    <a href="<?php echo home_url('/services'); ?>" class="btn btn-secondary">View Our Services</a>
                </div>
            </div>
        </section>

    </div>
</div>

<?php get_footer(); ?>

