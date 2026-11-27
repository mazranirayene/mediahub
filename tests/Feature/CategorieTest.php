<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Categorie;
use App\Models\User;

class CategorieTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_index_works_across_repeated_cached_requests(): void
    {
        Categorie::create(['nom' => 'Podcast', 'slug' => 'podcast']);

        $this->get('/categories')->assertOk()->assertSee('Podcast');
        $this->get('/categories')->assertOk()->assertSee('Podcast');
        $this->get('/categories')->assertOk()->assertSee('Podcast');
    }

    public function test_creation_dune_categorie_par_un_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reponse = $this->actingAs($admin)->post('/categories', [
            'nom' => 'Podcast',
            'slug' => 'podcast',
        ]);
        $reponse->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'podcast']);
    }
}
