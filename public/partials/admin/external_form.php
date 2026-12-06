    <?php

    if (!isset($_SESSION['user_logged_in'])) {
        header("Location: ../index");
        exit;
    }
    // Fetch all users
    $users = $pdo->query("SELECT uid, name, email FROM users WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);

    ?>
    <head>

     <!-- Include jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        border: 1px solid #ced4da;
        padding: 6px 8px;
    }
        .select2-results__option {
            padding-left: 30px;
            position: relative;
        }
        .select2-results__option::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 8px;
            width: 16px;
            height: 16px;
            border: 1px solid #aaa;
            background-color: #fff;
        }
        .select2-results__option[aria-selected=true]::before {
            content: '✔';
            color: green;
            font-size: 14px;
            line-height: 16px;
            text-align: center;
        }
    
    </style>

    </head>
    <body>
    <div class="container mt-4">
        <h4 class="mb-4"><i class="fas fa-link me-2"></i>Add External Form</h4>

        <form action="../../../includes/save_external_forms.php" method="POST">
            <div class="mb-3">
                <label for="formTitle" class="form-label">Form Title</label>
                <input type="text" class="form-control" id="formTitle" name="title" required>
            </div>

            <div class="mb-3">
                <label for="embedUrl" class="form-label">Embed Iframe Code</label>
                <textarea class="form-control" id="embedUrl" name="embed_url" rows="4" placeholder='<iframe src="..."></iframe>' required></textarea>
                <small class="text-muted">Paste the full iframe embed code (e.g., from Google Forms)</small>
            </div>

            <div class="mb-3">
                <label for="formDescription" class="form-label">Description (optional)</label>
                <textarea class="form-control" id="formDescription" name="description" rows="2"></textarea>
            </div>

        <h4>🎯 Target Audience</h4><br/>
        
            <!-- Multi-select Users -->
            <div class="mb-3">
                <label for="users" class="form-label">Users</label>
                <select name="user_ids[]" id="users" class="select2" multiple>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= htmlspecialchars((string) $user['uid']) ?>">
                            <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars((string) $user['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row mb-3">
            <div class="col-md-6">
            <label class="mt-2 fw-bold">Designations</label>
            <div id="responseDesignationCheckboxContainer"></div>
            
            
            
            </div>

            <div class="col-md-6">
            <label class="mt-2 fw-bold">Departments</label>
            <div id="responseDepartmentCheckboxContainer"></div>
            </div>
        </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Publish Form
            </button>
        </form>
    </div>
  
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    $(document).ready(function () {
        $('#users').select2({
            placeholder: "Select users",
            closeOnSelect: false,
            width: '100%',
            templateResult: function (data) {
                if (!data.id) return data.text;
                const isSelected = $('#users').val()?.includes(data.id);
                const checkbox = $('<input type="checkbox" style="margin-right: 10px;" />').prop('checked', isSelected);
                return $('<span></span>').append(checkbox).append(data.text);
            },
            templateSelection: function (data) {
                return data.text;
            }
        });

        // Ensure checkboxes are marked properly after selection
        $('#users').on('select2:select select2:unselect', function () {
            setTimeout(() => {
                $('.select2-results__option[aria-selected=true] input[type="checkbox"]').prop('checked', true);
                $('.select2-results__option[aria-selected=false] input[type="checkbox"]').prop('checked', false);
            }, 0);
        });
    });
    </script>

    </body>