<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContenusIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_renders_publication_media(): void
    {
        $category = Categorie::create([
            'nom' => 'Actualités',
            'slug' => 'actualites',
        ]);
        $author = User::factory()->create();
        $publication = Publication::create([
            'titre' => 'Une publication',
            'contenu' => 'Contenu de test',
            'categorie_id' => $category->id,
            'user_id' => $author->id,
            'image' => 'publications/couverture.jpg',
            'fichier_media' => 'medias/reportage.mp4',
            'type_media' => 'video',
        ]);

        $response = $this->get(route('contenus.index'));

        $response->assertOk();
        $response->assertSee($publication->titre);
        $response->assertSee('src="/storage/publications/couverture.jpg"', false);
        $response->assertSee('<video controls src="/storage/medias/reportage.mp4">', false);
    }

    public function test_guest_cannot_see_edit_or_delete_buttons_on_contenus(): void
    {
        $category = Categorie::create(['nom' => 'Tech', 'slug' => 'tech']);
        $author = User::factory()->create();
        $publication = Publication::create([
            'titre' => 'Article public',
            'contenu' => str_repeat('a', 30),
            'categorie_id' => $category->id,
            'user_id' => $author->id,
        ]);

        $response = $this->get(route('contenus.index'));

        $response->assertOk();
        $response->assertDontSee(route('contenus.create'));
        $response->assertDontSee(route('contenus.edit', $publication));
        $response->assertDontSee(route('contenus.destroy', $publication));

        $this->get(route('contenus.edit', $publication))->assertRedirect(route('connexion'));
        $this->delete(route('contenus.destroy', $publication))->assertRedirect(route('connexion'));
    }

    public function test_owner_sees_edit_and_delete_only_on_own_content_and_admin_sees_all(): void
    {
        $category = Categorie::create(['nom' => 'Tech', 'slug' => 'tech']);
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $ownPub = Publication::create([
            'titre' => 'Ma publication',
            'contenu' => str_repeat('a', 30),
            'categorie_id' => $category->id,
            'user_id' => $owner->id,
        ]);
        $otherPub = Publication::create([
            'titre' => 'Autre publication',
            'contenu' => str_repeat('b', 30),
            'categorie_id' => $category->id,
            'user_id' => $other->id,
        ]);

        $ownerResponse = $this->actingAs($owner)->get(route('contenus.index'));
        $ownerResponse->assertOk();
        $ownerResponse->assertSee(route('contenus.create'));
        $ownerResponse->assertSee(route('contenus.edit', $ownPub));
        $ownerResponse->assertSee(route('contenus.destroy', $ownPub));
        $ownerResponse->assertDontSee(route('contenus.edit', $otherPub));
        $ownerResponse->assertDontSee(route('contenus.destroy', $otherPub));

        $this->actingAs($owner)->get(route('contenus.edit', $otherPub))->assertForbidden();
        $this->actingAs($owner)->delete(route('contenus.destroy', $otherPub))->assertForbidden();

        $adminResponse = $this->actingAs($admin)->get(route('contenus.index'));
        $adminResponse->assertOk();
        $adminResponse->assertSee(route('contenus.edit', $ownPub));
        $adminResponse->assertSee(route('contenus.destroy', $ownPub));
        $adminResponse->assertSee(route('contenus.edit', $otherPub));
        $adminResponse->assertSee(route('contenus.destroy', $otherPub));
    }
}
