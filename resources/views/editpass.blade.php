
  <title>Edit Profile</title>

<div class="body1">
<div class="main-container1">
  <form action="/updateuser/<?= $data->userid ?>" method="post">
    @csrf

    <div class="edit-profile-card">
      <div class="edit-profile-header">
        <h1>Edit Password</h1>
        <p>Update your password</p>
      </div>

      <div class="edit-profile-body">
        <!-- Tombol Back -->
        <a href="/profile" class="btn-back1">
          <i class="bi bi-arrow-left"></i> Back to Profile
        </a>

        <!-- Phone Number -->
        <div class="form-group">
          <label for="password" class="form-label">Old Password</label>
          <input type="Password"
            class="form-input"
            name="oldpassword"
            id="oldpassword"
            placeholder="Enter old password"
            required>
        </div>

                <div class="form-group">
          <label for="password" class="form-label">New Password</label>
          <input type="Password"
            class="form-input"
            name="password"
            id="password"
            placeholder="Enter new password"
            required>
        </div>

        <a href="/forgetpassword" style="text-decoration: none; color: #7a5e4b;">Forgot Password</a>
        <!-- Tombol Save -->
        <div class="d-grid mt-4">
          <button type="submit" class="btn-save">
            Save Changes
          </button>
        </div>
      </div>
    </div>
  </form>
</div>
</div>