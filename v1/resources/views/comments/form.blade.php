<div class="mb-3">
    <label>Card</label>
    <select name="card_id" class="form-control" required>
        @foreach($cards as $card)
        <option value="{{ $card->id }}" {{ old('card_id', $comment->card_id ?? '') == $card->id ? 'selected' : '' }}>
            {{ $card->title }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>User</label>
    <select name="user_id" class="form-control">
        <option value="">-- Anonymous --</option>
        @foreach($users as $user)
        <option value="{{ $user->id }}" {{ old('user_id', $comment->user_id ?? '') == $user->id ? 'selected' : '' }}>
            {{ $user->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Comment Body</label>
    <textarea name="body" class="form-control" required>{{ old('body', $comment->body ?? '') }}</textarea>
</div>
