<h1 class="h3 mb-4 text-gray-800">My Profile</h1>

<div class="card mb-3 shadow-sm" style="max-width: 540px; border-left: 4px solid #4e73df;">
  <div class="row g-0">
    <div class="col-md-4 p-3 d-flex align-items-center justify-content-center">
      <img src="https://ui-avatars.com/api/?name=<?= $this->session->userdata('nama'); ?>&size=128" class="img-fluid rounded-start shadow-sm" alt="User Image">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title fw-bold text-primary"><?= $this->session->userdata('nama'); ?></h5>
        <p class="card-text mb-1"><?= $this->session->userdata('email'); ?></p>
        <p class="card-text"><small class="text-muted">Member since <?= date('d F Y'); ?></small></p>
      </div>
    </div>
  </div>
</div>