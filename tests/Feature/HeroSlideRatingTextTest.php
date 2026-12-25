<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class HeroSlideRatingTextTest extends TestCase
{
    use DatabaseTransactions;
    use WithoutMiddleware;

    public function test_store_and_update_hero_slide_with_nested_content_rating_text(): void
    {
        $createResponse = $this->postJson('/api/admin/hero-slides', [
            'title'       => 'Welcome to Our Centre',
            'subtitle'    => 'Compassionate care and support',
            'isFeatured'  => true,
            'isPublished' => true,
            'order'       => 1,
            'content'     => [
                'ratingText' => '4.0 (4,000+)',
            ],
        ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'title'      => 'Welcome to Our Centre',
                    'ratingText' => '4.0 (4,000+)',
                    'content'    => [
                        'ratingText' => '4.0 (4,000+)',
                    ],
                ],
            ]);

        $id = $createResponse->json('data.id');

        $updateResponse = $this->putJson("/api/admin/hero-slides/{$id}", [
            'title'   => 'Welcome to Our Centre',
            'content' => [
                'ratingText' => '4.9 (5,200+)',
            ],
        ]);

        $updateResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'id'         => $id,
                    'ratingText' => '4.9 (5,200+)',
                    'content'    => [
                        'ratingText' => '4.9 (5,200+)',
                    ],
                ],
            ]);

        // Updating other fields without sending content or ratingText preserves existing ratingText
        $partialUpdateResponse = $this->putJson("/api/admin/hero-slides/{$id}", [
            'order' => 2,
        ]);

        $partialUpdateResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'id'         => $id,
                    'order'      => 2,
                    'ratingText' => '4.9 (5,200+)',
                    'content'    => [
                        'ratingText' => '4.9 (5,200+)',
                    ],
                ],
            ]);

        // Public feed also exposes ratingText and content.ratingText
        $publicResponse = $this->getJson('/api/public/hero-slides');
        $publicResponse->assertStatus(200);
        $matched = collect($publicResponse->json('data'))->firstWhere('id', $id);
        $this->assertNotNull($matched);
        $this->assertSame('4.9 (5,200+)', $matched['ratingText']);
        $this->assertSame('4.9 (5,200+)', $matched['content']['ratingText']);
    }

    public function test_store_and_update_hero_slide_with_top_level_rating_text_and_json_string_content(): void
    {
        $createResponse = $this->postJson('/api/admin/hero-slides', [
            'title'      => 'Top Level Rating Slide',
            'ratingText' => '4.8 (1,500+)',
        ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'ratingText' => '4.8 (1,500+)',
                    'content'    => [
                        'ratingText' => '4.8 (1,500+)',
                    ],
                ],
            ]);

        $id = $createResponse->json('data.id');

        $updateResponse = $this->putJson("/api/admin/hero-slides/{$id}", [
            'content' => json_encode(['ratingText' => '5.0 (2,000+)']),
        ]);

        $updateResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'ratingText' => '5.0 (2,000+)',
                    'content'    => [
                        'ratingText' => '5.0 (2,000+)',
                    ],
                ],
            ]);
    }

    public function test_invalid_content_json_returns_422(): void
    {
        $slide = HeroSlide::create([
            'title'       => 'Validation Test Slide',
            'isPublished' => true,
        ]);

        $response = $this->putJson("/api/admin/hero-slides/{$slide->id}", [
            'content' => '{invalid-json',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }
}
