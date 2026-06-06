<?php $role = Auth::role(); $current = $_GET['page'] ?? 'dashboard'; ?>
<aside class="sidebar">
  <h2>ClinicDesk</h2>
  <?php if ($role === 'admin'): ?>
    <a class="<?= $current === 'dashboard' ? 'active' : '' ?>" href="<?= e(route_url('admin/dashboard')) ?>">Dashboard</a>
    <a class="<?= $current === 'users' ? 'active' : '' ?>" href="<?= e(route_url('admin/users')) ?>">Users</a>
    <a class="<?= $current === 'doctors' ? 'active' : '' ?>" href="<?= e(route_url('admin/doctors')) ?>">Doctors</a>
    <a class="<?= $current === 'specializations' ? 'active' : '' ?>" href="<?= e(route_url('admin/specializations')) ?>">Specializations</a>
    <a class="<?= $current === 'appointments' ? 'active' : '' ?>" href="<?= e(route_url('admin/appointments')) ?>">Appointments</a>
    <a class="<?= $current === 'prescriptions' ? 'active' : '' ?>" href="<?= e(route_url('admin/prescriptions')) ?>">Prescriptions</a>
    <a class="<?= $current === 'reports' ? 'active' : '' ?>" href="<?= e(route_url('admin/reports')) ?>">Reports</a>
  <?php elseif ($role === 'doctor'): ?>
    <a class="<?= $current === 'dashboard' ? 'active' : '' ?>" href="<?= e(route_url('doctor/dashboard')) ?>">Dashboard</a>
    <a class="<?= $current === 'appointments' ? 'active' : '' ?>" href="<?= e(route_url('doctor/schedule')) ?>">My Schedule</a>
    <a class="<?= $current === 'prescriptions' ? 'active' : '' ?>" href="<?= e(route_url('doctor/prescriptions')) ?>">Prescriptions</a>
  <?php else: ?>
    <a class="<?= $current === 'dashboard' ? 'active' : '' ?>" href="<?= e(route_url('patient/dashboard')) ?>">Dashboard</a>
    <a class="<?= $current === 'appointments' ? 'active' : '' ?>" href="<?= e(route_url('patient/book')) ?>">Book Appointment</a>
    <a class="<?= $current === 'appointments' ? 'active' : '' ?>" href="<?= e(route_url('patient/history')) ?>">Appointment History</a>
    <a class="<?= $current === 'prescriptions' ? 'active' : '' ?>" href="<?= e(route_url('patient/prescriptions')) ?>">Prescriptions</a>
  <?php endif; ?>
</aside>
