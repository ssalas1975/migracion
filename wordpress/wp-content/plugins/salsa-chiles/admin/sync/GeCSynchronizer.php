<?php

class GeCSynchronizer
{

    private $provider;
    private $post_type = "candidato";
    private $gec_id_meta_key = "id_gce";
    private $premio_meta_key = "premio";


    function __construct(ICandidateProvider $provider)
    {
        $this->provider = $provider;
    }

    /**
     * Sync participants from source to WP
     */
    function sync()
    {
        foreach ($this->provider->getCandidates() as $candidate) {
            $existingPost = $this->findPost($candidate->getParticipantId());

            if (!$existingPost) {
                $this->createParticipant($candidate);
            }
        }
    }

    /**
     * Creates participant post with candidate data
     */
    function createParticipant(ICandidate $candidate): bool
    {

        $current_user = wp_get_current_user();

        // Create post object
        $newCandidateData = array(
            'post_title'    => $candidate->getName(),
            'post_status'   => 'publish',
            'post_type' => $this->post_type,
            'post_author'   => $current_user->ID,
        );


        // Insert the post into the database
        $candidate_id = wp_insert_post($newCandidateData);

        //Metemos los post meta
        update_post_meta($candidate_id, $this->gec_id_meta_key, $candidate->getParticipantId());

        //Premio taxonomy
        $premio_taxonomy = $this->get_premio_taxonomy($candidate->getContestId());
        update_post_meta($candidate_id,  $this->premio_meta_key, $premio_taxonomy->term_id);
        wp_set_post_terms($candidate_id, $premio_taxonomy->slug, 'premio');
        return true;
    }
    

    /**
     * Find taxonomy by meta premio
     */
    function get_premio_taxonomy($contest_id){
        $args = array(
            'hide_empty' => false, 
            'meta_query' => array(
                array(
                   'key'       => 'id_gce',
                   'value'     => $contest_id,
                   'compare'   => '='
                )
            ),
            'taxonomy'  => 'premio',
        );
        $terms = get_terms($args);
        return $terms[0];
    }


    /**
     * Find post by its gec_id meta_value
     */
    function findPost($gec_id): ?WP_Post
    {
        $args = array(
            'post_type'     => $this->post_type,
            'meta_key'      => $this->gec_id_meta_key,
            'meta_value'    => $gec_id,
            'meta_compare'  => '=='
        );

        $query = new WP_Query($args);
        return $query->posts[0];
    }
}
