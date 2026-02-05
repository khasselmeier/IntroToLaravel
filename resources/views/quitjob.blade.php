<x-layout>
    <x-slot:heading>
        Help Me Quit My Job
    </x-slot:heading>

    <h2 class="font-bold text-lg">{{ $quitJob->title }}</h2>

    <p>
        Help me quit my job as a {{ $quitJob->title }}
    </p>

    <p>&nbsp;</p>

    <p class="mt-2 text-black">
        My Reason for Quitting: {{ $quitJob->description }}
    </p>

    <p class="mt-2 text-black">
        Your Job: {{ $quitJob->job_description }}
    </p>

    <p class="mt-2 text-black">
        Your Pay:
        ${{ number_format($quitJob->salary) }} USD
    </p>

    <p>&nbsp;</p>

    <p class="mt-2 font-bold text-black">
        Thanks in advance,
    </p>

    <p class="mt-2 font-bold text-blue-500">
        {{ $quitJob->user->first_name ?? $quitJob->user->name ?? 'Anonymous' }}
    </p>
</x-layout>
