@extends('layouts.app')

@section('title', 'Contacts - iTrack QR')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold">
            Contacts
        </h1>

        <p class="text-slate-500 mt-1">
            Search and manage employees and contacts.
        </p>
    </div>

    <a href="{{ route('contacts.create') }}"
       class="bg-slate-950 text-white px-5 py-3 rounded-lg
              hover:bg-slate-800">
        + Add Contact
    </a>

</div>

<div class="bg-white rounded-xl border border-slate-200
            shadow-sm p-5 mb-6">

    <form method="GET"
          action="{{ route('contacts.index') }}"
          class="flex flex-col md:flex-row gap-3">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Search name, company, email, mobile or title..."
            class="flex-1 border border-slate-300 rounded-lg
                   px-4 py-3 focus:outline-none
                   focus:ring-2 focus:ring-slate-400"
        >

        <button
            type="submit"
            class="bg-slate-900 text-white px-6 py-3 rounded-lg">
            Search
        </button>

        @if($search)
            <a href="{{ route('contacts.index') }}"
               class="border border-slate-300 px-5 py-3 rounded-lg text-center">
                Clear
            </a>
        @endif

    </form>

</div>

<div class="bg-white rounded-xl border border-slate-200
            shadow-sm overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-50 border-b">

                <tr>
                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Name
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Company
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Title
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Email
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Mobile
                    </th>

                    <th class="text-right px-6 py-4 text-sm font-semibold">
                        Actions
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-200">

            @forelse($contacts as $contact)

                <tr class="hover:bg-slate-50">

                    <td class="px-6 py-4 font-semibold">
                        {{ $contact->full_name }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="font-medium">
                        {{ $contact->company?->short_name ?? '—' }}
                        </div>

                        <div class="text-sm text-slate-500">
                        {{ $contact->company?->organisation ?? '—' }}
                        </div>
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $contact->title ?: '—' }}
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $contact->email ?: '—' }}
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $contact->mobile ?: '—' }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-end gap-2">

                            <a href="{{ route('contacts.show', $contact) }}"
                               class="px-3 py-2 border rounded-lg text-sm">
                                View
                            </a>

                            <a href="{{ route('contacts.edit', $contact) }}"
                               class="px-3 py-2 border rounded-lg text-sm">
                                Edit
                            </a>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6"
                        class="px-6 py-12 text-center text-slate-500">
                        No contacts found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    @if($contacts->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $contacts->links() }}
        </div>
    @endif

</div>

@endsection