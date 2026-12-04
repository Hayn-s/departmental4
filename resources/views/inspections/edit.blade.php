@extends('layouts.main')

@section('title', 'Edit Inspection')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Inspection</h2>
        <p class="text-slate-500">
            Update an existing mural inspection.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('inspections.update', $inspection) }}">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block font-medium mb-2">Mural Code</label>
                    <input type="text" name="mural_code"
                           value="{{ old('mural_code', $inspection->mural_code) }}"
                           class="w-full border-slate-300 rounded-lg"
                           required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Mural Name</label>
                    <input type="text" name="mural_name"
                           value="{{ old('mural_name', $inspection->mural_name) }}"
                           class="w-full border-slate-300 rounded-lg"
                           required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Site Type</label>

                    <select name="site_type"
                            class="w-full border-slate-300 rounded-lg"
                            required>

                        @foreach(['Park', 'School', 'Public Market', 'Community Center'] as $site)
                            <option value="{{ $site }}"
                                @selected(old('site_type', $inspection->site_type) === $site)>
                                {{ $site }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">Inspection Date</label>

                    <input type="date" name="inspection_date"
                           value="{{ old('inspection_date', $inspection->inspection_date->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full border-slate-300 rounded-lg"
                           required>
                </div>

                <div>
                    <label class="block font-medium mb-2">Condition</label>

                    <select name="condition"
                            class="w-full border-slate-300 rounded-lg"
                            required>

                        @foreach(['Good', 'Faded', 'Peeling', 'Damaged'] as $condition)
                            <option value="{{ $condition }}"
                                @selected(old('condition', $inspection->condition) === $condition)>
                                {{ $condition }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">Affected Area (%)</label>

                    <input type="number" name="affected_area_percent"
                           value="{{ old('affected_area_percent', $inspection->affected_area_percent) }}"
                           min="0" max="100" step="1"
                           class="w-full border-slate-300 rounded-lg"
                           required>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-2">Inspection Notes</label>

                    <textarea name="inspection_notes"
                              rows="4"
                              class="w-full border-slate-300 rounded-lg"
                              required>{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea>
                </div>

                <div class="md:col-span-2 bg-slate-100 p-4 rounded-lg">

                    <p class="font-semibold">
                        Current Priority: {{ $inspection->follow_up_priority }}
                    </p>

                    <p class="text-sm text-slate-500">
                        Priority will be automatically recalculated upon updating.
                    </p>

                </div>

            </div>

            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('inspections.index') }}"
                   class="bg-slate-200 hover:bg-slate-300 px-5 py-2 rounded-lg">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg">
                    Update Inspection
                </button>

            </div>

        </form>

    </div>

</div>

@endsection