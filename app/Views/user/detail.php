<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Nomor</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($user->nama) ?></td>
                        <td><?= esc($user->email) ?></td>
                        <td><?= esc($user->nomor) ?></td>
                        <td>
                            <?php 
                                switch ($user->role) {
                                    case 'Super Admin':
                                    case 'Admin':
                                        echo '<span class="badge bg-warning">Admin</span>';
                                        break;
                                    case 'Instansi':
                                        echo '<span class="badge bg-danger">Instansi</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-primary">Masyarakat</span>';
                                        break;
                                }
                            ?>
                        </td>
                        <td><?= esc($user->created_at) ?></td>
                        <td><?= esc($user->updated_at ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('user') ?>" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>

