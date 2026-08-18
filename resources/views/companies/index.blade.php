@extends('layouts.app')

@section('title', 'Companies - iTrack QR')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-slate-900">
            Company Master
        </h1>

        <p class="text-slate-500 mt-1">
            Manage company information used by VCard QR generation.
        </p>
    </div>

    <a href="{{ route('companies.create') }}"
       class="inline-flex items-center justify-center
              bg-slate-950 text-white px-5 py-3 rounded-lg
              hover:bg-slate-800 transition">
        + Add Company
    </a>

</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 mb-6">

    <form method="GET"
          action="{{ route('companies.index') }}"
          class="flex flex-col md:flex-row gap-3">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Search short name, organisation or city..."
            class="flex-1 border border-slate-300 rounded-lg
                   px-4 py-3 focus:ring-2 focus:ring-slate-400
                   focus:outline-none"
        >

        <button
            type="submit"
            class="bg-slate-900 text-white px-6 py-3 rounded-lg
                   hover:bg-slate-800">
            Search
        </button>

        @if($search)
            <a href="{{ route('companies.index') }}"
               class="border border-slate-300 px-5 py-3
                      rounded-lg text-center">
                Clear
            </a>
        @endif

    </form>

</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-50 border-b border-slate-200">

                <tr>
                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Short Name
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Organisation
                    </th>

                    <th class="text-left px-6 py-4 text-sm font-semibold">
                        Location
                    </th>

                    <th class="text-center px-6 py-4 text-sm font-semibold">
                        Contacts
                    </th>

                    <th class="text-center px-6 py-4 text-sm font-semibold">
                        Status
                    </th>

                    <th class="text-right px-6 py-4 text-sm font-semibold">
                        Actions
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-200">

            @forelse($companies as $company)

                <tr class="hover:bg-slate-50">

                    <td class="px-6 py-4">
                        <span class="font-semibold">
                            {{ $company->short_name }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        {{ $company->organisation }}
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ collect([
                            $company->city,
                            $company->country
                        ])->filter()->join(', ') ?: '—' }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        {{ $company->contacts_count }}
                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($company->is_active)

                            <span class="inline-flex px-3 py-1
                                         rounded-full text-xs font-medium
                                         bg-green-100 text-green-700">
                                Active
                            </span>

                        @else

                            <span class="inline-flex px-3 py-1
                                         rounded-full text-xs font-medium
                                         bg-slate-200 text-slate-600">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-end gap-2">

                            <a href="{{ route('companies.edit', $company) }}"
                               class="px-3 py-2 border border-slate-300
                                      rounded-lg text-sm hover:bg-slate-50">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('companies.toggle-status', $company) }}">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="px-3 py-2 border border-slate-300
                                           rounded-lg text-sm hover:bg-slate-50">

                                    {{ $company->is_active
                                        ? 'Deactivate'
                                        : 'Activate' }}

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6"
                        class="px-6 py-12 text-center text-slate-500">

                        No companies found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    @if($companies->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $companies->links() }}
        </div>
    @endif

</div>

@endsection