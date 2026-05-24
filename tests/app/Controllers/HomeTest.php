<?php

namespace App\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    /**
     * Activity Step 2: Create the test method
     * Activity Step 3: Add assertion to verify homepage returns HTTP 200
     */
    public function testHomePage()
    {
        // Call the homepage route '/'
        $result = $this->get('/');

        // Assert that the response status code is exactly 200 (OK)
        $result->assertStatus(200);
    }
}