<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class TaskModuleTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHomePageEngineStatus()
    {
        $result = $this->get('/tasks');
        $result->assertStatus(200); 
    }

    public function testValidationFailsEmptySubmission()
    {
        $result = $this->post('/tasks/store', [
            'title'          => '',
            'assignee_email' => 'corrupted-non-email-string'
        ]);
        
        $this->assertTrue(session()->has('errors'));
    }

    public function testValidationRejectsMissingFileUpload()
    {
        $result = $this->post('/tasks/store', [
            'title'          => 'Valid Task Title String Requirement',
            'assignee_email' => 'dev@nightowl.internal'
        ]);

        $this->assertTrue(session()->has('errors'));
    }
}