<?php
/**
 * Plugin Name: Botones en el Editor clásico
 * Description: Permite insertar cajas de cita rectangulares en el editor clásico con shortcode y botón en la barra de herramientas.
 * Version: 1.0
 * Author: Santos R. Guerra F.
 * Author URI: https://santosguerra.com/plugins
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

class Saint_Cita_Caja_Classic_Editor {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
    }
    
    public function init() {
        // Shortcode
        add_shortcode('cita_caja', array($this, 'shortcode_cita_caja'));
        // TinyMCE en admin
        if (is_admin()) {
            add_filter('mce_buttons', array($this, 'add_tinymce_button'));
            add_filter('mce_external_plugins', array($this, 'add_tinymce_plugin'));
        }
        // Estilos frontend
        add_action('wp_enqueue_scripts', array($this, 'frontend_styles'));
    }
    
    public function activate() {
        // CSS usando tabla para mejor compatibilidad
        $default_css = '.saint-cita-table {
    width: 30% !important;
    border-collapse: collapse !important;
    margin: 0 !important;
    padding: 0 !important;
}

.saint-cita-celda {
    background-color: #634877 !important;
    color: #F7F4F5 !important;
    text-transform: uppercase !important;
    text-align: center !important;
    padding: 80px 45px !important;
    font-family: "Segoe UI", sans-serif !important;
    font-size: 16px !important;
    line-height: 1.4 !important;
    border: none !important;
    vertical-align: middle !important;
    word-wrap: break-word !important;
}

.saint-cita-left { 
    float: left !important; 
    margin: 0 20px 20px 0 !important;
}

.saint-cita-right { 
    float: right !important; 
    margin: 0 0 20px 20px !important;
}

@media (max-width: 768px) {
    .saint-cita-table {
        width: 100% !important;
        float: none !important;
        margin: 20px 0 !important;
    }
}';
        update_option('saint_cita_css', $default_css);
    }
    
    public function shortcode_cita_caja($atts, $content = null) {
        $atts = shortcode_atts(array(
            'align' => 'left',
            'color' => '#634877'
        ), $atts);
        
        $align_class = ($atts['align'] === 'right') ? 'saint-cita-right' : 'saint-cita-left';
        $style = 'background-color:' . esc_attr($atts['color']) . ';';
        
        return '<table class="saint-cita-table ' . esc_attr($align_class) . '">
            <tr>
                <td class="saint-cita-celda" style="' . $style . '">' . esc_html($content) . '</td>
            </tr>
        </table>';
    }
    
    public function add_tinymce_button($buttons) {
        array_push($buttons, 'saint_cita');
        return $buttons;
    }
    
    public function add_tinymce_plugin($plugins) {
        $plugins['saint_cita'] = plugin_dir_url(__FILE__) . 'saint-tinymce-plugin.js?v=' . time();
        return $plugins;
    }
    
    public function frontend_styles() {
        $custom_css = get_option('saint_cita_css', '');
        if (!empty($custom_css)) {
            // Crear un handle único para los estilos
            wp_register_style('saint-cita-styles', false);
            wp_enqueue_style('saint-cita-styles');
            wp_add_inline_style('saint-cita-styles', $custom_css);
        }
    }
}

new Saint_Cita_Caja_Classic_Editor();