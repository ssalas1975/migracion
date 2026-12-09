<?php

include_once(plugin_dir_path(__FILE__) . '../interfaces/ICandidateProvider.php');
include_once(plugin_dir_path(__FILE__) . './Candidate.php');
include_once(plugin_dir_path(__FILE__) . '../../../gec/GECAPI.php');

/**
 * Creates 10 mocked participants
 */
class GeCCandidateProvider implements ICandidateProvider
{

    /**
     * Get candidates (from ICandidateProvider)
     */
    function getCandidates(): array
    {
        $candidates = [];
        $api = new GECAPI();
        foreach ($this->get_contests() as $contest_taxonomy) {
            $id_gce = get_field('id_gce', $contest_taxonomy);
            $candidates = array_merge($candidates , $this->processCandidatesResponse($id_gce, $api->get("contest/questions/$id_gce/json")));
        }
        return $candidates;
    }


    /**
     * Process candidate response´s API
     */
    function processCandidatesResponse($contest_id, $json){
        $candidates_result = [];
        $decoded_data = json_decode($json);
        if (is_array($decoded_data)) {
            foreach ($decoded_data as $category) {
                foreach ($category->options as $candidate) {
                    array_push($candidates_result, new Candidate($contest_id, $candidate->id, $candidate->name));
                }
            }
        }
        return $candidates_result;
    }


    /**
     * Get available contest (taxonomy 'premio')
     */
    function get_contests(){
        return get_terms( array(
            'taxonomy' => 'premio',
            'hide_empty' => false,
        ) );
    }
}
