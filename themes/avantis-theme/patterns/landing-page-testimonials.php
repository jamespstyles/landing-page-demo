<?php
/**
 * Title: Landing Page Testimonials
 * Slug: avantis-theme/landing-page-testimonials
 * Categories: landing-page
 *
 * @package AvantisTheme
 */
?>

<!-- wp:query {"queryId":0,"query":{"perPage":3,"pages":"1","offset":0,"postType":"avantis-testimonial","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"parents":[],"format":[]},"metadata":{"name":"Testimonials"},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"style":{"spacing":{"padding":{"top":"var:preset|spacing|24","bottom":"var:preset|spacing|24"}}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"20rem"}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|24","bottom":"var:preset|spacing|24"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--24);margin-bottom:var(--wp--preset--spacing--24)"><!-- wp:post-featured-image {"aspectRatio":"1","width":"100px","height":"100px","scale":"contain","sizeSlug":"thumbnail","style":{"border":{"width":"0px","style":"none","radius":{"topLeft":"100px","topRight":"100px","bottomLeft":"100px","bottomRight":"100px"}},"spacing":{"margin":{"bottom":"var:preset|spacing|8"}}}} /-->

<!-- wp:post-title /-->

<!-- wp:avantis-theme/testimonial-role {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"}}}} /-->

<!-- wp:post-content {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}}} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"align":"center","placeholder":"Add text or blocks that will display when a query returns no results."} -->
<p class="has-text-align-center"></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
