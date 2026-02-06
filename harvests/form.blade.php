
<h6 class="heading-small text-muted mb-4">Información Principal de la Cosecha</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- SELECTOR: crop_id (Cultivo cosechado) --}}
        <div class="form-group">
            <label class="form-control-label" for="crop_id"><i class="fas fa-leaf"></i> Cultivo Cosechado</label>
            <select class="form-control form-control-alternative input-form" 
                    id="crop_id" 
                    name="crop_id" 
                    required>
                <option value="">Seleccione el Cultivo</option>
                @foreach ($crops as $crop)
                    <option value="{{ $crop->id }}" 
                            {{ old('crop_id', $harvest->crop_id ?? '') == $crop->id ? 'selected' : '' }}>
                        {{ $crop->name }} (Área: {{ $crop->area_name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('crop_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: harvest_date (Fecha de Cosecha) --}}
        <div class="form-group">
            <label class="form-control-label" for="harvest_date"><i class="fas fa-calendar-alt"></i> Fecha de Cosecha</label>
            <input type="date" 
                   class="form-control form-control-alternative input-form" 
                   id="harvest_date" 
                   name="harvest_date" 
                   value="{{ old('harvest_date', ($harvest->harvest_date ?? null) ? date('Y-m-d', strtotime($harvest->harvest_date)) : date('Y-m-d')) }}" 
                   required>
            @error('harvest_date')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Resultados de Producción</h6>
    <div class="row container-table">
        
        {{-- Campo: quantity --}}
        <div class="form-group">
            <label class="form-control-label" for="quantity"><i class="fas fa-weight-hanging"></i> Cantidad Cosechada</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="quantity" 
                   name="quantity" 
                   placeholder="Ej: 10500.50"
                   value="{{ old('quantity', $harvest->quantity ?? '') }}" 
                   required>
            @error('quantity')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: unit (Ej: Kilogramos, Toneladas, Sacos) --}}
        <div class="form-group">
            <label class="form-control-label" for="unit"><i class="fas fa-balance-scale"></i> Unidad de Medida</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="unit" 
                   name="unit" 
                   placeholder="Ej: Kg, Toneladas, Cajas"
                   value="{{ old('unit', $harvest->unit ?? '') }}" 
                   required>
            @error('unit')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Costos y Almacenamiento</h6>
    <div class="row container-table">
        
        {{-- Campo: cost (Costo asociado a la cosecha) --}}
        <div class="form-group">
            <label class="form-control-label" for="cost"><i class="fas fa-dollar-sign"></i> Costo Total de Cosecha ($)</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="cost" 
                   name="cost" 
                   placeholder="Ej: 450.00"
                   value="{{ old('cost', $harvest->cost ?? '') }}">
            @error('cost')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: storage_location (Ubicación de Almacenamiento) --}}
        <div class="form-group">
            <label class="form-control-label" for="storage_location"><i class="fas fa-warehouse"></i> Ubicación de Almacenamiento Inicial</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="storage_location" 
                   name="storage_location" 
                   placeholder="Ej: Silo 3, Bodega Principal"
                   value="{{ old('storage_location', $harvest->storage_location ?? '') }}">
            @error('storage_location')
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