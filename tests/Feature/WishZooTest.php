<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WishZooTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_family_data_and_images_require_a_session(): void
    {
        $owner = $this->member('owner');
        $wish = $this->wish($owner);

        foreach (['/', "/familia/{$owner->id}", "/deseos/{$wish->id}/foto", '/mis-regalos'] as $path) {
            $this->get($path)->assertRedirect('/entrar');
        }

        $this->get('/entrar')->assertInertia(fn (Assert $page) => $page->component('Access')->where('viewer', null)->missing('members'));
        $this->get('/register')->assertNotFound();
    }

    public function test_invitation_is_single_use_and_activates_the_assigned_profile(): void
    {
        $member = $this->member('guest');
        $member->forceFill(['invite_hash' => hash('sha256', 'test-invite'), 'invite_expires_at' => now()->addHour()])->save();

        $credentials = ['code' => 'test-invite', 'password' => 'a long test password', 'password_confirmation' => 'a long test password'];
        $this->post('/invitacion', $credentials)->assertRedirect('/');
        $this->assertAuthenticatedAs($member);
        $this->assertNull($member->fresh()->invite_hash);
        $this->post('/salir')->assertRedirect('/entrar');
        $this->post('/invitacion', $credentials)->assertSessionHasErrors('code');
        $this->post('/entrar', ['username' => 'guest', 'password' => $credentials['password']])->assertRedirect('/');
        $this->assertAuthenticatedAs($member);
    }

    public function test_the_owner_cannot_query_or_change_a_reservation(): void
    {
        $owner = $this->member('owner');
        $reserver = $this->member('reserver');
        $wish = $this->wish($owner);
        Reservation::query()->create(['wish_id' => $wish->id, 'reserved_by' => $reserver->id]);

        DB::enableQueryLog();
        $this->actingAs($owner)->get("/familia/{$owner->id}")
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertInertia(fn (Assert $page) => $page->where('isOwner', true)->has('items', 1)->missing('items.0.reserved_by'));
        $this->assertFalse(collect(DB::getQueryLog())->contains(fn (array $query) => str_contains($query['query'], 'reservations')));
        DB::disableQueryLog();

        $this->post("/deseos/{$wish->id}/apartado")->assertForbidden();
        $this->delete("/deseos/{$wish->id}/apartado")->assertForbidden();
        $this->from("/familia/{$owner->id}")->delete("/deseos/{$wish->id}")->assertRedirect("/familia/{$owner->id}");
        $this->assertDatabaseMissing('reservations', ['wish_id' => $wish->id]);
    }

    public function test_only_one_giver_can_claim_a_wish_and_only_that_giver_can_release_it(): void
    {
        $owner = $this->member('owner');
        $giver = $this->member('giver');
        $other = $this->member('other');
        $wish = $this->wish($owner);
        $list = "/familia/{$owner->id}";
        $reservation = "/deseos/{$wish->id}/apartado";

        $this->actingAs($giver)->from($list)->post($reservation)->assertRedirect($list);
        $this->get('/mis-regalos')->assertInertia(fn (Assert $page) => $page->has('items', 1)
            ->where('items.0.recipient.id', $owner->id)->where('total', 24950));
        $this->actingAs($other)->get($list)
            ->assertInertia(fn (Assert $page) => $page->where('items.0.reserved_by.id', $giver->id));
        $this->from($list)->post($reservation)->assertSessionHasErrors('reservation');
        $this->delete($reservation)->assertNotFound();
        $this->assertDatabaseCount('reservations', 1);
        $this->get('/mis-regalos')->assertInertia(fn (Assert $page) => $page->has('items', 0)->where('total', 0));
        $this->actingAs($giver)->from('/mis-regalos')->delete($reservation)->assertRedirect('/mis-regalos');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_owners_can_manage_private_photos_and_other_members_cannot_edit_wishes(): void
    {
        Storage::fake('local');
        $owner = $this->member('owner');
        $other = $this->member('other');
        $path = "/familia/{$owner->id}";
        $fields = ['name' => 'Taza', 'priority' => 'love', 'occasion' => 'reyes', 'price' => '249.50'];
        $photo = UploadedFile::fake()->image('wish.png');

        $this->actingAs($owner)->from($path)->post('/deseos', $fields + ['image' => $photo])
            ->assertRedirect($path)->assertSessionHasNoErrors();
        $wish = Wish::query()->sole();
        Storage::disk('local')->assertExists($wish->image_path);
        $this->actingAs($other)->get("/deseos/{$wish->id}/foto")->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->patch("/deseos/{$wish->id}", $fields)->assertForbidden();
        $this->delete("/deseos/{$wish->id}")->assertForbidden();
        $this->actingAs($owner)->from($path)->patch("/deseos/{$wish->id}", $fields + ['remove_image' => true])
            ->assertRedirect($path)->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($wish->image_path);
        $this->get("/deseos/{$wish->id}/foto")->assertNotFound();
    }

    private function member(string $username): User
    {
        return User::query()->create(['username' => $username, 'name' => ucfirst($username), 'avatar' => '🐱', 'color' => 'lilac']);
    }

    private function wish(User $owner): Wish
    {
        return $owner->wishes()->create(['name' => 'Taza', 'priority' => 'love', 'occasion' => 'reyes', 'price_cents' => 24950]);
    }
}
