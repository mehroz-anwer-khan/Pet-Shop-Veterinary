<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_action( 'tgmpa_register', 'jinx_register_required_plugins' );

if(!function_exists('lasf_get_plugin_source')){
    function lasf_get_plugin_source( $new, $initial, $plugin_name, $type = 'source'){
        if(isset($new[$plugin_name], $new[$plugin_name][$type]) && version_compare($initial[$plugin_name]['version'], $new[$plugin_name]['version']) < 0 ){
            return $new[$plugin_name][$type];
        }
        else{
            return $initial[$plugin_name][$type];
        }
    }
}

add_filter('Lakit_Theme_Manager/required_plugins', function (){
    return [
        'lastudio-element-kit'      => 'lastudio-element-kit/lastudio-element-kit.php',
        'revslider'                 => 'revslider/revslider.php',
        'jinx-demo-data'            => 'jinx-demo-data/index.php',
        'lastudio-pagespeed'        => 'lastudio-pagespeed/lastudio-pagespeed.php',
        'lastudio-updater'          => 'lastudio-updater/lastudio-updater.php',
    ];
});

if(!function_exists('jinx_register_required_plugins')){

    function jinx_register_required_plugins() {

        $initial_required = array(
            'lastudio-element-kit' => array(
                'source'    => 'https://apiproxy.la-studioweb.com/shared/plugins/lastudio-element-kit_v1.5.4.zip',
                'version'   => '1.5.4'
            ),
            'revslider' => array(
                'source'    => 'https://apiproxy.la-studioweb.com/shared/plugins/revslider_v6.7.32.zip',
                'version'   => '6.7.34'
            ),
            'jinx-demo-data' => array(
                'source'    => 'https://apiproxy.la-studioweb.com/shared/plugins/jinx-demo-data_v1.0.0.zip',
                'version'   => '1.0.0'
            ),
            'lastudio-pagespeed' => array(
                'source'    => 'https://apiproxy.la-studioweb.com/shared/plugins/lastudio-pagespeed_v1.1.3.zip',
                'version'   => '1.1.3'
            ),
            'lastudio-updater' => array(
                'source'    => 'https://apiproxy.la-studioweb.com/shared/plugins/lastudio-updater_v1.0.0.zip',
                'version'   => '1.0.2'
            )
        );

        $from_option = get_option('jinx_required_plugins_list', $initial_required);

        $plugins = array();

        $plugins[] = array(
            'name' 					=> esc_html_x('Elementor', 'admin-view', 'jinx'),
            'slug' 					=> 'elementor',
            'required' 				=> true
        );

        $plugins[] = array(
            'name'     				=> esc_html_x('LA-Studio Element Kit for Elementor', 'admin-view', 'jinx'),
            'slug'     				=> 'lastudio-element-kit',
            'source'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-element-kit'),
            'required'				=> true,
            'version'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-element-kit', 'version')
        );

        $plugins[] = array(
            'name'     				=> esc_html_x('WooCommerce', 'admin-view', 'jinx'),
            'slug'     				=> 'woocommerce',
            'required' 				=> false
        );

        $plugins[] = array(
            'name'     				=> esc_html_x('Jinx Package Demo Data', 'admin-view', 'jinx'),
            'slug'					=> 'jinx-demo-data',
            'source'				=> lasf_get_plugin_source($from_option, $initial_required, 'jinx-demo-data'),
            'required'				=> false,
            'version'				=> lasf_get_plugin_source($from_option, $initial_required, 'jinx-demo-data', 'version')
        );

        $plugins[] = array(
            'name'     				=> esc_html_x('Envato Market', 'admin-view', 'jinx'),
            'slug'     				=> 'envato-market',
            'source'   				=> 'https://envato.github.io/wp-envato-market/dist/envato-market.zip',
            'required' 				=> false,
            'version' 				=> '2.0.12'
        );

        $plugins[] = array(
            'name' 					=> esc_html_x('Contact Form 7', 'admin-view', 'jinx'),
            'slug' 					=> 'contact-form-7',
            'required' 				=> false
        );

        $plugins[] = array(
            'name'					=> esc_html_x('Slider Revolution', 'admin-view', 'jinx'),
            'slug'					=> 'revslider',
            'source'				=> lasf_get_plugin_source($from_option, $initial_required, 'revslider'),
            'required'				=> false,
            'version'				=> lasf_get_plugin_source($from_option, $initial_required, 'revslider', 'version')
        );

        $plugins[] = array(
            'name'					=> esc_html_x('LA-Studio Pagespeed', 'admin-view', 'jinx'),
            'slug'					=> 'lastudio-pagespeed',
            'source'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-pagespeed'),
            'required'				=> false,
            'version'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-pagespeed', 'version')
        );

        $plugins[] = array(
            'name'					=> esc_html_x('LA-Studio Updater', 'admin-view', 'zumma'),
            'slug'					=> 'lastudio-updater',
            'source'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-updater'),
            'required'				=> false,
            'version'				=> lasf_get_plugin_source($from_option, $initial_required, 'lastudio-updater', 'version')
        );

        $config = array(
            'id'           				=> 'jinx',
            'default_path' 				=> '',
            'menu'         				=> 'tgmpa-install-plugins',
            'has_notices'  				=> true,
            'dismissable'  				=> true,
            'dismiss_msg'  				=> '',
            'is_automatic' 				=> false,
            'message'      				=> ''
        );

        tgmpa( $plugins, $config );

    }

}
