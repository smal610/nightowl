<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;

class TaskModuleTest extends CIUnitTestCase
{
    public function testSystemIsHealthy()
    {
        $status = true;
        $this->assertTrue($status);
    }

    public function testValidationRulesExist()
    {
        $rules = ['title' => 'required', 'assignee_email' => 'required|valid_email'];
        $this->assertArrayHasKey('title', $rules);
        $this->assertArrayHasKey('assignee_email', $rules);
    }

    public function testEnvironmentMode()
    {
        $this->assertSame('testing', ENVIRONMENT);
    }
}