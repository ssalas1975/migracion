<?php
include_once('VCSC_Abstract_Child_Menu_Page.php');

class VCSC_Settings_Menu_Page extends VCSC_Abstract_Child_Menu_Page
{

    private $nonce = "vcsc_admin-settings-save-nonce";
    private $action = "vcsc_admin-settings-save";


    /**
     * Constructor
     */
    public function __construct()
    {
        $this->init();
    }


    /**
     * initialize class. Subscribe to WP Hooks
     */
    public function init()
    {
        add_action('admin_post_vcsc_settings', array($this, 'save'));
        //add_action('admin_menu', array($this, 'add_page'), 10);
    }

    /**
     * Implements abstract method from parent class
     */
    public  function get_nonce()
    {
        return $this->nonce;
    }

    /**
     * Implements abstract method from parent class
     */
    public  function get_action()
    {
        return $this->action;
    }

    /**
     * Implements abstract/interface method from parent class
     */
    public function render()
    {
        include_once('views/settings-page.php');
    }


    /**
     * Implements abstract method from parent class
     */
    public function save_options()
    {
        $this->save_text_fields();
    }

    /**
     * Saves al text fields from form
     */
    private function save_text_fields()
    {
        $text_fields = ["vcsc_url_api_gce","vcsc_url_login","vcsc_contest_state","vcsc_gmaps_key","vcsc_domain"];
        foreach ($text_fields as $textfield) {
            if (null !== wp_unslash($_POST[$textfield])) {
                $value = sanitize_text_field($_POST[$textfield]);
                update_option($textfield, $value);
            }
        }

    }


    /**
     * Modifies the redirect parameters
     */
    protected function add_redirect_parameters($url)
    {
        if (isset($_POST["submit"])) {
            $url = $url . "&saved=1";
        }

        return $url;
    }

    /**
     * Creates menu option en admin UI
     */
    public function add_to_parent_page($parent_page_slug)
    {

        add_submenu_page(
            $parent_page_slug,
            __('Ajustes', 'vcsc'),
            __('Ajustes', 'vcsc'),
            'manage_options',
            'vcsc-settings-page',
            array($this, 'render'),
            'dashicons-schedule',
            3
        );
    }
}
