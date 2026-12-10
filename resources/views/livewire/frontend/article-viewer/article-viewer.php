<?php

declare(strict_types=1);

use Livewire\Component;
use VmEngine\WebMS\Models\CmsArticle;
use VmEngine\WebMS\Services\CmsAccessService;
use VmEngine\WebMS\Services\CmsArticleService;
use VmEngine\WebMS\Support\FrontendViewResolver;
use VmEngine\WebMS\Support\Robots;

new class extends Component
{
    public int $article_id;

    public ?CmsArticle $article = null;

    public function mount(int $article_id): void
    {
        $this->article_id = $article_id;
        $this->article = app(CmsArticleService::class)->findPublishedArticleOrFailById(
            $article_id,
            ['section', 'category', 'tags', 'creator'],
        );

        app(CmsAccessService::class)->authorizeView($this->article);
        Robots::apply($this->article);
    }

    public function title(): string
    {
        return $this->article?->translatedMetaTitle() ?? '';
    }

    public function description(): ?string
    {
        return $this->article?->translatedMetaDescription();
    }

    public function render()
    {
        $template = FrontendViewResolver::view(
            $this->article?->resolveCustomView(),
            'webms::livewire.frontend.article-viewer.article-viewer',
        );

        return view($template, ['article' => $this->article])
            ->title($this->title())
            ->layoutData(['description' => $this->description()])
            ->layout(FrontendViewResolver::layout($this->article?->resolveCustomLayout()));
    }
};
