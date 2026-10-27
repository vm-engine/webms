<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use VmEngine\WebMS\Livewire\Forms\TagFormObject;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    use WithPagination;

    public TagFormObject $form;

    #[Url()]
    public string $q = '';

    #[Url()]
    public int $limit = 20;

    public function title(): string
    {
        return __('webms::labels.tag_list');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    #[On('load-tag')]
    public function loadTag(int $id): void
    {
        $tag = app(CmsArticleService::class)->findTagOrFailById($id);
        $this->form->setTag($tag);
    }

    #[On('reset-tag-form')]
    public function resetForm(): void
    {
        $this->form->reset();
    }

    public function save(): void
    {
        if ($this->form->tag) {
            $this->form->update();
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.tag_updated'));
        } else {
            $this->form->store();
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.tag_created'));
        }
        $this->dispatch('close-modal-tag-form');
        unset($this->tagList);
    }

    public function delete(string $token): void
    {
        try {
            app(CmsArticleService::class)->deleteTagByToken($token);
        } catch (Exception $e) {
            $this->dispatch('webms-notify', variant: 'danger', title: 'Error', message: $e->getMessage());

            return;
        }

        $this->dispatch('webms-confirmed');
        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.tag_deleted'));
        unset($this->tagList);
    }

    #[Computed()]
    public function tagList()
    {
        return app(CmsArticleService::class)->paginateTags(
            filters: ['q' => $this->q],
            perPage: $this->limit,
        );
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.tag_list'), icon: 'ph ph-tag');
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
