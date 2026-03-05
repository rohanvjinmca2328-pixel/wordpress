<?php
/**
 * Title: Services
 * Slug: legacy-cleaning-company/services
 */

$get_url = trailingslashit(get_template_directory_uri());
$legacy_cleaning_company_about_image_1 = $get_url . 'assets/images/about1.png';
$legacy_cleaning_company_about_image_2 = $get_url . 'assets/images/about2.png';
$legacy_cleaning_company_about_image_3 = $get_url . 'assets/images/about3.png';
?>

<!-- wp:columns {"className":"service-main-col","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
<div class="wp-block-columns service-main-col" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"width":"66.66%","className":"service-1-col"} -->
<div class="wp-block-column service-1-col" style="flex-basis:66.66%"><!-- wp:paragraph {"align":"left","className":"sub-head","style":{"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"typography":{"textTransform":"uppercase","fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"top":"7px","bottom":"7px"}}},"backgroundColor":"secondary","textColor":"black","fontSize":"medium","fontFamily":"inter"} -->
<p class="has-text-align-left sub-head has-black-color has-secondary-background-color has-text-color has-background has-link-color has-inter-font-family has-medium-font-size" style="padding-top:7px;padding-bottom:7px;font-style:normal;font-weight:500;text-transform:uppercase"><?php esc_html_e('About with us', 'legacy-cleaning-company'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"left","level":3,"className":"product-main-heading","style":{"elements":{"link":{"color":{"text":"#222222"}}},"color":{"text":"#222222"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}},"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"32px"}},"fontFamily":"im-fell-double-pica-sc"} -->
<h3 class="wp-block-heading has-text-align-left product-main-heading has-text-color has-link-color has-im-fell-double-pica-sc-font-family" style="color:#222222;margin-top:0;margin-bottom:0;padding-top:10px;padding-right:0;padding-bottom:10px;padding-left:0;font-size:32px;font-style:normal;font-weight:400"><?php esc_html_e('Building Greener', 'legacy-cleaning-company'); ?>&nbsp;<?php esc_html_e('Future Together', 'legacy-cleaning-company'); ?> &amp; <?php esc_html_e('Protect.', 'legacy-cleaning-company'); ?></h3>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:image {"id":137,"sizeSlug":"full","linkDestination":"none","className":"about-img-1"} -->
<figure class="wp-block-image size-full about-img-1"><img src="<?php echo esc_url($legacy_cleaning_company_about_image_1); ?>" alt="" class="wp-image-137"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%","className":"service-content-content"} -->
<div class="wp-block-column service-content-content" style="flex-basis:66.66%"><!-- wp:paragraph {"className":"service-content","style":{"color":{"text":"#6a726f"},"elements":{"link":{"color":{"text":"#6a726f"}}}},"fontFamily":"inter"} -->
<p class="service-content has-text-color has-link-color has-inter-font-family" style="color:#6a726f"><?php esc_html_e('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text ever since the 1500s, when an unknown printer took a galley arcu mauris duis diam, many variations.Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'legacy-cleaning-company'); ?><br></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"about-row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group about-row"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"700"}},"textColor":"black"} -->
<i class="far fa-calendar-alt"></i><p class="has-black-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:700"><?php esc_html_e('Online', 'legacy-cleaning-company'); ?><br><?php esc_html_e('Schedule', 'legacy-cleaning-company'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"700"}},"textColor":"black"} -->
<i class="fas fa-award"></i><p class="has-black-color has-text-color has-link-color" style="font-size:16px;font-style:normal;font-weight:700"><?php esc_html_e('25 Year Of', 'legacy-cleaning-company'); ?><br><?php esc_html_e('Experience', 'legacy-cleaning-company'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"banner-btn","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-buttons banner-btn" style="padding-top:0;padding-bottom:0"><!-- wp:button {"backgroundColor":"primary","textColor":"fourth","style":{"spacing":{"padding":{"left":"30px","right":"30px","top":"12px","bottom":"12px"}},"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"elements":{"link":{"color":{"text":"var:preset|color|fourth"}}}},"fontSize":"medium","fontFamily":"inter"} -->
<div class="wp-block-button"><a href="#" class="wp-block-button__link has-fourth-color has-primary-background-color has-text-color has-background has-link-color has-inter-font-family has-medium-font-size has-custom-font-size wp-element-button" style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;padding-top:12px;padding-right:30px;padding-bottom:12px;padding-left:30px"><?php esc_html_e('About Us', 'legacy-cleaning-company'); ?><i class="fas fa-broom"></i></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","className":"service-2-col"} -->
<div class="wp-block-column service-2-col" style="flex-basis:33.33%"><!-- wp:image {"id":136,"sizeSlug":"full","linkDestination":"none","className":"about-img-2"} -->
<figure class="wp-block-image size-full about-img-2"><img src="<?php echo esc_url($legacy_cleaning_company_about_image_2); ?>" alt="" class="wp-image-136"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"author-row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group author-row"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"authoir-name","style":{"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"400"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"textColor":"black"} -->
<p class="authoir-name has-black-color has-text-color has-link-color" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;font-size:22px;font-style:normal;font-weight:400"><strong><?php esc_html_e('Jane Cooper', 'legacy-cleaning-company'); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"author-desig","style":{"elements":{"link":{"color":{"text":"#6a726f"}}},"typography":{"fontStyle":"normal","fontWeight":"100"},"color":{"text":"#6a726f"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
<p class="author-desig has-text-color has-link-color has-medium-font-size" style="color:#6a726f;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;font-style:normal;font-weight:100"><strong><?php esc_html_e('Co Founder', 'legacy-cleaning-company'); ?> &amp; <?php esc_html_e('CEO', 'legacy-cleaning-company'); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:image {"id":128,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url($legacy_cleaning_company_about_image_3); ?>" alt="" class="wp-image-128"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->