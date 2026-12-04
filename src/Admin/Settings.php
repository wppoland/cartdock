<?php

declare(strict_types=1);

namespace Anchor\Admin;

defined('ABSPATH') || exit;

use Anchor\Contract\HasHooks;

/**
 * Admin settings page registered as a WooCommerce submenu ("WooCommerce >
 * Cartdock"). Stores settings in the `anchor_settings` option (array): the master
 * toggle and the scroll threshold.
 *
 * All output is escaped; all input is sanitised and clamped on save. The screen
 * uses manage_woocommerce so shop managers can configure it.
 */
final class Settings implements HasHooks
{
    private const OPTION = 'anchor_settings';
    private const PAGE   = 'anchor-settings';

    /** Scroll-threshold bounds, in pixels. */
    private const MIN_THRESHOLD = 0;
    private const MAX_THRESHOLD = 5000;

    private ?ProUpsell $proUpsell = null;

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_filter('plugin_action_links_' . plugin_basename(\Anchor\PLUGIN_FILE), [$this, 'actionLinks']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        $this->proUpsell()->registerHooks();
    }

    /**
     * @param array<int|string, string> $links
     * @return array<int|string, string>
     */
    public function actionLinks(array $links): array
    {
        array_unshift($links, sprintf('<a href="%s">%s</a>', esc_url(admin_url('admin.php?page=' . self::PAGE)), esc_html__('Cartdock', 'cartdock')));

        return $links;
    }

    public function enqueueAssets(string $hook): void
    {
        if ($hook !== 'woocommerce_page_' . self::PAGE) {
            return;
        }

        wp_enqueue_style(
            'anchor-admin',
            ANCHOR_URL . 'assets/css/admin.css',
            [],
            \Anchor\VERSION,
        );
    }

    public function addMenuPage(): void
    {
        add_submenu_page(
            'woocommerce',
            __('Cartdock: Sticky Add to Cart Bar', 'cartdock'),
            __('Cartdock', 'cartdock'),
            'manage_woocommerce',
            self::PAGE,
            [$this, 'renderPage'],
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            self::PAGE,
            self::OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
            ],
        );

        // Align the options.php save capability with the menu cap so shop
        // managers (not just admins with manage_options) can save.
        add_filter(
            'option_page_capability_' . self::PAGE,
            static fn (): string => 'manage_woocommerce',
        );
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        $settings = $this->settings();
        ?>
        <div class="wrap anchor-admin">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php $this->proUpsell()->banner(); ?>

            <div class="anchor-intro">
                <p>
                    <?php esc_html_e('Cartdock shows a slim, sticky add-to-cart bar at the bottom of your product pages once the shopper scrolls past the main button. It keeps the price and buy button one tap away on long pages, and stays in sync with WooCommerce variations. The bar is fixed to the viewport, so it never shifts your layout.', 'cartdock'); ?>
                </p>
            </div>

            <div class="anchor-cols">
            <form method="post" action="options.php">
                <?php settings_fields(self::PAGE); ?>

                <div class="anchor-card">
                    <h2><?php esc_html_e('Display', 'cartdock'); ?></h2>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row"><?php esc_html_e('Enable the bar', 'cartdock'); ?></th>
                                <td>
                                    <label for="anchor_enabled">
                                        <input
                                            type="checkbox"
                                            id="anchor_enabled"
                                            name="<?php echo esc_attr(self::OPTION); ?>[enabled]"
                                            value="1"
                                            <?php checked((bool) ($settings['enabled'] ?? false), true); ?>
                                        />
                                        <?php esc_html_e('Show the sticky add-to-cart bar on single product pages.', 'cartdock'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('When off, the bar never renders and its CSS/JS are not loaded, zero front-end impact.', 'cartdock'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="anchor_scroll_threshold"><?php esc_html_e('Scroll threshold (px)', 'cartdock'); ?></label>
                                </th>
                                <td>
                                    <input
                                        type="number"
                                        id="anchor_scroll_threshold"
                                        name="<?php echo esc_attr(self::OPTION); ?>[scroll_threshold]"
                                        value="<?php echo esc_attr((string) (int) ($settings['scroll_threshold'] ?? 300)); ?>"
                                        min="<?php echo esc_attr((string) self::MIN_THRESHOLD); ?>"
                                        max="<?php echo esc_attr((string) self::MAX_THRESHOLD); ?>"
                                        step="10"
                                        class="small-text"
                                    />
                                    <p class="description">
                                        <?php
                                        printf(
                                            /* translators: 1: minimum px, 2: maximum px. */
                                            esc_html__('How far past the main add-to-cart form the shopper must scroll before the bar appears (%1$d, %2$d). 300 is a good default.', 'cartdock'),
                                            (int) self::MIN_THRESHOLD,
                                            (int) self::MAX_THRESHOLD,
                                        );
                                        ?>
                                    </p>
                                    <span class="anchor-hint">
                                        <?php
                                        printf(
                                            /* translators: %s: the configured threshold in pixels, e.g. "300 px". */
                                            esc_html__('Lower means the bar shows up sooner; higher keeps it hidden longer. Right now it appears after %s of scrolling.', 'cartdock'),
                                            '<code>' . esc_html((string) (int) ($settings['scroll_threshold'] ?? 300)) . ' px</code>',
                                        );
                                        ?>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="anchor-card">
                    <h2><?php esc_html_e('Ecosystem integrations', 'cartdock'); ?></h2>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row"><?php esc_html_e('Swift (Buy Now)', 'cartdock'); ?></th>
                                <td>
                                    <?php if (class_exists('\Swift\Plugin')) : ?>
                                        <label for="anchor_enable_swift">
                                            <input
                                                type="checkbox"
                                                id="anchor_enable_swift"
                                                name="<?php echo esc_attr(self::OPTION); ?>[enable_swift_integration]"
                                                value="1"
                                                <?php checked((bool) ($settings['enable_swift_integration'] ?? true), true); ?>
                                            />
                                            <?php esc_html_e('Show the Swift Buy Now button in the sticky bar.', 'cartdock'); ?>
                                        </label>
                                        <p class="description">
                                            <?php esc_html_e('Swift is active. On simple products the bar shows its Buy Now button next to Add to cart.', 'cartdock'); ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="description">
                                            <?php
                                            printf(
                                                /* translators: %s: partner plugin name, linked to its search on the Add Plugins screen. */
                                                esc_html__('Install %s to add a Buy Now button next to Add to cart in the sticky bar.', 'cartdock'),
                                                '<a href="' . esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Swift - Buy Now Button for WooCommerce') . '&tab=search&type=term')) . '">' . esc_html('Swift - Buy Now Button for WooCommerce') . '</a>'
                                            );
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php
                /**
                 * Fires inside the Cartdock settings form, after the core cards and
                 * before the submit button. Add-ons render their own settings
                 * cards here; their fields share the `anchor_settings` option and
                 * are preserved on save via the `anchor_sanitize_settings` filter.
                 *
                 * @param array<string, mixed> $settings Resolved settings (defaults merged with stored).
                 * @param string               $option   The shared option name.
                 */
                do_action('anchor_admin_settings_after_cards', $settings, self::OPTION);
                ?>

                <?php submit_button(); ?>
            </form>

                <?php $this->proUpsell()->aside(); ?>
            </div>

            <?php $this->proUpsell()->cards(); ?>
        </div>
        <?php
    }

    /**
     * Sanitises, validates and clamps the submitted settings before save.
     *
     * @param mixed $raw
     * @return array<string, mixed>
     */
    public function sanitize(mixed $raw): array
    {
        if (! is_array($raw)) {
            $raw = [];
        }

        $threshold = isset($raw['scroll_threshold']) ? (int) $raw['scroll_threshold'] : 300;
        $threshold = max(self::MIN_THRESHOLD, min(self::MAX_THRESHOLD, $threshold));

        $sanitized = [
            'enabled'                  => ! empty($raw['enabled']),
            'scroll_threshold'         => $threshold,
            // The checkbox is only printed while Swift is active; saving the
            // screen without it must not switch the integration off.
            'enable_swift_integration' => class_exists('\\Swift\\Plugin')
                ? ! empty($raw['enable_swift_integration'])
                : (bool) ($this->settings()['enable_swift_integration'] ?? true),
        ];

        /**
         * Filters the sanitised Cartdock settings before they are saved.
         *
         * Add-ons that render fields into the shared `anchor_settings` option use
         * this to validate and re-attach their own keys, which the core
         * sanitiser otherwise drops.
         *
         * @param array<string, mixed> $sanitized The core plugin's clean settings.
         * @param array<string, mixed> $raw       The raw submitted values.
         * @return array<string, mixed>
         */
        $filtered = apply_filters('anchor_sanitize_settings', $sanitized, $raw);

        return is_array($filtered) ? $filtered : $sanitized;
    }

    /**
     * Stored settings merged over packaged defaults.
     *
     * @return array<string, mixed>
     */
    private function settings(): array
    {
        $stored = get_option(self::OPTION, []);

        if (! is_array($stored)) {
            $stored = [];
        }

        /** @var array<string, mixed> $defaults */
        $defaults = require ANCHOR_DIR . 'config/defaults.php';

        return array_merge($defaults, $stored);
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Cartdock - Sticky Add to Cart for WooCommerce',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'cartdock'),
                '<a href="https://plogins.com/cartdock/privacy/">plogins.com/cartdock/privacy/</a>',
            ))),
        );
    }
}
