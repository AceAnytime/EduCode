public function test_daily_challenge_rotation()
    {
        $controller = new PraktikController();

        // Test that getDailyChallenge returns an array with required keys
        $challenge = $controller->getDailyChallenge();

        $this->assertIsArray($challenge);
        $this->assertArrayHasKey('title', $challenge);
        $this->assertArrayHasKey('description', $challenge);
        $this->assertArrayHasKey('expected_output', $challenge);

        // Test that title and description are not empty
        $this->assertNotEmpty($challenge['title']);
        $this->assertNotEmpty($challenge['description']);
    }
=======
    /** @test */
    public function test_daily_challenge_rotation()
    {
        $controller = new PraktikController();

        // Test the private method using reflection
        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('getDailyChallenge');
        $method->setAccessible(true);

        $challenge = $method->invoke($controller);

        $this->assertIsArray($challenge);
        $this->assertArrayHasKey('title', $challenge);
        $this->assertArrayHasKey('description', $challenge);
        $this->assertArrayHasKey('expected_output', $challenge);

        // Test that title and description are not empty
        $this->assertNotEmpty($challenge['title']);
        $this->assertNotEmpty($challenge['description']);
    }
