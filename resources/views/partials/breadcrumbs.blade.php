{{--
    Admin page heading + breadcrumb trail.
    @param \VmEngine\WebMS\Support\Breadcrumbs|null $breadcrumbs
    The heading text comes from the component root's x-data="{ pageName: … }".
--}}
<div class="webms-page-header">
    <h2
        class="webms-page-title"
        x-text="pageName"
    ></h2>

    <nav aria-label="{{ __('webms::labels.breadcrumb') }}">
        <ol class="webms-breadcrumbs">
            <li>
                <a
                    class="webms-breadcrumbs__link"
                    href="{{ route('webms.admin.index') }}"
                    wire:navigate
                >{{ __('webms::labels.admin_home') }}</a>
            </li>
            @if (isset($breadcrumbs) && $breadcrumbs->hasItems())
                @foreach ($breadcrumbs->items() as $breadcrumb)
                    <li class="webms-breadcrumbs__item">
                        <i
                            class="ph ph-caret-right webms-breadcrumbs__sep"
                            aria-hidden="true"
                        ></i>
                        @if ($loop->last)
                            <span aria-current="page">
                                @if (!empty($breadcrumb['icon']))
                                    <i
                                        class="{{ $breadcrumb['icon'] }}"
                                        aria-hidden="true"
                                    ></i>
                                @endif
                                {{ $breadcrumb['label'] }}
                            </span>
                        @else
                            <a
                                class="webms-breadcrumbs__link"
                                href="{{ $breadcrumb['url'] }}"
                                wire:navigate
                            >{{ $breadcrumb['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            @endif
        </ol>
    </nav>
</div>
