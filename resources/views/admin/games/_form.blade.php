@php
    $isEdit = isset($game);
    $languages = ['Italiano', 'Inglese', 'Giapponese', 'Spagnolo', 'Francese', 'Tedesco'];
@endphp

<div class="row g-3">
    <div class="col-md-12">
        <label for="title" class="form-label fw-semibold">Titolo</label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $isEdit ? $game->title : '') }}" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="console_id" class="form-label fw-semibold">Console</label>
        <select id="console_id" name="console_id" class="form-select @error('console_id') is-invalid @enderror" required>
            <option value="">Seleziona console</option>
            @foreach($consoles as $console)
                <option value="{{ $console->id }}"
                    {{ old('console_id', $isEdit ? $game->console_id : '') == $console->id ? 'selected' : '' }}>
                    {{ $console->name }} ({{ $console->brand->name }})
                </option>
            @endforeach
        </select>
        @error('console_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="edition_id" class="form-label fw-semibold">Edizione</label>
        <select id="edition_id" name="edition_id" class="form-select @error('edition_id') is-invalid @enderror" required>
            <option value="">Seleziona edizione</option>
            @foreach($editions as $edition)
                <option value="{{ $edition->id }}"
                    {{ old('edition_id', $isEdit ? $game->edition_id : '') == $edition->id ? 'selected' : '' }}>
                    {{ $edition->name }}
                </option>
            @endforeach
        </select>
        @error('edition_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="language" class="form-label fw-semibold">Lingua</label>
        <select id="language" name="language" class="form-select @error('language') is-invalid @enderror" required>
            <option value="">Seleziona lingua</option>
            @foreach($languages as $lang)
                <option value="{{ $lang }}"
                    {{ old('language', $isEdit ? $game->language : '') == $lang ? 'selected' : '' }}>
                    {{ $lang }}
                </option>
            @endforeach
        </select>
        @error('language') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold d-block">Completo?</label>
        <div class="form-check form-check-inline mt-2">
            <input id="is_complete_yes" type="radio" name="is_complete" value="1"
                   class="form-check-input"
                   {{ old('is_complete', $isEdit ? ($game->is_complete ? '1' : '0') : '1') == '1' ? 'checked' : '' }}>
            <label for="is_complete_yes" class="form-check-label">Sì</label>
        </div>
        <div class="form-check form-check-inline">
            <input id="is_complete_no" type="radio" name="is_complete" value="0"
                   class="form-check-input"
                   {{ old('is_complete', $isEdit ? ($game->is_complete ? '1' : '0') : '1') == '0' ? 'checked' : '' }}>
            <label for="is_complete_no" class="form-check-label">No</label>
        </div>
    </div>

    <div class="col-md-12">
        <label for="missing_parts" class="form-label fw-semibold">Cosa manca?</label>
        <input type="text" id="missing_parts" name="missing_parts"
               class="form-control @error('missing_parts') is-invalid @enderror"
               placeholder="Es: Box, Manuale"
               value="{{ old('missing_parts', $isEdit ? $game->missing_parts : '') }}">
        <small class="text-muted">Compila solo se il gioco non è completo (es: "Box, Manuale", "Cartuccia").</small>
        @error('missing_parts') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-12">
        <label for="photo" class="form-label fw-semibold">Foto del gioco</label>
        <input type="file" id="photo" name="photo" accept="image/*"
               class="form-control @error('photo') is-invalid @enderror">
        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if($isEdit && $game->photo_url)
            <div class="mt-2">
                <small class="text-muted d-block">Foto attuale:</small>
                <img src="{{ $game->photo_url }}" alt="" style="max-width: 200px; border-radius: 8px;" class="mt-1 shadow-sm">
            </div>
        @endif
    </div>
</div>
