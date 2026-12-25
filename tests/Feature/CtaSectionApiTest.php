<?php

namespace Tests\Feature;

use App\Models\CtaSection;
use App\Models\User;
use Laravel\Passport\Passport;
use Tests\TestCase;

class CtaSectionApiTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('Admin@1234'),
                'role'     => 'super_admin',
            ]
        );
    }

    public function test_public_cta_returns_active_data(): void
    {
        $response = $this->getJson('/api/public/cta');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    'is_active',
                    'badge_text',
                    'badge_visible',
                    'title',
                    'description',
                    'highlights',
                    'bg_color',
                    'bg_image',
                    'buttons' => [
                        '*' => ['id', 'label', 'url', 'icon', 'type', 'is_active', 'order']
                    ]
                ]
            ]);

        $data = $response->json('data');
        $this->assertEquals('Ready to Begin Your Journey?', $data['title']);
        $this->assertNotEmpty($data['buttons']);
    }

    public function test_admin_cta_endpoints(): void
    {
        Passport::actingAs($this->admin, ['*'], 'api');

        // 1. Fetch admin CTA
        $this->getJson('/api/admin/cta')
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        // 2. Update section
        $payload = [
            'badge_text'    => 'Priority Care • 100% Confidential Consultations',
            'title'         => 'Ready to Begin Your Journey?',
            'description'   => 'Updated test description',
            'highlights'    => ['100% Confidential', 'Experienced Specialists', 'Holistic & Clinical Excellence'],
        ];

        $this->putJson('/api/admin/cta', $payload)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data'    => [
                    'title'       => 'Ready to Begin Your Journey?',
                    'description' => 'Updated test description',
                ]
            ]);

        // 3. Add button
        $btnPayload = [
            'label'     => 'Free Assessment',
            'url'       => '/assessment',
            'icon'      => 'heart',
            'type'      => 'primary',
            'is_active' => true,
        ];
        $addRes = $this->postJson('/api/admin/cta/buttons', $btnPayload);
        $addRes->assertStatus(201);
        $btnId = $addRes->json('data.id');

        // 4. Toggle button
        $this->patchJson("/api/admin/cta/buttons/{$btnId}/toggle")
            ->assertStatus(200);

        // 5. Delete button
        $this->deleteJson("/api/admin/cta/buttons/{$btnId}")
            ->assertStatus(200);
    }
}
