<?php
// Debug script to see the structure of tour details field
require_once( 'wp-load.php' );

// Get one tour that we know has tour details (Catherine Cruise - ID 895)
$post_id = 895;
$tour_details = get_field( 'vet_tour_details', $post_id );

echo "<h2>Debug: Tour Details Structure for Post ID 895</h2>";
echo "<pre>";
var_dump( $tour_details );
echo "</pre>";

// Also check a few other tours
$tours = get_posts( array(
    'post_type' => 'product',
    'posts_per_page' => 3,
    'post_status' => 'publish'
) );

echo "<h2>All tours with tour details:</h2>";
foreach ( $tours as $tour ) {
    $details = get_field( 'vet_tour_details', $tour->ID );
    if ( $details && is_array( $details ) && ! empty( $details ) ) {
        echo "<h3>" . $tour->post_title . " (ID: " . $tour->ID . ")</h3>";
        echo "<pre>";
        var_dump( array_slice( $details, 0, 2 ) );  // Show only first 2 rows
        echo "</pre>";
    }
}

wp_die();
?>
