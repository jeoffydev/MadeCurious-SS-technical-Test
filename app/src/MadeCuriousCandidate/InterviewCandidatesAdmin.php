<?php

namespace SSTechInterview\MadeCuriousCandidate;

use SilverStripe\Admin\ModelAdmin;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\TabSet;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\FieldList;
use SSTechInterview\MadeCuriousCandidate\InterviewCandidate;

class InterviewCandidatesAdmin extends ModelAdmin
{
    private static $url_segment = 'interview-candidates';

    private static $menu_title = 'Interview Candidates';

    private static $menu_icon_class = 'font-icon-checklist';

    private static $managed_models = [
        InterviewCandidate::class,
    ];
    
    /** 
     * Menu Priority mentioned in this documentation link https://docs.silverstripe.org/en/6/developer_guides/customising_the_admin_interface/how_tos/customise_cms_menu/ 
     * However, I cant find a specific documentation of how the arrangement are per menus 
     * */
    private static $menu_priority = 2;

    // Added Status field in Admin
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
        )->setEmptyString('Select Candidate Status'));

        return $fields;
    } 

    /*
     * Add tab set/ tabs in Admin CMS
     * I used getEditForm instead of getList()
     * From this stackoverflow - https://stackoverflow.com/questions/36866668/silverstripe-modeladmin-single-record 
     * */
     public function getEditForm($id = null, $fields = null)
    {
        $listForm = parent::getEditForm($id, $fields);

        //Tabset found to this link - https://api.silverstripe.org/6/SilverStripe/Forms/TabSet.html
        //Every GridField use setForm() to linked fields to main form
        $fields = FieldList::create(
            TabSet::create(
                    'CandidateStatus', // TabSet
                    Tab::create(
                        'Pending', // First tab or default tab with Pending status or empty/null
                        'Pending', // Tab title
                        GridField::create(
                            'PendingCandidates',
                            'Pending Candidates',
                             $this->getCandidatesByStatus('Pending'),
                            GridFieldConfig_RecordEditor::create()
                        )->setForm($listForm),
                    ),
                    Tab::create(
                        'Approved', // Second tab
                        'Approved', // Tab title
                        GridField::create(
                            'ApprovedCandidates',
                            'Approved Candidates',
                             $this->getCandidatesByStatus('Approved'),
                            GridFieldConfig_RecordEditor::create()
                        )->setForm($listForm),
                        ),
                        Tab::create(
                        'Declined', // third tab
                        'Declined', // Tab title
                        GridField::create(
                            'DeclinedCandidates',
                            'Declined Candidates',
                            $this->getCandidatesByStatus('Declined'),
                            GridFieldConfig_RecordEditor::create()
                        )->setForm($listForm),
                    )
                )
        );
        // Without this the setFields() tab will not show
        $listForm->setFields($fields);
        return $listForm; // Return the listForm instead of fields
    }

    //Added separate function for filter status and sorting
    private function getCandidatesByStatus(string $status)
    {
        return InterviewCandidate::get()->filter('Status', $status)->sort('Created', 'DESC');
    }
}
