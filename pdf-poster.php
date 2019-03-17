<?php 
/*
 * Plugin Name: PDF poster free
 * Plugin URI:  http://1infosoft.com/
 * Description: You can easily embed/ show pdf file in your wordress website using this plugin.
 * Version:     1.1
 * Author:      Abu Hayat polash
 * Author URI:  http://abuhayatpolash.com
 * License:     GPLv3
 */
 
/*Some Set-up*/
define('PDFP_PLUGIN_DIR', WP_PLUGIN_URL . '/' . plugin_basename( dirname(__FILE__) ) . '/' ); 


function wpdocs_theme_name_scripts() {
    wp_enqueue_style( 'style-name', PDFP_PLUGIN_DIR."style/stl.css" );

}
add_action( 'wp_enqueue_scripts', 'wpdocs_theme_name_scripts' );


//Remove post update massage and link
function pdfp_updated_messages( $messages ) {
 $messages['pdfposter'][1] = __('Updated ');
return $messages;
}
add_filter('post_updated_messages','pdfp_updated_messages');



/*-------------------------------------------------------------------------------*/
/*   Register Custom Post Types
/*-------------------------------------------------------------------------------*/	   
add_action( 'init', 'pdfp_create_post_type' );
function pdfp_create_post_type() {
		register_post_type( 'pdfposter',
				array(
						'labels' => array(
								'name' => __( 'PDF Poster'),
								'singular_name' => __( 'Pdf Poster' ),
								'add_new' => __( 'Add New Pdf' ),
								'add_new_item' => __( 'Add New Pdf' ),
								'edit_item' => __( 'Edit' ),
								'new_item' => __( 'New Pdf' ),
								'view_item' => __( 'View Pdf' ),
								'search_items'       => __( 'Search Pdf'),
								'not_found' => __( 'Sorry, we couldn\'t find the Pdf file you are looking for.' )
						),
				'public' => false,
				'show_ui' => true, 									
				'publicly_queryable' => true,
				'exclude_from_search' => true,
				'menu_position' => 14,
				'menu_icon' =>PDFP_PLUGIN_DIR .'/img/icn.png',
				'has_archive' => false,
				'hierarchical' => false,
				'capability_type' => 'post',
				'rewrite' => array( 'slug' => 'pdfposter' ),
				'supports' => array( 'title' )
				)
		);
}	
			
/*-------------------------------------------------------------------------------*/
/*  Metabox
/*-------------------------------------------------------------------------------*/			
include_once('metabox/metabox-code.php');
include_once('metabox/meta-box-class/my-meta-box-class.php');
include_once('metabox/class-usage-demo.php');
//include_once('tinymce/ewic-tinymce.php');

/*-------------------------------------------------------------------------------*/
/*   Hide & Disabled View, Quick Edit and Preview Button
/*-------------------------------------------------------------------------------*/
function pdfp_remove_row_actions( $idtions ) {
	global $post;
    if( $post->post_type == 'pdfposter' ) {
		unset( $idtions['view'] );
		unset( $idtions['inline hide-if-no-js'] );
	}
    return $idtions;
}

if ( is_admin() ) {
add_filter( 'post_row_actions','pdfp_remove_row_actions', 10, 2 );}

/*-------------------------------------------------------------------------------*/
/* HIDE everything in PUBLISH metabox except Move to Trash & PUBLISH button
/*-------------------------------------------------------------------------------*/

function pdfp_hide_publishing_actions(){
        $my_post_type = 'pdfposter';
        global $post;
        if($post->post_type == $my_post_type){
            echo '
                <style type="text/css">
                    #misc-publishing-actions,
                    #minor-publishing-actions{
                        display:none;
                    }
                </style>
            ';
        }
}
add_action('admin_head-post.php', 'pdfp_hide_publishing_actions');
add_action('admin_head-post-new.php', 'pdfp_hide_publishing_actions');	

/*-------------------------------------------------------------------------------*/
/* code for change publish button to save.
/*-------------------------------------------------------------------------------*/
 
add_filter( 'gettext', 'pdfp_change_publish_button', 10, 2 );

function pdfp_change_publish_button( $translation, $text ) {
if ( 'pdfposter' == get_post_type())
if ( $text == 'Publish' )
    return 'Save';

return $translation;
}
/*-------------------------------------------------------------------------------*/
/* Lets register our shortcode
/*-------------------------------------------------------------------------------*/ 
function pdfp_cpt_content_func($atts){
	extract( shortcode_atts( array(

		'id' => null,

	), $atts ) ); 

?>
<?php ob_start(); ?>
<?php if(!empty(get_post_meta($id,'meta-image', true))){?>
	<div id="buttons" style="margin-bottom:10px;  text-align: center;">
	<?php if(!empty(get_post_meta($id,'pdfp_onei_pp_pgname', true))):?>File name :  <?php $url =get_post_meta($id,'meta-image', true);$name = basename($url); echo $name; ?><br/> <?php endif;?>


	<?php if(!empty(get_post_meta($id,'pdfp_onei_pp_download_button', true))):?><a style="margin-bottom: 10px;" download href="<?php echo get_post_meta($id,'meta-image', true); ?>" class="btn blue">Download PDF File</a><br/><?php endif;?>
	<?php
	$file_name=get_post_meta($id,'meta-image', true);
	$pdf_height=get_post_meta($id,'pdfp_onei_pp_height', true);
	$pdf_width=get_post_meta($id,'pdfp_onei_pp_width', true);
	$pdf_download=get_post_meta($id,'pdfp_onei_pp_download_button', true);
	$print=get_post_meta($id,'pdfp_onei_pp_print', true);
	$openfile="true";

  if (empty($pdf_height)) {$pdf_height = '1300';}
  if (empty($pdf_width)) {$pdf_width = '100%';}
  if ($pdf_download=="on") {$pdf_download='true';}else{$pdf_download='false';}
  if ($print=="on") {$print='true';}else{$print='false';}
  
  $viewer_base_url= plugins_url()."/pdf-poster/pdfjs/web/viewer.php"; $final_url = $viewer_base_url."?file=".$file_name."&download=".$pdf_download."&print=".$print."&openfile=".$openfile;
  
	?>
	<a href="<?php echo $final_url; ?>">View Fullscreen</a><br /><iframe width="<?php echo $pdf_width;?>" height="<?php echo $pdf_height;?>" src="<?php echo $final_url;?>"></iframe>
	</div>
<?php } else { echo "<h3>Oops ! You forgot to select a pdf file. </h3>";}?>

<?php $output = ob_get_clean();return $output;//print $output; // debug ?>
<?php
}
add_shortcode('pdf','pdfp_cpt_content_func');


// ONLY MOVIE CUSTOM TYPE POSTS
add_filter('manage_pdfposter_posts_columns', 'ST4_columns_head_only_pdfposter', 10);
add_action('manage_pdfposter_posts_custom_column', 'ST4_columns_content_only_pdfposter', 10, 2);
 
// CREATE TWO FUNCTIONS TO HANDLE THE COLUMN
function ST4_columns_head_only_pdfposter($defaults) {
    $defaults['directors_name'] = 'ShortCode';
    return $defaults;
}
function ST4_columns_content_only_pdfposter($column_name, $post_ID) {
    if ($column_name == 'directors_name') {
        // show content of 'directors_name' column
		echo '<input onClick="this.select();" value="[pdf id='. $post_ID . ']" >';
    }
}

/*-------------------------------------------------------------------------------*/
// sub menu page
/*-------------------------------------------------------------------------------*/
add_action('admin_menu', 'pdfp_custom_submenu_page');

function pdfp_custom_submenu_page() {
	add_submenu_page( 'edit.php?post_type=pdfposter', 'Developer', 'Developer', 'manage_options', 'pdfp-submenu-page', 'pdfp_submenu_page_callback' );
}

function pdfp_submenu_page_callback() {
	
	echo '<div class="wrap"><div id="icon-tools" class="icon32"></div>';
		echo '<h2>Developer</h2>
		<h2>Md Abu hayat polash</h2>
		<h4>Professional Web Developer (Freelancer)</h4>
		<h5>Web : <a href="http://abuhayatpolash.com">www.abuhayatpolash.com</h5></a>
		<h5>Hire Me : <a href="http://fiverr.com/abuhayat">www.fiverr.com/abuhayat</h5></a>
		Email: <a href="mailto:abuhayat.du@gmail.com">abuhayat.du@gmail.com </a>
		<h5>Skype: ah_polash</h5> 
		<br />
		
		';
	echo '</div>';

}
/*-------------------------------------------------------------------------------*/
// Dashboard widget
/*-------------------------------------------------------------------------------*/


function pdfp_add_dashboard_widgets() {
 	wp_add_dashboard_widget( 'pdfp_example_dashboard_widget', 'Support PDF Poster', 'pdfp_dashboard_widget_function' );
 
 	global $wp_meta_boxes;
 	$normal_dashboard = $wp_meta_boxes['dashboard']['normal']['core'];
 	$example_widget_backup = array( 'pdfp_example_dashboard_widget' => $normal_dashboard['pdfp_example_dashboard_widget'] );
 	unset( $normal_dashboard['pdfp_example_dashboard_widget'] );
	$sorted_dashboard = array_merge( $example_widget_backup, $normal_dashboard );
 	$wp_meta_boxes['dashboard']['normal']['core'] = $sorted_dashboard;
} 
function pdfp_dashboard_widget_function() {

	// Display whatever it is you want to show.
	echo '
<p>It is hard to continue development and support for this plugin without contributions from users like you. If you enjoy using the plugin and find it useful, please consider support by <b>DONATION</b> Or <b>BUY THE PRO VERSION (NO AD )</b> of the Plugin. Your support will help encourage and support the plugin’s continued development and better user support.</p>
<p>You dont have to visit my store! You can buy it form HERE. Just click "I want this" button Below.</p>
<div style="text-align:center">
<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
<input type="hidden" name="cmd" value="_s-xclick">
<input type="hidden" name="hosted_button_id" value="6EECQ2TRY3VKY">
<input type="image" src="https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
<img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1">
</form>

</div>
<br />
<script src="https://gumroad.com/js/gumroad-embed.js"></script>
<div class="gumroad-product-embed" data-gumroad-product-id="zUvK"><a href="https://gumroad.com/l/zUvK">Loading...</a></div>
	
	';
}
add_action( 'wp_dashboard_setup', 'pdfp_add_dashboard_widgets' );

/*-------------------------------------------------------------------------------*/
/*  Adds a box to the main column on the Post and Page edit screens.
/*-------------------------------------------------------------------------------*/
function pdfp_myplugin_add_meta_box() {
	add_meta_box(
		'donation',
		__( 'BUY NOw', 'myplugin_textdomain' ),
		'pdfp_callback_donation',
		'pdfposter'
	);	
	add_meta_box(
		'myplugin_sectionid',
		__( 'Hire me to customize the plugin or other task at Upwork.', 'myplugin_textdomain' ),
		'pdfp_myplugin_meta_box_callback',
		'pdfposter',
		'side'
	);
	add_meta_box(
		'myplugin',
		__( 'Check Out our other services', 'myplugin_textdomain' ),
		'pdfp_callback',
		'pdfposter',
		'side'
	);		
}
add_action( 'add_meta_boxes', 'pdfp_myplugin_add_meta_box' );
function pdfp_callback_donation( ) {echo'<script src="https://gumroad.com/js/gumroad-embed.js"></script>
<div class="gumroad-product-embed" data-gumroad-product-id="zUvK"><a href="https://gumroad.com/l/zUvK">Loading...</a></div>
';};
function pdfp_myplugin_meta_box_callback( ) {echo'<a href="https://www.upwork.com/freelancers/~01c73e1e24504a195e"><img src="'.PDFP_PLUGIN_DIR.'/img/upwork.png" ></a>';};
function pdfp_callback( ) {echo '<a href="http://1infosoft.com"><img src="'.PDFP_PLUGIN_DIR .'/img/logo.png'.'" alt="" width="100%"/></a>
<p>We Create Amazing WordPress Stuff, Do Web & Mobile App Development.</p>

';};
add_action( 'admin_notices', 'pdfp_review_request' );
function pdfp_review_request(){


    ?>
    <style type="text/css">
        .sfReviewButton{
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -ms-touch-action: manipulation;
            touch-action: manipulation;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            color: #fff;
            background-color: #5bc0de;
            border-color: #46b8da;
            text-decoration: none;
        }

        .sfReviewButton:hover{
            color: #fff;
            background-color: #31b0d5;
            border-color: #269abc;
        }
    </style>
        <div class="notice notice-info is-dismissable sfReviewNotice" style="clear:both; padding-bottom:0;">
            <div style="padding-top: 5px;">
                <img style="display: inline-block;width:128px;vertical-align: top;" src="https://ps.w.org/pdf-poster/assets/icon-128x128.png">

                <table style="width:calc(100% - 135px);float:right;">
                    <tbody  style="width:calc(100% - 135px);">
                        <tr>
                            <td>
                                <div style="display: inline-block; vertical-align: top;"><span style="font-size: 24px;font-family: Verdana">Are you enjoying PDF poster Plugin ?</span></div>
                            </td>

                        </tr>
                        <tr>
                            <td style="border: 1px dashed #dddddd;height: 60px;vertical-align: top; width: 50%;">
                                <div style="text-align: left;margin-top:5px;padding:1px;">
                                    <span style="font-size: 15px;color:#666666">Yes I Am =)</span>
                                    <div style="text-align: center">
                                        <a target="_blank" class="sfReviewButton" href="https://wordpress.org/support/plugin/pdf-poster/reviews/?filter=5">Great!! could you leave a review?</a>
                                    </div>

                                </div>
                            </td>
                            <td style="border: 1px dashed #dddddd;height: 60px;vertical-align: top;width: 50%;">
                                <div style="text-align: left;margin-top:5px;padding:1px;">
                                    <span style="font-size: 15px;color:#666666">No i am not =(</span>
                                    <div style="text-align: center">
                                        <a target="_blank" class="sfReviewButton" href="https://docs.google.com/forms/d/1tZ3o_JXDppPZEz0oS1W2ZXt3NGFmTsySr8oyNJBYwCE/">Sorry for that! what can we do to improve?</a>
                                    </div>

                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
		</div>

    <?php
}