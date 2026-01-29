<?php
/**
 * Plugin Name: Assignment Sigma Uday
 * Description: WordPress New Plugin Try
 * Version: 1
 * Author: Uday
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


require_once plugin_dir_path( __FILE__ ) . 'src/Core/Plugin.php';


require_once plugin_dir_path( __FILE__ ) . 'src/Admin/AdminPage.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Admin/SettingsPage.php';

require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Scraper/BaseScraper.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Scraper/OddsCheckerScraper.php';

require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceOne.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceTwo.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceThree.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceFour.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceFive.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceSix.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceSeven.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceEight.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/SourceNine.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/Sources/OddsChecker.php';


require_once plugin_dir_path( __FILE__ ) . 'src/Odds/OddsConverter.php';
require_once plugin_dir_path( __FILE__ ) . 'src/Odds/OddsService.php';

add_action( 'plugins_loaded', function () {

    if ( class_exists( 'Plugin' ) ) {
        $plugin = new Plugin();
        $plugin->run();
    }

    if ( class_exists( 'SettingsPage' ) ) {
        new SettingsPage();
    }

});
