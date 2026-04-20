<x-layout>

    <x-slot:heading>
        Job Page
    </x-slot:heading>

    <h2 class="font-bold text-xl">{{ $currentJob['title'] }}</h2>

    <p>
        this job pays {{ $currentJob['salary'] }} per year.
    </p>

</x-layout>

