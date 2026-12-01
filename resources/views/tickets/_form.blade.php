<div class="field">
    <label for="title">Título</label>
    <input id="title" type="text" name="title" maxlength="150" required
           value="{{ old('title', $ticket->title) }}"
           placeholder="Ej.: La computadora del laboratorio 3 no enciende">
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="description">Descripción</label>
    <textarea id="description" name="description" maxlength="2000" required
              placeholder="Detalla qué ocurre, desde cuándo y qué has intentado.">{{ old('description', $ticket->description) }}</textarea>
    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="grid-2">
    <div class="field">
        <label for="category">Categoría</label>
        <select id="category" name="category" required>
            @foreach (App\Models\SupportTicket::CATEGORIES as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $ticket->category) === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('category')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="priority">Prioridad</label>
        <select id="priority" name="priority" required>
            @foreach (App\Models\SupportTicket::PRIORITIES as $key => $label)
                <option value="{{ $key }}" @selected(old('priority', $ticket->priority) === $key)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('priority')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="field" style="max-width:280px">
    <label for="status">Estado</label>
    <select id="status" name="status">
        @foreach (App\Models\SupportTicket::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected(old('status', $ticket->status ?? 'pendiente') === $key)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
