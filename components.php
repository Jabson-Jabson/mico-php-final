<?php

// renderHeader


function renderHeader($contact, $menu, $authLinks) {
    ?>
    <div class="hero_area">
        <header class="header_section">
            <div class="header_top">
                <div class="container">
                    <div class="contact_nav">
                        <?php foreach ($contact as $item): ?>
                            <a href="<?= htmlspecialchars($item['link']) ?>" 
                               <?php 
                                 
                                 if ($item['type'] === 'location') echo 'target="_blank"'; 
                               ?>>
                                <i class="fa <?= htmlspecialchars($item['icon']) ?>" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($item['label']) ?> : <?= htmlspecialchars($item['value']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="header_bottom">
                <div class="container-fluid">
                    <nav class="navbar navbar-expand-lg custom_nav-container ">
                        <a class="navbar-brand" href="index.php">
                            <img src="images/logo.png" alt="Logo">
                        </a>

                        <button class="navbar-toggler" type="button" data-toggle="collapse" 
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                                aria-expanded="false" aria-label="Toggle navigation">
                            <span class=""> </span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <div class="d-flex mr-auto flex-column flex-lg-row align-items-center">
                                <ul class="navbar-nav">
                                    <?php foreach ($menu as $item): ?>
                                        <li class="nav-item <?= $item['active'] ? 'active' : '' ?>">
                                            <a class="nav-link" href="<?= htmlspecialchars($item['link']) ?>">
                                                <?= htmlspecialchars($item['label']) ?>
                                                <?php if ($item['active']): ?>
                                                    <span class="sr-only">(current)</span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="quote_btn-container">
                                <?php foreach ($authLinks as $link): ?>
                                    <a href="<?= htmlspecialchars($link['link']) ?>">
                                        <i class="fa <?= htmlspecialchars($link['icon']) ?>" aria-hidden="true"></i>
                                        <span><?= htmlspecialchars($link['label']) ?></span>
                                    </a>
                                <?php endforeach; ?>
                                <form class="form-inline">
                                    <button class="btn my-2 my-sm-0 nav_search-btn" type="submit">
                                        <i class="fa fa-search" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </header>
    </div>
    <?php
};






// renderSliderSection



function renderSliderSection($slides) {
  ?>
  <section id="contact" class="slider_section">
    <div class="dot_design">
      <img src="images/dots.png" alt="">
    </div>
    <div id="customCarousel1" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($slides as $index => $slide): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="detail-box">
                    <div class="play_btn">
                      <button>
                        <i class="fa fa-play" aria-hidden="true"></i>
                      </button>
                    </div>
                    <h1>
                      <?= htmlspecialchars($slide['title']) ?> <br>
                      <span><?= htmlspecialchars($slide['subtitle']) ?></span>
                    </h1>
                    <p><?= htmlspecialchars($slide['text']) ?></p>
                    <a href="<?= htmlspecialchars($slide['btn_link']) ?>">
                      <?= htmlspecialchars($slide['btn_text']) ?>
                    </a>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="img-box">
                    <img src="<?= htmlspecialchars($slide['image']) ?>" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="carousel_btn-box">
        <a class="carousel-control-prev" href="#customCarousel1" role="button" data-slide="prev">
          <img src="images/prev.png" alt="">
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#customCarousel1" role="button" data-slide="next">
          <img src="images/next.png" alt="">
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
  </section>
  <?php
};





// renderAppointmentForm


function renderAppointmentForm($doctorNames, $departments, $error = '', $success = '') {
  ?>
  <section class="book_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
          <?php endif; ?>

          <form action="process_appointment.php" method="post">
            <h4>
              BOOK <span>APPOINTMENT</span>
            </h4>
            <div class="form-row">
              <div class="form-group col-lg-4">
                <label for="inputPatientName">Patient Name</label>
                <input type="text" name="patient_name" class="form-control" id="inputPatientName" required>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDoctorName">Doctor's Name</label>
                <select name="doctor_name" class="form-control wide" id="inputDoctorName" required>
                  <option value="">-- Select --</option>
                  <?php foreach ($doctorNames as $doc): ?>
                    <option value="<?= htmlspecialchars($doc) ?>"><?= htmlspecialchars($doc) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDepartmentName">Department's Name</label>
                <select name="department_name" class="form-control wide" id="inputDepartmentName" required>
                  <option value="">-- Select --</option>
                  <?php foreach ($departments as $dept): ?>
                    <option value="<?= htmlspecialchars($dept) ?>"><?= htmlspecialchars($dept) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-lg-4">
                <label for="inputPhone">Phone Number</label>
                <input type="text" name="phone" class="form-control" id="inputPhone" required>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputSymptoms">Symptoms</label>
                <input type="text" name="symptoms" class="form-control" id="inputSymptoms" required>
              </div>
              <div class="form-group col-lg-4">
                <label for="inputDate">Choose Date</label>
                <input type="date" name="date" class="form-control" id="inputDate" required>
              </div>
            </div>
            <div class="btn-box">
              <button type="submit" class="btn">Submit Now</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <?php
};





// renderContactForm


function renderContactForm($error = '', $success = '') {
  ?>
  <section class="contact_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container">
        <h2>Get In Touch</h2>
      </div>
      <div class="row">
        <div class="col-md-7">
          <div class="form_container">
            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="process_contact.php" method="POST">
              <div>
                <input type="text" name="full_name" placeholder="Full Name" required />
              </div>
              <div>
                <input type="email" name="email" placeholder="Email" required />
              </div>
              <div>
                <input type="text" name="phone" placeholder="Phone Number" required />
              </div>
              <div>
                <input type="text" class="message-box" name="message" placeholder="Message" required />
              </div>
              <div class="btn_box">
                <button type="submit">SEND</button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-5">
          <div class="img-box">
            <img src="images/contact-img.jpg" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php
};



// renderAboutSection


function renderAboutSection($aboutData) {
  ?>
  <section id="about" class="about_section">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="img-box">
            <img src="<?= htmlspecialchars($aboutData['image']) ?>" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                <?= htmlspecialchars($aboutData['title']) ?> <span><?= htmlspecialchars($aboutData['highlight']) ?></span>
              </h2>
            </div>
            <p>
              <?= htmlspecialchars($aboutData['description']) ?>
            </p>
            <a href="<?= htmlspecialchars($aboutData['button_link']) ?>">
              <?= htmlspecialchars($aboutData['button_text']) ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php
};





// renderTreatmentSection


function renderTreatmentSection($treatments) {
  ?>
  <section id="treatment" class="treatment_section layout_padding">
    <div class="side_img">
      <img src="images/treatment-side-img.jpg" alt="">
    </div>
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Hospital <span>Treatment</span>
        </h2>
      </div>
      <div class="row">
        <?php foreach ($treatments as $treatment): ?>
          <div class="col-md-6 col-lg-3">
            <div class="box">
              <div class="img-box">
                <img src="<?= htmlspecialchars($treatment['image']) ?>" alt="">
              </div>
              <div class="detail-box">
                <h4><?= htmlspecialchars($treatment['title']) ?></h4>
                <p><?= htmlspecialchars($treatment['description']) ?></p>
                <a href="<?= htmlspecialchars($treatment['link']) ?>">
                  Read More
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php
};




// renderDoctorsSection


function renderDoctorsSection($doctors) {
  ?>
  <section id="doctors" class="team_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Our <span>Doctors</span>
        </h2>
      </div>
      <div class="carousel-wrap">
        <div class="owl-carousel team_carousel">
          <?php foreach ($doctors as $doctor): ?>
            <div class="item">
              <div class="box">
                <div class="img-box">
                  <img src="<?= htmlspecialchars($doctor['image']) ?>" alt="<?= htmlspecialchars($doctor['name']) ?>" />
                </div>
                <div class="detail-box">
                  <h5><?= htmlspecialchars($doctor['name']) ?></h5>
                  <h6><?= htmlspecialchars($doctor['qualification']) ?></h6>
                  <div class="social_box">
                    <?php if (!empty($doctor['social']['facebook'])): ?>
                      <a href="<?= htmlspecialchars($doctor['social']['facebook']) ?>">
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                      </a>
                    <?php endif; ?>
                    <?php if (!empty($doctor['social']['twitter'])): ?>
                      <a href="<?= htmlspecialchars($doctor['social']['twitter']) ?>">
                        <i class="fa fa-twitter" aria-hidden="true"></i>
                      </a>
                    <?php endif; ?>
                    <?php if (!empty($doctor['social']['linkedin'])): ?>
                      <a href="<?= htmlspecialchars($doctor['social']['linkedin']) ?>">
                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                      </a>
                    <?php endif; ?>
                    <?php if (!empty($doctor['social']['instagram'])): ?>
                      <a href="<?= htmlspecialchars($doctor['social']['instagram']) ?>">
                        <i class="fa fa-instagram" aria-hidden="true"></i>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <?php
};




// renderTestimonialSection


function renderTestimonialSection($testimonials) {
  ?>
  <section id="testimonial" class="client_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          <span>Testimonial</span>
        </h2>
      </div>
    </div>
    <div class="container px-0">
      <div id="customCarousel2" class="carousel carousel-fade" data-ride="carousel">
        <div class="carousel-inner">
          <?php foreach ($testimonials as $index => $testimonial): ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
              <div class="box">
                <div class="client_info">
                  <div class="client_name">
                    <h5><?= htmlspecialchars($testimonial['name']) ?></h5>
                    <h6><?= htmlspecialchars($testimonial['position']) ?></h6>
                  </div>
                  <i class="fa fa-quote-left" aria-hidden="true"></i>
                </div>
                <p><?= htmlspecialchars($testimonial['message']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="carousel_btn-box">
          <a class="carousel-control-prev" href="#customCarousel2" role="button" data-slide="prev">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#customCarousel2" role="button" data-slide="next">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </div>
  </section>
  <?php
};





// renderInfoSection


function renderInfoSection($contact, $socials, $usefulLinks, $latestPosts, $newsPosts) {
    ?>
    <section class="info_section ">
        <div class="container">
            <div class="info_top">
                <div class="info_logo">
                    <a href="index.php">
                        <img src="images/logo.png" alt="Logo">
                    </a>
                </div>
                <div class="info_form">
                    <form action="" method="post">
                        <input type="email" placeholder="Your email" name="email" required>
                        <button type="submit">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
            <div class="info_bottom layout_padding2">
                <div class="row info_main_row">
                    <div class="col-md-6 col-lg-3">
                        <h5>Address</h5>
                        <div class="info_contact">
                            <?php foreach ($contact as $item): ?>
                                <a href="<?= htmlspecialchars($item['link']) ?>"
                                   <?= !empty($item['target_blank']) ? 'target="_blank"' : '' ?>>
                                    <i class="fa <?= htmlspecialchars($item['icon']) ?>" aria-hidden="true"></i>
                                    <span>
                                        <?php
                                        if ($item['type'] === 'phone' && $item['label']) {
                                            echo htmlspecialchars($item['label'] . ' ');
                                        }
                                        echo htmlspecialchars($item['value']);
                                        ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="social_box">
                            <?php foreach ($socials as $social): ?>
                                <a href="<?= htmlspecialchars($social['link']) ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fa <?= htmlspecialchars($social['icon']) ?>" aria-hidden="true"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="info_links">
                            <h5>Useful link</h5>
                            <div class="info_links_menu">
                                <?php foreach ($usefulLinks as $link): ?>
                                    <a href="<?= htmlspecialchars($link['link']) ?>"
                                       class="<?= !empty($link['active']) ? 'active' : '' ?>">
                                        <?= htmlspecialchars($link['label']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="info_post">
                            <h5>LATEST POSTS</h5>
                            <?php foreach ($latestPosts as $post): ?>
                                <div class="post_box">
                                    <div class="img-box">
                                        <img src="<?= htmlspecialchars($post['img']) ?>" alt="">
                                    </div>
                                    <p><?= htmlspecialchars($post['text']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="info_post">
                            <h5>News</h5>
                            <?php foreach ($newsPosts as $post): ?>
                                <div class="post_box">
                                    <div class="img-box">
                                        <img src="<?= htmlspecialchars($post['img']) ?>" alt="">
                                    </div>
                                    <p><?= htmlspecialchars($post['text']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
};





// renderFooter


function renderFooter($footerData) {
  ?>
  <footer class="footer_section">
    <div class="container">
      <p>
        &copy; <span id="displayYear"><?= htmlspecialchars(date('Y')) ?></span>
        <?= htmlspecialchars($footerData['text']) ?>
        <a href="<?= htmlspecialchars($footerData['link_url']) ?>" target="_blank" rel="noopener">
          <?= htmlspecialchars($footerData['link_text']) ?>
        </a>
      </p>
    </div>
  </footer>
  <?php
}



