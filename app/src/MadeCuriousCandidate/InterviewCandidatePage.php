<?php

namespace SSTechInterview\MadeCuriousCandidate;

use Page;

class InterviewCandidatePage extends Page
{
    /** 
     * Linked to the controller where the CandidateSubmissionForm() is 
     * Found in this documentation https://docs.silverstripe.org/en/6/developer_guides/controllers/introduction/ 
     * */
    private static $controller_name = InterviewCandidateController::class;
}
