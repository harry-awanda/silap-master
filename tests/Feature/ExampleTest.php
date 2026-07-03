<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase {
  public function test_guest_is_redirected_to_login(): void {
    $this->get('/')->assertRedirect('/login');
  }

  public function test_master_health_api_requires_token(): void {
    $this->getJson('/api/v1/health')->assertUnauthorized();
  }
}
