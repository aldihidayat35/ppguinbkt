<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller untuk menangani assets dan template
 */
class MY_Controller extends CI_Controller {

    protected $data = array();
    protected $custom_scripts = array();
    protected $custom_styles = array();
    protected $inline_scripts = '';
    protected $inline_styles = '';
    protected $page_scripts = '';

    public function __construct() {
        parent::__construct();
        $this->load->helper('assets');
    }

    /**
     * Load template dengan data dan assets
     */
    protected function load_template($template, $data = array()) {
        // Merge data
        $this->data = array_merge($this->data, $data);
        
        // Tambahkan assets ke data
        $this->data['custom_scripts'] = $this->custom_scripts;
        $this->data['custom_styles'] = $this->custom_styles;
        $this->data['inline_scripts'] = $this->inline_scripts;
        $this->data['inline_styles'] = $this->inline_styles;
        $this->data['page_scripts'] = $this->page_scripts;
        
        // Load template
        $this->load->view($template, $this->data);
    }

    /**
     * Menambahkan script file
     */
    protected function add_script($scripts) {
        if (is_array($scripts)) {
            $this->custom_scripts = array_merge($this->custom_scripts, $scripts);
        } else {
            $this->custom_scripts[] = $scripts;
        }
    }

    /**
     * Menambahkan CSS file
     */
    protected function add_css($styles) {
        if (is_array($styles)) {
            $this->custom_styles = array_merge($this->custom_styles, $styles);
        } else {
            $this->custom_styles[] = $styles;
        }
    }

    /**
     * Menambahkan inline script
     */
    protected function add_inline_script($script) {
        $this->inline_scripts .= $script . "\n";
    }

    /**
     * Menambahkan inline CSS
     */
    protected function add_inline_css($css) {
        $this->inline_styles .= $css . "\n";
    }

    /**
     * Menambahkan script HTML lengkap
     */
    protected function add_page_script($script) {
        $this->page_scripts .= $script . "\n";
    }
}
