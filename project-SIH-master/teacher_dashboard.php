<?php
require_once __DIR__ . '/db.php';
require_login();
$user = current_user();
// Optional: restrict to teachers only, but allow others gracefully
if (!$user) { header('Location: login.php'); exit; }
$name = h($user['name'] ?? '');
$username = h($user['username'] ?? '');
$role = h($user['role'] ?? '');
// Pull last_login if available
$lastLogin = '';
if (!empty($user['id'])) {
  $uid = (int)$user['id'];
  $stmt = $conn->prepare('SELECT last_login, phone, name FROM users WHERE id = ? LIMIT 1');
  $stmt->bind_param('i', $uid);
  $stmt->execute();
  $stmt->bind_result($lastLoginDb, $phoneDb, $nameDb);
  if ($stmt->fetch()) {
    $lastLogin = $lastLoginDb ? date('Y-m-d H:i', strtotime($lastLoginDb)) : '';
    if (!empty($nameDb)) { $name = h($nameDb); }
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Teacher Dashboard</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    .dashboard {
      max-width: 1200px; margin: 24px auto; padding: 0 16px;
    }
    .dash-header { display:flex; justify-content: space-between; align-items:center; margin-bottom:16px; }
    .dash-header .title { font-size: 24px; font-weight: 700; }
    .dash-header .actions a { margin-left: 8px; }
    .profile-card { background: var(--panel); border:1px solid var(--border); border-radius:16px; padding:16px; margin-bottom:16px; }
    .grid-2 { display:grid; grid-template-columns: 1fr 1fr; gap:16px; }
    .grid-card { background: var(--panel); border:1px solid var(--border); border-radius:16px; padding:20px; }
    .grid-card h3 { margin: 0 0 8px 0; }
    .grid-card p { margin: 0 0 12px 0; color: var(--muted); }
    .btn { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:10px; border:1px solid var(--border); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; text-decoration:none; transition: all 0.3s ease; }
    .btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); }
    .btn-primary { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #fff; border-color: transparent; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); }
    .muted { color: var(--muted); }
    .filter-input:focus {
      outline: none;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .filter-input:hover {
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="timetable-page">
  <div class="dashboard">
    <div class="dash-header">
      <div class="title"><i class="fas fa-chalkboard-teacher"></i> Welcome, <?php echo $name ?: $username; ?></div>
      <div class="actions">
        <a class="btn" href="index.php" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);"><i class="fas fa-home"></i> Home</a>
        <a class="btn" href="logout.php" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>

    <div class="profile-card">
      <div><strong>Name:</strong> <?php echo $name ?: $username; ?></div>
      <div><strong>Username:</strong> <?php echo $username; ?></div>
      <div><strong>Role:</strong> <?php echo $role; ?></div>
      <?php if ($lastLogin): ?><div class="muted"><i class="fas fa-clock"></i> Last login: <?php echo h($lastLogin); ?></div><?php endif; ?>
    </div>

    <div class="grid-2">
      <div class="grid-card">
        <h3><i class="fas fa-table"></i> Time Table</h3>
        <p>View and access the main class timetable.</p>
        <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> Open Timetable</a>
      </div>
      <div class="grid-card">
        <h3><i class="fas fa-calendar-alt"></i> Personal Time Table</h3>
        <p>Manage your own personal teaching schedule.</p>
        <a href="personal_timetable.php" class="btn btn-primary"><i class="fas fa-user"></i> Open Personal Timetable</a>
      </div>
    </div>

    <!-- Attendance Section -->
    <div class="attendance-section" style="margin-top: 24px;">
      <div class="grid-card">
        <h3><i class="fas fa-clipboard-check"></i> Student Attendance Records</h3>
        <p>View all attendance records marked by students through QR scanning.</p>
        
        <!-- Filters -->
        <div class="att-filters" style="margin-top: 16px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 16px;">
          <div>
            <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; color: var(--muted);">Start Date</label>
            <input type="date" id="att-start" class="filter-input" style="width: 100%; padding: 8px; border-radius: 8px; border: 2px solid #3b82f6; background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #1e40af; font-weight: 500; transition: all 0.3s ease;" />
          </div>
          <div>
            <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; color: var(--muted);">End Date</label>
            <input type="date" id="att-end" class="filter-input" style="width: 100%; padding: 8px; border-radius: 8px; border: 2px solid #8b5cf6; background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); color: #6d28d9; font-weight: 500; transition: all 0.3s ease;" />
          </div>
          <div>
            <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; color: var(--muted);">Subject</label>
            <select id="att-subject" class="filter-input" style="width: 100%; padding: 8px; border-radius: 8px; border: 2px solid #667eea; background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%); color: #4c1d95; font-weight: 500; transition: all 0.3s ease;">
              <option value="">All Subjects</option>
              <option value="CN">CN</option>
              <option value="TOC">TOC</option>
              <option value="RMIPR">RMIPR</option>
              <option value="FM">FM</option>
              <option value="ESWM">ESWM</option>
              <option value="Mini Project">Mini Project</option>
              <option value="NSS/YOGA/PE">NSS/YOGA/PE</option>
            </select>
          </div>
          <div>
            <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; color: var(--muted);">Specific Date</label>
            <input type="date" id="att-date" class="filter-input" style="width: 100%; padding: 8px; border-radius: 8px; border: 2px solid #22c55e; background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #166534; font-weight: 500; transition: all 0.3s ease;" />
          </div>
        </div>
        
        <div style="display: flex; gap: 8px; margin-bottom: 16px;">
          <button type="button" class="btn btn-primary" id="att-apply" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);"><i class="fas fa-filter"></i> Apply Filters</button>
          <button type="button" class="btn" id="att-clear" style="background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); color: #fff;"><i class="fas fa-times"></i> Clear</button>
          <button type="button" class="btn" id="att-refresh" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: #fff;"><i class="fas fa-sync-alt"></i> Refresh</button>
        </div>

        <!-- Statistics -->
        <div class="att-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 16px;">
          <div style="background: #22c55e20; border: 1px solid #22c55e; border-radius: 8px; padding: 12px; text-align: center;">
            <div style="font-size: 1.8rem; font-weight: 700; color: #22c55e;" id="stat-total">0</div>
            <div style="font-size: 0.85rem; color: var(--muted);">Total Records</div>
          </div>
          <div style="background: #3b82f620; border: 1px solid #3b82f6; border-radius: 8px; padding: 12px; text-align: center;">
            <div style="font-size: 1.8rem; font-weight: 700; color: #3b82f6;" id="stat-present">0</div>
            <div style="font-size: 0.85rem; color: var(--muted);">Present</div>
          </div>
          <div style="background: #ef444420; border: 1px solid #ef4444; border-radius: 8px; padding: 12px; text-align: center;">
            <div style="font-size: 1.8rem; font-weight: 700; color: #ef4444;" id="stat-absent">0</div>
            <div style="font-size: 0.85rem; color: var(--muted);">Absent</div>
          </div>
        </div>

        <!-- Attendance List -->
        <div id="att-status" class="muted" style="margin-bottom: 8px;">Loading attendance records...</div>
        <div style="max-height: 500px; overflow-y: auto; border: 1px solid var(--border); border-radius: 8px; padding: 8px;">
          <table style="width: 100%; border-collapse: collapse;" id="attendance-table">
            <thead>
              <tr style="border-bottom: 2px solid var(--border);">
                <th style="padding: 12px; text-align: left; font-weight: 600;">Date</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">Subject</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">USN</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">Name</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">Class</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">Status</th>
                <th style="padding: 12px; text-align: left; font-weight: 600;">Time</th>
              </tr>
            </thead>
            <tbody id="attendance-tbody">
              <tr><td colspan="7" style="padding: 20px; text-align: center; color: var(--muted);">Loading...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    const tbody = document.getElementById('attendance-tbody');
    const statusEl = document.getElementById('att-status');
    const statTotal = document.getElementById('stat-total');
    const statPresent = document.getElementById('stat-present');
    const statAbsent = document.getElementById('stat-absent');
    const attStart = document.getElementById('att-start');
    const attEnd = document.getElementById('att-end');
    const attSubject = document.getElementById('att-subject');
    const attDate = document.getElementById('att-date');
    const attApply = document.getElementById('att-apply');
    const attClear = document.getElementById('att-clear');
    const attRefresh = document.getElementById('att-refresh');

    function updateStats(data) {
      let total = data.length;
      let present = 0;
      let absent = 0;
      
      data.forEach(record => {
        if (record.status.toLowerCase() === 'present') present++;
        else absent++;
      });
      
      statTotal.textContent = total;
      statPresent.textContent = present;
      statAbsent.textContent = absent;
    }

    function formatTime(datetime) {
      if (!datetime) return '—';
      const d = new Date(datetime);
      return d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    }

    function statusBadge(status) {
      const s = (status || '').toLowerCase();
      if (s === 'present') {
        return '<span style="background: #22c55e; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">Present</span>';
      }
      if (s === 'absent') {
        return '<span style="background: #ef4444; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">Absent</span>';
      }
      return `<span style="background: #94a3b8; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;">${status || '—'}</span>`;
    }

    async function loadAttendance() {
      try {
        statusEl.textContent = 'Loading...';
        const params = new URLSearchParams();
        if (attStart && attStart.value) params.set('start', attStart.value);
        if (attEnd && attEnd.value) params.set('end', attEnd.value);
        if (attSubject && attSubject.value) params.set('subject', attSubject.value);
        if (attDate && attDate.value) params.set('date', attDate.value);
        
        const url = 'get_all_attendance.php' + (params.toString() ? ('?' + params.toString()) : '');
        const res = await fetch(url);
        if (!res.ok) throw new Error('Network error');
        const data = await res.json();
        
        tbody.innerHTML = '';
        if (!Array.isArray(data) || data.length === 0) {
          tbody.innerHTML = '<tr><td colspan="7" style="padding: 20px; text-align: center; color: var(--muted);">No attendance records found.</td></tr>';
          statusEl.textContent = 'No records found.';
          updateStats([]);
          return;
        }
        
        statusEl.textContent = `${data.length} record(s) found`;
        updateStats(data);
        
        data.forEach(record => {
          const tr = document.createElement('tr');
          tr.style.borderBottom = '1px solid var(--border)';
          tr.innerHTML = `
            <td style="padding: 12px;">${record.date}</td>
            <td style="padding: 12px;"><strong>${record.subject}</strong></td>
            <td style="padding: 12px;">${record.usn}</td>
            <td style="padding: 12px;">${record.name}</td>
            <td style="padding: 12px;">${record.class}</td>
            <td style="padding: 12px;">${statusBadge(record.status)}</td>
            <td style="padding: 12px; color: var(--muted); font-size: 0.9rem;">${formatTime(record.created_at)}</td>
          `;
          tbody.appendChild(tr);
        });
      } catch (e) {
        statusEl.textContent = 'Failed to load attendance.';
        tbody.innerHTML = '<tr><td colspan="7" style="padding: 20px; text-align: center; color: #ef4444;">Error loading data. Please try again.</td></tr>';
        console.error(e);
      }
    }

    // Event listeners
    if (attApply) attApply.addEventListener('click', loadAttendance);
    if (attClear) attClear.addEventListener('click', () => {
      if (attStart) attStart.value = '';
      if (attEnd) attEnd.value = '';
      if (attSubject) attSubject.value = '';
      if (attDate) attDate.value = '';
      loadAttendance();
    });
    if (attRefresh) attRefresh.addEventListener('click', loadAttendance);

    // Load on page load
    loadAttendance();
    
    // Auto-refresh every 10 seconds
    setInterval(loadAttendance, 10000);
  </script>
</body>
</html>
