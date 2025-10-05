<?php

namespace App\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\ORM\ValidationResult;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Session;

/* The purpose of this Member Extension is to save a session and send it to GridFieldItemRequestExtension */
class MemberExtension extends Extension
{
    // Init false by default
    private $memberPasswordChanged = false;

    // If pw changed set the memberPasswordChanged to true
    public function onBeforeWrite()
    {
        // after click the save button this password and email both is true
        if ($this->owner->isChanged('Password') && $this->owner->Email) {
            $this->memberPasswordChanged = true;
        }
    }

    /**
     * onAfterWrite() has no direct access of $form object
     * So I have to use session to get the message and pass it to GridFieldItemRequestExtension
     */
    public function onAfterWrite()
    {
        if ($this->memberPasswordChanged) {
            $session = Controller::curr()->getRequest()->getSession();
            // Pass this session to GridFieldItemRequestExtension
            $session->set('Member.PasswordChanged', true);
            
            // Reset $memberPasswordChanged
            $this->memberPasswordChanged = false;
        }
    }

    // Previous code I made using onAfterWrite()
    // Extend vendor/silverstripe/framework/src/Forms/GridField/GridFieldDetailForm_ItemRequest.php
    //Docs https://api.silverstripe.org/5/SilverStripe/Security/Member.html
    // The problem with onAfterWrite is it doesn't have the $form object
    
    // public function onAfterWrite()
    // {
    //     //Get the password message in site config 
    //      $siteConfig = SiteConfig::current_site_config();
    //    /** 
    //     * removed parent::onAfterWrite(); from DataExtension which is deprecated
    //     * Check if password was changed = true / 1 and email
    //     * $this->owner->isChanged('Password'); is true
    //     * $this->owner->Email; is true
    //     * 
    //     */
    //     if ($this->owner->isChanged('Password') && $this->owner->Email) {
    //         /**
    //          * This should replace the Saved member message after the password change 
    //          * Note this session message is NOT working yet
    //          * Message can be addd through settings using siteConfig and use it to the thank you message else use the default
    //          * 
    //          * NOTE:
    //          * $siteConfig->PasswordChangeMessage; returns the message is true
    //          * Either this session item is wrong in set() -> 'FormInfo.Form_ItemEditForm.formSuccess.message'
    //          * Session docs https://docs.silverstripe.org/en/3/developer_guides/cookies_and_sessions/sessions/ 
    //         */
            
    //         // I have to find a way to connect or have access to the form object 
    //         $sessionContrroler = Controller::curr()->getRequest()->getSession();
            
    //         // Connect and access the form object
    //         $form = $this->owner->getEditForm();
    //         print_r($form);
            
    //         //echo '<pre>', print_r($sessionContrroler->get('FormInfo.Form_ItemEditForm.formSuccess.message')), '</pre>';
    //         // Clear the previous session first ?????!!!!
    //         $sessionContrroler->clear('FormInfo.Form_ItemEditForm.formSuccess.message');
    //         // Then set a new session message ?????!!!!!
    //         $sessionContrroler->set(
    //             'FormInfo.Form_ItemEditForm.formSuccess.message',
    //             $siteConfig->PasswordChangeMessage ?? 'Thank you for updating your password.'
    //         );
    //     }
    // }
   
}

