<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Assets Helper
 * Helper untuk mengelola CSS dan JavaScript dalam template
 */

if (!function_exists('add_script')) {
    /**
     * Menambahkan script file ke dalam template
     * 
     * @param string|array $scripts Path ke script file (relatif dari base_url)
     */
    function add_script($scripts) {
        $CI =& get_instance();
        
        if (!isset($CI->custom_scripts)) {
            $CI->custom_scripts = array();
        }
        
        if (is_array($scripts)) {
            $CI->custom_scripts = array_merge($CI->custom_scripts, $scripts);
        } else {
            $CI->custom_scripts[] = $scripts;
        }
    }
}

if (!function_exists('add_inline_script')) {
    /**
     * Menambahkan inline script ke dalam template
     * 
     * @param string $script JavaScript code
     */
    function add_inline_script($script) {
        $CI =& get_instance();
        
        if (!isset($CI->inline_scripts)) {
            $CI->inline_scripts = '';
        }
        
        $CI->inline_scripts .= $script . "\n";
    }
}

if (!function_exists('add_page_script')) {
    /**
     * Menambahkan script HTML lengkap ke dalam template
     * 
     * @param string $script HTML script tag lengkap
     */
    function add_page_script($script) {
        $CI =& get_instance();
        
        if (!isset($CI->page_scripts)) {
            $CI->page_scripts = '';
        }
        
        $CI->page_scripts .= $script . "\n";
    }
}

if (!function_exists('add_css')) {
    /**
     * Menambahkan CSS file ke dalam template
     * 
     * @param string|array $styles Path ke CSS file (relatif dari base_url)
     */
    function add_css($styles) {
        $CI =& get_instance();
        
        if (!isset($CI->custom_styles)) {
            $CI->custom_styles = array();
        }
        
        if (is_array($styles)) {
            $CI->custom_styles = array_merge($CI->custom_styles, $styles);
        } else {
            $CI->custom_styles[] = $styles;
        }
    }
}

if (!function_exists('add_inline_css')) {
    /**
     * Menambahkan inline CSS ke dalam template
     * 
     * @param string $css CSS code
     */
    function add_inline_css($css) {
        $CI =& get_instance();
        
        if (!isset($CI->inline_styles)) {
            $CI->inline_styles = '';
        }
        
        $CI->inline_styles .= $css . "\n";
    }
}
