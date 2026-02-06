{{-- ASUNCIÓN: Se pasan las variables $sale (singular), $harvests y $customers --}}

<h6 class="heading-small text-muted mb-4">Información del Producto y Cliente</h6>
<div class="pl-lg-4 card-body-form">
    <div class="row container-table">

        {{-- SELECTOR: harvest_id (Cosecha de donde proviene el producto) --}}
        <div class="form-group">
            <label class="form-control-label" for="harvest_id"><i class="fas fa-hand-holding-box"></i> Cosecha de Origen</label>
            <select class="form-control form-control-alternative input-form" 
                    id="harvest_id" 
                    name="harvest_id" 
                    required>
                <option value="">Seleccione la Cosecha</option>
                @foreach ($harvests as $harvest)
                    <option value="{{ $harvest->id }}" 
                            {{ old('harvest_id', $sale->harvest_id ?? '') == $harvest->id ? 'selected' : '' }}>
                        ID #{{ $harvest->id }} - ({{ $harvest->product_name }} - {{ $harvest->quantity ?? 0 }} {{ $harvest->unit ?? 'unidades' }})
                    </option>
                @endforeach
            </select>
            @error('harvest_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- SELECTOR: customer_id (Cliente al que se vendió) --}}
        <div class="form-group">
            <label class="form-control-label" for="customer_id"><i class="fas fa-user-tag"></i> Cliente</label>
            <select class="form-control form-control-alternative input-form" 
                    id="customer_id" 
                    name="customer_id" 
                    required>
                <option value="">Seleccione el Cliente</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" 
                            {{ old('customer_id', $sale->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} ({{ $customer->phone ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('customer_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Detalles Económicos y de Tiempo</h6>
    <div class="row container-table">

        {{-- Campo: date (Fecha de la Venta) --}}
        <div class="form-group">
            <label class="form-control-label" for="date"><i class="fas fa-calendar-alt"></i> Fecha de Venta</label>
            <input type="date" 
                   class="form-control form-control-alternative input-form" 
                   id="date" 
                   name="date" 
                   value="{{ old('date', ($sale->date ?? null) ? date('Y-m-d', strtotime($sale->date)) : date('Y-m-d')) }}" 
                   required>
            @error('date')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        {{-- Campo: quantity (Cantidad vendida) --}}
        <div class="form-group">
            <label class="form-control-label" for="quantity"><i class="fas fa-balance-scale"></i> Cantidad Vendida</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="quantity" 
                   name="quantity" 
                   placeholder="Ej: 100.00"
                   value="{{ old('quantity', $sale->quantity ?? '') }}" 
                   required>
            @error('quantity')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo: mount (Monto total de la venta) --}}
        <div class="form-group">
            <label class="form-control-label" for="mount"><i class="fas fa-dollar-sign"></i> Monto Total ($)</label>
            <input type="number" 
                   step="0.01"
                   class="form-control form-control-alternative input-form" 
                   id="mount" 
                   name="mount" 
                   placeholder="Ej: 550.00"
                   value="{{ old('mount', $sale->mount ?? '') }}" 
                   required>
            @error('mount')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <hr class="my-4" />
    <h6 class="heading-small text-muted mb-4">Notas Adicionales</h6>
    <div class="row container-table">
        {{-- Campo: description (Descripción o notas adicionales sobre la venta) --}}
        <div class="form-group">
            <label class="form-control-label" for="description"><i class="fas fa-file-alt"></i> Descripción / Notas de Venta</label>
            <textarea class="form-control form-control-alternative input-form" 
                      id="description" 
                      name="description" 
                      rows="3">{{ old('description', $sale->description ?? '') }}</textarea>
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