<?php

interface IPayWallOptionsStorage
{

     function getOptions();

     function getOption($key);

     function saveOptions($options);
    
     function updateOption($key, $value);

     function removeOption($key);

     function clearAll();
}
