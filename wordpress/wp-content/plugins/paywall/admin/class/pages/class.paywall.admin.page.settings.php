<?php


class PayWallAdminPageSettings extends PayWallAdminPageAbstract implements iPayWallAdminPage
{
    public function __construct($storageManager)
    {
        parent::__construct($storageManager);

        if ($this->isSubmit()) {
            $this->handleRequest();
        }
    }

    public function handleRequest()
    {
        $this->saveOptions($this->extractRequestValues());
    }

    private function extractRequestValues()
    {
        $values = [];
        $values['url'] = $_POST["url"];
        $values['urlamp'] = $_POST["urlamp"];
        $values['urlcarteles'] = $_POST["urlcarteles"];
        $values['metered'] = $_POST["metered"];
        $values['amp'] = $_POST["amp"];
        $values['ads'] = $_POST["ads"];
        $values['closeBlogUsertype'] = $_POST['closeBlogUsertype'];

        if (PayWallUtils::paywall_is_plugin_active_for_network()) {
            $values['override_network_config'] = $_POST["override_network_config"];
        } else {
            $values['override_network_config'] =true;
        }

        $values['paragraph'] = $_POST["paragraph"];
        $values['characters'] = $_POST["characters"];
        $values['site'] = $_POST["site"];
        $values['webtype'] = $_POST["webtype"];
        $values['vhost'] = $_POST["vhost"];
        $values['origen'] = $_POST["origen"];
        $values['service'] = $_POST["service"];

        return $values;
    }

    private function saveOptions($values)
    {
        $options = PayWallOptionsManager::getOptions();
        $options['closeBlogUsertype'] = $values['closeBlogUsertype'];
        $options['url'] = $values["url"];
        $options['urlamp'] = $values["urlamp"];
        $options['urlcarteles'] = $values["urlcarteles"];
        $options['metered'] = $values["metered"];
        $options['amp'] = $values["amp"];
        $options['ads'] = $values["ads"];
        $options['paragraph'] = $values["paragraph"];
        $options['characters'] = $values["characters"];
        $options['site'] = $values["site"];
        $options['webtype'] = $values["webtype"];
        $options['vhost'] = $values["vhost"];
        $options['origen'] = $values["origen"];
        $options['service'] = $values["service"];
        $options['override_network_config'] = $values["override_network_config"];
        $this->getStorageManager()->saveOptions($options);
    }


    public function render()
    {
        include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-settings.php");
    }
}
