<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AdminPage {

    public function register() {
        add_action( 'admin_menu', [ $this, 'add_menu' ] );
    }

    public function add_menu() {
        add_menu_page(
            'Odds Comparison',
            'Odds Comparison',
            'manage_options',
            'odds-comparison',
            [ $this, 'render_page' ]
        );
    }

    public function render_page() {
        $oddsService = new OddsService();
        $odds = $oddsService->get_odds();
        ?>
        <div class="wrap">
            <h1>Odds Comparison</h1>

            <table border="1" cellpadding="8">
                <tr>
                    <th>Bookmaker</th>
                    <th>Match</th>
                    <th>Odds</th>
                </tr>

                <?php foreach ( $odds as $item ) : ?>
                    <tr>
                        <td><?php echo esc_html( $item['bookmaker'] ); ?></td>
                        <td><?php echo esc_html( $item['match'] ); ?></td>
                        <td><?php echo esc_html( $item['odds'] ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php
    }
}
