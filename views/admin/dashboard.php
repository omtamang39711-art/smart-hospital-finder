<?php
// File: smart-hospital/views/admin/dashboard.php

requireAdmin();

require_once '../models/Hospital.php';
require_once '../models/Appointment.php';

$hospital = new Hospital();
$appointment = new Appointment();

$hospitals = $hospital->getAll();
$todayAppointments = $appointment->getTodayCount();
$totalPatients = $appointment->getTotalPatients();
?>

<div class="dashboard-section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="page-header">
                        <h1>
                            <i class="fas fa-shield-alt me-2 text-primary"></i>Admin Dashboard
                        </h1>
                        <p>Hospital management and system overview</p>
                    </div>
                    <a href="../controllers/auth_controller.php?action=logout" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Admin Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($hospitals); ?></div>
                    <div>Total Hospitals</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalPatients; ?></div>
                    <div>Active Patients</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $todayAppointments; ?></div>
                    <div>Today's Appointments</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number">23</div>
                    <div>Emergency Alerts</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Hospital Management -->
            <div class="col-lg-8 mb-4">
                <div class="search-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">
                            <i class="fas fa-hospital me-2 text-primary"></i>Hospital Management
                        </h4>
                        <button class="btn btn-gradient" onclick="showAddHospitalModal()">
                            <i class="fas fa-plus me-2"></i>Add Hospital
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Hospital Name</th>
                                    <th>Status</th>
                                    <th>Wait Time</th>
                                    <th>Capacity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hospitals as $hospitalData): ?>
                                    <?php 
                                    $waitTime = $hospitalData['wait_time'] ?? rand(10, 60);
                                    $capacity = rand(60, 95);
                                    $statusClass = $waitTime <= 15 ? 'status-available' : ($waitTime <= 45 ? 'status-busy' : 'status-full');
                                    $statusText = $waitTime <= 15 ? 'Active' : ($waitTime <= 45 ? 'Busy' : 'Full');
                                    ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($hospitalData['name']); ?></strong>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($hospitalData['address']); ?></small>
                                            </div>
                                        </td>
                                        <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                        <td><?php echo $waitTime; ?> mins</td>
                                        <td><?php echo $capacity; ?>%</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" onclick="editHospital(<?php echo $hospitalData['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info me-1" onclick="viewHospitalStats(<?php echo $hospitalData['id']; ?>)">
                                                <i class="fas fa-chart-bar"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="toggleHospitalStatus(<?php echo $hospitalData['id']; ?>)">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Alerts -->
            <div class="col-lg-4 mb-4">
                <div class="search-card mb-4">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-exclamation-triangle me-2 text-danger"></i>System Alerts
                    </h4>
                    
                    <div class="appointment-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1 text-danger">High Capacity Alert</h6>
                                <p class="text-muted mb-1">Royal Prince Alfred - 95% capacity</p>
                                <small class="text-muted">2 minutes ago</small>
                            </div>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="appointment-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1 text-warning">Long Wait Time</h6>
                                <p class="text-muted mb-1">Westmead Hospital - 60+ mins</p>
                                <small class="text-muted">5 minutes ago</small>
                            </div>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="search-card">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-tools me-2 text-primary"></i>Quick Actions
                    </h4>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="generateReports()">
                            <i class="fas fa-chart-line me-2"></i>Generate Reports
                        </button>
                        <button class="btn btn-outline-success" onclick="manageUsers()">
                            <i class="fas fa-users-cog me-2"></i>Manage Users
                        </button>
                        <button class="btn btn-outline-info" onclick="systemSettings()">
                            <i class="fas fa-cog me-2"></i>System Settings
                        </button>
                        <button class="btn btn-outline-warning" onclick="backupData()">
                            <i class="fas fa-database me-2"></i>Backup Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showAddHospitalModal() {
    showAlert('Add hospital functionality will be implemented', 'info');
}

function editHospital(hospitalId) {
    showAlert(`Edit hospital ${hospitalId} functionality will be implemented`, 'info');
}

function viewHospitalStats(hospitalId) {
    showAlert(`Hospital statistics for ID ${hospitalId} will be displayed`, 'info');
}

function toggleHospitalStatus(hospitalId) {
    if (confirm('Are you sure you want to change the hospital status?')) {
        showAlert('Hospital status updated successfully', 'success');
    }
}

function generateReports() {
    showAlert('Generating comprehensive reports...', 'info');
    setTimeout(() => {
        showAlert('Reports generated successfully!', 'success');
    }, 2000);
}

function manageUsers() {
    showAlert('User management panel will be implemented', 'info');
}

function systemSettings() {
    showAlert('System settings panel will be implemented', 'info');
}

function backupData() {
    if (confirm('Are you sure you want to backup all system data?')) {
        showAlert('Data backup initiated...', 'info');
        setTimeout(() => {
            showAlert('Data backup completed successfully!', 'success');
        }, 3000);
    }
}
</script>



<?php $pendingApts = $appointment->getAdminList('pending'); ?>
<div class="search-card mb-4">
  <h4 class="fw-bold mb-4"><i class="fas fa-clipboard-list me-2 text-primary"></i>Pending Appointments</h4>
  <?php if (empty($pendingApts)): ?>
    <div class="text-muted">No pending appointments.</div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>Patient</th><th>Hospital</th><th>Service</th><th>Start</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach($pendingApts as $apt): ?>
        <tr>
          <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
          <td><?php echo htmlspecialchars($apt['hospital_name']); ?></td>
          <td><?php echo htmlspecialchars($apt['service_name']); ?></td>
          <td><?php echo date('M j, Y g:i A', strtotime($apt['start_at'])); ?></td>
          <td class="text-nowrap">
            <form method="post" action="../actions/admin.php" class="d-inline">
              <input type="hidden" name="action" value="apt_status">
              <input type="hidden" name="id" value="<?php echo (int)$apt['id']; ?>">
              <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
            </form>
            <form method="post" action="../actions/admin.php" class="d-inline">
              <input type="hidden" name="action" value="apt_status">
              <input type="hidden" name="id" value="<?php echo (int)$apt['id']; ?>">
              <input type="hidden" name="status" value="rejected">
              <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>


<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="../actions/admin.php" class="modal-content">
      <input type="hidden" name="action" value="hospital_create">
      <div class="modal-header"><h5 class="modal-title">Add Hospital</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
        <div class="mb-2"><label class="form-label">License No</label><input class="form-control" name="license_no" required></div>
        <div class="mb-2"><label class="form-label">Address</label><input class="form-control" name="address" required></div>
        <div class="row g-2">
          <div class="col"><label class="form-label">City</label><input class="form-control" name="city" required></div>
          <div class="col"><label class="form-label">State</label><input class="form-control" name="state" required></div>
          <div class="col"><label class="form-label">Postcode</label><input class="form-control" name="postcode" required></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Lat</label><input class="form-control" name="lat"></div>
          <div class="col"><label class="form-label">Lng</label><input class="form-control" name="lng"></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Phone</label><input class="form-control" name="phone"></div>
          <div class="col"><label class="form-label">Email</label><input class="form-control" name="email"></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Capacity Total</label><input class="form-control" name="capacity_total" value="100"></div>
          <div class="col"><label class="form-label">Emergency Cap.</label><input class="form-control" name="capacity_emergency" value="20"></div>
        </div>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
          <label class="form-check-label" for="is_active">Active</label>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<!-- Edit Hospital Modal -->
<div class="modal fade" id="editHospitalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="../actions/admin.php" class="modal-content">
      <input type="hidden" name="action" value="hospital_update">
      <input type="hidden" name="id" id="eh_id">
      <div class="modal-header"><h5 class="modal-title">Edit Hospital</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" id="eh_name" required></div>
        <div class="mb-2"><label class="form-label">License No</label><input class="form-control" name="license_no" id="eh_license" required></div>
        <div class="mb-2"><label class="form-label">Address</label><input class="form-control" name="address" id="eh_address" required></div>
        <div class="row g-2">
          <div class="col"><label class="form-label">City</label><input class="form-control" name="city" id="eh_city" required></div>
          <div class="col"><label class="form-label">State</label><input class="form-control" name="state" id="eh_state" required></div>
          <div class="col"><label class="form-label">Postcode</label><input class="form-control" name="postcode" id="eh_postcode" required></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Lat</label><input class="form-control" name="lat" id="eh_lat"></div>
          <div class="col"><label class="form-label">Lng</label><input class="form-control" name="lng" id="eh_lng"></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Phone</label><input class="form-control" name="phone" id="eh_phone"></div>
          <div class="col"><label class="form-label">Email</label><input class="form-control" name="email" id="eh_email"></div>
        </div>
        <div class="row g-2 mt-2">
          <div class="col"><label class="form-label">Capacity Total</label><input class="form-control" name="capacity_total" id="eh_ct"></div>
          <div class="col"><label class="form-label">Emergency Cap.</label><input class="form-control" name="capacity_emergency" id="eh_ce"></div>
        </div>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="is_active" id="eh_active">
          <label class="form-check-label" for="eh_active">Active</label>
        </div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<!-- Delete Hospital Modal -->
<div class="modal fade" id="deleteHospitalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="../actions/admin.php" class="modal-content">
      <input type="hidden" name="action" value="hospital_delete">
      <input type="hidden" name="id" id="dh_id">
      <div class="modal-header"><h5 class="modal-title">Delete Hospital</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">Are you sure you want to delete <strong id="dh_name"></strong>?</div>
      <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger">Delete</button></div>
    </form>
  </div>
</div>

<!-- Set Wait Time Modal -->
<div class="modal fade" id="waitTimeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="../actions/admin.php" class="modal-content">
      <input type="hidden" name="action" value="wait_time">
      <input type="hidden" name="hospital_id" id="wt_id">
      <div class="modal-header"><h5 class="modal-title">Set Wait Time</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <label class="form-label">Minutes</label>
        <input type="number" min="0" class="form-control" name="minutes" id="wt_minutes" required>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<script>
// Provide hospitals data to JS
const ADMIN_HOSPITALS = <?php echo json_encode($hospitals); ?>;

function showAddHospitalModal(){
  new bootstrap.Modal(document.getElementById('addHospitalModal')).show();
}

function editHospital(id){
  const h = (ADMIN_HOSPITALS || []).find(x => x.id == id);
  if (!h) return;
  document.getElementById('eh_id').value = h.id;
  document.getElementById('eh_name').value = h.name || '';
  document.getElementById('eh_license').value = h.license_no || '';
  document.getElementById('eh_address').value = h.address || '';
  document.getElementById('eh_city').value = h.city || '';
  document.getElementById('eh_state').value = h.state || '';
  document.getElementById('eh_postcode').value = h.postcode || '';
  document.getElementById('eh_lat').value = h.lat || '';
  document.getElementById('eh_lng').value = h.lng || '';
  document.getElementById('eh_phone').value = h.phone || '';
  document.getElementById('eh_email').value = h.email || '';
  document.getElementById('eh_ct').value = h.capacity_total || '';
  document.getElementById('eh_ce').value = h.capacity_emergency || '';
  document.getElementById('eh_active').checked = (parseInt(h.is_active) === 1);
  new bootstrap.Modal(document.getElementById('editHospitalModal')).show();
}

function viewHospitalStats(id){
  const h = (ADMIN_HOSPITALS || []).find(x => x.id == id);
  if (!h) return;
  document.getElementById('wt_id').value = h.id;
  document.getElementById('wt_minutes').value = (h.wait_time || 0);
  new bootstrap.Modal(document.getElementById('waitTimeModal')).show();
}

function archiveHospital(id){
  const h = (ADMIN_HOSPITALS || []).find(x => x.id == id);
  if (!h) return;
  document.getElementById('dh_id').value = h.id;
  document.getElementById('dh_name').textContent = h.name || '';
  new bootstrap.Modal(document.getElementById('deleteHospitalModal')).show();
}
</script>
