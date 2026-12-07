<?php

declare(strict_types=1);

use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use VmEngine\WebMS\Livewire\Forms\PageFormObject;
use VmEngine\WebMS\Models\CmsPage;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsPageService;
use VmEngine\WebMS\Support\Abilities;
use VmEngine\WebMS\Support\Breadcrumbs;
use VmEngine\WebMS\Traits\WithAccessPicker;
use VmEngine\WebMS\Traits\WithFieldSchemaEditor;

new class extends Component
{
    use WithAccessPicker;
    use WithFieldSchemaEditor;

    public PageFormObject $form;

    #[Locked]
    public ?int $pageId = null;

    #[Locked]
    public ?int $originalParentId = null;

    public ?int $lockedParentId = null;

    public bool $parentLocked = false;

    #[Url()]
    public ?int $parentId = null;

    public function mount(?int $id = null): void
    {
        $this->pageId = $id;

        $access = app(CmsAccessService::class);
        $service = app(CmsPageService::class);

        if ($id) {
            $page = $service->findOrFailById($id);
            $access->authorizeManage($page, 'webms.page.update');
            $this->originalParentId = $page->parent_id;
            $this->form->setPage($page);
        } else {
            // New page: lock parent to whatever was pre-selected (or null for root pages)
            $this->parentLocked = true;
            $parent = $this->parentId ? $service->findOrFailById($this->parentId) : null;
            if ($parent !== null) {
                $access->authorizeManage($parent, 'webms.page.create');
                $this->authorizeChildCreation($parent);
                $this->form->parent_id = $parent->id;
                $this->lockedParentId = $parent->id;
            }
            $this->form->initAccessForNew($parent);
        }

    }

    public function title(): string
    {
        return $this->pageId
            ? __('webms::labels.edit_page')
            : __('webms::labels.add_page');
    }

    public function save(): void
    {
        $this->authorizeSave();

        if ($this->pageId) {
            $this->form->update();
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.page_updated'));
        } else {
            $this->form->store(auth()->id());
            $this->dispatch('ui-notify', variant: 'success', title: 'Success', message: __('webms::labels.page_created'));
        }
        $this->redirect(route('webms.admin.page.index'), navigate: true);
    }

    /**
     * Re-check on every save: the page itself, and the parent when it is new or changed.
     */
    private function authorizeSave(): void
    {
        $access = app(CmsAccessService::class);
        $service = app(CmsPageService::class);

        if ($this->pageId) {
            $access->authorizeManage($service->findOrFailById($this->pageId), 'webms.page.update');
        }

        $parentId = $this->form->parent_id;
        if ($this->pageId === null && $parentId === null) {
            Abilities::authorize('webms.page.create');
        }
        if ($parentId !== null && ($this->pageId === null || $parentId !== $this->originalParentId)) {
            $parent = $service->findOrFailById($parentId);
            $access->authorizeManage($parent, $this->pageId ? 'webms.page.update' : 'webms.page.create');
            $this->authorizeChildCreation($parent);
        }
    }

    /** Dev-locked parents reject new children from non-devs. */
    private function authorizeChildCreation(CmsPage $parent): void
    {
        abort_unless($parent->acceptsChildrenFromCurrentUser(), 403);
    }

    public function updatedFormParentId(): void
    {
        $this->form->refreshCustomFields();
    }

    /** Default the publish date when switching to scheduled (was mutated in Blade on every render). */
    public function updatedFormStatus(string $status): void
    {
        if ($status === 'scheduled' && $this->form->published_at === '') {
            $this->form->published_at = now()->format('Y-m-d H:i');
        }
    }

    #[On('custom-var-allow-add-changed')]
    public function onCustomVarAllowAddChanged(bool $value): void
    {
        $this->form->customVarAllowAdd = $value;
    }

    #[Computed()]
    public function parentOptions(): array
    {
        $access = app(CmsAccessService::class);
        $service = app(CmsPageService::class);

        return array_values(array_filter(
            $service->getParentOptions($this->pageId),
            fn (array $option) => $option['value'] === '' || (int) $option['value'] === $this->form->parent_id
                || (($parent = $service->findOrFailById((int) $option['value']))->acceptsChildrenFromCurrentUser()
                    && $access->canManage($parent, 'webms.page.create')),
        ));
    }

    /** @return list<array{value: string, label: string}> */
    #[Computed()]
    public function childrenDisplayOptions(): array
    {
        return array_map(
            fn (string $display) => ['value' => $display, 'label' => __('webms::labels.children_display_'.$display)],
            CmsPage::CHILDREN_DISPLAYS,
        );
    }

    #[Computed()]
    public function inheritedVisibility(): ?string
    {
        $parent = $this->form->parent_id ? app(CmsPageService::class)->findById($this->form->parent_id) : null;

        return $parent ? app(CmsAccessService::class)->effectiveVisibility($parent)->label() : null;
    }

    /** Whether this page's root has media galleries on (manager, or a save-first hint). */
    #[Computed()]
    public function mediaGalleriesAvailable(): bool
    {
        return (new CmsPage(['parent_id' => $this->form->parent_id]))->mediaGalleriesEnabled()
            || ($this->form->page !== null && $this->form->page->mediaGalleriesEnabled());
    }

    #[Computed()]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.page_list'), url: route('webms.admin.page.index'))
            ->add(label: $this->title());
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }
};
