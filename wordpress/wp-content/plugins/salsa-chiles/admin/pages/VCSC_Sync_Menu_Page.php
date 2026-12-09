<?php
include_once('VCSC_Abstract_Child_Menu_Page.php');
include_once(plugin_dir_path(__FILE__) . '../sync/GeCSynchronizer.php');
include_once(plugin_dir_path(__FILE__) . '../sync/implementations/MockedCandidateProvider.php');
include_once(plugin_dir_path(__FILE__) . '../sync/implementations/GeCCandidateProvider.php');

class VCSC_Sync_Menu_Page extends VCSC_Abstract_Child_Menu_Page
{

    private $nonce = "vcsc-admin-sync";
    private $action = "vcsc-admin-sync-save";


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
        add_action('admin_post_vcsc_sync', array($this, 'sync'));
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
        include_once('views/sync-page.php');
    }


    /**
     * Implements abstract method from parent class
     */
    public function save_options()
    {
    }



    public function sync()
    {
        $synchronizer = new GeCSynchronizer(new GeCCandidateProvider());
        $synchronizer->sync();
        $this->redirect();
    }


    /**
     * Modifies the redirect parameters
     */
    protected function add_redirect_parameters($url)
    {
        if (isset($_POST["synced"])) {
            $url = $url . "&synced=1";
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
            __('Importar datos', 'vcsc'),
            __('Importar datos', 'vcsc'),
            'manage_options',
            'vcsc-admin-sync-page',
            array($this, 'render'),
            'dashicons-schedule',
            3
        );
    }
}
