<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $card->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Column</label>
    <select name="column_id" class="form-control" required>
        @foreach($columns as $col)
        <option value="{{ $col->id }}" {{ old('column_id', $card->column_id ?? '') == $col->id ? 'selected' : '' }}>
            {{ $col->title }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $card->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Priority</label>
    <input type="number" name="priority" class="form-control" value="{{ old('priority', $card->priority ?? 0) }}">
</div>

<div class="mb-3">
    <label>Due Date</label>
    <input type="datetime-local" name="due_date" class="form-control"
        value="{{ old('due_date', isset($card->due_date) ? date('Y-m-d\TH:i', strtotime($card->due_date)) : '') }}">
</div>

<div class="mb-3">
    <label>Assign User</label>
    <select name="assigned_user_id" class="form-control">
        <option value="">-- Unassigned --</option>
        @foreach($users as $user)
        <option value="{{ $user->id }}" {{ old('assigned_user_id', $card->assigned_user_id ?? '') == $user->id ? 'selected' : '' }}>
            {{ $user->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Label</label>
    <input type="text" name="label" class="form-control" value="{{ old('label', $card->label ?? '') }}">
</div>

<div class="mb-3">
    <label>Attachment URL</label>
    <input type="text" name="attachment_url" class="form-control" value="{{ old('attachment_url', $card->attachment_url ?? '') }}">
</div>

<div class="mb-3">
    <label>Position</label>
    <input type="number" name="position" class="form-control" value="{{ old('position', $card->position ?? 0) }}">
</div>
