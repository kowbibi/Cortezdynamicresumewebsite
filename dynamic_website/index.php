<?php
require_once __DIR__ . '/config/paths.php';
$pageTitle = "Software Engineer Portfolio";
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<header class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Kristian Cortez</h1>
            <p class="hero-subtitle">Fully manageable portfolio with admin controls</p>
            <div class="hero-badges">
                <span class="badge">PHP Powered</span>
                <span class="badge">MySQL Database</span>
                <span class="badge">Secure Admin</span>
                <?php if (isLoggedIn()): ?>
                    <span class="badge badge-success"><i class="fas fa-user-shield"></i> Admin Mode</span>
                <?php endif; ?>
            </div>
            <?php if (!isLoggedIn()): ?>
                <div class="hero-actions">
                    <a href="<?php echo base_url('login.php'); ?>" class="btn-primary">Admin Login</a>
                    <a href="#contact" class="btn-secondary">Contact Me</a>
                </div>
            <?php else: ?>
                <div class="hero-actions">
                    <a href="<?php echo base_url('admin/dashboard.php'); ?>" class="btn-primary">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="<?php echo base_url('logout.php'); ?>" class="btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <div class="hero-image">
            <div class="code-snippet">
                <pre><code class="language-php">
// Dynamic content management
class Portfolio {
    public function updateContent($section, $data) {
        // Securely update portfolio content
        $this->validateInput($data);
        $this->saveToDatabase($section, $data);
        return $this->generateResponse();
    }
}</code></pre>
            </div>
        </div>
    </div>
</header>

<main class="container">
    <!-- About Section -->
    <section id="about" class="section">
        <div class="section-header">
            <h2 class="section-title">About Me</h2>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo base_url('admin/edit-about.php'); ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Section
                </a>
            <?php endif; ?>
        </div>
        <div class="about-grid">
            <?php
            $aboutSections = getAllAboutSections();
            if (empty($aboutSections)):
            ?>
                <!-- Default content -->
                <div class="about-card">
                    <h3><i class="fas fa-user"></i> Personal Details</h3>
                    <ul class="details-list">
                        <li><strong>Life Motto:</strong> "Code with purpose, build with passion"</li>
                        <li><strong>Greatest Inspiration:</strong> Rhafaella Lansang</li>
                        <li><strong>Interests:</strong> Open Source, Quantum Computing, Hiking, Photography</li>
                    </ul>
                </div>
                <div class="about-card">
                    <h3><i class="fas fa-brain"></i> Strengths & Talents</h3>
                    <ul class="details-list">
                        <li>Quick learner with ability to master new technologies rapidly</li>
                        <li>Strong problem-solving and analytical thinking</li>
                    </ul>
                </div>
            <?php else: ?>
                <?php foreach ($aboutSections as $section): ?>
                    <div class="about-card">
                        <h3>
                            <?php if ($section['icon_class']): ?>
                                <i class="<?php echo htmlspecialchars($section['icon_class']); ?>"></i>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($section['title']); ?>
                        </h3>
                        <div class="section-content">
                            <?php echo nl2br(htmlspecialchars($section['content'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section">
        <div class="section-header">
            <h2 class="section-title">Technical Skills</h2>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo base_url('admin/edit-skills.php'); ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Skills
                </a>
            <?php endif; ?>
        </div>
        <div class="skills-grid">
            <?php
            $categorizedSkills = getSkillsByCategory();
            if (empty($categorizedSkills)):
            ?>
                <!-- Default skills -->
                <div class="skill-category">
                    <h3><i class="fas fa-code"></i> Programming Languages</h3>
                    <div class="skill-items">
                        <div class="skill-item">
                            <span class="skill-name">Python</span>
                            <div class="skill-bar">
                                <div class="skill-level" style="width: 95%"></div>
                            </div>
                            <span class="skill-percent">95%</span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($categorizedSkills as $category => $skills): ?>
                    <div class="skill-category">
                        <h3><i class="fas fa-<?php echo getCategoryIcon($category); ?>"></i> <?php echo htmlspecialchars($category); ?></h3>
                        <?php if (strpos($category, 'Languages') !== false): ?>
                            <!-- Skill bars for languages -->
                            <div class="skill-items">
                                <?php foreach ($skills as $skill): ?>
                                    <div class="skill-item">
                                        <span class="skill-name"><?php echo htmlspecialchars($skill['name']); ?></span>
                                        <div class="skill-bar">
                                            <div class="skill-level" style="width: <?php echo $skill['proficiency']; ?>%"></div>
                                        </div>
                                        <span class="skill-percent"><?php echo $skill['proficiency']; ?>%</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <!-- Tags for frameworks/tools -->
                            <div class="skill-tags">
                                <?php foreach ($skills as $skill): ?>
                                    <span class="skill-tag"><?php echo htmlspecialchars($skill['name']); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="section">
        <div class="section-header">
            <h2 class="section-title">Projects</h2>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo base_url('admin/edit-projects.php'); ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Projects
                </a>
            <?php endif; ?>
        </div>
        <div class="projects-grid">
            <?php
            $projects = getAllProjects();
            if (empty($projects)):
            ?>
                <!-- Default project -->
                <div class="project-card">
                    <div class="project-header">
                        <h3>Sample Project</h3>
                        <span class="project-date">2025</span>
                    </div>
                    <div class="project-tech">
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                    </div>
                    <p class="project-description">
                        This is a sample project. Login to add your own projects.
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-header">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <span class="project-date"><?php echo htmlspecialchars($project['year']); ?></span>
                        </div>
                        <?php if ($project['technologies']): ?>
                            <div class="project-tech">
                                <?php
                                $techs = explode(',', $project['technologies']);
                                foreach ($techs as $tech):
                                ?>
                                    <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <p class="project-description">
                            <?php echo htmlspecialchars($project['description']); ?>
                        </p>
                        <?php if ($project['features']): ?>
                            <div class="project-features">
                                <?php
                                $features = explode("\n", $project['features']);
                                foreach ($features as $feature):
                                    if (trim($feature)):
                                ?>
                                    <span><i class="fas fa-check"></i> <?php echo htmlspecialchars(trim($feature)); ?></span>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($project['image_path']): ?>
                            <div class="project-image">
                                <img src="<?php echo base_url('uploads/' . htmlspecialchars($project['image_path'])); ?>" 
                                     alt="<?php echo htmlspecialchars($project['title']); ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Education & Certifications -->
    <section id="education" class="section">
        <div class="section-header">
            <h2 class="section-title">Education & Certifications</h2>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo base_url('admin/edit-education.php'); ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Education
                </a>
            <?php endif; ?>
        </div>
        <div class="education-timeline">
            <?php
            $educationItems = getAllEducation();
            if (empty($educationItems)):
            ?>
                <!-- Default education -->
                <div class="timeline-item">
                    <div class="timeline-date">2022-2026</div>
                    <div class="timeline-content">
                        <h3>Bachelor of Science in Computer Science</h3>
                        <p class="timeline-subtitle">Emilio Aguinaldo College Cavite</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($educationItems as $item): ?>
                    <div class="timeline-item">
                        <div class="timeline-date">
                            <?php
                            if ($item['is_certification']) {
                                echo htmlspecialchars($item['start_year']);
                            } else {
                                echo htmlspecialchars($item['start_year']) . ' - ' . htmlspecialchars($item['end_year']);
                            }
                            ?>
                        </div>
                        <div class="timeline-content">
                            <h3><?php echo htmlspecialchars($item['institution']); ?></h3>
                            <?php if ($item['degree']): ?>
                                <p class="timeline-subtitle"><?php echo htmlspecialchars($item['degree']); ?></p>
                            <?php endif; ?>
                            <?php if ($item['description']): ?>
                                <div class="timeline-description">
                                    <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($item['is_certification'] && $item['cert_valid_until']): ?>
                                <span class="cert-badge">
                                    Valid until <?php echo date('Y', strtotime($item['cert_valid_until'])); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-grid">
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>kristianbernardscortez@gmail.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fab fa-github"></i>
                    <div>
                        <h4>GitHub</h4>
                        <p>github.com/kowbibi/dynamic_resume</p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <form id="contactForm" method="POST" action="<?php echo base_url('send-contact.php'); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
                    <button type="submit" class="btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php
require_once 'includes/footer.php';
?>