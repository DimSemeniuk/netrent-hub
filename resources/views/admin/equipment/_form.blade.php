@if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Назва обладнання *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $equipmentItem->title ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">
    </div>

    <div>
        <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1">Категорія *</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
            <option value="">Оберіть категорію</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $equipmentItem->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Опис та характеристики *</label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $equipmentItem->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="capacity" class="block text-sm font-semibold text-slate-700 mb-1">Кількість одиниць для оренди (capacity) *</label>
        <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $equipmentItem->capacity ?? 1) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">
    </div>

    <div>
        <label for="rental_price" class="block text-sm font-semibold text-slate-700 mb-1">Ціна оренди (грн) *</label>
        <input type="number" step="0.01" min="0" id="rental_price" name="rental_price"
               value="{{ old('rental_price', $equipmentItem->rental_price ?? 300) }}" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">
    </div>

    <div>
        <label for="starts_at" class="block text-sm font-semibold text-slate-700 mb-1">Початок вікна доступності *</label>
        <input type="datetime-local" id="starts_at" name="starts_at"
               value="{{ old('starts_at', isset($equipmentItem) ? $equipmentItem->starts_at->format('Y-m-d\TH:i') : now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i')) }}"
               required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">
    </div>

    <div>
        <label for="ends_at" class="block text-sm font-semibold text-slate-700 mb-1">Завершення вікна доступності *</label>
        <input type="datetime-local" id="ends_at" name="ends_at"
               value="{{ old('ends_at', isset($equipmentItem) ? $equipmentItem->ends_at->format('Y-m-d\TH:i') : now()->addDays(14)->setTime(18, 0)->format('Y-m-d\TH:i')) }}"
               required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-sky-500 focus:outline-none">
    </div>

    <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
            <input type="checkbox" name="is_purchasable" value="1"
                   @checked(old('is_purchasable', $equipmentItem->is_purchasable ?? false))
                   class="rounded border-slate-300 text-sky-600">
            <span>Дозволити купівлю цього обладнання</span>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="purchase_price" class="block text-xs font-semibold text-slate-600 mb-1">Ціна купівлі (грн)</label>
                <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price"
                       value="{{ old('purchase_price', $equipmentItem->purchase_price ?? '') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="stock_quantity" class="block text-xs font-semibold text-slate-600 mb-1">Залишок на складі для продажу (шт.)</label>
                <input type="number" min="0" id="stock_quantity" name="stock_quantity"
                       value="{{ old('stock_quantity', $equipmentItem->stock_quantity ?? 0) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
            </div>
        </div>
    </div>

    <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
            <input type="checkbox" name="is_installable" value="1"
                   @checked(old('is_installable', $equipmentItem->is_installable ?? true))
                   class="rounded border-slate-300 text-sky-600">
            <span>Доступна послуга встановлення та налаштування</span>
        </label>

        <div class="max-w-xs">
            <label for="installation_price" class="block text-xs font-semibold text-slate-600 mb-1">Вартість встановлення (грн)</label>
            <input type="number" step="0.01" min="0" id="installation_price" name="installation_price"
                   value="{{ old('installation_price', $equipmentItem->installation_price ?? 800) }}"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
        </div>
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700 mb-1">Статус публікації *</label>
        <select id="status" name="status" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-sky-500 focus:outline-none">
            <option value="published" @selected(old('status', $equipmentItem->status ?? 'published') === 'published')>Опубліковано (published)</option>
            <option value="draft" @selected(old('status', $equipmentItem->status ?? '') === 'draft')>Чернетка (draft)</option>
            <option value="archived" @selected(old('status', $equipmentItem->status ?? '') === 'archived')>Архів (archived)</option>
        </select>
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Зображення пристрою (JPG, PNG, WEBP до 4 МБ)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">

        @if(isset($equipmentItem) && $equipmentItem->image_path)
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ asset('storage/' . $equipmentItem->image_path) }}" alt="" class="w-20 h-20 rounded-xl object-cover border border-slate-200">
                <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600">
                    <span>Видалити поточне фото</span>
                </label>
            </div>
        @endif
    </div>
</div>