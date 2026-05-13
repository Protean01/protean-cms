<div>
    <label class="block text-xs font-medium text-gray-600 mb-1">Name <span class="text-red-500">*</span></label>
    <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-xs font-medium text-gray-600 mb-1">Email <span class="text-red-500">*</span></label>
    <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-xs font-medium text-gray-600 mb-1">Password {{ $user ? '(leave blank to keep)' : '' }} <span class="text-red-500">{{ $user ? '' : '*' }}</span></label>
    <input type="password" name="password" {{ $user ? '' : 'required' }}
           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-xs font-medium text-gray-600 mb-1">Confirm Password</label>
    <input type="password" name="password_confirmation"
           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Role <span class="text-red-500">*</span></label>
        <select name="role" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="super_admin"    {{ old('role', $user?->role) === 'super_admin'    ? 'selected' : '' }}>Super Admin</option>
            <option value="client_admin"   {{ old('role', $user?->role) === 'client_admin'   ? 'selected' : '' }}>Client Admin</option>
            <option value="content_editor" {{ old('role', $user?->role) === 'content_editor' ? 'selected' : '' }}>Content Editor</option>
            <option value="media_manager"  {{ old('role', $user?->role) === 'media_manager'  ? 'selected' : '' }}>Media Manager</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
        <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="active"   {{ old('status', $user?->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $user?->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
</div>
