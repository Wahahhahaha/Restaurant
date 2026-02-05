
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

    .main-container {
      max-width: 1000px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
      margin-bottom: 32px;
    }

    .page-title {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--brown);
    }

    .btn-create {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--warm-beige);
      color: var(--brown);
      font-weight: 600;
      padding: 12px 24px;
      border-radius: 50px;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(232, 213, 196, 0.35);
      transition: all 0.25s ease;
      border: none;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
    }

    .btn-create:hover {
      background: #d9bfa5;
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(232, 213, 196, 0.45);
    }

    .alert-success,
    .alert-error {
      border-radius: 14px;
      padding: 14px 20px;
      margin-bottom: 24px;
      font-size: 15px;
      font-weight: 500;
    }

    .alert-success {
      background-color: #e6f4f1;
      color: #2d7d70;
    }

    .alert-error {
      background-color: #fde2dd;
      color: #a23b2a;
    }

    .backup-card {
      background: white;
      border-radius: 24px;
      box-shadow: 0 10px 35px rgba(122, 94, 75, 0.12);
      overflow: hidden;
      position: relative;
      margin-bottom: 28px;
    }

    .backup-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--warm-beige), #d9bfa5);
    }

    .card-header {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--brown);
      padding: 24px 32px 20px;
      border-bottom: 1px solid #f5f0ec;
    }

    .card-body {
      padding: 0 32px 32px;
    }

    /* Upload Form */
    .upload-form {
      display: flex;
      gap: 12px;
      margin-top: 16px;
    }

    .upload-input {
      flex: 1;
      padding: 12px 16px;
      border-radius: 16px;
      border: 1px solid #e9d7c7;
      background: var(--sand);
      color: var(--brown);
      font-size: 15px;
    }

    .upload-btn {
      background: var(--warm-beige);
      color: var(--brown);
      border: none;
      border-radius: 16px;
      padding: 12px 20px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .upload-btn:hover {
      background: #d9bfa5;
    }

    .upload-hint {
      font-size: 14px;
      color: var(--light-brown);
      margin-top: 12px;
      display: block;
    }

    /* Table */
    .backup-table {
      width: 100%;
      border-collapse: collapse;
    }

    .backup-table th {
      text-align: left;
      padding: 16px 12px;
      font-weight: 600;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--light-brown);
      background: var(--sand);
    }

    .backup-table td {
      padding: 18px 12px;
      border-bottom: 1px solid #f5f0ec;
      vertical-align: middle;
    }

    .backup-table tbody tr:last-child td {
      border-bottom: none;
    }

    .backup-table .text-end {
      text-align: right;
    }

    .empty-row td {
      text-align: center;
      color: var(--light-brown);
      font-style: italic;
      padding: 32px 0;
    }

    /* Action Buttons */
    .action-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 10px;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
      border: none;
      font-size: 16px;
    }

    .btn-download {
      background: #e6f4f1;
      color: #2d7d70;
    }

    .btn-download:hover {
      background: #d0eae3;
    }

    .btn-restore {
      background: #fff5d6;
      color: #8a6d2f;
    }

    .btn-restore:hover {
      background: #f8e0dc;
    }

    .btn-delete {
      background: #fde2dd;
      color: #a23b2a;
    }

    .btn-delete:hover {
      background: #f0d0cc;
    }

    @media (max-width: 768px) {
      .page-header {
        flex-direction: column;
        align-items: stretch;
      }
      .backup-table th,
      .backup-table td {
        padding: 14px 8px;
        font-size: 14px;
      }
      .action-btn {
        width: 32px;
        height: 32px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="main-container">
  <div class="page-header">
    <h1 class="page-title">Database Backup</h1>
    <form action="/backup/create" method="POST">
      @csrf
      <button type="submit" class="btn-create">
        <i class="bi bi-plus-lg"></i> New Backup
      </button>
    </form>
  </div>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
  @endif

  <!-- Upload Card -->
  <div class="backup-card">
    <div class="card-header">Upload Backup File</div>
    <div class="card-body">
      <form action="/backup/upload" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="upload-form">
          <input type="file" name="backup_file" class="upload-input" accept=".sql" required>
          <button type="submit" class="upload-btn">Upload</button>
        </div>
        <small class="upload-hint">Upload .sql files only. Note: Restoring will update the database.</small>
      </form>
    </div>
  </div>

  <!-- Backups Card -->
  <div class="backup-card">
    <div class="card-header">Available Backups</div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="backup-table">
          <thead>
            <tr>
              <th>File Name</th>
              <th>Date</th>
              <th>Size</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($backups as $backup)
              <tr>
                <td>{{ $backup['name'] }}</td>
                <td>{{ $backup['date'] }}</td>
                <td>{{ $backup['size'] }}</td>
                <td class="text-end">
                  <a href="/backup/download/{{ $backup['name'] }}" class="action-btn btn-download" title="Download">
                    <i class="bi bi-download"></i>
                  </a>
                  
                  <form action="/backup/restore/{{ $backup['name'] }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to restore this backup? Current data might be overwritten/updated.');">
                    @csrf
                    <button type="submit" class="action-btn btn-restore" title="Restore">
                      <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                  </form>

                  <form action="/backup/delete/{{ $backup['name'] }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this backup?');">
                    @csrf
                    <button type="submit" class="action-btn btn-delete" title="Delete">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr class="empty-row">
                <td colspan="4">No backups found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html>