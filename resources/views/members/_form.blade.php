<div class="form-grid">
    <div class="field">
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $member->name) }}" required maxlength="255" autocomplete="name">
        @error('name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $member->email) }}" required maxlength="255" autocomplete="email">
        @error('email')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="phone">Telepon</label>
        <input id="phone" name="phone" value="{{ old('phone', $member->phone) }}" maxlength="20" autocomplete="tel">
        @error('phone')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="join_date">Tanggal bergabung</label>
        <input id="join_date" name="join_date" type="date" max="{{ today()->toDateString() }}" value="{{ old('join_date', $member->join_date?->toDateString()) }}" required>
        @error('join_date')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="active" @selected(old('status', $member->status) === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $member->status) === 'inactive')>Nonaktif</option>
        </select>
        @error('status')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field field-full">
        <label for="address">Alamat</label>
        <textarea id="address" name="address" maxlength="500">{{ old('address', $member->address) }}</textarea>
        @error('address')<span class="error">{{ $message }}</span>@enderror
    </div>
</div>
