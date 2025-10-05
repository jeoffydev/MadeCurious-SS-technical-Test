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
    ];

    private static $has_one = [
        'CV' => File::class,
    ];

    private static $owns = [
        'CV'
    ];

    // Added Status dropdown field
    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->replaceField('Status', DropdownField::create(
            'Status',
            'Status',
            [
                'Pending' => 'Pending',
                'Approved' => 'Approved', 
                'Declined' => 'Declined'
            ]
        )->setEmptyString('Select Status'));

        return $fields;
    }


}
