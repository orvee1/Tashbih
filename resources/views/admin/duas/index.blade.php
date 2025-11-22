@extends('admin.layouts.app')

@section('title', 'Tasbih Duas')

@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Tasbih Duas</h1>
            <p class="text-sm text-slate-500 mt-1">
                প্রতিটা ক্যাটাগরির অধীনে দোয়া যোগ ও আপডেট করুন।
            </p>
        </div>

        <button type="button" id="btn-open-create-dua"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New Dua
        </button>
    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="category_id" class="block text-xs font-semibold text-slate-600 mb-1">
                Filter by Category
            </label>
            <select name="category_id" id="category_id"
                class="block w-56 rounded-lg border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500">
                <option value="">-- All Categories --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
            class="inline-flex items-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white shadow hover:bg-slate-900">
            Apply
        </button>

        <a href="{{ route('admin.duas.index') }}"
       class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 shadow hover:bg-slate-200">
        Reset
    </a>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">ID</th>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">Dua</th>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">Category</th>
                        <th class="px-4 py-2 text-center font-semibold text-slate-600">Target</th>
                        <th class="px-4 py-2 text-center font-semibold text-slate-600">Active</th>
                        <th class="px-4 py-2 text-center font-semibold text-slate-600">Sort</th>
                        <th class="px-4 py-2 text-right font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($duas as $dua)
                        <tr class="hover:bg-slate-50/80 align-top">
                            <td class="px-4 py-2 text-slate-700 whitespace-nowrap">
                                {{ $dua->id }}
                            </td>
                            <td class="px-4 py-2 max-w-xs">
                                <div class="font-semibold text-slate-800">
                                    {{ $dua->title_dua }}
                                </div>
                                @if ($dua->arabic_dua)
                                    <div class="mt-1 text-xs text-slate-500" dir="rtl">
                                        {{ Str::limit($dua->arabic_dua, 50) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-slate-700 whitespace-nowrap">
                                {{ $dua->category?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-center text-slate-700">
                                {{ $dua->target_count }}
                            </td>
                            <td class="px-4 py-2 text-center">
                                @if ($dua->is_active)
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 border border-emerald-200">
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-0.5 text-xs font-medium text-slate-500 border border-slate-200">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-center text-slate-700">
                                {{ $dua->sort_order }}
                            </td>
                            <td class="px-4 py-2 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        class="btn-edit-dua inline-flex items-center rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-800 border border-amber-200 hover:bg-amber-100"
                                        data-id="{{ $dua->id }}" data-category_id="{{ $dua->tasbih_category_id }}"
                                        data-title_dua="{{ e($dua->title_dua) }}"
                                        data-target_count="{{ $dua->target_count }}" data-fajilot="{{ e($dua->fajilot) }}"
                                        data-arabic_dua="{{ e($dua->arabic_dua) }}"
                                        data-bangla_translation="{{ e($dua->bangla_translation) }}"
                                        data-reference="{{ e($dua->reference) }}" data-sort_order="{{ $dua->sort_order }}"
                                        data-is_active="{{ $dua->is_active ? 1 : 0 }}"
                                        data-update_url="{{ route('admin.duas.update', $dua) }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.duas.destroy', $dua) }}" method="POST"
                                        onsubmit="return confirm('এই দোয়া ডিলিট করতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 border border-rose-200 hover:bg-rose-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">
                                এখনো কোনো দোয়া যুক্ত করা হয় নি। উপরের <strong>New Dua</strong> বাটন থেকে একটি যোগ করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($duas->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $duas->withQueryString()->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL: Create / Edit Dua --}}
    <div id="dua-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm">
        <div class="bg-white w-full max-w-4xl rounded-2xl shadow-xl border border-slate-200 max-h-[92vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 id="dua-modal-title" class="text-lg font-semibold text-slate-800">
                    New Dua
                </h2>
                <button type="button" id="dua-btn-close-modal"
                    class="rounded-full p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    ✕
                </button>
            </div>

            <form id="dua-form" method="POST" class="px-6 py-5 space-y-5 overflow-y-auto">
                @csrf
                <input type="hidden" name="_method" id="dua-form-method" value="POST">

                {{-- Category + Target --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="dua_category_id" class="block text-sm font-medium text-slate-700">
                            Category <span class="text-rose-500">*</span>
                        </label>
                        <select id="dua_category_id" name="tasbih_category_id"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            required>
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="dua_target_count" class="block text-sm font-medium text-slate-700">
                            Target Count (উদাহরণ: 33)
                        </label>
                        <input type="number" id="dua_target_count" name="target_count" value="1" min="0"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>
                </div>

                {{-- Title --}}
                <div>
                    <label for="dua_title" class="block text-sm font-medium text-slate-700">
                        Dua Title (যেমন: সুবহানাল্লাহ) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="dua_title" name="title_dua"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        required>
                </div>

                {{-- Fajilot --}}
                <div>
                    <label for="dua_fajilot" class="block text-sm font-medium text-slate-700">
                        Fajilot (ফজিলত)
                    </label>
                    <textarea id="dua_fajilot" name="fajilot" rows="3"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500 min-h-[100px]"></textarea>
                </div>

                {{-- Arabic / Bangla --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="dua_arabic" class="block text-sm font-medium text-slate-700">
                            Arabic Dua <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="dua_arabic" name="arabic_dua" rows="6" dir="rtl"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-3 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500 text-right leading-relaxed min-h-[150px]"
                            required></textarea>
                    </div>
                    <div>
                        <label for="dua_bangla" class="block text-sm font-medium text-slate-700">
                            Bangla Translation
                        </label>
                        <textarea id="dua_bangla" name="bangla_translation" rows="6"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-3 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500 leading-relaxed min-h-[150px]"></textarea>
                    </div>
                </div>

                {{-- Reference / Sort / Active --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div class="md:col-span-2">
                        <label for="dua_reference" class="block text-sm font-medium text-slate-700">
                            Reference (বই/হাদিস সোর্স)
                        </label>
                        <input type="text" id="dua_reference" name="reference"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label for="dua_sort_order" class="block text-sm font-medium text-slate-700">
                            Sort Order
                        </label>
                        <input type="number" id="dua_sort_order" name="sort_order" value="0" min="0"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500">
                        <div class="flex items-center gap-2 mt-4">
                            <input type="checkbox" id="dua_is_active" name="is_active" value="1"
                                class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500" checked>
                            <label for="dua_is_active" class="text-sm font-medium text-slate-700">
                                Active
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" id="dua-btn-cancel-modal"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-emerald-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('dua-modal');
            const form = document.getElementById('dua-form');
            const methodInput = document.getElementById('dua-form-method');
            const modalTitle = document.getElementById('dua-modal-title');

            const categorySelect = document.getElementById('dua_category_id');
            const targetInput = document.getElementById('dua_target_count');
            const titleInput = document.getElementById('dua_title');
            const fajilotInput = document.getElementById('dua_fajilot');
            const arabicInput = document.getElementById('dua_arabic');
            const banglaInput = document.getElementById('dua_bangla');
            const referenceInput = document.getElementById('dua_reference');
            const sortInput = document.getElementById('dua_sort_order');
            const activeInput = document.getElementById('dua_is_active');

            const btnOpenCreate = document.getElementById('btn-open-create-dua');
            const btnCloseModal = document.getElementById('dua-btn-close-modal');
            const btnCancelModal = document.getElementById('dua-btn-cancel-modal');

            const storeUrl = "{{ route('admin.duas.store') }}";

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                form.reset();
                methodInput.value = 'POST';
                form.action = storeUrl;

                targetInput.value = 1;
                sortInput.value = 0;
                activeInput.checked = true;
            }

            // New Dua
            btnOpenCreate.addEventListener('click', () => {
                modalTitle.textContent = 'New Dua';
                methodInput.value = 'POST';
                form.action = storeUrl;

                categorySelect.value = '';
                targetInput.value = 1;
                titleInput.value = '';
                fajilotInput.value = '';
                arabicInput.value = '';
                banglaInput.value = '';
                referenceInput.value = '';
                sortInput.value = 0;
                activeInput.checked = true;

                openModal();
            });

            // Edit Dua
            document.querySelectorAll('.btn-edit-dua').forEach(btn => {
                btn.addEventListener('click', () => {
                    modalTitle.textContent = 'Edit Dua';
                    methodInput.value = 'PUT';
                    form.action = btn.dataset.update_url;

                    categorySelect.value = btn.dataset.category_id || '';
                    targetInput.value = btn.dataset.target_count || 1;
                    titleInput.value = btn.dataset.title_dua || '';
                    fajilotInput.value = btn.dataset.fajilot || '';
                    arabicInput.value = btn.dataset.arabic_dua || '';
                    banglaInput.value = btn.dataset.bangla_translation || '';
                    referenceInput.value = btn.dataset.reference || '';
                    sortInput.value = btn.dataset.sort_order || 0;
                    activeInput.checked = btn.dataset.is_active === '1';

                    openModal();
                });
            });

            // Close handlers
            btnCloseModal.addEventListener('click', closeModal);
            btnCancelModal.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });
        });
    </script>

@endsection
