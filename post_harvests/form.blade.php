{{-- ASUNCIÓN: Se pasan las variables $postHarvest (singular) y $harvests (plural) --}}

<h6 class="heading-small text-muted mb-4">Información de la Actividad Post-Cosecha</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- SELECTOR: harvest_id (Cosecha Asociada) --}}
        <div class="form-group">
            <label class="form-control-label" for="harvest_id"><i class="fas fa-box-open"></i> Cosecha Asociada</label>
            <select class="form-control form-control-alternative input-form" 
                    id="harvest_id" 
                    name="harvest_id" 
                    required>
                <option value="">Seleccione la Cosecha</option>
                @foreach ($harvests as $harvest)
                    <option value="{{ $harvest->id }}" 
                            {{ old('harvest_id', $postHarvest->harvest_id ?? '') == $harvest->id ? 'selected' : '' }}>
                        Cosecha #{{ $harvest->id }} ({{ $harvest->crop->name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('harvest_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: activity_type (Tipo de Actividad) --}}
        <div class="form-group">
            <label class="form-control-label" for="activity_type"><i class="fas fa-tools"></i> Tipo de Proceso</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="activity_type" 
                   name="activity_type" 
                   placeholder="Ej: Secado, Empaque, Almacenamiento, Clasificación"
                   value="{{ old('activity_type', $postHarvest->activity_type ?? '') }}" 
                   required>
            @error('activity_type')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Detalles de Cantidad y Fecha</h6>
    <div class="row container-table">

        {{-- Campo: activity_date (Fecha de la actividad) --}}
        <div class="form-group">
            <label class="form-control-label" for="activity_date"><i class="fas fa-calendar-alt"></i> Fecha de la Actividad</label>
            <input type="date" 
                   class="form-control form-control-alternative input-form" 
                   id="activity_date" 
                   name="activity_date" 
                   value="{{ old('activity_date', ($postHarvest->activity_date ?? null) ? date('Y-m-d', strtotime($postHarvest->activity_date)) : date('Y-m-d')) }}" 
                   required>
            @error('activity_date')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: quantity_output (Cantidad Resultante) --}}
        <div class="form-group">
            <label class="form-control-label" for="quantity_output"><i class="fas fa-weight-hanging"></i> Cantidad Resultante</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="quantity_output" 
                   name="quantity_output" 
                   placeholder="Ej: 500"
                   value="{{ old('quantity_output', $postHarvest->quantity_output ?? '') }}" 
                   required>
            @error('quantity_output')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: unit (Unidad) --}}
        <div class="form-group">
            <label class="form-control-label" for="unit"><i class="fas fa-balance-scale"></i> Unidad</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="unit" 
                   name="unit" 
                   placeholder="Ej: Kg, Sacos, Litros"
                   value="{{ old('unit', $postHarvest->unit ?? '') }}" 
                   required>
            @error('unit')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: quantity_loss (Pérdida/Desperdicio) --}}
        <div class="form-group">
            <label class="form-control-label" for="quantity_loss"><i class="fas fa-trash-alt"></i> Pérdida/Desperdicio ({{ $postHarvest->unit ?? 'Unidad' }})</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="quantity_loss" 
                   name="quantity_loss" 
                   placeholder="Ej: 10.5 (opcional)"
                   value="{{ old('quantity_loss', $postHarvest->quantity_loss ?? '') }}">
            @error('quantity_loss')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Ubicación, Costos y Notas</h6>
    <div class="row container-table">

        {{-- Campo: storage_location (Ubicación de Almacenamiento) --}}
        <div class="form-group">
            <label class="form-control-label" for="storage_location"><i class="fas fa-warehouse"></i> Ubicación de Almacenamiento</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="storage_location" 
                   name="storage_location" 
                   placeholder="Ej: Bodega 1, Cuarto Frío A"
                   value="{{ old('storage_location', $postHarvest->storage_location ?? '') }}">
            @error('storage_location')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: cost (Costo total de la actividad) --}}
        <div class="form-group">
            <label class="form-control-label" for="cost"><i class="fas fa-dollar-sign"></i> Costo del Proceso ($)</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="cost" 
                   name="cost" 
                   placeholder="Ej: 50.00"
                   value="{{ old('cost', $postHarvest->cost ?? '') }}">
            @error('cost')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: notes (Notas adicionales) --}}
        <div class="form-group">
            <label class="form-control-label" for="notes"><i class="fas fa-file-alt"></i> Notas Adicionales</label>
            <textarea class="form-control form-control-alternative input-form" 
                      id="notes" 
                      name="notes" 
                      placeholder="Observaciones sobre la calidad, el proceso o la condición del producto."
                      rows="3">{{ old('notes', $postHarvest->notes ?? '') }}</textarea>
            @error('notes')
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