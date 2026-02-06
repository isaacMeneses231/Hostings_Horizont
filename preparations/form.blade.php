{{-- ASUNCIÓN: Se pasan las variables $production (singular), $areas, $cropTypes, $harvests, $preparations y $sowings --}}

<h6 class="heading-small text-muted mb-4">Información Principal de la Producción</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- SELECTOR: area_id (Área donde se registra el resultado) --}}
        <div class="form-group">
            <label class="form-control-label" for="area_id"><i class="fas fa-map-marked-alt"></i> Área/Parcela</label>
            <select class="form-control form-control-alternative input-form" 
                    id="area_id" 
                    name="area_id" 
                    required>
                <option value="">Seleccione el Área</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" 
                            {{ old('area_id', $production->area_id ?? '') == $area->id ? 'selected' : '' }}>
                        {{ $area->name }} (Finca: {{ $area->farm->name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('area_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- SELECTOR: crop_type_id (Tipo de Cultivo Producido) --}}
        <div class="form-group">
            <label class="form-control-label" for="crop_type_id"><i class="fas fa-seedling"></i> Tipo de Cultivo (Especie)</label>
            <select class="form-control form-control-alternative input-form" 
                    id="crop_type_id" 
                    name="crop_type_id" 
                    required>
                <option value="">Seleccione el Tipo</option>
                @foreach ($cropTypes as $cropType)
                    <option value="{{ $cropType->id }}" 
                            {{ old('crop_type_id', $production->crop_type_id ?? '') == $cropType->id ? 'selected' : '' }}>
                        {{ $cropType->name }}
                    </option>
                @endforeach
            </select>
            @error('crop_type_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Asociación de Procesos (Opcional)</h6>
    <div class="row container-table">

        {{-- SELECTOR: harvest_id (Cosecha Asociada) --}}
        <div class="form-group">
            <label class="form-control-label" for="harvest_id"><i class="fas fa-box-open"></i> Cosecha Relacionada</label>
            <select class="form-control form-control-alternative input-form" 
                    id="harvest_id" 
                    name="harvest_id">
                <option value="">Sin Cosecha</option>
                @foreach ($harvests as $harvest)
                    <option value="{{ $harvest->id }}" 
                            {{ old('harvest_id', $production->harvest_id ?? '') == $harvest->id ? 'selected' : '' }}>
                        ID #{{ $harvest->id }} ({{ $harvest->quantity ?? 0 }} {{ $harvest->unit ?? '' }})
                    </option>
                @endforeach
            </select>
            @error('harvest_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- SELECTOR: preparation_id (Preparación Asociada) --}}
        <div class="form-group">
            <label class="form-control-label" for="preparation_id"><i class="fas fa-hand-rock"></i> Preparación Relacionada</label>
            <select class="form-control form-control-alternative input-form" 
                    id="preparation_id" 
                    name="preparation_id">
                <option value="">Sin Preparación</option>
                @foreach ($preparations as $preparation)
                    <option value="{{ $preparation->id }}" 
                            {{ old('preparation_id', $production->preparation_id ?? '') == $preparation->id ? 'selected' : '' }}>
                        ID #{{ $preparation->id }} ({{ $preparation->type_preparation }})
                    </option>
                @endforeach
            </select>
            @error('preparation_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- SELECTOR: sowing_id (Siembra Asociada) --}}
        <div class="form-group">
            <label class="form-control-label" for="sowing_id"><i class="fas fa-seedling"></i> Siembra Relacionada</label>
            <select class="form-control form-control-alternative input-form" 
                    id="sowing_id" 
                    name="sowing_id">
                <option value="">Sin Siembra</option>
                @foreach ($sowings as $sowing)
                    <option value="{{ $sowing->id }}" 
                            {{ old('sowing_id', $production->sowing_id ?? '') == $sowing->id ? 'selected' : '' }}>
                        ID #{{ $sowing->id }} ({{ $sowing->crap_type ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('sowing_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Detalles de la Producción</h6>
    <div class="row container-table">

        {{-- Campo: date_production (Fecha de registro de la producción) --}}
        <div class="form-group">
            <label class="form-control-label" for="date_production"><i class="fas fa-calendar-alt"></i> Fecha de Registro</label>
            <input type="date" 
                   class="form-control form-control-alternative input-form" 
                   id="date_production" 
                   name="date_production" 
                   value="{{ old('date_production', ($production->date_production ?? null) ? date('Y-m-d', strtotime($production->date_production)) : date('Y-m-d')) }}" 
                   required>
            @error('date_production')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: quality (Calidad) --}}
        <div class="form-group">
            <label class="form-control-label" for="quality"><i class="fas fa-star-half-alt"></i> Calidad (Ej: A, B, Rechazo)</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="quality" 
                   name="quality" 
                   placeholder="Ej: Clase A"
                   value="{{ old('quality', $production->quality ?? '') }}" 
                   required>
            @error('quality')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: description (Descripción o notas adicionales) --}}
        <div class="form-group">
            <label class="form-control-label" for="description"><i class="fas fa-file-alt"></i> Descripción / Notas Adicionales</label>
            <textarea class="form-control form-control-alternative input-form" 
                      id="description" 
                      name="description" 
                      placeholder="Notas sobre el volumen, peso, rendimiento u observaciones."
                      rows="3">{{ old('description', $production->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="form-group button-student asis">
    <button type="submit" class="btn btn-primary btn-secundary" style="width: 30%">
        <i class="fas fa-save"></i> Guardar
    </button>
</div>