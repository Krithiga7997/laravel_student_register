<form method="POST" action="{{ route('login') }}">
    @csrf
    <!-- Username -->
    <div>
        <label>Username</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <span>{{ $message }}</span> @enderror
    </div>

    <!-- Password -->
    <div>
        <label>Password</label>
        <input type="password" name="password" required>
        @error('password') <span>{{ $message }}</span> @enderror
    </div>

    <!-- Role Dropdown -->
    <div>
        <label>Role</label>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="student">Student</option>
            <option value="hod">HOD</option>
        </select>
        @error('role') <span>{{ $message }}</span> @enderror
    </div>

    <!-- Department (Optional for Students) -->
    <div id="dept-field" style="display:none;">
    <!-- <div id="dept-field"></div> -->
        <label>Department</label>
        <select name="department">
            <option value="">Select Department</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Mechanical">Mechanical</option>
            <!-- Add more departments -->
        </select>
    </div>

    <button type="submit">Login</button>
</form>

<script>
// Show/hide department field based on role
document.querySelector('select[name="role"]').addEventListener('change', function() {
    const deptField = document.getElementById('dept-field');
    deptField.style.display = this.value === 'hod' ? 'block' : 'none';
});
</script>