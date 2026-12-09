<?php

new ACFHelper();

class ACFHelper {

    public function __construct() {

        // localidad field on post
        add_action('acf/load_field/key=field_5c4f318f52d2b', array($this, 'load_localidad_field_choices'));
        // ajax action for loading localidad choices
        add_action('wp_ajax_load_localidad_field_choices', array($this, 'ajax_load_localidad_field_choices'));
        // enqueue js extension for acf
        // do this when ACF in enqueuing scripts
        add_action('acf/input/admin_enqueue_scripts', array($this, 'acfhelper_enqueue_script'));
    } // end public function __construct

    public function load_provincia_field_choices($field) {
        // this funciton dynamically loads the provincia select field choices
        // from the provincia post type

        // I only want to do this on Posts and the localidad CPT
        global $post;
        if (!$post ||
            !isset($post->ID) ||
            (get_post_type($post->ID) != 'post' && get_post_type($post->ID) != 'localidad')) {
            return $field;
        }

        // get provincias
        $args = array(
            'post_type' => 'provincia',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC'
        );
        $query = new WP_Query($args);
        $choices = array('' => '-- provincia --');
        if (count($query->posts)) {
            // populate choices
            foreach ($query->posts as $provincia) {
                $choices[$provincia->ID] = $provincia->post_title;
            }
        }
        $field['choices'] = $choices;
        return $field;
    } // end public function load_provincia_field_choices

    public function load_localidad_field_choices($field) {
        // this function dynamically loads localidad field choices
        // based on the currently saved provincia

        // I only want to do this on Posts
        global $post;
        if (!$post ||
            !isset($post->ID) ||
            get_post_type($post->ID) != 'post') {
            return $field;
        }
        // get the provincia post id
        // I generally use get_post_meta() instead of get_field()
        // when building functionality, but get_field() could be
        // subsitited here
        $provincia = intval(get_post_meta($post->ID, 'provincia', true));
        $cities = $this->get_cities($provincia);
        $field['choices'] = $cities;
        return $field;
    } // end public funciton load_localidad_field_choices

    public function acfhelper_enqueue_script() {
        // enqueue acf extenstion

        // only enqueue the script on the post page where it needs to run
        /* *** THIS IS IMPORTANT
        ACF uses the same scripts as well as the same field identification
        markup (the data-key attribute) if the ACF field group editor
        because of this, if you load and run your custom javascript on
        the field group editor page it can have unintended side effects
        on this page. It is important to alway make sure you're only
        loading scripts where you need them.
         */
        global $post;
        if (!$post ||
            !isset($post->ID) ||
            get_post_type($post->ID) != 'post') {
            return;
        }

        $handle = 'acfhelper';
        $version = acf_get_setting('version');
        if (version_compare($version, '5.7.0', '<')) {
            // I'm using this method to set the src because
            // I don't know where this file will be located
            // you should alter this to use the correct fundtions
            // to set the src value to point to the javascript file
            $src = get_template_directory_uri().'/assets/js/acfhelper.js';
        } else {
            $src = get_template_directory_uri().'/assets/js/dynamic-select-on-select.js';
        }
        // make this script dependent on acf-input
        $depends = array('acf-input');

        wp_enqueue_script($handle, $src, $depends);
    } // end public function enqueue_script

    public function ajax_load_localidad_field_choices() {
        // this funtion is called by AJAX to load cities
        // based on provincia selecteion

        // we can use the acf nonce to verify
        if (!wp_verify_nonce($_POST['nonce'], 'acf_nonce')) {
            die();
        }
        $provincia = 0;
        if (isset($_POST['provincia'])) {
            $provincia = intval($_POST['provincia']);
        }
        $cities = $this->get_cities($provincia);
        $choices = array();
        foreach ($cities as $value => $label) {
            $choices[] = array('value' => $value, 'label' => $label);
        }
        echo json_encode($choices);
        exit;
    } // end public function ajax_load_localidad_field_choices

    private function get_cities($post_id) {
        // $post_id is post ID of provincia post

        $args = array(
        'taxonomy'   => 'localidad',
        'hide_empty' => false,
        'meta_query' => array(
             array(
                'key'       => 'provincia',
                'value'     => $post_id,
             )
        )
        );

        $query = get_terms($args);
        $choices = array('' => '-- Localidad --');
        if (count($query)) {
            // populate choices
            foreach ($query as $localidad) {
                $choices[$localidad->term_id] = $localidad->name;
            }
        }
        return $choices;
    } // end private function get_cities

} // end class my_acf_extension

?>