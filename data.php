<?php



// header data

$header_contact = [
    [
        'type' => 'phone',
        'icon' => 'fa-phone',
        'label' => 'Call',
        'value' => '+995551155225',
        'link' => 'tel:+995551155225',
    ],
    [
        'type' => 'email',
        'icon' => 'fa-envelope',
        'label' => 'Email',
        'value' => 'info@skillwill.ge',
        'link' => 'mailto:info@skillwill.ge',
    ],
    [
        'type' => 'location',
        'icon' => 'fa-map-marker',
        'label' => 'Location',
        'value' => 'Location',
        'link' => 'https://www.google.com/maps/place/Skillwill/@41.7216461,44.7436319,17z/data=!3m1!4b1!4m6!3m5!1s0x404473dc233adf4f:0x3ca3a7882472b789!8m2!3d41.7216461!4d44.7462122!16s%2Fg%2F11k3y6j3ls?entry=ttu&g_ep=EgoyMDI1MDcyMy4wIKXMDSoASAFQAw%3D%3D',
    ],
];

$header_menu = [
    ['label' => 'Home', 'link' => 'index.php', 'active' => true],
    ['label' => 'About', 'link' => 'about.php', 'active' => true],
    ['label' => 'Treatment', 'link' => 'treatment.php', 'active' => true],
    ['label' => 'Doctors', 'link' => 'doctors.php', 'active' => true],
    ['label' => 'Testimonial', 'link' => 'testimonial.php', 'active' => true],
    ['label' => 'Contact Us', 'link' => 'contact.php', 'active' => true],
];

$header_auth_links = [
    ['label' => 'Login', 'link' => '#', 'icon' => 'fa-user'],
    ['label' => 'Sign Up', 'link' => '#', 'icon' => 'fa-user'],
];






// slides section


$slides = [
  [
    'title' => 'Mico',
    'subtitle' => 'Hospital',
    'text' => 'when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to',
    'image' => 'images/slider-img.jpg',
    'btn_text' => 'Contact Us',
    'btn_link' => '#contact'
  ],
  [
    'title' => 'Advanced',
    'subtitle' => 'Care',
    'text' => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
    'image' => 'images/slider-img.jpg',
    'btn_text' => 'Contact Us',
    'btn_link' => '#contact'
  ],
  [
    'title' => 'Expert',
    'subtitle' => 'Doctors',
    'text' => 'Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text.',
    'image' => 'images/slider-img.jpg',
    'btn_text' => 'Contact Us',
    'btn_link' => '#contact'
  ]
];




// doctors section


$doctorNames = ['Hennry', 'Jenni', 'Morco', 'G.House'];
$departments = ['Cardiology', 'Neurology', 'Orthopedics', 'Pediatrics'];





// about section


$aboutData = [
  'image' => 'images/about-img.jpg',
  'title' => 'About',
  'highlight' => 'Hospital',
  'description' => "has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors",
  'button_text' => 'Read More',
  'button_link' => '#'
];




// treatment section



$treatments = [
  [
    'image' => 'images/t1.png',
    'title' => 'Nephrologist Care',
    'description' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
    'link' => '#'
  ],
  [
    'image' => 'images/t2.png',
    'title' => 'Eye Care',
    'description' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
    'link' => '#'
  ],
  [
    'image' => 'images/t3.png',
    'title' => 'Pediatrician Clinic',
    'description' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
    'link' => '#'
  ],
  [
    'image' => 'images/t4.png',
    'title' => 'Parental Care',
    'description' => "alteration in some form, by injected humour, or randomised words which don't look even slightly e sure there isn't anything",
    'link' => '#'
  ]
];




// doctorsteam section


$doctors = [
  [
    'name' => 'Hennry',
    'qualification' => 'MBBS',
    'image' => 'images/team1.jpg',
    'social' => [
      'facebook' => '',
      'twitter' => '',
      'linkedin' => '',
      'instagram' => ''
    ]
  ],
  [
    'name' => 'Jenni',
    'qualification' => 'MBBS',
    'image' => 'images/team2.jpg',
    'social' => [
      'facebook' => '',
      'twitter' => '',
      'linkedin' => '',
      'instagram' => ''
    ]
  ],
  [
    'name' => 'Morco',
    'qualification' => 'MBBS',
    'image' => 'images/team3.jpg',
    'social' => [
      'facebook' => '',
      'twitter' => '',
      'linkedin' => '',
      'instagram' => ''
    ]
  ],
  [
    'name' => 'G.House',
    'qualification' => 'MBBS',
    'image' => 'images/team4.jpg',
    'social' => [
      'facebook' => '',
      'twitter' => '',
      'linkedin' => '',
      'instagram' => ''
    ]
  ],
];




// testimonial section


$testimonials = [
  [
    'name' => 'Morijorch',
    'position' => 'Default model text',
    'message' => "editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various editors now use Lorem Ipsum as their default model text..."
  ],
  [
    'name' => 'Rochak',
    'position' => 'Default model text',
    'message' => "Various editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy..."
  ],
  [
    'name' => 'Brad Johns',
    'position' => 'Default model text',
    'message' => "Various editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy..."
  ]
];





// info footer section data

$info_contact = [
    [
        'type' => 'location',
        'icon' => 'fa-map-marker',
        'label' => 'Location',
        'link' => 'https://www.google.com/maps/place/Skillwill/@41.7216461,44.7436319,17z/data=!3m1!4b1!4m6!3m5!1s0x404473dc233adf4f:0x3ca3a7882472b789!8m2!3d41.7216461!4d44.7462122!16s%2Fg%2F11k3y6j3ls?entry=ttu&g_ep=EgoyMDI1MDcyMy4wIKXMDSoASAFQAw%3D%3D',
        'value' => 'Location',
        'target_blank' => true,
    ],
    [
        'type' => 'phone',
        'icon' => 'fa-phone',
        'label' => 'Call',
        'value' => '+995551155225',
        'link' => 'tel:+995551155225',
        'target_blank' => false,
    ],
    [
        'type' => 'email',
        'icon' => 'fa-envelope',
        'label' => '',
        'value' => 'info@skillwill.ge',
        'link' => 'mailto:info@skillwill.ge',
        'target_blank' => false,
    ],
];

$social_links = [
    ['icon' => 'fa-facebook', 'link' => 'https://www.facebook.com'],
    ['icon' => 'fa-twitter', 'link' => 'https://twitter.com'],
    ['icon' => 'fa-linkedin', 'link' => 'https://linkedin.com'],
    ['icon' => 'fa-instagram', 'link' => 'https://instagram.com'],
];

$info_useful_links = [
    ['label' => 'Home', 'link' => 'index.php', 'active' => true],
    ['label' => 'About', 'link' => 'about.php', 'active' => false],
    ['label' => 'Treatment', 'link' => 'treatment.php', 'active' => false],
    ['label' => 'Doctors', 'link' => 'doctors.php', 'active' => false],
    ['label' => 'Testimonial', 'link' => 'testimonial.php', 'active' => false],
    ['label' => 'Contact Us', 'link' => 'contact.php', 'active' => false],
];

$info_latest_posts = [
    ['img' => 'images/post1.jpg', 'text' => 'Normal distribution'],
    ['img' => 'images/post2.jpg', 'text' => 'Normal distribution'],
];

$info_news_posts = [
    ['img' => 'images/post3.jpg', 'text' => 'Normal distribution'],
    ['img' => 'images/post4.png', 'text' => 'Normal distribution'],
];



// footer


$footerData = [
  'text' => 'All Rights Reserved By',
  'year' => date('Y'), 
  'link_text' => 'Free Html Templates',
  'link_url' => 'https://html.design/'
];
