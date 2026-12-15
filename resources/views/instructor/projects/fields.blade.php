<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="{{ $idPrefix }}-title">Judul proyek</label>
        <input id="{{ $idPrefix }}-title" name="title" class="form-control" maxlength="150"
               value="{{ old('title', $project?->title) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="{{ $idPrefix }}-status">Status</label>
        <select id="{{ $idPrefix }}-status" name="status" class="form-select" required>
            <option value="draft" @selected(old('status', $project?->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $project?->status) === 'published')>Terbit</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $idPrefix }}-objective">Tujuan pembelajaran</label>
        <textarea id="{{ $idPrefix }}-objective" name="objective" class="form-control" rows="2" required>{{ old('objective', $project?->objective) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label" for="{{ $idPrefix }}-description">Deskripsi</label>
        <textarea id="{{ $idPrefix }}-description" name="description" class="form-control" rows="3" required>{{ old('description', $project?->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $idPrefix }}-requirements">Persyaratan</label>
        <textarea id="{{ $idPrefix }}-requirements" name="requirements" class="form-control" rows="4" required>{{ old('requirements', $project?->requirements) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $idPrefix }}-instructions">Instruksi langkah demi langkah</label>
        <textarea id="{{ $idPrefix }}-instructions" name="instructions" class="form-control" rows="4" required>{{ old('instructions', $project?->instructions) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $idPrefix }}-tools">Tools yang diperlukan</label>
        <textarea id="{{ $idPrefix }}-tools" name="tools" class="form-control" rows="2">{{ old('tools', $project?->tools) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="{{ $idPrefix }}-starter-files">Starter files atau bahan awal</label>
        <textarea id="{{ $idPrefix }}-starter-files" name="starter_files" class="form-control" rows="2">{{ old('starter_files', $project?->starter_files) }}</textarea>
    </div>
    <div class="col-md-8">
        <label class="form-label" for="{{ $idPrefix }}-rubric">Kriteria dan rubrik penilaian</label>
        <textarea id="{{ $idPrefix }}-rubric" name="rubric" class="form-control" rows="3" required>{{ old('rubric', $project?->rubric) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="{{ $idPrefix }}-max-score">Nilai maksimal</label>
        <input id="{{ $idPrefix }}-max-score" type="number" name="max_score" class="form-control"
               min="1" max="1000" value="{{ old('max_score', $project?->max_score ?? 100) }}" required>
        <label class="form-label mt-2" for="{{ $idPrefix }}-due-at">Tenggat (opsional)</label>
        <input id="{{ $idPrefix }}-due-at" type="datetime-local" name="due_at" class="form-control"
               value="{{ old('due_at', $project?->due_at?->format('Y-m-d\\TH:i')) }}">
    </div>
</div>
