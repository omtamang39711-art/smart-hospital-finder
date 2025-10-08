<?php
// Controller part (safe at top of the view)
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../models/Hospital.php';

$hospital = new Hospital();

// Read filters from query
$location = trim($_GET['location'] ?? '');
$service  = trim($_GET['service']  ?? '');
$distance = trim($_GET['distance'] ?? '');

// (Optional, non-breaking) Max Wait filter – applied in PHP only
$max_wait = isset($_GET['max_wait']) && $_GET['max_wait'] !== '' ? (int)$_GET['max_wait'] : null;

// Load list of services for the filter dropdown
$services = getDB()->fetchAll("SELECT id, name FROM services ORDER BY name");

try {
  // use your existing search signature — no lat/lng passed
  $hospitals = $hospital->search($location, $service, $distance);

  // apply wait-time filter (keeps DB and model unchanged)
  if ($max_wait !== null) {
    $hospitals = array_values(array_filter($hospitals, function($h) use ($max_wait){
      $w = isset($h['wait_time']) ? (int)$h['wait_time'] : null;
      return $w === null || $w <= $max_wait;
    }));
  }
} catch (Throwable $e) {
  $hospitals = [];
  // If you have flash helpers, you can show a message:
  // setFlashMessage('Search error: '.$e->getMessage(), 'danger');
}
?>

<!-- Only CSS added here to keep the filter panel fully visible -->
<style>
  /* keeps the left filter visible under your fixed header */
  .filter-sidebar{
    position: sticky;
    top: 100px; /* bump this if your header is taller */
    max-height: calc(100vh - 130px);
    overflow-y: auto;
    overscroll-behavior: contain;
  }
  @media (max-width: 991px){
    .filter-sidebar{ position: static; max-height:none; overflow:visible; }
  }
</style>

<div class="container py-4">
  <div class="row g-4">
    <!-- Filters -->
    <div class="col-lg-4">
      <!-- Added filter-sidebar (keeps your existing classes) -->
      <div class="search-card p-4 filter-sidebar">
        <h4 class="fw-bold mb-3"><i class="fas fa-filter me-2 text-primary"></i>Search Filters</h4>
        <form method="get" action="">
          <input type="hidden" name="page" value="search">

          <div class="mb-3">
            <label class="form-label">Location</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
              <input type="text" class="form-control" name="location" placeholder="Enter city or address" value="<?php echo htmlspecialchars($location); ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Service Type</label>
            <select name="service" class="form-select">
              <option value="">All Services</option>
              <?php foreach ($services as $s): ?>
                <option value="<?php echo (int)$s['id']; ?>" <?php echo ($service!=='' && $service==$s['id'])?'selected':''; ?>>
                  <?php echo htmlspecialchars($s['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Distance</label>
            <select name="distance" class="form-select">
              <option value="">Any Distance</option>
              <?php foreach ([1,5,10,20,50] as $km): ?>
                <option value="<?php echo $km; ?>" <?php echo ($distance!=='' && (float)$distance==$km)?'selected':''; ?>>
                  <?php echo $km; ?> km
                </option>
              <?php endforeach; ?>
            </select>
            <small class="text-muted">Distance is based on your app’s search logic.</small>
          </div>

          <!-- Optional (kept) -->
          <div class="mb-3">
            <label class="form-label">Max Wait (minutes)</label>
            <input type="number" class="form-control" min="0" step="5" name="max_wait"
                   value="<?php echo $max_wait!==null ? (int)$max_wait : ''; ?>">
          </div>

          <button class="btn btn-gradient w-100 mt-1"><i class="fas fa-search me-2"></i>Search Hospitals</button>
        </form>
      </div>
    </div>

    <!-- Results -->
    <div class="col-lg-8">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="fw-bold mb-0"><i class="fas fa-hospital-user me-2 text-primary"></i>Search Results</h4>
        <span class="badge bg-primary-subtle text-primary fw-semibold px-3">
          <?php echo count($hospitals); ?> found
        </span>
      </div>

      <?php if (empty($hospitals)): ?>
        <div class="search-card p-4">
          <!-- exact text you requested -->
          <div class="text-muted">No hospital found at the moment.</div>
        </div>
      <?php else: ?>
        <?php foreach ($hospitals as $hospitalData): ?>
          <?php
            $waitTime = isset($hospitalData['wait_time']) ? (int)$hospitalData['wait_time'] : 0;
            $statusClass = $waitTime <= 15 ? 'status-available' : ($waitTime <= 45 ? 'status-busy' : 'status-full');
            $statusText  = $waitTime <= 15 ? 'AVAILABLE' : ($waitTime <= 45 ? 'BUSY' : 'FULL');

            // keep your server-provided distance if available; otherwise show a dash
            $distText = isset($hospitalData['distance'])
              ? number_format((float)$hospitalData['distance'], 1)
              : '—';
          ?>
          <div class="hospital-card p-3 mb-4"
               data-hid="<?php echo (int)$hospitalData['id']; ?>"
               data-hname="<?php echo htmlspecialchars($hospitalData['name']); ?>"
               data-haddr="<?php echo htmlspecialchars($hospitalData['address']); ?>"
               data-hphone="<?php echo htmlspecialchars($hospitalData['phone']); ?>"
               data-hemail="<?php echo htmlspecialchars($hospitalData['email']); ?>"
               data-wait="<?php echo $waitTime; ?>">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($hospitalData['name']); ?></h5>
                <div class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($hospitalData['address']); ?></div>
                <div class="d-flex gap-3 mt-2 small text-muted">
                  <div><i class="fas fa-route me-1"></i>Distance: <?php echo $distText; ?> km</div>
                  <div><i class="fas fa-clock me-1"></i>Wait: <?php echo $waitTime; ?> mins</div>
                  <div><i class="fas fa-star me-1"></i>4.5/5</div>
                </div>
              </div>

              <div class="text-end">
                <span class="badge <?php echo $statusClass; ?> px-3 py-2 mb-2"><?php echo $statusText; ?></span>
                <div class="d-flex flex-column gap-2">
                  <button class="btn btn-outline-primary btn-sm"
                          onclick="viewHospitalDetails(<?php echo (int)$hospitalData['id']; ?>)">
                    <i class="fas fa-circle-info me-1"></i>View Details
                  </button>

                  <?php if (isLoggedIn()): ?>
                    <button type="button" class="btn btn-gradient btn-sm"
                            data-bs-toggle="modal" data-bs-target="#bookModal"
                            data-hid="<?php echo (int)$hospitalData['id']; ?>"
                            data-hname="<?php echo htmlspecialchars($hospitalData['name']); ?>">
                      <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                    </button>
                  <?php else: ?>
                    <a href="?page=login" class="btn btn-gradient btn-sm">
                      <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                    </a>
                  <?php endif; ?>

                  <?php if (!empty($hospitalData['phone'])): ?>
                    <a class="btn btn-outline-success btn-sm" href="tel:<?php echo htmlspecialchars($hospitalData['phone']); ?>">
                      <i class="fas fa-phone me-1"></i>Call Hospital
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Hospital Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="fw-semibold" id="detName"></div>
        <div class="text-muted" id="detAddr"></div>
        <div class="mt-2"><strong>Phone:</strong> <span id="detPhone"></span></div>
        <div><strong>Email:</strong> <span id="detEmail"></span></div>
        <div class="mt-2"><strong>Wait:</strong> <span id="detWait"></span> min</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php if (isLoggedIn()): ?>
<!-- Book Modal -->
<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="../actions/appointment.php" class="modal-content">
      <input type="hidden" name="action" value="book">
      <input type="hidden" name="hospital_id" id="bm_hid">
      <div class="modal-header">
        <h5 class="modal-title">Book Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">Hospital</label>
          <input class="form-control" id="bm_hname" disabled>
        </div>
        <div class="mb-2">
          <label class="form-label">Service</label>
          <select class="form-select" name="service_id" required>
            <?php foreach($services as $s): ?>
              <option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label">Start</label>
            <input type="datetime-local" class="form-control" name="start_at" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">End</label>
            <input type="datetime-local" class="form-control" name="end_at" required>
          </div>
        </div>
        <div class="mt-2">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script>
// Build an array for details modal
const HOSPITALS = <?php echo json_encode(array_map(function($h){
  return [
    'id' => (int)$h['id'],
    'name' => $h['name'],
    'address' => $h['address'],
    'phone' => $h['phone'],
    'email' => $h['email'],
    'wait' => isset($h['wait_time']) ? (int)$h['wait_time'] : null,
  ];
}, $hospitals)); ?>;

function viewHospitalDetails(id){
  const h = (HOSPITALS || []).find(x => x.id == id);
  if (!h) return;
  document.getElementById('detName').textContent = h.name || '';
  document.getElementById('detAddr').textContent = h.address || '';
  document.getElementById('detPhone').textContent = h.phone || '';
  document.getElementById('detEmail').textContent = h.email || '';
  document.getElementById('detWait').textContent = (h.wait ?? 'N/A');
  new bootstrap.Modal(document.getElementById('detailsModal')).show();
}

const bookModalEl = document.getElementById('bookModal');
if (bookModalEl) {
  bookModalEl.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    if (!btn) return;
    const card  = btn.closest('.hospital-card');
    const hid   = card?.getAttribute('data-hid') || btn.getAttribute('data-hid');
    const hname = card?.getAttribute('data-hname') || btn.getAttribute('data-hname');
    document.getElementById('bm_hid').value   = hid || '';
    document.getElementById('bm_hname').value = hname || '';
  });
}
</script>
