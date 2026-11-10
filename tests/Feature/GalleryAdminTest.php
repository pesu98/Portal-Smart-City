<?php
namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void { parent::setUp(); Storage::fake('public'); }
    private function admin(): void { $this->actingAs(User::factory()->create())->withSession(['admin.last_activity' => now()->timestamp]); }
    private function fields(array $extra = []): array { return array_replace(['title'=>'City Album','album_date'=>'2026-10-14','status'=>'published'], $extra); }
    private function album(array $extra = []): GalleryAlbum { return GalleryAlbum::create($this->fields($extra)); }
    private function photo(GalleryAlbum $album, string $name = 'photo.jpg', int $order = 1): GalleryImage {
        $path = 'gallery/images/'.$name; Storage::disk('public')->put($path, 'image');
        return $album->images()->create(['image_path'=>$path,'caption'=>'Community photo','sort_order'=>$order]);
    }

    public function test_all_gallery_admin_routes_require_authentication(): void {
        $album = $this->album();
        foreach (['/admin/gallery','/admin/gallery/create',"/admin/gallery/{$album->id}/edit","/admin/gallery/{$album->id}/images"] as $url) $this->get($url)->assertRedirect(route('login'));
        $this->post('/admin/gallery', $this->fields())->assertRedirect(route('login'));
        $this->put("/admin/gallery/{$album->id}", $this->fields())->assertRedirect(route('login'));
        $this->delete("/admin/gallery/{$album->id}")->assertRedirect(route('login'));
        foreach (['post','put','delete'] as $method) $this->$method("/admin/gallery/{$album->id}/images")->assertRedirect(route('login'));
    }

    public function test_three_admin_views_render_and_sidebar_is_enabled(): void {
        $this->admin(); $album=$this->album(); $this->photo($album);
        $this->get(route('admin.gallery.index'))->assertOk()->assertSee('City Album')->assertSee('Manage Images')->assertSee('admin-gallery.css');
        $this->get(route('admin.gallery.create'))->assertOk()->assertSee('name="next" value="images"', false)->assertSee('Album Guidelines')->assertDontSee('name="short_description"', false);
        $this->get(route('admin.gallery.edit',$album))->assertOk()->assertSee('value="City Album"',false);
        $this->get(route('admin.gallery.images.index',$album))->assertOk()->assertSee('Community photo')->assertSee('Save Order')->assertSee('data-gallery-delete-selected',false);
    }

    public function test_add_album_steps_keep_the_same_album_and_menu_context(): void {
        $this->admin();
        $this->get(route('admin.gallery.create'))->assertOk()->assertSee('name="next" value="images"', false)
            ->assertDontSee('name="sort_order"', false)->assertSee('name="cover_image"', false);
        $this->post(route('admin.gallery.store', ['flow'=>'add']),$this->fields([
            'next'=>'images','cover_image'=>UploadedFile::fake()->image('cover.jpg'),
        ]))->assertRedirect(route('admin.gallery.images.index',['album'=>1,'flow'=>'add']));
        $album=GalleryAlbum::firstOrFail(); $cover=$album->cover_image;
        $params=['album'=>$album,'flow'=>'add'];
        $response=$this->get(route('admin.gallery.images.index',$params))->assertOk()
            ->assertSee('Add Gallery Album')->assertSee('Back to Album Details')
            ->assertSee(route('admin.gallery.edit',$params),false);
        $this->assertMatchesRegularExpression('/<a[^>]+class="is-active"[^>]+aria-current="page"[^>]*>.*?Add Album<\/a>/s',$response->getContent());
        $this->post(route('admin.gallery.images.store',$params),['images'=>[UploadedFile::fake()->image('photo.jpg')]])
            ->assertRedirect(route('admin.gallery.images.index',$params));
        $this->get(route('admin.gallery.edit',$params))->assertOk()->assertSee('value="City Album"',false)->assertSee(basename($cover));
        $this->put(route('admin.gallery.update',$params),$this->fields(['title'=>'Updated Album','next'=>'images']))
            ->assertRedirect(route('admin.gallery.images.index',$params));
        $this->assertDatabaseCount('gallery_albums',1); $this->assertDatabaseCount('gallery_images',1);
        $this->assertSame('Updated Album',$album->fresh()->title);
        $this->assertSame($cover,$album->fresh()->cover_image);
        $image=$album->images()->firstOrFail();
        $this->put(route('admin.gallery.images.update',$params),['images'=>[['id'=>$image->id,'caption'=>'Saved caption','sort_order'=>1]]])
            ->assertRedirect(route('admin.gallery.images.index',$params));
        $this->delete(route('admin.gallery.images.destroy',$params),['selected'=>[$image->id]])
            ->assertRedirect(route('admin.gallery.images.index',$params));
    }

    public function test_step_validation_returns_to_the_same_add_album_step(): void {
        $this->admin(); $album=$this->album(); $params=['album'=>$album,'flow'=>'add'];
        $this->from(route('admin.gallery.edit',$params))->put(route('admin.gallery.update',$params),$this->fields(['title'=>'','next'=>'images']))
            ->assertRedirect(route('admin.gallery.edit',$params))->assertSessionHasErrors('title');
        $this->from(route('admin.gallery.images.index',$params))->post(route('admin.gallery.images.store',$params),[])
            ->assertRedirect(route('admin.gallery.images.index',$params))->assertSessionHasErrors('images');
    }

    public function test_album_creation_with_cover_and_manage_redirect(): void {
        $this->admin();
        $this->post(route('admin.gallery.store'),$this->fields(['cover_image'=>UploadedFile::fake()->image('cover.jpg'),'next'=>'images']))
            ->assertSessionHasNoErrors()->assertSessionHas('success')->assertRedirect(route('admin.gallery.images.index',1));
        $album=GalleryAlbum::firstOrFail();
        $this->assertStringStartsWith('gallery/covers/',$album->cover_image);
        Storage::disk('public')->assertExists($album->cover_image);
        $this->assertSame('2026-10-14',$album->album_date->toDateString());
    }

    public function test_album_without_cover_uses_placeholder_then_first_sorted_photo(): void {
        $this->admin();
        $this->post(route('admin.gallery.store'),$this->fields())->assertRedirect(route('admin.gallery.index'));
        $album=GalleryAlbum::firstOrFail();
        $this->assertNull($album->cover_image);
        $this->assertSame(asset('images/gallery-placeholder.svg'),$album->cover_url);
        $this->photo($album,'later.jpg',8); $first=$this->photo($album,'first.jpg',1);
        $this->assertSame($first->image_url,$album->fresh()->cover_url);
    }

    public function test_cover_retained_replaced_and_removed(): void {
        $this->admin(); Storage::disk('public')->put('gallery/covers/old.jpg','old');
        $album=$this->album(['cover_image'=>'gallery/covers/old.jpg']);
        $this->put(route('admin.gallery.update',$album),$this->fields())->assertSessionHasNoErrors();
        $this->assertSame('gallery/covers/old.jpg',$album->fresh()->cover_image);
        $this->put(route('admin.gallery.update',$album),$this->fields(['cover_image'=>UploadedFile::fake()->image('new.webp')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing('gallery/covers/old.jpg');
        $path=$album->fresh()->cover_image; Storage::disk('public')->assertExists($path);
        $this->put(route('admin.gallery.update',$album),$this->fields(['remove_cover'=>1]))->assertSessionHasNoErrors();
        $this->assertNull($album->fresh()->cover_image); Storage::disk('public')->assertMissing($path);
    }

    public function test_album_validation_keeps_input_and_saves_nothing(): void {
        $this->admin();
        $this->from(route('admin.gallery.create'))->post(route('admin.gallery.store'),$this->fields([
            'title'=>str_repeat('x',81),'album_date'=>'invalid',
            'cover_image'=>UploadedFile::fake()->image('large.jpg')->size(10241),
        ]))->assertSessionHasErrors(['title','album_date','cover_image'])->assertSessionHasInput('title',str_repeat('x',81));
        $this->assertDatabaseCount('gallery_albums',0);
        $this->assertSame([],Storage::disk('public')->allFiles('gallery'));
    }

    public function test_uploads_multiple_photos_in_selection_order_and_accepts_ten_mb(): void {
        $this->admin(); $album=$this->album();
        $this->post(route('admin.gallery.images.store',$album),['images'=>[
            UploadedFile::fake()->image('one.jpg')->size(10240),
            UploadedFile::fake()->image('two.png'), UploadedFile::fake()->image('three.webp'),
        ]])->assertSessionHasNoErrors()->assertRedirect(route('admin.gallery.images.index',$album));
        $this->assertSame([1,2,3],$album->images()->orderBy('id')->pluck('sort_order')->all());
        foreach($album->images as $image) { $this->assertStringStartsWith('gallery/images/',$image->image_path); Storage::disk('public')->assertExists($image->image_path); }
    }

    public function test_invalid_upload_is_atomic_and_rejects_wrong_types_and_oversize(): void {
        $this->admin(); $album=$this->album();
        foreach([UploadedFile::fake()->create('bad.svg',10,'image/svg+xml'),UploadedFile::fake()->image('big.jpg')->size(10241)] as $bad) {
            $this->post(route('admin.gallery.images.store',$album),['images'=>[UploadedFile::fake()->image('good.jpg'),$bad]])->assertSessionHasErrors('images.1');
        }
        $this->assertDatabaseCount('gallery_images',0);
        $this->assertSame([],Storage::disk('public')->allFiles('gallery'));
    }

    public function test_upload_batch_limit_and_count(): void {
        $this->admin(); $album=$this->album();
        $files=[]; for($i=0;$i<6;$i++) $files[]=UploadedFile::fake()->image("photo{$i}.jpg");
        $this->post(route('admin.gallery.images.store',$album),['images'=>$files])->assertSessionHasErrors('images');
        $files=[]; for($i=0;$i<4;$i++) $files[]=UploadedFile::fake()->image("photo{$i}.jpg")->size(10240);
        $this->post(route('admin.gallery.images.store',$album),['images'=>$files])->assertSessionHasErrors('images');
        $this->assertDatabaseCount('gallery_images',0);
    }

    public function test_captions_and_order_are_saved_together(): void {
        $this->admin(); $album=$this->album(); $a=$this->photo($album,'a.jpg',1); $b=$this->photo($album,'b.jpg',2);
        $this->put(route('admin.gallery.images.update',$album),['images'=>[
            ['id'=>$a->id,'caption'=>'Updated caption','sort_order'=>2],['id'=>$b->id,'caption'=>null,'sort_order'=>1],
        ]])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertSame('Updated caption',$a->fresh()->caption);
        $this->assertSame([$b->id,$a->id],$album->images()->orderBy('sort_order')->pluck('id')->all());
    }

    public function test_cross_album_updates_and_deletes_are_rejected_without_partial_changes(): void {
        $this->admin(); $album=$this->album(); $other=$this->album(['title'=>'Other']); $a=$this->photo($album,'own.jpg'); $b=$this->photo($other,'other.jpg');
        $this->put(route('admin.gallery.images.update',$album),['images'=>[
            ['id'=>$a->id,'caption'=>'Must not save','sort_order'=>5],['id'=>$b->id,'caption'=>'Wrong album','sort_order'=>6],
        ]])->assertSessionHasErrors('images.1.id');
        $this->assertSame('Community photo',$a->fresh()->caption);
        $this->delete(route('admin.gallery.images.destroy',$album),['selected'=>[$a->id,$b->id]])->assertSessionHasErrors('selected.1');
        $this->assertDatabaseCount('gallery_images',2); Storage::disk('public')->assertExists($b->image_path);
    }

    public function test_caption_order_and_duplicate_id_validation(): void {
        $this->admin(); $album=$this->album(); $a=$this->photo($album);
        $this->put(route('admin.gallery.images.update',$album),['images'=>[['id'=>$a->id,'caption'=>str_repeat('a',1001),'sort_order'=>-2]]])
            ->assertSessionHasErrors(['images.0.caption','images.0.sort_order']);
        $this->put(route('admin.gallery.images.update',$album),['images'=>[['id'=>$a->id,'sort_order'=>1],['id'=>$a->id,'sort_order'=>2]]])->assertSessionHasErrors('images.0.id');
    }

    public function test_bulk_delete_removes_selected_files_only(): void {
        $this->admin(); $album=$this->album(); $a=$this->photo($album,'a.jpg'); $b=$this->photo($album,'b.jpg'); $c=$this->photo($album,'c.jpg');
        $this->delete(route('admin.gallery.images.destroy',$album),['selected'=>[$a->id,$b->id]])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('gallery_images',1); Storage::disk('public')->assertMissing($a->image_path); Storage::disk('public')->assertMissing($b->image_path); Storage::disk('public')->assertExists($c->image_path);
    }

    public function test_album_delete_cascades_records_and_cleans_its_cover_and_photos(): void {
        $this->admin(); Storage::disk('public')->put('gallery/covers/album.jpg','cover');
        $album=$this->album(['cover_image'=>'gallery/covers/album.jpg']); $photo=$this->photo($album);
        $this->delete(route('admin.gallery.destroy',$album))->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseCount('gallery_albums',0); $this->assertDatabaseCount('gallery_images',0);
        Storage::disk('public')->assertMissing('gallery/covers/album.jpg'); Storage::disk('public')->assertMissing($photo->image_path);
    }

    public function test_shared_files_and_original_assets_are_not_deleted(): void {
        $this->admin(); $album=$this->album(); $photo=$this->photo($album,'shared.jpg');
        $other=$this->album(['cover_image'=>$photo->image_path]);
        $this->delete(route('admin.gallery.destroy',$album))->assertRedirect();
        Storage::disk('public')->assertExists($photo->image_path);
        $other->update(['cover_image'=>'images/smartcity.jpg']);
        $this->delete(route('admin.gallery.destroy',$other))->assertRedirect();
        $this->assertFileExists(public_path('images/smartcity.jpg'));
    }

    public function test_search_year_sort_and_pagination(): void {
        $this->admin();
        for($i=0;$i<8;$i++) $this->album(['title'=>"Event {$i}",'album_date'=>'2025-01-'.str_pad((string)($i+1),2,'0',STR_PAD_LEFT)]);
        $this->album(['title'=>'Special Event','album_date'=>'2026-01-01']);
        $this->get(route('admin.gallery.index').'?search=Special&year=2026')->assertSee('Special Event')->assertDontSee('Event 0')->assertSee('of 1 albums');
        $this->get(route('admin.gallery.index').'?sort=sort_order&direction=asc')->assertSeeInOrder(['Special Event','Event 7','Event 6']);
        $this->get(route('admin.gallery.index').'?sort=date&direction=asc')->assertSeeInOrder(['Special Event','Event 7','Event 6']);
        $this->get(route('admin.gallery.index').'?page=2')->assertSee('Page 2 of 2');
        $this->get(route('admin.gallery.index'))->assertSeeInOrder(['Special Event','Event 7','Event 6'])->assertDontSee('id="album-sort"',false);
    }

    public function test_public_gallery_uses_database_order_captions_dates_and_safe_urls(): void {
        $later=$this->album(['title'=>'Later Album','album_date'=>'2025-01-01']); $first=$this->album(['title'=>'First Album','album_date'=>'2026-10-14']);
        $a=$this->photo($first,'last.jpg',9); $b=$this->photo($first,'first.jpg',1);
        $b->update(['caption'=>'<script>alert(1)</script>']);
        $response=$this->get(route('gallery'))->assertOk()->assertSeeInOrder(['First Album','Later Album'])->assertSee('14 Oct 2026');
        preg_match('~<script type="application/json" id="gallery-data">\s*(.*?)\s*</script>~s',$response->getContent(),$matches);
        $albums=json_decode($matches[1],true,512,JSON_THROW_ON_ERROR);
        $this->assertSame($first->id,$albums[0]['id']);
        $this->assertArrayNotHasKey('description', $albums[0]);
        $this->assertSame([$b->image_url,$a->image_url],array_column($albums[0]['photos'],0));
        $this->assertStringNotContainsString('<script>alert(1)</script>',$response->getContent());
        $this->assertStringContainsString('aria-disabled="true"',$response->getContent());
    }

    public function test_empty_public_gallery_and_missing_albums_are_safe(): void {
        $this->get(route('gallery'))->assertOk()->assertSee('No albums published yet');
        $this->admin(); $this->get('/admin/gallery/999/edit')->assertNotFound(); $this->get('/admin/gallery/999/images')->assertNotFound();
    }

    public function test_subfolder_asset_urls_preserve_xampp_base_path(): void {
        $album=$this->album(); $photo=$this->photo($album);
        $this->call('GET','http://localhost/smart-iskandar-puteri/public/gallery',[],[],[],[
            'SCRIPT_NAME'=>'/smart-iskandar-puteri/public/index.php','SCRIPT_FILENAME'=>public_path('index.php'),'PHP_SELF'=>'/smart-iskandar-puteri/public/index.php',
        ])->assertOk()->assertSee('http://localhost/smart-iskandar-puteri/public/storage/gallery/images/photo.jpg',false);
    }

    public function test_album_limit_counts_existing_images_and_rejects_the_whole_batch(): void {
        $this->admin(); $album=$this->album();
        for ($i=0; $i<4; $i++) $this->photo($album, "existing{$i}.jpg", $i+1);
        $before=Storage::disk('public')->allFiles('gallery');
        $params=['album'=>$album,'flow'=>'add'];
        $this->get(route('admin.gallery.images.index',$params))->assertOk()
            ->assertViewHas('remainingSlots',1)->assertSee('data-gallery-remaining="1"',false);
        $this->from(route('admin.gallery.images.index',$params))->post(route('admin.gallery.images.store',$params),[
            'images'=>[UploadedFile::fake()->image('one.jpg'),UploadedFile::fake()->image('two.jpg')],
        ])->assertRedirect(route('admin.gallery.images.index',$params))->assertSessionHasErrors('images');
        $this->assertSame(4,$album->images()->count());
        $this->assertSame($before,Storage::disk('public')->allFiles('gallery'));
    }

    public function test_five_images_are_allowed_but_a_sixth_is_blocked_and_cover_is_separate(): void {
        $this->admin(); $album=$this->album(['cover_image'=>'gallery/covers/cover.jpg']);
        Storage::disk('public')->put($album->cover_image,'cover');
        $files=[]; for($i=0;$i<5;$i++) $files[]=UploadedFile::fake()->image("photo{$i}.jpg");
        $this->post(route('admin.gallery.images.store',$album),['images'=>$files])->assertSessionHasNoErrors();
        $this->assertSame(5,$album->images()->count());
        $before=Storage::disk('public')->allFiles('gallery');
        $this->post(route('admin.gallery.images.store',$album),['images'=>[UploadedFile::fake()->image('sixth.jpg')]])->assertSessionHasErrors('images');
        $this->assertSame(5,$album->images()->count());
        $this->assertSame($before,Storage::disk('public')->allFiles('gallery'));
        $response=$this->get(route('admin.gallery.images.index',$album))->assertOk()->assertViewHas('remainingSlots',0)->assertSee('Album limit reached');
        $dom=new \DOMDocument(); @$dom->loadHTML($response->getContent()); $xpath=new \DOMXPath($dom);
        $this->assertSame(1,$xpath->query('//input[@id="gallery-files" and @disabled]')->length);
        $this->assertSame(2,$xpath->query('//button[@data-gallery-browse="gallery-files" and @disabled]')->length);
        Storage::disk('public')->assertExists($album->cover_image);
        $other=$this->album(['title'=>'Other']);
        $this->post(route('admin.gallery.images.store',$other),['images'=>[UploadedFile::fake()->image('other.jpg')]])->assertSessionHasNoErrors();
        $this->assertSame(1,$other->images()->count());
    }

    public function test_deleting_a_photo_frees_one_slot(): void {
        $this->admin(); $album=$this->album();
        for ($i=0; $i<5; $i++) $this->photo($album, "photo{$i}.jpg", $i+1);
        $image=$album->images()->firstOrFail();
        $this->delete(route('admin.gallery.images.destroy',$album),['selected'=>[$image->id]])->assertSessionHasNoErrors();
        $this->get(route('admin.gallery.images.index',$album))->assertOk()->assertViewHas('remainingSlots',1);
        $this->post(route('admin.gallery.images.store',$album),['images'=>[UploadedFile::fake()->image('replacement.jpg')]])->assertSessionHasNoErrors();
        $this->assertSame(5,$album->images()->count());
    }

    public function test_older_albums_over_limit_keep_images_and_can_still_edit_and_delete(): void {
        $this->admin(); $album=$this->album();
        for ($i=0; $i<6; $i++) $this->photo($album, "legacy{$i}.jpg", $i+1);
        $this->get(route('admin.gallery.images.index',$album))->assertOk()->assertViewHas('remainingSlots',0);
        $image=$album->images()->firstOrFail();
        $this->put(route('admin.gallery.images.update',$album),['images'=>[['id'=>$image->id,'caption'=>'Updated','sort_order'=>8]]])->assertSessionHasNoErrors();
        $this->post(route('admin.gallery.images.store',$album),['images'=>[UploadedFile::fake()->image('extra.jpg')]])->assertSessionHasErrors('images');
        $this->assertSame(6,$album->images()->count());
        $this->assertSame('Updated',$image->fresh()->caption);
        $this->delete(route('admin.gallery.images.destroy',$album),['selected'=>[$image->id]])->assertSessionHasNoErrors();
        $this->assertSame(5,$album->images()->count());
        $this->get(route('admin.gallery.images.index',$album))->assertOk()->assertViewHas('remainingSlots',0);
    }
}
