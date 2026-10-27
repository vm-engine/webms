<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\CategoryFormObject;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    public CategoryFormObject $form;

    #[Locked]
    public ?int $categoryId = null;

    #[Locked]
    public int $sectionId;

    public function mount(int $sectionId, ?int $id = null): void
    {
        $this->sectionId = $sectionId;
        $this->categoryId = $id;

        $this->authorizeSection($id ? 'webms.article.category.update' : 'webms.article.category.create');

        if ($id) {
            $category = app(CmsArticleService::class)->findCategoryOrFailById($id);
            abort_unless($category->section_id === $sectionId, 404);
            $this->form->setCategory($category);
        } else {
            $this->form->section_id = $sectionId;
        }

    }

    public function title(): string
    {
        return $this->categoryId ? __('webms::labels.edit_category') : __('webms::labels.add_category');
    }

    public function save(): void
    {
        $this->authorizeSection($this->categoryId ? 'webms.article.category.update' : 'webms.article.category.create');
        $this->form->section_id = $this->sectionId;

        if ($this->categoryId) {
            $this->form->update();
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.category_updated'));
        } else {
            $this->form->store(auth()->id());
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.category_created'));
        }
        $this->redirect(route('webms.admin.category.index', ['sectionId' => $this->sectionId]), navigate: true);
    }

    /** Categories are managed by whoever manages their section. */
    private function authorizeSection(string $ability): void
    {
        app(CmsAccessService::class)->authorizeManage(
            app(CmsArticleService::class)->findSectionOrFailById($this->sectionId),
            $ability,
        );
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function sectionName(): string
    {
        return app(CmsArticleService::class)->findSectionById($this->sectionId)?->title ?? '';
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.section_list'), icon: 'ph ph-stack', url: route('webms.admin.section.index'))
            ->add(label: $this->sectionName, url: route('webms.admin.category.index', ['sectionId' => $this->sectionId]))
            ->add(label: __('webms::labels.category_list'), url: route('webms.admin.category.index', ['sectionId' => $this->sectionId]))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
