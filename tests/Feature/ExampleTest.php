<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_journey_page_returns_a_successful_response(): void
    {
        $response = $this->get('/journey');

        $response->assertStatus(200);
        $response->assertSee('SMKN 2 Banjarmasin');
        $response->assertSee('Politeknik Negeri Banjarmasin');
    }

    public function test_the_ai_chat_endpoint_returns_a_reply(): void
    {
        $responseId = $this->postJson('/chat', [
            'message' => 'Siapa Irfan?',
            'lang' => 'en',
        ]);

        $responseId->assertStatus(200)
            ->assertJson([
                'success' => true,
                'lang' => 'id',
            ]);

        $responseEn = $this->postJson('/chat', [
            'message' => 'What projects has he built?',
            'lang' => 'id',
        ]);

        $responseEn->assertStatus(200)
            ->assertJson([
                'success' => true,
                'lang' => 'en',
            ]);
    }
}
