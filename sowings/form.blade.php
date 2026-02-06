{{-- ASUNCIÓN: Se pasan las variables $sowing (singular) y $crops (para el selector) --}}

<h6 class="heading-small text-muted mb-4">Datos de la Siembra</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- SELECTOR: crop_id (Cultivo al que pertenece la siembra) --}}
        <div class="form-group">
            <label class="form-control-label" for="crop_id"><i class="fas fa-seedling"></i> Cultivo Asociado</label>
            <select class="form-control form-control-alternative input-form" 
                    id="crop_id" 
                    name="crop_id" 
                    required>
                <option value="">Seleccione el Cultivo</option>
                {{-- La variable $crops debe ser pasada desde el controlador --}}
                @foreach ($crops as $crop)
                    <option value="{{ $crop->id }}" 
                            {{ old('crop_id', $sowing->crop_id ?? '') == $crop->id ? 'selected' : '' }}>
                        {{ $crop->name }} (Área: {{ $crop->area_name->name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('crop_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: sowing_date (Fecha de Siembra) --}}
        <div class="form-group">
            <label class="form-control-label" for="sowing_date"><i class="fas fa-calendar-alt"></i> Fecha de Siembra</label>
            <input type="date" 
                   class="form-control form-control-alternative input-form" 
                   id="sowing_date" 
                   name="sowing_date" 
                   value="{{ old('sowing_date', ($sowing->sowing_date ?? null) ? date('Y-m-d', strtotime($sowing->sowing_date)) : '') }}" 
                   required>
            @error('sowing_date')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Detalles de la Semilla y Área</h6>
    <div class="row container-table">

        {{-- Campo: crap_type (Tipo de Semilla/Cultivo) --}}
        <div class="form-group">
            <label class="form-control-label" for="crap_type"><i class="fas fa-leaf"></i> Tipo/Variedad de Semilla</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="crap_type" 
                   name="crap_type" 
                   placeholder="Ej: Maíz Híbrido DK-7500"
                   value="{{ old('crap_type', $sowing->crap_type ?? '') }}" 
                   required>
            @error('crap_type')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: seed_amount (Cantidad de Semilla Usada) --}}
        <div class="form-group">
            <label class="form-control-label" for="seed_amount"><i class="fas fa-weight-hanging"></i> Cantidad de Semilla (Kg/L)</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="seed_amount" 
                   name="seed_amount" 
                   placeholder="Ej: 50.5"
                   value="{{ old('seed_amount', $sowing->seed_amount ?? '') }}" 
                   required>
            @error('seed_amount')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: area_sown (Área sembrada) --}}
        <div class="form-group">
            <label class="form-control-label" for="area_sown"><i class="fas fa-globe-americas"></i> Área Sembrada (M² o Hectáreas)</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="area_sown" 
                   name="area_sown" 
                   placeholder="Ej: 200.00"
                   value="{{ old('area_sown', $sowing->area_sown ?? '') }}">
            @error('area_sown')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Estado del Cultivo</h6>
    <div class="row container-table">
        {{-- Campo: status (Estado de la siembra) --}}
        <div class="form-group">
            <label class="form-control-label" for="status"><i class="fas fa-info-circle"></i> Estado de la Siembra</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="status" 
                   name="status" 
                   placeholder="Ej: Germinando, En Crecimiento, Fallida"
                   value="{{ old('status', $sowing->status ?? '') }}" 
                   required>
            @error('status')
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