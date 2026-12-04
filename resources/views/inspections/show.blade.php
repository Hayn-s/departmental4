@extends('layouts.main')

@section('title', 'Inspection Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Inspection Details</h2>
            <p class="text-slate-500">
                View the complete mural inspection record.
            </p>
        </div>

        <a href="{{ route('inspections.index') }}"
           class="bg-slate-200 hover:bg-slate-300 px-4 py-2 rounded-lg">
            Back
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-slate-500">Mural Code</p>
                <p class="font-semibold">{{ $inspection->mural_code }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Mural Name</p>
                <p class="font-semibold">{{ $inspection->mural_name }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Site Type</p>
                <p>{{ $inspection->site_type }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Inspection Date</p>
                <p>{{ $inspection->inspection_date->format('M d, Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Condition</p>
                <p>{{ $inspection->condition }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Affected Area</p>
                <p>{{ $inspection->affected_area_percent }}%</p>
            </div>

            <div>
                <p class="text-sm text-slate-500 mb-2">Follow-up Priority</p>

                <span @class([
                    'px-3 py-1 rounded-full text-sm font-semibold',
                    'bg-red-100 text-red-700' => $inspection->follow_up_priority === 'Urgent',
                    'bg-yellow-100 text-yellow-700' => $inspection->follow_up_priority === 'Scheduled',
                    'bg-green-100 text-green-700' => $inspection->follow_up_priority === 'Routine',
                ])>
                    {{ $inspection->follow_up_priority }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-500">Recorded By</p>
                <p>{{ $inspection->user->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-500 mb-2">Inspection Notes</p>

                <div class="bg-slate-100 p-4 rounded-lg whitespace-pre-wrap">{{ $inspection->inspection_notes }}</div>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6 border-t pt-6">

            <a href="{{ route('inspections.edit', $inspection) }}"
               class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg">
                Edit Inspection
            </a>

            <form method="POST"
                  action="{{ route('inspections.destroy', $inspection) }}"
                  onsubmit="return confirm('Are you sure you want to delete this inspection?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                    Delete Inspection
                </button>

            </form>

        </div>

    </div>

</div>

@endsection