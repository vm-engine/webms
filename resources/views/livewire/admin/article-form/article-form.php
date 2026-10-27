<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\ArticleFormObject;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithAccessPicker;

new class extends Component
{
    use WithAccessPicker;

    public ArticleFormObject $form;

    #[Locked]
    public ?int $articleId = null;

    #[Locked]
    public int $sectionId;

    public function mount(int $sectionId, ?int $id = null): void
    {
        $this->sectionId = $sectionId;
        $this->articleId = $id;

        $service = app(CmsArticleService::class);
        $access = app(CmsAccessService::class);
        $section = $service->findSectionOrFailById($sectionId);

        if ($id) {
            $article = $service->findArticleOrFailById($id, ['tags']);
            abort_unless($article->section_id === $sectionId, 404);
            $access->authorizeManage($article, 'webms.article.update');
            $this->form->setArticle($article);
        } else {
            $access->authorizeManage($section, 'webms.article.create');
            $this->form->section_id = $sectionId;
            $this->form->initAccessForNew($section);
            $this->form->fillCustomFields(new CmsArticle(['section_id' => $sectionId]));
        }

    }

    public function title(): string
    {
        return $this->articleId
            ? __('webms::labels.edit_article')
            : __('webms::labels.add_article');
    }

    public function save(): void
    {
        $this->authorizeSave();

        if ($this->articleId) {
            $this->form->update(auth()->id());
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.article_updated'));
        } else {
            $this->form->store(auth()->id());
            $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.article_created'));
        }
        $this->redirect(route('webms.admin.section.article.index', ['sectionId' => $this->sectionId]), navigate: true);
    }

    /** Re-check on save; the article always stays in the route's section. */
    private function authorizeSave(): void
    {
        $service = app(CmsArticleService::class);
        $access = app(CmsAccessService::class);

        if ($this->articleId) {
            $article = $service->findArticleOrFailById($this->articleId);
            abort_unless($article->section_id === $this->sectionId, 404);
            $access->authorizeManage($article, 'webms.article.update');
        } else {
            $access->authorizeManage($service->findSectionOrFailById($this->sectionId), 'webms.article.create');
        }

        $this->form->section_id = $this->sectionId;
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    public function searchTags(string $query): array
    {
        return app(CmsArticleService::class)->searchTagOptions($query);
    }

    public function loadTags(array $ids): array
    {
        return app(CmsArticleService::class)->loadTagOptions($ids);
    }

    /** @return list<array{value: string, label: string}> */
    #[Computed()]
    public function displayOverrideOptions(): array
    {
        return array_map(
            fn (string $key) => ['value' => $key, 'label' => __('webms::labels.display_override_'.$key)],
            array_keys(ArticleFormObject::DISPLAY_OVERRIDES),
        );
    }

    #[Computed()]
    public function inheritedVisibility(): ?string
    {
        $section = app(CmsArticleService::class)->findSectionById($this->sectionId);

        return $section ? app(CmsAccessService::class)->effectiveVisibility($section)->label() : null;
    }

    #[Computed()]
    public function sectionName(): string
    {
        return app(CmsArticleService::class)->findSectionById($this->sectionId)?->title ?? '';
    }

    #[Computed()]
    public function categoryOptions(): array
    {
        return app(CmsArticleService::class)->getCategoryOptions(
            sectionId: $this->sectionId,
            emptyLabel: '-- No Category --',
        );
    }

    #[Computed()]
    public function tagOptions(): array
    {
        return app(CmsArticleService::class)->getTagSuggestionMap();
    }

    /** Whether the article's section has media galleries on (manager, or a save-first hint). */
    #[Computed()]
    public function mediaGalleriesAvailable(): bool
    {
        return (new CmsArticle(['section_id' => $this->form->section_id]))->mediaGalleriesEnabled();
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.section_list'), icon: 'ph ph-stack', url: route('webms.admin.section.index'))
            ->add(label: $this->sectionName, url: route('webms.admin.section.article.index', ['sectionId' => $this->sectionId]))
            ->add(label: __('webms::labels.article_list'), url: route('webms.admin.section.article.index', ['sectionId' => $this->sectionId]))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
