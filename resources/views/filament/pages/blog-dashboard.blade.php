<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-3">
        @foreach([
            ['label' => __('blog.dashboard.total'), 'value' => $total],
            ['label' => __('blog.dashboard.published'), 'value' => $published],
            ['label' => __('blog.dashboard.drafts'), 'value' => $drafts],
            ['label' => __('blog.dashboard.scheduled'), 'value' => $scheduled],
            ['label' => __('blog.dashboard.views'), 'value' => number_format($views)],
            ['label' => __('blog.dashboard.categories'), 'value' => $categories],
            ['label' => __('blog.dashboard.tags'), 'value' => $tags],
        ] as $stat)
            <x-filament::section>
                <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                <p class="text-2xl font-semibold">{{ $stat['value'] }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <div class="grid gap-6 md:grid-cols-2 mt-6">
        <x-filament::section heading="Most viewed">
            <ul class="space-y-2 text-sm">
                @foreach($topPosts as $post)
                    <li>{{ $post->getTranslation('title', 'en') }} — {{ $post->views_count }} views</li>
                @endforeach
            </ul>
        </x-filament::section>
        <x-filament::section heading="Latest published">
            <ul class="space-y-2 text-sm">
                @foreach($latestPosts as $post)
                    <li>{{ $post->getTranslation('title', 'en') }} — {{ optional($post->published_at)?->diffForHumans() }}</li>
                @endforeach
            </ul>
        </x-filament::section>
    </div>

    <div class="mt-4">
        <x-filament::button tag="a" :href="$postsUrl">Manage posts</x-filament::button>
    </div>
</x-filament-panels::page>