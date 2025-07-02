<div class="card">
    <div class="card-body">
        <!-- Limit Filter -->
        <form method="get" class="mb-3 d-flex align-items-center gap-2">
            <input type="hidden" name="tab" value="<?= htmlspecialchars($currentTab) ?>">
            <label class="me-2 mb-0">Show</label>
            <select name="limit" class="form-select w-auto" onchange="this.form.submit()">
                <option value="5" <?= $limit == 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
            </select>
            <span class="ms-2">entries</span>
        </form>

        <?php if ($currentTab === 'approved'): ?>
            <h5 class="mb-3">Approved Employees</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>

                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Joining Location</th>
                            <th>Joining Date</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Employment</th>
                            <th>Tenure</th>
                            <th>Offer Letter</th>
                            <th>Email Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rowsToShow as $row): ?>

                            <tr>

                                <td><?= htmlspecialchars(string: $row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['mobile']) ?></td>
                                <td><?= htmlspecialchars($row['joining_location']) ?></td>
                                <td><?= htmlspecialchars($row['joining_date']) ?></td>
                                <td><?= htmlspecialchars($row['designation']) ?></td>
                                <td><?= htmlspecialchars($row['department']) ?></td>
                                <td><?= htmlspecialchars($row['employment_type']) ?></td>
                                <td><?= htmlspecialchars($row['contract_tenure']) ?></td>
                                <td>
                                    <a href="../offer_letters/<?= htmlspecialchars($row['offer_letter_path']) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">View</a>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $row['email_status'] == 'sent' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($row['email_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="../../includes/send_offer_mail.php" class="d-inline">
                                        <input type="hidden" name="employee_id" value="<?= htmlspecialchars($row['uid']) ?>">
                                        <input type="hidden" name="employee_email"
                                            value="<?= htmlspecialchars($row['email']) ?>">
                                        <input type="hidden" name="employee_name" value="<?= htmlspecialchars($row['name']) ?>">
                                        <input type="hidden" name="offer_letter_path"
                                            value="<?= htmlspecialchars($row['offer_letter_path']) ?>">
                                        <button type="submit" class="btn btn-primary mail-button">Send Mail</button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>



        <?php elseif ($currentTab === 'active'): ?>
            <h5 class="mb-3">Employee Status</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>

                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Joining Location</th>
                            <th>Joining Date</th>
                            <th>Designation</th>
                            <th>Department</th>
                            <th>Employement</th>
                            <th>Tenure</th>
                            <th>Employee Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rowsToShow as $row): ?>
                            <?php if ($row['email_status'] === 'sent'): ?>
                                <tr>

                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['mobile']) ?></td>
                                    <td><?= htmlspecialchars(string: $row['joining_location']) ?></td>
                                    <td><?= htmlspecialchars($row['joining_date']) ?></td>
                                    <td><?= htmlspecialchars($row['designation']) ?></td>
                                    <td><?= htmlspecialchars($row['department']) ?></td>
                                    <td><?= htmlspecialchars($row['employment_type']) ?></td>
                                    <td><?= htmlspecialchars($row['contract_tenure']) ?></td>

                                    <td>
                                        <?php
                                        $status = !empty($row['status']) ? $row['status'] : 'inactive';
                                        ?>
                                        <span class="badge bg-<?= $status === 'active' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="../../includes/employeestatusmanagement.php" class="d-inline">
                                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($row['uid']) ?>">
                                            <input type="hidden" name="new_status"
                                                value="<?= $row['status'] === 'active' ? 'inactive' : 'active' ?>">
                                            <button type="submit"
                                                class="btn btn-sm <?= $row['status'] === 'active' ? 'btn-danger' : 'btn-success' ?>">
                                                <?= $row['status'] === 'active' ? 'Inactivate' : 'Activate' ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

                                

        <?php else: ?>
            <h5 class="mb-3">All Employee Applications</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>DOB</th>
                            <th>Joining Location</th>
                            <th>Experience</th>
                            <th>Family Contact</th>
                            <th>Relation</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                            <th>Files</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rowsToShow as $row): ?>
                            <tr>

                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['mobile']) ?></td>
                                <td><?= date('d M Y', strtotime($row['dob'])) ?></td>
                                <td><?= htmlspecialchars($row['joining_location']) ?></td>
                                <td><?= htmlspecialchars($row['experience']) ?></td>
                                <td><?= htmlspecialchars($row['family_contact']) ?></td>
                                <td><?= htmlspecialchars($row['family_relation']) ?></td>
                                <td>
                                    <span
                                        class="badge bg-<?= $row['status'] == 'approved' ? 'success' : ($row['status'] == 'rejected' ? 'danger' : ($row['status'] == 'Done' ? 'primary' : 'warning')) ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y, h:i A', strtotime($row['submitted_at'])) ?></td>

                                <td>
                                    <?php
                                    $files = glob($row['folder_path'] . "/*.*");
                                    foreach ($files as $file):
                                        $fileName = basename($file);
                                        $fileId = md5($file);
                                        ?>


                                        <a href="#" class="text-primary d-block" data-bs-toggle="modal"
                                            data-bs-target="#fileModal_<?= $fileId ?>">
                                            <li><?= $fileName ?></li>
                                        </a>

                                        <!-- File Modal -->
                                        <div class="modal fade" id="fileModal_<?= $fileId ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <?= $fileName ?>
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php if (preg_match('/\.(pdf|jpg|jpeg|png)$/i', $file)): ?>
                                                            <iframe src="<?= $file ?>" width="100%" height="500px"></iframe>
                                                        <?php elseif (preg_match('/\.(jpg|jpeg|png)$/i', $file)): ?>
                                                            <img src="<?= $file ?>" class="img-fluid w-100 h-auto"
                                                                style="object-fit: contain; max-height: 90vh;" alt="<?= $fileName ?>">
                                                        <?php else: ?>
                                                            <p>Preview not available. <a href="<?= $file ?>"
                                                                    target="_blank">Download</a></p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <form method="POST" action="offerletter" class="d-inline">
                                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($row['uid']) ?>">
                                            <input type="hidden" name="employee_email"
                                                value="<?= htmlspecialchars($row['email']) ?>">
                                            <input type="hidden" name="employee_name" value="<?= htmlspecialchars($row['name']) ?>">
                                            <input type="hidden" name="joining_location"
                                                value="<?= htmlspecialchars($row['joining_location']) ?>">
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                        <form action="../includes/reject_application.php" method="POST" class="d-inline">
                                            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($row['uid']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Reject this application?');">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted"><?= ucfirst($row['status']) ?></span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>



        <?php endif; ?>
    </div>
</div>


<!-- Pagination -->
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                <a class="page-link" href="?tab=<?= $currentTab ?>&limit=<?= $limit ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>