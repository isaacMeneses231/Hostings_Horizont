{{-- ASUNCIÓN: Se pasan las variables $insecticide (singular) y $crops (plural) --}}

<h6 class="heading-small text-muted mb-4">Identificación y Composición del Producto</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- Campo: name (Nombre Comercial) --}}
        <div class="form-group">
            <label class="form-control-label" for="name"><i class="fas fa-barcode"></i> Nombre Comercial del Insecticida</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="name" 
                   name="name" 
                   placeholder="Ej: Cipermetrina 25 EC"
                   value="{{ old('name', $insecticide->name ?? '') }}" 
                   required>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: active_ingredient (Ingrediente Activo) --}}
        <div class="form-group">
            <label class="form-control-label" for="active_ingredient"><i class="fas fa-flask"></i> Ingrediente Activo</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="active_ingredient" 
                   name="active_ingredient" 
                   placeholder="Ej: Abamectina, Clorpirifos"
                   value="{{ old('active_ingredient', $insecticide->active_ingredient ?? '') }}" 
                   required>
            @error('active_ingredient')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: type_insecticide (Tipo de Insecticida) --}}
        <div class="form-group">
            <label class="form-control-label" for="type_insecticide"><i class="fas fa-tag"></i> Tipo de Insecticida</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="type_insecticide" 
                   name="type_insecticide" 
                   placeholder="Ej: Sistémico, de Contacto, Biológico"
                   value="{{ old('type_insecticide', $insecticide->type_insecticide ?? '') }}">
            @error('type_insecticide')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Dosis y Cultivo Recomendado</h6>
    <div class="row container-table">
        
        {{-- Campo: recomended_dose (Dosis Recomendada) --}}
        <div class="form-group">
            <label class="form-control-label" for="recomended_dose"><i class="fas fa-vial"></i> Dosis Recomendada</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="recomended_dose" 
                   name="recomended_dose" 
                   placeholder="Ej: 0.5"
                   value="{{ old('recomended_dose', $insecticide->recomended_dose ?? '') }}">
            @error('recomended_dose')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: measure (Unidad de Medida de la Dosis) --}}
        <div class="form-group">
            <label class="form-control-label" for="measure"><i class="fas fa-balance-scale"></i> Unidad de Medida</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="measure" 
                   name="measure" 
                   placeholder="Ej: L/Ha, ml/Lt, Kg/Ha"
                   value="{{ old('measure', $insecticide->measure ?? '') }}">
            @error('measure')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- SELECTOR: crop_id (Cultivo Principal Recomendado) --}}
        <div class="form-group">
            <label class="form-control-label" for="crop_id"><i class="fas fa-leaf"></i> Cultivo Principal Recomendado</label>
            <select class="form-control form-control-alternative input-form" 
                    id="crop_id" 
                    name="crop_id">
                <option value="">Seleccione un Cultivo (Opcional)</option>
                @foreach ($crops as $crop)
                    <option value="{{ $crop->id }}" 
                            {{ old('crop_id', $insecticide->crop_id ?? '') == $crop->id ? 'selected' : '' }}>
                        {{ $crop->name }}
                    </option>
                @endforeach
            </select>
            @error('crop_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Documentación</h6>
    <div class="row container-table">
        
        {{-- Campo: technical_sheel (Enlace o Referencia a Ficha Técnica) --}}
        <div class="form-group">
            <label class="form-control-label" for="technical_sheel"><i class="fas fa-link"></i> Enlace a Ficha Técnica (URL)</label>
            <input type="url" 
                   class="form-control form-control-alternative input-form" 
                   id="technical_sheel" 
                   name="technical_sheel" 
                   placeholder="URL del documento técnico"
                   value="{{ old('technical_sheel', $insecticide->technical_sheel ?? '') }}">
            @error('technical_sheel')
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