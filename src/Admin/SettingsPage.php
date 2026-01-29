<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SettingsPage {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    public function add_menu() {
        add_submenu_page(
            'odds-comparison',
            'Odds Comparison Settings',
            'Settings',
            'manage_options',
            'odds-comparison-settings',
            [ $this, 'render_page' ]
        );
    }

    public function register_settings() {
        register_setting( 'odds_settings_group', 'wpodds_settings' );
    }

    public function render_page() {

        $options = get_option( 'wpodds_settings', [] );

        $enabled = $options['enabled'] ?? [];
        $links   = $options['links'] ?? [];
        $markets = $options['markets'] ?? '';
        ?>
        <div class="wrap">
            <h1>Odds Comparison Settings</h1>

            <form method="post" action="options.php">
                <?php settings_fields( 'odds_settings_group' ); ?>

                <h2>Enabled Bookmakers</h2>

                <?php foreach ( $this->get_bookmakers() as $key => $label ) : ?>
                    <label>
                        <input type="checkbox"
                               name="wpodds_settings[enabled][]"
                               value="<?php echo esc_attr( $key ); ?>"
                               <?php checked( in_array( $key, $enabled ) ); ?>>
                        <?php echo esc_html( $label ); ?>
                    </label><br>
                <?php endforeach; ?>

                <h2>Bookmaker Links</h2>

                <?php foreach ( $this->get_bookmakers() as $key => $label ) : ?>
                    <p>
                        <strong><?php echo esc_html( $label ); ?></strong><br>
                        <input type="text"
                               name="wpodds_settings[links][<?php echo esc_attr( $key ); ?>]"
                               value="<?php echo esc_attr( $links[ $key ] ?? '' ); ?>"
                               style="width:400px;">
                    </p>
                <?php endforeach; ?>

                <h2>Market Selection</h2>

                <p>
                    Markets to show
                </p>
                <input type="text"
                       name="wpodds_settings[markets]"
                       value="<?php echo esc_attr( $markets ); ?>"
                       style="width:400px;">

                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    private function get_bookmakers() {
        return [
            'bookie_a' => 'Bookmaker A',
            'bookie_b' => 'Bookmaker B',
            'bookie_c' => 'Bookmaker C',
            'bookie_d' => 'Bookmaker D',
            'bookie_e' => 'Bookmaker E',
            'bookie_f' => 'Bookmaker F',
            'bookie_g' => 'Bookmaker G',
            'bookie_h' => 'Bookmaker H',
            'bookie_i' => 'Bookmaker I',
            'bookie_j' => 'Bookmaker J',
        ];
    }
}
