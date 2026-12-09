<?php
include_once('IVCSC_Menu_Page.php');

class VCSC_Root_Menu_Page implements IVCSC_Menu_Page
{

    /**Child pages for this menu */
    var $child_pages = [];
    var $slug = 'vcsc-settings-page';

    /**
     * Constructor
     * @param ~$child_pages [VCSC_Abstract_Child_Menu_Page]
     */
    public function __construct($child_pages)
    {
        $this->child_pages = $child_pages;
        $this->init();
    }


    public function init()
    {
        add_action('admin_menu', array($this, 'add_page'), 1);
    }


    /**
     * Implements abstract/interface method from parent class
     */
    public function render()
    {
    }



    /**
     * Creates menu option en admin UI
     */
    public function add_page()
    {
        add_menu_page(
            __('Salsa de chiles', 'vcsc'),
            __('Salsa de chiles', 'vcsc'),
            'manage_options',
            $this->slug,
            array($this, 'render'),
            'dashicons-schedule',
            3
        );

        $this->add_submenus();
    }

    /**
     * Add child pages to this menu
     */
    private function add_submenus()
    {
        foreach ($this->child_pages as $childpage) {
            $childpage->add_to_parent_page($this->slug);
        }
    }
}
