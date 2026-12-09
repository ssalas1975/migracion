<?php
include_once('IVCSC_Menu_Page.php');

abstract class VCSC_Abstract_Child_Menu_Page implements IVCSC_Menu_Page
{

    public abstract function init();


    /**
     * This method musrt render views for this page on child classes
     */
    public abstract function render();

    /**
     * Gets nonce field name to validate on child classes
     */
    public abstract function get_nonce();

    /**
     * Gets action form name  on child classes
     */
    public abstract function get_action();

    /**
     * Performs save operations on child classes
     */
    public abstract function save_options();

    /**
     * Add this page to parent page
     */
    public abstract function add_to_parent_page($parent_page_slug);


    /**
     * Delegate save data to child classes
     */
    public function save()
    {

        var_dump("NO en save");

        if (!($this->has_valid_nonce() && current_user_can('manage_options'))) {
            var_dump("NO has_valid_nonce");
            return;
        }

        //Implemented by subclasses
        $this->save_options();

        $this->redirect();
    }


    /**
     * Checks if nonce is valid
     */
    protected function has_valid_nonce()
    {
        if (!isset($_POST[$this->get_nonce()])) {
            return false;
        }

        $field  = wp_unslash($_POST[$this->get_nonce()]);

        $action = $this->get_action();

        return wp_verify_nonce($field, $action);
    }


    /**
     * Redirects to referer URL
     */
    protected function redirect()
    {

        // To make the Coding Standards happy, we have to initialize this.
        if (!isset($_POST['_wp_http_referer'])) { // Input var okay.
            $_POST['_wp_http_referer'] = wp_login_url();
        }

        // Sanitize the value of the $_POST collection for the Coding Standards.
        $url = sanitize_text_field(
            wp_unslash($_POST['_wp_http_referer']) // Input var okay.
        );


        $url = $this->add_redirect_parameters($url);


        // Finally, redirect back to the admin page.
        wp_safe_redirect(urldecode($url));
        exit;
    }

    /**
     * Modifies the redirect parameters
     */
    protected function add_redirect_parameters($url)
    {
        return $url;
    }
}
