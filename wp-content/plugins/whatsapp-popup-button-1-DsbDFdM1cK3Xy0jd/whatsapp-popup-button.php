<?php
/**
 * Plugin Name: WhatsApp Popup Button
 * Description: Tombol WhatsApp mengambang dengan popup pesan untuk website WordPress.
 * Version: 1.0.0
 * Author: OpenAI
 * License: GPLv2 or later
 * Text Domain: whatsapp-popup-button
 */

if (!defined('ABSPATH')) {
    exit;
}

class WhatsApp_Popup_Button {
    const OPTION = 'wapb_settings';

    public function __construct() {
        add_action('admin_menu', array($this, 'admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_footer', array($this, 'render_popup'));
    }

    private function defaults() {
        return array(
            'phone' => '',
            'message' => 'Halo! Saya ingin bertanya mengenai produk/layanan Anda.',
            'title' => 'Ada yang bisa kami bantu?',
            'subtitle' => 'Chat kami melalui WhatsApp.',
            'button_text' => 'Chat WhatsApp',
            'delay' => 2,
            'position' => 'right',
            'show_label' => 1,
            'enabled' => 1,
        );
    }

    private function settings() {
        return wp_parse_args(get_option(self::OPTION, array()), $this->defaults());
    }

    public function admin_menu() {
        add_options_page(
            'WhatsApp Popup',
            'WhatsApp Popup',
            'manage_options',
            'whatsapp-popup-button',
            array($this, 'settings_page')
        );
    }

    public function register_settings() {
        register_setting('wapb_group', self::OPTION, array($this, 'sanitize_settings'));
    }

    public function sanitize_settings($input) {
        $defaults = $this->defaults();
        $output = array();
        $output['phone'] = isset($input['phone']) ? preg_replace('/[^0-9]/', '', $input['phone']) : '';
        $output['message'] = isset($input['message']) ? sanitize_textarea_field($input['message']) : $defaults['message'];
        $output['title'] = isset($input['title']) ? sanitize_text_field($input['title']) : $defaults['title'];
        $output['subtitle'] = isset($input['subtitle']) ? sanitize_text_field($input['subtitle']) : $defaults['subtitle'];
        $output['button_text'] = isset($input['button_text']) ? sanitize_text_field($input['button_text']) : $defaults['button_text'];
        $output['delay'] = isset($input['delay']) ? min(60, max(0, absint($input['delay']))) : 2;
        $output['position'] = (isset($input['position']) && $input['position'] === 'left') ? 'left' : 'right';
        $output['show_label'] = !empty($input['show_label']) ? 1 : 0;
        $output['enabled'] = !empty($input['enabled']) ? 1 : 0;
        return $output;
    }

    public function settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        $s = $this->settings();
        ?>
        <div class="wrap">
            <h1>WhatsApp Popup</h1>
            <p>Atur tombol WhatsApp yang tampil mengambang di website Anda.</p>
            <form method="post" action="options.php">
                <?php settings_fields('wapb_group'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="wapb-phone">Nomor WhatsApp</label></th>
                        <td>
                            <input id="wapb-phone" class="regular-text" type="text" name="<?php echo esc_attr(self::OPTION); ?>[phone]" value="<?php echo esc_attr($s['phone']); ?>" placeholder="6281234567890">
                            <p class="description">Gunakan kode negara tanpa tanda +, spasi, atau strip. Contoh Indonesia: 6281234567890.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="wapb-title">Judul popup</label></th>
                        <td><input id="wapb-title" class="regular-text" type="text" name="<?php echo esc_attr(self::OPTION); ?>[title]" value="<?php echo esc_attr($s['title']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="wapb-subtitle">Deskripsi popup</label></th>
                        <td><input id="wapb-subtitle" class="regular-text" type="text" name="<?php echo esc_attr(self::OPTION); ?>[subtitle]" value="<?php echo esc_attr($s['subtitle']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="wapb-message">Pesan otomatis</label></th>
                        <td><textarea id="wapb-message" class="large-text" rows="3" name="<?php echo esc_attr(self::OPTION); ?>[message]"><?php echo esc_textarea($s['message']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="wapb-button-text">Teks tombol</label></th>
                        <td><input id="wapb-button-text" class="regular-text" type="text" name="<?php echo esc_attr(self::OPTION); ?>[button_text]" value="<?php echo esc_attr($s['button_text']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="wapb-delay">Waktu popup muncul</label></th>
                        <td><input id="wapb-delay" type="number" min="0" max="60" name="<?php echo esc_attr(self::OPTION); ?>[delay]" value="<?php echo esc_attr($s['delay']); ?>"> detik <p class="description">Isi 0 agar popup langsung tersedia saat halaman dibuka.</p></td>
                    </tr>
                    <tr>
                        <th scope="row">Posisi tombol</th>
                        <td>
                            <label><input type="radio" name="<?php echo esc_attr(self::OPTION); ?>[position]" value="right" <?php checked($s['position'], 'right'); ?>> Kanan bawah</label><br>
                            <label><input type="radio" name="<?php echo esc_attr(self::OPTION); ?>[position]" value="left" <?php checked($s['position'], 'left'); ?>> Kiri bawah</label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Tampilan</th>
                        <td>
                            <label><input type="checkbox" name="<?php echo esc_attr(self::OPTION); ?>[show_label]" value="1" <?php checked($s['show_label'], 1); ?>> Tampilkan label “Chat dengan kami”</label><br>
                            <label><input type="checkbox" name="<?php echo esc_attr(self::OPTION); ?>[enabled]" value="1" <?php checked($s['enabled'], 1); ?>> Aktifkan fitur popup</label>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Simpan Pengaturan'); ?>
            </form>
            <hr>
            <p><strong>Catatan:</strong> Nomor WhatsApp harus diisi agar tombol dapat mengarahkan pengunjung ke chat yang benar.</p>
        </div>
        <?php
    }

    public function enqueue_assets() {
        $s = $this->settings();
        if (empty($s['enabled']) || empty($s['phone'])) {
            return;
        }
        $url = plugin_dir_url(__FILE__);
        wp_enqueue_style('wapb-style', $url . 'assets/whatsapp-popup.css', array(), '1.0.0');
        wp_enqueue_script('wapb-script', $url . 'assets/whatsapp-popup.js', array(), '1.0.0', true);
        wp_localize_script('wapb-script', 'WAPB_CONFIG', array(
            'delay' => (int) $s['delay'],
        ));
    }

    public function render_popup() {
        $s = $this->settings();
        if (empty($s['enabled']) || empty($s['phone'])) {
            return;
        }
        $chat_url = 'https://wa.me/' . rawurlencode($s['phone']) . '?text=' . rawurlencode($s['message']);
        $position_class = $s['position'] === 'left' ? 'wapb-left' : 'wapb-right';
        ?>
        <div class="wapb-widget <?php echo esc_attr($position_class); ?>" id="wapb-widget">
            <div class="wapb-card" id="wapb-card" aria-hidden="true">
                <button class="wapb-close" id="wapb-close" type="button" aria-label="Tutup popup">&times;</button>
                <div class="wapb-card-head">
                    <span class="wapb-avatar" aria-hidden="true">W</span>
                    <div>
                        <strong><?php echo esc_html($s['title']); ?></strong>
                        <small><?php echo esc_html($s['subtitle']); ?></small>
                    </div>
                </div>
                <div class="wapb-card-body">
                    <p>Halo! Silakan klik tombol di bawah untuk memulai percakapan.</p>
                    <a class="wapb-chat-link" href="<?php echo esc_url($chat_url); ?>" target="_blank" rel="noopener noreferrer">
                        <span aria-hidden="true">➤</span> <?php echo esc_html($s['button_text']); ?>
                    </a>
                </div>
            </div>
            <?php if (!empty($s['show_label'])) : ?>
                <span class="wapb-label">Chat dengan kami</span>
            <?php endif; ?>
            <button class="wapb-fab" id="wapb-toggle" type="button" aria-label="Buka chat WhatsApp" aria-expanded="false">
                <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3.2A12.4 12.4 0 0 0 5.3 21.9L3.7 28l6.3-1.6A12.4 12.4 0 1 0 16 3.2Zm0 22.5c-1.9 0-3.7-.5-5.3-1.5l-.4-.2-3.7 1 1-3.6-.2-.4A10.2 10.2 0 1 1 16 25.7Zm5.6-7.6c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.2-.7-1.7-1-2.3-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.2.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.2-.3-.3-.6-.5Z"/></svg>
            </button>
        </div>
        <?php
    }
}

new WhatsApp_Popup_Button();
