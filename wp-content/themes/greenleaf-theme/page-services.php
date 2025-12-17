<?php
/**
 * Template Name: Services Page
 * Template for Services page
 */
get_header(); ?>

<div class="page-wrapper services-page">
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

        <!-- Services Grid -->
        <section class="services-detailed-section">
            <div class="services-detailed-grid">
                
                <div class="service-detail-card">
                    <div class="service-detail-icon">🌿</div>
                    <h3>Landscape Design</h3>
                    <p>Our expert designers work with you to create custom landscape designs that reflect your style and meet your functional needs. We consider factors like climate, soil conditions, sun exposure, and your lifestyle to design outdoor spaces that are both beautiful and practical.</p>
                    <ul class="service-features">
                        <li>✓ Custom design consultations</li>
                        <li>✓ 3D visualizations</li>
                        <li>✓ Plant selection guidance</li>
                        <li>✓ Sustainable design practices</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
                </div>

                <div class="service-detail-card">
                    <div class="service-detail-icon">🌳</div>
                    <h3>Garden Maintenance</h3>
                    <p>Keep your landscape looking its best year-round with our comprehensive maintenance services. Our team provides regular care including pruning, fertilizing, pest control, and seasonal cleanup to ensure your garden thrives in every season.</p>
                    <ul class="service-features">
                        <li>✓ Weekly, bi-weekly, or monthly service</li>
                        <li>✓ Seasonal plant care</li>
                        <li>✓ Fertilization programs</li>
                        <li>✓ Pest and disease management</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
                </div>

                <div class="service-detail-card">
                    <div class="service-detail-icon">🌱</div>
                    <h3>Plant Installation</h3>
                    <p>Professional plant installation ensures your new plants get the best start possible. We handle everything from site preparation to proper planting techniques, ensuring optimal growth and establishment of your landscape plants.</p>
                    <ul class="service-features">
                        <li>✓ Tree and shrub installation</li>
                        <li>✓ Flower bed creation</li>
                        <li>✓ Proper soil preparation</li>
                        <li>✓ Post-planting care instructions</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
                </div>

                <div class="service-detail-card">
                    <div class="service-detail-icon">💧</div>
                    <h3>Irrigation Systems</h3>
                    <p>Efficient irrigation is key to a healthy, water-wise landscape. We design and install smart irrigation systems that deliver the right amount of water to your plants while conserving resources and reducing your water bills.</p>
                    <ul class="service-features">
                        <li>✓ Drip irrigation systems</li>
                        <li>✓ Sprinkler system installation</li>
                        <li>✓ Smart controller integration</li>
                        <li>✓ System maintenance and repairs</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
                </div>

                <div class="service-detail-card">
                    <div class="service-detail-icon">🪨</div>
                    <h3>Hardscaping</h3>
                    <p>Add structure and functionality to your outdoor space with our hardscaping services. From patios and walkways to retaining walls and outdoor kitchens, we create beautiful hardscape features that enhance your property's value and usability.</p>
                    <ul class="service-features">
                        <li>✓ Patio and deck construction</li>
                        <li>✓ Walkway and driveway installation</li>
                        <li>✓ Retaining wall construction</li>
                        <li>✓ Outdoor living spaces</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
                </div>

                <div class="service-detail-card">
                    <div class="service-detail-icon">🌲</div>
                    <h3>Tree Care</h3>
                    <p>Professional tree care services to keep your trees healthy, safe, and beautiful. Our certified arborists provide expert pruning, disease treatment, and tree removal services when necessary.</p>
                    <ul class="service-features">
                        <li>✓ Tree pruning and trimming</li>
                        <li>✓ Tree health assessments</li>
                        <li>✓ Disease and pest treatment</li>
                        <li>✓ Safe tree removal</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary">Get a Quote</a>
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
                <div class="why-choose-item">
                    <div class="why-icon">🏆</div>
                    <h3>Licensed & Insured</h3>
                    <p>Fully licensed professionals with comprehensive insurance coverage for your peace of mind.</p>
                </div>
                <div class="why-choose-item">
                    <div class="why-icon">🌍</div>
                    <h3>Eco-Friendly</h3>
                    <p>Committed to sustainable practices that protect the environment while creating beautiful spaces.</p>
                </div>
                <div class="why-choose-item ">
                    <div class="why-icon">💯</div>
                    <h3>Satisfaction Guaranteed</h3>
                    <p>We stand behind our work with a 100% satisfaction guarantee on all our services.</p>
                </div>
            </div>
        </section>

    </div>
</div>

<?php get_footer(); ?>

