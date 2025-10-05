<?php

namespace SSTechInterview\Test\Unit;

use SilverStripe\Dev\FunctionalTest;
use SilverStripe\Security\Security;
use SSTechInterview\MadeCuriousCandidate\InterviewCandidatePage;

class InterviewCandidateControllerTest extends FunctionalTest
{

    protected $usesDatabase = true;

    protected function setUp(): void
    {
        parent::setUp();
        $page = InterviewCandidatePage::create();
        $page->URLSegment = 'apply';
        $page->write();
        $page->publishSingle();
    }

    /**
     * Fail with missing fields
     * Tell session this is the last page/form we visited 
     * */
    public function testFormValidation_With_Failed_Message()
    {
        $this->get('/apply/');
        $response = $this->post('/apply/CandidateSubmissionForm/', [
            'Name' => 'Test Candidate',
            'CoverLetter' => 'Lorem ipsum dolor sit amet',
            'CV' => 'Fake',
        ]);
        $body = $response->getBody();

        $this->assertContains(
            'Your cover letter should be at least 20 words',
            $body,
            'Should validate CoverLetter field'
        ); 
    }

    /**
     * Not fail on supplied fields
     * Tell session this is the last page/form we visited
     * Added more than 20 words 
     * */
    public function testFormValidation_With_Success_Message()
    {
        $this->get('/apply/');
        $response = $this->post('/apply/CandidateSubmissionForm/', [
            'Name' => 'Test Candidate',
            'CoverLetter' => 'I would like 1 job please and this is too long. More than 20 words in here with success message to verify',
            'CV' => 'Fake',
        ]);
        $body = $response->getBody();

        $this->assertNotContains(
            'Your cover letter should be at least 20 words',
            $body,
            'Should validate CoverLetter field'
        );
    }

}
