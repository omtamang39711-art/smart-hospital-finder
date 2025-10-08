<?php
// File: smart-hospital/views/patient/dashboard.php

require_once '../models/Appointment.php';

$appointment = new Appointment();
$userAppointments = $appointment->getByPatient($_SESSION['user_id']);
$user = getCurrentUser();

/* Appointments that still count toward "Total" (exclude cancelled) */
$activeAppointments = array_filter($userAppointments, function($apt){
    return ($apt['status'] ?? '') !== 'cancelled';
});
?>

<div class="dashboard-section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="page-header">
                    <h1>
                        <i class="fas fa-tachometer-alt me-2 text-primary"></i>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!
                    </h1>
                    <p>Manage your appointments and health records</p>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($activeAppointments); ?></div>
                    <div>Total Appointments</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number">
                        <?php echo count(array_filter($userAppointments, fn($apt) => $apt['status'] === 'confirmed' && strtotime($apt['start_at']) > time())); ?>
                    </div>
                    <div>Upcoming</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number">
                        <?php echo count(array_filter($userAppointments, fn($apt) => $apt['status'] === 'completed')); ?>
                    </div>
                    <div>Completed</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-number">
                        <?php echo count(array_filter($userAppointments, fn($apt) => strpos($apt['service_name'], 'Vaccination') !== false)); ?>
                    </div>
                    <div>Vaccinations</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Upcoming Appointments -->
            <div class="col-lg-6 mb-4">
                <div class="search-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>Upcoming Appointments
                        </h4>
                        <a href="?page=search" class="btn btn-gradient btn-sm">
                            <i class="fas fa-plus me-1"></i>New Appointment
                        </a>
                    </div>
                    
                    <?php 
                    $upcomingAppointments = array_filter($userAppointments, function($apt) {
                        return $apt['status'] === 'confirmed' && strtotime($apt['start_at']) > time();
                    });
                    ?>
                    
                    <?php if (empty($upcomingAppointments)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                            <h6>No upcoming appointments</h6>
                            <p class="text-muted mb-3">Book your next appointment</p>
                            <a href="?page=search" class="btn btn-outline-primary">
                                <i class="fas fa-search me-1"></i>Find Hospitals
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($upcomingAppointments, 0, 3) as $apt): ?>
                            <div class="appointment-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($apt['service_name']); ?></h6>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-hospital me-1"></i><?php echo htmlspecialchars($apt['hospital_name']); ?>
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i><?php echo date('M j, Y - g:i A', strtotime($apt['start_at'])); ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <!-- EDIT -> open modal with current times -->
                                            <button class="btn btn-outline-primary btn-sm"
                                                    onclick="openReschedule(<?php echo (int)$apt['id']; ?>,'<?php echo htmlspecialchars($apt['start_at'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($apt['end_at'], ENT_QUOTES); ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <!-- CANCEL -->
                                            <button class="btn btn-outline-danger btn-sm" onclick="cancelAppointment(<?php echo (int)$apt['id']; ?>)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Appointment History -->
            <div class="col-lg-6 mb-4">
                <div class="search-card">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-history me-2 text-primary"></i>Recent History
                    </h4>
                    
                    <?php 
                    $recentAppointments = array_filter($userAppointments, function($apt) {
                        return $apt['status'] === 'completed';
                    });
                    $recentAppointments = array_slice($recentAppointments, 0, 3);
                    ?>
                    
                    <?php if (empty($recentAppointments)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-file-medical fa-3x text-muted mb-3"></i>
                            <h6>No appointment history</h6>
                            <p class="text-muted">Your completed appointments will appear here</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentAppointments as $apt): ?>
                            <div class="appointment-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($apt['service_name']); ?></h6>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-hospital me-1"></i><?php echo htmlspecialchars($apt['hospital_name']); ?>
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i><?php echo date('M j, Y', strtotime($apt['start_at'])); ?>
                                        </small>
                                    </div>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>View
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reschedule Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="rs_id">
        <div class="mb-2">
          <label class="form-label">Start</label>
          <input type="datetime-local" id="rs_start" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">End</label>
          <input type="datetime-local" id="rs_end" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary" onclick="saveReschedule()">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
// Helper to fill datetime-local properly
function toLocalInput(dtStr){
  const d = new Date(dtStr);
  const pad = n => String(n).padStart(2,'0');
  return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate())
       + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
}

// Open reschedule modal with current times
function openReschedule(id, start, end){
  document.getElementById('rs_id').value = id;
  document.getElementById('rs_start').value = toLocalInput(start);
  document.getElementById('rs_end').value   = toLocalInput(end);
  new bootstrap.Modal(document.getElementById('rescheduleModal')).show();
}

// Save reschedule (AJAX); if controller missing, fallback to POST form
function saveReschedule(){
  const id    = document.getElementById('rs_id').value;
  const start = document.getElementById('rs_start').value;
  const end   = document.getElementById('rs_end').value;

  function postFallback(){
    const f = document.createElement('form');
    f.method = 'POST';
    f.action = '../actions/appointment.php';
    f.innerHTML = '<input type="hidden" name="action" value="reschedule">'
                + '<input type="hidden" name="appointment_id" value="'+id+'">'
                + '<input type="hidden" name="start_at" value="'+start+'">'
                + '<input type="hidden" name="end_at" value="'+end+'">';
    document.body.appendChild(f);
    f.submit();
  }

  fetch('../controllers/appointment_reschedule.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams({ id, start_at:start, end_at:end })
  })
  .then(resp => { if (!resp.ok) throw new Error('fallback'); return resp.json().catch(()=>{throw new Error('fallback');}); })
  .then(j => {
    if (j.success){
      if (typeof showAlert === 'function') showAlert('Appointment rescheduled.', 'success');
      setTimeout(()=>location.reload(), 500);
    } else {
      // controller responded but not success -> fallback to actions
      postFallback();
    }
  })
  .catch(() => postFallback());
}

// Cancel (same as before with graceful fallback)
function cancelAppointment(id){
  if(!confirm('Cancel this appointment?')) return;

  function postFallback(){
    const f = document.createElement('form');
    f.method = 'POST';
    f.action = '../actions/appointment.php';
    f.innerHTML = '<input type="hidden" name="action" value="cancel">' +
                  '<input type="hidden" name="appointment_id" value="'+id+'">';
    document.body.appendChild(f);
    f.submit();
  }

  fetch('../controllers/appointment_cancel.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams({ id })
  })
  .then(resp => { if (!resp.ok) throw new Error('fallback'); return resp.json().catch(()=>{throw new Error('fallback');}); })
  .then(data => {
    if (data && data.success) {
      if (typeof showAlert === 'function') { showAlert('Appointment cancelled. Admin notified.', 'success'); }
      setTimeout(() => location.reload(), 600);
    } else {
      postFallback();
    }
  })
  .catch(() => postFallback());
}
</script>
