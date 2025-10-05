<?php

namespace SSTechInterview\MadeCuriousCandidate;

use PageController;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FileField;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\RequiredFields;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\ORM\ValidationResult;
use SSTechInterview\MadeCuriousCandidate\InterviewCandidate;

class InterviewCandidateController extends PageController
{
    private static $allowed_actions = [
        'CandidateSubmissionForm',
    ];

    public function CandidateSubmissionForm(): Form
    {
        return Form::create(
            $this,
            'CandidateSubmissionForm',
            FieldList::create(
                TextField::create('Name','Name'),
                TextareaField::create('CoverLetter','Please tell us why you are suitable for the role'),
                FileField::create('CV', 'Attach your CV here'),
            ),
            FieldList::create(
                FormAction::create('doCandidateSubmit','Submit')
            ),
            RequiredFields::create('Name', 'CoverLetter', 'CV')
        );
    }

    public function doCandidateSubmit(array $data, Form $form)
    {
        $name = $data['Name'];
        if (strlen($name) < 2) {
            $form->sessionFieldError('Your name should be at least 2 characters', 'Name');
            return $this->redirectBack();
        }
        //Replace strlen() with str_word_count() to count words instead of characters
        $wordCount = str_word_count($data['CoverLetter']);
        if ($wordCount < 20) {
            $form->sessionFieldError('Your cover letter should be at least 20 words', 'CoverLetter');
            return $this->redirectBack();
        }

        $candidate = InterviewCandidate::create();

        // Status set default to Pending  when create in FE form page
        $candidate->Status = 'Pending';

        $form->saveInto($candidate);
        $candidate->write();

        //Added name in the success message
        $form->sessionMessage('Submission successful, thanks '. $name, ValidationResult::TYPE_GOOD);

        return $this->redirectBack();
    }

}
