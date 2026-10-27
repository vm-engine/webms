<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use VmEngine\WebMS\Models\WebmsFile;
use VmEngine\WebMS\Tests\Fixtures\User;
use VmEngine\WebMS\View\Components\Ui\Rte;

describe('<x-webms::rte>', function () {
    it('renders Jodit with the file-manager extension when file-manager is enabled', function () {
        config(['webms.file_manager' => true]);

        $this->blade('<x-webms::rte name="form.body" value="<p>Hello</p>" />')
            ->assertSee('x-data="webmsRte(', false)
            ->assertSee('&quot;field&quot;:&quot;form.body&quot;', false)
            ->assertSee('&quot;extension&quot;:&quot;webms-fm&quot;', false)
            ->assertSee('&quot;pickerKey&quot;:&quot;jodit-form.body&quot;', false)
            ->assertSee('webms-jodit-fm-form-body', false)
            ->assertSee('&lt;p&gt;Hello&lt;/p&gt;', false)
            ->assertDontSee('underline', false);
    });

    it('renders Jodit with the upload extension when file-manager is off', function () {
        config(['webms.file_manager' => false]);

        $this->blade('<x-webms::rte name="form.body" value="" />')
            ->assertSee('&quot;extension&quot;:&quot;webms-upload&quot;', false)
            ->assertSee(e(json_encode(route('webms.admin.editor.upload'))), false)
            ->assertDontSee('filemanager', false);
    });

    it('points at the self-hosted Jodit assets', function () {
        // @assets is injected into the page head by Livewire; check the URLs it uses.
        $assets = (new Rte('form.body'))->assets();

        expect($assets['js'])->toContain('/webms-assets/jodit/jodit.min.js?v=')
            ->and($assets['css'])->toContain('/webms-assets/jodit/jodit.min.css?v=')
            ->and($assets['runtime'])->toContain('/webms-assets/webms-rte.js?v=');

        $this->get($assets['js'])->assertOk();
    });

    it('passes the video button label to the editor extension', function () {
        config(['webms.file_manager' => true]);

        $this->blade('<x-webms::rte name="form.body" value="" />')
            ->assertSee(e(json_encode(__('webms::labels.rte_insert_video'))), false);
    });
});

describe('editor upload endpoint', function () {
    beforeEach(fn () => Storage::fake('public'));

    it('stores uploads and answers in jodit format', function () {
        $this->actingAs(webmsUser())
            ->post(route('webms.admin.editor.upload'), ['files' => [UploadedFile::fake()->image('photo.png')]])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.isImages', [true])
            ->assertJsonPath('data.files.0', WebmsFile::firstOrFail()->getUrl());

        Storage::disk('public')->assertExists(WebmsFile::firstOrFail()->path);
    });

    it('rejects disallowed files with a jodit error answer', function () {
        $this->actingAs(webmsUser())
            ->postJson(route('webms.admin.editor.upload'), ['files' => [UploadedFile::fake()->create('evil.php', 1)]])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        expect(WebmsFile::count())->toBe(0);
    });

    // store() names the file by its content-guessed extension, so a renamed HTML
    // file would land on the public disk as .html (stored XSS) unless content is checked.
    it('rejects files whose content does not match an allowed type', function () {
        // A real file: fake uploads report their MIME type from the name, not the content.
        $path = tempnam(sys_get_temp_dir(), 'webms');
        file_put_contents($path, '<!DOCTYPE html><html><body><script>alert(1)</script></body></html>');

        $this->actingAs(webmsUser())
            ->postJson(route('webms.admin.editor.upload'), ['files' => [new UploadedFile($path, 'evil.jpg', null, null, true)]])
            ->assertStatus(422);

        expect(WebmsFile::count())->toBe(0)
            ->and(Storage::disk('public')->allFiles())->toBe([]);
    });

    it('does not allow svg uploads by default', function () {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>';

        $this->actingAs(webmsUser())
            ->postJson(route('webms.admin.editor.upload'), ['files' => [UploadedFile::fake()->createWithContent('logo.svg', $svg)]])
            ->assertStatus(422);
    });

    it('requires an admin user', function () {
        $this->post(route('webms.admin.editor.upload'))->assertRedirect(route('login'));

        $outsider = User::forceCreate(['name' => 'x', 'email' => 'x@example.com', 'password' => 'x']);

        $this->actingAs($outsider)->post(route('webms.admin.editor.upload'))->assertForbidden();
    });
});
