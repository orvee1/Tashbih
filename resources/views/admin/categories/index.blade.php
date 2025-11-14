@extends('admin.layouts.app')

@section('title', 'Tasbih Categories')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-800">Tasbih Categories</h1>
            <p class="text-sm text-slate-500 mt-1">
                ক্যাটাগরি তৈরি ও আপডেট করুন, এখান থেকেই সবকিছু ম্যানেজ হবে।
            </p>
        </div>

        <button type="button" id="btn-open-create"
            class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New Category
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">ID</th>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">Name</th>
                        <th class="px-4 py-2 text-left font-semibold text-slate-600">Slug</th>
                        <th class="px-4 py-2 text-center font-semibold text-slate-600">Sort</th>
                        <th class="px-4 py-2 text-center font-semibold text-slate-600">Active</th>
                        <th class="px-4 py-2 text-right font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-2 text-slate-700">{{ $category->id }}</td>
                            <td class="px-4 py-2">
                                <div class="font-medium text-slate-800">{{ $category->name }}</div>
                            </td>
                            <td class="px-4 py-2 text-slate-500 text-xs break-all">
                                {{ $category->slug }}
                            </td>
                            <td class="px-4 py-2 text-center text-slate-700">
                                {{ $category->sort_order }}
                            </td>
                            <td class="px-4 py-2 text-center">
                                @if ($category->is_active)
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
                            <td class="px-4 py-2 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        class="btn-edit inline-flex items-center rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-800 border border-amber-200 hover:bg-amber-100"
                                        data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                        data-slug="{{ $category->slug }}" data-sort_order="{{ $category->sort_order }}"
                                        data-is_active="{{ $category->is_active ? 1 : 0 }}"
                                        data-update_url="{{ route('admin.categories.update', $category) }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">
                                কোনো ক্যাটাগরি পাওয়া যায়নি। উপরের <strong>New Category</strong> বাটন থেকে একটি তৈরি করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL: Create / Edit Category --}}
    <div id="category-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm">
        <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl border border-slate-200">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 id="modal-title" class="text-lg font-semibold text-slate-800">
                    New Category
                </h2>
                <button type="button" id="btn-close-modal"
                    class="rounded-full p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    ✕
                </button>
            </div>

            <form id="category-form" method="POST" class="px-6 py-5 space-y-5">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">
                        Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500"
                        required>
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-slate-700">
                        Slug <span class="text-xs text-slate-400">(ফাঁকা রাখলে অটো হবে)</span>
                    </label>
                    <input type="text" id="slug" name="slug"
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500">
                </div>

                <div class="grid grid-cols-2 gap-4 items-center">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-slate-700">
                            Sort Order
                        </label>
                        <input type="number" id="sort_order" name="sort_order" value="0" min="0"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base shadow-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div class="flex items-center gap-3 mt-7">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                            class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500" checked>
                        <label for="is_active" class="text-sm font-medium text-slate-700">
                            Active
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" id="btn-cancel-modal"
                        class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-sky-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    {{-- ছোট JS: modal + form setup --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('category-modal');
            const form = document.getElementById('category-form');
            const methodInput = document.getElementById('form-method');
            const modalTitle = document.getElementById('modal-title');

            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');
            const sortInput = document.getElementById('sort_order');
            const activeInput = document.getElementById('is_active');

            const btnOpenCreate = document.getElementById('btn-open-create');
            const btnCloseModal = document.getElementById('btn-close-modal');
            const btnCancelModal = document.getElementById('btn-cancel-modal');

            const storeUrl = "{{ route('admin.categories.store') }}";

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
                activeInput.checked = true;
                sortInput.value = 0;
            }

            // New Category
            btnOpenCreate.addEventListener('click', () => {
                modalTitle.textContent = 'New Category';
                methodInput.value = 'POST';
                form.action = storeUrl;
                nameInput.value = '';
                slugInput.value = '';
                sortInput.value = 0;
                activeInput.checked = true;
                openModal();
            });

            // Edit Category
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', () => {
                    modalTitle.textContent = 'Edit Category';
                    methodInput.value = 'PUT';

                    form.action = btn.dataset.update_url;

                    nameInput.value = btn.dataset.name || '';
                    slugInput.value = btn.dataset.slug || '';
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
