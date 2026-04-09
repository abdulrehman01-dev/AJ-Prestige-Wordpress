
    <div class="overlay-element"></div>
    <header id="header">
        <div class="top-header">
            <div class="header-contact-links">
                <div class="header-grp">
                    <a href="<?php the_field('header_call_link', 'option'); ?>"> <img
                            src="<?php the_field('header_call_icon', 'option'); ?>" alt="" class="img-fluid">
                        <?php the_field('header_call_text', 'option'); ?>
                    </a>
                </div>
                <div class="header-grp">
                    <a href="<?php the_field('header_mail_link', 'option'); ?>"> <img
                            src="<?php the_field('header_mail_icon', 'option'); ?>" alt="" class="img-fluid">
                        <?php the_field('header_mail_text', 'option'); ?>
                    </a>
                </div>
            </div>

        </div>
        <div class="inner-header">
            <div class="logo">
                <div class="default-logo custom_url">
                    <a href="https://ajprestige.com/">
                        <img src="<?php
                            $white_logo = get_field('header_logo', 'option');
                            echo $white_logo;
                        ?>" alt="AJ PRESTIGE">
                    </a>
                    <?php if ( function_exists( 'the_custom_logo' ) ) {
                            //the_custom_logo();
                        } ?>
                </div>
                <div class="after-logo custom_url">


                <a href="https://ajprestige.com/">
                    <img src="<?php
                        $hover_logo = get_field('header_change_logo', 'option');
                        echo $hover_logo;
                    ?>" alt="AJ PRESTIGE">
                </a>
                </div>

            </div>
            <div class="navbar menusflex menuflex">
                <span></span>
             <?php
wp_nav_menu(
    array(
        'theme_location' => 'header-menu',
        'container'      => false,
        'menu_class'     => 'nav-menu',
        'menu_id'        => 'menu-header-menu'
    )
);
?>


   <div class="social-iconsss mobile-menu-sss-icon">
            <ul>
                <?php if (have_rows('footer_social_icon_repeater', 'option')):
                    while (have_rows('footer_social_icon_repeater', 'option')):
                        the_row(); ?>
                        <li><a href="<?php the_sub_field('footer_social_icon_link', 'option'); ?>"><img src="<?php the_sub_field('footer_social_icon', 'option'); ?>" alt="social-icon"
                                    class="img-fluid"></a></li>
                    <?php endwhile; endif; ?>

            </ul>
        </div>
            </div>
            <div class="all-btn">

                <?php
                $link = get_field('header_btn', 'option');
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="three col">
                <div class="hamburger" id="hamburger-6">
                    <span class="line"></span>
                    <span class="line"></span>
                    <span class="line"></span>
                </div>
            </div>
        </div>
                    
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  "name": "AJ Prestige Madison",
  "image": "https://ajprestige.com",
  "@id": "https://ajprestige.com/madison",
  "url": "https://ajprestige.com/madison",
  "telephone": "608-338-5800",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "1004 N Sunnyvale Ln",
    "addressLocality": "Madison",
    "addressRegion": "WI",
    "postalCode": "53713",
    "addressCountry": "US"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 43.0333163,
    "longitude": -89.3683219
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
        "Sunday"
      ],
      "opens": "00:00",
      "closes": "23:59"
    }
  ],
  "sameAs": [
    "https://www.facebook.com/AJPrestigeLimo",
    "https://twitter.com/ajprestigelimo",
    "https://www.youtube.com/user/ajprestige",
    "https://www.linkedin.com/company/aj-prestige",
    "https://ajprestige.com/"
  ],
  "priceRange": "$$",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "124"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+1-608-338-5800",
    "contactType": "Customer Service",
    "areaServed": "US",
    "availableLanguage": "English"
  },
  "founder": {
    "@type": "Person",
    "name": "John Doe"
  },
  "foundingDate": "2005-01-01",
  "serviceArea": {
    "@type": "Place",
    "name": "Madison, WI"
  },
  "paymentAccepted": ["Cash", "Credit Card", "PayPal"]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Fleet Service",
  "provider": {
    "@type": "TravelAgency",
    "name": "AJ Prestige Madison",
    "image": "https://ajprestige.com",
    "@id": "https://ajprestige.com/madison",
    "url": "https://ajprestige.com/madison",
    "telephone": "608-338-5800",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "1004 N Sunnyvale Ln",
      "addressLocality": "Madison",
      "addressRegion": "WI",
      "postalCode": "53713",
      "addressCountry": "US"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 43.0333163,
      "longitude": -89.3683219
    },
    "openingHoursSpecification": [
      {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "00:00",
        "closes": "23:59"
      }
    ],
    "sameAs": [
      "https://www.facebook.com/AJPrestigeLimo",
      "https://twitter.com/ajprestigelimo",
      "https://www.youtube.com/user/ajprestige",
      "https://www.linkedin.com/company/aj-prestige",
      "https://ajprestige.com/"
    ],
    "priceRange": "$$",
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "4.9",
      "reviewCount": "124"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+1-608-338-5800",
      "contactType": "Customer Service",
      "areaServed": "US",
      "availableLanguage": "English"
    },
    "founder": {
      "@type": "Person",
      "name": "John Doe"
    },
    "foundingDate": "2005-01-01",
    "serviceArea": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "paymentAccepted": ["Cash", "Credit Card", "PayPal"]
  },
  "url": "https://ajprestige.com/madison/fleet/",
  "description": "AJ Prestige Madison offers a premium fleet service including luxury sedans, SUVs, and limousines for your travel needs in Madison, WI.",
  "areaServed": {
    "@type": "Place",
    "name": "Madison, WI"
  },
  "offers": {
    "@type": "Offer",
    "url": "https://ajprestige.com/madison/fleet/",
    "priceCurrency": "USD",
    "price": "Varies",
    "eligibleRegion": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "availability": "http://schema.org/InStock"
  },
  "additionalType": "http://www.productontology.org/id/Limousine_service"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Private Aviation Service",
  "provider": {
    "@type": "TravelAgency",
    "name": "AJ Prestige Madison",
    "image": "https://ajprestige.com",
    "@id": "https://ajprestige.com/madison",
    "url": "https://ajprestige.com/madison",
    "telephone": "608-338-5800",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "1004 N Sunnyvale Ln",
      "addressLocality": "Madison",
      "addressRegion": "WI",
      "postalCode": "53713",
      "addressCountry": "US"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 43.0333163,
      "longitude": -89.3683219
    },
    "openingHoursSpecification": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
        "Sunday"
      ],
      "opens": "00:00",
      "closes": "23:59"
    },
    "sameAs": [
      "https://www.facebook.com/AJPrestigeLimo",
      "https://twitter.com/ajprestigelimo",
      "https://www.youtube.com/user/ajprestige",
      "https://www.linkedin.com/company/aj-prestige",
      "https://ajprestige.com/"
    ],
    "priceRange": "$$",
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "4.9",
      "reviewCount": "124"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+1-608-338-5800",
      "contactType": "Customer Service",
      "areaServed": "US",
      "availableLanguage": "English"
    },
    "founder": {
      "@type": "Person",
      "name": "John Doe"
    },
    "foundingDate": "2005-01-01",
    "serviceArea": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "paymentAccepted": ["Cash", "Credit Card", "PayPal"]
  },
  "url": "https://ajprestige.com/madison/private-aviation/",
  "description": "AJ Prestige Madison offers premium private aviation services for luxury and convenience in Madison, WI.",
  "areaServed": {
    "@type": "Place",
    "name": "Madison, WI"
  },
  "offers": {
    "@type": "Offer",
    "url": "https://ajprestige.com/madison/private-aviation/",
    "priceCurrency": "USD",
    "price": "Varies",
    "eligibleRegion": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "availability": "http://schema.org/InStock"
  },
  "additionalType": "http://www.productontology.org/id/Private_aviation"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Airport Transfer Service",
  "provider": {
    "@type": "TravelAgency",
    "name": "AJ Prestige Madison",
    "image": "https://ajprestige.com",
    "@id": "https://ajprestige.com/madison",
    "url": "https://ajprestige.com/madison",
    "telephone": "608-338-5800",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "1004 N Sunnyvale Ln",
      "addressLocality": "Madison",
      "addressRegion": "WI",
      "postalCode": "53713",
      "addressCountry": "US"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 43.0333163,
      "longitude": -89.3683219
    },
    "openingHoursSpecification": {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday",
        "Sunday"
      ],
      "opens": "00:00",
      "closes": "23:59"
    },
    "sameAs": [
      "https://www.facebook.com/AJPrestigeLimo",
      "https://twitter.com/ajprestigelimo",
      "https://www.youtube.com/user/ajprestige",
      "https://www.linkedin.com/company/aj-prestige",
      "https://ajprestige.com/"
    ],
    "priceRange": "$$",
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "4.9",
      "reviewCount": "124"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+1-608-338-5800",
      "contactType": "Customer Service",
      "areaServed": "US",
      "availableLanguage": "English"
    },
    "founder": {
      "@type": "Person",
      "name": "John Doe"
    },
    "foundingDate": "2005-01-01",
    "serviceArea": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "paymentAccepted": ["Cash", "Credit Card", "PayPal"]
  },
  "url": "https://ajprestige.com/madison/airport-transfer/",
  "description": "AJ Prestige Madison offers convenient airport transfer services for travelers in Madison, WI.",
  "areaServed": {
    "@type": "Place",
    "name": "Madison, WI"
  },
  "offers": {
    "@type": "Offer",
    "url": "https://ajprestige.com/madison/airport-transfer/",
    "priceCurrency": "USD",
    "price": "Varies",
    "eligibleRegion": {
      "@type": "Place",
      "name": "Madison, WI"
    },
    "availability": "http://schema.org/InStock"
  },
  "additionalType": "http://www.productontology.org/id/Airport_transfer"
}
</script>


    </header>