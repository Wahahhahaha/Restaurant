<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Access Management</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap');

    :root {
      --beige: #fdf9f5;
      --warm-beige: #e8d5c4;
      --brown: #7a5e4b;
      --light-brown: #9c8a7d;
      --sand: #f8f4f0;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--beige);
      color: var(--brown);
      line-height: 1.6;
      padding-top: 30px;
      padding-bottom: 60px;
    }

    .access-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .access-card {
      background: white;
      border-radius: 24px;
      padding: 32px;
      box-shadow: 0 12px 40px rgba(122, 94, 75, 0.12);
      position: relative;
      overflow: hidden;
    }

    .access-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .access-title {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      font-weight: 700;
      color: var(--brown);
      margin-bottom: 12px;
    }

    .access-subtitle {
      font-size: 16px;
      color: var(--light-brown);
      margin-bottom: 28px;
      line-height: 1.6;
    }

    .access-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 15px;
    }

    .access-table th,
    .access-table td {
      padding: 16px 12px;
      border-bottom: 1px solid #f5f0ec;
      text-align: center;
      vertical-align: middle;
    }

    .access-table th:first-child,
    .access-table td:first-child {
      text-align: left;
      font-weight: 600;
    }

    .access-table thead th {
      background: var(--sand);
      font-weight: 600;
      color: var(--brown);
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .access-table tbody tr:last-child td {
      border-bottom: none;
    }

    /* Custom Checkbox */
    .permission-checkbox {
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      width: 20px;
      height: 20px;
      border: 2px solid #e9d7c7;
      border-radius: 5px;
      background: white;
      position: relative;
      cursor: pointer;
      margin: 0;
    }

    .permission-checkbox:checked {
      background: var(--warm-beige);
      border-color: var(--warm-beige);
    }

    .permission-checkbox:checked::after {
      content: "✓";
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--brown);
      font-size: 12px;
      font-weight: bold;
      line-height: 1;
    }

    .permission-checkbox:hover {
      border-color: var(--warm-beige);
    }

    /* Toast Notification */
    .toast-notification {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: var(--brown);
      color: white;
      padding: 12px 24px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      z-index: 9999;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    @media (max-width: 768px) {
      .access-table {
        font-size: 14px;
      }
      .access-table th,
      .access-table td {
        padding: 12px 8px;
      }
      .access-table th:first-child,
      .access-table td:first-child {
        min-width: 180px;
      }
    }
  </style>
</head>
<body>

<div class="access-container">
  <div class="access-card">
    <h1 class="access-title">Access Rights Management</h1>
    <p class="access-subtitle">
      Check the permissions below to determine which features each role can access.
    </p>

    <div class="table-responsive">
      <table class="access-table">
        <thead>
          <tr>
            <th>Permission \ Role</th>
            @foreach($roles as $role)
              <th>{{ $role->name }}</th>
            @endforeach
          </tr>
        </thead>

        <tbody>
          @foreach($permissions as $permission)
            <tr>
              <td>{{ $permission->name }}</td>
              @foreach($roles as $role)
                <td>
                  <input
                    type="checkbox"
                    class="form-check-input permission-checkbox"
                    data-role="{{ $role->id }}"
                    data-permission="{{ $permission->id }}"
                    {{ $role->hasPermissionTo($permission) ? 'checked' : '' }}
                  >
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.permission-checkbox').forEach(cb => {
  cb.addEventListener('change', function () {
    fetch("{{ route('access.management.update') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": "{{ csrf_token() }}",
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      body: JSON.stringify({
        role_id: this.dataset.role,
        permission_id: this.dataset.permission,
        checked: this.checked
      })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showToast('Changes saved');
        } else {
            alert('Failed to save changes');
            this.checked = !this.checked;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Connection error occurred');
        this.checked = !this.checked;
    });
  });
});

function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.textContent = message;
    document.body.appendChild(toast);
    
    // Trigger reflow
    toast.offsetHeight;
    toast.style.opacity = '1';

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}
</script>

</body>
</html>