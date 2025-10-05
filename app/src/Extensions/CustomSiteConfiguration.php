<?php

namespace App\Extensions;

use SilverStripe\ORM\DataExtension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
	
class CustomSiteConfiguration extends DataExtension {
		
	private static $db = array(
		'PasswordChangeMessage' => 'HTMLText'
	);
	
   /**
	* Added a custom site config field for thank you message of change password
	* Docs - https://docs.silverstripe.org/en/3/developer_guides/configuration/siteconfig/
	* Using HTMLtext field 
   */
	public function updateCMSFields(FieldList $fields) {
		$fields->addFieldToTab("Root.Main", 
			new HTMLEditorField("PasswordChangeMessage", "Password Change Content")
		);
	}
}