<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use VmEngine\WebMS\Models\WebmsFile;
use VmEngine\WebMS\Tests\Fixtures\User;

describe('<x-webms::rte>', function () {
    it('renders the ui-kit editor with the file-manager extension when file-manager is enabled', function () {
        config(['webms.file_manager' => true]);

        $this->blade('<x-webms::rte name="form.body" value="<p>Hello</p>" />')
            ->assertSee('x-data="uiRte(', false)
            ->assertSee('\u0022field\u0022:\u0022form.body\u0022', false)
            ->assertSee('\u0022extension\u0022:\u0022webms-fm\u0022', false)
            ->assertSee('\u0022pickerKey\u0022:\u0022jodit-form.body\u0022', false)
            ->assertSee('webms-jodit-fm-form-body', false)
            ->assertDontSee('underline', false);
    })->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');

    it('renders the ui-kit editor with the upload extension when file-manager is off', function () {
        config(['webms.file_manager' => false]);

        $this->blade('<x-webms::rte name="form.body" value="" />')
            ->assertSee('\u0022extension\u0022:\u0022webms-upload\u0022', false)
            ->assertSee(str_replace('/', '\\\\\\/', route('webms.admin.editor.upload')), false)
            ->assertDontSee('filemanager', false);
    });

    it('serves the self-hosted Jodit assets through ui-kit', function () {
        $this->get(route('ui-kit.assets', ['file' => 'vendor/jodit/jodit.min.js']))->assertOk();
        $this->get(route('ui-kit.assets', ['file' => 'vendor/jodit/jodit.min.css']))->assertOk();
    });

    it('passes the video button label to the editor extension', function () {
        config(['webms.file_manager' => true]);

        $this->blade('<x-webms::rte name="form.body" value="" />')
            ->assertSee(__('webms::labels.rte_insert_video'), false);
    })->skip(! fileManagerInstalled(), 'vm-engine/file-manager is not installed');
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
