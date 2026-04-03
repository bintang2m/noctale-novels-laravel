<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen border-t">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 text-center">
                <a href="{{ route('novels.show', $novel) }}" class="text-blue-600 hover:underline text-sm font-semibold uppercase tracking-wider">{{ $novel->title }}</a>
                <h1 class="text-3xl font-bold mt-2">Bab {{ $chapter->chapter_number }}: {{ $chapter->title }}</h1>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-100 font-serif text-lg leading-relaxed text-gray-800">
                {!! nl2br(e($chapter->content)) !!}
            </div>
            
            <div class="mt-8 flex justify-between">
                @if($prevChapter)
                    <a href="{{ route('chapters.show', [$novel, $prevChapter]) }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">&larr; Bab Sebelumnya</a>
                @else
                    <div></div>
                @endif
                
                @if($nextChapter)
                    <a href="{{ route('chapters.show', [$novel, $nextChapter]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Bab Selanjutnya &rarr;</a>
                @else
                    <div></div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>