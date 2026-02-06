{{-- ASUNCIÓN: La variable pasada al parcial es $propertyType (singular) --}}

<h6 class="heading-small text-muted mb-4">Datos del Tipo de Propiedad</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- Campo: name (Nombre del Tipo de Propiedad) --}}
        <div class="form-group">
            <label class="form-control-label" for="name"><i class="fas fa-tags"></i> Nombre del Tipo de Propiedad</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="name" 
                   name="name" 
                   placeholder="Ej: Terreno de Cultivo, Invernadero, Almacén"
                   value="{{ old('name', $propertyType->name ?? '') }}" 
                   required>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: description (Descripción) --}}
        <div class="form-group">
            <label class="form-control-label" for="description"><i class="fas fa-file-alt"></i> Descripción del Tipo de Propiedad</label>
            <textarea class="form-control form-control-alternative input-form" 
                      id="description" 
                      name="description" 
                      placeholder="Breve descripción sobre el uso principal de este tipo de propiedad."
                      rows="3">{{ old('description', $propertyType->description ?? '') }}</textarea>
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