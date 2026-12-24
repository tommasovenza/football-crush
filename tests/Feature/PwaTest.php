<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** PWA: manifest collegato nel layout, icone presenti, service worker senza cache. */
class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_links_the_manifest(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<link rel="manifest" href="'.asset('manifest.json').'"', false)
            ->assertSee('<meta name="theme-color" content="#0A2A6B"', false);
    }

    public function test_manifest_has_name_color_and_real_icons(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Football Crush', $manifest['name']);
        $this->assertSame('#0A2A6B', $manifest['theme_color']);
        $this->assertSame(['192x192', '512x512'], array_column($manifest['icons'], 'sizes'));

        foreach ($manifest['icons'] as $icon) {
            [$width, $height] = getimagesize(public_path($icon['src']));
            $this->assertSame($icon['sizes'], "{$width}x{$height}");
        }
    }

    public function test_service_worker_never_caches_pages(): void
    {
        $worker = file_get_contents(public_path('sw.js'));

        $this->assertStringNotContainsString('caches', $worker);
        $this->assertStringNotContainsString("'fetch'", $worker);
    }
}
