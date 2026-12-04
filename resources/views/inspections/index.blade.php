@extends('layouts.main')

@section('title', 'Mural Inspections')

@section('content')

<div class="flex flex-wrap justify-between items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-bold">Mural Inspections</h2>
        <p class="text-slate-500">
            Manage and monitor public mural conditions.
        </p>
    </div>

    <a href="{{ route('inspections.create') }}"
       class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-3 rounded-lg">
        + Add Inspection
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-x-auto">

    <table class="w-full text-sm text-left">

        <thead class="bg-slate-800 text-white">
            <tr>
                <th class="p-4">Mural Code</th>
                <th class="p-4">Mural Name</th>
                <th class="p-4">Site Type</th>
                <th class="p-4">Inspection Date</th>
                <th class="p-4">Condition</th>
                <th class="p-4">Affected Area</th>
                <th class="p-4">Priority</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inspections as $inspection)

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4 font-semibold">
                        {{ $inspection->mural_code }}
                    </td>

                    <td class="p-4">
                        {{ $inspection->mural_name }}
                    </td>

                    <td class="p-4">
                        {{ $inspection->site_type }}
                    </td>

                    <td class="p-4">
                        {{ $inspection->inspection_date->format('M d, Y') }}
                    </td>

                    <td class="p-4">
                        {{ $inspection->condition }}
                    </td>

                    <td class="p-4">
                        {{ $inspection->affected_area_percent }}%
                    </td>

                    <td class="p-4">
                        <span @class([
                            'px-3 py-1 rounded-full text-xs font-semibold',
                            'bg-red-100 text-red-700' => $inspection->follow_up_priority === 'Urgent',
                            'bg-yellow-100 text-yellow-700' => $inspection->follow_up_priority === 'Scheduled',
                            'bg-green-100 text-green-700' => $inspection->follow_up_priority === 'Routine',
                        ])>
                            {{ $inspection->follow_up_priority }}
                        </span>
                    </td>

                    <td class="p-4">
                        <div class="flex items-center gap-3">

                            <a href="{{ route('inspections.show', $inspection) }}"
                               class="text-blue-600 hover:underline">
                                View
                            </a>

                            <a href="{{ route('inspections.edit', $inspection) }}"
                               class="text-amber-600 hover:underline">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('inspections.destroy', $inspection) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this inspection?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Delete
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" class="p-10 text-center text-slate-500">
                        No mural inspections found.
                    </td>
                </tr>

            @endforelse
        </tbody>

    </table>

</div>

<div class="mt-6">
    {{ $inspections->links() }}
</div>

@endsection