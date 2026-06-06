<table class="table">
<tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Reason</th><th>Notes</th><th>Action</th></tr>
<?php foreach($appointments as $a): ?>
<tr>
  <td><?= e($a['patient_name'] ?? '') ?></td>
  <td><?= e($a['doctor_name'] ?? '') ?></td>
  <td><?= e($a['appointment_date']) ?></td>
  <td><?= e(substr($a['appointment_time'],0,5)) ?></td>
  <td><span class="badge <?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
  <td><?= e($a['reason']) ?></td>
  <td><?= e($a['doctor_notes'] ?? '') ?></td>
  <td class="table-actions">
    <?php if(Auth::role()==='doctor'): ?>
      <?php if(in_array($a['status'], ['pending','confirmed'], true)): ?>
      <form method="post" action="<?= e(route_url('doctor/appointment-status')) ?>">
        <?= CSRF::field() ?>
        <input type="hidden" name="id" value="<?= e($a['id']) ?>">
        <select name="status">
          <?php if($a['status']==='pending'): ?><option value="confirmed">Confirm</option><?php endif; ?>
          <?php if($a['status']==='confirmed'): ?><option value="completed">Complete</option><?php endif; ?>
          <option value="cancelled">Cancel</option>
        </select>
        <input class="input" name="doctor_notes" placeholder="Notes" value="<?= e($a['doctor_notes'] ?? '') ?>">
        <button class="btn">Update</button>
      </form>
      <?php endif; ?>
      <?php if($a['status']==='completed' && empty($a['prescription_id'])): ?><a class="btn success" href="<?= e(route_url('doctor/prescriptions/create')) ?>">Add Prescription</a><?php endif; ?>
    <?php elseif(Auth::role()==='patient'): ?>
      <?php if($a['status']==='completed' && !empty($a['prescription_id'])): ?><a class="btn secondary" href="<?= e(route_url('prescriptions/download',['id'=>$a['prescription_id']])) ?>">View Prescription</a><?php endif; ?>
      <?php if($a['status']==='pending'): ?>
      <form method="post" action="<?= e(route_url('patient/appointment-cancel')) ?>">
        <?= CSRF::field() ?>
        <input type="hidden" name="id" value="<?= e($a['id']) ?>">
        <button class="btn danger" data-confirm="Cancel this appointment?">Cancel</button>
      </form>
      <?php endif; ?>
    <?php elseif(Auth::role()==='admin'): ?>
      <form method="post" action="<?= e(route_url('admin/appointment-status')) ?>">
        <?= CSRF::field() ?>
        <input type="hidden" name="id" value="<?= e($a['id']) ?>">
        <select name="status">
          <?php foreach(['pending','confirmed','completed','cancelled'] as $status): ?><option value="<?= e($status) ?>" <?= $a['status']===$status?'selected':'' ?>><?= e($status) ?></option><?php endforeach; ?>
        </select>
        <button class="btn">Save</button>
      </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php if(($showPagination ?? true) && isset($paginator)) render_pagination($paginator); ?>
