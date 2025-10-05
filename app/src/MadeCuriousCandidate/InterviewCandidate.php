<?php

namespace SSTechInterview\MadeCuriousCandidate;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;


class InterviewCandidate extends DataObject
{
    private static $table_name = 'InterviewCandidate';

    private static $db = [
        'Name' => 'Varchar(255)',
        'CoverLetter' => 'Text',
        'Status' => 'Varchar(255)', // Added Status
    ];

    private static $summary_fields = [
        'Name' => 'Candidate Name',
        'CoverLetter' => 'Cover Letter',
        'Status' => 'Status'
    ];

    private static $has_one = [
        'CV' => File::class,
    ];

    private static $owns = [
        'CV'
    ];

    //https://docs.silverstripe.org/en/6/developer_guides/model/how_tos/dynamic_default_fields/
    // Added default to Status
    private static $defaults = [
        'Status' => 'Pending',
    ];

    // Added Status dropdown field
    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        //https://api.silverstripe.org/3/DropdownField.html
        $dropDownFieldOptions =  [
                'Pending' => 'Pending',
                'Approved' => 'Approved', 
                'Declined' => 'Declined'
            ]; 
        // Fix some error popup issue which shows randomly when creating new candidate
        //https://docs.silverstripe.org/en/6/developer_guides/forms/introduction/   
        $fields->insertAfter(
            'CoverLetter',
            DropdownField::create(
                'Status', // DB field name
                'Select Candidate Status', // Label field name
                $dropDownFieldOptions // options status
            )->setEmptyString('Select Status')
        );
        return $fields;
    }


}
