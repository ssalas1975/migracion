<?php


// Declarar la interfaz 'iTemplate'
interface iPayWallAdminPage
{
    public function isSubmit();
    public function handleRequest();
    public function getStorageManager();
    public function render();
}
