@props(['title', 'description' => null])
<section class="border-b border-gray-200 bg-gray-50">
    <div data-reveal class="container-page flex flex-col gap-4 py-10 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>
            @if($description)
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-600">{{ $description }}</p>
            @endif
        </div>
        @if(isset($slot) && !$slot->isEmpty())
            <div class="shrink-0">{{ $slot }}</div>
        @endif
    </div>
</section>
