{{-- ASUNCIÓN: La variable pasada al parcial es $owner (singular) --}}

<h6 class="heading-small text-muted mb-4">Información Personal del Propietario</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">
        
        {{-- Campo: name --}}
        <div class="form-group">
            <label class="form-control-label" for="name"><i class="fas fa-user-circle"></i> Nombre</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="name" 
                   name="name" 
                   placeholder="Nombre del propietario"
                   value="{{ old('name', $owner->name ?? '') }}" 
                   required>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: last_name --}}
        <div class="form-group">
            <label class="form-control-label" for="last_name"><i class="fas fa-user-circle"></i> Apellido</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="last_name" 
                   name="last_name" 
                   placeholder="Apellido del propietario"
                   value="{{ old('last_name', $owner->last_name ?? '') }}" 
                   required>
            @error('last_name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: identification_card --}}
        <div class="form-group">
            <label class="form-control-label" for="identification_card"><i class="fas fa-id-card"></i> Cédula / Identificación</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="identification_card" 
                   name="identification_card" 
                   placeholder="Número de identificación"
                   value="{{ old('identification_card', $owner->identification_card ?? '') }}">
            @error('identification_card')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Información de Contacto y Ubicación</h6>
    <div class="row container-table">

        {{-- Campo: email --}}
        <div class="form-group">
            <label class="form-control-label" for="email"><i class="fas fa-envelope"></i> Email</label>
            <input type="email" 
                   class="form-control form-control-alternative input-form" 
                   id="email" 
                   name="email" 
                   placeholder="Correo electrónico"
                   value="{{ old('email', $owner->email ?? '') }}" 
                   required>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: telephone --}}
        <div class="form-group">
            <label class="form-control-label" for="telephone"><i class="fas fa-phone"></i> Teléfono</label>
            <input type="text" 
                   class="form-control form-control-alternative input-form" 
                   id="telephone" 
                   name="telephone" 
                   placeholder="Número de teléfono"
                   value="{{ old('telephone', $owner->telephone ?? '') }}">
            @error('telephone')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Campo: address --}}
    <div class="row container-table">
        <div class="form-group">
            <label class="form-control-label" for="address"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <textarea class="form-control form-control-alternative input-form" 
                      id="address" 
                      name="address" 
                      placeholder="Dirección física o postal"
                      rows="2">{{ old('address', $owner->address ?? '') }}</textarea>
            @error('address')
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