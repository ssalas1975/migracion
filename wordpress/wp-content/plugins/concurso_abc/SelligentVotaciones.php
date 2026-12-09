<?php

class SelligentVotaciones
{
    const GATE_NAME = 'ENCUESTA_ABC_MEJOR_COCHE';
    const USER_LIST_ID = 40;
    const ACTION_LIST_ID = 1949;
    const ACTION_CODE = 'ABC_MEJOR_COCHE';
    
    private $client;

    public function __construct() 
    {
        $this->api_url = 'https://vocento.emsecure.net//automation/individual.asmx?WSDL';
        $this->api_login = 'paywallapi';
        $this->api_password = 'paywallapi2014';
    }

    private function login() 
    {
        if ($this->client !== null) {
            return;
        }

        // Create instance of the soapClient
        $this->client = new \SoapClient($this->api_url);

        // set AutomationAuthHeader from webservice
        $headers = new \SoapHeader(
          'http://tempuri.org/',
          'AutomationAuthHeader',
          array(
            'Login' => $this->api_login,
            'Password' => $this->api_password,
          )
        );
        $this->client->__setSoapHeaders($headers);
    }
    
    public function getUsersByFilter($listId, $uid, $maxCount=10)
    {
        $this->login();
        return $this->client->GetUsersByFilter(array(
            'List' => $listId, 
            'Filter' => array(array('Key' => 'UID', 'Value' => $uid)),
            'MaxCount' => $maxCount,
        ));
    }

    public function triggerCampaignForUserAndActionListItem($listId, $actionListId, $userId, 
        $gateName, $actionCode, $inputData)
    {
        $this->login();
        return $this->client->TriggerCampaignForUserAndActionListItem(array(
            'ListID' => $listId, 
            'ActionListID' => $actionListId,
            'UserID' => $userId,
            'GateName' => $gateName,
            'ActionCode' => $actionCode,
            'ActionListItemData' => $inputData,
        ));
    }

    public function sendMailGigya($uid, $html)
    {
        $userResponse = $this->getUsersByFilter(self::USER_LIST_ID, $uid);
        if (isset($userResponse->GetUsersByFilterResult) && 
            $userResponse->GetUsersByFilterResult === 0 &&
            isset($userResponse->ResultIDs->int) &&
            $userResponse->ResultIDs->int > 0) {
            $userId = $userResponse->ResultIDs->int;
        }
        else {
            return array(false, 'Error al enviar correo: no se encuentra el usuario');
        }

        $inputdata = array();
        $inputdata[] = array('Key' => 'HTML', 'Value' => new \SoapVar($html, XSD_STRING));
        $result = $this->triggerCampaignForUserAndActionListItem(self::USER_LIST_ID, 
            self::ACTION_LIST_ID, $userId, self::GATE_NAME, self::ACTION_CODE, $inputdata);

        if (isset($result->TriggerCampaignForUserAndActionListItemResult) && 
            $result->TriggerCampaignForUserAndActionListItemResult === 0) {
            $ok = true;
            $message = 'Correo enviado';
        } elseif (isset($result->ErrorStr)) {
            $ok = false;
            $message = 'Error al enviar correo: ' .$result->ErrorStr;
        } else {
            $ok = false;
            $message = 'Error al enviar correo';
        }
        
        return array($ok, $message);
    }
}
