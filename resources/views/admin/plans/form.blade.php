<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">{{ isset($plan)?'Edit':'Tambah' }} Paket</h2></x-slot>
    <div class="container py-4"><div class="card border-secondary text-white" style="background:#101713;max-width:700px"><div class="card-body"><form method="POST" action="{{ isset($plan)?route('admin.plans.update',$plan):route('admin.plans.store') }}">@csrf @if(isset($plan))@method('PUT')@endif
        <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$plan->name??'') }}" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description',$plan->description??'') }}</textarea></div>
        <div class="row g-3"><div class="col-md-4"><label>Siklus</label><select name="billing_cycle" class="form-select">@foreach(['free','monthly','yearly'] as $cycle)<option @selected(old('billing_cycle',$plan->billing_cycle??'monthly')==$cycle)>{{ $cycle }}</option>@endforeach</select></div><div class="col-md-4"><label>Harga</label><input type="number" name="price" min="0" class="form-control" value="{{ old('price',$plan->price??0) }}"></div><div class="col-md-4"><label>Durasi hari</label><input type="number" name="duration_days" min="0" class="form-control" value="{{ old('duration_days',$plan->duration_days??30) }}"></div></div>
        <div class="form-check mt-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" @checked(old('is_active',$plan->is_active??true))><label for="active">Aktif</label></div>
        @foreach($errors->all() as $error)<div class="text-danger small mt-2">{{ $error }}</div>@endforeach
        <button class="btn btn-success mt-4">Simpan Paket</button><a href="{{ route('admin.plans.index') }}" class="btn btn-outline-light mt-4">Batal</a>
    </form></div></div></div>
</x-app-layout>
