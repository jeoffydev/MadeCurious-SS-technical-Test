<?php

namespace App\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\Security\Member;
use SilverStripe\ORM\ValidationResult;
/**
 * Extention of this vendor/silverstripe/framework/src/Forms/GridField/GridFieldDetailForm_ItemRequest.php
 * Purpose - To access form object and sessionMessage()
 */
class GridFieldItemRequestExtension extends Extension
{
        /** 
         * GridFieldItemRequestExtension has the $form obejct access via the owner
         * This is to access afte the form Submit of change password 
         * Then get the previous session to MemberExtension = Member.PasswordChanged
         * Then access the form to change the session message 
         * */
        public function onAfterSave($record)
        {
            // get the session Member.PasswordChanged
            $session = $this->owner->getRequest()->getSession();
            if($session->get('Member.PasswordChanged')) {

                // access the custom site config 
                $siteConfig = SiteConfig::current_site_config();

                // returns the stored thenk you message
                $thankYouMessage = $siteConfig->PasswordChangeMessage; 

                // get_class_methods($this->owner) ItemEditForm() exist as form object
                $form = $this->owner->ItemEditForm();
                // Using .implode("<br />", get_class_methods($form)) sessionMessage() is exist

                // STILL NOT WORKING :(  :(  :(  
                $form->sessionMessage($thankYouMessage, ValidationResult::TYPE_GOOD); // Sorry, this isn't work yet
            }
        } 
}